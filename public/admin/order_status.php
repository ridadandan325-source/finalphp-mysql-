<?php
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

require_once __DIR__ . '/../../app/config.php';
require_once __DIR__ . '/../../app/Database.php';
require_once __DIR__ . '/../../app/helpers/functions.php';

// التحقق من تسجيل الدخول والصلاحيات
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: " . BASE_URL . '/login.php');
    exit();
}

require_once __DIR__ . '/../../app/Models/Order.php';

$orderModel = new Order();

// معالجة POST قبل أي output
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $status = sanitize($_POST['status'] ?? 'pending');
    
    if ($orderId > 0) {
        if ($orderModel->updateStatus($orderId, $status)) {
            $_SESSION['success_message'] = 'تم تحديث حالة الطلب بنجاح';
        } else {
            $_SESSION['error_message'] = 'فشل تحديث حالة الطلب';
        }
    }
}

// التوجيه إلى صفحة الطلبات في الداشبورد
header("Location: " . BASE_URL . '/admin/dashboard.php#orders');
exit();
?>

