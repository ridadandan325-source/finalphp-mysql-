<?php
$pageTitle = 'إضافة منتج جديد';
require_once __DIR__ . '/../includes/header.php';

requireLogin();
requireAdmin();

require_once __DIR__ . '/../../app/Models/Category.php';
require_once __DIR__ . '/../../app/Models/Product.php';

$categoryModel = new Category();
$categories = $categoryModel->getAll();

$selectedCategoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productModel = new Product();
    
    // التحقق من وجود البيانات الأساسية
    if (empty($_POST['name']) || empty($_POST['category_id']) || empty($_POST['price'])) {
        $error = 'يرجى ملء جميع الحقول المطلوبة (اسم المنتج، القسم، السعر)';
    } else {
        // إنشاء SKU تلقائياً إذا لم يتم توفيره
        $sku = !empty($_POST['sku']) ? sanitize($_POST['sku']) : '';
        
        // إنشاء slug تلقائياً إذا لم يتم توفيره
        $slug = !empty($_POST['slug']) ? sanitize($_POST['slug']) : generateSlug($_POST['name']);
        // إذا كان slug فارغاً (مثل الأسماء العربية)، استخدم timestamp
        if (empty($slug)) {
            $slug = 'product-' . time() . '-' . rand(1000, 9999);
        }
        
        $data = [
            'name' => sanitize($_POST['name']),
            'slug' => $slug,
            'short_desc' => sanitize($_POST['short_desc'] ?? ''),
            'full_desc' => sanitize($_POST['full_desc'] ?? ($_POST['short_desc'] ?? '')),
            'price' => floatval($_POST['price']),
            'old_price' => !empty($_POST['old_price']) && $_POST['old_price'] > 0 ? floatval($_POST['old_price']) : null,
            'category_id' => (int)$_POST['category_id'],
            'stock' => (int)($_POST['stock'] ?? 0),
            'brand' => !empty($_POST['brand']) ? sanitize($_POST['brand']) : null,
            'material' => !empty($_POST['material']) ? sanitize($_POST['material']) : null,
            'gender' => sanitize($_POST['gender'] ?? 'Unisex'),
            'rating' => floatval($_POST['rating'] ?? 5.0),
            'sku' => $sku
        ];
        
        // التحقق من صحة البيانات
        if (empty($data['name'])) {
            $error = 'اسم المنتج مطلوب';
        } elseif (empty($data['category_id'])) {
            $error = 'يجب اختيار القسم';
        } elseif (empty($data['price']) || $data['price'] <= 0) {
            $error = 'السعر يجب أن يكون أكبر من صفر';
        } else {
            try {
                $productId = $productModel->create($data);
                
                if ($productId) {
                    // معالجة رفع الصور
                    if (!empty($_FILES['product_images']['name'][0])) {
                        $uploadDir = __DIR__ . '/../assets/images/products/';
                        
                        // إنشاء المجلد إذا لم يكن موجوداً
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0755, true);
                        }
                        
                        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                        $uploadedCount = 0;
                        
                        foreach ($_FILES['product_images']['tmp_name'] as $key => $tmpName) {
                            if (!empty($tmpName) && is_uploaded_file($tmpName)) {
                                $fileType = $_FILES['product_images']['type'][$key];
                                $fileSize = $_FILES['product_images']['size'][$key];
                                
                                // التحقق من نوع الملف
                                if (in_array($fileType, $allowedTypes) && $fileSize <= 5242880) { // 5MB max
                                    $extension = pathinfo($_FILES['product_images']['name'][$key], PATHINFO_EXTENSION);
                                    $fileName = 'product_' . $productId . '_' . time() . '_' . $key . '.' . $extension;
                                    $filePath = $uploadDir . $fileName;
                                    
                                    if (move_uploaded_file($tmpName, $filePath)) {
                                        // حفظ مسار الصورة في قاعدة البيانات
                                        $imageUrl = getBaseUrl() . '/assets/images/products/' . $fileName;
                                        $db = Database::getInstance()->getConnection();
                                        $stmt = $db->prepare("INSERT INTO product_images (product_id, image_url, is_main) VALUES (?, ?, ?)");
                                        $stmt->execute([$productId, $imageUrl, $uploadedCount == 0 ? 1 : 0]);
                                        $uploadedCount++;
                                    }
                                }
                            }
                        }
                    }
                    
                    $_SESSION['success_message'] = 'تم إضافة المنتج بنجاح';
                    redirect(getBaseUrl() . '/admin/categories_products.php?category_id=' . $data['category_id']);
                } else {
                    $error = 'حدث خطأ أثناء إضافة المنتج. تحقق من البيانات المدخلة.';
                }
            } catch (Exception $e) {
                $errorMessage = $e->getMessage();
                
                // تحسين رسالة الخطأ للمستخدم
                if (strpos($errorMessage, 'Duplicate entry') !== false) {
                    if (strpos($errorMessage, 'slug') !== false) {
                        $error = 'الرابط (Slug) مستخدم بالفعل. يرجى اختيار رابط آخر.';
                    } elseif (strpos($errorMessage, 'sku') !== false) {
                        $error = 'رمز المنتج (SKU) مستخدم بالفعل. يرجى اختيار رمز آخر.';
                    } else {
                        $error = 'هذا المنتج موجود بالفعل في قاعدة البيانات.';
                    }
                } elseif (strpos($errorMessage, 'foreign key constraint') !== false) {
                    $error = 'القسم المحدد غير موجود. يرجى اختيار قسم صحيح.';
                } elseif (strpos($errorMessage, 'NOT NULL') !== false) {
                    $error = 'يرجى ملء جميع الحقول المطلوبة.';
                } else {
                    $error = 'حدث خطأ أثناء إضافة المنتج: ' . $errorMessage;
                }
                
                // في بيئة التطوير، عرض تفاصيل أكثر
                if (defined('DEBUG') && DEBUG) {
                    $error .= '<br><br><small class="text-muted" style="font-size: 0.85rem;"><strong>تفاصيل تقنية:</strong><br>' . htmlspecialchars($e->getMessage()) . '</small>';
                }
            }
        }
    }
}
?>

