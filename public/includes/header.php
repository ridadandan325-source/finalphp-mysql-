<?php
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}
require_once __DIR__ . '/../../app/config.php';
require_once __DIR__ . '/../../app/Database.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
require_once __DIR__ . '/../../app/Models/Category.php';
require_once __DIR__ . '/../../app/Models/Product.php';
require_once __DIR__ . '/../../app/Models/Order.php';
require_once __DIR__ . '/../../app/Models/Cart.php';

// تثبيت اللغة العربية
$_SESSION['lang'] = 'ar';

$categoryModel = new Category();
$categories = $categoryModel->getAll();

$cartModel = new Cart();
$cartCount = $cartModel->getCount();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo getBaseUrl(); ?>/assets/css/style.css">
    <script>
        const BASE_URL = '<?php echo getBaseUrl(); ?>';
    </script>
    <style>
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .nav-link {
            font-weight: 500;
            padding: 0.5rem 1rem !important;
        }
        
        /* Search Bar Styling */
        .search-form {
            position: relative;
        }
        
        .search-form .form-control {
            border-radius: 25px;
            padding-right: 45px;
            border: 2px solid rgba(255,255,255,0.3);
            background: rgba(255,255,255,0.2);
            color: white;
            transition: all 0.3s ease;
        }
        
        .search-form .form-control::placeholder {
            color: rgba(255,255,255,0.7);
        }
        
        .search-form .form-control:focus {
            background: rgba(255,255,255,0.3);
            border-color: rgba(255,255,255,0.5);
            box-shadow: 0 0 0 0.2rem rgba(255,255,255,0.25);
            color: white;
        }
        
        .search-form .btn {
            position: absolute;
            left: 5px;
            top: 50%;
            transform: translateY(-50%);
            border-radius: 50%;
            width: 35px;
            height: 35px;
            padding: 0;
            border: none;
            background: rgba(255,255,255,0.9);
            color: #667eea;
        }
        
        .search-form .btn:hover {
            background: white;
            transform: translateY(-50%) scale(1.1);
        }
        
        .dropdown-menu {
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            border: none;
        }
        
        .dropdown-item {
            padding: 0.7rem 1.5rem;
            transition: all 0.3s ease;
        }
        
        .dropdown-item:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-outline-light:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?php echo getBaseUrl(); ?>/">
                <i class="bi bi-bag-check"></i> <?php echo SITE_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo getBaseUrl(); ?>/">الرئيسية</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown">
                            الفئات
                        </a>
                        <ul class="dropdown-menu">
                            <?php foreach ($categories as $cat): ?>
                                <li><a class="dropdown-item" href="<?php echo getBaseUrl(); ?>/category.php?slug=<?php echo $cat['slug']; ?>"><?php echo htmlspecialchars($cat['name']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo getBaseUrl(); ?>/about.php">من نحن</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo getBaseUrl(); ?>/contact.php">اتصل بنا</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <form class="search-form" method="GET" action="<?php echo getBaseUrl(); ?>/category.php">
                        <input class="form-control" type="search" name="search" placeholder="ابحث عن منتج..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        <button class="btn" type="submit"><i class="bi bi-search"></i></button>
                    </form>
                    <button class="btn position-relative cart-button p-0" id="cartToggle" style="border: none; background: transparent;">
                        <i class="bi bi-cart3 fs-4 text-white"></i>
                        <span class="cart-count-badge" id="cartBadge" style="display: <?php echo $cartCount > 0 ? 'flex' : 'none'; ?>;">
                            <?php echo $cartCount; ?>
                        </span>
                    </button>
                    <?php if (isLoggedIn()): ?>
                        <div class="dropdown">
                            <a class="btn btn-outline-light dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?php echo getBaseUrl(); ?>/profile.php"><i class="bi bi-person"></i> الملف الشخصي</a></li>
                                <?php if (isAdmin()): ?>
                                    <li><a class="dropdown-item" href="<?php echo getBaseUrl(); ?>/admin/dashboard.php"><i class="bi bi-speedometer2"></i> لوحة التحكم</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="<?php echo getBaseUrl(); ?>/logout.php"><i class="bi bi-box-arrow-right"></i> تسجيل الخروج</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo getBaseUrl(); ?>/login.php" class="btn btn-outline-light">
                            تسجيل الدخول
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>/register.php" class="btn btn-light">
                            إنشاء حساب
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    <div style="padding-top: 80px;"></div>
    
    <style>
        /* إزالة المسافات الزائدة من صفحات Login و Register */
        body {
            margin: 0;
            padding: 0;
        }
        
        .page-banner {
            margin-top: 0 !important;
        }
        
        .container.py-4 {
            padding-top: 1rem !important;
            padding-bottom: 1rem !important;
        }
    </style>

<!-- السلة المنسدلة من اليسار -->
<div class="cart-sidebar" id="cartSidebar">
    <div class="cart-sidebar-header">
        <h4 class="mb-0">
            <i class="bi bi-cart3"></i> سلة التسوق
        </h4>
        <button class="btn-close-cart" id="closeCart">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    
    <div class="cart-sidebar-body" id="cartContent">
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">جاري التحميل...</span>
            </div>
        </div>
    </div>
    
    <div class="cart-sidebar-footer" id="cartFooter">
        <!-- سيتم ملؤه بالـ JavaScript -->
    </div>
</div>

<!-- Overlay للخلفية -->
<div class="cart-overlay" id="cartOverlay"></div>
