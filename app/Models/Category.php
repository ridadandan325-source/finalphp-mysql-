<?php
class Category {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    public function getBySlug($slug) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE slug = ?");
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getFeatured($limit = 6) {
        $stmt = $this->db->prepare("SELECT c.*, COUNT(p.id) as product_count 
                                    FROM categories c 
                                    LEFT JOIN products p ON c.id = p.category_id 
                                    GROUP BY c.id 
                                    HAVING product_count > 0 
                                    ORDER BY product_count DESC 
                                    LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function create($name, $slug) {
        try {
            $stmt = $this->db->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
            return $stmt->execute([$name, $slug]);
        } catch (PDOException $e) {
            error_log("Error creating category: " . $e->getMessage());
            return false;
        }
    }

    public function update($id, $name, $slug) {
        try {
            $stmt = $this->db->prepare("UPDATE categories SET name = ?, slug = ? WHERE id = ?");
            return $stmt->execute([$name, $slug, $id]);
        } catch (PDOException $e) {
            error_log("Error updating category: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        try {
            // سيتم حذف المنتجات تلقائياً بسبب ON DELETE CASCADE
            $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Error deleting category: " . $e->getMessage());
            return false;
        }
    }
}

