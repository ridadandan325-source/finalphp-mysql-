<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/Models/Cart.php';
require_once __DIR__ . '/../app/Models/Product.php';

header('Content-Type: application/json');

$cartModel = new Cart();
$productModel = new Product();

$cartItems = $cartModel->getItems();
$items = [];
$total = 0;

foreach ($cartItems as $cartItem) {
    $product = $productModel->getById($cartItem['product_id']);
    if ($product) {
        $itemPrice = $cartItem['price'] * $cartItem['quantity'];
        $total += $itemPrice;
        
        $images = $productModel->getImages($product['id']);
        $mainImage = !empty($images) ? $images[0]['image_url'] : 'https://images.unsplash.com/photo-1560769629-975ec94e6a86?w=400';
        
        $items[] = [
            'cart_key' => $cartItem['id'],
            'product_id' => $product['id'],
            'name' => $product['name'],
            'price' => number_format($cartItem['price'], 2),
            'quantity' => $cartItem['quantity'],
            'image' => $mainImage,
            'subtotal' => number_format($itemPrice, 2)
        ];
    }
}

echo json_encode([
    'success' => true,
    'items' => $items,
    'total' => number_format($total, 2),
    'count' => $cartModel->getCount()
], JSON_UNESCAPED_UNICODE);
?>
