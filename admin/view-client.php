<?php
require_once '../config/config.php';
checkSession();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect(BASE_URL . 'admin/index.php');
}

$clientId = (int)$_GET['id'];

// جلب بيانات العميل
$sql = "SELECT c.*, cd.* 
        FROM clients c 
        LEFT JOIN client_details cd ON c.id = cd.client_id 
        WHERE c.id = ?";
$client = fetchOne($sql, [$clientId]);

if (!$client) {
    $_SESSION['error'] = 'العميل غير موجود';
    redirect(BASE_URL . 'admin/index.php');
}

// جلب أفراد الأسرة
$familyMembers = fetchAll("SELECT * FROM family_members WHERE client_id = ? ORDER BY id", [$clientId]);

$success = '';
$error = '';

// معالجة تحديث المعلومات الأساسية
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_basic'])) {
    try {
        $db = getDB();
        $db->beginTransaction();
        
        $sql = "UPDATE clients SET 
                file_name = ?, license_number = ?, diplomatic_mission = ?,
                tracking_number = ?, file_category = ?, file_type = ?,
                case_registration_date = ?, file_open_date = ?, file_status = ?,
                final_decision_date = ?, result = ?, notes = ?,
                show_decision_date = ?, show_result = ?, show_notes = ?
                WHERE id = ?";
        
        $params = [
            cleanInput($_POST['file_name']),
            cleanInput($_POST['license_number']),
            cleanInput($_POST['diplomatic_mission']),
            cleanInput($_POST['tracking_number']),
            cleanInput($_POST['file_category']),
            $_POST['file_type'] ?: null,
            $_POST['case_registration_date'] ?: null,
            $_POST['file_open_date'] ?: null,
            $_POST['file_status'],
            $_POST['final_decision_date'] ?: null,
            $_POST['result'] ?: null,
            cleanInput($_POST['notes']),
            isset($_POST['show_decision_date']) ? 1 : 0,
            isset($_POST['show_result']) ? 1 : 0,
            isset($_POST['show_notes']) ? 1 : 0,
            $clientId
        ];
        
        query($sql, $params);
        
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            if ($client['photo']) {
                deleteFile($client['photo']);
            }
            $photoPath = uploadImage($_FILES['photo'], 'clients');
            if ($photoPath) {
                query("UPDATE clients SET photo = ? WHERE id = ?", [$photoPath, $clientId]);
            }
        }
        
        $db->commit();
        $success = 'تم تحديث المعلومات الأساسية بنجاح!';
        $client = fetchOne("SELECT c.*, cd.* FROM clients c LEFT JOIN client_details cd ON c.id = cd.client_id WHERE c.id = ?", [$clientId]);
        
    } catch (Exception $e) {
        $db->rollBack();
        $error = 'حدث خطأ: ' . $e->getMessage();
    }
}

// معالجة تحديث التفاصيل الإضافية
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_details'])) {
    try {
        $sql = "UPDATE client_details SET 
                full_name = ?, birth_date = ?, national_passport_number = ?,
                nationality = ?, residence_place = ?, marital_status = ?,
                family_order = ?, education_level = ?, study_field = ?,
                current_job = ?, previous_workplace = ?, health_status = ?,
                religion_sect = ?, file_status_type = ?
                WHERE client_id = ?";
        
        query($sql, [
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
            $_POST['file_status_type'] ?: null,
            $clientId
        ]);
        
        $success = 'تم تحديث التفاصيل الإضافية بنجاح!';
        $client = fetchOne("SELECT c.*, cd.* FROM clients c LEFT JOIN client_details cd ON c.id = cd.client_id WHERE c.id = ?", [$clientId]);
        
    } catch (Exception $e) {
        $error = 'حدث خطأ: ' . $e->getMessage();
    }
}

// معالجة إضافة فرد من الأسرة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_family'])) {
    try {
        $photoPath = null;
        if (isset($_FILES['family_photo']) && $_FILES['family_photo']['error'] === UPLOAD_ERR_OK) {
            $photoPath = uploadImage($_FILES['family_photo'], 'clients');
        }
        
        $sql = "INSERT INTO family_members (
                    client_id, full_name, birth_date, national_number, photo,
                    nationality, residence_place, marital_status, family_order, education_level,
                    study_field, current_job, previous_workplace, health_status, religion_sect, file_status_type
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        query($sql, [
            $clientId,
            cleanInput($_POST['family_name']),
            $_POST['family_birth_date'] ?: null,
            cleanInput($_POST['family_national_number']),
            $photoPath,
            cleanInput($_POST['family_nationality'] ?? ''),
            cleanInput($_POST['family_residence_place'] ?? ''),
            $_POST['family_marital_status'] ?: null,
            $_POST['family_order'] ?: null,
            cleanInput($_POST['family_education_level'] ?? ''),
            cleanInput($_POST['family_study_field'] ?? ''),
            cleanInput($_POST['family_current_job'] ?? ''),
            cleanInput($_POST['family_previous_workplace'] ?? ''),
            cleanInput($_POST['family_health_status'] ?? ''),
            cleanInput($_POST['family_religion_sect'] ?? ''),
            $_POST['family_file_status_type'] ?: null
        ]);
        
        $success = 'تم إضافة فرد الأسرة بنجاح!';
        $familyMembers = fetchAll("SELECT * FROM family_members WHERE client_id = ? ORDER BY id", [$clientId]);
        
    } catch (Exception $e) {
        $error = 'حدث خطأ: ' . $e->getMessage();
    }
}

