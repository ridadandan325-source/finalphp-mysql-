<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../app/config.php';
require_once __DIR__ . '/../../app/Database.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
require_once __DIR__ . '/../../app/Models/Product.php';

// التحقق من تسجيل الدخول والصلاحيات
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: " . BASE_URL . '/login.php');
    exit();
}

$productModel = new Product();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int)($_POST['product_id'] ?? 0);
    
    if ($productId > 0) {
        if ($productModel->delete($productId)) {
            $_SESSION['success_message'] = 'تم حذف المنتج بنجاح';
        } else {
            $_SESSION['error_message'] = 'فشل حذف المنتج';
        }
    }
}

header("Location: " . BASE_URL . '/admin/dashboard.php');
exit();
?>

