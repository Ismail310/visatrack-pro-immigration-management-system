<?php
require_once '../config/config.php';
checkSession();

$error = '';
$success = '';
$showPreview = false;
$savedClientId = null;

// معالجة النموذج عند الإرسال
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = getDB();
        $db->beginTransaction();
        
        // رفع الصورة
        $photoPath = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $photoPath = uploadImage($_FILES['photo'], 'clients');
            if (!$photoPath) {
                throw new Exception('فشل رفع الصورة. تأكد من أن الملف صورة ولا يتجاوز 5MB');
            }
        }
        
        // إدخال بيانات العميل الأساسية
        $sql = "INSERT INTO clients (
            photo, file_name, license_number, diplomatic_mission, tracking_number,
            file_category, file_type, case_registration_date, file_open_date,
            file_status, final_decision_date, result, notes,
            show_decision_date, show_result, show_notes
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $photoPath,
            cleanInput($_POST['file_name']),
            cleanInput($_POST['license_number']),
            cleanInput($_POST['diplomatic_mission']),
            cleanInput($_POST['tracking_number']),
            cleanInput($_POST['file_category']),
            cleanInput($_POST['file_type']),
            $_POST['case_registration_date'] ?: null,
            $_POST['file_open_date'] ?: null,
            $_POST['file_status'],
            $_POST['final_decision_date'] ?: null,
            $_POST['result'] ?: null,
            cleanInput($_POST['notes']),
            isset($_POST['show_decision_date']) ? 1 : 0,
            isset($_POST['show_result']) ? 1 : 0,
            isset($_POST['show_notes']) ? 1 : 0
        ]);
        
        $clientId = lastInsertId();
        
        // إدخال التفاصيل الإضافية
        $sql = "INSERT INTO client_details (
            client_id, full_name, birth_date, national_passport_number,
            nationality, residence_place, marital_status, family_order,
            education_level, study_field, current_job, previous_workplace,
            health_status, religion_sect, file_status_type
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $clientId,
            cleanInput($_POST['full_name']),
            $_POST['birth_date'] ?: null,
            cleanInput($_POST['national_passport_number']),
            cleanInput($_POST['nationality']),
            cleanInput($_POST['residence_place']),
            $_POST['marital_status'] ?: null,
            $_POST['family_order'] ?: null,
            cleanInput($_POST['education_level']),
            cleanInput($_POST['study_field']),
            cleanInput($_POST['current_job']),
            cleanInput($_POST['previous_workplace']),
            cleanInput($_POST['health_status']),
            cleanInput($_POST['religion_sect']),
            $_POST['file_status_type'] ?: null
        ]);
        
        // إنشاء 60 مرحلة تلقائياً من stage_templates (optimized for Hostinger)
        try {
            $templates = fetchAll("SELECT stage_name, stage_name_en, stage_order, is_active FROM stage_templates ORDER BY stage_order ASC");
            
            if (!empty($templates)) {
                // Prepare bulk insert for better performance
                $stageInsertSql = "INSERT INTO stages (client_id, stage_name, stage_name_en, stage_order, is_completed, is_current, is_active, show_details) VALUES ";
                $stageValues = [];
                $stageParams = [];
                
                foreach ($templates as $template) {
                    $stageValues[] = "(?, ?, ?, ?, 0, 0, ?, 1)";
                    $stageParams[] = $clientId;
                    $stageParams[] = $template['stage_name'];
                    $stageParams[] = $template['stage_name_en'];
                    $stageParams[] = $template['stage_order'];
                    $stageParams[] = $template['is_active'];
                }
                
                // Execute bulk insert (much faster than 60 individual inserts)
                $stageInsertSql .= implode(", ", $stageValues);
                $stmt = $db->prepare($stageInsertSql);
                $stmt->execute($stageParams);
            }
        } catch (Exception $e) {
            // Log error but don't fail client creation
            error_log("Stage creation failed for client $clientId: " . $e->getMessage());
        }
        
        $db->commit();
        $success = 'تم إضافة العميل بنجاح!';
        $savedClientId = $clientId;
        $showPreview = true;
        
    } catch (Exception $e) {
        $db->rollBack();
        $error = 'حدث خطأ: ' . $e->getMessage();
        
        // حذف الصورة إذا تم رفعها
        if ($photoPath) {
            deleteFile($photoPath);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة عميل - نظام إدارة قضايا الهجرة</title>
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
        }

        .header h1 {
            font-size: 24px;
            font-weight: 600;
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
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-title {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 25px;
            text-align: center;
        }

        .page-title h2 {
            font-size: 24px;
            color: #2c3e50;
        }

        .alert {
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-error {
            background: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }

        .alert-success {
            background: #efe;
            color: #3c3;
            border: 1px solid #cfc;
        }

        .form-card {
            background: white;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 20px;
            color: #2c3e50;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
        }

        .photo-upload-section {
            text-align: center;
            margin-bottom: 35px;
            padding: 30px;
            background: #f8f9fa;
            border-radius: 12px;
            border: 2px dashed #cbd5e0;
        }

        .photo-preview {
            width: 150px;
            height: 150px;
            margin: 0 auto 20px;
            border-radius: 12px;
            overflow: hidden;
            border: 3px solid #e2e8f0;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            color: #cbd5e0;
        }

        .photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .upload-btn {
            background: #2c3e50;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .upload-btn:hover {
            background: #34495e;
            transform: translateY(-2px);
        }

        #photoInput {
            display: none;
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
            font-size: 14px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #2c3e50;
            box-shadow: 0 0 0 3px rgba(44, 62, 80, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .status-options {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .status-option {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .status-option input[type="radio"] {
            cursor: pointer;
        }

        .status-option.processing {
            border-color: #3b82f6;
            background: #dbeafe;
        }

        .status-option.completed {
            border-color: #10b981;
            background: #d1fae5;
        }

        .status-option.rejected {
            border-color: #ef4444;
            background: #fee2e2;
        }

        .visibility-group {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 10px;
        }

        .toggle-switch {
            position: relative;
            width: 50px;
            height: 26px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: #cbd5e0;
            transition: 0.3s;
            border-radius: 26px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 3px;
            bottom: 3px;
            background: white;
            transition: 0.3s;
            border-radius: 50%;
        }

        .toggle-switch input:checked + .toggle-slider {
            background: #10b981;
        }

        .toggle-switch input:checked + .toggle-slider:before {
            transform: translateX(24px);
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #2c3e50;
            color: white;
        }

        .btn-primary:hover {
            background: #34495e;
            transform: translateY(-2px);
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-success:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .success-message {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .success-icon {
            font-size: 60px;
            margin-bottom: 20px;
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
                gap: 15px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
        <div class="loading-text">جاري إنشاء العميل وإعداد المراحل...<br>قد تستغرق العملية بضع ثوان</div>
    </div>

    <div class="header">
        <h1>إضافة عميل جديد</h1>
        <a href="index.php" class="back-btn">← العودة للوحة التحكم</a>
    </div>

    <div class="container">
        <?php if ($success): ?>
            <div class="success-message">
                <div class="success-icon">✅</div>
                <h2 style="color: #10b981; margin-bottom: 15px;">تم إضافة العميل بنجاح!</h2>
                <p style="color: #64748b; margin-bottom: 25px;">تم حفظ بيانات العميل في النظام</p>
                <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                    <a href="index.php" class="btn btn-primary" style="text-decoration: none;">
                        العودة للوحة التحكم
                    </a>
                    <a href="view-client.php?id=<?= $savedClientId ?>" class="btn btn-primary" style="text-decoration: none;">
                        عرض تفاصيل العميل
                    </a>
                    <a href="add-client.php" class="btn btn-success" style="text-decoration: none;">
                        إضافة عميل جديد
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="page-title">
                <h2>معلومات مقدم الطلب الأساسي</h2>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>

            <form id="clientForm" method="POST" enctype="multipart/form-data">
                <div class="form-card">
                    <div class="photo-upload-section">
                        <div class="photo-preview" id="photoPreview">👤</div>
                        <button type="button" class="upload-btn" onclick="document.getElementById('photoInput').click()">
                            تحميل صورة العميل
                        </button>
                        <input type="file" id="photoInput" name="photo" accept="image/*" onchange="previewPhoto(this)">
                    </div>

                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label>الملف مسجل باسم *</label>
                            <input type="text" name="file_name" required value="<?= htmlspecialchars($_POST['file_name'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>رقم الترخيص</label>
                            <input type="text" name="license_number" value="<?= htmlspecialchars($_POST['license_number'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>البعثة الدبلوماسية في</label>
                            <input type="text" name="diplomatic_mission" value="<?= htmlspecialchars($_POST['diplomatic_mission'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>رقم تتبع *</label>
                            <input type="text" name="tracking_number" required value="<?= htmlspecialchars($_POST['tracking_number'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>فئة الملف</label>
                            <input type="text" name="file_category" value="<?= htmlspecialchars($_POST['file_category'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>نوع الملف</label>
                            <select name="file_type">
                                <option value="">اختر النوع</option>
                                <option value="فردي" <?= ($_POST['file_type'] ?? '') === 'فردي' ? 'selected' : '' ?>>فردي</option>
                                <option value="عائلي" <?= ($_POST['file_type'] ?? '') === 'عائلي' ? 'selected' : '' ?>>عائلي</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>تاريخ تسجيل القضية</label>
                            <input type="date" name="case_registration_date" value="<?= htmlspecialchars($_POST['case_registration_date'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>تاريخ فتح الملف</label>
                            <input type="date" name="file_open_date" value="<?= htmlspecialchars($_POST['file_open_date'] ?? '') ?>">
                        </div>

                        <div class="form-group full-width">
                            <label>حالة الملف *</label>
                            <div class="status-options">
                                <label class="status-option processing">
                                    <input type="radio" name="file_status" value="processing" 
                                           <?= ($_POST['file_status'] ?? 'processing') === 'processing' ? 'checked' : '' ?>>
                                    <span>جاري المعالجة</span>
                                </label>
                                <label class="status-option completed">
                                    <input type="radio" name="file_status" value="completed"
                                           <?= ($_POST['file_status'] ?? '') === 'completed' ? 'checked' : '' ?>>
                                    <span>مكتمل</span>
                                </label>
                                <label class="status-option rejected">
                                    <input type="radio" name="file_status" value="rejected"
                                           <?= ($_POST['file_status'] ?? '') === 'rejected' ? 'checked' : '' ?>>
                                    <span>مرفوض</span>
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>تاريخ القرار النهائي</label>
                            <input type="date" name="final_decision_date" value="<?= htmlspecialchars($_POST['final_decision_date'] ?? '') ?>">
                            <div class="visibility-group">
                                <label class="toggle-switch">
                                    <input type="checkbox" name="show_decision_date" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                                <span style="font-size: 13px; color: #64748b;">إظهار للعميل</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>النتيجة</label>
                            <select name="result">
                                <option value="">اختر النتيجة</option>
                                <option value="accepted" <?= ($_POST['result'] ?? '') === 'accepted' ? 'selected' : '' ?>>قبول</option>
                                <option value="rejected" <?= ($_POST['result'] ?? '') === 'rejected' ? 'selected' : '' ?>>رفض</option>
                                <option value="info_missing" <?= ($_POST['result'] ?? '') === 'info_missing' ? 'selected' : '' ?>>نقص المعلومة</option>
                            </select>
                            <div class="visibility-group">
                                <label class="toggle-switch">
                                    <input type="checkbox" name="show_result" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                                <span style="font-size: 13px; color: #64748b;">إظهار للعميل</span>
                            </div>
                        </div>

                        <div class="form-group full-width">
                            <label>ملاحظات</label>
                            <textarea name="notes" placeholder="لم يتم إدخال أي معلومات كتابية"><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
                            <div class="visibility-group">
                                <label class="toggle-switch">
                                    <input type="checkbox" name="show_notes" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                                <span style="font-size: 13px; color: #64748b;">إظهار للعميل</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-card">
                    <h3 class="section-title">تفاصيل إضافية</h3>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label>الاسم الكامل</label>
                            <input type="text" name="full_name" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>تاريخ الميلاد</label>
                            <input type="date" name="birth_date" value="<?= htmlspecialchars($_POST['birth_date'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>الرقم الوطني أو جواز السفر</label>
                            <input type="text" name="national_passport_number" value="<?= htmlspecialchars($_POST['national_passport_number'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>الجنسية</label>
                            <input type="text" name="nationality" value="<?= htmlspecialchars($_POST['nationality'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>مكان الإقامة</label>
                            <input type="text" name="residence_place" value="<?= htmlspecialchars($_POST['residence_place'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>الحالة الاجتماعية</label>
                            <select name="marital_status">
                                <option value="">اختر الحالة</option>
                                <option value="أعزب" <?= ($_POST['marital_status'] ?? '') === 'أعزب' ? 'selected' : '' ?>>أعزب</option>
                                <option value="متزوج" <?= ($_POST['marital_status'] ?? '') === 'متزوج' ? 'selected' : '' ?>>متزوج</option>
                                <option value="مطلق" <?= ($_POST['marital_status'] ?? '') === 'مطلق' ? 'selected' : '' ?>>مطلق</option>
                                <option value="أرمل" <?= ($_POST['marital_status'] ?? '') === 'أرمل' ? 'selected' : '' ?>>أرمل</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>الترتيب داخل العائلة</label>
                            <input type="number" name="family_order" min="1" value="<?= htmlspecialchars($_POST['family_order'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>مستوى التعليم</label>
                            <input type="text" name="education_level" value="<?= htmlspecialchars($_POST['education_level'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>مجال الدراسة</label>
                            <input type="text" name="study_field" value="<?= htmlspecialchars($_POST['study_field'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>العمل الحالي</label>
                            <input type="text" name="current_job" value="<?= htmlspecialchars($_POST['current_job'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>مكان العمل السابق</label>
                            <input type="text" name="previous_workplace" value="<?= htmlspecialchars($_POST['previous_workplace'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>الحالة الصحية</label>
                            <input type="text" name="health_status" value="<?= htmlspecialchars($_POST['health_status'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>الدين والطائفة</label>
                            <input type="text" name="religion_sect" value="<?= htmlspecialchars($_POST['religion_sect'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>الصفة في الملف</label>
                            <select name="file_status_type">
                                <option value="">اختر الصفة</option>
                                <option value="مقدم طلب رئيسي" <?= ($_POST['file_status_type'] ?? '') === 'مقدم طلب رئيسي' ? 'selected' : '' ?>>مقدم طلب رئيسي</option>
                                <option value="زوج/زوجة" <?= ($_POST['file_status_type'] ?? '') === 'زوج/زوجة' ? 'selected' : '' ?>>زوج/زوجة</option>
                                <option value="خاطب" <?= ($_POST['file_status_type'] ?? '') === 'خاطب' ? 'selected' : '' ?>>خاطب</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-primary" onclick="alert('سيتم إضافة صفحة أقوال العميل في الوحدة القادمة')">
                            أقوال العميل
                        </button>
                        <button type="submit" class="btn btn-success">
                            حفظ العميل
                        </button>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <script>
        function previewPhoto(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('photoPreview').innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover">`;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Show loading overlay when form is submitted
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('clientForm');
            
            if (form) {
                form.addEventListener('submit', function(e) {
                    // Show loading overlay
                    document.getElementById('loadingOverlay').classList.add('active');
                });
            }
        });
    </script>
</body>
</html>




