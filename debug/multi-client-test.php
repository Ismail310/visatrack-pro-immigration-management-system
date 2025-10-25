<?php
/**
 * Multi-Client Testing and Debug
 * Test track.php functionality for different clients
 */

require_once '../config/config.php';
session_start();

echo '<div style="font-family: Arial; max-width: 1200px; margin: 20px auto; padding: 20px;">';
echo '<h1>🔍 Multi-Client Stage Testing</h1>';

// Get all clients with their stage counts
try {
    $clients = fetchAll("
        SELECT 
            c.id, 
            c.tracking_number, 
            c.license_number, 
            c.file_name, 
            cd.full_name,
            (SELECT COUNT(*) FROM stages WHERE client_id = c.id) as total_stages,
            (SELECT COUNT(*) FROM stages WHERE client_id = c.id AND is_active = 1) as active_stages,
            (SELECT COUNT(*) FROM stages WHERE client_id = c.id AND is_completed = 1 AND is_active = 1) as completed_stages
        FROM clients c 
        LEFT JOIN client_details cd ON c.id = cd.client_id 
        ORDER BY c.id ASC
    ");
    
    if (empty($clients)) {
        echo '<p style="color: #ef4444;">❌ No clients found in database</p>';
    } else {
        echo '<h2>📊 All Clients and Their Stage Data:</h2>';
        echo '<table style="width: 100%; border-collapse: collapse; margin: 20px 0; background: white;">';
        echo '<tr style="background: #f3f4f6;">';
        echo '<th style="padding: 12px; border: 1px solid #d1d5db; text-align: left;">ID</th>';
        echo '<th style="padding: 12px; border: 1px solid #d1d5db; text-align: left;">Name</th>';
        echo '<th style="padding: 12px; border: 1px solid #d1d5db; text-align: left;">Tracking</th>';
        echo '<th style="padding: 12px; border: 1px solid #d1d5db; text-align: left;">Total Stages</th>';
        echo '<th style="padding: 12px; border: 1px solid #d1d5db; text-align: left;">Active Stages</th>';
        echo '<th style="padding: 12px; border: 1px solid #d1d5db; text-align: left;">Completed</th>';
        echo '<th style="padding: 12px; border: 1px solid #d1d5db; text-align: left;">Progress</th>';
        echo '<th style="padding: 12px; border: 1px solid #d1d5db; text-align: left;">Actions</th>';
        echo '</tr>';
        
        foreach ($clients as $client) {
            $progress = $client['active_stages'] > 0 ? round(($client['completed_stages'] / $client['active_stages']) * 100) : 0;
            $progressColor = $progress > 50 ? '#10b981' : ($progress > 0 ? '#f59e0b' : '#6b7280');
            
            echo '<tr>';
            echo '<td style="padding: 12px; border: 1px solid #d1d5db;"><strong>' . $client['id'] . '</strong></td>';
            echo '<td style="padding: 12px; border: 1px solid #d1d5db;">' . htmlspecialchars($client['full_name'] ?: $client['file_name']) . '</td>';
            echo '<td style="padding: 12px; border: 1px solid #d1d5db;">' . htmlspecialchars($client['tracking_number']) . '</td>';
            echo '<td style="padding: 12px; border: 1px solid #d1d5db;">' . $client['total_stages'] . '</td>';
            echo '<td style="padding: 12px; border: 1px solid #d1d5db;">' . $client['active_stages'] . '</td>';
            echo '<td style="padding: 12px; border: 1px solid #d1d5db;">' . $client['completed_stages'] . '</td>';
            echo '<td style="padding: 12px; border: 1px solid #d1d5db; color: ' . $progressColor . '; font-weight: bold;">' . $progress . '%</td>';
            echo '<td style="padding: 12px; border: 1px solid #d1d5db;">';
            echo '<a href="?test_client=' . $client['id'] . '" style="background: #3b82f6; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px; font-size: 12px; margin-right: 5px;">🧪 Test</a>';
            echo '<a href="?login_as=' . $client['id'] . '" style="background: #10b981; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px; font-size: 12px;">🔑 Login</a>';
            echo '</td>';
            echo '</tr>';
        }
        echo '</table>';
    }
    
} catch (Exception $e) {
    echo '<p style="color: #ef4444;">❌ Database Error: ' . $e->getMessage() . '</p>';
}

// Handle individual client testing
if (isset($_GET['test_client'])) {
    $testClientId = (int)$_GET['test_client'];
    
    echo '<div style="background: #f0f9ff; border: 2px solid #3b82f6; border-radius: 10px; padding: 20px; margin: 20px 0;">';
    echo '<h3>🧪 Testing Client ID: ' . $testClientId . '</h3>';
    
    try {
        // Test the exact same query as track.php
        $stages = fetchAll(
            "SELECT s.*, st.stage_name_en 
             FROM stages s
             LEFT JOIN stage_templates st ON s.stage_name = st.stage_name
             WHERE s.client_id = ?
             ORDER BY s.stage_order ASC",
            [$testClientId]
        );
        
        echo '<p><strong>Total stages found:</strong> ' . count($stages) . '</p>';
        
        if (!empty($stages)) {
            // Filter active stages
            $activeStages = array_filter($stages, function($s) { 
                return isset($s['is_active']) ? $s['is_active'] == 1 : $s['stage_order'] <= 43; 
            });
            
            echo '<p><strong>Active stages:</strong> ' . count($activeStages) . '</p>';
            
            // Count completed
            $completedStages = 0;
            foreach ($activeStages as $stage) {
                if ($stage['is_completed'] == 1) {
                    $completedStages++;
                }
            }
            
            $progress = count($activeStages) > 0 ? round(($completedStages / count($activeStages)) * 100) : 0;
            echo '<p><strong>Completed stages:</strong> ' . $completedStages . '</p>';
            echo '<p><strong>Progress:</strong> ' . $progress . '%</p>';
            
            // Show first few stages
            echo '<h4>First 5 Active Stages:</h4>';
            echo '<ul style="margin: 10px 0;">';
            $count = 0;
            foreach ($activeStages as $stage) {
                if ($count >= 5) break;
                $status = $stage['is_completed'] ? '✅ Completed' : ($stage['is_current'] ? '🔄 Current' : '⏳ Pending');
                echo '<li>Stage ' . $stage['stage_order'] . ': ' . htmlspecialchars($stage['stage_name_en'] ?: $stage['stage_name']) . ' - ' . $status . '</li>';
                $count++;
            }
            echo '</ul>';
            
        } else {
            echo '<p style="color: #ef4444;">❌ No stages found for this client!</p>';
        }
        
    } catch (Exception $e) {
        echo '<p style="color: #ef4444;">❌ Query Error: ' . $e->getMessage() . '</p>';
    }
    
    echo '</div>';
}

// Handle login
if (isset($_GET['login_as'])) {
    $loginClientId = (int)$_GET['login_as'];
    
    try {
        $client = fetchOne("
            SELECT c.*, cd.full_name 
            FROM clients c 
            LEFT JOIN client_details cd ON c.id = cd.client_id 
            WHERE c.id = ?
        ", [$loginClientId]);
        
        if ($client) {
            $_SESSION['client_id'] = $client['id'];
            $_SESSION['client_name'] = $client['full_name'] ?: $client['file_name'];
            $_SESSION['tracking_number'] = $client['tracking_number'];
            $_SESSION['client_photo'] = $client['photo'] ?? '';
            
            echo '<div style="background: #d1fae5; color: #065f46; padding: 15px; border-radius: 10px; margin: 20px 0;">';
            echo '✅ Successfully logged in as Client ID: ' . $client['id'] . ' (' . htmlspecialchars($_SESSION['client_name']) . ')';
            echo '<br><strong>Session Data:</strong>';
            echo '<br>• client_id: ' . $_SESSION['client_id'];
            echo '<br>• client_name: ' . htmlspecialchars($_SESSION['client_name']);
            echo '<br>• tracking_number: ' . htmlspecialchars($_SESSION['tracking_number']);
            echo '</div>';
            
            echo '<div style="margin: 20px 0;">';
            echo '<a href="../client/track.php" style="background: #7c3aed; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; margin-right: 10px;">📊 Go to Track Page</a>';
            echo '<a href="../client/index.php" style="background: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px;">🏠 Go to Dashboard</a>';
            echo '</div>';
        }
        
    } catch (Exception $e) {
        echo '<p style="color: #ef4444;">❌ Login Error: ' . $e->getMessage() . '</p>';
    }
}

// Show current session
if (isset($_SESSION['client_id'])) {
    echo '<div style="background: #fef3c7; color: #92400e; padding: 15px; border-radius: 10px; margin: 20px 0;">';
    echo '<h4>🔑 Current Session:</h4>';
    echo '<p>Client ID: ' . $_SESSION['client_id'] . '</p>';
    echo '<p>Name: ' . htmlspecialchars($_SESSION['client_name']) . '</p>';
    echo '<p>Tracking: ' . htmlspecialchars($_SESSION['tracking_number']) . '</p>';
    echo '<p><a href="../client/logout.php" style="color: #92400e;">🚪 Logout</a></p>';
    echo '</div>';
}

echo '<div style="margin-top: 40px; padding-top: 20px; border-top: 2px solid #e5e7eb;">';
echo '<p><a href="../client-access.php">← Back to Client Access</a> | ';
echo '<a href="../client/track.php">Go to Track Page</a></p>';
echo '</div>';

echo '</div>';
?>