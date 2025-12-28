<?php
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/Models/Product.php';
require_once __DIR__ . '/../app/Models/Order.php';
require_once __DIR__ . '/../app/Models/Cart.php';

$productModel = new Product();
$orderModel = new Order();
$cartModel = new Cart();

// جلب المنتجات من السلة (من قاعدة البيانات)
$cartItems = $cartModel->getItems();

// التحقق من وجود السلة
if (empty($cartItems)) {
    $_SESSION['error_message'] = 'السلة فارغة. يرجى إضافة منتجات للسلة أولاً.';
    header("Location: " . BASE_URL . '/cart.php');
    exit();
}

$cartProducts = [];
$subtotal = 0;

foreach ($cartItems as $cartItem) {
    $product = $productModel->getById($cartItem['product_id']);
    if ($product) {
        $variant = null;
        if (isset($cartItem['variant_id']) && $cartItem['variant_id']) {
            $variant = $productModel->getVariantById($cartItem['variant_id']);
        }
        
        $itemTotal = $cartItem['price'] * $cartItem['quantity'];
        $subtotal += $itemTotal;
        
        $cartProducts[] = [
            'key' => $cartItem['id'], // استخدام ID من قاعدة البيانات
            'product' => $product,
            'variant' => $variant,
            'quantity' => $cartItem['quantity'],
            'price' => $cartItem['price'],
            'total' => $itemTotal
        ];
    }
}

$errors = [];
$success = false;

$currentUser = null;
if (isLoggedIn()) {
    require_once __DIR__ . '/../app/Models/User.php';
    $userModel = new User();
    $currentUser = $userModel->getById($_SESSION['user_id']);
}

