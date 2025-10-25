<?php
require_once '../config/config.php';
checkSession();
header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'معرف الوثيقة مطلوب']);
    exit;
}

$documentId = (int)$_GET['id'];
$document = fetchOne("SELECT * FROM family_member_documents WHERE id = ?", [$documentId]);

if ($document) {
    if ($document['file_path']) {
        deleteFile($document['file_path']);
    }
    query("DELETE FROM family_member_documents WHERE id = ?", [$documentId]);
    echo json_encode(['success' => true, 'message' => 'تم حذف الوثيقة بنجاح']);
} else {
    echo json_encode(['success' => false, 'message' => 'الوثيقة غير موجودة']);
}
?>