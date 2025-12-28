<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/Models/User.php';

// التحقق من تسجيل الدخول - إذا كان مسجل دخول، توجيه للصفحة الرئيسية
if (isLoggedIn()) {
    header("Location: " . BASE_URL . '/');
    exit();
}

$userModel = new User();
$errors = [];
$success = false;

// معالجة POST قبل تحميل header
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $fullName = sanitize($_POST['full_name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');

    if (empty($username)) {
        $errors[] = 'اسم المستخدم مطلوب';
    } elseif (strlen($username) < 3) {
        $errors[] = 'اسم المستخدم يجب أن يكون 3 أحرف على الأقل';
    } elseif ($userModel->getByUsername($username)) {
        $errors[] = 'اسم المستخدم موجود بالفعل';
    }

    if (empty($email)) {
        $errors[] = 'البريد الإلكتروني مطلوب';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'صيغة البريد الإلكتروني غير صحيحة';
    } elseif ($userModel->getByEmail($email)) {
        $errors[] = 'البريد الإلكتروني موجود بالفعل';
    }

    if (empty($password)) {
        $errors[] = 'كلمة المرور مطلوبة';
    } elseif (strlen($password) < 6) {
        $errors[] = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'كلمات المرور غير متطابقة';
    }

    if (empty($fullName)) {
        $errors[] = 'الاسم الكامل مطلوب';
    }

    if (empty($errors)) {
        $userId = $userModel->register($username, $email, $password, $fullName, $phone);
        if ($userId) {
            // تسجيل الدخول تلقائياً بعد التسجيل
            $user = $userModel->getById($userId);
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_name'] = $user['full_name'];
                
                // رسالة ترحيب
                $_SESSION['success_message'] = 'مرحباً بك ' . $user['full_name'] . '! تم إنشاء حسابك بنجاح 🎉';
                
                // توجيه للصفحة الرئيسية
                header("Location: " . BASE_URL . '/');
                exit();
            }
        } else {
            $errors[] = 'فشل التسجيل. حاول مرة أخرى.';
        }
    }
}

// إذا لم يكن POST أو كان هناك أخطاء، نكمل تحميل الصفحة
$pageTitle = 'إنشاء حساب';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Banner للصفحة -->
<div class="page-banner bg-gradient text-white py-4 mb-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="text-center">
            <h1 class="display-4 fw-bold mb-3">
                <i class="bi bi-person-plus-fill"></i> إنشاء حساب جديد
            </h1>
            <p class="lead mb-0">انضم إلينا واستمتع بتجربة تسوق رائعة</p>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <!-- Header الكارد -->
                <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                    <i class="bi bi-shield-check fs-1 mb-2 d-block"></i>
                    <h3 class="mb-1">سجل الآن</h3>
                    <p class="mb-0 opacity-75">احصل على حسابك المجاني</p>
                </div>
                
                <div class="card-body p-5">
                    
                    <?php if (false): ?>
                        <!-- تم إزالة رسالة النجاح لأن المستخدم سيتم توجيهه تلقائياً للصفحة الرئيسية -->
                    <?php else: ?>
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger border-0 shadow-sm" style="border-right: 5px solid #dc3545;">
                                <div class="d-flex align-items-start">
                                    <i class="bi bi-exclamation-triangle-fill fs-2 me-3 mt-1"></i>
                                    <div>
                                        <h5 class="alert-heading mb-2">يوجد أخطاء:</h5>
                                        <ul class="mb-0">
                                            <?php foreach ($errors as $error): ?>
                                                <li><?php echo htmlspecialchars($error); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <form method="POST" id="registerForm">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-person text-primary"></i> اسم المستخدم *
                                    </label>
                                    <input type="text" name="username" class="form-control form-control-lg" 
                                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                                           placeholder="اختر اسم مستخدم فريد"
                                           required>
                                    <small class="text-muted">3 أحرف على الأقل</small>
                                </div>
                                
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-envelope text-primary"></i> البريد الإلكتروني *
                                    </label>
                                    <input type="email" name="email" class="form-control form-control-lg" 
                                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                           placeholder="example@email.com"
                                           required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-person-badge text-primary"></i> الاسم الكامل *
                                    </label>
                                    <input type="text" name="full_name" class="form-control form-control-lg" 
                                           value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" 
                                           placeholder="الاسم الكامل"
                                           required>
                                </div>
                                
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-telephone text-primary"></i> رقم الهاتف
                                    </label>
                                    <input type="tel" name="phone" class="form-control form-control-lg" 
                                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" 
                                           placeholder="+962 7X XXX XXXX">
                                    <small class="text-muted">اختياري</small>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-lock text-primary"></i> كلمة المرور *
                                    </label>
                                    <input type="password" name="password" class="form-control form-control-lg" 
                                           placeholder="••••••••"
                                           required>
                                    <small class="text-muted">6 أحرف على الأقل</small>
                                </div>
                                
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-lock-fill text-primary"></i> تأكيد كلمة المرور *
                                    </label>
                                    <input type="password" name="confirm_password" class="form-control form-control-lg" 
                                           placeholder="••••••••"
                                           required>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-lg btn-primary py-3" 
                                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 10px; font-weight: 600;">
                                    <i class="bi bi-person-plus-fill me-2"></i>
                                    إنشاء الحساب
                                </button>
                            </div>
                        </form>
                        
                        <hr class="my-4">
                        
                        <div class="text-center">
                            <p class="text-muted mb-2">لديك حساب بالفعل؟</p>
                            <a href="<?php echo getBaseUrl(); ?>/login.php" class="btn btn-outline-primary btn-lg px-5" style="border-radius: 10px;">
                                <i class="bi bi-box-arrow-in-left me-2"></i>
                                تسجيل الدخول
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
