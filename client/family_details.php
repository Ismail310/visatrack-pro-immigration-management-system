<?php
require_once '../config/config.php';

// Get family member ID from URL parameter
$memberId = isset($_GET['member_id']) ? (int)$_GET['member_id'] : null;

if (!$memberId) {
    header('Location: login.php');
    exit;
}

// Fetch family member data with client information
$sql = "SELECT fm.*, c.diplomatic_mission 
        FROM family_members fm 
        LEFT JOIN clients c ON fm.client_id = c.id 
        WHERE fm.id = ?";
$member = fetchOne($sql, [$memberId]);

if (!$member) {
    header('Location: login.php');
    exit;
}

// Fetch documents specifically for this family member
$documents = fetchAll("SELECT * FROM family_member_documents WHERE family_member_id = ? ORDER BY created_at DESC", [$memberId]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>More Details</title>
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

        /* More Details Header */
        .details-header {
            background: #34495e;
            color: white;
            padding: 15px 40px;
            font-size: 16px;
            font-weight: bold;
        }

        .back-button {
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .back-button:hover {
            background: rgba(255,255,255,0.3);
        }

        /* Main Container */
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px;
            background: #f8f9fa;
            min-height: calc(100vh - 200px);
        }

        /* Family Member Photo Section */
        .photo-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .member-photo {
            width: 150px;
            height: 180px;
            border-radius: 12px;
            object-fit: cover;
            border: 3px solid #ddd;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .photo-placeholder {
            width: 150px;
            height: 180px;
            border-radius: 12px;
            background: #f0f0f0;
            border: 3px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            color: #666;
            margin: 0 auto;
        }

        /* Details Grid */
        .details-section {
            background: white;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-size: 14px;
            color: #333;
            font-weight: normal;
            flex-shrink: 0;
            min-width: 180px;
        }

        .detail-value {
            font-size: 14px;
            color: #333;
            font-weight: bold;
            text-align: right;
            word-break: break-word;
        }

        .detail-value.not-available {
            color: #999;
            font-style: italic;
            font-weight: normal;
        }

        /* Documents Section */
        .documents-divider {
            height: 3px;
            background: #34495e;
            margin: 30px 0 20px 0;
        }

        .documents-title {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            margin-bottom: 20px;
        }

        .documents-subtitle {
            font-size: 13px;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .documents-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .document-card {
            background: #e9ecef;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .document-card:hover {
            background: #dee2e6;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-decoration: none;
            color: inherit;
        }

        .document-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .pdf-icon {
            width: 40px;
            height: 40px;
            background: #dc3545;
            color: white;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }

        .document-name {
            font-size: 13px;
            color: #333;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .document-date {
            font-size: 12px;
            color: #666;
        }

        .no-documents {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 40px;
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

        .footer-brand .canada-text {
            font-weight: bold;
            color: #333;
            font-size: 16px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header {
                padding: 15px 20px;
            }

            .header-logo {
                height: 40px;
            }

            .details-header {
                padding: 12px 20px;
                font-size: 14px;
            }

            .container {
                padding: 20px;
            }

            .member-photo,
            .photo-placeholder {
                width: 120px;
                height: 150px;
            }

            .photo-placeholder {
                font-size: 50px;
            }

            .details-section {
                padding: 20px;
            }

            .detail-row {
                flex-direction: row;
                justify-content: space-between;
                align-items: flex-start;
                gap: 10px;
                padding: 10px 0;
            }

            .detail-label {
                min-width: 120px;
                font-size: 12px;
                flex-shrink: 0;
            }

            .detail-value {
                text-align: right;
                font-size: 12px;
                word-break: break-word;
            }

            .documents-grid {
                grid-template-columns: 1fr;
            }

            .footer {
                padding: 15px 20px;
            }

            .footer-links {
                flex-direction: column;
                gap: 10px;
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
        <img src="../assets/images/uploads/clients/canada_flaag_with_text.svg" alt="Government of Canada" class="header-logo">
    </div>

    <!-- More Details Header -->
    <div class="details-header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <button onclick="goBack()" class="back-button">← Back</button>
            <span>More Details</span>
            <div style="width: 60px;"></div> <!-- Spacer for centering -->
        </div>
    </div>

    <!-- Main Container -->
    <div class="container">
        <!-- Family Member Photo -->
        <div class="photo-section">
            <?php if ($member['photo']): ?>
                <img src="../assets/images/uploads/<?= htmlspecialchars($member['photo']) ?>" 
                     alt="Family Member Photo" class="member-photo">
            <?php else: ?>
                <div class="photo-placeholder">👤</div>
            <?php endif; ?>
        </div>

        <!-- Family Member Details -->
        <div class="details-section">
            <div class="detail-row">
                <div class="detail-label">Full Name</div>
                <div class="detail-value"><?= htmlspecialchars($member['full_name']) ?></div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Date of Birth</div>
                <div class="detail-value">
                    <?php if ($member['birth_date'] && $member['birth_date'] != '0000-00-00'): ?>
                        <?= date('d-m-Y', strtotime($member['birth_date'])) ?>
                    <?php else: ?>
                        <span class="not-available">Not Available</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">National Number | Passport</div>
                <div class="detail-value">
                    <?php if ($member['national_number']): ?>
                        <?= htmlspecialchars($member['national_number']) ?>
                    <?php else: ?>
                        <span class="not-available">Not Available</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Nationality</div>
                <div class="detail-value">
                    <?php if ($member['nationality']): ?>
                        <?= htmlspecialchars($member['nationality']) ?>
                    <?php else: ?>
                        <span class="not-available">Not Available</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Place of Residence</div>
                <div class="detail-value">
                    <?php if ($member['residence_place']): ?>
                        <?= htmlspecialchars($member['residence_place']) ?>
                    <?php else: ?>
                        <span class="not-available">Not Available</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Marital Status</div>
                <div class="detail-value">
                    <?php if ($member['marital_status']): ?>
                        <?= htmlspecialchars($member['marital_status']) ?>
                    <?php else: ?>
                        <span class="not-available">Not Available</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Position in Family</div>
                <div class="detail-value">
                    <?php if ($member['relationship_type']): ?>
                        <?= htmlspecialchars($member['relationship_type']) ?>
                    <?php else: ?>
                        <span class="not-available">Not Available</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Education Level</div>
                <div class="detail-value">
                    <?php if ($member['education_level']): ?>
                        <?= htmlspecialchars($member['education_level']) ?>
                    <?php else: ?>
                        <span class="not-available">Not Available</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Field of Study</div>
                <div class="detail-value">
                    <?php if ($member['study_field']): ?>
                        <?= htmlspecialchars($member['study_field']) ?>
                    <?php else: ?>
                        <span class="not-available">Not Available</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Current Occupation</div>
                <div class="detail-value">
                    <?php if ($member['current_job']): ?>
                        <?= htmlspecialchars($member['current_job']) ?>
                    <?php else: ?>
                        <span class="not-available">Not Available</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Previous Workplace</div>
                <div class="detail-value">
                    <?php if ($member['previous_workplace']): ?>
                        <?= htmlspecialchars($member['previous_workplace']) ?>
                    <?php else: ?>
                        <span class="not-available">Not Available</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Health Status</div>
                <div class="detail-value">
                    <?php if ($member['health_status']): ?>
                        <?= htmlspecialchars($member['health_status']) ?>
                    <?php else: ?>
                        <span class="not-available">Not Available</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Religion and Sect</div>
                <div class="detail-value">
                    <?php if ($member['religion_sect']): ?>
                        <?= htmlspecialchars($member['religion_sect']) ?>
                    <?php else: ?>
                        <span class="not-available">Not Available</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Role in File</div>
                <div class="detail-value">
                    <?php if ($member['file_status_type']): ?>
                        <?= htmlspecialchars($member['file_status_type']) ?>
                    <?php else: ?>
                        <span class="not-available">Not Available</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Documents Section -->
        <div class="documents-divider"></div>
        
        <div class="documents-title">Personal Documents</div>
        <div class="documents-subtitle">
            The family member's personal documents submitted to<br>
            Immigration, Refugees and Citizenship Canada (IRCC)
        </div>

        <?php if (!empty($documents)): ?>
            <div class="documents-grid">
                <?php foreach ($documents as $document): ?>
                <a href="../assets/images/uploads/<?= htmlspecialchars($document['file_path']) ?>" 
                   target="_blank" class="document-card">
                    <div class="document-icon">
                        <div class="pdf-icon">PDF</div>
                    </div>
                    <div class="document-name"><?= htmlspecialchars($document['document_name_ar']) ?></div>
                    <div class="document-date">
                        <?php if ($document['uploaded_date'] && $document['uploaded_date'] != '0000-00-00'): ?>
                            <?= date('d-m-Y', strtotime($document['uploaded_date'])) ?>
                        <?php else: ?>
                            <?= date('d-m-Y', strtotime($document['created_at'])) ?>
                        <?php endif; ?>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-documents">
                No documents have been uploaded for this family member yet.
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <div class="footer">
        <ul class="footer-links">
            <li><a href="#">Social media</a></li>
            <li><a href="#">About Canada.ca</a></li>
            <li><a href="#">Terms and conditions</a></li>
            <li><a href="#">Privacy</a></li>
            <li><a href="logout.php" class="logout-btn">Logout</a></li>
        </ul>
        <!-- <div class="footer-brand">
            <span class="canada-text">Canada</span>
        </div> -->


    <div class="canada-logo">
            <img src="../assets/images/uploads/clients/canada_footer_1.png" alt="Canada">
     </div>
    </div>

    <script>
        function goBack() {
            // Try to go back to the previous page
            if (window.history.length > 1) {
                window.history.back();
            } else {
                // Fallback: redirect to the client details page
                window.location.href = 'client_file_details.php?client_id=<?= $member['client_id'] ?>';
            }
        }
    </script>
</body>
</html>