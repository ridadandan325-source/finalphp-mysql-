<?php
$pageTitle = 'تفاصيل الطلب';
require_once __DIR__ . '/../includes/header.php';

requireLogin();
requireAdmin();

require_once __DIR__ . '/../../app/Models/Order.php';

$orderModel = new Order();
$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($orderId <= 0) {
    redirect(getBaseUrl() . '/admin/dashboard.php');
}

$order = $orderModel->getById($orderId);
if (!$order) {
    redirect(getBaseUrl() . '/admin/dashboard.php');
}

$orderItems = $orderModel->getItems($orderId);
?>

<div class="container my-5">
    <h2>تفاصيل الطلب #<?php echo $order['id']; ?></h2>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>معلومات العميل</h5>
                </div>
                <div class="card-body">
                    <p><strong>الاسم:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                    <p><strong>الهاتف:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                    <p><strong>العنوان:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
                    <p><strong>المدينة:</strong> <?php echo htmlspecialchars($order['city']); ?></p>
                    <p><strong>الحالة:</strong> 
                        <span class="badge bg-<?php 
                            echo $order['status'] === 'delivered' ? 'success' : 
                                ($order['status'] === 'pending' ? 'warning' : 
                                ($order['status'] === 'cancelled' ? 'danger' : 'info')); 
                        ?>">
                            <?php 
                            $statusText = [
                                'pending' => 'معلق',
                                'processing' => 'قيد المعالجة',
                                'shipped' => 'تم الشحن',
                                'delivered' => 'تم التسليم',
                                'cancelled' => 'ملغي'
                            ];
                            echo $statusText[$order['status']] ?? ucfirst($order['status']); 
                            ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>تفاصيل الطلب</h5>
                </div>
                <div class="card-body">
                    <p><strong>تاريخ الطلب:</strong> <?php echo date('Y/m/d H:i', strtotime($order['created_at'])); ?></p>
                    <p><strong>المبلغ الإجمالي:</strong> <?php echo formatPrice($order['total']); ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h5>عناصر الطلب</h5>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>المنتج</th>
                        <th>الحجم/اللون</th>
                        <th>الكمية</th>
                        <th>السعر</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orderItems as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                            <td>
                                <?php if ($item['size'] && $item['color']): ?>
                                    <?php echo htmlspecialchars($item['size']); ?> / <?php echo htmlspecialchars($item['color']); ?>
                                <?php else: ?>
                                    <span class="text-muted">غير محدد</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo formatPrice($item['price']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <a href="<?php echo getBaseUrl(); ?>/admin/dashboard.php" class="btn btn-secondary mt-3">
        العودة للوحة التحكم
    </a>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