<div class="admin-banner bg-gradient text-white py-4 mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container-fluid">
        <h2 class="mb-0">
            <i class="bi bi-plus-circle"></i> إضافة منتج جديد
        </h2>
        <p class="mb-0 opacity-75">أضف منتجاً جديداً إلى المتجر</p>
    </div>
</div>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="border-right: 5px solid #dc3545;">
                    <div class="d-flex align-items-start">
                        <i class="bi bi-exclamation-triangle-fill fs-4 me-3 mt-1"></i>
                        <div>
                            <h5 class="alert-heading mb-2">حدث خطأ!</h5>
                            <p class="mb-0"><?php echo htmlspecialchars($error); ?></p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="row g-4">
                        <!-- المعلومات الأساسية -->
                        <div class="col-12">
                            <h5 class="border-bottom pb-2 mb-3"><i class="bi bi-info-circle text-primary"></i> المعلومات الأساسية</h5>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">اسم المنتج *</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">الرابط (Slug)</label>
                            <input type="text" name="slug" class="form-control" placeholder="سيتم إنشاؤه تلقائياً">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">القسم *</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">اختر القسم</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                            <?php echo $selectedCategoryId == $category['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">العلامة التجارية</label>
                            <input type="text" name="brand" class="form-control" placeholder="مثال: Nike, Adidas...">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">الوصف القصير</label>
                            <textarea name="short_desc" class="form-control" rows="3" placeholder="وصف مختصر للمنتج..."></textarea>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">الوصف الكامل</label>
                            <textarea name="full_desc" class="form-control" rows="3" placeholder="وصف تفصيلي للمنتج..."></textarea>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">المادة</label>
                            <input type="text" name="material" class="form-control" placeholder="مثال: جلد، قماش...">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">النوع</label>
                            <select name="gender" class="form-select">
                                <option value="Unisex">Unisex</option>
                                <option value="Men">رجالي</option>
                                <option value="Women">نسائي</option>
                                <option value="Kids">أطفال</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">رمز المنتج (SKU)</label>
                            <input type="text" name="sku" class="form-control" placeholder="سيتم إنشاؤه تلقائياً">
                            <small class="text-muted">اتركه فارغاً ليتم إنشاؤه تلقائياً</small>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">السعر القديم (للخصم)</label>
                            <input type="number" name="old_price" class="form-control" step="0.01" min="0" placeholder="اختياري">
                        </div>
                        
                        <!-- السعر والمخزون -->
                        <div class="col-12">
                            <h5 class="border-bottom pb-2 mb-3 mt-2"><i class="bi bi-currency-dollar text-success"></i> السعر والمخزون</h5>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label fw-bold">السعر (₪) *</label>
                            <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label fw-bold">المخزون *</label>
                            <input type="number" name="stock" class="form-control" min="0" value="0" required>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label fw-bold">التقييم</label>
                            <input type="number" name="rating" class="form-control" step="0.1" min="0" max="5" value="5.0">
                        </div>
                        
                        <!-- الصور -->
                        <div class="col-12">
                            <h5 class="border-bottom pb-2 mb-3 mt-2"><i class="bi bi-images text-info"></i> الصور</h5>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-bold">
                                <i class="bi bi-images text-primary"></i> رفع صور المنتج
                            </label>
                            <input type="file" name="product_images[]" class="form-control form-control-lg" accept="image/*" multiple>
                            <small class="text-muted d-block mt-2">
                                <i class="bi bi-info-circle"></i> يمكنك اختيار عدة صور (الحد الأقصى 5MB لكل صورة)
                            </small>
                            <div id="image-preview" class="mt-3 row g-2"></div>
                        </div>
                        
                    </div>
                </div>
                
                <div class="card-footer bg-white d-flex justify-content-between">
                    <a href="categories_products.php<?php echo $selectedCategoryId ? '?category_id=' . $selectedCategoryId : ''; ?>" 
                       class="btn btn-secondary">
                        <i class="bi bi-arrow-right"></i> إلغاء
                    </a>
                    <button type="submit" class="btn btn-primary px-5">
                        <i class="bi bi-check-circle"></i> إضافة المنتج
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// معاينة الصور قبل الرفع
document.querySelector('input[name="product_images[]"]').addEventListener('change', function(e) {
    const preview = document.getElementById('image-preview');
    preview.innerHTML = '';
    
    const files = e.target.files;
    if (files.length > 0) {
        Array.from(files).forEach((file, index) => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const col = document.createElement('div');
                    col.className = 'col-md-3';
                    col.innerHTML = `
                        <div class="card border-0 shadow-sm">
                            <img src="${e.target.result}" class="card-img-top" style="height: 150px; object-fit: cover;">
                            <div class="card-body p-2 text-center">
                                <small class="text-muted">صورة ${index + 1}</small>
                            </div>
                        </div>
                    `;
                    preview.appendChild(col);
                };
                reader.readAsDataURL(file);
            }
        });
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


