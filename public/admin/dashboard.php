<?php
$pageTitle = 'لوحة التحكم';
require_once __DIR__ . '/../includes/header.php';

requireLogin();
requireAdmin();

require_once __DIR__ . '/../../app/Models/User.php';
require_once __DIR__ . '/../../app/Models/Product.php';
require_once __DIR__ . '/../../app/Models/Order.php';
require_once __DIR__ . '/../../app/Models/Category.php';

$userModel = new User();
$productModel = new Product();
$orderModel = new Order();
$categoryModel = new Category();

$totalUsers = $userModel->count();
$totalProducts = $productModel->count();
$totalOrders = $orderModel->count();
$totalCategories = count($categoryModel->getAll());
$pendingOrders = count($orderModel->getByStatus('pending'));

$recentOrders = $orderModel->getAll(10);
$recentUsers = $userModel->getAll(10);
$products = $productModel->getAll(20);
$categories = $categoryModel->getAll();

// عرض رسائل النجاح/الخطأ
$successMessage = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : '';
$errorMessage = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : '';
if (isset($_SESSION['success_message'])) unset($_SESSION['success_message']);
if (isset($_SESSION['error_message'])) unset($_SESSION['error_message']);
?>

<!-- Banner الترحيب -->
<div class="admin-banner bg-gradient text-white py-4 mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="mb-1">
                    <i class="bi bi-speedometer2"></i>
                    مرحباً بك في لوحة التحكم
                </h2>
                <p class="mb-0 opacity-75">إدارة شاملة لمتجرك الإلكتروني</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="<?php echo getBaseUrl(); ?>/" class="btn btn-light" target="_blank">
                    <i class="bi bi-shop"></i> زيارة المتجر
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid my-4">
    <!-- رسائل النجاح/الخطأ -->
    <?php if ($successMessage): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill fs-5 me-2"></i>
            <strong>نجح!</strong> <?php echo htmlspecialchars($successMessage); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if ($errorMessage): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
            <strong>خطأ!</strong> <?php echo htmlspecialchars($errorMessage); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <!-- بطاقات الإحصائيات -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stats-card card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">إجمالي المستخدمين</p>
                            <h2 class="mb-0 fw-bold"><?php echo $totalUsers; ?></h2>
                        </div>
                        <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-people-fill fs-2"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-success">
                            <i class="bi bi-arrow-up"></i> نشط
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stats-card card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">إجمالي المنتجات</p>
                            <h2 class="mb-0 fw-bold"><?php echo $totalProducts; ?></h2>
                        </div>
                        <div class="stats-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-box-seam-fill fs-2"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-primary">
                            <i class="bi bi-grid-3x3"></i> <?php echo $totalCategories; ?> فئة
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stats-card card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">إجمالي الطلبات</p>
                            <h2 class="mb-0 fw-bold"><?php echo $totalOrders; ?></h2>
                        </div>
                        <div class="stats-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-cart-check-fill fs-2"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="bi bi-clock"></i> جميع الطلبات
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stats-card card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">طلبات معلقة</p>
                            <h2 class="mb-0 fw-bold"><?php echo $pendingOrders; ?></h2>
                        </div>
                        <div class="stats-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-hourglass-split fs-2"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-danger">
                            <i class="bi bi-exclamation-triangle"></i> يحتاج مراجعة
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs التبويبات -->
    <ul class="nav nav-pills mb-4 bg-white shadow-sm rounded p-2" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active px-4" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button">
                <i class="bi bi-box-seam me-2"></i> المنتجات
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link px-4" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button">
                <i class="bi bi-cart-check me-2"></i> الطلبات
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link px-4" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button">
                <i class="bi bi-people me-2"></i> المستخدمين
            </button>
        </li>
        <li class="nav-item ms-auto">
            <a href="categories_products.php" class="btn btn-primary">
                <i class="bi bi-gear me-2"></i> إدارة كاملة للأقسام والمنتجات
            </a>
        </li>
    </ul>

    <div class="tab-content">
        <!-- تبويب المنتجات -->
        <div class="tab-pane fade show active" id="products">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-box-seam text-primary"></i> إدارة المنتجات
                    </h5>
                    <a href="<?php echo getBaseUrl(); ?>/admin/product_add.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i> إضافة منتج جديد
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4">الرقم</th>
                                    <th>صورة</th>
                                    <th>اسم المنتج</th>
                                    <th>القسم</th>
                                    <th>السعر</th>
                                    <th>المخزون</th>
                                    <th>التقييم</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): 
                                    $images = $productModel->getImages($product['id']);
                                    $mainImage = !empty($images) ? $images[0]['image_url'] : 'assets/images/placeholder.jpg';
                                ?>
                                    <tr>
                                        <td class="px-4 fw-bold">#<?php echo $product['id']; ?></td>
                                        <td>
                                            <img src="<?php echo getImageUrl($mainImage); ?>" 
                                                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                                 class="rounded"
                                                 style="width: 50px; height: 50px; object-fit: cover;">
                                        </td>
                                        <td>
                                            <div class="fw-bold"><?php echo htmlspecialchars($product['name']); ?></div>
                                            <small class="text-muted"><?php echo htmlspecialchars($product['brand'] ?? ''); ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary bg-opacity-10 text-primary">
                                                <?php echo htmlspecialchars($product['category_name']); ?>
                                            </span>
                                        </td>
                                        <td class="fw-bold text-success"><?php echo formatPrice($product['price']); ?></td>
                                        <td>
                                            <form method="POST" action="<?php echo getBaseUrl(); ?>/admin/product_stock.php" class="d-inline">
                                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                <div class="input-group input-group-sm" style="width: 140px;">
                                                    <input type="number" name="stock" value="<?php echo $product['stock']; ?>" 
                                                           class="form-control" min="0">
                                                    <button type="submit" class="btn btn-outline-primary">
                                                        <i class="bi bi-check2"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </td>
                                        <td>
                                            <div class="text-warning">
                                                <i class="bi bi-star-fill"></i> <?php echo number_format($product['rating'], 1); ?>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?php echo getBaseUrl(); ?>/product.php?slug=<?php echo $product['slug']; ?>" 
                                                   class="btn btn-outline-info" target="_blank" title="معاينة">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="<?php echo getBaseUrl(); ?>/admin/product_edit.php?id=<?php echo $product['id']; ?>" 
                                                   class="btn btn-outline-warning" title="تعديل">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form method="POST" action="<?php echo getBaseUrl(); ?>/admin/product_delete.php" 
                                                      class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا المنتج؟');">
                                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                    <button type="submit" class="btn btn-outline-danger" title="حذف">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- تبويب الطلبات -->
        <div class="tab-pane fade" id="orders">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-cart-check text-primary"></i> إدارة الطلبات
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4">رقم الطلب</th>
                                    <th>العميل</th>
                                    <th>المبلغ</th>
                                    <th>الحالة</th>
                                    <th>العنوان</th>
                                    <th>التاريخ</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentOrders as $order): ?>
                                    <tr>
                                        <td class="px-4">
                                            <span class="badge bg-dark">#<?php echo $order['id']; ?></span>
                                        </td>
                                        <td>
                                            <div class="fw-bold"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                                            <small class="text-muted">
                                                <i class="bi bi-telephone"></i> <?php echo htmlspecialchars($order['phone']); ?>
                                            </small>
                                        </td>
                                        <td class="fw-bold text-success"><?php echo formatPrice($order['total']); ?></td>
                                        <td>
                                            <form method="POST" action="<?php echo getBaseUrl(); ?>/admin/order_status.php" class="d-inline">
                                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 140px;">
                                                    <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>⏳ معلق</option>
                                                    <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>>🔄 قيد المعالجة</option>
                                                    <option value="shipped" <?php echo $order['status'] === 'shipped' ? 'selected' : ''; ?>>📦 تم الشحن</option>
                                                    <option value="delivered" <?php echo $order['status'] === 'delivered' ? 'selected' : ''; ?>>✅ تم التسليم</option>
                                                    <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>❌ ملغي</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <i class="bi bi-geo-alt"></i>
                                                <?php echo htmlspecialchars($order['city']); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?php echo date('Y-m-d', strtotime($order['created_at'])); ?>
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?php echo getBaseUrl(); ?>/admin/order_view.php?id=<?php echo $order['id']; ?>" 
                                               class="btn btn-sm btn-outline-info">
                                                <i class="bi bi-eye"></i> التفاصيل
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- تبويب المستخدمين -->
        <div class="tab-pane fade" id="users">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-people text-primary"></i> إدارة المستخدمين
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4">الرقم</th>
                                    <th>اسم المستخدم</th>
                                    <th>الاسم الكامل</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الدور</th>
                                    <th>تاريخ التسجيل</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentUsers as $user): ?>
                                    <tr>
                                        <td class="px-4 fw-bold">#<?php echo $user['id']; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle bg-primary text-white me-2" style="width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                                </div>
                                                <span class="fw-bold"><?php echo htmlspecialchars($user['username']); ?></span>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                        <td>
                                            <small class="text-muted">
                                                <i class="bi bi-envelope"></i> <?php echo htmlspecialchars($user['email']); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <?php if ($user['role'] === 'admin'): ?>
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-shield-fill"></i> مسؤول
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-primary">
                                                    <i class="bi bi-person"></i> مستخدم
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?php echo date('Y-m-d', strtotime($user['created_at'])); ?>
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($user['role'] !== 'admin' && $user['id'] != $_SESSION['user_id']): ?>
                                                <form method="POST" action="<?php echo getBaseUrl(); ?>/admin/user_delete.php" 
                                                      class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-trash"></i> حذف
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stats-card {
    transition: all 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

.stats-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.category-card {
    transition: all 0.3s ease;
}

.category-card:hover {
    transform: translateY(-5px);
    border-color: #667eea !important;
}

.nav-pills .nav-link {
    border-radius: 8px;
    transition: all 0.3s ease;
}

.nav-pills .nav-link.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.table-hover tbody tr:hover {
    background-color: rgba(102, 126, 234, 0.05);
}

.avatar-circle {
    font-weight: bold;
    font-size: 1.1rem;
}

.hover-lift {
    transition: all 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12) !important;
}
</style>

<script>
// فتح التبويب المطلوب عند الوصول إليه مع hash في URL
document.addEventListener('DOMContentLoaded', function() {
    const hash = window.location.hash;
    if (hash) {
        // إزالة # من البداية
        const tabId = hash.substring(1);
        
        // العثور على التبويب والزر المرتبط به
        const tabButton = document.querySelector(`[data-bs-target="#${tabId}"]`);
        const tabPane = document.getElementById(tabId);
        
        if (tabButton && tabPane) {
            // إزالة active من جميع التبويبات
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
            });
            document.querySelectorAll('.tab-pane').forEach(pane => {
                pane.classList.remove('show', 'active');
            });
            
            // إضافة active للتبويب المطلوب
            tabButton.classList.add('active');
            tabPane.classList.add('show', 'active');
            
            // التمرير إلى التبويب
            setTimeout(() => {
                tabButton.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 100);
        }
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
