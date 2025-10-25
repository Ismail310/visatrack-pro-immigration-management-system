<?php
require_once '../config/config.php';

// Get client ID from session or parameter
$clientId = isset($_GET['client_id']) ? (int)$_GET['client_id'] : (isset($_SESSION['client_id']) ? $_SESSION['client_id'] : null);

if (!$clientId) {
    header('Location: login.php');
    exit;
}

// Fetch client data with details (optimized - single query)
$sql = "SELECT c.*, cd.* 
        FROM clients c 
        LEFT JOIN client_details cd ON c.id = cd.client_id 
        WHERE c.id = ?";
$client = fetchOne($sql, [$clientId]);

if (!$client) {
    header('Location: login.php');
    exit;
}

// Fetch family members (optimized - only needed columns)
$familyMembers = fetchAll("SELECT id, full_name, birth_date, national_number, photo, nationality FROM family_members WHERE client_id = ? ORDER BY id", [$clientId]);

// Note: Removed currentStage query as it's not used in this page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Details</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            color: #333;
            line-height: 1.4;
        }

        /* Header */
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

        /* Main Container */
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 30px 40px;
        }

        /* Page Title */
        .page-title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ddd;
        }

        /* Process Section */
        .process-section {
            margin-bottom: 30px;
        }

        .process-title {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
        }

        .process-text {
            font-size: 14px;
            line-height: 1.6;
            color: #333;
            text-align: justify;
            margin-bottom: 15px;
        }

        /* Principal Applicant Section */
        .principal-section {
            background: #2c3e50;
            color: white;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 5px;
        }

        .principal-header {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 20px;
        }

        .client-photo {
            width: 120px;
            height: 150px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid #fff;
        }

        .photo-placeholder {
            width: 120px;
            height: 150px;
            border-radius: 8px;
            background: #f0f0f0;
            border: 2px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #666;
        }

        .client-info {
            flex: 1;
        }

        .client-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-size: 12px;
            color: #bdc3c7;
            margin-bottom: 3px;
        }

        .info-value {
            font-size: 14px;
            font-weight: bold;
            color: white;
        }

        /* Outcome Badges */
        .outcome-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .outcome-accepted {
            background: #27ae60;
            color: white;
        }

        .outcome-rejected {
            background: #e74c3c;
            color: white;
        }

        .outcome-info-missing {
            background: #f39c12;
            color: white;
        }

        .outcome-processing {
            background: #3498db;
            color: white;
        }

        .outcome-pending {
            background: #f39c12;
            color: white;
        }

        .outcome-completed {
            background: #27ae60;
            color: white;
        }

        /* Approval Message */
        .approval-message {
            background: #27ae60;
            color: white;
            padding: 15px;
            border-radius: 5px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        /* Additional Details */
        .additional-details {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 12px;
            color: #666;
            margin-bottom: 3px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: bold;
            color: #333;
        }

        /* Buttons */
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #34495e;
            color: white;
        }

        .btn-primary:hover {
            background: #2c3e50;
        }

        .btn-secondary {
            background: #21385b;
            color: white;
        }

        .btn-secondary:hover {
            background: #2980b9;
        }

        /* Family Members */
        .family-section {
            margin-bottom: 40px;
        }

        .family-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .family-card {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .family-photo-section {
            text-align: center;
            padding: 20px;
            background: white;
        }

        .family-photo {
            width: 80px;
            height: 100px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid #ddd;
        }

        .family-photo-placeholder {
            width: 80px;
            height: 100px;
            border-radius: 8px;
            background: #f0f0f0;
            border: 2px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: #666;
            margin: 0 auto;
        }

        .family-info {
            padding: 15px;
            background: #f8f9fa;
        }

        .family-detail {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 13px;
        }

        .family-detail-label {
            font-weight: bold;
            color: #333;
        }

        .family-detail-value {
            color: #666;
        }

        .family-more-btn {
            background: #34495e;
            color: white;
            border: none;
            padding: 6px 12px;
            font-size: 10px;
            text-transform: uppercase;
            border-radius: 3px;
            cursor: pointer;
            margin-top: 10px;
        }

        .family-more-btn:hover {
            background: #2c3e50;
        }

        /* Disclaimer */
        .disclaimer {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
            margin-bottom: 30px;
            border-radius: 5px;
        }

        .disclaimer p {
            margin-bottom: 10px;
            font-size: 13px;
            line-height: 1.5;
        }

        /* Footer */
        .footer {
            background: #f5f5f5;
            border-top: 3px solid #af3c43;
            padding: 20px 40px;
            margin-top: 40px;
        }

        .footer-links {
            max-width: 900px;
            margin: 0 auto;
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            list-style: none;
        }

        .footer-links a {
            color: #333;
            text-decoration: underline;
            font-size: 14px;
        }

        .footer-links a:hover {
            color: #0066cc;
        }

        .footer-brand {
            text-align: right;
            margin-top: 15px;
        }

        .footer-brand img {
            height: 25px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            .header {
                padding: 10px 15px;
            }

            .header-logo {
                height: 40px;
            }

            .page-title {
                font-size: 20px;
                margin-bottom: 15px;
            }

            .process-section {
                margin-bottom: 20px;
            }

            .process-title {
                font-size: 14px;
            }

            .process-text {
                font-size: 13px;
            }

            .principal-section {
                padding: 15px;
            }

            .principal-header {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 15px;
            }

            .client-photo,
            .photo-placeholder {
                width: 100px;
                height: 120px;
            }

            .client-name {
                font-size: 16px;
                margin-bottom: 15px;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .info-row {
                display: flex;
                flex-direction: row !important;
                justify-content: space-between;
                align-items: flex-start;
                gap: 10px;
            }

            .info-label {
                font-size: 10px;
                flex-shrink: 0;
                min-width: 60px;
            }

            .info-value {
                font-size: 12px;
                text-align: right;
                word-break: break-word;
            }

            .approval-message {
                padding: 12px;
                font-size: 13px;
                margin-bottom: 15px;
            }

            .section-title {
                font-size: 14px;
                margin-bottom: 12px;
            }

            .details-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .detail-item {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 10px;
                padding: 8px 0;
                border-bottom: 1px solid #eee;
            }

            .detail-label {
                font-size: 11px;
                flex-shrink: 0;
                min-width: 80px;
            }

            .detail-value {
                font-size: 12px;
                text-align: right;
                word-break: break-word;
            }

            .action-buttons {
                flex-direction: column;
                gap: 10px;
            }

            .btn {
                padding: 12px 20px;
                font-size: 11px;
                text-align: center;
            }

            .family-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .family-photo,
            .family-photo-placeholder {
                width: 70px;
                height: 85px;
            }

            .family-detail {
                justify-content: space-between;
                margin-bottom: 8px;
                font-size: 12px;
            }

            .family-detail-label {
                font-size: 11px;
                font-weight: bold;
                flex-shrink: 0;
            }

            .family-detail-value {
                font-size: 11px;
                text-align: right;
                color: #666;
                word-break: break-word;
            }

            .family-more-btn {
                padding: 8px 15px;
                font-size: 9px;
            }

            .disclaimer {
                padding: 15px;
            }

            .disclaimer p {
                font-size: 12px;
            }

            .footer {
                padding: 15px 20px;
            }

            .footer-links {
                flex-direction: column;
                gap: 8px;
                font-size: 12px;
            }
        }

        /* Extra small screens */
        @media (max-width: 480px) {
            .container {
                padding: 10px;
            }

            .principal-section {
                padding: 12px;
            }

            .client-photo,
            .photo-placeholder {
                width: 90px;
                height: 110px;
            }

            .info-grid {
                gap: 10px;
            }

            .info-value {
                font-size: 12px;
            }

            .details-grid {
                gap: 12px;
            }

            .family-photo-section {
                padding: 15px;
            }

            .family-info {
                padding: 12px;
            }
        }
           .canada-logo {
            text-align: right;
            margin-top: 20px;
        }
        
        .canada-logo img {
            height: 30px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <img src="../assets/images/uploads/clients/canada_flaag_with_text.svg" alt="Government of Canada" class="header-logo" loading="lazy">
    </div>

    <!-- Main Container -->
    <div class="container">
        <!-- Page Title -->
        <h1 class="page-title">File Details</h1>

        <!-- Documentation Process -->
        <div class="process-section">
            <h2 class="process-title">Documentation Process and Settlement Information</h2>
            <div class="process-text">
                <?php if ($currentStage && $currentStage['details']): ?>
                    <?= nl2br(htmlspecialchars($currentStage['details'])) ?>
                <?php else: ?>
                    The documentation process includes accurately recording all required data and information, and securely storing it in the designated file. This comprehensive file serves as the primary reference to support the asylum application, providing a clear record of the journey from initial personal information for each individual.
                <?php endif; ?>
            </div>
        </div>

        <!-- Principal Applicant -->
        <div class="principal-section">
            <h3 style="margin-bottom: 15px; font-size: 16px;">Principal Applicant</h3>
            
            <div class="principal-header">
                <?php if ($client['photo']): ?>
                    <img src="../assets/images/uploads/<?= htmlspecialchars($client['photo']) ?>" 
                         alt="Client Photo" class="client-photo" loading="lazy">
                <?php else: ?>
                    <div class="photo-placeholder">👤</div>
                <?php endif; ?>
                
                <div class="client-info">
                    <div class="client-name"><?= htmlspecialchars($client['full_name'] ?: $client['file_name']) ?></div>
                    
                    <div class="info-grid">
                        <div class="info-row">
                            <div class="info-label">File Registered Under</div>
                            <div class="info-value"><?= htmlspecialchars($client['file_name']) ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Diplomatic Mission In</div>
                            <div class="info-value"><?= htmlspecialchars($client['diplomatic_mission'] ?: 'Canadian Embassy - Beirut, Lebanon') ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Tracking Number</div>
                            <div class="info-value"><?= htmlspecialchars($client['tracking_number']) ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">File Category</div>
                            <div class="info-value"><?= htmlspecialchars($client['file_category'] ?: 'Resettlement - Refugee Protection') ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">File Type</div>
                            <div class="info-value"><?= htmlspecialchars($client['file_type'] ?: 'Government-Assisted Refugee (GAR)') ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Case Registration Date</div>
                            <div class="info-value"><?= $client['case_registration_date'] ? date('d F Y', strtotime($client['case_registration_date'])) : 'Not specified' ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">File Opening Date</div>
                            <div class="info-value"><?= $client['file_open_date'] ? date('d F Y', strtotime($client['file_open_date'])) : 'Not specified' ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">File Status</div>
                            <div class="info-value">
                                <?php
                                $statusMapping = [
                                    'processing' => 'قيد المراجعة',
                                    'completed' => 'مكتمل', 
                                    'rejected' => 'توقف'
                                ];
                                echo $statusMapping[$client['file_status']] ?? 'قيد المراجعة';
                                ?>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Final Decision Date</div>
                            <div class="info-value">
                                <?php 
                                if ($client['final_decision_date']) {
                                    // Try to parse as date, if fails show as text
                                    $timestamp = strtotime($client['final_decision_date']);
                                    if ($timestamp !== false) {
                                        echo date('d F Y', $timestamp);
                                    } else {
                                        echo htmlspecialchars($client['final_decision_date']);
                                    }
                                } else {
                                    echo 'Not Available';
                                }
                                ?>
                            </div>
                        </div>
                        <?php if ($client['result']): ?>
                        <div class="info-row">
                            <div class="info-label">Outcome</div>
                            <div class="info-value">
                                <?php if ($client['result'] == 'processing'): ?>
                                    <span class="outcome-badge outcome-processing">Under Review</span>
                                <?php elseif ($client['result'] == 'pending'): ?>
                                    <span class="outcome-badge outcome-pending">Pending</span>
                                <?php elseif ($client['result'] == 'completed'): ?>
                                    <span class="outcome-badge outcome-completed">Completed</span>
                                <?php elseif ($client['result'] == 'rejected'): ?>
                                    <span class="outcome-badge outcome-rejected">Rejected</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- DEBUG: Show what we have -->
            <?php if (false): // Set to false to hide debug ?>
            <div style="background: #fff3cd; color: #856404; padding: 10px; margin: 10px 0; border: 1px solid #ffc107; border-radius: 5px; font-size: 12px;">
                <strong>DEBUG INFO:</strong><br>
                Result: <?= htmlspecialchars($client['result'] ?? 'NULL') ?><br>
                Notes: <?= htmlspecialchars($client['notes'] ?? 'NULL') ?><br>
                Show Notes: <?= htmlspecialchars($client['show_notes'] ?? 'NULL') ?><br>
                Notes Empty? <?= empty($client['notes']) ? 'YES' : 'NO' ?><br>
                Show Notes == 1? <?= ($client['show_notes'] == 1) ? 'YES' : 'NO' ?>
            </div>
            <?php endif; ?>

            <!-- Admin Notes for All Results -->
            <?php if ($client['notes'] && $client['show_notes']): ?>
                <div class="approval-message" style="background: <?php 
                    if ($client['result'] == 'processing') echo '#3498db';
                    elseif ($client['result'] == 'pending') echo '#f39c12';
                    elseif ($client['result'] == 'completed') echo '#27ae60';
                    elseif ($client['result'] == 'rejected') echo '#e74c3c';
                    else echo '#3498db';
                ?>;">
                    <?= nl2br(htmlspecialchars($client['notes'])) ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Additional Details -->
        <div class="additional-details">
            <h2 class="section-title">ADDITIONAL DETAILS</h2>
            <div class="details-grid">
                <?php if ($client['birth_date']): ?>
                <div class="detail-item">
                    <div class="detail-label">Date of Birth</div>
                    <div class="detail-value"><?= date('d-m-Y', strtotime($client['birth_date'])) ?></div>
                </div>
                <?php endif; ?>
                
                <?php if ($client['nationality']): ?>
                <div class="detail-item">
                    <div class="detail-label">Nationality</div>
                    <div class="detail-value"><?= htmlspecialchars($client['nationality']) ?></div>
                </div>
                <?php endif; ?>
                
                <?php if ($client['national_passport_number']): ?>
                <div class="detail-item">
                    <div class="detail-label">National Number | Passport</div>
                    <div class="detail-value"><?= htmlspecialchars($client['national_passport_number']) ?></div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="client_details_full.php?client_id=<?= $clientId ?>" class="btn btn-primary">More Details</a>
            <a href="client_statements.php?client_id=<?= $clientId ?>" class="btn btn-secondary">Client Statement</a>
        </div>

        <!-- Family Members -->
        <?php if (!empty($familyMembers)): ?>
        <div class="family-section">
            <h2 class="section-title">Family Members</h2>
            <div class="family-grid">
                <?php foreach ($familyMembers as $member): ?>
                <div class="family-card">
                    <div class="family-photo-section">
                        <?php if ($member['photo']): ?>
                            <img src="../assets/images/uploads/<?= htmlspecialchars($member['photo']) ?>" 
                                 alt="Family Member" class="family-photo" loading="lazy">
                        <?php else: ?>
                            <div class="family-photo-placeholder">👤</div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="family-info">
                        <div class="family-detail">
                            <span class="family-detail-label">Name</span>
                            <span class="family-detail-value"><?= htmlspecialchars($member['full_name']) ?></span>
                        </div>
                        
                        <?php if ($member['birth_date']): ?>
                        <div class="family-detail">
                            <span class="family-detail-label">Date of Birth</span>
                            <span class="family-detail-value"><?= date('d-m-Y', strtotime($member['birth_date'])) ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($member['national_number']): ?>
                        <div class="family-detail">
                            <span class="family-detail-label">National Number | Passport</span>
                            <span class="family-detail-value"><?= htmlspecialchars($member['national_number']) ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <div class="family-detail">
                            <span class="family-detail-label">Nationality</span>
                            <span class="family-detail-value"><?= htmlspecialchars($client['nationality'] ?: 'PALESTINIAN') ?></span>
                        </div>
                        
                        <button class="family-more-btn" onclick="location.href='family_details.php?member_id=<?= $member['id'] ?>'">
                            More Details
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Disclaimer -->
        <div class="disclaimer">
            <p>No external party, including the site administrator, can view or modify the content of this page</p>
            <p>The information displayed here is retrieved directly from the central system of the Canadian government</p>
        </div>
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
        <!-- <div class="footer-brand">
            <span style="font-weight: bold; color: #333;">Canada</span>
        </div> -->
    </div>
    
    <div class="canada-logo">
            <img src="../assets/images/uploads/clients/canada_footer_1.png" alt="Canada" loading="lazy">
     </div>
    
</body>
</html>