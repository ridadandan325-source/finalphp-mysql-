<?php
$pageTitle = 'اتصل بنا';
require_once __DIR__ . '/includes/header.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $messageText = sanitize($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($subject) || empty($messageText)) {
        $message = 'يرجى ملء جميع الحقول.';
        $messageType = 'danger';
    } else {
        $message = 'شكراً لتواصلك معنا! سنرد عليك في أقرب وقت ممكن.';
        $messageType = 'success';
    }
}
?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <h1 class="mb-4">اتصل بنا</h1>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-body">
                    <p class="lead">نحب أن نسمع منك. أرسل لنا رسالة وسنرد في أقرب وقت ممكن.</p>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">الاسم *</label>
                            <input type="text" name="name" class="form-control" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">البريد الإلكتروني *</label>
                            <input type="email" name="email" class="form-control" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الموضوع *</label>
                            <input type="text" name="subject" class="form-control" value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الرسالة *</label>
                            <textarea name="message" class="form-control" rows="5" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg">إرسال الرسالة</button>
                    </form>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-body">
                    <h3>معلومات المتجر</h3>
                    <p><strong>العنوان:</strong> شارع الرئيسي 123، عمان، الأردن</p>
                    <p><strong>الهاتف:</strong> 06 123 4567 962+</p>
                    <p><strong>البريد الإلكتروني:</strong> info@hthaestore.com</p>
                    <p><strong>ساعات العمل:</strong> الإثنين - السبت: 9:00 صباحاً - 8:00 مساءً</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
