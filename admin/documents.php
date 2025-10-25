<?php
require_once '../config/config.php';
checkSession();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect(BASE_URL . 'admin/index.php');
}

$clientId = (int)$_GET['id'];

// جلب بيانات العميل
$client = fetchOne("SELECT c.*, cd.full_name FROM clients c LEFT JOIN client_details cd ON c.id = cd.client_id WHERE c.id = ?", [$clientId]);

if (!$client) {
    $_SESSION['error'] = 'العميل غير موجود';
    redirect(BASE_URL . 'admin/index.php');
}

// جلب جميع الوثائق
$documents = fetchAll("SELECT * FROM documents WHERE client_id = ? ORDER BY created_at DESC", [$clientId]);

$success = '';
$error = '';

// معالجة إضافة وثيقة جديدة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_document'])) {
    try {
        // التحقق من رفع الملف
        if (!isset($_FILES['document_file']) || $_FILES['document_file']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('يرجى اختيار ملف للوثيقة');
        }

        // رفع الملف
        $file = $_FILES['document_file'];
        $allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
        
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $allowedTypes)) {
            throw new Exception('نوع الملف غير مدعوم. يرجى رفع PDF أو صورة');
        }
        
        if ($file['size'] > 10 * 1024 * 1024) { // 10MB
            throw new Exception('حجم الملف كبير جداً. الحد الأقصى 10MB');
        }
        
        // إنشاء اسم فريد للملف
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = uniqid() . '_' . time() . '.' . $extension;
        $uploadDir = UPLOAD_PATH . 'documents/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $uploadFile = $uploadDir . $fileName;
        
        if (!move_uploaded_file($file['tmp_name'], $uploadFile)) {
            throw new Exception('فشل رفع الملف');
        }
        
        // إدخال بيانات الوثيقة في قاعدة البيانات
        $sql = "INSERT INTO documents (client_id, document_name_ar, document_name_en, sent_date, entry_date, file_path) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        query($sql, [
            $clientId,
            cleanInput($_POST['document_name_ar']),
            cleanInput($_POST['document_name_en']),
            $_POST['sent_date'] ?: null,
            $_POST['entry_date'] ?: date('Y-m-d'),
            'documents/' . $fileName
        ]);
        
        $success = 'تم إضافة الوثيقة بنجاح!';
        $documents = fetchAll("SELECT * FROM documents WHERE client_id = ? ORDER BY created_at DESC", [$clientId]);
        
    } catch (Exception $e) {
        $error = $e->getMessage();
        if (isset($uploadFile) && file_exists($uploadFile)) {
            unlink($uploadFile);
        }
    }
}

// معالجة تحديث وثيقة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_document'])) {
    try {
        $documentId = (int)$_POST['document_id'];
        
        $sql = "UPDATE documents SET 
                document_name_ar = ?, 
                document_name_en = ?, 
                sent_date = ?, 
                entry_date = ?
                WHERE id = ? AND client_id = ?";
        
        query($sql, [
            cleanInput($_POST['edit_document_name_ar']),
            cleanInput($_POST['edit_document_name_en']),
            $_POST['edit_sent_date'] ?: null,
            $_POST['edit_entry_date'] ?: null,
            $documentId,
            $clientId
        ]);
        
        $success = 'تم تحديث الوثيقة بنجاح!';
        $documents = fetchAll("SELECT * FROM documents WHERE client_id = ? ORDER BY created_at DESC", [$clientId]);
        
    } catch (Exception $e) {
        $error = 'حدث خطأ أثناء التحديث: ' . $e->getMessage();
    }
}

