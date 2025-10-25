<?php
// track.php
require_once '../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['client_id'])) {
    header('Location: check-license.php');
    exit;
}

$clientId = $_SESSION['client_id'];
$clientName = $_SESSION['client_name'] ?? 'Guest';
$trackingNumber = $_SESSION['tracking_number'] ?? 'N/A';

// Debug info
$debugInfo = '';
$stages = [];
$activeStages = []; // Initialize here to avoid undefined variable error
$totalStages = 0;
$completedStages = 0;
$progressPercentage = 0;

try {
    // First, get all stages for this client
    if (function_exists('fetchAll')) {
        $stages = fetchAll(
            "SELECT s.*, st.stage_name_en 
             FROM stages s
             LEFT JOIN stage_templates st ON s.stage_name = st.stage_name
             WHERE s.client_id = ?
             ORDER BY s.stage_order ASC",
            [$clientId]
        );
    } else {
        $db = getDB();
        $stmt = $db->prepare(
            "SELECT s.*, st.stage_name_en 
             FROM stages s
             LEFT JOIN stage_templates st ON s.stage_name = st.stage_name
             WHERE s.client_id = ?
             ORDER BY s.stage_order ASC"
        );
        $stmt->execute([$clientId]);
        $stages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // If no stages exist, create them from templates
    if (empty($stages)) {
        $debugInfo .= " | CREATING STAGES...";
        
        // Get ALL templates (not just active ones) to match admin behavior
        $templates = fetchAll("SELECT * FROM stage_templates ORDER BY stage_order ASC");
        $debugInfo .= " | Templates found: " . count($templates);
        
        if (!empty($templates)) {
            foreach ($templates as $template) {
                query(
                    "INSERT INTO stages (client_id, stage_name, stage_name_en, stage_order, is_completed, is_current, is_active) 
                     VALUES (?, ?, ?, ?, 0, 0, ?)",
                    [$clientId, $template['stage_name'], $template['stage_name_en'], $template['stage_order'], $template['is_active']]
                );
            }
            $debugInfo .= " | Stages inserted: " . count($templates);
            
            // Fetch stages again after creating them
            $stages = fetchAll(
                "SELECT s.*, st.stage_name_en 
                 FROM stages s
                 LEFT JOIN stage_templates st ON s.stage_name = st.stage_name
                 WHERE s.client_id = ?
                 ORDER BY s.stage_order ASC",
                [$clientId]
            );
            $debugInfo .= " | Stages after re-fetch: " . count($stages);
        } else {
            $debugInfo .= " | ERROR: No templates in database!";
        }
    }
    
    $totalStages = count($stages);
    
    foreach ($stages as $stage) {
        if ($stage['is_completed'] == 1) {
            $completedStages++;
        }
    }
    
    $progressPercentage = $totalStages > 0 ? round(($completedStages / $totalStages) * 100) : 0;
    
    // Filter active stages immediately after getting all stages
    $activeStages = [];
    if (!empty($stages)) {
        $activeStages = array_filter($stages, function($s) { 
            return isset($s['is_active']) ? $s['is_active'] == 1 : $s['stage_order'] <= 43; 
        });
    }
    
    // Enhanced Debug Info - Show session and database details
    $debugInfo = "Session Client ID: $clientId | Name: $clientName | Tracking: $trackingNumber | Total Stages: $totalStages | Active: " . count($activeStages) . " | Completed: $completedStages | Progress: $progressPercentage%";
    
} catch (Exception $e) {
    $debugInfo = "Error: " . $e->getMessage() . " | Line: " . $e->getLine();
    $activeStages = []; // Ensure it's always an array even on error
    $stages = [];
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Case Stages - Government of Canada</title>
    <link rel="stylesheet" href="../assets/css/client-track.css">
    <style>
        /* Additional specific styles for this page */
        .debug-bar {
            background: #fef3c7;
            color: #92400e;
            padding: 10px 20px;
            font-size: 12px;
            font-family: monospace;
            border-bottom: 2px solid #fbbf24;
        }
    </style>
</head>
<body>
    <!-- Debug Bar - Disabled (enable for troubleshooting) -->
    <?php if (false && $debugInfo): // Set to true to enable debugging ?>
    <div class="debug-bar">
        🔧 DEBUG: <?= $debugInfo ?>
        <br><strong>Stages Array:</strong> <?= !empty($stages) ? count($stages) . ' stages found' : 'EMPTY - No stages!' ?>
        <br><strong>Active Stages Array:</strong> <?= !empty($activeStages) ? count($activeStages) . ' active stages' : 'EMPTY - No active stages!' ?>
        <?php if (!empty($stages) && count($stages) > 0): ?>
            <br><strong>First Stage Sample:</strong> <?= htmlspecialchars(json_encode($stages[0])) ?>
        <?php endif; ?>
        <?php if (empty($stages)): ?>
            <br><strong style="color: #ef4444;">⚠️ PROBLEM: No stages in database for client <?= $clientId ?>. Auto-creation may have failed!</strong>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Header -->
    <div class="gov-header">
        <div class="gov-header-content">
            <div class="gov-logo-section">
                <div class="canada-flag">
                    <span class="maple-leaf">🍁</span>
                </div>
                <div class="gov-title">
                    <h1>Government of Canada</h1>
                    <p>Gouvernement du Canada</p>
                </div>
            </div>
            <div class="user-section">
                <div class="user-info">
                    <div class="user-name"><?= htmlspecialchars($clientName) ?></div>
                    <div class="user-tracking"><?= htmlspecialchars($trackingNumber) ?></div>
                </div>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </div>

    <!-- Container -->
    <div class="container">
        <a href="index.php" class="btn-back">
            <span>←</span>
            <span>Back to Home</span>
        </a>

        <!-- Progress Circle -->
        <div class="progress-section">
            <div class="progress-circle">
                <svg width="140" height="140">
                    <circle class="progress-bg" cx="70" cy="70" r="65"></circle>
                    <circle class="progress-fill" cx="70" cy="70" r="65" id="progressCircle"></circle>
                </svg>
                <div class="progress-text"><?= $progressPercentage ?>%</div>
            </div>
            <div class="progress-label">FILE MEMBERS</div>
        </div>

        <!-- Timeline or No Data -->
        <?php 
        if (empty($activeStages)) {
        ?>
            <div class="no-data">
                <div class="no-data-icon">📋</div>
                <h3 class="no-data-title">No Active Stages Available</h3>
                <p class="no-data-text">
                    Your case stages will appear here once they are activated by the immigration officer.<br>
                    Total stages found: <?= count($stages) ?> | Active stages: <?= count($activeStages) ?>
                </p>
            </div>
        <?php 
        } else {
        ?>
            <div class="timeline-container">
                <div class="timeline">
                    <?php 
                    // Process stages in pairs for two-column layout
                    $stageIndex = 0;
                    foreach ($activeStages as $stage) {
                        $stageIndex++;
                        
                        if ($stage['is_completed'] == 1) {
                            $statusClass = 'completed';
                            $icon = '✓';
                        } elseif ($stage['is_current'] == 1) {
                            $statusClass = 'current';
                            $icon = '◉';
                        } else {
                            $statusClass = 'pending';
                            $icon = '○';
                        }
                        
                        $stageName = $stage['stage_name_en'] ?? $stage['stage_name'];
                        $stageOrder = $stage['stage_order'];
                        
                        // Determine position: odd numbers go left, even numbers go right
                        $position = ($stageIndex % 2 === 1) ? 'left' : 'right';
                        
                        // Start new row for odd-numbered stages
                        if ($stageIndex % 2 === 1) {
                            echo '<div class="stage-row">';
                        }
                    ?>
                            <div class="stage-item <?= $position ?>">
                                <div class="stage-card <?= $statusClass ?>">
                                    <div class="stage-number"><?= $stageOrder ?></div>
                                    <div class="stage-name"><?= htmlspecialchars($stageName) ?></div>
                                    <?php if ($stage['show_details'] == 1 && !empty($stage['details'])): ?>
                                        <a href="stage-details.php?id=<?= $stage['id'] ?>" class="btn-details">View Details</a>
                                    <?php else: ?>
                                        <span class="btn-details">View Details</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <?php if ($position === 'left'): ?>
                                <div class="stage-status-icon <?= $statusClass ?>">
                                    <?= $icon ?>
                                </div>
                            <?php endif; ?>
                        
                    <?php 
                        // Close row after even-numbered stages or if it's the last stage
                        if ($stageIndex % 2 === 0 || $stageIndex === count($activeStages)) {
                            echo '</div>';
                        }
                    }
                    ?>
                </div>
            </div>
        <?php 
        }
        ?>
    </div>

    <script>
        window.addEventListener('load', function() {
            const percentage = <?= $progressPercentage ?>;
            const circle = document.getElementById('progressCircle');
            const circumference = 408.4;
            const offset = circumference - (circumference * percentage / 100);
            
            setTimeout(() => {
                circle.style.strokeDashoffset = offset;
            }, 200);
        });
    </script>
</body>
</html>