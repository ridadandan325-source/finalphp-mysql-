<?php
$pageTitle = 'تم الطلب بنجاح';
require_once __DIR__ . '/includes/header.php';

$orderModel = new Order();
$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($orderId <= 0) {
    redirect(getBaseUrl() . '/');
}

$order = $orderModel->getById($orderId);

if (!$order) {
    redirect(getBaseUrl() . '/');
}

$orderItems = $orderModel->getItems($orderId);
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card text-center">
                <div class="card-body py-5">
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                    </div>
                    <h2 class="mb-3">تم إتمام الطلب بنجاح!</h2>
                    <p class="lead text-muted mb-4">شكراً لك على الشراء. تم استلام طلبك وجاري معالجته.</p>
                    
                    <div class="alert alert-info text-start">
                        <h5>تفاصيل الطلب</h5>
                        <p class="mb-1"><strong>رقم الطلب:</strong> #<?php echo $order['id']; ?></p>
                        <p class="mb-1"><strong>اسم العميل:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                        <p class="mb-1"><strong>الهاتف:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                        <p class="mb-1"><strong>العنوان:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
                        <p class="mb-1"><strong>المدينة:</strong> <?php echo htmlspecialchars($order['city']); ?></p>
                        <p class="mb-1"><strong>المبلغ الإجمالي:</strong> <?php echo formatPrice($order['total']); ?></p>
                        <p class="mb-0"><strong>تاريخ الطلب:</strong> <?php echo date('Y/m/d H:i', strtotime($order['created_at'])); ?></p>
                    </div>
                    
                    <h5 class="mt-4 mb-3">عناصر الطلب</h5>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>المنتج</th>
                                    <th>المقاس/اللون</th>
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
                            <tfoot>
                                <tr>
                                    <th colspan="3">المجموع</th>
                                    <th><?php echo formatPrice($order['total']); ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        <a href="<?php echo getBaseUrl(); ?>/" class="btn btn-primary btn-lg">متابعة التسوق</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
