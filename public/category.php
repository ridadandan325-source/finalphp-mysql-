<?php
$pageTitle = 'المنتجات';
require_once __DIR__ . '/includes/header.php';

$productModel = new Product();
$categorySlug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';
$searchQuery = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$sort = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'newest';
$selectedCategory = null;

$products = [];

if ($searchQuery) {
    $products = $productModel->search($searchQuery);
    $pageTitle = 'نتائج البحث';
} elseif ($categorySlug) {
    $selectedCategory = $categoryModel->getBySlug($categorySlug);
    if ($selectedCategory) {
        $products = $productModel->getByCategorySlug($categorySlug);
        $pageTitle = $selectedCategory['name'];
    } else {
        $products = [];
    }
} else {
    $products = $productModel->getAll();
}

if ($sort === 'price_low') {
    usort($products, function($a, $b) {
        return $a['price'] <=> $b['price'];
    });
} elseif ($sort === 'price_high') {
    usort($products, function($a, $b) {
        return $b['price'] <=> $a['price'];
    });
} elseif ($sort === 'rating') {
    usort($products, function($a, $b) {
        return $b['rating'] <=> $a['rating'];
    });
}
?>

<!-- Banner للصفحة -->
<div class="page-banner bg-gradient text-white py-5 mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-5 fw-bold mb-2">
                    <?php 
                    if ($searchQuery) {
                        echo '<i class="bi bi-search"></i> نتائج البحث';
                    } elseif ($selectedCategory) {
                        echo '<i class="bi bi-tag"></i> ' . htmlspecialchars($selectedCategory['name']);
                    } else {
                        echo '<i class="bi bi-grid-3x3"></i> جميع المنتجات';
                    }
                    ?>
                </h1>
                <p class="lead mb-0">
                    <?php 
                    if ($searchQuery) {
                        echo 'البحث عن: "' . htmlspecialchars($searchQuery) . '"';
                    } else {
                        echo 'تصفح مجموعتنا المتنوعة من الأحذية عالية الجودة';
                    }
                    ?>
                </p>
            </div>
            <div class="col-md-4 text-end">
                <div class="badge bg-white text-primary fs-4 px-4 py-3 shadow">
                    <i class="bi bi-box-seam"></i> <?php echo count($products); ?> منتج
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        <!-- Sidebar للفلاتر -->
        <div class="col-lg-3">
            <div class="sticky-sidebar" style="position: sticky; top: 100px;">
                <!-- بطاقة الترتيب -->
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-funnel"></i> ترتيب وفلترة
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="">
                            <?php if ($categorySlug): ?>
                                <input type="hidden" name="slug" value="<?php echo htmlspecialchars($categorySlug); ?>">
                            <?php endif; ?>
                            <?php if ($searchQuery): ?>
                                <input type="hidden" name="search" value="<?php echo htmlspecialchars($searchQuery); ?>">
                            <?php endif; ?>
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-sort-down"></i> ترتيب حسب
                                </label>
                                <select name="sort" class="form-select form-select-lg shadow-sm" onchange="this.form.submit()">
                                    <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>
                                        🆕 الأحدث
                                    </option>
                                    <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>
                                        💰 السعر: الأقل أولاً
                                    </option>
                                    <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>
                                        💎 السعر: الأعلى أولاً
                                    </option>
                                    <option value="rating" <?php echo $sort === 'rating' ? 'selected' : ''; ?>>
                                        ⭐ الأعلى تقييماً
                                    </option>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- بطاقة الفئات -->
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <h5 class="mb-0">
                            <i class="bi bi-grid-3x3-gap"></i> الفئات
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <a href="<?php echo getBaseUrl(); ?>/category.php" 
                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo !$categorySlug ? 'active' : ''; ?>">
                                <span>
                                    <i class="bi bi-grid-3x3"></i> جميع المنتجات
                                </span>
                                <span class="badge bg-primary rounded-pill">
                                    <?php echo count($productModel->getAll()); ?>
                                </span>
                            </a>
                            <?php foreach ($categories as $cat): 
                                $catProducts = $productModel->getByCategorySlug($cat['slug']);
                            ?>
                                <a href="<?php echo getBaseUrl(); ?>/category.php?slug=<?php echo $cat['slug']; ?>" 
                                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo $categorySlug === $cat['slug'] ? 'active' : ''; ?>">
                                    <span>
                                        <i class="bi bi-tag"></i> <?php echo htmlspecialchars($cat['name']); ?>
                                    </span>
                                    <span class="badge bg-primary rounded-pill">
                                        <?php echo count($catProducts); ?>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- قسم المنتجات -->
        <div class="col-lg-9">
            <?php if (empty($products)): ?>
                <div class="alert alert-info shadow-sm border-0 text-center p-5">
                    <i class="bi bi-inbox fs-1 text-muted mb-3 d-block"></i>
                    <h4 class="fw-bold">لا توجد منتجات</h4>
                    <p class="text-muted">عذراً، لم نتمكن من العثور على منتجات تطابق بحثك.</p>
                    <div class="mt-4">
                        <a href="<?php echo getBaseUrl(); ?>/category.php" class="btn btn-primary btn-lg px-5">
                            <i class="bi bi-arrow-right"></i> تصفح جميع المنتجات
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>/" class="btn btn-outline-primary btn-lg px-5">
                            <i class="bi bi-house"></i> العودة للرئيسية
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($products as $product): 
                        $images = $productModel->getImages($product['id']);
                        $mainImage = !empty($images) ? $images[0]['image_url'] : 'assets/images/placeholder.jpg';
                        $discount = 0;
                        if ($product['old_price']) {
                            $discount = round((($product['old_price'] - $product['price']) / $product['old_price']) * 100);
                        }
                    ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="card h-100 product-card border-0 shadow hover-lift" style="border-radius: 15px; overflow: hidden;">
                                <div class="position-relative overflow-hidden" style="background: #f8f9fa;">
                                    <a href="<?php echo getBaseUrl(); ?>/product.php?slug=<?php echo $product['slug']; ?>">
                                        <img src="<?php echo getImageUrl($mainImage); ?>" 
                                             class="card-img-top product-image" 
                                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                             style="height: 300px; object-fit: cover; transition: transform 0.3s ease;"
                                             onerror="this.src='assets/images/placeholder.jpg'">
                                    </a>
                                    
                                    <!-- Badges -->
                                    <?php if ($discount > 0): ?>
                                        <span class="badge bg-danger position-absolute top-0 end-0 m-3 px-3 py-2 shadow-sm" style="font-size: 0.85rem; border-radius: 20px;">
                                            <i class="bi bi-tag-fill"></i> خصم <?php echo $discount; ?>%
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if ($product['stock'] > 0 && $product['stock'] < 10): ?>
                                        <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-3 px-3 py-2 shadow-sm" style="font-size: 0.85rem; border-radius: 20px;">
                                            <i class="bi bi-exclamation-triangle"></i> <?php echo $product['stock']; ?> متبقي
                                        </span>
                                    <?php elseif ($product['stock'] == 0): ?>
                                        <span class="badge bg-secondary position-absolute top-0 start-0 m-3 px-3 py-2 shadow-sm" style="font-size: 0.85rem; border-radius: 20px;">
                                            <i class="bi bi-x-circle"></i> نفذت الكمية
                                        </span>
                                    <?php endif; ?>
                                    
                                    <!-- Quick View Button -->
                                    <div class="product-overlay position-absolute w-100 h-100 top-0 start-0 d-flex align-items-center justify-content-center">
                                        <a href="<?php echo getBaseUrl(); ?>/product.php?slug=<?php echo $product['slug']; ?>" 
                                           class="btn btn-light btn-lg shadow-lg" style="border-radius: 25px;">
                                            <i class="bi bi-eye"></i> عرض التفاصيل
                                        </a>
                                    </div>
                                </div>
                                
                                <div class="card-body p-4" style="background: white;">
                                    <h5 class="card-title mb-2" style="font-weight: 600; font-size: 1.1rem;">
                                        <a href="<?php echo getBaseUrl(); ?>/product.php?slug=<?php echo $product['slug']; ?>" 
                                           class="text-decoration-none text-dark hover-primary">
                                            <?php echo htmlspecialchars($product['name']); ?>
                                        </a>
                                    </h5>
                                    
                                    <p class="text-muted small mb-3">
                                        <i class="bi bi-tag me-1"></i> <?php echo htmlspecialchars($product['category_name']); ?>
                                    </p>
                                    
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <div class="fs-4 fw-bold text-primary">
                                                <?php echo formatPrice($product['price']); ?>
                                            </div>
                                            <?php if ($product['old_price']): ?>
                                                <small class="text-muted text-decoration-line-through" style="font-size: 0.85rem;">
                                                    <?php echo formatPrice($product['old_price']); ?>
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <?php if ($product['rating'] > 0): ?>
                                            <div class="text-end">
                                                <div class="text-warning fw-bold fs-5">
                                                    <i class="bi bi-star-fill"></i> <?php echo number_format($product['rating'], 1); ?>
                                                </div>
                                                <small class="text-muted" style="font-size: 0.75rem;">تقييم</small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if (isset($product['brand']) && $product['brand']): ?>
                                        <div class="text-muted small">
                                            <i class="bi bi-award"></i> <?php echo htmlspecialchars($product['brand']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
