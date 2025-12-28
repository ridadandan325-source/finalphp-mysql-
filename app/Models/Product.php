<?php
class Product {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll($limit = null, $offset = 0) {
        $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                ORDER BY p.created_at DESC";
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$limit, $offset]);
        } else {
            $stmt = $this->db->query($sql);
        }
        return $stmt->fetchAll();
    }

    public function getBySlug($slug) {
        $stmt = $this->db->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug 
                                    FROM products p 
                                    JOIN categories c ON p.category_id = c.id 
                                    WHERE p.slug = ?");
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug 
                                    FROM products p 
                                    JOIN categories c ON p.category_id = c.id 
                                    WHERE p.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByCategory($categoryId, $limit = null, $offset = 0) {
        $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                WHERE p.category_id = ? 
                ORDER BY p.created_at DESC";
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$categoryId, $limit, $offset]);
        } else {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$categoryId]);
        }
        return $stmt->fetchAll();
    }

    public function getByCategorySlug($slug, $limit = null, $offset = 0) {
        $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                WHERE c.slug = ? 
                ORDER BY p.created_at DESC";
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$slug, $limit, $offset]);
        } else {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$slug]);
        }
        return $stmt->fetchAll();
    }

    public function search($query, $limit = null, $offset = 0) {
        $searchTerm = "%{$query}%";
        $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                WHERE p.name LIKE ? OR p.brand LIKE ? OR p.short_desc LIKE ? 
                ORDER BY p.created_at DESC";
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $limit, $offset]);
        } else {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        }
        return $stmt->fetchAll();
    }

    public function getNewArrivals($limit = 8) {
        $stmt = $this->db->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug 
                                    FROM products p 
                                    JOIN categories c ON p.category_id = c.id 
                                    ORDER BY p.created_at DESC 
                                    LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getBestSellers($limit = 8) {
        $stmt = $this->db->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug, 
                                    COALESCE(SUM(oi.quantity), 0) as total_sold
                                    FROM products p 
                                    JOIN categories c ON p.category_id = c.id 
                                    LEFT JOIN order_items oi ON p.id = oi.product_id 
                                    GROUP BY p.id 
                                    ORDER BY total_sold DESC, p.rating DESC 
                                    LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getImages($productId) {
        $stmt = $this->db->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_main DESC, id ASC");
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }

    public function getVariants($productId) {
        $stmt = $this->db->prepare("SELECT * FROM product_variants WHERE product_id = ? AND stock > 0 ORDER BY size, color");
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }

    public function getVariantById($variantId) {
        $stmt = $this->db->prepare("SELECT * FROM product_variants WHERE id = ?");
        $stmt->execute([$variantId]);
        return $stmt->fetch();
    }

    public function getReviews($productId) {
        $stmt = $this->db->prepare("SELECT * FROM reviews WHERE product_id = ? ORDER BY created_at DESC");
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }

    public function getAverageRating($productId) {
        $stmt = $this->db->prepare("SELECT AVG(stars) as avg_rating, COUNT(*) as review_count FROM reviews WHERE product_id = ?");
        $stmt->execute([$productId]);
        return $stmt->fetch();
    }

    public function create($data) {
        try {
            // إنشاء SKU تلقائياً إذا لم يتم توفيره
            if (empty($data['sku'])) {
                $data['sku'] = 'SKU-' . strtoupper(substr($data['name'], 0, 3)) . '-' . time() . '-' . rand(1000, 9999);
            }
            
            // التحقق من أن SKU فريد
            $stmt = $this->db->prepare("SELECT id FROM products WHERE sku = ?");
            $stmt->execute([$data['sku']]);
            if ($stmt->fetch()) {
                // إذا كان SKU موجود، إنشاء واحد جديد
                $data['sku'] = 'SKU-' . strtoupper(substr($data['name'], 0, 3)) . '-' . time() . '-' . rand(10000, 99999);
            }
            
            // التحقق من أن slug فريد
            $originalSlug = $data['slug'];
            $counter = 1;
            while (true) {
                $stmt = $this->db->prepare("SELECT id FROM products WHERE slug = ?");
                $stmt->execute([$data['slug']]);
                if (!$stmt->fetch()) {
                    break; // Slug فريد
                }
                $data['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
            
            $stmt = $this->db->prepare("INSERT INTO products 
                (category_id, name, slug, price, old_price, short_desc, full_desc, material, brand, gender, stock, rating, sku) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $data['category_id'],
                $data['name'],
                $data['slug'],
                $data['price'],
                $data['old_price'] ?? null,
                $data['short_desc'] ?? ($data['description'] ?? ''),
                $data['full_desc'] ?? ($data['description'] ?? ''),
                $data['material'] ?? null,
                $data['brand'] ?? null,
                $data['gender'] ?? 'Unisex',
                $data['stock'] ?? 0,
                $data['rating'] ?? 5.0,
                $data['sku']
            ]);
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            error_log("Product creation failed: " . $e->getMessage());
            // إرجاع رسالة الخطأ بدلاً من false فقط
            throw new Exception("خطأ في قاعدة البيانات: " . $e->getMessage());
        }
    }

    public function update($id, $data) {
        $fields = [];
        $values = [];
        
        $allowedFields = ['category_id', 'name', 'slug', 'price', 'old_price', 'short_desc', 'full_desc', 'material', 'brand', 'gender', 'stock', 'sku', 'rating'];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $values[] = $id;
        $sql = "UPDATE products SET " . implode(", ", $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function updateStock($id, $stock) {
        $stmt = $this->db->prepare("UPDATE products SET stock = ? WHERE id = ?");
        return $stmt->execute([$stock, $id]);
    }

    public function updateVariantStock($variantId, $stock) {
        $stmt = $this->db->prepare("UPDATE product_variants SET stock = ? WHERE id = ?");
        return $stmt->execute([$stock, $variantId]);
    }

    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM products");
        $result = $stmt->fetch();
        return $result['count'];
    }

    public function deleteImage($imageId) {
        try {
            $stmt = $this->db->prepare("DELETE FROM product_images WHERE id = ?");
            return $stmt->execute([$imageId]);
        } catch (PDOException $e) {
            error_log("Error deleting image: " . $e->getMessage());
            return false;
        }
    }
}

