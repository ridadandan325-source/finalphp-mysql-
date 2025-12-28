<?php
$pageTitle = 'من نحن';
require_once __DIR__ . '/includes/header.php';
?>

<style>
.about-hero {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%),
                url('https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=1200') center/cover no-repeat;
    padding: 100px 0;
    color: white;
    text-align: center;
    margin-bottom: 50px;
}

.about-section {
    padding: 50px 0;
}

.feature-card {
    text-align: center;
    padding: 30px;
    border-radius: 15px;
    transition: all 0.3s ease;
    height: 100%;
    border: 2px solid #f0f0f0;
}

.feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
    border-color: #667eea;
}

.feature-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
}

.stats-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 60px 0;
    margin: 50px 0;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 3rem;
    font-weight: bold;
    margin-bottom: 10px;
}

.team-section {
    background: #f8f9fa;
    padding: 60px 0;
    margin: 50px 0;
}

.about-image {
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    width: 100%;
    height: auto;
}

.value-item {
    padding: 20px;
    background: white;
    border-radius: 10px;
    margin-bottom: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.value-item:hover {
    transform: translateX(-10px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
}

.value-item i {
    font-size: 2rem;
    color: #667eea;
    margin-left: 15px;
}
</style>

<div class="about-hero">
    <div class="container">
        <h1 class="display-3 fw-bold mb-4">من نحن</h1>
        <p class="lead fs-4">رحلتنا في تقديم أفضل تجربة تسوق للأحذية</p>
    </div>
</div>

<div class="container my-5">
    <!-- قصتنا -->
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <img src="https://images.unsplash.com/photo-1556906781-9a412961c28c?w=800" alt="متجرنا" class="about-image">
        </div>
        <div class="col-md-6">
            <h2 class="mb-4">قصتنا</h2>
            <p class="lead">بدأنا رحلتنا في عام 2020 بحلم بسيط: توفير أفضل الأحذية بأسعار معقولة للجميع.</p>
            <p>في <?php echo SITE_NAME; ?>، نؤمن بأن كل شخص يستحق أن يمتلك أحذية مريحة وأنيقة. نحن نعمل مع أفضل العلامات التجارية العالمية لنقدم لك مجموعة متنوعة تناسب جميع الأذواق والمناسبات.</p>
            <p>فريقنا المتخصص يعمل بجد لضمان حصولك على أفضل تجربة تسوق ممكنة، من اختيار المنتج حتى وصوله إلى باب منزلك.</p>
        </div>
    </div>
</div>

<!-- إحصائيات -->
<div class="stats-section">
    <div class="container">
    <div class="row">
            <div class="col-md-3 stat-item">
                <div class="stat-number">+50</div>
                <div>منتج متنوع</div>
            </div>
            <div class="col-md-3 stat-item">
                <div class="stat-number">+1000</div>
                <div>عميل سعيد</div>
            </div>
            <div class="col-md-3 stat-item">
                <div class="stat-number">7</div>
                <div>فئة رئيسية</div>
            </div>
            <div class="col-md-3 stat-item">
                <div class="stat-number">24/7</div>
                <div>دعم متواصل</div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <!-- مميزاتنا -->
    <div class="about-section">
        <h2 class="text-center mb-5">لماذا تختار <?php echo SITE_NAME; ?>؟</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h4>منتجات أصلية</h4>
                    <p>نضمن أصالة جميع منتجاتنا من مصادر موثوقة</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h4>توصيل سريع</h4>
                    <p>نوصل طلبك إلى باب منزلك في أسرع وقت ممكن</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                    <h4>إرجاع سهل</h4>
                    <p>سياسة إرجاع مرنة خلال 14 يوم من الشراء</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-credit-card"></i>
                    </div>
                    <h4>دفع آمن</h4>
                    <p>طرق دفع متعددة وآمنة لراحتك</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h4>دعم ممتاز</h4>
                    <p>فريق دعم متاح دائماً لمساعدتك</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-star"></i>
                    </div>
                    <h4>جودة عالية</h4>
                    <p>نختار فقط المنتجات ذات الجودة العالية</p>
                </div>
            </div>
        </div>
    </div>

    <!-- قيمنا -->
    <div class="about-section">
        <div class="row align-items-center">
            <div class="col-md-6 order-md-2">
                <img src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?w=800" alt="قيمنا" class="about-image">
            </div>
            <div class="col-md-6 order-md-1">
                <h2 class="mb-4">قيمنا</h2>
                <div class="value-item">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-heart-fill"></i>
                        <div>
                            <h5 class="mb-1">شغف بالتميز</h5>
                            <p class="mb-0 text-muted">نسعى دائماً لتقديم الأفضل لعملائنا</p>
                        </div>
                    </div>
                </div>
                <div class="value-item">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-people-fill"></i>
                        <div>
                            <h5 class="mb-1">العميل أولاً</h5>
                            <p class="mb-0 text-muted">رضاك هو أولويتنا القصوى</p>
                        </div>
                    </div>
                </div>
                <div class="value-item">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-lightning-fill"></i>
                        <div>
                            <h5 class="mb-1">سرعة وكفاءة</h5>
                            <p class="mb-0 text-muted">نعمل بأقصى سرعة دون التضحية بالجودة</p>
                        </div>
                    </div>
                </div>
                <div class="value-item">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-gem"></i>
                        <div>
                            <h5 class="mb-1">الشفافية والنزاهة</h5>
                            <p class="mb-0 text-muted">نتعامل بصدق وشفافية مع عملائنا</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- فريق العمل -->
<div class="team-section">
    <div class="container">
        <h2 class="text-center mb-5">فريقنا المتميز</h2>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card text-center">
                    <img src="https://ui-avatars.com/api/?name=Rida+Alterawi&size=200&background=667eea&color=fff&bold=true" class="card-img-top" alt="Rida Alterawi">
                    <div class="card-body">
                        <h5>Rida Alterawi</h5>
                        <p class="text-muted">المدير التنفيذي</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <img src="https://ui-avatars.com/api/?name=Khlil+Ayash&size=200&background=764ba2&color=fff&bold=true" class="card-img-top" alt="Khlil Ayash">
                    <div class="card-body">
                        <h5>Khlil Ayash</h5>
                        <p class="text-muted">مدير المبيعات</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <img src="https://ui-avatars.com/api/?name=Mohammad+Alqaisi&size=200&background=667eea&color=fff&bold=true" class="card-img-top" alt="Mohammad Alqaisi">
                    <div class="card-body">
                        <h5>Mohammad Alqaisi</h5>
                        <p class="text-muted">مدير العمليات</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="text-center">
        <h2 class="mb-4">هل لديك أسئلة؟</h2>
        <p class="lead mb-4">فريقنا جاهز لمساعدتك في أي وقت</p>
        <a href="<?php echo getBaseUrl(); ?>/contact.php" class="btn btn-primary btn-lg">
            <i class="bi bi-envelope"></i> تواصل معنا
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
