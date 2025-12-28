<?php
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/Models/Product.php';
require_once __DIR__ . '/../app/Models/Cart.php';

$productModel = new Product();
$cartModel = new Cart();

// معالجة POST قبل تحميل header
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        $variantId = !empty($_POST['variant_id']) ? (int)$_POST['variant_id'] : null;
        
        if ($productId > 0) {
            $product = $productModel->getById($productId);
            if ($product) {
                $cartModel->addItem($productId, $quantity, $variantId, $product['price']);
                header("Location: " . BASE_URL . '/cart.php');
                exit();
            }
        }
    } elseif ($action === 'update') {
        $cartItemId = (int)($_POST['cart_key'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        
        if ($cartItemId > 0) {
            $cartModel->updateQuantity($cartItemId, $quantity);
        }
        
        header("Location: " . BASE_URL . '/cart.php');
        exit();
    } elseif ($action === 'remove') {
        $cartItemId = (int)($_POST['cart_key'] ?? 0);
        if ($cartItemId > 0) {
            $cartModel->removeItem($cartItemId);
        }
        
        header("Location: " . BASE_URL . '/cart.php');
        exit();
    }
}

// جلب المنتجات من السلة (من قاعدة البيانات)
$cartItems = $cartModel->getItems();
$cartProducts = [];
$subtotal = 0;

foreach ($cartItems as $cartItem) {
    $product = $productModel->getById($cartItem['product_id']);
    if ($product) {
        $variant = null;
        if ($cartItem['variant_id']) {
            $variant = $productModel->getVariantById($cartItem['variant_id']);
        }
        
        $itemTotal = $cartItem['price'] * $cartItem['quantity'];
        $subtotal += $itemTotal;
        
        $cartProducts[] = [
            'key' => $cartItem['id'], // استخدام ID من قاعدة البيانات
            'product' => $product,
            'variant' => $variant,
            'quantity' => $cartItem['quantity'],
            'price' => $cartItem['price'],
            'total' => $itemTotal
        ];
    }
}

// إذا لم يكن POST، نكمل تحميل الصفحة
$pageTitle = 'سلة التسوق';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container my-5">
    <h2 class="mb-4">سلة التسوق</h2>
    
    <?php if (empty($cartProducts)): ?>
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-cart-x fs-1 d-block mb-3"></i>
            <h4>سلة التسوق فارغة</h4>
            <p class="mb-4">ابدأ التسوق لإضافة منتجات إلى سلتك.</p>
            <a href="<?php echo getBaseUrl(); ?>/" class="btn btn-primary btn-lg">
                <i class="bi bi-shop me-2"></i> تصفح المنتجات
            </a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>المنتج</th>
                                    <th>المقاس/اللون</th>
                                    <th>السعر</th>
                                    <th>الكمية</th>
                                    <th>المجموع</th>
                                    <th>الإجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartProducts as $cartItem): 
                                    $images = $productModel->getImages($cartItem['product']['id']);
                                    $mainImage = !empty($images) ? $images[0]['image_url'] : 'assets/images/placeholder.jpg';
                                ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo getImageUrl($mainImage); ?>" alt="<?php echo htmlspecialchars($cartItem['product']['name']); ?>" class="img-thumbnail me-3" style="width: 80px; height: 80px; object-fit: cover;" onerror="this.src='assets/images/placeholder.jpg'">
                                                <div>
                                                    <a href="<?php echo getBaseUrl(); ?>/product.php?slug=<?php echo $cartItem['product']['slug']; ?>" class="text-decoration-none text-dark">
                                                        <strong><?php echo htmlspecialchars($cartItem['product']['name']); ?></strong>
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($cartItem['variant']): ?>
                                                <?php echo htmlspecialchars($cartItem['variant']['size']); ?> / <?php echo htmlspecialchars($cartItem['variant']['color']); ?>
                                            <?php else: ?>
                                                <span class="text-muted">غير محدد</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo formatPrice($cartItem['price']); ?></td>
                                        <td>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="cart_key" value="<?php echo htmlspecialchars($cartItem['key']); ?>">
                                                <input type="number" name="quantity" value="<?php echo $cartItem['quantity']; ?>" min="1" max="10" class="form-control form-control-sm" style="width: 80px;" onchange="this.form.submit()">
                                            </form>
                                        </td>
                                        <td><strong><?php echo formatPrice($cartItem['total']); ?></strong></td>
                                        <td>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="remove">
                                                <input type="hidden" name="cart_key" value="<?php echo htmlspecialchars($cartItem['key']); ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('حذف هذا المنتج من السلة؟')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5>ملخص الطلب</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span>المجموع الفرعي:</span>
                            <strong><?php echo formatPrice($subtotal); ?></strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <span><strong>المجموع الكلي:</strong></span>
                            <strong class="text-primary"><?php echo formatPrice($subtotal); ?></strong>
                        </div>
                        <a href="<?php echo getBaseUrl(); ?>/checkout.php" class="btn btn-primary w-100 btn-lg">
                            إتمام الطلب
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>/" class="btn btn-outline-secondary w-100 mt-2">
                            متابعة التسوق
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
