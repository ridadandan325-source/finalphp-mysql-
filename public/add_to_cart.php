<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/Models/Cart.php';
require_once __DIR__ . '/../app/Models/Product.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 1);
    $variantId = !empty($_POST['variant_id']) ? (int)$_POST['variant_id'] : null;
    
    if ($productId > 0) {
        $productModel = new Product();
        $product = $productModel->getById($productId);
        
        if ($product) {
            $cartModel = new Cart();
            $success = $cartModel->addItem($productId, $quantity, $variantId, $product['price']);
            
            if ($success) {
                echo json_encode([
                    'success' => true,
                    'message' => 'تم إضافة المنتج للسلة بنجاح',
                    'cart_count' => $cartModel->getCount(),
                    'product_name' => $product['name']
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
        }
    }
}

echo json_encode([
    'success' => false,
    'message' => 'حدث خطأ في إضافة المنتج'
], JSON_UNESCAPED_UNICODE);
?>
