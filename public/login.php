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

// معالجة POST قبل تحميل header
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $errors[] = 'يرجى إدخال اسم المستخدم وكلمة المرور';
    } else {
        $user = $userModel->login($username, $password);
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_name'] = $user['full_name'];
            
            // رسالة ترحيب بعد تسجيل الدخول
            $_SESSION['success_message'] = 'مرحباً بك ' . $user['full_name'] . '! تم تسجيل دخولك بنجاح 🎉';
            
            // توجيه جميع المستخدمين إلى الصفحة الرئيسية
            header("Location: " . BASE_URL . '/');
            exit();
        } else {
            $errors[] = 'اسم المستخدم أو كلمة المرور غير صحيحة';
        }
    }
}

// إذا لم يكن POST أو كان هناك أخطاء، نكمل تحميل الصفحة
$pageTitle = 'تسجيل الدخول';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Banner للصفحة -->
<div class="page-banner bg-gradient text-white py-4 mb-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="text-center">
            <h1 class="display-4 fw-bold mb-3">
                <i class="bi bi-box-arrow-in-right"></i> تسجيل الدخول
            </h1>
            <p class="lead mb-0">مرحباً بعودتك! سجل دخولك للمتابعة</p>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <!-- Header الكارد -->
                <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                    <i class="bi bi-person-circle fs-1 mb-2 d-block"></i>
                    <h3 class="mb-1">مرحباً بك</h3>
                    <p class="mb-0 opacity-75">سجل دخولك للوصول إلى حسابك</p>
                </div>
                
                <div class="card-body p-5">
                    
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger border-0 shadow-sm" style="border-right: 5px solid #dc3545;">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-exclamation-triangle-fill fs-2 me-3 mt-1"></i>
                                <div>
                                    <h5 class="alert-heading mb-2">خطأ في تسجيل الدخول:</h5>
                                    <ul class="mb-0">
                                        <?php foreach ($errors as $error): ?>
                                            <li><?php echo htmlspecialchars($error); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="bi bi-person text-primary"></i> اسم المستخدم أو البريد الإلكتروني
                            </label>
                            <input type="text" name="username" 
                                   class="form-control form-control-lg" 
                                   value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                                   placeholder="أدخل اسم المستخدم أو البريد"
                                   required autofocus>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="bi bi-lock text-primary"></i> كلمة المرور
                            </label>
                            <input type="password" name="password" 
                                   class="form-control form-control-lg" 
                                   placeholder="••••••••"
                                   required>
                        </div>
                        
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-lg btn-primary py-3" 
                                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 10px; font-weight: 600;">
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                تسجيل الدخول
                            </button>
                        </div>
                    </form>
                    
                    <hr class="my-4">
                    
                    <div class="text-center">
                        <p class="text-muted mb-2">ليس لديك حساب؟</p>
                        <a href="<?php echo getBaseUrl(); ?>/register.php" class="btn btn-outline-primary btn-lg px-5" style="border-radius: 10px;">
                            <i class="bi bi-person-plus me-2"></i>
                            إنشاء حساب جديد
                        </a>
                    </div>
                    
                    <!-- معلومات تسجيل دخول Admin -->
                    <div class="alert alert-info border-0 mt-4" style="background: rgba(102, 126, 234, 0.1); border-right: 4px solid #667eea;">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-info-circle-fill text-primary fs-4 me-2"></i>
                            <div>
                                <h6 class="fw-bold mb-2">للمسؤولين:</h6>
                                <small class="d-block">
                                    <strong>المستخدم:</strong> admin<br>
                                    <strong>كلمة المرور:</strong> admin123
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
