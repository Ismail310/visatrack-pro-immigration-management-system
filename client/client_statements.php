<?php
require_once '../config/config.php';

// Get client ID from URL parameter
$clientId = isset($_GET['client_id']) ? (int)$_GET['client_id'] : (isset($_SESSION['client_id']) ? $_SESSION['client_id'] : null);

if (!$clientId) {
    header('Location: login.php');
    exit;
}

// Fetch client data
$sql = "SELECT c.*, cd.* 
        FROM clients c 
        LEFT JOIN client_details cd ON c.id = cd.client_id 
        WHERE c.id = ?";
$client = fetchOne($sql, [$clientId]);

if (!$client) {
    header('Location: login.php');
    exit;
}

// Fetch client statements
$statements = fetchAll("SELECT * FROM client_statements WHERE client_id = ? ORDER BY statement_date DESC", [$clientId]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Statement</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #b4b4b4;
            color: #333;
            line-height: 1.4;
        }

        /* Header with logo and text */
        .header {
            background: #b4b4b4;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-logo {
            height: 40px;
            width: auto;
        }

        .header-text {
            display: flex;
            flex-direction: column;
            font-size: 13px;
            color: #000;
        }

        .header-text .main-text {
            font-weight: bold;
            margin-bottom: 2px;
        }

        .header-text .sub-text {
            font-weight: normal;
        }

        .back-button {
            background: #26374a;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 3px;
            font-size: 12px;
            cursor: pointer;
            margin-left: auto;
        }

        .back-button:hover {
            background: #1a252f;
        }

        /* Blue horizontal line */
        .blue-line {
            height: 4px;
            background: #0066cc;
            width: 100%;
        }

        /* Blue background section */
        .blue-section {
            background: #284162;
            color: white;
            padding: 8px 20px;
            font-size: 14px;
            font-weight: bold;
        }

        /* Main content container */
        .content-container {
            padding: 30px 20px;
            background: #b4b4b4;
            min-height: 70vh;
        }

        /* Black bordered statement box */
        .statement-box {
            background: white;
            border: 2px solid #000;
            max-width: 800px;
            margin: 0 auto;
            min-height: 500px;
        }

        .statement-header {
            background: #b4b4b4;
            border-bottom: 1px solid #000;
            padding: 15px 20px;
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            color: #000;
        }

        .statement-content {
             background: #b4b4b4;
            padding: 20px;
            font-size: 12px;
            line-height: 1.6;
            color: #000;
            text-align: justify;
        }

        .statement-item {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }

        .statement-item:last-child {
            border-bottom: none;
        }

        .statement-meta {
            font-size: 11px;
            color: #666;
            margin-bottom: 15px;
            text-align: right;
            font-style: italic;
        }

        /* No statements */
        .no-statements {
            padding: 40px 20px;
            text-align: center;
            color: #666;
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

        .canada-footer {
            text-align: right;
            margin-top: 10px;
        }

        .canada-footer img {
            height: 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .header-logo {
                height: 35px;
            }

            .header-text {
                font-size: 12px;
            }

            .blue-section {
                padding: 6px 15px;
                font-size: 13px;
            }

            .content-container {
                padding: 20px 10px;
            }

            .statement-box {
                border: 1px solid #000;
            }

            .statement-header {
                padding: 12px 15px;
                font-size: 13px;
            }

            .statement-content {
                padding: 15px;
                font-size: 11px;
            }

            /* .footer-links {
                flex-direction: column;
                gap: 8px;
                text-align: center;
            } */
        }

        @media print {
            .back-button {
                display: none;
            }
            
            .blue-line {
                background: #000;
            }
            
            .blue-section {
                background: #000;
                color: white;
            }
        }
    </style>
</head>
<body>
    <!-- Header with logo and text -->
    <div class="header">
        <img src="../assets/images/uploads/clients/canada_flaag_with_text.svg" alt="Government of Canada" class="header-logo">
        
       
    </div>

    <!-- Blue horizontal line -->
    <div class="blue-line"></div>

    <!-- Blue section with title -->
    <div class="blue-section">
        Client Statement
    </div>

    <!-- Main content container -->
    <div class="content-container">
        <!-- Black bordered statement box -->
        <div class="statement-box">
            <div class="statement-header">
                DUE TO THE SUBMISSION OF THE ASYLUM APPLICATION
            </div>
            
            <div class="statement-content">
                <?php if (!empty($statements)): ?>
                    <?php foreach ($statements as $index => $statement): ?>
                    <div class="statement-item">
                        <div class="statement-meta">
                            Statement <?= $index + 1 ?> - Date: <?= date('F d, Y', strtotime($statement['statement_date'])) ?>
                        </div>
                        <div>
                            <?= nl2br(htmlspecialchars($statement['statement_content'])) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-statements">
                        <p>No client statements have been submitted for this application.</p>
                    </div>
                <?php endif; ?>
            </div>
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
    </div>
        
        <div class="canada-footer">
            <img src="../assets/images/uploads/clients/canada_footer_1.png" alt="Canada">
        </div>
    </div>

    <script>
        function goBack() {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                window.location.href = 'client_file_details.php?client_id=<?= $clientId ?>';
            }
        }
    </script>
</body>
</html>