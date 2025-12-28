<?php
$pageTitle = 'المنتج';
require_once __DIR__ . '/includes/header.php';

$productModel = new Product();
$slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';

if (empty($slug)) {
    redirect(getBaseUrl() . '/');
}

$product = $productModel->getBySlug($slug);

if (!$product) {
    redirect(getBaseUrl() . '/');
}

$pageTitle = $product['name'];
$images = $productModel->getImages($product['id']);
$variants = $productModel->getVariants($product['id']);
$reviews = $productModel->getReviews($product['id']);
$ratingInfo = $productModel->getAverageRating($product['id']);

$sizes = [];
$colors = [];
foreach ($variants as $variant) {
    if (!in_array($variant['size'], $sizes)) {
        $sizes[] = $variant['size'];
    }
    if (!in_array($variant['color'], $colors)) {
        $colors[] = $variant['color'];
    }
}
sort($sizes);
?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-6">
            <div class="product-gallery">
                <?php if (!empty($images)): ?>
                    <div class="main-image mb-3">
                        <img id="mainProductImage" src="<?php echo getImageUrl($images[0]['image_url']); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.src='assets/images/placeholder.jpg'">
                    </div>
                    <?php if (count($images) > 1): ?>
                        <div class="thumbnail-images d-flex gap-2">
                            <?php foreach ($images as $img): ?>
                                <img src="<?php echo getImageUrl($img['image_url']); ?>" class="thumbnail-img" alt="Thumbnail" onclick="changeMainImage('<?php echo getImageUrl($img['image_url']); ?>')" onerror="this.src='assets/images/placeholder.jpg'">
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <img src="assets/images/placeholder.jpg" class="img-fluid" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-6">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <p class="text-muted">رمز المنتج: <?php echo htmlspecialchars($product['sku']); ?></p>
            
            <div class="rating mb-3">
                <?php if ($ratingInfo['review_count'] > 0): ?>
                    <span class="text-warning">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star<?php echo $i <= round($ratingInfo['avg_rating']) ? '-fill' : ''; ?>"></i>
                        <?php endfor; ?>
                    </span>
                    <span class="ms-2"><?php echo number_format($ratingInfo['avg_rating'], 1); ?> (<?php echo $ratingInfo['review_count']; ?> تقييم)</span>
                <?php else: ?>
                    <span class="text-muted">لا توجد تقييمات بعد</span>
                <?php endif; ?>
            </div>

            <div class="price mb-3">
                <h3 class="text-primary"><?php echo formatPrice($product['price']); ?></h3>
                <?php if ($product['old_price']): ?>
                    <span class="text-muted text-decoration-line-through"><?php echo formatPrice($product['old_price']); ?></span>
                <?php endif; ?>
            </div>

            <div class="description mb-4">
                <p><?php echo nl2br(htmlspecialchars($product['short_desc'])); ?></p>
            </div>

            <form id="addToCartForm" method="POST" action="<?php echo getBaseUrl(); ?>/cart.php">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                
                <?php if (!empty($sizes)): ?>
                    <div class="mb-3">
                        <label class="form-label">المقاس</label>
                        <select name="size" id="sizeSelect" class="form-select" required>
                            <option value="">اختر المقاس</option>
                            <?php foreach ($sizes as $size): ?>
                                <option value="<?php echo htmlspecialchars($size); ?>"><?php echo htmlspecialchars($size); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <?php if (!empty($colors)): ?>
                    <div class="mb-3">
                        <label class="form-label">اللون</label>
                        <select name="color" id="colorSelect" class="form-select" required>
                            <option value="">اختر اللون</option>
                            <?php foreach ($colors as $color): ?>
                                <option value="<?php echo htmlspecialchars($color); ?>"><?php echo htmlspecialchars($color); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <input type="hidden" name="variant_id" id="variantId">

                <div class="mb-3">
                    <label class="form-label">الكمية</label>
                    <input type="number" name="quantity" class="form-control" value="1" min="1" max="10" required>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-cart-plus"></i> أضف للسلة
                </button>
            </form>

            <div class="product-specs mt-5">
                <h4>المواصفات</h4>
                <table class="table">
                    <tr>
                        <th>العلامة التجارية</th>
                        <td><?php echo htmlspecialchars($product['brand'] ?? 'غير محدد'); ?></td>
                    </tr>
                    <tr>
                        <th>المادة</th>
                        <td><?php echo htmlspecialchars($product['material'] ?? 'غير محدد'); ?></td>
                    </tr>
                    <tr>
                        <th>النوع</th>
                        <td><?php echo htmlspecialchars($product['gender']); ?></td>
                    </tr>
                    <tr>
                        <th>الفئة</th>
                        <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                    </tr>
                    <tr>
                        <th>المخزون</th>
                        <td><?php echo $product['stock'] > 0 ? $product['stock'] . ' متوفر' : 'غير متوفر'; ?></td>
                    </tr>
                </table>
            </div>

            <div class="full-description mt-4">
                <h4>الوصف الكامل</h4>
                <p><?php echo nl2br(htmlspecialchars($product['full_desc'])); ?></p>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <h3>التقييمات</h3>
            <?php if (empty($reviews)): ?>
                <p class="text-muted">لا توجد تقييمات بعد. كن أول من يقيّم هذا المنتج!</p>
            <?php else: ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <h5><?php echo htmlspecialchars($review['author']); ?></h5>
                                <div class="text-warning">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star<?php echo $i <= $review['stars'] ? '-fill' : ''; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p class="text-muted small"><?php echo timeAgo($review['created_at']); ?></p>
                            <p><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
