<?php
require_once '../config/config.php';
checkSession();
header('Content-Type: application/json');

if (!isset($_GET['family_id'])) {
    echo json_encode(['success' => false, 'message' => 'معرف فرد الأسرة مطلوب']);
    exit;
}

$familyId = (int)$_GET['family_id'];
$documents = fetchAll("SELECT * FROM family_member_documents WHERE family_member_id = ? ORDER BY created_at DESC", [$familyId]);

echo json_encode(['success' => true, 'documents' => $documents]);
?>