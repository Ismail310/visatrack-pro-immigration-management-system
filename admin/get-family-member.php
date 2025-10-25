<?php
require_once '../config/config.php';
checkSession();
header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'معرف فرد الأسرة مطلوب']);
    exit;
}

$familyId = (int)$_GET['id'];
$member = fetchOne("SELECT * FROM family_members WHERE id = ?", [$familyId]);

if ($member) {
    echo json_encode(['success' => true, 'member' => $member]);
} else {
    echo json_encode(['success' => false, 'message' => 'فرد الأسرة غير موجود']);
}
?>