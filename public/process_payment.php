<?php
/**
 * معالجة الدفع بالفيزا
 * 
 * هذا الملف يحتوي على دالة لمعالجة الدفع بالفيزا
 * يمكن ربطه مع Stripe أو أي بوابة دفع أخرى
 */

/**
 * معالجة الدفع بالفيزا
 * 
 * @param array $cardData بيانات البطاقة
 * @param float $amount المبلغ
 * @return array نتيجة المعالجة
 */
function processVisaPayment($cardData, $amount) {
    // التحقق من صحة بيانات البطاقة
    $cardNumber = preg_replace('/\s+/', '', $cardData['card_number']);
    $cardName = trim($cardData['card_name']);
    $cardExpiry = trim($cardData['card_expiry']);
    $cardCvv = trim($cardData['card_cvv']);
    
    // التحقق الأساسي
    if (!preg_match('/^[0-9]{13,19}$/', $cardNumber)) {
        return [
            'success' => false,
            'message' => 'رقم البطاقة غير صحيح'
        ];
    }
    
    if (empty($cardName) || strlen($cardName) < 3) {
        return [
            'success' => false,
            'message' => 'اسم حامل البطاقة غير صحيح'
        ];
    }
    
    if (!preg_match('/^(0[1-9]|1[0-2])\/([0-9]{2})$/', $cardExpiry)) {
        return [
            'success' => false,
            'message' => 'تاريخ انتهاء الصلاحية غير صحيح'
        ];
    }
    
    // التحقق من أن التاريخ لم ينته
    list($month, $year) = explode('/', $cardExpiry);
    $expiryDate = new DateTime('20' . $year . '-' . $month . '-01');
    $expiryDate->modify('last day of this month');
    $today = new DateTime();
    
    if ($expiryDate < $today) {
        return [
            'success' => false,
            'message' => 'تاريخ انتهاء الصلاحية منتهي'
        ];
    }
    
    if (!preg_match('/^[0-9]{3,4}$/', $cardCvv)) {
        return [
            'success' => false,
            'message' => 'رمز CVV غير صحيح'
        ];
    }
    
    // التحقق من رقم البطاقة باستخدام خوارزمية Luhn
    if (!validateLuhn($cardNumber)) {
        return [
            'success' => false,
            'message' => 'رقم البطاقة غير صحيح'
        ];
    }
    
    // محاكاة معالجة الدفع
    // في الإنتاج، هنا ستقوم بالاتصال مع Stripe أو أي بوابة دفع
    try {
        // مثال على الاتصال مع Stripe (معلق حالياً)
        /*
        require_once __DIR__ . '/../vendor/autoload.php';
        \Stripe\Stripe::setApiKey('sk_test_...');
        
        $charge = \Stripe\Charge::create([
            'amount' => $amount * 100, // تحويل إلى سنت
            'currency' => 'jod',
            'source' => $cardNumber,
            'description' => 'Order payment'
        ]);
        
        return [
            'success' => true,
            'transaction_id' => $charge->id,
            'message' => 'تم الدفع بنجاح'
        ];
        */
        
        // محاكاة الدفع (للاختبار فقط)
        // في الإنتاج، يجب إزالة هذا الكود واستخدام Stripe أو بوابة دفع حقيقية
        
        // محاكاة فشل الدفع في بعض الحالات (للاختبار)
        // يمكنك إزالة هذا في الإنتاج
        $testFailure = false;
        if (substr($cardNumber, -1) === '0') {
            $testFailure = true;
        }
        
        if ($testFailure) {
            return [
                'success' => false,
                'message' => 'فشل المعاملة. يرجى التحقق من بيانات البطاقة أو المحاولة لاحقاً.'
            ];
        }
        
        // محاكاة نجاح الدفع
        $transactionId = 'TXN-' . time() . '-' . strtoupper(substr(md5($cardNumber . time()), 0, 8));
        
        // تسجيل المعاملة (اختياري)
        logTransaction($transactionId, $amount, 'visa', 'completed');
        
        return [
            'success' => true,
            'transaction_id' => $transactionId,
            'message' => 'تم الدفع بنجاح'
        ];
        
    } catch (Exception $e) {
        error_log("Payment processing error: " . $e->getMessage());
        return [
            'success' => false,
            'message' => 'حدث خطأ في معالجة الدفع. يرجى المحاولة مرة أخرى.'
        ];
    }
}

/**
 * التحقق من رقم البطاقة باستخدام خوارزمية Luhn
 * 
 * @param string $cardNumber رقم البطاقة
 * @return bool
 */
function validateLuhn($cardNumber) {
    $cardNumber = preg_replace('/\D/', '', $cardNumber);
    $length = strlen($cardNumber);
    
    if ($length < 13 || $length > 19) {
        return false;
    }
    
    $sum = 0;
    $isEven = false;
    
    // نبدأ من اليمين إلى اليسار
    for ($i = $length - 1; $i >= 0; $i--) {
        $digit = (int)$cardNumber[$i];
        
        if ($isEven) {
            $digit *= 2;
            if ($digit > 9) {
                $digit -= 9;
            }
        }
        
        $sum += $digit;
        $isEven = !$isEven;
    }
    
    return ($sum % 10) === 0;
}

/**
 * تسجيل المعاملة (اختياري)
 * 
 * @param string $transactionId رقم المعاملة
 * @param float $amount المبلغ
 * @param string $method طريقة الدفع
 * @param string $status الحالة
 */
function logTransaction($transactionId, $amount, $method, $status) {
    try {
        require_once __DIR__ . '/../app/Database.php';
        $db = Database::getInstance()->getConnection();
        
        // إنشاء جدول transactions إذا لم يكن موجوداً
        $db->exec("CREATE TABLE IF NOT EXISTS transactions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            transaction_id VARCHAR(255) UNIQUE NOT NULL,
            amount DECIMAL(10, 2) NOT NULL,
            payment_method VARCHAR(50) NOT NULL,
            status VARCHAR(50) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_transaction_id (transaction_id),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        
        // إدراج المعاملة
        $stmt = $db->prepare("INSERT INTO transactions (transaction_id, amount, payment_method, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$transactionId, $amount, $method, $status]);
        
    } catch (Exception $e) {
        error_log("Transaction logging error: " . $e->getMessage());
        // لا نوقف العملية إذا فشل التسجيل
    }
}


