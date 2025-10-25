<?php
require_once '../config/config.php';
checkSession();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect(BASE_URL . 'admin/index.php');
}

$clientId = (int)$_GET['id'];

$client = fetchOne("SELECT c.*, cd.full_name FROM clients c LEFT JOIN client_details cd ON c.id = cd.client_id WHERE c.id = ?", [$clientId]);

if (!$client) {
    $_SESSION['error'] = 'العميل غير موجود';
    redirect(BASE_URL . 'admin/index.php');
}

// جلب أقوال العميل
$statements = fetchAll("SELECT * FROM client_statements WHERE client_id = ? ORDER BY created_at DESC", [$clientId]);

$success = '';
$error = '';

// معالجة إضافة قول جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_statement'])) {
    try {
        $statementDate = cleanInput($_POST['statement_date']);
        $statementContent = cleanInput($_POST['statement_content']);
        
        if (empty($statementContent)) {
            throw new Exception('يجب كتابة محتوى الأقوال');
        }
        
        query("INSERT INTO client_statements (client_id, statement_date, statement_content) VALUES (?, ?, ?)", 
              [$clientId, $statementDate, $statementContent]);
        
        $success = 'تم إضافة الأقوال بنجاح!';
        $statements = fetchAll("SELECT * FROM client_statements WHERE client_id = ? ORDER BY created_at DESC", [$clientId]);
        
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// معالجة تحديث قول موجود
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_statement'])) {
    try {
        $statementId = (int)$_POST['statement_id'];
        $statementDate = cleanInput($_POST['statement_date']);
        $statementContent = cleanInput($_POST['statement_content']);
        
        query("UPDATE client_statements SET statement_date = ?, statement_content = ? WHERE id = ? AND client_id = ?", 
              [$statementDate, $statementContent, $statementId, $clientId]);
        
        $success = 'تم تحديث الأقوال بنجاح!';
        $statements = fetchAll("SELECT * FROM client_statements WHERE client_id = ? ORDER BY created_at DESC", [$clientId]);
        
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// معالجة حذف قول
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    try {
        $statementId = (int)$_GET['delete'];
        query("DELETE FROM client_statements WHERE id = ? AND client_id = ?", [$statementId, $clientId]);
        $_SESSION['success'] = 'تم حذف الأقوال بنجاح';
        redirect("statements.php?id=$clientId");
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
    <title>أقوال العميل - <?= htmlspecialchars($client['full_name'] ?: $client['file_name']) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            min-height: 100vh;
        }

        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 20px 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h1 {
            font-size: 24px;
            font-weight: 600;
        }

        .header-actions {
            display: flex;
            gap: 10px;
        }

        .back-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
        }

        .back-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .alert {
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        .client-info-banner {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .client-avatar {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            object-fit: cover;
            border: 3px solid #e2e8f0;
        }

        .client-avatar-placeholder {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        .client-info-text h2 {
            font-size: 22px;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .client-info-text p {
            font-size: 14px;
            color: #64748b;
        }

        .statement-form {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .form-title {
            font-size: 24px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Official Document Style */
        .document-container {
            background: #ffffff;
            border: 3px solid #2c3e50;
            border-radius: 8px;
            padding: 0;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .document-header {
            background: linear-gradient(135deg, #c41e3a 0%, #8b0000 100%);
            padding: 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 4px solid #2c3e50;
        }

        .gov-logo {
            display: flex;
            align-items: center;
            gap: 15px;
            color: white;
        }

        .flag {
            width: 60px;
            height: 40px;
            background: white;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        .gov-text {
            text-align: right;
        }

        .gov-text h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .gov-text p {
            font-size: 12px;
            opacity: 0.9;
        }

        .document-type {
            background: white;
            padding: 15px 25px;
            text-align: center;
            border-bottom: 2px solid #e2e8f0;
        }

        .document-type h4 {
            font-size: 16px;
            color: #2c3e50;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .document-titles {
            padding: 30px;
            text-align: center;
            background: linear-gradient(to bottom, #f8f9fa 0%, white 100%);
            border-bottom: 2px solid #e2e8f0;
        }

        .main-title {
            font-size: 22px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .arabic-title {
            font-size: 28px;
            font-weight: 700;
            color: #c41e3a;
            margin-bottom: 10px;
        }

        .sub-title {
            font-size: 16px;
            color: #64748b;
            font-style: italic;
        }

        .document-content {
            padding: 40px;
            min-height: 500px;
            background: white;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .form-group input[type="date"] {
            width: 100%;
            max-width: 300px;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-group input[type="date"]:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .statement-textarea {
            width: 100%;
            min-height: 400px;
            padding: 20px;
            border: 2px solid #2c3e50;
            border-radius: 0;
            font-size: 16px;
            font-family: 'Times New Roman', serif;
            line-height: 2;
            resize: vertical;
            background: white;
            transition: all 0.3s;
        }

        .statement-textarea:focus {
            outline: none;
            border-color: #c41e3a;
            box-shadow: 0 0 0 4px rgba(196, 30, 58, 0.1);
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px solid #e2e8f0;
        }

        .btn {
            padding: 14px 35px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4);
        }

        .btn-preview {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            color: white;
        }

        .btn-preview:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 92, 246, 0.4);
        }

        /* Statements History */
        .statements-history {
            margin-top: 40px;
        }

        .history-title {
            font-size: 24px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .statement-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .statement-card:hover {
            border-color: #3b82f6;
            box-shadow: 0 5px 20px rgba(59, 130, 246, 0.15);
        }

        .statement-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
        }

        .statement-date {
            font-size: 14px;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .statement-actions {
            display: flex;
            gap: 10px;
        }

        .action-btn-small {
            padding: 6px 14px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-edit {
            background: #3b82f6;
            color: white;
        }

        .btn-edit:hover {
            background: #2563eb;
        }

        .btn-delete {
            background: #ef4444;
            color: white;
        }

        .btn-delete:hover {
            background: #dc2626;
        }

        .statement-preview {
            font-size: 15px;
            color: #2c3e50;
            line-height: 1.8;
            white-space: pre-wrap;
            max-height: 200px;
            overflow-y: auto;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }

        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                text-align: center;
            }

            .document-header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }

            .document-content {
                padding: 20px;
            }

            .statement-textarea {
                min-height: 300px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media print {
            body * {
                visibility: hidden;
            }
            .document-container, .document-container * {
                visibility: visible;
            }
            .document-container {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .form-actions {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📝 أقوال العميل</h1>
        <div class="header-actions">
            <a href="view-client.php?id=<?= $clientId ?>" class="back-btn">← العودة لتفاصيل العميل</a>
            <a href="index.php" class="back-btn">🏠 لوحة التحكم</a>
        </div>
    </div>

    <div class="container">
        <?php if ($success): ?>
            <div class="alert alert-success">✅ <?= $success ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error">❌ <?= $error ?></div>
        <?php endif; ?>

        <div class="client-info-banner">
            <?php if ($client['photo']): ?>
                <img src="../assets/images/uploads/<?= htmlspecialchars($client['photo']) ?>" 
                     alt="صورة العميل" class="client-avatar">
            <?php else: ?>
                <div class="client-avatar-placeholder">👤</div>
            <?php endif; ?>
            <div class="client-info-text">
                <h2><?= htmlspecialchars($client['full_name'] ?: $client['file_name']) ?></h2>
                <p>رقم التتبع: <?= htmlspecialchars($client['tracking_number']) ?></p>
            </div>
        </div>

        <div class="statement-form">
            <h3 class="form-title">✍️ إضافة أقوال جديدة</h3>
            
            <form method="POST">
                <input type="hidden" name="add_statement" value="1">
                
                <div class="document-container">
                    <div class="document-header">
                        <div class="gov-logo">
                            <div class="flag">🍁</div>
                            <div class="gov-text">
                                <h3>Government of Canada</h3>
                                <p>Gouvernement du Canada</p>
                            </div>
                        </div>
                    </div>

                    <div class="document-type">
                        <h4>Client Statement</h4>
                    </div>

                    <div class="document-titles">
                        <div class="main-title">Due to the Submission of the Asylum Application</div>
                        <div class="arabic-title">أقوال العميل - لماذا يرغب بالسفر</div>
                        <div class="sub-title">كل عميل سيكون له نص مخصص له</div>
                    </div>

                    <div class="document-content">
                        <div class="form-group">
                            <label>📅 تاريخ الأقوال</label>
                            <input type="date" name="statement_date" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="form-group">
                            <label>📝 أقوال العميل (اكتب بالتفصيل)</label>
                            <textarea name="statement_content" class="statement-textarea" 
                                      placeholder="اكتب أقوال العميل هنا بالتفصيل...&#10;&#10;مثال:&#10;أنا المواطن [الاسم الكامل]، أرغب في تقديم طلب لجوء إلى كندا للأسباب التالية...&#10;&#10;1. الوضع الأمني في بلدي...&#10;2. التهديدات التي تعرضت لها...&#10;3. آمالي في الحياة الجديدة..." required></textarea>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        💾 حفظ الأقوال
                    </button>
                    <button type="button" onclick="window.print()" class="btn btn-preview">
                        🖨️ معاينة/طباعة
                    </button>
                </div>
            </form>
        </div>

        <?php if (!empty($statements)): ?>
            <div class="statements-history">
                <h3 class="history-title">📚 سجل الأقوال السابقة</h3>
                
                <?php foreach ($statements as $statement): ?>
                    <div class="statement-card">
                        <div class="statement-header">
                            <div class="statement-date">
                                📅 <?= formatDate($statement['statement_date'], 'd-m-Y') ?>
                            </div>
                            <div class="statement-actions">
                                <button onclick="editStatement(<?= htmlspecialchars(json_encode($statement, JSON_UNESCAPED_UNICODE)) ?>)" 
                                        class="action-btn-small btn-edit">
                                    ✏️ تعديل
                                </button>
                                <button onclick="deleteStatement(<?= $statement['id'] ?>)" 
                                        class="action-btn-small btn-delete">
                                    🗑️ حذف
                                </button>
                            </div>
                        </div>
                        <div class="statement-preview">
                            <?= nl2br(htmlspecialchars($statement['statement_content'])) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">📝</div>
                <p>لم يتم إضافة أي أقوال بعد</p>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function editStatement(statement) {
            // تحديث النموذج بالبيانات المراد تعديلها
            const form = document.querySelector('form');
            form.innerHTML = `
                <input type="hidden" name="update_statement" value="1">
                <input type="hidden" name="statement_id" value="${statement.id}">
            ` + form.innerHTML.replace('name="add_statement"', '');
            
            document.querySelector('input[name="statement_date"]').value = statement.statement_date;
            document.querySelector('textarea[name="statement_content"]').value = statement.statement_content;
            document.querySelector('.form-title').innerHTML = '✏️ تعديل الأقوال';
            document.querySelector('.btn-primary').innerHTML = '💾 تحديث الأقوال';
            
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function deleteStatement(statementId) {
            if (confirm('هل أنت متأكد من حذف هذه الأقوال؟')) {
                window.location.href = 'statements.php?id=<?= $clientId ?>&delete=' + statementId;
            }
        }
    </script>
</body>
</html>