// معالجة حذف فرد من الأسرة
if (isset($_GET['delete_family']) && !empty($_GET['delete_family'])) {
    try {
        $familyId = (int)$_GET['delete_family'];
        
        // Get family member to delete photo
        $familyMember = fetchOne("SELECT * FROM family_members WHERE id = ? AND client_id = ?", [$familyId, $clientId]);
        
        if ($familyMember) {
            // Delete photo if exists
            if ($familyMember['photo']) {
                deleteFile($familyMember['photo']);
            }
            
            // Delete family member (documents will be deleted automatically due to CASCADE)
            query("DELETE FROM family_members WHERE id = ? AND client_id = ?", [$familyId, $clientId]);
            
            $success = 'تم حذف فرد الأسرة بنجاح!';
            
            // Refresh family members list
            $familyMembers = fetchAll("SELECT * FROM family_members WHERE client_id = ? ORDER BY id", [$clientId]);
        } else {
            $error = 'فرد الأسرة غير موجود';
        }
    } catch (Exception $e) {
        $error = 'حدث خطأ: ' . $e->getMessage();
    }
}

// معالجة حذف فرد من الأسرة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_family'])) {
    try {
        $familyId = (int)$_POST['family_id'];
        $currentFamily = fetchOne("SELECT * FROM family_members WHERE id = ? AND client_id = ?", [$familyId, $clientId]);
        
        if ($currentFamily) {
            $photoPath = $currentFamily['photo'];
            
            if (isset($_FILES['edit_family_photo']) && $_FILES['edit_family_photo']['error'] === UPLOAD_ERR_OK) {
                if ($photoPath) {
                    deleteFile($photoPath);
                }
                $photoPath = uploadImage($_FILES['edit_family_photo'], 'clients');
            }
            
            $sql = "UPDATE family_members SET 
                    full_name = ?, birth_date = ?, national_number = ?, photo = ?,
                    nationality = ?, residence_place = ?, marital_status = ?, family_order = ?, 
                    education_level = ?, study_field = ?, current_job = ?, previous_workplace = ?, 
                    health_status = ?, religion_sect = ?, file_status_type = ?
                    WHERE id = ? AND client_id = ?";
            
            query($sql, [
                cleanInput($_POST['edit_family_name']),
                $_POST['edit_family_birth_date'] ?: null,
                cleanInput($_POST['edit_family_national_number']),
                $photoPath,
                cleanInput($_POST['edit_family_nationality'] ?? ''),
                cleanInput($_POST['edit_family_residence_place'] ?? ''),
                $_POST['edit_family_marital_status'] ?: null,
                $_POST['edit_family_order'] ?: null,
                cleanInput($_POST['edit_family_education_level'] ?? ''),
                cleanInput($_POST['edit_family_study_field'] ?? ''),
                cleanInput($_POST['edit_family_current_job'] ?? ''),
                cleanInput($_POST['edit_family_previous_workplace'] ?? ''),
                cleanInput($_POST['edit_family_health_status'] ?? ''),
                cleanInput($_POST['edit_family_religion_sect'] ?? ''),
                $_POST['edit_family_file_status_type'] ?: null,
                $familyId,
                $clientId
            ]);
            
            $success = 'تم تحديث بيانات فرد الأسرة بنجاح!';
            $familyMembers = fetchAll("SELECT * FROM family_members WHERE client_id = ? ORDER BY id", [$clientId]);
        }
    } catch (Exception $e) {
        $error = 'حدث خطأ: ' . $e->getMessage();
    }
}

