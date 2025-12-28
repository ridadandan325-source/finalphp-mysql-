<?php
require_once __DIR__ . '/../includes/header.php';

requireLogin();
requireAdmin();

require_once __DIR__ . '/../../app/Models/Category.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $slug = !empty($_POST['slug']) ? sanitize($_POST['slug']) : generateSlug($name);
    
    $categoryModel = new Category();
    
    if ($categoryModel->create($name, $slug)) {
        $_SESSION['success_message'] = 'تم إضافة القسم بنجاح';
    } else {
        $_SESSION['error_message'] = 'حدث خطأ أثناء إضافة القسم';
    }
    
    redirect('/admin/categories_products.php');
}

redirect('/admin/categories_products.php');
?>






