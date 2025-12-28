<?php
$pageTitle = 'تفاصيل الطلب';
require_once __DIR__ . '/includes/header.php';

if (!isLoggedIn()) {
    redirect(getBaseUrl() . '/login.php');
}

require_once __DIR__ . '/../app/Models/Order.php';

$orderModel = new Order();
$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($orderId <= 0) {
    redirect(getBaseUrl() . '/profile.php');
}

$order = $orderModel->getById($orderId);

// التحقق من أن الطلب يخص المستخدم الحالي أو أنه admin
if (!$order || (!isAdmin() && $order['user_id'] != $_SESSION['user_id'])) {
    redirect(getBaseUrl() . '/profile.php');
}

$orderItems = $orderModel->getItems($orderId);
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col">
            <a href="<?php echo getBaseUrl(); ?>/profile.php#my-orders" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-right"></i> العودة للطلبات
            </a>
        </div>
    </div>

    <div class="card shadow-lg mb-4">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-receipt"></i> تفاصيل الطلب #<?php echo $order['id']; ?></h4>
                <span class="badge bg-<?php 
                    echo $order['status'] === 'delivered' ? 'success' : 
                        ($order['status'] === 'pending' ? 'warning' : 
                        ($order['status'] === 'cancelled' ? 'danger' : 'info')); 
                ?> fs-6">
                    <?php 
                    $statusText = [
                        'pending' => 'معلق',
                        'processing' => 'قيد المعالجة',
                        'shipped' => 'تم الشحن',
                        'delivered' => 'تم التسليم',
                        'cancelled' => 'ملغي'
                    ];
                    echo $statusText[$order['status']] ?? $order['status']; 
                    ?>
                </span>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="bi bi-person"></i> معلومات العميل</h5>
                    <table class="table table-borderless">
                        <tr>
                            <th width="120">الاسم:</th>
                            <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                        </tr>
                        <tr>
                            <th>الهاتف:</th>
                            <td><?php echo htmlspecialchars($order['phone']); ?></td>
                        </tr>
                        <tr>
                            <th>العنوان:</th>
                            <td><?php echo htmlspecialchars($order['address']); ?></td>
                        </tr>
                        <tr>
                            <th>المدينة:</th>
                            <td><?php echo htmlspecialchars($order['city']); ?></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5><i class="bi bi-info-circle"></i> معلومات الطلب</h5>
                    <table class="table table-borderless">
                        <tr>
                            <th width="120">رقم الطلب:</th>
                            <td>#<?php echo $order['id']; ?></td>
                        </tr>
                        <tr>
                            <th>التاريخ:</th>
                            <td><?php echo date('Y/m/d H:i', strtotime($order['created_at'])); ?></td>
                        </tr>
                        <tr>
                            <th>المبلغ الكلي:</th>
                            <td><strong class="text-primary fs-5"><?php echo formatPrice($order['total']); ?></strong></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-light">
            <h5><i class="bi bi-box-seam"></i> المنتجات المطلوبة</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>المنتج</th>
                            <th>المقاس/اللون</th>
                            <th>الكمية</th>
                            <th>السعر</th>
                            <th>المجموع</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $itemNumber = 1;
                        foreach ($orderItems as $item): 
                            $itemTotal = $item['quantity'] * $item['price'];
                        ?>
                            <tr>
                                <td><?php echo $itemNumber++; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($item['product_name']); ?></strong>
                                </td>
                                <td>
                                    <?php if ($item['size'] && $item['color']): ?>
                                        <span class="badge bg-secondary"><?php echo htmlspecialchars($item['size']); ?></span>
                                        <span class="badge bg-info"><?php echo htmlspecialchars($item['color']); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td><?php echo formatPrice($item['price']); ?></td>
                                <td><strong><?php echo formatPrice($itemTotal); ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="5" class="text-end">المجموع الكلي:</th>
                            <th><strong class="text-primary fs-5"><?php echo formatPrice($order['total']); ?></strong></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Timeline للحالة -->
    <div class="card shadow mt-4">
        <div class="card-header bg-light">
            <h5><i class="bi bi-clock-history"></i> حالة الطلب</h5>
        </div>
        <div class="card-body">
            <div class="order-timeline">
                <div class="timeline-item <?php echo in_array($order['status'], ['pending', 'processing', 'shipped', 'delivered']) ? 'completed' : ''; ?>">
                    <div class="timeline-icon"><i class="bi bi-check-circle"></i></div>
                    <div class="timeline-content">
                        <h6>تم استلام الطلب</h6>
                        <small class="text-muted">الطلب قيد المراجعة</small>
                    </div>
                </div>
                <div class="timeline-item <?php echo in_array($order['status'], ['processing', 'shipped', 'delivered']) ? 'completed' : ''; ?>">
                    <div class="timeline-icon"><i class="bi bi-gear"></i></div>
                    <div class="timeline-content">
                        <h6>قيد المعالجة</h6>
                        <small class="text-muted">جاري تجهيز الطلب</small>
                    </div>
                </div>
                <div class="timeline-item <?php echo in_array($order['status'], ['shipped', 'delivered']) ? 'completed' : ''; ?>">
                    <div class="timeline-icon"><i class="bi bi-truck"></i></div>
                    <div class="timeline-content">
                        <h6>تم الشحن</h6>
                        <small class="text-muted">الطلب في الطريق إليك</small>
                    </div>
                </div>
                <div class="timeline-item <?php echo $order['status'] === 'delivered' ? 'completed' : ''; ?>">
                    <div class="timeline-icon"><i class="bi bi-house-check"></i></div>
                    <div class="timeline-content">
                        <h6>تم التسليم</h6>
                        <small class="text-muted">استلمت الطلب</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.order-timeline {
    position: relative;
    padding: 20px 0;
}

.timeline-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 30px;
    position: relative;
    opacity: 0.5;
}

.timeline-item.completed {
    opacity: 1;
}

.timeline-item::before {
    content: '';
    position: absolute;
    left: 20px;
    top: 40px;
    width: 2px;
    height: calc(100% + 10px);
    background: #dee2e6;
}

.timeline-item:last-child::before {
    display: none;
}

.timeline-item.completed::before {
    background: #667eea;
}

.timeline-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #f8f9fa;
    border: 2px solid #dee2e6;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-left: 20px;
    z-index: 1;
    position: relative;
}

.timeline-item.completed .timeline-icon {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    color: white;
}

.timeline-content {
    flex: 1;
}

.timeline-content h6 {
    margin: 0;
    font-weight: bold;
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>






