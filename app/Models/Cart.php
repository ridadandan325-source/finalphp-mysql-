<?php
class Cart {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    private function getSessionId() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return session_id();
    }
    
    private function getUserId() {
        return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    }
    
    public function addItem($productId, $quantity = 1, $variantId = null, $price) {
        $sessionId = $this->getSessionId();
        $userId = $this->getUserId();
        
        // التحقق إذا كان المنتج موجود في السلة
        $stmt = $this->db->prepare("SELECT id, quantity FROM cart_items WHERE session_id = ? AND product_id = ? AND (variant_id = ? OR (variant_id IS NULL AND ? IS NULL))");
        $stmt->execute([$sessionId, $productId, $variantId, $variantId]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // تحديث الكمية
            $newQuantity = $existing['quantity'] + $quantity;
            $stmt = $this->db->prepare("UPDATE cart_items SET quantity = ?, updated_at = NOW() WHERE id = ?");
            return $stmt->execute([$newQuantity, $existing['id']]);
        } else {
            // إضافة جديدة
            $stmt = $this->db->prepare("INSERT INTO cart_items (user_id, session_id, product_id, variant_id, quantity, price) VALUES (?, ?, ?, ?, ?, ?)");
            return $stmt->execute([$userId, $sessionId, $productId, $variantId, $quantity, $price]);
        }
    }
    
    public function getItems() {
        $sessionId = $this->getSessionId();
        $stmt = $this->db->prepare("SELECT * FROM cart_items WHERE session_id = ? ORDER BY created_at DESC");
        $stmt->execute([$sessionId]);
        return $stmt->fetchAll();
    }
    
    public function updateQuantity($cartItemId, $quantity) {
        if ($quantity <= 0) {
            return $this->removeItem($cartItemId);
        }
        $stmt = $this->db->prepare("UPDATE cart_items SET quantity = ?, updated_at = NOW() WHERE id = ?");
        return $stmt->execute([$quantity, $cartItemId]);
    }
    
    public function removeItem($cartItemId) {
        $stmt = $this->db->prepare("DELETE FROM cart_items WHERE id = ?");
        return $stmt->execute([$cartItemId]);
    }
    
    public function getCount() {
        $sessionId = $this->getSessionId();
        $stmt = $this->db->prepare("SELECT SUM(quantity) as total FROM cart_items WHERE session_id = ?");
        $stmt->execute([$sessionId]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    
    public function getTotal() {
        $sessionId = $this->getSessionId();
        $stmt = $this->db->prepare("SELECT SUM(price * quantity) as total FROM cart_items WHERE session_id = ?");
        $stmt->execute([$sessionId]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    
    public function clear() {
        $sessionId = $this->getSessionId();
        $stmt = $this->db->prepare("DELETE FROM cart_items WHERE session_id = ?");
        return $stmt->execute([$sessionId]);
    }
}
?>






