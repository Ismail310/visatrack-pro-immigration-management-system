<?php
// check-license.php
require_once '../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['client_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['license_number'])) {
    $licenseNumber = trim($_POST['license_number']);
    
    if (empty($licenseNumber)) {
        $error = 'Please enter your license number';
    } else {
        try {
            // Check if license number exists
            $result = fetchOne(
                "SELECT COUNT(*) as count FROM clients WHERE license_number = ?",
                [$licenseNumber]
            );
            
            if ($result && $result['count'] > 0) {
                // License number is valid - save it in SESSION
                $_SESSION['temp_license_number'] = $licenseNumber;
                header('Location: register.php');
                exit;
            } else {
                $error = 'Invalid license number';
            }
        } catch (Exception $e) {
            $error = 'System error occurred';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Portal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            background: url('../assets/images/uploads/clients/check_licence_bg.png') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-form {
            width: 90%;
            max-width: 420px;
        }

        input[type="text"] {
            width: 100%;
            padding: 18px 24px;
            border: 3px solid #00bcd4;
            border-radius: 8px;
            font-size: 20px;
            background: transparent;
            color: white;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 500;
            letter-spacing: 2px;
        }

        input[type="text"]::placeholder {
            color: rgba(255, 255, 255, 0.7);
            letter-spacing: 2px;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #00e5ff;
            box-shadow: 0 0 20px rgba(0, 188, 212, 0.5);
        }

        button {
            width: 100%;
            padding: 18px;
            background: #21385b;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 20px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #0d1654;
            box-shadow: 0 5px 20px rgba(26, 35, 126, 0.4);
        }

        .error {
            background: rgba(244, 67, 54, 0.9);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
            font-size: 15px;
        }
    </style>
</head>
<body>
    <form method="POST" class="login-form">
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <input type="text" 
               name="license_number" 
               placeholder="R1234567"
               value="<?= isset($_POST['license_number']) ? htmlspecialchars($_POST['license_number']) : '' ?>"
               required 
               autofocus>
        
        <button type="submit">Login</button>
    </form>
</body>
</html>
