<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../includes/header.php';
requireLogin();
requireAdmin();

require_once __DIR__ . '/../../app/Models/User.php';

$userModel = new User();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = (int)($_POST['user_id'] ?? 0);
    
    if ($userId > 0 && $userId != $_SESSION['user_id']) {
        if ($userModel->delete($userId)) {
            $_SESSION['success_message'] = 'تم حذف المستخدم بنجاح';
        } else {
            $_SESSION['error_message'] = 'فشل حذف المستخدم';
        }
    }
}

header("Location: " . getBaseUrl() . '/admin/dashboard.php');
exit();
?>

