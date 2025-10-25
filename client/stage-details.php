<?php
// stage-details.php
require_once '../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['client_id'])) {
    header('Location: check-license.php');
    exit;
}

$clientId = $_SESSION['client_id'];
$stageOrder = isset($_GET['stage']) ? intval($_GET['stage']) : 1;

try {
    // Get stage details
    $stage = fetchOne("SELECT * FROM stages WHERE client_id = ? AND stage_order = ?", [$clientId, $stageOrder]);
    
    if (!$stage) {
        header('Location: index.php');
        exit;
    }
    
    // Get client details
    $client = fetchOne("SELECT c.*, cd.* FROM clients c 
                         LEFT JOIN client_details cd ON c.id = cd.client_id 
                         WHERE c.id = ?", [$clientId]);
    
} catch (Exception $e) {
    header('Location: index.php');
    exit;
}

// Determine stage status display
$statusDisplay = $stage['is_completed'] ? 'Completed' : ($stage['is_current'] ? 'In Progress' : 'Pending');
$statusColor = $stage['is_completed'] ? '#10b981' : ($stage['is_current'] ? '#ef4444' : '#9ca3af');

// Get dynamic data with fallbacks
$stageDescription = !empty($stage['stage_description']) ? $stage['stage_description'] : 'No description available for this stage yet.';
$responsibleAuthority = !empty($stage['responsible_authority']) ? $stage['responsible_authority'] : '-';
$stageInfo = !empty($stage['stage_info']) ? $stage['stage_info'] : htmlspecialchars($stage['stage_name_en'] ?? $stage['stage_name']);
$stageStatusText = !empty($stage['stage_status_text']) ? $stage['stage_status_text'] : $statusDisplay;
$internalRefNumber = !empty($stage['internal_ref_number']) ? $stage['internal_ref_number'] : ($client['tracking_number'] ?? 'N/A');
$tempTrackingNumber = !empty($stage['temp_tracking_number']) ? $stage['temp_tracking_number'] : ($client['license_number'] ?? 'N/A');
$startDate = !empty($stage['start_date']) ? date('d/m/Y', strtotime($stage['start_date'])) : ($client['case_registration_date'] ? date('d/m/Y', strtotime($client['case_registration_date'])) : 'N/A');
$completionDate = !empty($stage['completion_date_text']) ? htmlspecialchars($stage['completion_date_text']) : '';
$authorizedBy = !empty($stage['authorized_by']) ? $stage['authorized_by'] : 'Legal Advisor';

// Parse actions (split by new lines)
$asylumSeekerActions = !empty($stage['asylum_seeker_actions']) ? array_filter(explode("\n", $stage['asylum_seeker_actions'])) : [];
$lawyerActions = !empty($stage['lawyer_actions']) ? array_filter(explode("\n", $stage['lawyer_actions'])) : [];
$stageNotes = !empty($stage['stage_notes']) ? $stage['stage_notes'] : '';

// Stage 41 special fields
$paymentEntity = !empty($stage['payment_entity']) ? $stage['payment_entity'] : '';
$requiredAmount = !empty($stage['required_amount']) ? $stage['required_amount'] : '';
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stage Details - <?= htmlspecialchars($stage['stage_name_en'] ?? $stage['stage_name']) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Lato', 'Noto Kufi Arabic', Arial, sans-serif;
            background: #fff;
            color: #333;
            line-height: 1.6;
        }
        
        /* Header */
        .header {
            background: #fff;
            border-bottom: 4px solid #ccc;
            padding: 15px 40px;
            display: flex;
            justify-content: flex-start;
            align-items: center;
        }
        
        .header-logo {
            height: 50px;
            width: auto;
        }
        
        /* Navigation Bar */
        .nav-bar {
            background: #26374a;
            padding: 0;
            display: flex;
            align-items: center;
            gap: 20px;
            padding-left: 20px;
        }
        
        .nav-logo {
            height: 50px;
            width: auto;
        }
        
        .nav-btn {
            background: #26374a;
            color: #fff;
            font-size: 14px;
            font-weight: 400;
            padding: 12px 20px;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .nav-btn:hover {
            background: #1a2633;
        }
        
        .nav-btn.active {
            background: #1a2633;
        }
        
        /* Main Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px;
        }
        
        /* Stage Header */
        .stage-header {
            margin-bottom: 30px;
        }
        
        .stage-title {
            font-size: 28px;
            font-weight: 700;
            color: #000;
            margin-bottom: 20px;
        }
        
        .stage-description {
            font-size: 15px;
            line-height: 1.8;
            color: #333;
            text-align: justify;
            margin-bottom: 15px;
            white-space: pre-wrap;
        }
        

          /* Navigation Section */
        .nav-section {
            background: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
        }
        
        .nav-left {
            display: inline-block;
        }
        
        .nav-btn {
            background: #26374a;
            color: #fff;
            font-size: 14px;
            font-weight: 400;
            padding: 10px 25px;
            border: none;
            display: inline-block;
        }
        
        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .ircc-flag {
            height: 60px;
            width: auto;
        }
        
        .ircc-text {
            display: flex;
            flex-direction: column;
            line-height: 1.3;
            text-align: left;
        }
        
        .ircc-line {
            font-size: 13px;
            font-weight: 400;
            color: #000;
        }
        
        .ircc-line.bold {
            font-size: 14px;
            font-weight: 600;
        }
        
        .ircc-emblem {
            height: 70px;
            width: auto;
        }


        /* Info Grid */
        .info-grid {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin: 40px 0;
            padding: 30px 0;
            border-top: 3px solid #000;
            border-bottom: 3px solid #000;
        }
        
        .info-row {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 20px;
            align-items: baseline;
        }
        
        .info-label {
            font-size: 15px;
            font-weight: 600;
            color: #000;
        }
        
        .info-value {
            font-size: 15px;
            font-weight: 400;
            color: #333;
        }
        
        /* Actions Section */
        .actions-section {
            margin: 40px 0;
        }
        
        .action-group {
            margin-bottom: 30px;
        }
        
        .action-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .checkmark {
            width: 20px;
            height: 20px;
            background: #10b981;
            border-radius: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            flex-shrink: 0;
        }
        
        .action-label {
            font-size: 15px;
            font-weight: 600;
            color: #000;
        }
        
        /* Document Button */
        .doc-button {
            background: #fff;
            border: 2px solid #000;
            padding: 12px 30px;
            font-size: 14px;
            font-weight: 600;
            color: #000;
            cursor: pointer;
            margin: 10px 10px 10px 0;
            display: inline-block;
            transition: all 0.3s;
        }
        
        .doc-button:hover {
            background: #f5f5f5;
        }
        
        /* Text Box */
        .text-box {
            border: 2px solid #000;
            padding: 20px;
            min-height: 120px;
            margin: 15px 0;
            background: #fff;
            white-space: pre-wrap;
            line-height: 1.8;
        }
        
        .text-box-title {
            font-size: 16px;
            font-weight: 600;
            color: #000;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Footer Text */
        .footer-text {
            font-size: 14px;
            line-height: 1.8;
            color: #333;
            margin: 30px 0;
        }
        
        /* Footer */
        .footer {
            background: #f5f5f5;
            border-top: 3px solid #af3c43;
            padding: 30px 40px;
            margin-top: 60px;
        }
        
        .footer-links {
            list-style: none;
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .footer-links li {
            margin: 0;
        }
        
        .footer-links a {
            color: #284162;
            text-decoration: underline;
            font-size: 14px;
            transition: color 0.3s;
        }
        
        .footer-links a:hover {
            color: #0066cc;
        }
        
        /* Canada Logo */
        .canada-logo {
            text-align: right;
            margin-top: 20px;
        }
        
        .canada-logo img {
            height: 30px;
        }
        
        /* Back Button */
        .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #26374a;
            color: #fff;
            width: 40px;
            height: 40px;
            text-decoration: none;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            transition: background 0.3s;
            border-radius: 4px;
        }
        
        .back-button:hover {
            background: #1a2633;
        }
        
        .empty-state {
            text-align: center;
            padding: 30px;
            background: #f8f9fa;
            border-radius: 10px;
            color: #64748b;
            font-size: 14px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header {
                padding: 15px 20px;
            }
            
            .header-logo {
                height: 40px;
            }
            
            .nav-bar {
                padding-left: 15px;
                gap: 15px;
            }
            
            .nav-logo {
                height: 40px;
            }
            
            .nav-section {
                padding: 15px 20px;
            }
            
            .nav-right {
                gap: 10px;
            }
            
            .ircc-flag {
                height: 45px;
            }
            
            .ircc-line {
                font-size: 11px;
            }
            
            .ircc-line.bold {
                font-size: 12px;
            }
            
             .ircc-emblem {
                height: 70px;
                float: right; 
    /* Good practice: add some margin to the left and bottom so content isn't flush */
                margin-left: 150px;
                margin-top: -60px
                
            }
            
            .container {
                padding: 20px;
            }
            
            .stage-title {
                font-size: 22px;
            }
            
            .stage-description {
                font-size: 14px;
            }
            
            .info-grid {
                gap: 12px;
            }
            
            .info-row {
                grid-template-columns: 200px 1fr;
                gap: 15px;
            }
            
            .nav-btn {
                padding: 10px 20px;
                font-size: 13px;
            }
            
            .footer-links {
                flex-direction: column;
                gap: 15px;
            }
            
            .doc-button {
                width: 100%;
                margin: 10px 0;
            }
        }
        
        @media (max-width: 480px) {
            .header {
                padding: 10px 15px;
            }
            
            .header-logo {
                height: 35px;
            }
            
            .nav-bar {
                padding-left: 10px;
                gap: 10px;
            }
            
            .nav-logo {
                height: 35px;
            }
            
            .nav-section {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .nav-right {
                width: 100%;
            }
            
            .stage-title {
                font-size: 20px;
            }
            .ircc-flag {
                height: 50px;
                float: right; 
    /* Good practice: add some margin to the left and bottom so content isn't flush */
                margin-left: 250px;
                margin-top: -60px
            }
            
             .ircc-emblem {
                height: 70px;
                float: right; 
    /* Good practice: add some margin to the left and bottom so content isn't flush */
                margin-left: 150px;
                margin-top: -60px
                
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="../assets/images/uploads/clients/canada_flaag_with_text.svg" alt="Government of Canada" class="header-logo">
    </div>
    
    <div class="nav-section">
        <div class="nav-left">
            <span class="nav-btn">details</span>
        </div>
        <div class="nav-right">
            <?php if ($stageOrder == 4): ?>
                <img src="../assets/images/uploads/clients/ircc.png" alt="IRB Emblem" class="ircc-emblem">
            <?php elseif ($stageOrder == 8): ?>
                <img src="../assets/images/uploads/clients/ircc.png" alt="UNHCR Logo" class="ircc-emblem">
            <?php elseif ($stageOrder == 12): ?>
                <img src="../assets/images/uploads/clients/Global_affairs_canada.png" alt="IRCC Logo" class="ircc-emblem">
            <?php elseif ($stageOrder == 16): ?>
                <img src="../assets/images/uploads/clients/Society_of_translators.png" alt="UNHCR Logo" class="ircc-emblem">
             <?php elseif ($stageOrder == 18): ?>
                <img src="../assets/images/uploads/clients/Society_of_translators.png" alt="UNHCR Logo" class="ircc-emblem">
             <?php elseif ($stageOrder == 20): ?>
                <img src="../assets/images/uploads/clients/canada_border_service.png" alt="UNHCR Logo" class="ircc-emblem">
             <?php elseif ($stageOrder == 22): ?>
                <img src="../assets/images/uploads/clients/canadian_security.png" alt="UNHCR Logo" class="ircc-emblem">
                                    
             <?php elseif ($stageOrder == 24): ?>
                <img src="../assets/images/uploads/clients/royal_canadian.png" alt="UNHCR Logo" class="ircc-emblem">
                                        
             <?php elseif ($stageOrder == 28): ?>
                <img src="../assets/images/uploads/clients/united_nationell_high.png" alt="UNHCR Logo" class="ircc-emblem">
                                        
             <?php elseif ($stageOrder == 30): ?>
                <img src="../assets/images/uploads/clients/province_ontiro.png" alt="UNHCR Logo" class="ircc-emblem">
                                        
             <?php elseif ($stageOrder == 32): ?>
                <img src="../assets/images/uploads/clients/ircc.png" alt="UNHCR Logo" class="ircc-emblem">
             <?php elseif ($stageOrder == 36): ?>
                <img src="../assets/images/uploads/clients/Global_affairs_canada.png" alt="UNHCR Logo" class="ircc-emblem">
             <?php elseif ($stageOrder == 37): ?>
                <img src="../assets/images/uploads/clients/Global_affairs_canada.png" alt="UNHCR Logo" class="ircc-emblem">       
             <?php elseif ($stageOrder == 38): ?>
                <img src="../assets/images/uploads/clients/Global_affairs_canada.png" alt="UNHCR Logo" class="ircc-emblem">
             <?php elseif ($stageOrder == 32): ?>
                <img src="../assets/images/uploads/clients/ircc.png" alt="UNHCR Logo" class="ircc-emblem">
              <?php elseif ($stageOrder == 42): ?>
                <img src="../assets/images/uploads/clients/Global_affairs_canada.png" alt="UNHCR Logo" class="ircc-emblem">                       
              <?php elseif ($stageOrder == 43): ?>
                <img src="../assets/images/uploads/clients/Global_affairs_canada.png" alt="UNHCR Logo" class="ircc-emblem">                       
            <?php else: ?>
                <img src="../assets/images/uploads/clients/imigration_ircc.png" alt="Canada Flag" class="ircc-flag">
               
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        
        
        <div class="stage-header">
            <h1 class="stage-title"><?= htmlspecialchars($stage['stage_name_en'] ?? $stage['stage_name']) ?></h1>
            
            <div class="stage-description"><?= nl2br(htmlspecialchars($stageDescription)) ?></div>
        </div>
        
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Responsible Authority</div>
                <div class="info-value"><?= htmlspecialchars($responsibleAuthority) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Stage</div>
                <div class="info-value"><?= htmlspecialchars($stageInfo) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Stage Status</div>
                <div class="info-value" style="color: <?= $statusColor ?>"><?= htmlspecialchars($stageStatusText) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Internal Reference Number</div>
                <div class="info-value"><?= htmlspecialchars($internalRefNumber) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Temporary Tracking Number</div>
                <div class="info-value"><?= htmlspecialchars($tempTrackingNumber) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Start Date</div>
                <div class="info-value"><?= htmlspecialchars($startDate) ?></div>
            </div>
            <?php if (!empty($completionDate)): ?>
            <div class="info-row">
                <div class="info-label">Completion Date</div>
                <div class="info-value"><?= htmlspecialchars($completionDate) ?></div>
            </div>
            <?php endif; ?>
            <div class="info-row">
                <div class="info-label">Authorized by</div>
                <div class="info-value"><?= htmlspecialchars($authorizedBy) ?></div>
            </div>
            
            <?php if ($stageOrder == 41): ?>
                <?php if (!empty($paymentEntity)): ?>
                <div class="info-row">
                    <div class="info-label">جهة الدفع - Payment Entity</div>
                    <div class="info-value"><?= htmlspecialchars($paymentEntity) ?></div>
                </div>
                <?php endif; ?>
                <?php if (!empty($requiredAmount)): ?>
                <div class="info-row">
                    <div class="info-label">المبلغ المطلوب - Required Amount</div>
                    <div class="info-value"><?= htmlspecialchars($requiredAmount) ?></div>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        
        <div class="actions-section">
            <!-- Asylum Seeker Actions Box -->
            <div class="text-box-title">
                <div class="checkmark">✓</div>
                <div>الإجراءات المطلوبة من العميل - Asylum Seeker Actions</div>
            </div>
            <div class="text-box"><?php 
                if (!empty($asylumSeekerActions)) {
                    foreach ($asylumSeekerActions as $action) {
                        $cleanAction = trim($action);
                        if (!empty($cleanAction)) {
                            echo htmlspecialchars($cleanAction) . "\n";
                        }
                    }
                }
            ?></div>
            
            <!-- Lawyer Actions Box -->
            <div class="text-box-title">
                <div class="checkmark">✓</div>
                <div>الإجراءات المطلوبة من المحامي - Lawyer Actions</div>
            </div>
            <div class="text-box"><?php 
                if (!empty($lawyerActions)) {
                    foreach ($lawyerActions as $action) {
                        $cleanAction = trim($action);
                        if (!empty($cleanAction)) {
                            echo htmlspecialchars($cleanAction) . "\n";
                        }
                    }
                }
            ?></div>
            
            <!-- Notes Box -->
            <div class="text-box-title">
                <div class="checkmark">✓</div>
                <div>الملاحظات - Notes</div>
            </div>
            <div class="text-box"><?= !empty($stageNotes) ? nl2br(htmlspecialchars($stageNotes)) : '' ?></div>
        </div>
        
        // ... existing code ...
        
        <div class="footer-text">
            This document has been issued by Immigration, Refugees and Citizenship Canada (IRCC) and reflects the current stage of the resettlement file as of the date of its issuance.
        </div>
    </div>
    
    <div class="footer">
        <ul class="footer-links">
            <li><a href="https://www.canada.ca/en/social.html">Social media</a></li>
            <li><a href="https://design.canada.ca/about/">About Canada.ca</a></li>
            <li><a href="https://www.canada.ca/en/transparency/terms.html">Terms and conditions</a></li>
            <li><a href="https://www.canada.ca/en/transparency/privacy.html">Privacy</a></li>
        </ul>
        <div class="canada-logo">
            <img src="../assets/images/uploads/clients/canada_footer_1.png" alt="Canada">
        </div>
    </div>


    <script>
    /**
     * FIX FOR NATIVE BACK BUTTON
     * This forces the current page to be a clean, new entry in the browser's history stack.
     * This prevents server-side redirects (header('Location: ...')) from possibly
     * overwriting the previous history entry, ensuring the native Back button 
     * takes the user to the expected page.
     */
    window.history.replaceState({}, document.title, window.location.href);
    </script>
</body>
</html>