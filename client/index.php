<?php
// index.php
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

try {
    // MODIFIED: Fetch ALL stages for the client (including inactive ones to show all 60)
    $stages = fetchAll("SELECT * FROM stages WHERE client_id = ? ORDER BY stage_order ASC", [$clientId]);
    
    // If no stages exist, create them from stage_templates (all 60 stages)
    if (empty($stages)) {
        // Get ALL stage templates (60 stages)
        $templates = fetchAll("SELECT * FROM stage_templates ORDER BY stage_order ASC");
        
        foreach ($templates as $template) {
            query("INSERT INTO stages (client_id, stage_order, stage_name, stage_name_en, stage_description, is_active, is_completed, is_current) VALUES (?, ?, ?, ?, ?, ?, 0, 0)", [
                $clientId,
                $template['stage_order'],
                $template['stage_name'],
                $template['stage_name_en'],
                $template['stage_description'],
                $template['is_active']
            ]);
        }
        
        // Refresh stages data (all 60 stages)
        $stages = fetchAll("SELECT * FROM stages WHERE client_id = ? ORDER BY stage_order ASC", [$clientId]);
    }

    // Fix missing English names for active stages only
    if (!empty($stages) && empty($stages[0]['stage_name_en'])) {
        echo "<div style='background:red; color:white; padding:10px; margin:10px;'>";
        echo "Fixing missing English names for client $clientId...<br>";
        
        // Get templates to update missing English names (only active ones)
        $templates = fetchAll("SELECT * FROM stage_templates WHERE is_active = 1 ORDER BY stage_order ASC");
        $templateMap = [];
        foreach ($templates as $template) {
            $templateMap[$template['stage_order']] = $template['stage_name_en'];
        }
        
        // Update each active stage with missing English name
        foreach ($stages as $stage) {
            if (empty($stage['stage_name_en']) && isset($templateMap[$stage['stage_order']])) {
                query("UPDATE stages SET stage_name_en = ? WHERE id = ?", 
                      [$templateMap[$stage['stage_order']], $stage['id']]);
                echo "Updated stage " . $stage['stage_order'] . " with English name<br>";
            }
        }
        
        echo "English names updated! Refreshing...<br>";
        echo "</div>";
        
        // Refresh stages data (only active ones)
        $stages = fetchAll("SELECT * FROM stages WHERE client_id = ? AND is_active = 1 ORDER BY stage_order ASC", [$clientId]);
    }
    
    // MODIFIED: Count ALL stages (including inactive) to show progress over 60 total
    $totalResult = fetchOne("SELECT COUNT(*) as total FROM stages WHERE client_id = ?", [$clientId]);
    $totalStages = $totalResult['total'] ?? 0;

    $completedResult = fetchOne("SELECT COUNT(*) as completed FROM stages WHERE client_id = ? AND is_completed = 1", [$clientId]);
    $completedStages = $completedResult['completed'] ?? 0;

    $progressPercentage = $totalStages > 0 ? round(($completedStages / $totalStages) * 100) : 0;
} catch (Exception $e) {
    $totalStages = 0;
    $completedStages = 0;
    $progressPercentage = 0;
}

