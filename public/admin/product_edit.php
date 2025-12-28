<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../app/config.php';
require_once __DIR__ . '/../../app/Database.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
require_once __DIR__ . '/../../app/Models/Category.php';
require_once __DIR__ . '/../../app/Models/Product.php';

// التحقق من تسجيل الدخول والصلاحيات
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: " . BASE_URL . '/login.php');
    exit();
}

$productModel = new Product();
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// معالجة POST قبل تحميل header
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => sanitize($_POST['name']),
        'slug' => sanitize($_POST['slug']),
        'description' => sanitize($_POST['description']),
        'price' => floatval($_POST['price']),
        'category_id' => (int)$_POST['category_id'],
        'stock' => (int)$_POST['stock'],
        'brand' => sanitize($_POST['brand']),
        'rating' => floatval($_POST['rating']),
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'is_new' => isset($_POST['is_new']) ? 1 : 0,
        'is_best_seller' => isset($_POST['is_best_seller']) ? 1 : 0
    ];
    
    if ($productModel->update($productId, $data)) {
        // تحديث الصور
        if (isset($_POST['delete_images']) && is_array($_POST['delete_images'])) {
            foreach ($_POST['delete_images'] as $imageId) {
                $productModel->deleteImage($imageId);
            }
        }
        
        // إضافة صور جديدة (رفع ملفات)
        if (!empty($_FILES['new_product_images']['name'][0])) {
            $uploadDir = __DIR__ . '/../assets/images/products/';
            
            // إنشاء المجلد إذا لم يكن موجوداً
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $db = Database::getInstance()->getConnection();
            
            foreach ($_FILES['new_product_images']['tmp_name'] as $key => $tmpName) {
                if (!empty($tmpName) && is_uploaded_file($tmpName)) {
                    $fileType = $_FILES['new_product_images']['type'][$key];
                    $fileSize = $_FILES['new_product_images']['size'][$key];
                    
                    if (in_array($fileType, $allowedTypes) && $fileSize <= 5242880) {
                        $extension = pathinfo($_FILES['new_product_images']['name'][$key], PATHINFO_EXTENSION);
                        $fileName = 'product_' . $productId . '_' . time() . '_' . $key . '.' . $extension;
                        $filePath = $uploadDir . $fileName;
                        
                        if (move_uploaded_file($tmpName, $filePath)) {
                            $imageUrl = getBaseUrl() . '/assets/images/products/' . $fileName;
                            $stmt = $db->prepare("INSERT INTO product_images (product_id, image_url, is_main) VALUES (?, ?, 0)");
                            $stmt->execute([$productId, $imageUrl]);
                        }
                    }
                }
            }
        }
        
        $_SESSION['success_message'] = 'تم تحديث المنتج بنجاح';
        header("Location: " . BASE_URL . '/admin/dashboard.php');
        exit();
    } else {
        $_SESSION['error_message'] = 'حدث خطأ أثناء تحديث المنتج';
        header("Location: " . BASE_URL . '/admin/dashboard.php');
        exit();
    }
}

// إذا لم يكن POST، نكمل تحميل الصفحة
$product = $productModel->getById($productId);

if (!$product) {
    $_SESSION['error_message'] = 'المنتج غير موجود';
    header("Location: " . BASE_URL . '/admin/dashboard.php');
    exit();
}

$categoryModel = new Category();
$categories = $categoryModel->getAll();
$images = $productModel->getImages($productId);

$pageTitle = 'تعديل المنتج';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-banner bg-gradient text-white py-4 mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container-fluid">
        <h2 class="mb-0">
            <i class="bi bi-pencil-square"></i> تعديل المنتج
        </h2>
        <p class="mb-0 opacity-75">تحديث معلومات المنتج</p>
    </div>
