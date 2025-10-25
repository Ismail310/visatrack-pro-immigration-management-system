<?php
// Simple test to debug stages
require_once '../config/config.php';
session_start();

$_SESSION['client_id'] = 1;
$clientId = $_SESSION['client_id'];

echo '<h2>Stages Debug for Client ID: ' . $clientId . '</h2>';

try {
    // Get all stages for this client
    $allStages = fetchAll("SELECT * FROM stages WHERE client_id = ? ORDER BY stage_order ASC", [$clientId]);
    echo '<p>Total stages found: ' . count($allStages) . '</p>';
    
    if (!empty($allStages)) {
        echo '<h3>All Stages:</h3>';
        echo '<table border="1" style="border-collapse: collapse; margin: 10px 0;">';
        echo '<tr><th>Order</th><th>Name (AR)</th><th>Name (EN)</th><th>Completed</th><th>Current</th><th>Active</th></tr>';
        
        foreach ($allStages as $stage) {
            echo '<tr>';
            echo '<td>' . $stage['stage_order'] . '</td>';
            echo '<td>' . htmlspecialchars($stage['stage_name']) . '</td>';
            echo '<td>' . htmlspecialchars($stage['stage_name_en'] ?? 'Not set') . '</td>';
            echo '<td>' . ($stage['is_completed'] ? 'Yes' : 'No') . '</td>';
            echo '<td>' . ($stage['is_current'] ? 'Yes' : 'No') . '</td>';
            echo '<td>' . (isset($stage['is_active']) ? ($stage['is_active'] ? 'Yes' : 'No') : 'Not set') . '</td>';
            echo '</tr>';
        }
        echo '</table>';
        
        // Check active stages
        $activeStages = array_filter($allStages, function($s) { 
            return isset($s['is_active']) ? $s['is_active'] == 1 : $s['stage_order'] <= 43; 
        });
        
        echo '<p>Active stages count: ' . count($activeStages) . '</p>';
        
        if (count($activeStages) > 0) {
            echo '<h3>Active Stages:</h3>';
            foreach ($activeStages as $stage) {
                echo '<p>Stage ' . $stage['stage_order'] . ': ' . htmlspecialchars($stage['stage_name']) . '</p>';
            }
        }
    }
    
} catch (Exception $e) {
    echo '<p>Error: ' . $e->getMessage() . '</p>';
}

echo '<br><a href="../client/track.php">Go to Track Page</a>';
echo '<br><a href="../test-client.php">Back to Test Page</a>';
?>