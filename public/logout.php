<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// تنظيف جميع متغيرات الجلسة
$_SESSION = array();

// حذف ملف الكوكي الخاص بالجلسة
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// إغلاق الجلسة قبل تدميرها
session_write_close();

// تدمير الجلسة
session_destroy();

require_once __DIR__ . '/../app/config.php';

// توجيه للصفحة الرئيسية
header("Location: " . BASE_URL . "/");
exit();
?>

