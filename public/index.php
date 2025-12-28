<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';

$productModel = new Product();
$newArrivals = $productModel->getNewArrivals(8);
$bestSellers = $productModel->getBestSellers(8);
$featuredCategories = $categoryModel->getFeatured(6);

// عرض رسالة النجاح إذا كانت موجودة
$successMessage = '';
if (isset($_SESSION['success_message'])) {
    $successMessage = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
?>

<!-- رسالة النجاح -->
<?php if ($successMessage): ?>
<div class="container mt-3">
    <div class="alert alert-success alert-dismissible fade show shadow-lg" role="alert" style="border-right: 5px solid #28a745;">
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle-fill fs-2 me-3"></i>
            <div>
                <h5 class="alert-heading mb-1">
                    <i class="bi bi-emoji-smile"></i> تم بنجاح!
                </h5>
                <p class="mb-0"><?php echo htmlspecialchars($successMessage); ?></p>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
<?php endif; ?>

<!-- Hero Section مع صورة خلفية جميلة -->
<div class="hero-section-modern position-relative text-white mb-5" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=1920&h=800&fit=crop') center/cover; min-height: 650px; display: flex; align-items: center;">
    <div class="container text-center">
        <h1 class="display-3 fw-bold mb-3 animate__animated animate__fadeInDown">مرحباً بك في <?php echo SITE_NAME; ?></h1>
        <p class="lead fs-4 mb-4 animate__animated animate__fadeInUp">اكتشف أفضل الأحذية لكل مناسبة - جودة عالية وأسعار تنافسية</p>
        <div class="d-flex gap-3 justify-content-center animate__animated animate__fadeInUp animate__delay-1s">
            <a href="<?php echo getBaseUrl(); ?>/category.php" class="btn btn-light btn-lg px-5 py-3 shadow">
                <i class="bi bi-bag-check me-2"></i> تسوق الآن
            </a>
            <a href="<?php echo getBaseUrl(); ?>/about.php" class="btn btn-outline-light btn-lg px-5 py-3">
                <i class="bi bi-info-circle me-2"></i> من نحن
            </a>
        </div>
        
        <!-- مميزات سريعة -->
        <div class="row mt-5 pt-4">
            <div class="col-md-3 col-6 mb-3">
                <div class="feature-box">
                    <i class="bi bi-truck fs-1 mb-2"></i>
                    <h6>توصيل سريع</h6>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="feature-box">
                    <i class="bi bi-shield-check fs-1 mb-2"></i>
                    <h6>جودة مضمونة</h6>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="feature-box">
                    <i class="bi bi-arrow-repeat fs-1 mb-2"></i>
                    <h6>إرجاع مجاني</h6>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="feature-box">
                    <i class="bi bi-credit-card fs-1 mb-2"></i>
                    <h6>دفع آمن</h6>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- قسم الفئات المميزة -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">
                <i class="bi bi-grid-3x3-gap text-primary"></i>
                الفئات المميزة
            </h2>
            <a href="<?php echo getBaseUrl(); ?>/category.php" class="text-decoration-none">
                عرض الكل <i class="bi bi-arrow-left"></i>
            </a>
        </div>
        <div class="row g-4">
            <?php foreach ($featuredCategories as $cat): ?>
                <div class="col-md-4 col-lg-2">
                    <a href="<?php echo getBaseUrl(); ?>/category.php?slug=<?php echo $cat['slug']; ?>" class="text-decoration-none">
                        <div class="card h-100 text-center category-card shadow-sm hover-lift">
                            <div class="card-body">
                                <div class="category-icon mb-3">
                                    <i class="bi bi-bag fs-1 text-primary"></i>
                                </div>
                                <h5 class="card-title"><?php echo htmlspecialchars($cat['name']); ?></h5>
                                <p class="text-muted small"><?php echo $cat['product_count']; ?> منتج</p>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- الوافدون الجدد -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">
                <i class="bi bi-star text-warning"></i>
                الوافدون الجدد
            </h2>
            <a href="<?php echo getBaseUrl(); ?>/category.php?sort=newest" class="text-decoration-none">
                عرض الكل <i class="bi bi-arrow-left"></i>
            </a>
        </div>
        <div class="row g-4">
            <?php foreach ($newArrivals as $product): 
                $images = $productModel->getImages($product['id']);
                $mainImage = !empty($images) ? $images[0]['image_url'] : 'assets/images/placeholder.jpg';
            ?>
                <div class="col-md-3">
                    <div class="card h-100 product-card border-0 shadow hover-lift" style="border-radius: 15px; overflow: hidden;">
                        <div class="position-relative overflow-hidden" style="background: #f8f9fa;">
                            <a href="<?php echo getBaseUrl(); ?>/product.php?slug=<?php echo $product['slug']; ?>">
                                <img src="<?php echo getImageUrl($mainImage); ?>" class="card-img-top product-image" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.src='assets/images/placeholder.jpg'" style="height: 300px; object-fit: cover; transition: transform 0.3s ease;">
                            </a>
                            <?php if ($product['old_price']): ?>
                                <span class="badge bg-danger position-absolute top-0 end-0 m-3 px-3 py-2 shadow-sm" style="font-size: 0.85rem; border-radius: 20px;">
                                    <i class="bi bi-tag-fill"></i> خصم <?php echo round((($product['old_price'] - $product['price']) / $product['old_price']) * 100); ?>%
                                </span>
                            <?php endif; ?>
                            <span class="badge bg-success position-absolute top-0 start-0 m-3 px-3 py-2 shadow-sm" style="font-size: 0.85rem; border-radius: 20px;">
                                <i class="bi bi-stars"></i> جديد
                            </span>
                        </div>
                        <div class="card-body p-4" style="background: white;">
                            <h5 class="card-title mb-2" style="font-weight: 600; font-size: 1.1rem;">
                                <a href="<?php echo getBaseUrl(); ?>/product.php?slug=<?php echo $product['slug']; ?>" class="text-decoration-none text-dark hover-primary">
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </a>
                            </h5>
                            <p class="text-muted small mb-3">
                                <i class="bi bi-tag me-1"></i> <?php echo htmlspecialchars($product['category_name']); ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-bold text-primary fs-5"><?php echo formatPrice($product['price']); ?></span>
                                    <?php if ($product['old_price']): ?>
                                        <span class="text-muted text-decoration-line-through small d-block" style="font-size: 0.85rem;"><?php echo formatPrice($product['old_price']); ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($product['rating'] > 0): ?>
                                    <div class="text-warning" style="font-weight: 600;">
                                        <i class="bi bi-star-fill"></i> <?php echo number_format($product['rating'], 1); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- زر مشاهدة المزيد -->
        <div class="text-center mt-5">
            <a href="<?php echo getBaseUrl(); ?>/category.php?sort=newest" class="btn btn-primary btn-lg px-5 py-3 shadow-sm">
                <i class="bi bi-plus-circle me-2"></i>
                مشاهدة المزيد من المنتجات الجديدة
                <i class="bi bi-arrow-left ms-2"></i>
            </a>
        </div>
    </section>

    <!-- الأكثر مبيعاً -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">
                <i class="bi bi-fire text-danger"></i>
                الأكثر مبيعاً
            </h2>
            <a href="<?php echo getBaseUrl(); ?>/category.php?sort=rating" class="text-decoration-none">
                عرض الكل <i class="bi bi-arrow-left"></i>
            </a>
        </div>
        <div class="row g-4">
            <?php foreach ($bestSellers as $product): 
                $images = $productModel->getImages($product['id']);
                $mainImage = !empty($images) ? $images[0]['image_url'] : 'assets/images/placeholder.jpg';
                $discount = 0;
                if ($product['old_price']) {
                    $discount = round((($product['old_price'] - $product['price']) / $product['old_price']) * 100);
                }
            ?>
                <div class="col-md-3">
                    <div class="card h-100 product-card border-0 shadow hover-lift" style="border-radius: 15px; overflow: hidden;">
                        <div class="position-relative overflow-hidden" style="background: #f8f9fa;">
                            <a href="<?php echo getBaseUrl(); ?>/product.php?slug=<?php echo $product['slug']; ?>">
                                <img src="<?php echo getImageUrl($mainImage); ?>" class="card-img-top product-image" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.src='assets/images/placeholder.jpg'" style="height: 300px; object-fit: cover; transition: transform 0.3s ease;">
                            </a>
                            <?php if ($discount > 0): ?>
                                <span class="badge bg-danger position-absolute top-0 end-0 m-3 px-3 py-2 shadow-sm" style="font-size: 0.85rem; border-radius: 20px;">
                                    <i class="bi bi-tag-fill"></i> خصم <?php echo $discount; ?>%
                                </span>
                            <?php endif; ?>
                            <span class="badge bg-danger position-absolute top-0 start-0 m-3 px-3 py-2 shadow-sm" style="font-size: 0.85rem; border-radius: 20px;">
                                <i class="bi bi-fire"></i> الأكثر مبيعاً
                            </span>
                        </div>
                        <div class="card-body p-4" style="background: white;">
                            <h5 class="card-title mb-2" style="font-weight: 600; font-size: 1.1rem;">
                                <a href="<?php echo getBaseUrl(); ?>/product.php?slug=<?php echo $product['slug']; ?>" class="text-decoration-none text-dark hover-primary">
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </a>
                            </h5>
                            <p class="text-muted small mb-3">
                                <i class="bi bi-tag me-1"></i> <?php echo htmlspecialchars($product['category_name']); ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-bold text-primary fs-5"><?php echo formatPrice($product['price']); ?></span>
                                    <?php if ($product['old_price']): ?>
                                        <span class="text-muted text-decoration-line-through small d-block" style="font-size: 0.85rem;"><?php echo formatPrice($product['old_price']); ?></span>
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
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- زر مشاهدة المزيد -->
        <div class="text-center mt-5">
            <a href="<?php echo getBaseUrl(); ?>/category.php?sort=rating" class="btn btn-danger btn-lg px-5 py-3 shadow-sm">
                <i class="bi bi-fire me-2"></i>
                مشاهدة المزيد من المنتجات الأكثر مبيعاً
                <i class="bi bi-arrow-left ms-2"></i>
            </a>
        </div>
    </section>
    
    <!-- قسم دعوة للعمل (CTA) -->
    <section class="cta-section my-5 py-5 rounded" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="row align-items-center">
            <div class="col-md-8 text-white">
                <h2 class="display-6 fw-bold mb-3">
                    <i class="bi bi-gift"></i> عروض خاصة لفترة محدودة!
                </h2>
                <p class="lead mb-0">
                    اشترك في قائمتنا البريدية واحصل على خصم 15% على أول طلب
                </p>
            </div>
            <div class="col-md-4 text-end">
                <a href="<?php echo getBaseUrl(); ?>/category.php" class="btn btn-light btn-lg px-5 py-3 shadow">
                    <i class="bi bi-bag-check me-2"></i>
                    تسوق الآن
                </a>
            </div>
        </div>
    </section>
</div>

<!-- قسم العلامات التجارية والشركاء -->
<section class="brands-section py-5 bg-light">
    <div class="container">
        <div class="text-center mb-4">
            <h3 class="fw-bold">
                <i class="bi bi-award text-primary"></i>
                العلامات التجارية الشريكة
            </h3>
            <p class="text-muted">نعمل مع أفضل العلامات التجارية العالمية</p>
        </div>
        
        <div class="brands-slider">
            <div class="brands-track">
                <!-- مجموعة العلامات التجارية - تتكرر مرتين للحركة المستمرة -->
                <div class="brand-item">
                    <div class="brand-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/a/a6/Logo_NIKE.svg" alt="Nike" title="Nike">
                    </div>
                </div>
                <div class="brand-item">
                    <div class="brand-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/20/Adidas_Logo.svg" alt="Adidas" title="Adidas">
                    </div>
                </div>
                <div class="brand-item">
                    <div class="brand-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/en/d/da/Puma_complete_logo.svg" alt="Puma" title="Puma">
                    </div>
                </div>
                <div class="brand-item">
                    <div class="brand-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/e/e5/New_Balance_logo.svg" alt="New Balance" title="New Balance">
                    </div>
                </div>
                <div class="brand-item">
                    <div class="brand-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/3/35/The_North_Face_logo.svg" alt="The North Face" title="The North Face">
                    </div>
                </div>
                <div class="brand-item">
                    <div class="brand-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/a/ab/Reebok_2019_logo.svg" alt="Reebok" title="Reebok">
                    </div>
                </div>
                <div class="brand-item">
                    <div class="brand-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/f/f8/Converse_logo.svg" alt="Converse" title="Converse">
                    </div>
                </div>
                <div class="brand-item">
                    <div class="brand-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/a/a4/Vans-logo.svg" alt="Vans" title="Vans">
                    </div>
                </div>
                
                <!-- تكرار نفس العلامات للحركة المستمرة -->
                <div class="brand-item">
                    <div class="brand-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/a/a6/Logo_NIKE.svg" alt="Nike" title="Nike">
                    </div>
                </div>
                <div class="brand-item">
                    <div class="brand-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/20/Adidas_Logo.svg" alt="Adidas" title="Adidas">
                    </div>
                </div>
                <div class="brand-item">
                    <div class="brand-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/en/d/da/Puma_complete_logo.svg" alt="Puma" title="Puma">
                    </div>
                </div>
                <div class="brand-item">
                    <div class="brand-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/e/e5/New_Balance_logo.svg" alt="New Balance" title="New Balance">
                    </div>
                </div>
                <div class="brand-item">
                    <div class="brand-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/3/35/The_North_Face_logo.svg" alt="The North Face" title="The North Face">
                    </div>
                </div>
                <div class="brand-item">
                    <div class="brand-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/a/ab/Reebok_2019_logo.svg" alt="Reebok" title="Reebok">
                    </div>
                </div>
                <div class="brand-item">
                    <div class="brand-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/f/f8/Converse_logo.svg" alt="Converse" title="Converse">
                    </div>
                </div>
                <div class="brand-item">
                    <div class="brand-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/a/a4/Vans-logo.svg" alt="Vans" title="Vans">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- قسم الإحصائيات -->
<section class="stats-section py-5 bg-white">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-icon mb-3">
                        <i class="bi bi-people-fill fs-1 text-primary"></i>
                    </div>
                    <h3 class="fw-bold mb-1 counter" data-target="15000">0</h3>
                    <p class="text-muted mb-0">عميل سعيد</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-icon mb-3">
                        <i class="bi bi-box-seam fs-1 text-success"></i>
                    </div>
                    <h3 class="fw-bold mb-1 counter" data-target="50">0</h3>
                    <p class="text-muted mb-0">منتج متنوع</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-icon mb-3">
                        <i class="bi bi-award-fill fs-1 text-warning"></i>
                    </div>
                    <h3 class="fw-bold mb-1 counter" data-target="8">0</h3>
                    <p class="text-muted mb-0">علامة تجارية</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-icon mb-3">
                        <i class="bi bi-star-fill fs-1 text-danger"></i>
                    </div>
                    <h3 class="fw-bold mb-1">4.8</h3>
                    <p class="text-muted mb-0">تقييم العملاء</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

