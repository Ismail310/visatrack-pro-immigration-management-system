<?php
// register.php
require_once '../config/config.php'; // Line 3

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التحقق من وجود license_number المؤقت
if (!isset($_SESSION['temp_license_number'])) {
    header('Location: check-license.php');
    exit;
}

if (isset($_SESSION['client_id'])) {
    header('Location: index.php');
    exit;
}

$licenseNumber = $_SESSION['temp_license_number'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $trackingNumber = isset($_POST['tracking_number']) ? trim($_POST['tracking_number']) : '';
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $birthDate = isset($_POST['birth_date']) ? $_POST['birth_date'] : '';
    $nationalId = isset($_POST['national_id']) ? trim($_POST['national_id']) : '';
    $nationality = isset($_POST['nationality']) ? trim($_POST['nationality']) : '';
    
    // File number is derived from tracking number for the database query
    
    if (empty($trackingNumber) || empty($name) || empty($birthDate) || empty($nationalId) || empty($nationality)) {
        $error = 'All fields are required';
    } else {
        try {
            // Get the client based on license number AND tracking number
            // Join is still needed as client details are in a separate table (cd)
            $client = fetchOne(
                "SELECT cd.*, c.* FROM clients c 
                LEFT JOIN client_details cd ON c.id = cd.client_id 
                WHERE c.license_number = ? AND c.tracking_number = ?",
                [$licenseNumber, $trackingNumber]
            );
            
            if (!$client) {
                // Generic error for security
                $error = 'Invalid file number, license number, or data mismatch.';
            } else {
                // Verify the submitted data against the client's record
                $errors = [];
                
                // Name check (case-insensitive and trimmed)
                if (strtolower(trim($name)) !== strtolower(trim($client['full_name'] ?? ''))) {
                    $errors[] = 'Name does not match';
                }
                
                // Birth Date check (exact match on date strings)
                if ($birthDate !== ($client['birth_date'] ?? '')) {
                    $errors[] = 'Date of birth does not match';
                }
                
                // National ID/Passport check (trimmed)
                if (trim($nationalId) !== trim($client['national_passport_number'] ?? '')) {
                    $errors[] = 'National ID/Passport does not match';
                }
                
                // Nationality check (case-insensitive and trimmed)
                if (strtolower(trim($nationality)) !== strtolower(trim($client['nationality'] ?? ''))) {
                    $errors[] = 'Nationality does not match';
                }
                
                if (count($errors) > 0) {
                    // Generic error if any field fails verification
                    $error = 'Invalid file number, license number, or data mismatch.';
                    
                } else {
                    // Success! Login
                    unset($_SESSION['temp_license_number']);
                    
                    $_SESSION['client_id'] = $client['id'];
                    $_SESSION['client_name'] = $client['full_name'];
                    $_SESSION['tracking_number'] = $client['tracking_number'];
                    $_SESSION['client_photo'] = $client['photo'] ?? '';
                    
                    query("UPDATE clients SET updated_at = NOW() WHERE id = ?", [$client['id']]);
                    
                    header('Location: index.php');
                    exit;
                }
            }
        } catch (Exception $e) {
            $error = 'System error: A database connection error occurred.';
            // In a production environment, avoid showing $e->getMessage() to the user
            error_log('Registration Error: ' . $e->getMessage()); 
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <title>Government of Canada</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            background: #f5f5f5;
        }

        /* --- Header Styles for Responsiveness --- */
        .header {
            background: #fff;
            border-bottom: 4px solid #ccc;
            padding: 5px 5%; /* Use percentage for padding */
            display: flex;
            justify-content: flex-start;
            align-items: center; /* Center item vertically */
        }
        
        .header-logo {
            height: 50px; /* Base height for logo */
            max-width: 100%; /* Ensure it doesn't overflow container */
            width: auto;
        }

        /* Original styles kept for context, you can delete if not used */
        .gov-header {
            background: white;
            border-bottom: 3px solid #d9d9d9;
            padding: 20px 40px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .flag {
            width: 50px;
            height: 50px;
            background: #ff0000;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .flag::before {
            content: '\1F341';
            font-size: 28px;
            position: absolute;
        }

        .gov-title {
            font-size: 22px;
            font-weight: 400;
            color: #333;
        }
        /* --- End of Header Styles --- */

        .main-content {
            max-width: 750px;
            margin: 60px auto;
            padding: 0 40px;
        }

        .alert-error {
            background: #f3e9e9;
            border-left: 4px solid #d3080c;
            padding: 15px 20px;
            margin-bottom: 25px;
            color: #333;
        }

        .form-group {
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }

        /* Updated selector to target both text and the *new* date text input */
        input[type="text"],
        input[type="date"] { 
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #333;
            border-radius: 4px;
            font-size: 16px;
            background: white;
            color: #333;
        }

        input:focus {
            outline: none;
            border-color: #26374a;
            box-shadow: 0 0 0 3px rgba(38, 55, 74, 0.2);
        }

        .help-text {
            margin: 40px 0;
            font-size: 16px;
            line-height: 1.6;
            color: #333;
        }

        .help-text a {
            color: #284162;
            text-decoration: underline;
            cursor: pointer; /* Added for clarity */
        }

        .btn {
            padding: 14px 30px;
            background: #26374a;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn:hover {
            background: #1c2d3f;
        }

        /* --- Footer Styles --- */
        .footer {
            background: #f5f5f5;
            border-top: 3px solid #d9d9d9;
            margin-top: 80px;
            padding: 40px;
            transition: background 0.3s; /* Smooth transition for background change */
        }
        
        /* New style for contact info background */
        .contact-footer {
            background: #26374a; /* Matches the login button background */
            color: white;
        }

        .footer-links {
            max-width: 750px;
            margin: 0 auto;
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 15px;
        }
        
        /* Canada Logo */
        .canada-logo {
            text-align: right;
            margin-top: 20px;
        }
        
        .canada-logo img {
            height: 30px;
        }

        .footer-links a {
            color: #284162;
            text-decoration: underline;
            font-size: 16px;
        }
        
        /* Style for links inside the new contact-footer */
        .contact-footer .footer-links a {
            color: white; /* Change link color to white for contrast */
        }

        @media (max-width: 768px) {
            .gov-header {
                padding: 15px 20px;
            }

            .main-content {
                padding: 0 20px;
                margin: 40px auto;
            }

            .flag {
                width: 40px;
                height: 40px;
            }

            .gov-title {
                font-size: 18px;
            }
            
            /* Make header logo smaller on small screens */
            .header-logo {
                height: 40px; 
            }
            
            .header {
                padding: 5px 20px;
            }
        }
        
        .contact-info {
            font-size: 18px;
            font-weight: bold;
            line-height: 2;
        }

        /* New CSS to style the icon */
        .contact-info .fa-solid {
            /* Add space to the right of the icon */
            margin-right: 10px; 
        }
        .contact-footer .contact-info a { 
            color: white; 
            text-decoration: none; 
        }

        .contact-info .fa-solid {
            margin-right: 10px; 
            color: white; 
        }
        

    </style>
</head>
<body>
    <div class="header">
        <img src="../assets/images/uploads/clients/canada_flaag_with_text.svg" alt="Government of Canada" class="header-logo">
    </div>
    

    <div class="main-content">
        <?php if ($error): ?>
            <div class="alert-error">
                <strong>Error:</strong> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="tracking_number">File Number *</label>
                <input type="text" 
                       id="tracking_number"
                       name="tracking_number" 
                       placeholder="TN-2025-001"
                       value="<?= isset($_POST['tracking_number']) ? htmlspecialchars($_POST['tracking_number']) : '' ?>"
                       required 
                       autofocus>
            </div>

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" 
                       id="name"
                       name="name" 
                       value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="nationality">Nationality</label>
                <input type="text" 
                       id="nationality"
                       name="nationality" 
                       value="<?= isset($_POST['nationality']) ? htmlspecialchars($_POST['nationality']) : '' ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="birth_date">Date of Birth</label>
                <input type="text" 
                       id="birth_date"
                       name="birth_date"
                       placeholder="YYYY-MM-DD (e.g., 1990-01-15)"
                       value="<?= isset($_POST['birth_date']) ? htmlspecialchars($_POST['birth_date']) : '' ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="national_id">National ID / Passport Number</label>
                <input type="text" 
                       id="national_id"
                       name="national_id" 
                       value="<?= isset($_POST['national_id']) ? htmlspecialchars($_POST['national_id']) : '' ?>"
                       required>
            </div>

            <div class="help-text">
                Please login using the personal information that was used to open your file.<br><br>
                If you forgot your information or there is an error, you can contact us by clicking <a href="#" id="contact-link"><strong>here</strong></a>.
            </div>

            <button type="submit" class="btn">Login</button>
        </form>
    </div>

    <footer class="footer" id="main-footer">
        <ul class="footer-links" id="default-links">
            <li><a href="https://www.canada.ca/en/social.html">Social media</a></li>
            <li><a href="https://design.canada.ca/about/">About Canada.ca</a></li>
            <li><a href="https://www.canada.ca/en/transparency/terms.html">Terms and conditions</a></li>
            <li><a href="https://www.canada.ca/en/transparency/privacy.html">Privacy</a></li>
            <li><a href="logout.php" class="logout-btn">Logout</a></li>
        </ul>
        
        

        <div id="contact-info-container" style="display: none; text-align: center;" class="contact-info">
            <p>
                <i class="fa-solid fa-envelope"></i> <a href="mailto:media@cic.gc.ca">media@cic.gc.ca</a>
            </p>
            <p>
                <i class="fa-solid fa-phone"></i> <a href="tel:18882422100">1-888-242-2100</a>
            </p>
        </div>
        
        
        <div class="canada-logo">
            <img src="../assets/images/uploads/clients/canada_footer_1.png" alt="Canada">
        </div>
    </footer>
    
    <script>
        document.getElementById('contact-link').addEventListener('click', function(e) {
            e.preventDefault(); // Stop the link from trying to navigate
            
            const footer = document.getElementById('main-footer');
            const defaultLinks = document.getElementById('default-links');
            const contactInfoContainer = document.getElementById('contact-info-container');
            
            // 1. Change the background of the footer
            footer.classList.add('contact-footer');
            
            // 2. Hide the default links
            defaultLinks.style.display = 'none';
            
            // 3. Show the new contact information
            contactInfoContainer.style.display = 'block';
            
            // Optional: Scroll to the footer to show the change immediately
            footer.scrollIntoView({ behavior: 'smooth' });
        });
    </script>
</body>
</html>