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
    $name = sanitize($_POST['name']);
    $slug = sanitize($_POST['slug']);
    
    $categoryModel = new Category();
    
    if ($categoryModel->update($id, $name, $slug)) {
        $_SESSION['success_message'] = 'تم تحديث القسم بنجاح';
    } else {
        $_SESSION['error_message'] = 'حدث خطأ أثناء تحديث القسم';
    }
    
    header("Location: " . getBaseUrl() . '/admin/categories_products.php?category_id=' . $id);
    exit();
}

header("Location: " . getBaseUrl() . '/admin/categories_products.php');
exit();
?>