</div>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <form method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="row g-4">
                        <!-- المعلومات الأساسية -->
                        <div class="col-12">
                            <h5 class="border-bottom pb-2 mb-3"><i class="bi bi-info-circle text-primary"></i> المعلومات الأساسية</h5>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">اسم المنتج *</label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">الرابط (Slug) *</label>
                            <input type="text" name="slug" class="form-control" value="<?php echo htmlspecialchars($product['slug']); ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">القسم *</label>
                            <select name="category_id" class="form-select" required>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                            <?php echo $product['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">العلامة التجارية</label>
                            <input type="text" name="brand" class="form-control" value="<?php echo htmlspecialchars($product['brand'] ?? ''); ?>">
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-bold">الوصف</label>
                            <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>
                        </div>
                        
                        <!-- السعر والمخزون -->
                        <div class="col-12">
                            <h5 class="border-bottom pb-2 mb-3 mt-2"><i class="bi bi-currency-dollar text-success"></i> السعر والمخزون</h5>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label fw-bold">السعر (₪) *</label>
                            <input type="number" name="price" class="form-control" step="0.01" min="0" value="<?php echo $product['price']; ?>" required>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label fw-bold">المخزون *</label>
                            <input type="number" name="stock" class="form-control" min="0" value="<?php echo $product['stock']; ?>" required>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label fw-bold">التقييم</label>
                            <input type="number" name="rating" class="form-control" step="0.1" min="0" max="5" value="<?php echo $product['rating']; ?>">
                        </div>
                        
                        <!-- الصور الحالية -->
                        <div class="col-12">
                            <h5 class="border-bottom pb-2 mb-3 mt-2"><i class="bi bi-images text-info"></i> الصور الحالية</h5>
                        </div>
                        
                        <?php if (!empty($images)): ?>
                            <div class="col-12">
                                <div class="row g-3">
                                    <?php foreach ($images as $image): ?>
                                        <div class="col-md-3">
                                            <div class="card">
                                                <img src="<?php echo getImageUrl($image['image_url']); ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                                                <div class="card-body p-2">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="delete_images[]" value="<?php echo $image['id']; ?>" id="img_<?php echo $image['id']; ?>">
                                                        <label class="form-check-label text-danger" for="img_<?php echo $image['id']; ?>">
                                                            <small>حذف</small>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="col-12">
                                <div class="alert alert-info">لا توجد صور للمنتج</div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- إضافة صور جديدة -->
                        <div class="col-12">
                            <label class="form-label fw-bold">
                                <i class="bi bi-images text-primary"></i> إضافة صور جديدة
                            </label>
                            <input type="file" name="new_product_images[]" class="form-control form-control-lg" accept="image/*" multiple>
                            <small class="text-muted d-block mt-2">
                                <i class="bi bi-info-circle"></i> يمكنك اختيار عدة صور (الحد الأقصى 5MB لكل صورة)
                            </small>
                            <div id="new-image-preview" class="mt-3 row g-2"></div>
                        </div>
                        
                        <!-- خيارات إضافية -->
                        <div class="col-12">
                            <h5 class="border-bottom pb-2 mb-3 mt-2"><i class="bi bi-toggles text-warning"></i> خيارات إضافية</h5>
                        </div>
                        
                        <div class="col-12">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" <?php echo $product['is_featured'] ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold" for="is_featured">منتج مميز</label>
                            </div>
                            
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="is_new" id="is_new" <?php echo $product['is_new'] ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold" for="is_new">منتج جديد</label>
                            </div>
                            
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_best_seller" id="is_best_seller" <?php echo $product['is_best_seller'] ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold" for="is_best_seller">الأكثر مبيعاً</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-white d-flex justify-content-between">
                    <a href="<?php echo getBaseUrl(); ?>/admin/dashboard.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-right"></i> إلغاء
                    </a>
                    <button type="submit" class="btn btn-primary px-5">
                        <i class="bi bi-check-circle"></i> حفظ التغييرات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// معاينة الصور الجديدة قبل الرفع
document.querySelector('input[name="new_product_images[]"]')?.addEventListener('change', function(e) {
    const preview = document.getElementById('new-image-preview');
    if (preview) {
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
                                    <small class="text-muted">صورة جديدة ${index + 1}</small>
                                </div>
                            </div>
                        `;
                        preview.appendChild(col);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
