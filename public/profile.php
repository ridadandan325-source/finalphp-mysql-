<?php
$pageTitle = 'الملف الشخصي';
require_once __DIR__ . '/includes/header.php';

if (!isLoggedIn()) {
    redirect(getBaseUrl() . '/login.php');
}

require_once __DIR__ . '/../app/Models/User.php';
require_once __DIR__ . '/../app/Models/Order.php';

$userModel = new User();
$orderModel = new Order();
$productModel = new Product();

$user = $userModel->getById($_SESSION['user_id']);

// جلب طلبات المستخدم الحالي مباشرة
$myOrders = $orderModel->getByUserId($_SESSION['user_id']);

$success = '';
$errors = [];

// تحديث المعلومات
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $fullName = sanitize($_POST['full_name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    
    if (empty($fullName)) {
        $errors[] = 'الاسم الكامل مطلوب';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'البريد الإلكتروني غير صحيح';
    }
    
    if (empty($errors)) {
        $updateData = [
            'full_name' => $fullName,
            'phone' => $phone,
            'email' => $email
        ];
        
        if ($userModel->update($_SESSION['user_id'], $updateData)) {
            $success = 'تم تحديث المعلومات بنجاح';
            $user = $userModel->getById($_SESSION['user_id']);
            $_SESSION['user_name'] = $user['full_name'];
        } else {
            $errors[] = 'فشل تحديث المعلومات';
        }
    }
}

// تغيير كلمة المرور
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'change_password') {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        $errors[] = 'جميع حقول كلمة المرور مطلوبة';
    } elseif ($newPassword !== $confirmPassword) {
        $errors[] = 'كلمات المرور الجديدة غير متطابقة';
    } elseif (strlen($newPassword) < 6) {
        $errors[] = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل';
    } else {
        // التحقق من كلمة المرور الحالية
        $checkUser = $userModel->login($user['username'], $currentPassword);
        if (!$checkUser) {
            $errors[] = 'كلمة المرور الحالية غير صحيحة';
        } else {
            if ($userModel->update($_SESSION['user_id'], ['password' => $newPassword])) {
                $success = 'تم تغيير كلمة المرور بنجاح';
            } else {
                $errors[] = 'فشل تغيير كلمة المرور';
            }
        }
    }
}
?>

