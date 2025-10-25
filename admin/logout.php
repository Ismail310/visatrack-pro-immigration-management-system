<?php
require_once '../config/config.php';

// تدمير الجلسة
session_unset();
session_destroy();

// حذف الكوكيز إذا كانت موجودة
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// إعادة التوجيه لصفحة تسجيل الدخول
redirect(BASE_URL . 'admin/login.php');
?>