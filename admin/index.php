<?php
require_once '../config/config.php';
checkSession();

// جلب جميع العملاء
$sql = "SELECT c.*, cd.full_name, cd.birth_date, cd.national_passport_number 
        FROM clients c 
        LEFT JOIN client_details cd ON c.id = cd.client_id 
        ORDER BY c.created_at DESC";
$clients = fetchAll($sql);

// جلب رسائل النجاح/الخطأ
$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - نظام إدارة قضايا الهجرة</title>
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

        /* Header */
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

        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info span {
            font-size: 14px;
        }

        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        /* Main Container */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* Alert Messages */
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

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-header h2 {
            font-size: 28px;
            color: #2c3e50;
        }

        .add-client-btn {
            background: #2c3e50;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .add-client-btn:hover {
            background: #34495e;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(44, 62, 80, 0.3);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 100px 20px;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .empty-state-icon {
            font-size: 80px;
            color: #cbd5e0;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 24px;
            color: #4a5568;
            margin-bottom: 15px;
        }

        .empty-state p {
            font-size: 16px;
            color: #718096;
            margin-bottom: 30px;
        }

        /* Clients Grid */
        .clients-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Client Card */
        .client-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .client-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            border-color: #2c3e50;
        }

        .card-header {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .client-photo {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            object-fit: cover;
            border: 3px solid #e2e8f0;
        }

        .client-info {
            flex: 1;
        }

        .client-name {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .client-detail {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .detail-label {
            font-weight: 600;
            min-width: 100px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 8px;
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

        /* Card Actions */
        .card-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .action-btn {
            flex: 1;
            min-width: calc(50% - 5px);
            padding: 10px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }

        .btn-details {
            background: #2c3e50;
            color: white;
        }

        .btn-details:hover {
            background: #34495e;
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

        .btn-delete {
            background: #ef4444;
            color: white;
        }

        .btn-delete:hover {
            background: #dc2626;
        }

        /* Delete Modal */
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
            animation: fadeIn 0.3s ease;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            animation: scaleIn 0.3s ease;
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }

        .modal-title {
            font-size: 24px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .modal-message {
            font-size: 16px;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .modal-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .modal-btn {
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-confirm {
            background: #ef4444;
            color: white;
        }

        .btn-confirm:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.4);
        }

        .btn-cancel {
            background: #e2e8f0;
            color: #2c3e50;
        }

        .btn-cancel:hover {
            background: #cbd5e0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .page-header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }

            .clients-grid {
                grid-template-columns: 1fr;
            }

            .card-header {
                flex-direction: column;
                text-align: center;
            }

            .client-photo {
                margin: 0 auto;
            }

            .modal-content {
                padding: 30px 20px;
            }

            .modal-actions {
                flex-direction: column;
            }

            .modal-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>نظام إدارة قضايا الهجرة والسفر</h1>
        <div class="user-info">
            <span>مرحباً، <?= htmlspecialchars($_SESSION['admin_name']) ?></span>
            <a href="logout.php" class="logout-btn">تسجيل الخروج</a>
        </div>
    </div>

    <!-- Main Container -->
    <div class="container">
        <?php if ($success): ?>
            <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="page-header">
            <h2>لوحة التحكم</h2>
            <a href="add-client.php" class="add-client-btn">+ إضافة عميل</a>
        </div>

        <?php if (empty($clients)): ?>
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-state-icon">📋</div>
                <h3>لا يوجد عملاء حالياً</h3>
                <p>ابدأ بإضافة عميل جديد لتتمكن من إدارة ملفاته</p>
                <a href="add-client.php" class="add-client-btn">إضافة عميل</a>
            </div>
        <?php else: ?>
            <!-- Clients Grid -->
            <div class="clients-grid">
                <?php foreach ($clients as $client): ?>
                    <div class="client-card">
                        <div class="card-header">
                            <?php if ($client['photo']): ?>
                                <img src="../assets/images/uploads/<?= htmlspecialchars($client['photo']) ?>" 
                                     alt="صورة العميل" class="client-photo">
                            <?php else: ?>
                                <div class="client-photo" style="background: #e2e8f0; display: flex; align-items: center; justify-content: center; font-size: 32px;">
                                    👤
                                </div>
                            <?php endif; ?>
                            
                            <div class="client-info">
                                <div class="client-name">
                                    <?= htmlspecialchars($client['full_name'] ?: $client['file_name']) ?>
                                </div>
                                <div class="client-detail">
                                    <span class="detail-label">تاريخ الميلاد:</span>
                                    <?= formatDate($client['birth_date']) ?>
                                </div>
                                <div class="client-detail">
                                    <span class="detail-label">رقم الوطني:</span>
                                    <?= htmlspecialchars($client['national_passport_number'] ?: '-') ?>
                                </div>
                                <div class="client-detail">
                                    <span class="detail-label">الفئة:</span>
                                    <?= htmlspecialchars($client['file_category']) ?>
                                </div>
                                <span class="status-badge status-<?= $client['file_status'] ?>">
                                    <?= getStatusText($client['file_status']) ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="card-actions">
                            <a href="view-client.php?id=<?= $client['id'] ?>" class="action-btn btn-details">
                                التفاصيل
                            </a>
                            <a href="documents.php?id=<?= $client['id'] ?>" class="action-btn btn-documents">
                                الوثائق
                            </a>
                            <a href="stages.php?id=<?= $client['id'] ?>" class="action-btn btn-stages">
                                المراحل
                            </a>
                            <button onclick="showDeleteModal(<?= $client['id'] ?>, '<?= htmlspecialchars($client['full_name'] ?: $client['file_name'], ENT_QUOTES) ?>')" 
                                    class="action-btn btn-delete">
                                حذف
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-icon">⚠️</div>
            <h3 class="modal-title">تأكيد الحذف</h3>
            <p class="modal-message">
                هل أنت متأكد من حذف العميل <strong id="clientNameToDelete"></strong>؟
                <br><br>
                سيتم حذف جميع البيانات المرتبطة بهذا العميل بما في ذلك:
                <br>
                • التفاصيل الشخصية<br>
                • أفراد الأسرة<br>
                • الوثائق والملفات<br>
                • المراحل والأقوال<br>
                <br>
                <strong style="color: #ef4444;">هذا الإجراء لا يمكن التراجع عنه!</strong>
            </p>
            <div class="modal-actions">
                <button onclick="confirmDelete()" class="modal-btn btn-confirm">نعم، احذف</button>
                <button onclick="closeDeleteModal()" class="modal-btn btn-cancel">إلغاء</button>
            </div>
        </div>
    </div>

    <script>
        let clientIdToDelete = null;

        function showDeleteModal(clientId, clientName) {
            clientIdToDelete = clientId;
            document.getElementById('clientNameToDelete').textContent = clientName;
            document.getElementById('deleteModal').classList.add('active');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('active');
            clientIdToDelete = null;
        }

        function confirmDelete() {
            if (clientIdToDelete) {
                window.location.href = 'delete-client.php?id=' + clientIdToDelete;
            }
        }

        // إغلاق الـ modal عند الضغط خارجه
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        // إخفاء رسائل النجاح/الخطأ تلقائياً بعد 5 ثواني
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>