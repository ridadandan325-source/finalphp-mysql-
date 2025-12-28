<?php
$pageTitle = 'إدارة الأقسام والمنتجات';
require_once __DIR__ . '/../includes/header.php';

requireLogin();
requireAdmin();

require_once __DIR__ . '/../../app/Models/Category.php';
require_once __DIR__ . '/../../app/Models/Product.php';

$categoryModel = new Category();
$productModel = new Product();

// الحصول على القسم المختار
$selectedCategoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
$categories = $categoryModel->getAll();
$selectedCategory = null;
$categoryProducts = [];

if ($selectedCategoryId > 0) {
    foreach ($categories as $cat) {
        if ($cat['id'] == $selectedCategoryId) {
            $selectedCategory = $cat;
            $categoryProducts = $productModel->getByCategory($selectedCategoryId);
            break;
        }
    }
}
?>

<!-- Banner -->
<div class="admin-banner bg-gradient text-white py-4 mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container-fluid">
        <h2 class="mb-0">
            <i class="bi bi-grid-3x3-gap"></i> إدارة الأقسام والمنتجات
        </h2>
        <p class="mb-0 opacity-75">إدارة كاملة للأقسام ومنتجاتها</p>
    </div>
</div>

<div class="container-fluid">
    <div class="row g-4">
        <!-- قائمة الأقسام -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-folder"></i> الأقسام</h5>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                        <i class="bi bi-plus"></i>
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <?php foreach ($categories as $category): 
                            $catProducts = $productModel->getByCategory($category['id']);
                            $productCount = count($catProducts);
                        ?>
                            <a href="?category_id=<?php echo $category['id']; ?>" 
                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo $selectedCategoryId == $category['id'] ? 'active' : ''; ?>">
                                <div>
                                    <i class="bi bi-tag"></i>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </div>
                                <div>
                                    <span class="badge bg-primary rounded-pill"><?php echo $productCount; ?></span>
                                    <button class="btn btn-sm btn-outline-warning ms-2" 
                                            onclick="editCategory(<?php echo $category['id']; ?>, '<?php echo addslashes($category['name']); ?>', '<?php echo addslashes($category['slug']); ?>'); event.preventDefault();">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- المنتجات -->
        <div class="col-lg-9">
            <?php if ($selectedCategory): ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0">
                                <i class="bi bi-box-seam text-primary"></i>
                                منتجات قسم: <?php echo htmlspecialchars($selectedCategory['name']); ?>
                            </h5>
                            <small class="text-muted"><?php echo count($categoryProducts); ?> منتج</small>
                        </div>
                        <div>
                            <a href="product_add.php?category_id=<?php echo $selectedCategory['id']; ?>" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i> إضافة منتج جديد
                            </a>
                            <button class="btn btn-danger" onclick="deleteCategory(<?php echo $selectedCategory['id']; ?>)">
                                <i class="bi bi-trash"></i> حذف القسم
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($categoryProducts)): ?>
                            <div class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted mt-3">لا توجد منتجات في هذا القسم</p>
                                <a href="product_add.php?category_id=<?php echo $selectedCategory['id']; ?>" class="btn btn-primary">
                                    <i class="bi bi-plus"></i> إضافة منتج
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>الرقم</th>
                                            <th>صورة</th>
                                            <th>اسم المنتج</th>
                                            <th>السعر</th>
                                            <th>المخزون</th>
                                            <th>التقييم</th>
                                            <th class="text-center">الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($categoryProducts as $product): 
                                            $images = $productModel->getImages($product['id']);
                                            $mainImage = !empty($images) ? $images[0]['image_url'] : 'assets/images/placeholder.jpg';
                                        ?>
                                            <tr>
                                                <td class="fw-bold">#<?php echo $product['id']; ?></td>
                                                <td>
                                                    <img src="<?php echo getImageUrl($mainImage); ?>" 
                                                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                                         class="rounded"
                                                         style="width: 50px; height: 50px; object-fit: cover;">
                                                </td>
                                                <td>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($product['name']); ?></div>
                                                    <small class="text-muted"><?php echo htmlspecialchars($product['brand'] ?? ''); ?></small>
                                                </td>
                                                <td class="fw-bold text-success"><?php echo formatPrice($product['price']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $product['stock'] > 10 ? 'success' : ($product['stock'] > 0 ? 'warning' : 'danger'); ?>">
                                                        <?php echo $product['stock']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="text-warning">
                                                        <i class="bi bi-star-fill"></i> <?php echo number_format($product['rating'], 1); ?>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="<?php echo getBaseUrl(); ?>/product.php?slug=<?php echo $product['slug']; ?>" 
                                                           class="btn btn-outline-info" target="_blank" title="معاينة">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="product_edit.php?id=<?php echo $product['id']; ?>" 
                                                           class="btn btn-outline-warning" title="تعديل">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <button onclick="deleteProduct(<?php echo $product['id']; ?>)" 
                                                                class="btn btn-outline-danger" title="حذف">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-folder2-open fs-1 text-muted"></i>
                    <h4 class="mt-3">اختر قسماً لعرض منتجاته</h4>
                    <p class="text-muted">اضغط على أي قسم من القائمة اليمنى</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal إضافة قسم -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="category_add.php">
                <div class="modal-header">
                    <h5 class="modal-title">إضافة قسم جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">اسم القسم *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الرابط (Slug)</label>
                        <input type="text" name="slug" class="form-control" placeholder="سيتم إنشاؤه تلقائياً">
                        <small class="text-muted">اترك فارغاً للإنشاء التلقائي</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">إضافة</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal تعديل قسم -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="category_edit.php">
                <input type="hidden" name="id" id="edit_category_id">
                <div class="modal-header">
                    <h5 class="modal-title">تعديل القسم</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">اسم القسم *</label>
                        <input type="text" name="name" id="edit_category_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الرابط (Slug) *</label>
                        <input type="text" name="slug" id="edit_category_slug" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editCategory(id, name, slug) {
    document.getElementById('edit_category_id').value = id;
    document.getElementById('edit_category_name').value = name;
    document.getElementById('edit_category_slug').value = slug;
    new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
}

function deleteCategory(id) {
    if (confirm('هل أنت متأكد من حذف هذا القسم؟ سيتم حذف جميع المنتجات المرتبطة به!')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'category_delete.php';
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'id';
        input.value = id;
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
}

function deleteProduct(id) {
    if (confirm('هل أنت متأكد من حذف هذا المنتج؟')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'product_delete.php';
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'product_id';
        input.value = id;
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>