// Define external links for specific stages
$stageLinks = [
    3 => 'https://www.canada.ca/en/services/immigration-citizenship.html',
    5 => 'https://www.canada.ca/en/services/immigration-citizenship.html',
    7 => 'https://www.canada.ca/en/services/immigration-citizenship.html',
    9 => 'https://www.international.gc.ca',
    11 => 'https://www.international.gc.ca',
    13 => 'https://ircc.canada.ca/english/helpcentre/answer.asp?qnum=1310&top=23',
    15 => 'https://www.canada.ca/en/immigration-refugees-citizenship/corporate/publications-manuals/operational-bulletins-manuals/standard-requirements/translation.html',
    17 => 'https://secure.cic.gc.ca/ClientContact/en/Application/Form/72',
    19 => 'https://www.cbsa-asfc.gc.ca/menu-eng.html',
    21 => 'https://www.canada.ca/en/security-intelligence-service/integrated-threat-assessment-centre.html',
    23 => 'https://rcmp.ca/en/criminal-records/criminal-record-checks',
    25 => 'https://www.iom.int/countries/canada',
    27 => 'https://www.unhcr.ca/in-canada/unhcr-role-resettlement/refugee-resettlement-canada/',
    29 => 'https://www.ontario.ca/page/ontario-immigrant-nominee-program-oinp',
    31 => 'https://www.irb-cisr.gc.ca/en/Pages/index.aspx',
    33 => 'https://international.canada.ca/en/global-affairs',
    35 => 'https://international.canada.ca/en/global-affairs',
    39 => 'https://migrantcentres.iom.int/en/toolkit/hotels-guest-houses-and-private-accommodation'
];
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track the Application</title>
    <style>
        /* Your existing CSS remains exactly the same */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Lato', Arial, sans-serif;
            background: #fff;
            color: #333;
            line-height: 1.6;
        }
        
        /* Header Styles */
        .header {
            background: #fff;
            border-bottom: 4px solid #ccc;
            padding: 20px 40px;
            display: flex;
            align-items: center;
        }
        
        .header-logo {
            height: 50px;
            width: auto;
        }
        
        /* Track Bar */
        .track-bar {
            padding: 0 20px;
        }
        
        .track-btn {
            background: #26374a;
            color: #fff;
            font-size: 15px;
            font-weight: 400;
            font-family: Arial, sans-serif;
            padding: 10px 20px;
            display: inline-block;
        }
        
        /* Breadcrumb */
        .breadcrumb {
            padding: 8px 40px;
            font-size: 14px;
            color: #333;
            background: #fff;
        }
        
        /* Hero Section */
        .hero {
            width: 100%;
            display: block;
        }
        
        .hero img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        /* Main Content */
        .main-content {
            max-width: 900px;
            margin: 0 auto;
            padding: 50px 40px;
        }
        
        h1 {
            font-size: 36px;
            font-weight: 400;
            color: #284162;
            margin-bottom: 30px;
        }
        
        p {
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 20px;
            text-align: justify;
            color: #333;
        }
        
        .highlight-box {
            background: #fff4d4;
            padding: 20px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .highlight-box p {
            margin-bottom: 0;
        }
        
        /* Video Section */
        .video-wrap {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 40px;
        }
        
        .video-wrap iframe {
            width: 100%;
            height: 500px;
            border-radius: 4px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        /* Stages Section */
        .stages {
            max-width: 900px;
            margin: 60px auto;
            padding: 0 40px;
        }
        
        .stages h2 {
            font-size: 32px;
            font-weight: 700;
            color: #284162;
            margin-bottom: 15px;
        }
        
        .stages-desc {
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 40px;
            color: #333;
        }

        /* Make the progress circle clickable */
        .progress-link {
            text-decoration: none;
            color: inherit;
            display: block;
            transition: all 0.3s ease;
        }

        .progress-link:hover {
            transform: translateY(-2px);
            text-decoration: none;
            color: inherit;
        }

        .progress-link:hover .progress-wrap {
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .progress-wrap {
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            margin: 50px 0;
        }

        .progress-wrap:hover {
            background: #f8f9ff;
        }

        .progress-link:hover .circle {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(61, 90, 128, 0.3);
        }

        /* Add a subtle icon to indicate it's clickable */
        .progress-wrap::after {
            content: "👁️";
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 12px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .progress-wrap {
            position: relative;
        }

        .progress-link:hover .progress-wrap::after {
            opacity: 0.6;
        }
        
        /* Progress Circle */
        .circle {
            width: 120px;
            height: 120px;
            border: 8px solid #3d5a80;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 700;
            color: #3d5a80;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .file-label {
            display: inline-block;
            background: #3d5a80;
            color: #fff;
            padding: 6px 20px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-top: 15px;
            border-radius: 3px;
        }
        
        /* Timeline */
        .timeline {
            position: relative;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px 0;
        }
        
        /* Vertical Line */
        .timeline::before {
            content: '';
            position: absolute;
            left: 30px;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #e0e0e0;
        }
        
        /* Timeline Row */
        .timeline-row {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            position: relative;
        }
        
        /* Check Icon */
        .check-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            position: relative;
            z-index: 2;
            margin-left: 16px;
        }
        
        .check-icon.done {
            background: #10b981;
            color: #fff;
        }
        
        .check-icon.current {
            background: #10b981 !important;
            color: #fff !important;
            animation: pulse-check 1.5s infinite !important;
            border: none !important;
        }
        
        @keyframes pulse-check {
            0%, 100% { 
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
            }
            50% { 
                transform: scale(1.1);
                box-shadow: 0 0 0 8px rgba(239, 68, 68, 0);
            }
        }
        
        .check-icon.pending {
            background: #d1d5db;
            border: 3px solid #9ca3af;
        }
        
        /* Stage Boxes Container */
        .stages-pair {
            display: flex;
            gap: 10px;
            flex: 1;
        }
        
        .stage-box {
            background: #b4b4b4; /* Default gray for not started */
            color: #fff;
            padding: 12px;
            border-radius: 4px;
            flex: 1;
            position: relative;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            min-height: 80px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.3s ease;
        }
        
        /* Clickable stages have pointer cursor and hover effect */
        .stage-box.clickable {
            cursor: pointer;
        }
        
        .stage-box.clickable:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        
        /* Non-clickable stages are dimmed */
        .stage-box.disabled {
            opacity: 0.6;
            cursor: default;
        }
        
        /* COMPLETED stages - Dark Blue */
        .stage-box.done {
            background: #21385b !important;
            color: #fff;
        }
        
        /* CURRENT/IN PROGRESS stages - Green */
        .stage-box.current {
            background: #00b45d !important;
            color: #fff;
        }
        
        /* PENDING/NOT STARTED stages - Gray */
        .stage-box.pending {
            background: #b4b4b4;
            color: #fff;
        }
        
        .stage-name {
            font-size: 11px;
            line-height: 1.3;
            font-weight: 600;
            margin-bottom: 8px;
            padding-right: 25px;
        }
        
        .stage-link {
            font-size: 10px;
            text-decoration: underline;
            opacity: 0.9;
            cursor: pointer;
            color: inherit;
        }
        
        .stage-link:hover {
            opacity: 1;
        }
        
        .stage-num {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 14px;
            font-weight: 700;
        }
        
        /* Final Text */
        .final-text {
            max-width: 900px;
            margin: 60px auto;
            padding: 0 40px;
        }
        
        .final-text p {
            font-size: 16px;
            line-height: 1.8;
            text-align: justify;
            margin-bottom: 20px;
        }
        
        .final-text a {
            color: #0066cc;
            font-weight: 700;
            text-decoration: underline;
        }
        
        /* Footer */
        .footer {
            padding: 15px 20px;
        }

        .footer-links {
            flex-direction: column;
            gap: 8px;
            font-size: 12px;
        }
        
        .footer ul {
            list-style: none;
            max-width: 900px;
            margin: 0 auto;
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }
        
        .footer li {
            margin: 0;
        }
        
        .footer a {
            color: #284162;
            text-decoration: underline;
            font-size: 14px;
        }
        
        .footer a:hover {
            color: #0066cc;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header {
                padding: 15px 20px;
            }
            
            .header-logo {
                height: 40px;
            }
            
            .track-bar {
                padding: 0 10px;
            }
            
            .track-btn {
                font-size: 13px;
                padding: 8px 15px;
            }
            
            .timeline::before {
                left: 22px;
            }
            
            .check-icon {
                width: 24px;
                height: 24px;
                font-size: 14px;
                margin-left: 10px;
            }
            
            .stages-pair {
                gap: 8px;
            }
            
            .stage-box {
                min-height: 70px;
                padding: 10px;
            }
            
            .stage-name {
                font-size: 10px;
            }
            
            .stage-link {
                font-size: 9px;
            }
            
            .stage-num {
                font-size: 12px;
            }
            
            .hero-title {
                font-size: 32px;
                padding: 0 20px;
            }
            
            h1 {
                font-size: 28px;
            }
            
            .stages h2 {
                font-size: 26px;
            }
            
            .header, .track-bar, .breadcrumb, .main-content, .stages, .video-wrap, .final-text, .footer {
                padding-left: 20px;
                padding-right: 20px;
            }
            
            .video-wrap iframe {
                height: 350px;
            }
        }
        
        @media (max-width: 480px) {
            .header {
                padding: 10px 15px;
            }
            
            .header-logo {
                height: 35px;
            }
            
            .track-bar {
                padding: 0 5px;
            }
            
            .track-btn {
                font-size: 12px;
                padding: 6px 12px;
            }
        }
        
        .canada-logo {
            text-align: right;
            margin-top: 20px;
        }
        
        .canada-logo img {
            height: 30px;
        }

        /* Add notification for admin-activated stages */
        .new-stage-notification {
            background: #e3f2fd;
            border: 2px solid #2196f3;
            padding: 15px;
            margin: 20px 0;
            border-radius: 8px;
            text-align: center;
        }
        
        .new-stage-notification h3 {
            color: #1976d2;
            margin-bottom: 10px;
        }
        
        .new-stage-notification p {
            color: #424242;
            margin: 0;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <img src="../assets/images/uploads/clients/canada_flaag_with_text.svg" alt="Government of Canada" class="header-logo">
    </div>
    
    <!-- Track Bar -->
    <div class="track-bar">
        <span class="track-btn">Track the application</span>
    </div>
    
    <!-- Breadcrumb -->
    <div class="breadcrumb"><a href="https://www.canada.ca/" style="color: #333; text-decoration: none; cursor: pointer;">Main screen &lt;</a></div>
    
    <!-- Hero Section -->
    <div class="hero">
        <img src="../assets/images/uploads/clients/banner.png" alt="Official File Tracking Website">
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <h1>Welcome to the Immigration and Asylum File Tracking Website</h1>
        
        <p>You can closely and continuously track your file through this website, which allows you to view all the stages your application goes through and stay informed about the updates and procedures carried out on it, based on the information received from the official authorities responsible for processing immigration and resettlement files.</p>
        
        <div class="highlight-box">
            <p>This is the official website for tracking the file status, and the data cannot be modified or altered in any way. All information is displayed directly from the official Canadian government authorities, in accordance with the file's status and the stage it is going through.</p>
        </div>
        
        <p>Refugees are working hard to rebuild their lives in Canada, striving to create a better future for themselves and their families by integrating into Canadian society, adapting to a new culture, and taking advantage of the opportunities available in education, employment, and housing, so they can live with dignity and contribute to the community that welcomed them.</p>
    </div>
    
    <!-- Video Section -->
    <div class="video-wrap">
        <iframe src="https://www.youtube.com/embed/xHjlzlS_7Ns" frameborder="0" allowfullscreen></iframe>
    </div>
    
    <!-- Case Stages Section -->
    <div class="stages">
        <h2>Case Stages</h2>
        <p class="stages-desc">The percentage represents the number of stages completed out of the total active stages of file processing with the Canadian government, as shown in the list below</p>
        
        <!-- Optional: Show notification for new stages (commented out since updated_at column doesn't exist) -->
        <?php
        // Uncomment this section after adding 'updated_at' column to stages table
        /*
        $recentlyActivated = fetchAll("SELECT COUNT(*) as count FROM stages WHERE client_id = ? AND is_active = 1 AND updated_at > DATE_SUB(NOW(), INTERVAL 7 DAY)", [$clientId]);
        if (isset($recentlyActivated[0]['count']) && $recentlyActivated[0]['count'] > 0) {
            echo '<div class="new-stage-notification">
                    <h3>🎉 New Stages Available!</h3>
                    <p>The administration has activated new stages in your application process. You can now view the updated timeline below.</p>
                  </div>';
        }
        */
        ?>
        
        <!-- Progress Circle -->
        <a href="client_file_details.php?client_id=<?= $clientId ?>" class="progress-link">
            <div class="progress-wrap">
                <div class="circle"><?= $progressPercentage ?>%</div>
                <div class="file-label">FILE MEMBERS (<?= $totalStages ?> Total Stages)</div>
            </div>
        </a>
        
        <!-- Timeline -->
        <div class="timeline">
            <?php
            try {
                if (!empty($stages)) {
                    $total = count($stages);
                    for ($i = 0; $i < $total; $i += 2) {
                        $stage1 = $stages[$i];
                        $stage2 = isset($stages[$i + 1]) ? $stages[$i + 1] : null;
                        
                        // Determine if stage is clickable (completed OR current)
                        $isClickable1 = ($stage1['is_completed'] == 1 || $stage1['is_current'] == 1);
                        
                        // Determine status and color for first stage
                        if ($stage1['is_completed'] == 1) {
                            $statusClass1 = 'done' . ($isClickable1 ? ' clickable' : ' disabled');
                            $checkClass = 'done';
                            $checkIcon = '✓';
                        } elseif ($stage1['is_current'] == 1) {
                            $statusClass1 = 'current' . ($isClickable1 ? ' clickable' : ' disabled');
                            $checkClass = 'current';
                            $checkIcon = '⟳';
                        } else {
                            $statusClass1 = 'pending disabled'; // Not started = gray and not clickable
                            $checkClass = 'pending';
                            $checkIcon = '';
                        }
                        
                        // Determine status and color for second stage
                        $statusClass2 = 'pending disabled'; // Default
                        $isClickable2 = false;
                        
                        if ($stage2) {
                            $isClickable2 = ($stage2['is_completed'] == 1 || $stage2['is_current'] == 1);
                            
                            if ($stage2['is_completed'] == 1) {
                                $statusClass2 = 'done' . ($isClickable2 ? ' clickable' : ' disabled');
                            } elseif ($stage2['is_current'] == 1) {
                                $statusClass2 = 'current' . ($isClickable2 ? ' clickable' : ' disabled');
                            } else {
                                $statusClass2 = 'pending disabled';
                            }
                        }
                        
                        echo '<div class="timeline-row">';
                        echo '<div class="check-icon ' . $checkClass . '">' . $checkIcon . '</div>';
                        
                        // Debug: Add a comment to see if current stage is detected
                        if ($checkClass === 'current') {
                            echo '<!-- CURRENT STAGE DETECTED: ' . $stage1['stage_order'] . ' -->';
                        }
                        
                        echo '<div class="stages-pair">';
                        
                        // First stage
                        echo '<div class="stage-box ' . $statusClass1 . '">';
                        echo '<div class="stage-name">' . htmlspecialchars($stage1['stage_name_en'] ?? $stage1['stage_name']) . '</div>';
                        
                        // Only show link if clickable
                        if ($isClickable1) {
                            // Check if this stage has an external link
                            if (isset($stageLinks[$stage1['stage_order']])) {
                                echo '<a href="' . $stageLinks[$stage1['stage_order']] . '" target="_blank" class="stage-link">View Details</a>';
                            } else {
                                echo '<a href="stage-details.php?stage=' . $stage1['stage_order'] . '" class="stage-link">View Details</a>';
                            }
                        } else {
                            echo '<span class="stage-link" style="opacity: 0.5; cursor: default; pointer-events: none;">Not Available</span>';
                        }
                        
                        echo '<div class="stage-num">' . $stage1['stage_order'] . '</div>';
                        echo '</div>';
                        
                        // Second stage (if exists)
                        if ($stage2) {
                            echo '<div class="stage-box ' . $statusClass2 . '">';
                            echo '<div class="stage-name">' . htmlspecialchars($stage2['stage_name_en'] ?? $stage2['stage_name']) . '</div>';
                            
                            // Only show link if clickable
                            if ($isClickable2) {
                                // Check if this stage has an external link
                                if (isset($stageLinks[$stage2['stage_order']])) {
                                    echo '<a href="' . $stageLinks[$stage2['stage_order']] . '" target="_blank" class="stage-link">View Details</a>';
                                } else {
                                    echo '<a href="stage-details.php?stage=' . $stage2['stage_order'] . '" class="stage-link">View Details</a>';
                                }
                            } else {
                                echo '<span class="stage-link" style="opacity: 0.5; cursor: default; pointer-events: none;">Not Available</span>';
                            }
                            
                            echo '<div class="stage-num">' . $stage2['stage_order'] . '</div>';
                            echo '</div>';
                        }
                        
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<div style="text-align:center; color:#e74c3c; padding:40px;">
                            <h3>No active stages available</h3>
                            <p>Please wait for the administration to activate your application stages.</p>
                          </div>';
                }
            } catch (Exception $e) {
                echo '<div style="text-align:center; color:#e74c3c;">Error loading stages: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
        </div>
    </div>
    
    <!-- Final Text -->
    <div class="final-text">
        <p>Upon the client's arrival in Canada, the current file tracking journey will be considered fully and conclusively completed. At this stage, all updates and notifications provided by this system will come to an end, and the tracking will no longer be active or accessible, as it will be permanently cancelled.</p>
        
        <p>In order to continue following up on their procedures and next steps within Canada, the client will be required to download the official government application through the following link: <a href="https://www.canada.ca/en/mobile.html">Click Here</a></p>
        
        <p>This government application enables the client to access the most up-to-date official information and to track their processes and services in a secure and reliable manner. It ensures that they remain directly connected with the official Canadian authorities, while also providing the necessary guidance and support to help them build a new life and settle successfully in Canadian society</p>
    </div>
    
    <!-- Footer -->
    <div class="footer">
        <ul class="footer-links">
            <li><a href="https://www.canada.ca/en/social.html">Social media</a></li>
            <li><a href="https://design.canada.ca/about/">About Canada.ca</a></li>
            <li><a href="https://www.canada.ca/en/transparency/terms.html">Terms and conditions</a></li>
            <li><a href="https://www.canada.ca/en/transparency/privacy.html">Privacy</a></li>
            <li><a href="logout.php" class="logout-btn">Logout</a></li>
        </ul>
    </div>
    
    <div class="canada-logo">
        <img src="../assets/images/uploads/clients/canada_footer_1.png" alt="Canada">
    </div>
</body>
</html>