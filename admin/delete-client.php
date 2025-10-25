<?php
require_once '../config/config.php';
checkSession();

// التحقق من وجود معرف العميل
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = 'معرف العميل غير صحيح';
    redirect(BASE_URL . 'admin/index.php');
}

$clientId = (int)$_GET['id'];

// التحقق من وجود العميل
$client = fetchOne("SELECT * FROM clients WHERE id = ?", [$clientId]);

if (!$client) {
    $_SESSION['error'] = 'العميل غير موجود';
    redirect(BASE_URL . 'admin/index.php');
}

try {
    // 1. جلب جميع الوثائق المرتبطة بالعميل لحذف الملفات
    $documents = fetchAll("SELECT file_path FROM documents WHERE client_id = ?", [$clientId]);
    foreach ($documents as $document) {
        if ($document['file_path'] && file_exists('../assets/images/uploads/' . $document['file_path'])) {
            unlink('../assets/images/uploads/' . $document['file_path']);
        }
    }
    
    // 2. حذف صورة العميل
    if ($client['photo'] && file_exists('../assets/images/uploads/' . $client['photo'])) {
        unlink('../assets/images/uploads/' . $client['photo']);
    }
    
    // 3. جلب وحذف صور أفراد الأسرة
    $familyMembers = fetchAll("SELECT photo FROM family_members WHERE client_id = ?", [$clientId]);
    foreach ($familyMembers as $member) {
        if ($member['photo'] && file_exists('../assets/images/uploads/' . $member['photo'])) {
            unlink('../assets/images/uploads/' . $member['photo']);
        }
    }
    
    // 4. حذف البيانات من قاعدة البيانات بالترتيب الصحيح
    
    // حذف أقوال العميل
    query("DELETE FROM client_statements WHERE client_id = ?", [$clientId]);
    
    // حذف المراحل
    query("DELETE FROM stages WHERE client_id = ?", [$clientId]);
    
    // حذف الوثائق
    query("DELETE FROM documents WHERE client_id = ?", [$clientId]);
    
    // حذف أفراد الأسرة
    query("DELETE FROM family_members WHERE client_id = ?", [$clientId]);
    
    // حذف التفاصيل الإضافية
    query("DELETE FROM client_details WHERE client_id = ?", [$clientId]);
    
    // حذف العميل نفسه
    query("DELETE FROM clients WHERE id = ?", [$clientId]);
    
    $_SESSION['success'] = 'تم حذف العميل وجميع بياناته بنجاح';
    redirect(BASE_URL . 'admin/index.php');
    
} catch (Exception $e) {
    $_SESSION['error'] = 'حدث خطأ أثناء حذف العميل: ' . $e->getMessage();
    redirect(BASE_URL . 'admin/index.php');
}