// معالجة حذف وثيقة
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    try {
        $documentId = (int)$_GET['delete'];
        $document = fetchOne("SELECT * FROM documents WHERE id = ? AND client_id = ?", [$documentId, $clientId]);
        
        if ($document) {
            // حذف الملف من السيرفر
            $filePath = UPLOAD_PATH . $document['file_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            
            // حذف السجل من قاعدة البيانات
            query("DELETE FROM documents WHERE id = ?", [$documentId]);
            
            $success = 'تم حذف الوثيقة بنجاح!';
            $documents = fetchAll("SELECT * FROM documents WHERE client_id = ? ORDER BY created_at DESC", [$clientId]);
        }
    } catch (Exception $e) {
        $error = 'حدث خطأ أثناء الحذف: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الوثائق - <?= htmlspecialchars($client['full_name'] ?: $client['file_name']) ?></title>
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
            max-width: 1400px;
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
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        .client-info-bar {
            background: white;
            border-radius: 15px;
            padding: 20px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .client-name-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .client-avatar {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid #e2e8f0;
        }

        .client-avatar-placeholder {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: #f1f5f9;
            border: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .client-name {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
        }

        .client-id {
            font-size: 13px;
            color: #64748b;
        }

        .documents-count {
            background: #3b82f6;
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
        }

        .add-document-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select {
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-input-label {
            background: #f8f9fa;
            border: 2px dashed #cbd5e0;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            display: block;
        }

        .file-input-label:hover {
            border-color: #3b82f6;
            background: #f0f7ff;
        }

        .file-input-label.has-file {
            border-color: #10b981;
            background: #ecfdf5;
        }

        .file-input {
            display: none;
        }

        .file-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .file-text {
            font-size: 14px;
            color: #64748b;
        }

        .file-name {
            font-size: 13px;
            color: #10b981;
            font-weight: 600;
            margin-top: 10px;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #2c3e50;
        }

        .btn-secondary:hover {
            background: #cbd5e0;
        }

        .documents-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .document-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .document-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            border-color: #3b82f6;
        }

        .document-header {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .document-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            flex-shrink: 0;
        }

        .icon-pdf {
            background: #fee2e2;
            color: #dc2626;
        }

        .icon-image {
            background: #dbeafe;
            color: #2563eb;
        }

        .document-info {
            flex: 1;
            min-width: 0;
        }

        .document-name {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
            word-wrap: break-word;
        }

        .document-name-en {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 10px;
            word-wrap: break-word;
        }

        .document-meta {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .meta-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: #64748b;
        }

        .meta-label {
            font-weight: 600;
        }

        .document-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
        }

        .action-btn {
            flex: 1;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }

        .btn-download {
            background: #10b981;
            color: white;
        }

        .btn-download:hover {
            background: #059669;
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

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .empty-icon {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-text {
            font-size: 18px;
            color: #64748b;
            margin-bottom: 10px;
        }

        .empty-subtext {
            font-size: 14px;
            color: #94a3b8;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 15px;
            padding: 30px;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
        }

        .modal-title {
            font-size: 22px;
            font-weight: 600;
            color: #2c3e50;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 28px;
            cursor: pointer;
            color: #64748b;
            line-height: 1;
        }

        .close-modal:hover {
            color: #2c3e50;
        }

        /* Loading Spinner */
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .loading-overlay.active {
            display: flex;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 6px solid #f3f3f3;
            border-top: 6px solid #10b981;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-text {
            color: white;
            font-size: 18px;
            font-weight: 600;
            margin-top: 20px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                text-align: center;
            }

            .client-info-bar {
                flex-direction: column;
                text-align: center;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .documents-grid {
                grid-template-columns: 1fr;
            }

            .document-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
        <div class="loading-text">جاري حفظ الوثيقة...<br>يرجى الانتظار</div>
    </div>

    <div class="header">
        <h1>📎 إدارة الوثائق - <?= htmlspecialchars($client['full_name'] ?: $client['file_name']) ?></h1>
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

        <!-- Client Info Bar -->
        <div class="client-info-bar">
            <div class="client-name-section">
                <?php if ($client['photo']): ?>
                    <img src="../assets/images/uploads/<?= htmlspecialchars($client['photo']) ?>" 
                         alt="صورة العميل" class="client-avatar">
                <?php else: ?>
                    <div class="client-avatar-placeholder">👤</div>
                <?php endif; ?>
                <div>
                    <div class="client-name"><?= htmlspecialchars($client['full_name'] ?: $client['file_name']) ?></div>
                    <div class="client-id">رقم التتبع: <?= htmlspecialchars($client['tracking_number']) ?></div>
                </div>
            </div>
            <div class="documents-count">
                📄 عدد الوثائق: <?= count($documents) ?>
            </div>
        </div>

        <!-- Add Document Section -->
        <div class="add-document-section">
            <div class="section-title">➕ إضافة وثيقة جديدة</div>
            
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="add_document" value="1">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>اسم الوثيقة بالعربي *</label>
                        <input type="text" name="document_name_ar" required placeholder="مثال: جواز السفر">
                    </div>

                    <div class="form-group">
                        <label>اسم الوثيقة بالإنجليزي</label>
                        <input type="text" name="document_name_en" placeholder="Example: Passport">
                    </div>

                    <div class="form-group">
                        <label>تاريخ الإرسال من العميل</label>
                        <input type="date" name="sent_date">
                    </div>

                    <div class="form-group">
                        <label>تاريخ الإدخال في النظام</label>
                        <input type="date" name="entry_date" value="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="form-group full-width">
                        <label>رفع الوثيقة * (PDF أو صورة، حتى 10MB)</label>
                        <div class="file-input-wrapper">
                            <label for="documentFile" class="file-input-label" id="fileLabel">
                                <div class="file-icon">📄</div>
                                <div class="file-text">اضغط هنا لاختيار الملف</div>
                                <div class="file-name" id="fileName"></div>
                            </label>
                            <input type="file" id="documentFile" name="document_file" class="file-input" 
                                   accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 25px;">
                    <button type="submit" class="btn btn-primary">💾 حفظ الوثيقة</button>
                </div>
            </form>
        </div>

        <!-- Documents List -->
        <?php if (empty($documents)): ?>
            <div class="empty-state">
                <div class="empty-icon">📂</div>
                <div class="empty-text">لا توجد وثائق حالياً</div>
                <div class="empty-subtext">قم بإضافة أول وثيقة للعميل من النموذج أعلاه</div>
            </div>
        <?php else: ?>
            <div class="documents-grid">
                <?php foreach ($documents as $doc): ?>
                    <?php
                    $fileExt = strtolower(pathinfo($doc['file_path'], PATHINFO_EXTENSION));
                    $isPDF = ($fileExt === 'pdf');
                    $iconClass = $isPDF ? 'icon-pdf' : 'icon-image';
                    $icon = $isPDF ? '📄' : '🖼️';
                    ?>
                    <div class="document-card">
                        <div class="document-header">
                            <div class="document-icon <?= $iconClass ?>">
                                <?= $icon ?>
                            </div>
                            <div class="document-info">
                                <div class="document-name"><?= htmlspecialchars($doc['document_name_ar']) ?></div>
                                <?php if ($doc['document_name_en']): ?>
                                    <div class="document-name-en"><?= htmlspecialchars($doc['document_name_en']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="document-meta">
                            <?php if ($doc['sent_date']): ?>
                                <div class="meta-row">
                                    <span class="meta-label">📅 تاريخ الإرسال:</span>
                                    <span><?= formatDate($doc['sent_date']) ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if ($doc['entry_date']): ?>
                                <div class="meta-row">
                                    <span class="meta-label">📝 تاريخ الإدخال:</span>
                                    <span><?= formatDate($doc['entry_date']) ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="meta-row">
                                <span class="meta-label">⏰ تاريخ الإضافة:</span>
                                <span><?= formatDate($doc['created_at'], 'd-m-Y H:i') ?></span>
                            </div>
                        </div>

                        <div class="document-actions">
                            <a href="../assets/images/uploads/<?= htmlspecialchars($doc['file_path']) ?>" 
                               download class="action-btn btn-download">
                                ⬇️ تحميل
                            </a>
                            <button class="action-btn btn-edit" onclick="openEditModal(<?= htmlspecialchars(json_encode($doc)) ?>)">
                                ✏️ تعديل
                            </button>
                            <button class="action-btn btn-delete" 
                                    onclick="if(confirm('هل أنت متأكد من حذف هذه الوثيقة؟')) location.href='?id=<?= $clientId ?>&delete=<?= $doc['id'] ?>'">
                                🗑️ حذف
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">✏️ تعديل الوثيقة</h3>
                <button type="button" class="close-modal" onclick="closeEditModal()">×</button>
            </div>
            
            <form method="POST">
                <input type="hidden" name="update_document" value="1">
                <input type="hidden" name="document_id" id="editDocId">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>اسم الوثيقة بالعربي *</label>
                        <input type="text" name="edit_document_name_ar" id="editNameAr" required>
                    </div>

                    <div class="form-group">
                        <label>اسم الوثيقة بالإنجليزي</label>
                        <input type="text" name="edit_document_name_en" id="editNameEn">
                    </div>

                    <div class="form-group">
                        <label>تاريخ الإرسال من العميل</label>
                        <input type="date" name="edit_sent_date" id="editSentDate">
                    </div>

                    <div class="form-group">
                        <label>تاريخ الإدخال في النظام</label>
                        <input type="date" name="edit_entry_date" id="editEntryDate">
                    </div>
                </div>

                <div style="display: flex; gap: 15px; margin-top: 25px;">
                    <button type="submit" class="btn btn-success">💾 حفظ التغييرات</button>
                    <button type="button" class="btn btn-secondary" onclick="closeEditModal()">❌ إلغاء</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // معاينة الملف المختار
        document.getElementById('documentFile').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            const fileLabel = document.getElementById('fileLabel');
            const fileNameDiv = document.getElementById('fileName');
            
            if (fileName) {
                fileLabel.classList.add('has-file');
                fileNameDiv.textContent = '✓ ' + fileName;
            } else {
                fileLabel.classList.remove('has-file');
                fileNameDiv.textContent = '';
            }
        });

        // فتح Modal التعديل
        function openEditModal(doc) {
            document.getElementById('editDocId').value = doc.id;
            document.getElementById('editNameAr').value = doc.document_name_ar;
            document.getElementById('editNameEn').value = doc.document_name_en || '';
            document.getElementById('editSentDate').value = doc.sent_date || '';
            document.getElementById('editEntryDate').value = doc.entry_date || '';
            document.getElementById('editModal').classList.add('active');
        }

        // إغلاق Modal التعديل
        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
        }

        // إغلاق Modal عند الضغط خارجه
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        });

        // Show loading overlay when forms are submitted
        document.addEventListener('DOMContentLoaded', function() {
            // Get all forms
            const forms = document.querySelectorAll('form');
            
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    // Show loading overlay
                    document.getElementById('loadingOverlay').classList.add('active');
                });
            });
        });
    </script>
</body>
</html>