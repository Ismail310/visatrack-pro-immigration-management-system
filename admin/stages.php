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

$stages = fetchAll("SELECT * FROM stages WHERE client_id = ? ORDER BY stage_order ASC", [$clientId]);

// إذا لم توجد مراحل، نضيف جميع المراحل من stage_templates
if (empty($stages)) {
    $allStages = fetchAll("SELECT * FROM stage_templates ORDER BY stage_order ASC");
    foreach ($allStages as $template) {
        query("INSERT INTO stages (client_id, stage_name, stage_order, is_completed, is_current, is_active) VALUES (?, ?, ?, 0, 0, ?)", 
              [$clientId, $template['stage_name'], $template['stage_order'], $template['is_active']]);
    }
    $stages = fetchAll("SELECT * FROM stages WHERE client_id = ? ORDER BY stage_order ASC", [$clientId]);
}

$success = '';
$error = '';

// معالجة تحديث حالة مرحلة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_stage'])) {
    try {
        $stageId = (int)$_POST['stage_id'];
        $isCompleted = isset($_POST['is_completed']) ? 1 : 0;
        $isCurrent = isset($_POST['is_current']) ? 1 : 0;
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $showDetails = isset($_POST['show_details']) ? 1 : 0;
        $details = isset($_POST['details']) ? cleanInput($_POST['details']) : '';
        
        // NEW: Stage status
        $stageStatus = isset($_POST['stage_status']) ? cleanInput($_POST['stage_status']) : 'pending';
        
        // NEW: Show/Hide toggles
        $showAsylumActions = isset($_POST['show_asylum_actions']) ? 1 : 0;
        $showLawyerActions = isset($_POST['show_lawyer_actions']) ? 1 : 0;
        $showNotes = isset($_POST['show_notes']) ? 1 : 0;
        
        // الحقول الجديدة (مع التحقق)
        $stageDescription = isset($_POST['stage_description']) ? cleanInput($_POST['stage_description']) : '';
        $responsibleAuthority = isset($_POST['responsible_authority']) ? cleanInput($_POST['responsible_authority']) : '';
        $stageInfo = isset($_POST['stage_info']) ? cleanInput($_POST['stage_info']) : '';
        $stageStatusText = isset($_POST['stage_status_text']) ? cleanInput($_POST['stage_status_text']) : '';
        $internalRefNumber = isset($_POST['internal_ref_number']) ? cleanInput($_POST['internal_ref_number']) : '';
        $tempTrackingNumber = isset($_POST['temp_tracking_number']) ? cleanInput($_POST['temp_tracking_number']) : '';
        $startDate = isset($_POST['start_date']) ? cleanInput($_POST['start_date']) : '';
        $completionDateCustom = isset($_POST['completion_date_custom']) ? cleanInput($_POST['completion_date_custom']) : '';
        
        // NEW: Manual completion date text
        $completionDateText = isset($_POST['completion_date_text']) ? cleanInput($_POST['completion_date_text']) : '';
        
        $authorizedBy = isset($_POST['authorized_by']) ? cleanInput($_POST['authorized_by']) : '';
        $asylumSeekerActions = isset($_POST['asylum_seeker_actions']) ? cleanInput($_POST['asylum_seeker_actions']) : '';
        $lawyerActions = isset($_POST['lawyer_actions']) ? cleanInput($_POST['lawyer_actions']) : '';
        $stageNotes = isset($_POST['stage_notes']) ? cleanInput($_POST['stage_notes']) : '';
        
        // NEW: Stage 41 payment fields
        $paymentEntity = isset($_POST['payment_entity']) ? cleanInput($_POST['payment_entity']) : '';
        $requiredAmount = isset($_POST['required_amount']) ? cleanInput($_POST['required_amount']) : '';
        
        // Get current stage info
        $currentStage = fetchOne("SELECT * FROM stages WHERE id = ?", [$stageId]);
        
        // إذا كانت المرحلة جارية، نلغي "جارية" من باقي المراحل
        if ($isCurrent) {
            query("UPDATE stages SET is_current = 0 WHERE client_id = ? AND id != ?", [$clientId, $stageId]);
        }
        
        // AUTO-ACTIVATION: If this stage is being marked as completed
        if ($stageStatus === 'completed' && $currentStage['stage_status'] !== 'completed') {
            // Find the next stage by order
            $nextStage = fetchOne(
                "SELECT * FROM stages WHERE client_id = ? AND stage_order > ? ORDER BY stage_order ASC LIMIT 1",
                [$clientId, $currentStage['stage_order']]
            );
            
            if ($nextStage) {
                // Activate next stage and set it to 'under_review'
                query(
                    "UPDATE stages SET is_active = 1, stage_status = 'under_review', is_current = 1 WHERE id = ?",
                    [$nextStage['id']]
                );
                // Remove is_current from this stage since next is now current
                $isCurrent = 0;
            }
        }
        
        $sql = "UPDATE stages SET 
                is_completed = ?, 
                is_current = ?, 
                is_active = ?,
                show_details = ?, 
                details = ?,
                completed_date = ?,
                stage_status = ?,
                completion_date_text = ?,
                show_asylum_actions = ?,
                show_lawyer_actions = ?,
                show_notes = ?,
                payment_entity = ?,
                required_amount = ?,
                stage_description = ?,
                responsible_authority = ?,
                stage_info = ?,
                stage_status_text = ?,
                internal_ref_number = ?,
                temp_tracking_number = ?,
                start_date = ?,
                completion_date_custom = ?,
                authorized_by = ?,
                asylum_seeker_actions = ?,
                lawyer_actions = ?,
                stage_notes = ?
                WHERE id = ? AND client_id = ?";
        
        $completedDate = $isCompleted ? date('Y-m-d H:i:s') : null;
        
        query($sql, [
            $isCompleted, $isCurrent, $isActive, $showDetails, $details, $completedDate,
            $stageStatus, $completionDateText,
            $showAsylumActions, $showLawyerActions, $showNotes,
            $paymentEntity, $requiredAmount,
            $stageDescription, $responsibleAuthority, $stageInfo, $stageStatusText,
            $internalRefNumber, $tempTrackingNumber, $startDate, $completionDateCustom,
            $authorizedBy, $asylumSeekerActions, $lawyerActions, $stageNotes,
            $stageId, $clientId
        ]);
        
        $success = 'تم تحديث المرحلة بنجاح!';
        $stages = fetchAll("SELECT * FROM stages WHERE client_id = ? ORDER BY stage_order ASC", [$clientId]);
        
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// حساب الإحصائيات
$activeStages = array_filter($stages, function($s) { 
    return isset($s['is_active']) ? $s['is_active'] == 1 : $s['stage_order'] <= 43; 
});
$inactiveStages = array_filter($stages, function($s) { 
    return isset($s['is_active']) ? $s['is_active'] == 0 : $s['stage_order'] > 43; 
});
$totalActiveStages = count($activeStages);
$completedActiveStages = count(array_filter($activeStages, function($s) { return $s['is_completed']; }));
$currentStages = array_filter($activeStages, function($s) { return $s['is_current']; });
$progressPercentage = $totalActiveStages > 0 ? round(($completedActiveStages / $totalActiveStages) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المراحل - <?= htmlspecialchars($client['full_name'] ?: $client['file_name']) ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f7fa; min-height: 100vh; }
        .header { background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%); color: white; padding: 20px 40px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .header h1 { font-size: 24px; font-weight: 600; }
        .header-actions { display: flex; gap: 10px; }
        .back-btn { background: rgba(255,255,255,0.2); color: white; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; transition: all 0.3s; }
        .back-btn:hover { background: rgba(255,255,255,0.3); }
        .container { max-width: 1400px; margin: 40px auto; padding: 0 20px; }
        .alert { padding: 14px 20px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; animation: slideDown 0.3s ease; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .alert-success { background: #d1fae5; color: #065f46; border-left: 4px solid #10b981; }
        .alert-error { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }
        .progress-overview { background: white; border-radius: 20px; padding: 35px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); margin-bottom: 30px; }
        .client-info-section { display: flex; align-items: center; gap: 20px; margin-bottom: 30px; padding-bottom: 25px; border-bottom: 2px solid #e2e8f0; }
        .client-avatar { width: 70px; height: 70px; border-radius: 15px; object-fit: cover; border: 3px solid #e2e8f0; }
        .client-avatar-placeholder { width: 70px; height: 70px; border-radius: 15px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; font-size: 32px; }
        .client-details { flex: 1; }
        .client-name-large { font-size: 24px; font-weight: 600; color: #2c3e50; margin-bottom: 5px; }
        .client-tracking { font-size: 14px; color: #64748b; }
        .progress-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 25px; }
        .stat-box { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; border-radius: 15px; color: white; text-align: center; }
        .stat-box.completed { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
        .stat-box.current { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
        .stat-box.remaining { background: linear-gradient(135deg, #64748b 0%, #475569 100%); }
        .stat-box.inactive { background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%); }
        .stat-value { font-size: 36px; font-weight: 700; margin-bottom: 5px; }
        .stat-label { font-size: 13px; opacity: 0.9; }
        .progress-bar-container { background: #e2e8f0; height: 40px; border-radius: 20px; overflow: hidden; position: relative; box-shadow: inset 0 2px 5px rgba(0,0,0,0.1); }
        .progress-bar { height: 100%; background: linear-gradient(90deg, #10b981 0%, #059669 100%); transition: width 0.5s ease; display: flex; align-items: center; justify-content: flex-end; padding-right: 15px; }
        .progress-percentage { color: white; font-weight: 700; font-size: 16px; }
        .timeline-container { position: relative; padding: 20px 0; }
        .timeline-line { position: absolute; right: 50px; top: 0; bottom: 0; width: 4px; background: #e2e8f0; }
        .stage-item { position: relative; padding: 0 0 30px 0; display: flex; gap: 20px; }
        .stage-item:last-child { padding-bottom: 0; }
        .stage-indicator { width: 100px; display: flex; flex-direction: column; align-items: center; gap: 10px; flex-shrink: 0; }
        .stage-icon { width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; z-index: 2; position: relative; box-shadow: 0 4px 10px rgba(0,0,0,0.15); }
        .stage-icon.completed { background: linear-gradient(135deg, #21385b 0%, #1a2a45 100%); color: white; }
        .stage-icon.under-review { background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white; }
        .stage-icon.pending { background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); color: white; }
        .stage-icon.rejected { background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); color: white; }
        .stage-icon.disabled { background: #b4b4b4; border: 3px solid #94a3b8; color: #64748b; opacity: 0.7; }
        .stage-icon.current { background: linear-gradient(135deg, #00b45d 0%, #059669 100%); color: white; animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { transform: scale(1); box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3); } 50% { transform: scale(1.05); box-shadow: 0 6px 15px rgba(239, 68, 68, 0.5); } }
        .stage-icon.pending { background: white; border: 3px solid #cbd5e0; color: #94a3b8; }
        .stage-icon.inactive { background: #cbd5e0; border: 3px solid #94a3b8; color: #64748b; opacity: 0.7; }
        .stage-order { font-size: 11px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 4px 10px; border-radius: 12px; }
        .stage-order.inactive { background: #e2e8f0; color: #94a3b8; }
        .stage-card { flex: 1; background: white; border-radius: 15px; padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); transition: all 0.3s; border: 2px solid transparent; }
        .stage-card:hover { transform: translateX(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
        .stage-card.completed { border-color: #10b981; background: linear-gradient(to left, #ecfdf5 0%, white 100%); }
        .stage-card.current { border-color: #ef4444; background: linear-gradient(to left, #fef2f2 0%, white 100%); }
        .stage-card.pending { border-color: #e2e8f0; }
        .stage-card.inactive { border-color: #cbd5e0; background: #f8f9fa; opacity: 0.8; }
        .stage-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; }
        .stage-title { font-size: 18px; font-weight: 600; color: #2c3e50; margin-bottom: 8px; }
        .stage-title.inactive { color: #64748b; }
        .stage-status-badge { padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-completed { background: #21385b22; color: #21385b; }
        .badge-under-review { background: #3498db22; color: #3498db; }
        .badge-pending { background: #f39c1222; color: #f39c12; }
        .badge-rejected { background: #e74c3c22; color: #e74c3c; }
        .badge-current { background: #00b45d22; color: #00b45d; }
        .badge-disabled { background: #e2e8f0; color: #64748b; }
        .stage-meta { display: flex; gap: 20px; margin-bottom: 15px; font-size: 13px; color: #64748b; }
        .meta-item { display: flex; align-items: center; gap: 6px; }
        .stage-actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .action-btn { padding: 8px 16px; border: none; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.3s; }
        .btn-details { background: #3b82f6; color: white; }
        .btn-details:hover { background: #2563eb; }
        .btn-edit { background: #8b5cf6; color: white; }
        .btn-edit:hover { background: #7c3aed; }
        .inactive-notice { background: #fef3c7; border: 2px solid #fbbf24; border-radius: 10px; padding: 12px 15px; margin-top: 15px; display: flex; align-items: center; gap: 10px; font-size: 13px; color: #92400e; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; }
        .modal.active { display: flex; }
        .modal-content { background: white; border-radius: 20px; padding: 35px; max-width: 900px; width: 90%; max-height: 90vh; overflow-y: auto; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 20px; border-bottom: 2px solid #e2e8f0; }
        .modal-title { font-size: 24px; font-weight: 600; color: #2c3e50; }
        .close-modal { background: none; border: none; font-size: 32px; cursor: pointer; color: #64748b; line-height: 1; transition: all 0.3s; }
        .close-modal:hover { color: #2c3e50; transform: rotate(90deg); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 14px; font-weight: 600; color: #2c3e50; margin-bottom: 8px; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 14px; font-family: inherit; resize: vertical; }
        .form-group textarea { min-height: 100px; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
        .form-group small { color: #64748b; font-size: 12px; display: block; margin-top: 5px; }
        .readonly-input { background: #f1f5f9 !important; cursor: not-allowed; }
        .section-divider { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 20px; border-radius: 10px; margin: 25px 0 15px 0; font-weight: 600; font-size: 15px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .checkbox-group { display: flex; flex-direction: column; gap: 15px; margin: 20px 0; }
        .checkbox-item { display: flex; align-items: center; gap: 12px; padding: 15px; background: #f8f9fa; border-radius: 10px; cursor: pointer; transition: all 0.3s; }
        .checkbox-item:hover { background: #f1f5f9; }
        .checkbox-item input[type="checkbox"] { width: 20px; height: 20px; cursor: pointer; }
        .checkbox-label { font-size: 14px; color: #2c3e50; font-weight: 500; }
        .btn { padding: 12px 30px; border: none; border-radius: 10px; font-size: 15px; font-weight: 600; cursor: pointer; transition: all 0.3s; }
        .btn-primary { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4); }
        .btn-secondary { background: #e2e8f0; color: #2c3e50; }
        .btn-secondary:hover { background: #cbd5e0; }
        .form-actions { display: flex; gap: 15px; margin-top: 25px; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .progress-stats { grid-template-columns: 1fr; }
            .stage-item { flex-direction: column; }
            .timeline-line { right: 25px; }
            .stage-indicator { width: 50px; }
            .stage-actions { flex-direction: column; }
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 إدارة المراحل - 60 مرحلة</h1>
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

        <div class="progress-overview">
            <div class="client-info-section">
                <?php if ($client['photo']): ?>
                    <img src="../assets/images/uploads/<?= htmlspecialchars($client['photo']) ?>" alt="صورة العميل" class="client-avatar">
                <?php else: ?>
                    <div class="client-avatar-placeholder">👤</div>
                <?php endif; ?>
                <div class="client-details">
                    <div class="client-name-large"><?= htmlspecialchars($client['full_name'] ?: $client['file_name']) ?></div>
                    <div class="client-tracking">رقم التتبع: <?= htmlspecialchars($client['tracking_number']) ?></div>
                </div>
            </div>

            <div class="progress-stats">
                <div class="stat-box">
                    <div class="stat-value"><?= $totalActiveStages ?></div>
                    <div class="stat-label">المراحل النشطة</div>
                </div>
                <div class="stat-box completed">
                    <div class="stat-value"><?= $completedActiveStages ?></div>
                    <div class="stat-label">مراحل مكتملة</div>
                </div>
                <div class="stat-box current">
                    <div class="stat-value"><?= count($currentStages) ?></div>
                    <div class="stat-label">مرحلة جارية</div>
                </div>
                <div class="stat-box remaining">
                    <div class="stat-value"><?= $totalActiveStages - $completedActiveStages ?></div>
                    <div class="stat-label">مراحل متبقية</div>
                </div>
                <div class="stat-box inactive">
                    <div class="stat-value"><?= count($inactiveStages) ?></div>
                    <div class="stat-label">مراحل معطلة</div>
                </div>
            </div>

            <div class="progress-bar-container">
                <div class="progress-bar" style="width: <?= $progressPercentage ?>%">
                    <span class="progress-percentage"><?= $progressPercentage ?>%</span>
                </div>
            </div>
        </div>

        <?php if (empty($stages)): ?>
            <div style="text-align: center; padding: 80px 20px; background: white; border-radius: 20px;">
                <div style="font-size: 80px; margin-bottom: 20px; opacity: 0.5;">📋</div>
                <div style="font-size: 20px; color: #64748b;">لا توجد مراحل محددة بعد</div>
            </div>
        <?php else: ?>
            <div class="timeline-container">
                <div class="timeline-line"></div>
                
                <?php foreach ($stages as $index => $stage): ?>
                    <?php
                    $isActive = isset($stage['is_active']) ? $stage['is_active'] == 1 : $stage['stage_order'] <= 43;
                    $stageStatus = isset($stage['stage_status']) ? $stage['stage_status'] : 'pending';
                    
                    // NEW COLOR LOGIC
                    if (!$isActive) {
                        $statusClass = 'disabled';
                        $boxColor = '#b4b4b4'; // Gray
                        $statusIcon = '⊗'; // Disabled icon
                        $statusBadge = 'معطلة';
                        $badgeClass = 'badge-disabled';
                    } else {
                        // Stage is active, check its status
                        switch($stageStatus) {
                            case 'under_review':
                                $statusClass = 'under-review';
                                $boxColor = '#3498db'; // Blue
                                $statusIcon = '🔵';
                                $statusBadge = 'جارية المراجعة';
                                $badgeClass = 'badge-under-review';
                                break;
                            case 'pending':
                                $statusClass = 'pending';
                                $boxColor = '#f39c12'; // Orange
                                $statusIcon = '🟠';
                                $statusBadge = 'معلق';
                                $badgeClass = 'badge-pending';
                                break;
                            case 'rejected':
                                $statusClass = 'rejected';
                                $boxColor = '#e74c3c'; // Red
                                $statusIcon = '❌';
                                $statusBadge = 'مرفوض';
                                $badgeClass = 'badge-rejected';
                                break;
                            case 'completed':
                                // Check if this is current (newly completed) or previous
                                if ($stage['is_current'] == 1) {
                                    $statusClass = 'current';
                                    $boxColor = '#00b45d'; // Green
                                    $statusIcon = '⟳';
                                    $statusBadge = 'جارية';
                                    $badgeClass = 'badge-current';
                                } else {
                                    $statusClass = 'completed';
                                    $boxColor = '#21385b'; // Dark Blue
                                    $statusIcon = '✓';
                                    $statusBadge = 'مكتملة';
                                    $badgeClass = 'badge-completed';
                                }
                                break;
                            default:
                                $statusClass = 'pending';
                                $boxColor = '#00b45d'; // Green (enabled but not started)
                                $statusIcon = '○';
                                $statusBadge = 'مفعلة';
                                $badgeClass = 'badge-pending';
                        }
                    }
                    ?>
                    
                    <div class="stage-item">
                        <div class="stage-indicator">
                            <div class="stage-icon <?= $statusClass ?>" style="background: <?= $boxColor ?>;"><?= $statusIcon ?></div>
                            <div class="stage-order <?= !$isActive ? 'inactive' : '' ?>">#<?= $stage['stage_order'] ?></div>
                        </div>

                        <div class="stage-card <?= $statusClass ?>" style="border-color: <?= $boxColor ?>;">
                            <div class="stage-header">
                                <div>
                                    <div class="stage-title <?= !$isActive ? 'inactive' : '' ?>"><?= htmlspecialchars($stage['stage_name']) ?></div>
                                    <span class="stage-status-badge <?= $badgeClass ?>" style="background-color: <?= $boxColor ?>22; color: <?= $boxColor ?>;"><?= $statusBadge ?></span>
                                </div>
                            </div>

                            <?php if ($stage['completed_date'] || $stage['completion_date_text'] || $stage['details']): ?>
                                <div class="stage-meta">
                                    <?php if ($stage['completion_date_text']): ?>
                                        <div class="meta-item">
                                            <span>⏰</span>
                                            <span>تاريخ الإكمال: <?= htmlspecialchars($stage['completion_date_text']) ?></span>
                                        </div>
                                    <?php elseif ($stage['completed_date']): ?>
                                        <div class="meta-item">
                                            <span>⏰</span>
                                            <span>تم في: <?= date('d-m-Y H:i', strtotime($stage['completed_date'])) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($stage['details']): ?>
                                        <div class="meta-item">
                                            <span>📝</span>
                                            <span>يحتوي على تفاصيل</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <div class="stage-actions">
                                <button class="action-btn btn-details" onclick='showDetails(<?= json_encode($stage, JSON_UNESCAPED_UNICODE) ?>)'>📄 التفاصيل</button>
                                <button class="action-btn btn-edit" onclick='editStage(<?= json_encode($stage, JSON_UNESCAPED_UNICODE) ?>)'>✏️ تعديل</button>
                            </div>

                            <?php if (!$isActive): ?>
                                <div class="inactive-notice">
                                    <span>⚠️</span>
                                    <span>مرحلة معطلة - يمكنك تفعيلها من زر التعديل</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal التفاصيل -->
    <div id="detailsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="detailsStageName"></h3>
                <button type="button" class="close-modal" onclick="closeDetailsModal()">×</button>
            </div>
            <div id="detailsContent" style="color: #64748b; line-height: 1.8;"></div>
        </div>
    </div>

    <!-- Modal التعديل -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">✏️ تعديل المرحلة الكاملة</h3>
                <button type="button" class="close-modal" onclick="closeEditModal()">×</button>
            </div>
            
            <form method="POST">
                <input type="hidden" name="update_stage" value="1">
                <input type="hidden" name="stage_id" id="editStageId">

                <div class="form-group">
                    <label>اسم المرحلة</label>
                    <input type="text" id="editStageName" readonly class="readonly-input">
                </div>

                <!-- حالة المرحلة -->
                <div class="section-divider">⚙️ حالة المرحلة</div>
                <div class="checkbox-group">
                    <label class="checkbox-item">
                        <input type="checkbox" name="is_active" id="editIsActive" onchange="toggleStatusOptions()">
                        <span class="checkbox-label">⚡ تفعيل هذه المرحلة</span>
                    </label>
                    <label class="checkbox-item">
                        <input type="checkbox" name="is_completed" id="editIsCompleted">
                        <span class="checkbox-label">✓ تم إكمال هذه المرحلة</span>
                    </label>
                    <label class="checkbox-item">
                        <input type="checkbox" name="is_current" id="editIsCurrent">
                        <span class="checkbox-label">⟳ هذه هي المرحلة الجارية حالياً</span>
                    </label>
                    <label class="checkbox-item">
                        <input type="checkbox" name="show_details" id="editShowDetails">
                        <span class="checkbox-label">👁️ إظهار التفاصيل للعميل</span>
                    </label>
                </div>

                <!-- NEW: Stage Status Radio Buttons (only when active) -->
                <div id="statusOptionsSection" style="display: none;">
                    <div class="section-divider">🎨 حالة المرحلة (إجباري عند التفعيل)</div>
                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 10px; padding: 12px; background: #3498db22; border-radius: 8px; cursor: pointer; margin-bottom: 10px;">
                            <input type="radio" name="stage_status" value="under_review" id="statusUnderReview">
                            <span>🔵 <strong>جارية المراجعة</strong> - Under Review (Blue)</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 10px; padding: 12px; background: #f39c1222; border-radius: 8px; cursor: pointer; margin-bottom: 10px;">
                            <input type="radio" name="stage_status" value="pending" id="statusPending">
                            <span>🟠 <strong>معلق</strong> - Pending (Orange)</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 10px; padding: 12px; background: #e74c3c22; border-radius: 8px; cursor: pointer; margin-bottom: 10px;">
                            <input type="radio" name="stage_status" value="rejected" id="statusRejected">
                            <span>❌ <strong>مرفوض</strong> - Rejected (Red)</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 10px; padding: 12px; background: #00b45d22; border-radius: 8px; cursor: pointer;">
                            <input type="radio" name="stage_status" value="completed" id="statusCompleted">
                            <span>✅ <strong>مكتمل</strong> - Completed (Green → Auto-activates next stage)</span>
                        </label>
                        <small style="color: #64748b; display: block; margin-top: 10px;">⚠️ عند اختيار "مكتمل"، سيتم تفعيل المرحلة التالية تلقائياً</small>
                    </div>
                </div>

                <!-- NEW: Manual Completion Date -->
                <div class="form-group">
                    <label>تاريخ الإكمال (يدوي - نص حر)</label>
                    <input type="text" name="completion_date_text" id="editCompletionDateText" 
                           placeholder="مثال: 2025-01-15 أو 'قريباً' أو 'لا يوجد'">
                    <small>يمكنك كتابة أي نص (تاريخ أو نص حر)</small>
                </div>

                <div class="form-group">
                    <label>ملاحظات داخلية (للأدمن فقط)</label>
                    <textarea name="details" id="editDetails" rows="3" placeholder="ملاحظات خاصة بالإدارة..."></textarea>
                </div>

                <!-- وصف المرحلة -->
                <div class="section-divider">📝 وصف المرحلة للعميل (القسم الأول)</div>
                <div class="form-group">
                    <label>الوصف الكامل للمرحلة</label>
                    <textarea name="stage_description" id="editStageDescription" rows="5" 
                              placeholder="اكتب الوصف الكامل للمرحلة كما سيظهر للعميل..."></textarea>
                    <small>هذا النص سيظهر للعميل في بداية صفحة تفاصيل المرحلة</small>
                </div>

                <!-- معلومات المرحلة -->
                <div class="section-divider">ℹ️ معلومات المرحلة للعميل (القسم الثاني)</div>
                <div class="form-row">
                    <div class="form-group">
                        <label>الجهة المسؤولة (Responsible Authority)</label>
                        <input type="text" name="responsible_authority" id="editResponsibleAuthority" 
                               placeholder="مثال: Immigration Department">
                    </div>
                    <div class="form-group">
                        <label>معلومات المرحلة (Stage)</label>
                        <input type="text" name="stage_info" id="editStageInfo" 
                               placeholder="مثال: File Preparation">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>حالة المرحلة (Stage Status)</label>
                        <input type="text" name="stage_status_text" id="editStageStatusText" 
                               placeholder="مثال: Completed / In Progress">
                    </div>
                    <div class="form-group">
                        <label>رقم المرجع الداخلي (Internal Reference)</label>
                        <input type="text" name="internal_ref_number" id="editInternalRefNumber" 
                               placeholder="مثال: 76347864//2025">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>رقم التتبع المؤقت (Temporary Tracking)</label>
                        <input type="text" name="temp_tracking_number" id="editTempTrackingNumber" 
                               placeholder="مثال: 74637684-4238">
                    </div>
                    <div class="form-group">
                        <label>تاريخ البدء (Start Date)</label>
                        <input type="date" name="start_date" id="editStartDate">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>تاريخ الإكمال (Completion Date)</label>
                        <input type="date" name="completion_date_custom" id="editCompletionDateCustom">
                    </div>
                    <div class="form-group">
                        <label>مصرح من قبل (Authorized by)</label>
                        <input type="text" name="authorized_by" id="editAuthorizedBy" 
                               placeholder="مثال: Legal Advisor">
                    </div>
                </div>

                <!-- الإجراءات -->
                <div class="section-divider">✅ الإجراءات المطلوبة (القسم الثالث)</div>
                <div class="form-group">
                    <label>إجراءات طالب اللجوء (Asylum Seeker Actions)</label>
                    <textarea name="asylum_seeker_actions" id="editAsylumSeekerActions" rows="3" 
                              placeholder="مثال:&#10;✓ شهادة دراسية&#10;✓ صورة جواز السفر"></textarea>
                    <label class="checkbox-item" style="margin-top: 10px;">
                        <input type="checkbox" name="show_asylum_actions" id="editShowAsylumActions" checked>
                        <span class="checkbox-label">👁️ إظهار للعميل</span>
                    </label>
                </div>

                <div class="form-group">
                    <label>إجراءات المحامي (Lawyer Actions)</label>
                    <textarea name="lawyer_actions" id="editLawyerActions" rows="3" 
                              placeholder="مثال:&#10;✓ دفع رسوم ترجمة وثائق&#10;✓ تقديم الأوراق الرسمية"></textarea>
                    <label class="checkbox-item" style="margin-top: 10px;">
                        <input type="checkbox" name="show_lawyer_actions" id="editShowLawyerActions" checked>
                        <span class="checkbox-label">👁️ إظهار للعميل</span>
                    </label>
                </div>

                <div class="form-group">
                    <label>الملاحظات (Notes)</label>
                    <textarea name="stage_notes" id="editStageNotes" rows="3" 
                              placeholder="أي ملاحظات إضافية..."></textarea>
                    <label class="checkbox-item" style="margin-top: 10px;">
                        <input type="checkbox" name="show_notes" id="editShowNotes" checked>
                        <span class="checkbox-label">👁️ إظهار للعميل</span>
                    </label>
                </div>

                <!-- Stage 41 Special Fields -->
                <div id="stage41Fields" style="display: none;">
                    <div class="section-divider">💰 حقول خاصة بالمرحلة 41</div>
                    <div class="form-group">
                        <label>جهة الدفع (Payment Entity)</label>
                        <input type="text" name="payment_entity" id="editPaymentEntity" 
                               placeholder="مثال: Immigration Office">
                    </div>
                    <div class="form-group">
                        <label>المبلغ المطلوب (Required Amount)</label>
                        <input type="text" name="required_amount" id="editRequiredAmount" 
                               placeholder="مثال: $500 CAD">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 حفظ جميع التغييرات</button>
                    <button type="button" class="btn btn-secondary" onclick="closeEditModal()">❌ إلغاء</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showDetails(stage) {
            document.getElementById('detailsStageName').textContent = stage.stage_name;
            let content = '<div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 15px;">';
            content += '<div style="display: flex; gap: 15px; margin-bottom: 15px; flex-wrap: wrap;">';
            content += '<div><strong>الترتيب:</strong> #' + stage.stage_order + '</div>';
            const isActive = (typeof stage.is_active !== 'undefined') ? stage.is_active == 1 : stage.stage_order <= 43;
            if (!isActive) {
                content += '<div style="background: #fef3c7; color: #92400e; padding: 5px 12px; border-radius: 12px;"><strong>⚠️ مرحلة معطلة</strong></div>';
            } else {
                content += '<div><strong>الحالة:</strong> ' + (stage.is_completed ? '✓ مكتملة' : (stage.is_current ? '⟳ جارية' : '○ معلقة')) + '</div>';
            }
            content += '</div>';
            if (stage.completed_date) {
                content += '<div><strong>تاريخ الإكمال:</strong> ' + new Date(stage.completed_date).toLocaleString('ar-EG') + '</div>';
            }
            content += '</div>';
            if (stage.details) {
                content += '<div style="background: white; padding: 20px; border: 2px solid #e2e8f0; border-radius: 10px;">';
                content += '<strong style="display: block; margin-bottom: 10px;">📝 التفاصيل:</strong>';
                content += '<p style="white-space: pre-wrap;">' + stage.details + '</p>';
                content += '</div>';
            } else {
                content += '<div style="text-align: center; padding: 40px; color: #94a3b8;">لا توجد تفاصيل مضافة لهذه المرحلة</div>';
            }
            document.getElementById('detailsContent').innerHTML = content;
            document.getElementById('detailsModal').classList.add('active');
        }

        function closeDetailsModal() {
            document.getElementById('detailsModal').classList.remove('active');
        }

        function editStage(stage) {
            document.getElementById('editStageId').value = stage.id;
            document.getElementById('editStageName').value = stage.stage_name;
            const isActive = (typeof stage.is_active !== 'undefined') ? stage.is_active == 1 : stage.stage_order <= 43;
            document.getElementById('editIsActive').checked = isActive;
            document.getElementById('editIsCompleted').checked = stage.is_completed == 1;
            document.getElementById('editIsCurrent').checked = stage.is_current == 1;
            document.getElementById('editShowDetails').checked = stage.show_details == 1;
            document.getElementById('editDetails').value = stage.details || '';
            
            // NEW: Stage status radio buttons
            const stageStatus = stage.stage_status || 'pending';
            document.getElementById('statusUnderReview').checked = (stageStatus === 'under_review');
            document.getElementById('statusPending').checked = (stageStatus === 'pending');
            document.getElementById('statusRejected').checked = (stageStatus === 'rejected');
            document.getElementById('statusCompleted').checked = (stageStatus === 'completed');
            
            // Show/hide status options based on is_active
            toggleStatusOptions();
            
            // NEW: Manual completion date text
            document.getElementById('editCompletionDateText').value = stage.completion_date_text || '';
            
            // NEW: Show/hide toggles
            document.getElementById('editShowAsylumActions').checked = (stage.show_asylum_actions !== 0);
            document.getElementById('editShowLawyerActions').checked = (stage.show_lawyer_actions !== 0);
            document.getElementById('editShowNotes').checked = (stage.show_notes !== 0);
            
            // الحقول الجديدة
            document.getElementById('editStageDescription').value = stage.stage_description || '';
            document.getElementById('editResponsibleAuthority').value = stage.responsible_authority || '';
            document.getElementById('editStageInfo').value = stage.stage_info || '';
            document.getElementById('editStageStatusText').value = stage.stage_status_text || '';
            document.getElementById('editInternalRefNumber').value = stage.internal_ref_number || '';
            document.getElementById('editTempTrackingNumber').value = stage.temp_tracking_number || '';
            document.getElementById('editStartDate').value = stage.start_date || '';
            document.getElementById('editCompletionDateCustom').value = stage.completion_date_custom || '';
            document.getElementById('editAuthorizedBy').value = stage.authorized_by || '';
            document.getElementById('editAsylumSeekerActions').value = stage.asylum_seeker_actions || '';
            document.getElementById('editLawyerActions').value = stage.lawyer_actions || '';
            document.getElementById('editStageNotes').value = stage.stage_notes || '';
            
            // NEW: Stage 41 special fields
            if (stage.stage_order == 41) {
                document.getElementById('stage41Fields').style.display = 'block';
                document.getElementById('editPaymentEntity').value = stage.payment_entity || '';
                document.getElementById('editRequiredAmount').value = stage.required_amount || '';
            } else {
                document.getElementById('stage41Fields').style.display = 'none';
            }
            
            document.getElementById('editModal').classList.add('active');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
        }

        function toggleStatusOptions() {
            const isActive = document.getElementById('editIsActive').checked;
            const statusSection = document.getElementById('statusOptionsSection');
            if (isActive) {
                statusSection.style.display = 'block';
            } else {
                statusSection.style.display = 'none';
            }
        }

        document.getElementById('detailsModal').addEventListener('click', function(e) {
            if (e.target === this) closeDetailsModal();
        });

        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) closeEditModal();
        });
    </script>
</body>
</html>