<div class="container my-5">
    <div class="row">
        <!-- القائمة الجانبية -->
        <div class="col-md-3">
            <div class="card profile-sidebar">
                <div class="card-body text-center">
                    <div class="profile-avatar mb-3">
                        <i class="bi bi-person-circle" style="font-size: 5rem; color: #667eea;"></i>
                    </div>
                    <h4><?php echo htmlspecialchars($user['full_name']); ?></h4>
                    <p class="text-muted">@<?php echo htmlspecialchars($user['username']); ?></p>
                    <span class="badge bg-<?php echo $user['role'] === 'admin' ? 'danger' : 'primary'; ?> mb-3">
                        <?php echo $user['role'] === 'admin' ? 'مسؤول' : 'مستخدم'; ?>
                    </span>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <a href="#profile-info" data-bs-toggle="tab" class="text-decoration-none">
                            <i class="bi bi-person"></i> معلومات الحساب
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="#my-orders" data-bs-toggle="tab" class="text-decoration-none">
                            <i class="bi bi-bag"></i> طلباتي (<?php echo count($myOrders); ?>)
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="#change-password" data-bs-toggle="tab" class="text-decoration-none">
                            <i class="bi bi-shield-lock"></i> تغيير كلمة المرور
                        </a>
                    </li>
                    <?php if (isAdmin()): ?>
                    <li class="list-group-item">
                        <a href="<?php echo getBaseUrl(); ?>/admin/dashboard.php" class="text-decoration-none text-danger">
                            <i class="bi bi-speedometer2"></i> لوحة التحكم
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="list-group-item">
                        <a href="<?php echo getBaseUrl(); ?>/logout.php" class="text-decoration-none text-danger">
                            <i class="bi bi-box-arrow-right"></i> تسجيل الخروج
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- المحتوى الرئيسي -->
        <div class="col-md-9">
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="tab-content">
                <!-- معلومات الحساب -->
                <div class="tab-pane fade show active" id="profile-info">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="bi bi-person"></i> معلومات الحساب</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <input type="hidden" name="action" value="update_profile">
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">اسم المستخدم</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                                        <small class="text-muted">لا يمكن تغيير اسم المستخدم</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">تاريخ التسجيل</label>
                                        <input type="text" class="form-control" value="<?php echo date('Y/m/d', strtotime($user['created_at'])); ?>" disabled>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">الاسم الكامل *</label>
                                    <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">البريد الإلكتروني *</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">رقم الهاتف</label>
                                    <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> حفظ التغييرات
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- طلباتي -->
                <div class="tab-pane fade" id="my-orders">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="bi bi-bag text-primary"></i> طلباتي
                                </h5>
                                <span class="badge bg-primary"><?php echo count($myOrders); ?> طلب</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <?php if (empty($myOrders)): ?>
                                <div class="text-center py-5">
                                    <i class="bi bi-bag-x" style="font-size: 5rem; color: #ddd;"></i>
                                    <h4 class="mt-3 text-muted">لا توجد طلبات بعد</h4>
                                    <p class="text-muted mb-4">ابدأ التسوق الآن واحصل على أفضل المنتجات!</p>
                                    <a href="<?php echo getBaseUrl(); ?>/" class="btn btn-primary btn-lg">
                                        <i class="bi bi-shop me-2"></i> تصفح المنتجات
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="orders-list">
                                    <?php foreach ($myOrders as $order): 
                                        $orderItems = $orderModel->getItems($order['id']);
                                        $itemsCount = count($orderItems);
                                    ?>
                                        <div class="card mb-3 shadow-sm border-0" style="border-radius: 15px;">
                                            <div class="card-body">
                                                <div class="row align-items-center">
                                                    <div class="col-md-2 text-center">
                                                        <div class="order-number">
                                                            <h4 class="mb-0 text-primary">#<?php echo $order['id']; ?></h4>
                                                            <small class="text-muted">رقم الطلب</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="order-date">
                                                            <i class="bi bi-calendar3 text-muted"></i>
                                                            <strong><?php echo date('Y/m/d', strtotime($order['created_at'])); ?></strong>
                                                            <br>
                                                            <small class="text-muted"><?php echo date('H:i', strtotime($order['created_at'])); ?></small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="order-items-count">
                                                            <i class="bi bi-box-seam text-muted"></i>
                                                            <strong><?php echo $itemsCount; ?></strong>
                                                            <small class="text-muted">منتج</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="order-total">
                                                            <h5 class="mb-0 text-success"><?php echo formatPrice($order['total']); ?></h5>
                                                            <small class="text-muted">المبلغ الإجمالي</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 text-center">
                                                        <span class="badge bg-<?php 
                                                            echo $order['status'] === 'delivered' ? 'success' : 
                                                                ($order['status'] === 'pending' ? 'warning' : 
                                                                ($order['status'] === 'processing' ? 'info' :
                                                                ($order['status'] === 'shipped' ? 'primary' :
                                                                ($order['status'] === 'cancelled' ? 'danger' : 'secondary')))); 
                                                        ?> p-2" style="font-size: 0.9rem;">
                                                            <?php 
                                                            $statusText = [
                                                                'pending' => '⏳ معلق',
                                                                'processing' => '⚙️ قيد المعالجة',
                                                                'shipped' => '🚚 تم الشحن',
                                                                'delivered' => '✅ تم التسليم',
                                                                'cancelled' => '❌ ملغي'
                                                            ];
                                                            echo $statusText[$order['status']] ?? $order['status']; 
                                                            ?>
                                                        </span>
                                                    </div>
                                                    <div class="col-md-1 text-end">
                                                        <a href="<?php echo getBaseUrl(); ?>/order_details.php?id=<?php echo $order['id']; ?>" 
                                                           class="btn btn-sm btn-outline-primary" 
                                                           title="عرض التفاصيل">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                                
                                                <!-- معلومات إضافية -->
                                                <div class="row mt-3 pt-3 border-top">
                                                    <div class="col-md-6">
                                                        <small class="text-muted">
                                                            <i class="bi bi-geo-alt"></i> 
                                                            <?php echo htmlspecialchars($order['city']); ?>
                                                        </small>
                                                    </div>
                                                    <div class="col-md-6 text-end">
                                                        <small class="text-muted">
                                                            <i class="bi bi-telephone"></i> 
                                                            <?php echo htmlspecialchars($order['phone']); ?>
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- تغيير كلمة المرور -->
                <div class="tab-pane fade" id="change-password">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="bi bi-shield-lock"></i> تغيير كلمة المرور</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <input type="hidden" name="action" value="change_password">
                                
                                <div class="mb-3">
                                    <label class="form-label">كلمة المرور الحالية *</label>
                                    <input type="password" name="current_password" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">كلمة المرور الجديدة *</label>
                                    <input type="password" name="new_password" class="form-control" required>
                                    <small class="text-muted">6 أحرف على الأقل</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">تأكيد كلمة المرور الجديدة *</label>
                                    <input type="password" name="confirm_password" class="form-control" required>
                                </div>

                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-shield-check"></i> تغيير كلمة المرور
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.profile-sidebar {
    position: sticky;
    top: 80px;
}

.profile-avatar {
    width: 120px;
    height: 120px;
    margin: 0 auto;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.list-group-item a {
    color: inherit;
    display: block;
    transition: all 0.3s;
}

.list-group-item a:hover {
    color: #667eea;
    transform: translateX(-5px);
}

.tab-pane {
    animation: fadeIn 0.5s;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>


