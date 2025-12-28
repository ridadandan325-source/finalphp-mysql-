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
    $stock = (int)($_POST['stock'] ?? 0);
    
    if ($productId > 0) {
        if ($productModel->updateStock($productId, $stock)) {
            $_SESSION['success_message'] = 'تم تحديث المخزون بنجاح';
        } else {
            $_SESSION['error_message'] = 'فشل تحديث المخزون';
        }
    }
}

header("Location: " . BASE_URL . '/admin/dashboard.php');
exit();
?>

