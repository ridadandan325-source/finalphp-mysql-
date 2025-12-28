<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../includes/header.php';

requireLogin();
requireAdmin();

require_once __DIR__ . '/../../app/Models/Category.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    
    $categoryModel = new Category();
    
    if ($categoryModel->delete($id)) {
        $_SESSION['success_message'] = 'تم حذف القسم وجميع منتجاته بنجاح';
    } else {
        $_SESSION['error_message'] = 'حدث خطأ أثناء حذف القسم';
    }
    
    header("Location: " . getBaseUrl() . '/admin/categories_products.php');
    exit();
}

header("Location: " . getBaseUrl() . '/admin/categories_products.php');
exit();
?>