// معالجة إضافة وثيقة لفرد من الأسرة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_family_document'])) {
    try {
        $familyId = (int)$_POST['document_family_id'];
        
        if (isset($_FILES['family_document']) && $_FILES['family_document']['error'] === UPLOAD_ERR_OK) {
            $documentPath = uploadDocument($_FILES['family_document'], 'family_documents');
            
            if ($documentPath) {
                $sql = "INSERT INTO family_member_documents (family_member_id, document_name_ar, document_name_en, file_path, uploaded_date) 
                        VALUES (?, ?, ?, ?, ?)";
                
                query($sql, [
                    $familyId,
                    cleanInput($_POST['document_name_ar']),
                    cleanInput($_POST['document_name_en']),
                    $documentPath,
                    $_POST['document_upload_date'] ?: date('Y-m-d')
                ]);
                
                $success = 'تم إضافة الوثيقة بنجاح!';
            }
        }
    } catch (Exception $e) {
        $error = 'حدث خطأ: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل العميل - <?= htmlspecialchars($client['full_name'] ?: $client['file_name']) ?></title>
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

        .client-header {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 25px;
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .client-photo-large {
            width: 150px;
            height: 150px;
            border-radius: 15px;
            object-fit: cover;
            border: 3px solid #e2e8f0;
        }

        .client-photo-placeholder {
            width: 150px;
            height: 150px;
            border-radius: 15px;
            background: #f1f5f9;
            border: 3px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
        }

        .client-info {
            flex: 1;
        }

        .client-name {
            font-size: 28px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .client-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .meta-label {
            font-weight: 600;
            color: #64748b;
        }

        .meta-value {
            color: #2c3e50;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-top: 10px;
        }

        .status-processing {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-completed {
            background: #d1fae5;
            color: #065f46;
        }

        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .section-card {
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .edit-btn {
            background: #3b82f6;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .edit-btn:hover {
            background: #2563eb;
        }

        .add-btn {
            background: #10b981;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .add-btn:hover {
            background: #059669;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .info-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 3px solid #2c3e50;
        }

        .info-label {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 15px;
            color: #2c3e50;
            font-weight: 500;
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

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 25px;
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
            background: #2c3e50;
            color: white;
        }

        .btn-primary:hover {
            background: #34495e;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #2c3e50;
        }

        .btn-secondary:hover {
            background: #cbd5e0;
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        .family-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .family-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            border: 2px solid #e2e8f0;
            transition: all 0.3s;
            position: relative;
        }

        .family-card:hover {
            border-color: #2c3e50;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .family-photo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 15px;
            border: 3px solid white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .family-photo-placeholder {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: white;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            border: 3px solid #e2e8f0;
        }

        .family-name {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .family-info {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 5px;
        }

        .relationship-badge {
            display: inline-block;
            padding: 4px 12px;
            background: #dbeafe;
            color: #1e40af;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            margin-top: 8px;
        }

        .delete-family-btn {
            position: absolute;
            top: 10px;
            left: 10px;
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .delete-family-btn:hover {
            background: #dc2626;
            transform: scale(1.1);
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }

        .quick-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .action-btn {
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-documents {
            background: #3b82f6;
            color: white;
        }

        .btn-documents:hover {
            background: #2563eb;
        }

        .btn-stages {
            background: #8b5cf6;
            color: white;
        }

        .btn-stages:hover {
            background: #7c3aed;
        }

        .btn-statements {
            background: #f59e0b;
            color: white;
        }

        .btn-statements:hover {
            background: #d97706;
        }



        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .edit-section {
            display: none;
        }

        .edit-section.active {
            display: block;
        }

        .view-section.hidden {
            display: none;
        }

        /* Modal للإضافة */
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

            .client-header {
                flex-direction: column;
                text-align: center;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .family-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Toggle Switch Styles */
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
    </style>
</head>
<body>
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
        <div class="loading-text">جاري الحفظ، يرجى الانتظار...<br>قد تستغرق العملية بضع ثوان</div>
    </div>

    <div class="header">
        <h1>تفاصيل العميل: <?= htmlspecialchars($client['full_name'] ?: $client['file_name']) ?></h1>
        <a href="index.php" class="back-btn">← العودة للوحة التحكم</a>
    </div>

    <div class="container">
        <?php if ($success): ?>
            <div class="alert alert-success">✅ <?= $success ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error">❌ <?= $error ?></div>
        <?php endif; ?>

        <!-- Client Header -->
        <div class="client-header">
            <div>
                <?php if ($client['photo']): ?>
                    <img src="../assets/images/uploads/<?= htmlspecialchars($client['photo']) ?>" 
                         alt="صورة العميل" class="client-photo-large">
                <?php else: ?>
                    <div class="client-photo-placeholder">👤</div>
                <?php endif; ?>
            </div>

            <div class="client-info">
                <div class="client-name"><?= htmlspecialchars($client['full_name'] ?: $client['file_name']) ?></div>
                
                <div class="client-meta">
                    <div class="meta-item">
                        <span class="meta-label">رقم التتبع:</span>
                        <span class="meta-value"><?= htmlspecialchars($client['tracking_number']) ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">تاريخ الميلاد:</span>
                        <span class="meta-value"><?= formatDate($client['birth_date']) ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">الجنسية:</span>
                        <span class="meta-value"><?= htmlspecialchars($client['nationality'] ?: '-') ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">الفئة:</span>
                        <span class="meta-value"><?= htmlspecialchars($client['file_category']) ?></span>
                    </div>
                </div>

                <span class="status-badge status-<?= $client['file_status'] ?>">
                    <?= getStatusText($client['file_status']) ?>
                </span>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="section-card">
            <div class="quick-actions">
                <a href="documents.php?id=<?= $clientId ?>" class="action-btn btn-documents">
                    📎 إدارة الوثائق
                </a>
                <a href="stages.php?id=<?= $clientId ?>" class="action-btn btn-stages">
                    📊 إدارة المراحل
                </a>
                <a href="statements.php?id=<?= $clientId ?>" class="action-btn btn-statements">
                    📝 أقوال العميل
                </a>
                <button onclick="if(confirm('هل أنت متأكد من حذف هذا العميل؟')) location.href='delete-client.php?id=<?= $clientId ?>'" 
                        class="action-btn btn-danger">
                    🗑️ حذف العميل
                </button>
            </div>
        </div>

        <!-- Basic Information -->
        <div class="section-card">
            <div class="section-title">
                <span>📋 المعلومات الأساسية</span>
                <button type="button" class="edit-btn" onclick="toggleEdit('basic')">
                    ✏️ تعديل
                </button>
            </div>

            <div id="basicView" class="view-section">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">الملف مسجل باسم</div>
                        <div class="info-value"><?= htmlspecialchars($client['file_name']) ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">رقم الترخيص</div>
                        <div class="info-value"><?= htmlspecialchars($client['license_number'] ?: '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">البعثة الدبلوماسية</div>
                        <div class="info-value"><?= htmlspecialchars($client['diplomatic_mission'] ?: '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">رقم التتبع</div>
                        <div class="info-value"><?= htmlspecialchars($client['tracking_number']) ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">فئة الملف</div>
                        <div class="info-value"><?= htmlspecialchars($client['file_category'] ?: '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">نوع الملف</div>
                        <div class="info-value"><?= htmlspecialchars($client['file_type'] ?: '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">تاريخ تسجيل القضية</div>
                        <div class="info-value"><?= formatDate($client['case_registration_date']) ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">تاريخ فتح الملف</div>
                        <div class="info-value"><?= formatDate($client['file_open_date']) ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">تاريخ القرار النهائي</div>
                        <div class="info-value"><?= htmlspecialchars($client['final_decision_date'] ?: '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">النتيجة</div>
                        <div class="info-value">
                            <?php
                            $results = [
                                'processing' => 'جاري المراجعة',
                                'pending' => 'معلق',
                                'completed' => 'مكتمل',
                                'rejected' => 'مرفوض'
                            ];
                            echo $results[$client['result']] ?? '-';
                            ?>
                        </div>
                    </div>
                    <?php if ($client['notes']): ?>
                    <div class="info-item" style="grid-column: 1 / -1;">
                        <div class="info-label">ملاحظات</div>
                        <div class="info-value"><?= nl2br(htmlspecialchars($client['notes'])) ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <form id="basicEdit" class="edit-section" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="update_basic" value="1">
                
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>الملف مسجل باسم *</label>
                        <input type="text" name="file_name" value="<?= htmlspecialchars($client['file_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>رقم الترخيص</label>
                        <input type="text" name="license_number" value="<?= htmlspecialchars($client['license_number']) ?>">
                    </div>
                    <div class="form-group">
                        <label>البعثة الدبلوماسية</label>
                        <input type="text" name="diplomatic_mission" value="<?= htmlspecialchars($client['diplomatic_mission']) ?>">
                    </div>
                    <div class="form-group">
                        <label>رقم التتبع *</label>
                        <input type="text" name="tracking_number" value="<?= htmlspecialchars($client['tracking_number']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>فئة الملف</label>
                        <input type="text" name="file_category" value="<?= htmlspecialchars($client['file_category']) ?>">
                    </div>
                    <div class="form-group">
                        <label>نوع الملف</label>
                        <select name="file_type">
                            <option value="">اختر النوع</option>
                            <option value="فردي" <?= $client['file_type'] === 'فردي' ? 'selected' : '' ?>>فردي</option>
                            <option value="عائلي" <?= $client['file_type'] === 'عائلي' ? 'selected' : '' ?>>عائلي</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>تاريخ تسجيل القضية</label>
                        <input type="date" name="case_registration_date" value="<?= $client['case_registration_date'] ?>">
                    </div>
                    <div class="form-group">
                        <label>تاريخ فتح الملف</label>
                        <input type="date" name="file_open_date" value="<?= $client['file_open_date'] ?>">
                    </div>
                    <div class="form-group">
                        <label>حالة الملف</label>
                        <select name="file_status">
                            <option value="processing" <?= $client['file_status'] === 'processing' ? 'selected' : '' ?>>جاري المعالجة</option>
                            <option value="pending" <?= $client['file_status'] === 'pending' ? 'selected' : '' ?>>معلق</option>
                            <option value="completed" <?= $client['file_status'] === 'completed' ? 'selected' : '' ?>>مكتمل</option>
                            <option value="rejected" <?= $client['file_status'] === 'rejected' ? 'selected' : '' ?>>مرفوض</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>تاريخ القرار النهائي</label>
                        <input type="text" name="final_decision_date" value="<?= $client['final_decision_date'] ?>" placeholder="YYYY-MM-DD or any text">
                    </div>
                    <div class="form-group">
                        <label>النتيجة</label>
                        <select name="result">
                            <option value="">اختر النتيجة</option>
                            <option value="processing" <?= $client['result'] === 'processing' ? 'selected' : '' ?>>جاري المراجعة</option>
                            <option value="pending" <?= $client['result'] === 'pending' ? 'selected' : '' ?>>معلق</option>
                            <option value="completed" <?= $client['result'] === 'completed' ? 'selected' : '' ?>>مكتمل</option>
                            <option value="rejected" <?= $client['result'] === 'rejected' ? 'selected' : '' ?>>مرفوض</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label>ملاحظات</label>
                        <textarea name="notes" rows="4"><?= htmlspecialchars($client['notes']) ?></textarea>
                        <div class="visibility-group">
                            <label class="toggle-switch">
                                <input type="checkbox" name="show_notes" <?= $client['show_notes'] ? 'checked' : '' ?>>
                                <span class="toggle-slider"></span>
                            </label>
                            <span style="font-size: 13px; color: #64748b;">إظهار للعميل</span>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 حفظ التغييرات</button>
                    <button type="button" class="btn btn-secondary" onclick="toggleEdit('basic')">❌ إلغاء</button>
                </div>
            </form>
        </div>

        <!-- Additional Details -->
        <div class="section-card">
            <div class="section-title">
                <span>📝 التفاصيل الإضافية</span>
                <button type="button" class="edit-btn" onclick="toggleEdit('details')">
                    ✏️ تعديل
                </button>
            </div>

            <div id="detailsView" class="view-section">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">الاسم الكامل</div>
                        <div class="info-value"><?= htmlspecialchars($client['full_name'] ?: '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">تاريخ الميلاد</div>
                        <div class="info-value"><?= formatDate($client['birth_date']) ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">الرقم الوطني/جواز السفر</div>
                        <div class="info-value"><?= htmlspecialchars($client['national_passport_number'] ?: '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">الجنسية</div>
                        <div class="info-value"><?= htmlspecialchars($client['nationality'] ?: '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">مكان الإقامة</div>
                        <div class="info-value"><?= htmlspecialchars($client['residence_place'] ?: '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">الحالة الاجتماعية</div>
                        <div class="info-value"><?= htmlspecialchars($client['marital_status'] ?: '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">الترتيب داخل العائلة</div>
                        <div class="info-value"><?= $client['family_order'] ?: '-' ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">مستوى التعليم</div>
                        <div class="info-value"><?= htmlspecialchars($client['education_level'] ?: '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">مجال الدراسة</div>
                        <div class="info-value"><?= htmlspecialchars($client['study_field'] ?: '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">العمل الحالي</div>
                        <div class="info-value"><?= htmlspecialchars($client['current_job'] ?: '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">مكان العمل السابق</div>
                        <div class="info-value"><?= htmlspecialchars($client['previous_workplace'] ?: '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">الحالة الصحية</div>
                        <div class="info-value"><?= htmlspecialchars($client['health_status'] ?: '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">الدين والطائفة</div>
                        <div class="info-value"><?= htmlspecialchars($client['religion_sect'] ?: '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">الصفة في الملف</div>
                        <div class="info-value"><?= htmlspecialchars($client['file_status_type'] ?: '-') ?></div>
                    </div>
                </div>
            </div>

            <form id="detailsEdit" class="edit-section" method="POST">
                <input type="hidden" name="update_details" value="1">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>الاسم الكامل</label>
                        <input type="text" name="full_name" value="<?= htmlspecialchars($client['full_name']) ?>">
                    </div>
                    <div class="form-group">
                        <label>تاريخ الميلاد</label>
                        <input type="date" name="birth_date" value="<?= $client['birth_date'] ?>">
                    </div>
                    <div class="form-group">
                        <label>الرقم الوطني أو جواز السفر</label>
                        <input type="text" name="national_passport_number" value="<?= htmlspecialchars($client['national_passport_number']) ?>">
                    </div>
                    <div class="form-group">
                        <label>الجنسية</label>
                        <input type="text" name="nationality" value="<?= htmlspecialchars($client['nationality']) ?>">
                    </div>
                    <div class="form-group">
                        <label>مكان الإقامة</label>
                        <input type="text" name="residence_place" value="<?= htmlspecialchars($client['residence_place']) ?>">
                    </div>
                    <div class="form-group">
                        <label>الحالة الاجتماعية</label>
                        <select name="marital_status">
                            <option value="">اختر الحالة</option>
                            <option value="أعزب" <?= $client['marital_status'] === 'أعزب' ? 'selected' : '' ?>>أعزب</option>
                            <option value="متزوج" <?= $client['marital_status'] === 'متزوج' ? 'selected' : '' ?>>متزوج</option>
                            <option value="مطلق" <?= $client['marital_status'] === 'مطلق' ? 'selected' : '' ?>>مطلق</option>
                            <option value="أرمل" <?= $client['marital_status'] === 'أرمل' ? 'selected' : '' ?>>أرمل</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>الترتيب داخل العائلة</label>
                        <input type="number" name="family_order" min="1" value="<?= $client['family_order'] ?>">
                    </div>
                    <div class="form-group">
                        <label>مستوى التعليم</label>
                        <input type="text" name="education_level" value="<?= htmlspecialchars($client['education_level']) ?>">
                    </div>
                    <div class="form-group">
                        <label>مجال الدراسة</label>
                        <input type="text" name="study_field" value="<?= htmlspecialchars($client['study_field']) ?>">
                    </div>
                    <div class="form-group">
                        <label>العمل الحالي</label>
                        <input type="text" name="current_job" value="<?= htmlspecialchars($client['current_job']) ?>">
                    </div>
                    <div class="form-group">
                        <label>مكان العمل السابق</label>
                        <input type="text" name="previous_workplace" value="<?= htmlspecialchars($client['previous_workplace']) ?>">
                    </div>
                    <div class="form-group">
                        <label>الحالة الصحية</label>
                        <input type="text" name="health_status" value="<?= htmlspecialchars($client['health_status']) ?>">
                    </div>
                    <div class="form-group">
                        <label>الدين والطائفة</label>
                        <input type="text" name="religion_sect" value="<?= htmlspecialchars($client['religion_sect']) ?>">
                    </div>
                    <div class="form-group">
                        <label>الصفة في الملف</label>
                        <select name="file_status_type">
                            <option value="">اختر الصفة</option>
                            <option value="مقدم طلب رئيسي" <?= $client['file_status_type'] === 'مقدم طلب رئيسي' ? 'selected' : '' ?>>مقدم طلب رئيسي</option>
                            <option value="زوج/زوجة" <?= $client['file_status_type'] === 'زوج/زوجة' ? 'selected' : '' ?>>زوج/زوجة</option>
                            <option value="خاطب" <?= $client['file_status_type'] === 'خاطب' ? 'selected' : '' ?>>خاطب</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 حفظ التغييرات</button>
                    <button type="button" class="btn btn-secondary" onclick="toggleEdit('details')">❌ إلغاء</button>
                </div>
            </form>
        </div>

       

    <!-- Modal إضافة فرد من الأسرة -->
    <!-- Family Members -->
        <div class="section-card">
            <div class="section-title">
                <span>👨‍👩‍👧‍👦 أفراد الأسرة (<?= count($familyMembers) ?>)</span>
                <button type="button" class="add-btn" onclick="openAddFamilyModal()">
                    ➕ إضافة فرد
                </button>
            </div>

            <?php if (empty($familyMembers)): ?>
                <div class="empty-state">
                    <p>لم يتم إضافة أي أفراد للأسرة بعد</p>
                    <button type="button" class="add-btn" onclick="openAddFamilyModal()" style="margin-top: 15px;">
                        ➕ إضافة أول فرد من الأسرة
                    </button>
                </div>
            <?php else: ?>
                <div class="family-grid">
                    <?php foreach ($familyMembers as $member): ?>
                        <div class="family-card" onclick="openEditFamilyModal(<?= $member['id'] ?>)" style="cursor: pointer;">
                            <button class="delete-family-btn" onclick="event.stopPropagation(); if(confirm('هل أنت متأكد من حذف هذا الفرد؟')) location.href='?id=<?= $clientId ?>&delete_family=<?= $member['id'] ?>'">
                                ✕
                            </button>
                            
                            <?php if ($member['photo']): ?>
                                <img src="../assets/images/uploads/<?= htmlspecialchars($member['photo']) ?>" 
                                     alt="صورة" class="family-photo">
                            <?php else: ?>
                                <div class="family-photo-placeholder">👤</div>
                            <?php endif; ?>
                            
                            <div class="family-name"><?= htmlspecialchars($member['full_name']) ?></div>
                            <div class="family-info">📅 <?= formatDate($member['birth_date']) ?></div>
                            <div class="family-info">🆔 <?= htmlspecialchars($member['national_number'] ?: '-') ?></div>
                            <?php if ($member['nationality']): ?>
                                <div class="family-info">🌍 <?= htmlspecialchars($member['nationality']) ?></div>
                            <?php endif; ?>
                            <?php if ($member['file_status_type']): ?>
                                <span class="relationship-badge"><?= htmlspecialchars($member['file_status_type']) ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    <!-- Enhanced Add Family Modal -->
    <div id="addFamilyModal" class="modal">
        <div class="modal-content" style="max-width: 800px;">
            <div class="modal-header">
                <h3 class="modal-title">➕ إضافة فرد من الأسرة</h3>
                <button type="button" class="close-modal" onclick="closeAddFamilyModal()">×</button>
            </div>
            
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="add_family" value="1">
                
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>الاسم الكامل *</label>
                        <input type="text" name="family_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>تاريخ الميلاد</label>
                        <input type="date" name="family_birth_date">
                    </div>
                    
                    <div class="form-group">
                        <label>الرقم الوطني أو جواز السفر</label>
                        <input type="text" name="family_national_number">
                    </div>
                    
                    <div class="form-group">
                        <label>الجنسية</label>
                        <input type="text" name="family_nationality">
                    </div>
                    
                    <div class="form-group">
                        <label>مكان الإقامة</label>
                        <input type="text" name="family_residence_place">
                    </div>
                    
                    <div class="form-group">
                        <label>الحالة الاجتماعية</label>
                        <select name="family_marital_status">
                            <option value="">اختر الحالة</option>
                            <option value="أعزب">أعزب</option>
                            <option value="متزوج">متزوج</option>
                            <option value="مطلق">مطلق</option>
                            <option value="أرمل">أرمل</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>الترتيب داخل العائلة</label>
                        <input type="number" name="family_order" min="1">
                    </div>
                    
                    <div class="form-group">
                        <label>مستوى التعليم</label>
                        <input type="text" name="family_education_level">
                    </div>
                    
                    <div class="form-group">
                        <label>مجال الدراسة</label>
                        <input type="text" name="family_study_field">
                    </div>
                    
                    <div class="form-group">
                        <label>العمل الحالي</label>
                        <input type="text" name="family_current_job">
                    </div>
                    
                    <div class="form-group">
                        <label>مكان العمل السابق</label>
                        <input type="text" name="family_previous_workplace">
                    </div>
                    
                    <div class="form-group">
                        <label>الحالة الصحية</label>
                        <input type="text" name="family_health_status">
                    </div>
                    
                    <div class="form-group">
                        <label>الدين والطائفة</label>
                        <input type="text" name="family_religion_sect">
                    </div>
                    
                    <div class="form-group full-width">
                        <label>الصفة في الملف</label>
                        <input type="text" name="family_file_status_type" placeholder="مثال: زوج/زوجة، ابن، ابنة، مقدم طلب رئيسي">
                    </div>
                    
                    <div class="form-group full-width">
                        <label>صورة الشخص</label>
                        <input type="file" name="family_photo" accept="image/*">
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-success">💾 إضافة</button>
                    <button type="button" class="btn btn-secondary" onclick="closeAddFamilyModal()">❌ إلغاء</button>
                </div>
            </form>
        </div>
    </div>

    <!-- NEW Edit Family Modal -->
    <div id="editFamilyModal" class="modal">
        <div class="modal-content" style="max-width: 900px;">
            <div class="modal-header">
                <h3 class="modal-title">✏️ تعديل بيانات فرد الأسرة</h3>
                <button type="button" class="close-modal" onclick="closeEditFamilyModal()">×</button>
            </div>
            
            <!-- Tabs -->
            <div style="display: flex; margin-bottom: 20px; border-bottom: 2px solid #e2e8f0;">
                <button type="button" class="tab-btn active" onclick="switchTab('personal')" style="padding: 12px 20px; background: none; border: none; cursor: pointer; font-weight: 600; border-bottom: 2px solid #2c3e50;">البيانات الشخصية</button>
                <button type="button" class="tab-btn" onclick="switchTab('documents')" style="padding: 12px 20px; background: none; border: none; cursor: pointer; font-weight: 600; border-bottom: 2px solid transparent;">الوثائق</button>
            </div>
            
            <!-- Personal Data Tab -->
            <div id="personalTab" class="tab-content">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="update_family" value="1">
                    <input type="hidden" name="family_id" id="edit_family_id">
                    
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label>الاسم الكامل *</label>
                            <input type="text" name="edit_family_name" id="edit_family_name" required>
                        </div>
                        
                        <div class="form-group">
                            <label>تاريخ الميلاد</label>
                            <input type="date" name="edit_family_birth_date" id="edit_family_birth_date">
                        </div>
                        
                        <div class="form-group">
                            <label>الرقم الوطني أو جواز السفر</label>
                            <input type="text" name="edit_family_national_number" id="edit_family_national_number">
                        </div>
                        
                        <div class="form-group">
                            <label>الجنسية</label>
                            <input type="text" name="edit_family_nationality" id="edit_family_nationality">
                        </div>
                        
                        <div class="form-group">
                            <label>مكان الإقامة</label>
                            <input type="text" name="edit_family_residence_place" id="edit_family_residence_place">
                        </div>
                        
                        <div class="form-group">
                            <label>الحالة الاجتماعية</label>
                            <select name="edit_family_marital_status" id="edit_family_marital_status">
                                <option value="">اختر الحالة</option>
                                <option value="أعزب">أعزب</option>
                                <option value="متزوج">متزوج</option>
                                <option value="مطلق">مطلق</option>
                                <option value="أرمل">أرمل</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>الترتيب داخل العائلة</label>
                            <input type="number" name="edit_family_order" id="edit_family_order" min="1">
                        </div>
                        
                        <div class="form-group">
                            <label>مستوى التعليم</label>
                            <input type="text" name="edit_family_education_level" id="edit_family_education_level">
                        </div>
                        
                        <div class="form-group">
                            <label>مجال الدراسة</label>
                            <input type="text" name="edit_family_study_field" id="edit_family_study_field">
                        </div>
                        
                        <div class="form-group">
                            <label>العمل الحالي</label>
                            <input type="text" name="edit_family_current_job" id="edit_family_current_job">
                        </div>
                        
                        <div class="form-group">
                            <label>مكان العمل السابق</label>
                            <input type="text" name="edit_family_previous_workplace" id="edit_family_previous_workplace">
                        </div>
                        
                        <div class="form-group">
                            <label>الحالة الصحية</label>
                            <input type="text" name="edit_family_health_status" id="edit_family_health_status">
                        </div>
                        
                        <div class="form-group">
                            <label>الدين والطائفة</label>
                            <input type="text" name="edit_family_religion_sect" id="edit_family_religion_sect">
                        </div>
                        
                        <div class="form-group full-width">
                            <label>الصفة في الملف</label>
                            <input type="text" name="edit_family_file_status_type" id="edit_family_file_status_type" placeholder="مثال: زوج/زوجة، ابن، ابنة، مقدم طلب رئيسي">
                        </div>
                        
                        <div class="form-group full-width">
                            <label>تغيير صورة الشخص</label>
                            <input type="file" name="edit_family_photo" accept="image/*">
                            <div id="current_photo_preview" style="margin-top: 10px;"></div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success">💾 حفظ التغييرات</button>
                        <button type="button" class="btn btn-secondary" onclick="closeEditFamilyModal()">❌ إلغاء</button>
                    </div>
                </form>
            </div>
            
            <!-- Documents Tab -->
            <div id="documentsTab" class="tab-content" style="display: none;">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="add_family_document" value="1">
                    <input type="hidden" name="document_family_id" id="document_family_id">
                    
                    <h4>إضافة وثيقة جديدة</h4>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>اسم الوثيقة (عربي) *</label>
                            <input type="text" name="document_name_ar" required>
                        </div>
                        
                        <div class="form-group">
                            <label>اسم الوثيقة (إنجليزي)</label>
                            <input type="text" name="document_name_en">
                        </div>
                        
                        <div class="form-group">
                            <label>تاريخ الرفع</label>
                            <input type="date" name="document_upload_date" value="<?= date('Y-m-d') ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>ملف الوثيقة *</label>
                            <input type="file" name="family_document" required>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success">📎 إضافة الوثيقة</button>
                    </div>
                </form>
                
                <div id="family_documents_list" style="margin-top: 20px;">
                    <!-- Documents will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleEdit(section) {
            const viewSection = document.getElementById(section + 'View');
            const editSection = document.getElementById(section + 'Edit');
            
            if (editSection.classList.contains('active')) {
                editSection.classList.remove('active');
                viewSection.classList.remove('hidden');
            } else {
                editSection.classList.add('active');
                viewSection.classList.add('hidden');
            }
        }

        function openAddFamilyModal() {
            document.getElementById('addFamilyModal').classList.add('active');
        }

        function closeAddFamilyModal() {
            document.getElementById('addFamilyModal').classList.remove('active');
        }

        // إغلاق Modal عند الضغط خارجه
        document.getElementById('addFamilyModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAddFamilyModal();
            }
        });


        function openEditFamilyModal(familyId) {
            // Fetch family member data and populate form
            fetch('get-family-member.php?id=' + familyId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const member = data.member;
                        
                        // Populate form fields
                        document.getElementById('edit_family_id').value = member.id;
                        document.getElementById('edit_family_name').value = member.full_name || '';
                        document.getElementById('edit_family_birth_date').value = member.birth_date || '';
                        document.getElementById('edit_family_national_number').value = member.national_number || '';
                        document.getElementById('edit_family_nationality').value = member.nationality || '';
                        document.getElementById('edit_family_residence_place').value = member.residence_place || '';
                        document.getElementById('edit_family_marital_status').value = member.marital_status || '';
                        document.getElementById('edit_family_order').value = member.family_order || '';

                        document.getElementById('edit_family_education_level').value = member.education_level || '';
                        document.getElementById('edit_family_study_field').value = member.study_field || '';
                        document.getElementById('edit_family_current_job').value = member.current_job || '';
                        document.getElementById('edit_family_previous_workplace').value = member.previous_workplace || '';
                        document.getElementById('edit_family_health_status').value = member.health_status || '';
                        document.getElementById('edit_family_religion_sect').value = member.religion_sect || '';
                        document.getElementById('edit_family_file_status_type').value = member.file_status_type || '';
                        
                        // Set document family id
                        document.getElementById('document_family_id').value = member.id;
                        
                        // Show current photo if exists
                        const photoPreview = document.getElementById('current_photo_preview');
                        if (member.photo) {
                            photoPreview.innerHTML = '<img src="../assets/images/uploads/' + member.photo + '" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover;" alt="الصورة الحالية">';
                        } else {
                            photoPreview.innerHTML = '<p>لا توجد صورة حالية</p>';
                        }
                        
                        // Load documents
                        loadFamilyDocuments(member.id);
                        
                        // Show modal
                        document.getElementById('editFamilyModal').classList.add('active');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('حدث خطأ في تحميل البيانات');
                });
        }

        function closeEditFamilyModal() {
            document.getElementById('editFamilyModal').classList.remove('active');
        }

        function switchTab(tabName) {
            // Remove active class from all tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
                btn.style.borderBottomColor = 'transparent';
            });
            
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.style.display = 'none';
            });
            
            // Show selected tab
            document.getElementById(tabName + 'Tab').style.display = 'block';
            
            // Add active class to clicked button
            event.target.classList.add('active');
            event.target.style.borderBottomColor = '#2c3e50';
        }

        function loadFamilyDocuments(familyId) {
            fetch('get-family-documents.php?family_id=' + familyId)
                .then(response => response.json())
                .then(data => {
                    const documentsList = document.getElementById('family_documents_list');
                    
                    if (data.success && data.documents.length > 0) {
                        let html = '<h4>الوثائق الموجودة</h4>';
                        
                        data.documents.forEach(doc => {
                            html += `
                                <div style="padding: 15px; background: #f8f9fa; border-radius: 8px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <h4 style="margin: 0 0 5px 0;">${doc.document_name_ar}</h4>
                                        <p style="margin: 0; font-size: 12px; color: #64748b;">تاريخ الرفع: ${doc.uploaded_date || 'غير محدد'}</p>
                                        ${doc.document_name_en ? `<p style="margin: 0; font-size: 12px; color: #64748b;">الاسم الإنجليزي: ${doc.document_name_en}</p>` : ''}
                                    </div>
                                    <div style="display: flex; gap: 10px;">
                                        <a href="../assets/images/uploads/${doc.file_path}" target="_blank" style="padding: 5px 15px; font-size: 12px; border-radius: 5px; text-decoration: none; background: #3b82f6; color: white;">عرض</a>
                                        <button onclick="deleteFamilyDocument(${doc.id})" style="padding: 5px 15px; font-size: 12px; border-radius: 5px; border: none; background: #ef4444; color: white; cursor: pointer;">حذف</button>
                                    </div>
                                </div>
                            `;
                        });
                        
                        documentsList.innerHTML = html;
                    } else {
                        documentsList.innerHTML = '<p>لا توجد وثائق مرفوعة لهذا الفرد</p>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('family_documents_list').innerHTML = '<p>حدث خطأ في تحميل الوثائق</p>';
                });
        }

        function deleteFamilyDocument(documentId) {
            if (confirm('هل أنت متأكد من حذف هذه الوثيقة؟')) {
                fetch('delete-family-document.php?id=' + documentId, {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const familyId = document.getElementById('document_family_id').value;
                        loadFamilyDocuments(familyId);
                        alert('تم حذف الوثيقة بنجاح');
                    } else {
                        alert('حدث خطأ في حذف الوثيقة');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('حدث خطأ في حذف الوثيقة');
                });
            }
        }

        // Show loading overlay on form submission
        document.addEventListener('DOMContentLoaded', function() {
            // Get all forms that modify family data
            const forms = document.querySelectorAll('form[method="POST"]');
            
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    // Check if it's a family-related form (add/update family)
                    const isAddFamily = form.querySelector('input[name="add_family"]');
                    const isUpdateFamily = form.querySelector('input[name="update_family"]');
                    const isAddDocument = form.querySelector('input[name="add_family_document"]');
                    
                    if (isAddFamily || isUpdateFamily || isAddDocument) {
                        // Show loading overlay
                        document.getElementById('loadingOverlay').classList.add('active');
                    }
                });
            });
        });
    </script>
</body>
</html>