// معالجة POST قبل تحميل header
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerName = sanitize($_POST['customer_name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $city = sanitize($_POST['city'] ?? '');
    $paymentMethod = sanitize($_POST['payment_method'] ?? 'cash_on_delivery');
    
    if (empty($customerName)) {
        $errors[] = 'الاسم مطلوب';
    }
    if (empty($phone)) {
        $errors[] = 'رقم الهاتف مطلوب';
    }
    if (empty($address)) {
        $errors[] = 'العنوان مطلوب';
    }
    if (empty($city)) {
        $errors[] = 'المدينة مطلوبة';
    }
    
    // التحقق من بيانات البطاقة إذا كانت طريقة الدفع بالفيزا
    $cardData = null;
    if ($paymentMethod === 'visa') {
        $cardNumber = preg_replace('/\s+/', '', $_POST['card_number'] ?? '');
        $cardName = sanitize($_POST['card_name'] ?? '');
        $cardExpiry = sanitize($_POST['card_expiry'] ?? '');
        $cardCvv = sanitize($_POST['card_cvv'] ?? '');
        
        if (empty($cardNumber) || !preg_match('/^[0-9]{13,19}$/', $cardNumber)) {
            $errors[] = 'رقم البطاقة غير صحيح';
        }
        if (empty($cardName)) {
            $errors[] = 'اسم حامل البطاقة مطلوب';
        }
        if (empty($cardExpiry) || !preg_match('/^(0[1-9]|1[0-2])\/([0-9]{2})$/', $cardExpiry)) {
            $errors[] = 'تاريخ انتهاء الصلاحية غير صحيح (استخدم MM/YY)';
        }
        if (empty($cardCvv) || !preg_match('/^[0-9]{3,4}$/', $cardCvv)) {
            $errors[] = 'رمز CVV غير صحيح';
        }
        
        if (empty($errors)) {
            $cardData = [
                'card_number' => $cardNumber,
                'card_name' => $cardName,
                'card_expiry' => $cardExpiry,
                'card_cvv' => $cardCvv
            ];
        }
    }
    
    if (empty($errors)) {
        // إذا كانت طريقة الدفع بالفيزا، نعالج الدفع أولاً
        $paymentStatus = 'pending';
        $transactionId = null;
        
        if ($paymentMethod === 'visa') {
            // استدعاء معالجة الدفع
            require_once __DIR__ . '/process_payment.php';
            $paymentResult = processVisaPayment($cardData, $total);
            
            if ($paymentResult['success']) {
                $paymentStatus = 'completed';
                $transactionId = $paymentResult['transaction_id'];
            } else {
                $errors[] = $paymentResult['message'] ?? 'فشل معالجة الدفع. يرجى المحاولة مرة أخرى.';
            }
        }
        
        if (empty($errors)) {
            $orderItems = [];
            foreach ($cartProducts as $cartItem) {
                $orderItems[] = [
                    'product_id' => $cartItem['product']['id'],
                    'variant_id' => (isset($cartItem['variant']) && $cartItem['variant']) ? $cartItem['variant']['id'] : null,
                    'quantity' => $cartItem['quantity'],
                    'price' => $cartItem['price']
                ];
            }
            
            $orderData = [
                'name' => $customerName,
                'phone' => $phone,
                'address' => $address,
                'city' => $city,
                'total' => $total,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'transaction_id' => $transactionId
            ];
            
            if (isLoggedIn()) {
                $orderData['user_id'] = $_SESSION['user_id'];
            }
            
            $orderId = $orderModel->create($orderData, $orderItems);
            
            if ($orderId) {
                // مسح السلة من قاعدة البيانات
                $cartModel->clear();
                // مسح السلة من Session أيضاً (إذا كانت موجودة)
                if (isset($_SESSION[CART_SESSION_KEY])) {
                    unset($_SESSION[CART_SESSION_KEY]);
                }
                
                $successMessage = 'تم إتمام طلبك بنجاح! رقم الطلب: #' . $orderId;
                if ($paymentMethod === 'visa' && $paymentStatus === 'completed') {
                    $successMessage .= ' - تم الدفع بنجاح';
                }
                $_SESSION['success_message'] = $successMessage;
                header("Location: " . BASE_URL . '/');
                exit();
            } else {
                $errors[] = 'فشل إنشاء الطلب. حاول مرة أخرى.';
            }
        }
    }
}

$tax = $subtotal * 0.16;
$shipping = 5.00;
$total = $subtotal + $tax + $shipping;

// إذا لم يكن POST أو كان هناك أخطاء، نكمل تحميل الصفحة
$pageTitle = 'إتمام الطلب';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Banner للصفحة -->
<div class="page-banner bg-gradient text-white py-4 mb-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <h1 class="display-5 fw-bold mb-2">
            <i class="bi bi-credit-card"></i> إتمام عملية الشراء
        </h1>
        <p class="lead mb-0">خطوة واحدة تفصلك عن الحصول على منتجاتك المفضلة</p>
    </div>
</div>

<div class="container py-4">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle fs-5 me-2"></i>
            <strong>تنبيه!</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- نموذج معلومات الشحن -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h4 class="mb-0 fw-bold">
                        <i class="bi bi-truck text-primary"></i>
                        معلومات الشحن
                    </h4>
                </div>
                <div class="card-body p-4">
                    <form method="POST" id="checkoutForm">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-person"></i> الاسم الكامل *
                                </label>
                                <input type="text" name="customer_name" 
                                       class="form-control form-control-lg" 
                                       value="<?php echo $currentUser ? htmlspecialchars($currentUser['full_name']) : ''; ?>" 
                                       required
                                       placeholder="أدخل اسمك الكامل">
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-telephone"></i> رقم الهاتف *
                                </label>
                                <input type="tel" name="phone" 
                                       class="form-control form-control-lg" 
                                       value="<?php echo $currentUser ? htmlspecialchars($currentUser['phone'] ?? '') : ''; ?>" 
                                       required
                                       placeholder="+962 7X XXX XXXX">
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-geo-alt"></i> المدينة *
                                </label>
                                <input type="text" name="city" 
                                       class="form-control form-control-lg" 
                                       required
                                       placeholder="عمان، إربد، الزرقاء...">
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-house"></i> العنوان التفصيلي *
                                </label>
                                <textarea name="address" 
                                          class="form-control form-control-lg" 
                                          rows="3" 
                                          required
                                          placeholder="الشارع، رقم المبنى، تفاصيل إضافية..."></textarea>
                            </div>
                            
                            <div class="col-12">
                                <div class="alert alert-info border-0">
                                    <i class="bi bi-info-circle me-2"></i>
                                    <small>سيتم التواصل معك عبر رقم الهاتف المدخل لتأكيد الطلب وتحديد موعد التوصيل</small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- طريقة الدفع -->
                        <div class="row g-3 mt-2">
                            <div class="col-12">
                                <h5 class="fw-bold mb-3">
                                    <i class="bi bi-credit-card-2-front text-primary"></i>
                                    طريقة الدفع
                                </h5>
                                
                                <div class="payment-methods">
                                    <div class="form-check payment-option mb-3 p-3 border rounded" style="cursor: pointer; transition: all 0.3s;">
                                        <input class="form-check-input" type="radio" name="payment_method" id="cashPayment" value="cash_on_delivery" checked>
                                        <label class="form-check-label w-100" for="cashPayment" style="cursor: pointer;">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-cash-coin fs-3 text-success me-3"></i>
                                                <div>
                                                    <strong>الدفع عند الاستلام</strong>
                                                    <p class="mb-0 small text-muted">ادفع نقداً عند استلام طلبك</p>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                    
                                    <div class="form-check payment-option mb-3 p-3 border rounded" style="cursor: pointer; transition: all 0.3s;">
                                        <input class="form-check-input" type="radio" name="payment_method" id="visaPayment" value="visa">
                                        <label class="form-check-label w-100" for="visaPayment" style="cursor: pointer;">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-credit-card fs-3 text-primary me-3"></i>
                                                <div>
                                                    <strong>الدفع بالفيزا / ماستركارد</strong>
                                                    <p class="mb-0 small text-muted">دفع آمن عبر البطاقة الائتمانية</p>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- حقول بيانات البطاقة (تظهر عند اختيار الفيزا) -->
                        <div id="cardDetails" class="row g-3 mt-2" style="display: none;">
                            <div class="col-12">
                                <div class="card border-primary" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                                    <div class="card-body p-4">
                                        <h6 class="fw-bold mb-3">
                                            <i class="bi bi-shield-check text-success me-2"></i>
                                            معلومات البطاقة الائتمانية
                                        </h6>
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">
                                                <i class="bi bi-credit-card"></i> رقم البطاقة *
                                            </label>
                                            <input type="text" 
                                                   name="card_number" 
                                                   id="cardNumber"
                                                   class="form-control form-control-lg" 
                                                   placeholder="1234 5678 9012 3456"
                                                   maxlength="19"
                                                   autocomplete="cc-number">
                                            <small class="text-muted">أدخل رقم البطاقة بدون مسافات</small>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">
                                                <i class="bi bi-person"></i> اسم حامل البطاقة *
                                            </label>
                                            <input type="text" 
                                                   name="card_name" 
                                                   id="cardName"
                                                   class="form-control form-control-lg" 
                                                   placeholder="AHMED MOHAMMED"
                                                   autocomplete="cc-name">
                                        </div>
                                        
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">
                                                    <i class="bi bi-calendar"></i> تاريخ انتهاء الصلاحية *
                                                </label>
                                                <input type="text" 
                                                       name="card_expiry" 
                                                       id="cardExpiry"
                                                       class="form-control form-control-lg" 
                                                       placeholder="MM/YY"
                                                       maxlength="5"
                                                       autocomplete="cc-exp">
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">
                                                    <i class="bi bi-lock"></i> رمز CVV *
                                                </label>
                                                <input type="text" 
                                                       name="card_cvv" 
                                                       id="cardCvv"
                                                       class="form-control form-control-lg" 
                                                       placeholder="123"
                                                       maxlength="4"
                                                       autocomplete="cc-csc">
                                            </div>
                                        </div>
                                        
                                        <div class="alert alert-success border-0 mt-3 mb-0">
                                            <i class="bi bi-shield-check me-2"></i>
                                            <small>جميع المعاملات مشفرة وآمنة. لن نقوم بحفظ بيانات بطاقتك الائتمانية.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-lg btn-primary" id="submitBtn" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                                <i class="bi bi-check-circle me-2"></i>
                                <span id="submitBtnText">تأكيد الطلب والدفع عند الاستلام</span>
                            </button>
                            <a href="<?php echo getBaseUrl(); ?>/category.php" class="btn btn-lg btn-outline-secondary">
                                <i class="bi bi-arrow-right me-2"></i>
                                العودة للتسوق
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ملخص الطلب -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                <div class="card-header bg-white py-3">
                    <h4 class="mb-0 fw-bold">
                        <i class="bi bi-basket text-primary"></i>
                        ملخص الطلب
                    </h4>
                </div>
                <div class="card-body p-4">
                    <div class="order-items">
                        <?php if (empty($cartProducts)): ?>
                            <div class="alert alert-warning text-center">
                                <i class="bi bi-cart-x fs-3 d-block mb-2"></i>
                                <p class="mb-0">لا توجد منتجات في السلة</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($cartProducts as $item): 
                                $images = $productModel->getImages($item['product']['id']);
                                $mainImage = !empty($images) ? $images[0]['image_url'] : 'assets/images/placeholder.jpg';
                                $imageUrl = getImageUrl($mainImage);
                            ?>
                                <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
                                    <img src="<?php echo htmlspecialchars($imageUrl); ?>" 
                                         alt="<?php echo htmlspecialchars($item['product']['name']); ?>" 
                                         class="rounded"
                                         style="width: 80px; height: 80px; object-fit: cover;"
                                         onerror="this.src='<?php echo BASE_URL; ?>/assets/images/placeholder.jpg'">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 fw-bold"><?php echo htmlspecialchars($item['product']['name']); ?></h6>
                                        <?php if ($item['variant']): ?>
                                            <small class="text-muted d-block">
                                                <i class="bi bi-tag"></i> 
                                                <?php echo htmlspecialchars($item['variant']['size']); ?> / 
                                                <?php echo htmlspecialchars($item['variant']['color']); ?>
                                            </small>
                                        <?php endif; ?>
                                        <small class="text-muted d-block mt-1">
                                            <i class="bi bi-cart"></i> الكمية: <?php echo $item['quantity']; ?> × <?php echo formatPrice($item['price']); ?>
                                        </small>
                                        <div class="fw-bold text-primary mt-2 fs-5">
                                            <?php echo formatPrice($item['total']); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (!empty($cartProducts)): ?>
                    <div class="order-summary mt-4 pt-3 border-top">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">
                                <i class="bi bi-calculator"></i> المجموع الفرعي:
                            </span>
                            <span class="fw-bold"><?php echo formatPrice($subtotal); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">
                                <i class="bi bi-truck"></i> الشحن:
                            </span>
                            <span class="fw-bold"><?php echo formatPrice($shipping); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">
                                <i class="bi bi-percent"></i> الضريبة (16%):
                            </span>
                            <span class="fw-bold"><?php echo formatPrice($tax); ?></span>
                        </div>
                        <hr class="my-3">
                        <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded">
                            <h5 class="mb-0 fw-bold">
                                <i class="bi bi-receipt"></i> المجموع الكلي:
                            </h5>
                            <h4 class="mb-0 text-primary fw-bold"><?php echo formatPrice($total); ?></h4>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="payment-badge mt-4 p-3 bg-light rounded text-center" id="paymentBadge">
                        <i class="bi bi-cash-coin fs-3 text-success d-block mb-2"></i>
                        <strong id="paymentBadgeText">الدفع عند الاستلام</strong>
                        <p class="mb-0 small text-muted mt-1" id="paymentBadgeDesc">ادفع نقداً عند استلام طلبك</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    const cardDetails = document.getElementById('cardDetails');
    const submitBtn = document.getElementById('submitBtn');
    const submitBtnText = document.getElementById('submitBtnText');
    const paymentBadge = document.getElementById('paymentBadge');
    const paymentBadgeText = document.getElementById('paymentBadgeText');
    const paymentBadgeDesc = document.getElementById('paymentBadgeDesc');
    const paymentOptions = document.querySelectorAll('.payment-option');
    
    // تنسيق رقم البطاقة
    const cardNumberInput = document.getElementById('cardNumber');
    if (cardNumberInput) {
        cardNumberInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formattedValue;
        });
    }
    
    // تنسيق تاريخ انتهاء الصلاحية
    const cardExpiryInput = document.getElementById('cardExpiry');
    if (cardExpiryInput) {
        cardExpiryInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });
    }
    
    // تنسيق CVV (أرقام فقط)
    const cardCvvInput = document.getElementById('cardCvv');
    if (cardCvvInput) {
        cardCvvInput.addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });
    }
    
    // تنسيق اسم حامل البطاقة (أحرف فقط)
    const cardNameInput = document.getElementById('cardName');
    if (cardNameInput) {
        cardNameInput.addEventListener('input', function(e) {
            e.target.value = e.target.value.toUpperCase();
        });
    }
    
    // تغيير طريقة الدفع
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            if (this.value === 'visa') {
                cardDetails.style.display = 'block';
                submitBtnText.textContent = 'تأكيد الطلب والدفع بالفيزا';
                paymentBadge.innerHTML = '<i class="bi bi-credit-card fs-3 text-primary d-block mb-2"></i><strong>الدفع بالفيزا</strong><p class="mb-0 small text-muted mt-1">دفع آمن عبر البطاقة الائتمانية</p>';
                
                // إضافة تأثير على الخيار المحدد
                paymentOptions.forEach(opt => {
                    opt.classList.remove('border-primary', 'bg-primary', 'bg-opacity-10');
                });
                this.closest('.payment-option').classList.add('border-primary', 'bg-primary', 'bg-opacity-10');
            } else {
                cardDetails.style.display = 'none';
                submitBtnText.textContent = 'تأكيد الطلب والدفع عند الاستلام';
                paymentBadge.innerHTML = '<i class="bi bi-cash-coin fs-3 text-success d-block mb-2"></i><strong>الدفع عند الاستلام</strong><p class="mb-0 small text-muted mt-1">ادفع نقداً عند استلام طلبك</p>';
                
                // إضافة تأثير على الخيار المحدد
                paymentOptions.forEach(opt => {
                    opt.classList.remove('border-primary', 'bg-primary', 'bg-opacity-10');
                });
                this.closest('.payment-option').classList.add('border-primary', 'bg-primary', 'bg-opacity-10');
            }
        });
    });
    
    // إضافة تأثير عند التمرير على خيارات الدفع
    paymentOptions.forEach(option => {
        option.addEventListener('mouseenter', function() {
            if (!this.querySelector('input').checked) {
                this.style.borderColor = '#667eea';
                this.style.backgroundColor = 'rgba(102, 126, 234, 0.05)';
            }
        });
        
        option.addEventListener('mouseleave', function() {
            if (!this.querySelector('input').checked) {
                this.style.borderColor = '';
                this.style.backgroundColor = '';
            }
        });
    });
    
    // تفعيل التأثير على الخيار المحدد افتراضياً
    const checkedMethod = document.querySelector('input[name="payment_method"]:checked');
    if (checkedMethod) {
        checkedMethod.closest('.payment-option').classList.add('border-primary', 'bg-primary', 'bg-opacity-10');
    }
    
    // التحقق من صحة البيانات قبل الإرسال
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            const selectedPayment = document.querySelector('input[name="payment_method"]:checked').value;
            
            if (selectedPayment === 'visa') {
                const cardNumber = cardNumberInput.value.replace(/\s/g, '');
                const cardName = cardNameInput.value.trim();
                const cardExpiry = cardExpiryInput.value.trim();
                const cardCvv = cardCvvInput.value.trim();
                
                // التحقق من رقم البطاقة (Luhn Algorithm)
                if (!validateCardNumber(cardNumber)) {
                    e.preventDefault();
                    alert('رقم البطاقة غير صحيح. يرجى التحقق من الرقم وإعادة المحاولة.');
                    cardNumberInput.focus();
                    return false;
                }
                
                if (cardName.length < 3) {
                    e.preventDefault();
                    alert('اسم حامل البطاقة يجب أن يكون 3 أحرف على الأقل.');
                    cardNameInput.focus();
                    return false;
                }
                
                if (!/^(0[1-9]|1[0-2])\/([0-9]{2})$/.test(cardExpiry)) {
                    e.preventDefault();
                    alert('تاريخ انتهاء الصلاحية غير صحيح. استخدم الصيغة MM/YY');
                    cardExpiryInput.focus();
                    return false;
                }
                
                // التحقق من أن التاريخ لم ينته
                const [month, year] = cardExpiry.split('/');
                const expiryDate = new Date(2000 + parseInt(year), parseInt(month) - 1);
                const today = new Date();
                if (expiryDate < today) {
                    e.preventDefault();
                    alert('تاريخ انتهاء الصلاحية منتهي. يرجى استخدام بطاقة صالحة.');
                    cardExpiryInput.focus();
                    return false;
                }
                
                if (!/^[0-9]{3,4}$/.test(cardCvv)) {
                    e.preventDefault();
                    alert('رمز CVV غير صحيح. يجب أن يكون 3 أو 4 أرقام.');
                    cardCvvInput.focus();
                    return false;
                }
            }
        });
    }
    
    // دالة التحقق من رقم البطاقة (Luhn Algorithm)
    function validateCardNumber(cardNumber) {
        cardNumber = cardNumber.replace(/\s/g, '');
        if (!/^[0-9]{13,19}$/.test(cardNumber)) {
            return false;
        }
        
        let sum = 0;
        let isEven = false;
        
        for (let i = cardNumber.length - 1; i >= 0; i--) {
            let digit = parseInt(cardNumber[i]);
            
            if (isEven) {
                digit *= 2;
                if (digit > 9) {
                    digit -= 9;
                }
            }
            
            sum += digit;
            isEven = !isEven;
        }
        
        return sum % 10 === 0;
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