const variants = <?php echo json_encode($variants); ?>;

function updateVariantId() {
    const size = document.getElementById('sizeSelect')?.value;
    const color = document.getElementById('colorSelect')?.value;
    const variantIdInput = document.getElementById('variantId');
    
    if (size && color) {
        const variant = variants.find(v => v.size === size && v.color === color);
        if (variant) {
            variantIdInput.value = variant.id;
        } else {
            variantIdInput.value = '';
        }
    }
}

document.getElementById('sizeSelect')?.addEventListener('change', updateVariantId);
document.getElementById('colorSelect')?.addEventListener('change', updateVariantId);

function changeMainImage(url) {
    document.getElementById('mainProductImage').src = url;
}

// إضافة للسلة بـ AJAX
document.getElementById('addToCartForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const productId = formData.get('product_id');
    const quantity = formData.get('quantity');
    
    fetch('<?php echo getBaseUrl(); ?>/add_to_cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // تحديث عداد السلة
            const badge = document.getElementById('cartBadge');
            if (badge) {
                badge.textContent = data.cart_count;
                badge.style.display = 'flex';
                // إضافة تأثير نبض
                badge.style.animation = 'none';
                setTimeout(() => {
                    badge.style.animation = 'pulse-badge 2s ease-in-out infinite';
                }, 10);
            }
            
            // إظهار إشعار نجاح
            showNotification('success', 'تم بنجاح!', data.message);
            
            // فتح السلة بعد ثانية
            setTimeout(() => {
                document.getElementById('cartToggle')?.click();
            }, 800);
        } else {
            showNotification('error', 'خطأ', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'خطأ', 'حدث خطأ في إضافة المنتج');
    });
});

function showNotification(type, title, message) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} notification-toast`;
    notification.style.cssText = 'position: fixed; top: 100px; left: 50%; transform: translateX(-50%); z-index: 10000; min-width: 350px; box-shadow: 0 8px 20px rgba(0,0,0,0.2); animation: slideDown 0.3s ease; border-radius: 12px;';
    notification.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'} fs-3 me-3"></i>
            <div>
                <strong class="d-block">${title}</strong>
                <small>${message}</small>
            </div>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideUp 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
