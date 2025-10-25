<?php
require_once '../config/config.php';

session_start();

// التحقق من وجود رقم التتبع المؤقت
if (!isset($_SESSION['temp_client_id']) || !isset($_SESSION['temp_tracking_number'])) {
    redirect(BASE_URL . 'client/check-license.php');
}

$clientId = $_SESSION['temp_client_id'];
$trackingNumber = $_SESSION['temp_tracking_number'];

// جلب بيانات العميل من قاعدة البيانات
$client = fetchOne("SELECT c.*, cd.* FROM clients c LEFT JOIN client_details cd ON c.id = cd.client_id WHERE c.id = ?", [$clientId]);

if (!$client) {
    unset($_SESSION['temp_client_id'], $_SESSION['temp_tracking_number']);
    redirect(BASE_URL . 'client/check-license.php');
}

$error = '';
$tempMessage = '';

if (isset($_SESSION['temp_message'])) {
    $tempMessage = $_SESSION['temp_message'];
    unset($_SESSION['temp_message']);
}

// معالجة تسجيل الدخول
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    try {
        $fullName = cleanInput($_POST['full_name']);
        $nationality = cleanInput($_POST['nationality']);
        $birthDate = $_POST['birth_date'];
        $nationalNumber = cleanInput($_POST['national_number']);
        
        // التحقق من البيانات
        if (empty($fullName) || empty($nationality) || empty($birthDate) || empty($nationalNumber)) {
            throw new Exception('جميع الحقول مطلوبة');
        }
        
        // التحقق من تطابق البيانات مع قاعدة البيانات
        if ($fullName !== $client['full_name']) {
            throw new Exception('الاسم الكامل غير متطابق مع السجلات');
        }
        
        if ($nationality !== $client['nationality']) {
            throw new Exception('الجنسية غير متطابقة مع السجلات');
        }
        
        if ($birthDate !== $client['birth_date']) {
            throw new Exception('تاريخ الميلاد غير متطابق مع السجلات');
        }
        
        if ($nationalNumber !== $client['national_passport_number']) {
            throw new Exception('الرقم الوطني/جواز السفر غير متطابق مع السجلات');
        }
        
        // تسجيل الدخول ناجح
        unset($_SESSION['temp_client_id'], $_SESSION['temp_tracking_number']);
        
        $_SESSION['client_id'] = $clientId;
        $_SESSION['client_name'] = $fullName;
        $_SESSION['tracking_number'] = $trackingNumber;
        $_SESSION['last_login'] = date('Y-m-d H:i:s');
        
        // تحديث آخر تسجيل دخول في قاعدة البيانات
        query("UPDATE clients SET updated_at = NOW() WHERE id = ?", [$clientId]);
        
        $_SESSION['success'] = 'مرحباً بك! تم تسجيل دخولك بنجاح';
        redirect(BASE_URL . 'client/index.php');
        
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - Government of Canada</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1920 1080"><rect width="1920" height="1080" fill="%234A90E2"/></svg>') no-repeat center center fixed;
            background-size: cover;
            opacity: 0.3;
        }

        .header {
            background: white;
            padding: 15px 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: relative;
            z-index: 10;
            border-bottom: 4px solid #c41e3a;
        }

        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .flag {
            width: 60px;
            height: 40px;
            background: linear-gradient(90deg, #c41e3a 0%, #c41e3a 33%, white 33%, white 66%, #c41e3a 66%, #c41e3a 100%);
            border-radius: 4px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            position: relative;
        }

        .maple-leaf {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 22px;
            color: #c41e3a;
        }

        .gov-title {
            flex: 1;
        }

        .gov-title h1 {
            font-size: 18px;
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .gov-title p {
            font-size: 14px;
            color: #64748b;
        }

        .container {
            max-width: 650px;
            margin: 50px auto;
            padding: 0 20px;
            position: relative;
            z-index: 5;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            padding: 45px 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            backdrop-filter: blur(10px);
        }

        .card-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .card-title {
            font-size: 26px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 25px;
        }

        .tracking-badge {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            border: 2px solid #cbd5e0;
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .tracking-badge span {
            font-size: 14px;
            color: #64748b;
            font-weight: 600;
        }

        .tracking-number {
            font-size: 20px;
            font-weight: 700;
            color: #2c3e50;
            letter-spacing: 1px;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        .alert-info {
            background: #dbeafe;
            color: #1e40af;
            border-left: 4px solid #3b82f6;
        }

        .info-note {
            background: #dbeafe;
            border-right: 4px solid #3b82f6;
            border-radius: 10px;
            padding: 15px 18px;
            margin-bottom: 25px;
            font-size: 13px;
            color: #1e40af;
            line-height: 1.6;
        }

        .instructions {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
            border-right: 4px solid #2c3e50;
        }

        .instructions-title {
            font-size: 14px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .instructions-text {
            font-size: 13px;
            color: #64748b;
            line-height: 1.6;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .required {
            color: #ef4444;
        }

        .form-group input {
            width: 100%;
            padding: 13px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            font-family: inherit;
            transition: all 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #2c3e50;
            box-shadow: 0 0 0 3px rgba(44, 62, 80, 0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 25px;
            box-shadow: 0 5px 20px rgba(44, 62, 80, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(44, 62, 80, 0.4);
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .back-link a {
            color: #2c3e50;
            text-decoration: none;
            font-weight: 600;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(44, 62, 80, 0.95);
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 13px;
            z-index: 10;
        }

        .footer-contact {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 8px;
            flex-wrap: wrap;
        }

        .footer-contact a {
            color: white;
            text-decoration: none;
        }

        .footer-contact a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .container {
                margin: 30px auto 80px;
            }

            .login-card {
                padding: 30px 20px;
            }

            .footer-contact {
                flex-direction: column;
                gap: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div class="flag">
                <span class="maple-leaf">🍁</span>
            </div>
            <div class="gov-title">
                <h1>Government of Canada</h1>
                <p>Gouvernement du Canada</p>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="login-card">
            <div class="card-header">
                <h2 class="card-title">تسجيل الدخول</h2>
            </div>

            <div class="tracking-badge">
                <span>رقم التتبع:</span>
                <span class="tracking-number"><?= htmlspecialchars($trackingNumber) ?></span>
            </div>

            <?php if ($tempMessage): ?>
                <div class="alert alert-info">ℹ️ <?= htmlspecialchars($tempMessage) ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="instructions">
                <div class="instructions-title">📋 قم بتسجيل الدخول باستخدام معلوماتك الشخصية التي تم فتح الملف من خلالها</div>
                <div class="instructions-text">
                    إذا نسيت المعلومات أو كان هناك خطأ يمكنك التواصل بنا من خلال الضغط 
                    <a href="#" style="color: #3b82f6; font-weight: 600;">هنا</a>
                </div>
            </div>

            <form method="POST">
                <input type="hidden" name="login" value="1">
                
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>الاسم <span class="required">*</span></label>
                        <input type="text" 
                               name="full_name" 
                               placeholder="أدخل الاسم الكامل"
                               required
                               autofocus>
                    </div>

                    <div class="form-group">
                        <label>الجنسية <span class="required">*</span></label>
                        <input type="text" 
                               name="nationality" 
                               placeholder="أدخل الجنسية"
                               required>
                    </div>

                    <div class="form-group">
                        <label>تاريخ الميلاد <span class="required">*</span></label>
                        <input type="date" 
                               name="birth_date" 
                               required>
                    </div>

                    <div class="form-group full-width">
                        <label>الرقم الوطني - رقم جواز السفر <span class="required">*</span></label>
                        <input type="text" 
                               name="national_number" 
                               placeholder="أدخل الرقم الوطني أو رقم جواز السفر"
                               required>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    Login
                </button>
            </form>

            <div class="back-link">
                <a href="check-license.php">← العودة للخلف</a>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="footer-contact">
            <a href="mailto:media@cic.gc.ca">📧 media@cic.gc.ca</a>
            <a href="tel:1-888-242-2100">📞 1-888-242-2100</a>
        </div>
        <div>© 2025 Government of Canada</div>
    </div>
</body>
</html>