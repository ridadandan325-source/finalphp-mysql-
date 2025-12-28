<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/Models/Cart.php';

header('Content-Type: application/json');

$cartItemId = (int)($_POST['cart_key'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 0);

if ($cartItemId > 0) {
    $cartModel = new Cart();
    $success = $cartModel->updateQuantity($cartItemId, $quantity);
    
    if ($success) {
        echo json_encode([
            'success' => true,
            'cart_count' => $cartModel->getCount(),
            'message' => $quantity <= 0 ? 'تم حذف المنتج' : 'تم تحديث الكمية'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

echo json_encode([
    'success' => false,
    'message' => 'حدث خطأ في التحديث'
], JSON_UNESCAPED_UNICODE);
?>
