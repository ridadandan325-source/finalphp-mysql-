<?php
class Order {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($customerData, $items) {
        try {
            $this->db->beginTransaction();

            $userId = isset($customerData['user_id']) ? $customerData['user_id'] : null;
            $paymentMethod = isset($customerData['payment_method']) ? $customerData['payment_method'] : 'cash_on_delivery';
            $paymentStatus = isset($customerData['payment_status']) ? $customerData['payment_status'] : 'pending';
            $transactionId = isset($customerData['transaction_id']) ? $customerData['transaction_id'] : null;
            
            $stmt = $this->db->prepare("INSERT INTO orders (user_id, customer_name, phone, address, city, total, status, payment_method, payment_status, transaction_id) 
                                        VALUES (?, ?, ?, ?, ?, ?, 'pending', ?, ?, ?)");
            $stmt->execute([
                $userId,
                $customerData['name'],
                $customerData['phone'],
                $customerData['address'],
                $customerData['city'],
                $customerData['total'],
                $paymentMethod,
                $paymentStatus,
                $transactionId
            ]);

            $orderId = $this->db->lastInsertId();

            $stmt = $this->db->prepare("INSERT INTO order_items (order_id, product_id, variant_id, quantity, price) 
                                        VALUES (?, ?, ?, ?, ?)");
            
            foreach ($items as $item) {
                $stmt->execute([
                    $orderId,
                    $item['product_id'],
                    $item['variant_id'] ?? null,
                    $item['quantity'],
                    $item['price']
                ]);
            }

            $this->db->commit();
            return $orderId;
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Order creation failed: " . $e->getMessage());
            return false;
        }
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getItems($orderId) {
        $stmt = $this->db->prepare("SELECT oi.*, p.name as product_name, p.slug as product_slug, 
                                    pv.size, pv.color 
                                    FROM order_items oi 
                                    JOIN products p ON oi.product_id = p.id 
                                    LEFT JOIN product_variants pv ON oi.variant_id = pv.id 
                                    WHERE oi.order_id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public function getAll($limit = null, $offset = 0) {
        $sql = "SELECT o.*, u.username, u.email as user_email 
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                ORDER BY o.created_at DESC";
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$limit, $offset]);
        } else {
            $stmt = $this->db->query($sql);
        }
        return $stmt->fetchAll();
    }

    public function updateStatus($orderId, $status) {
        $stmt = $this->db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $orderId]);
    }

    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM orders");
        $result = $stmt->fetch();
        return $result['count'];
    }

    public function getByStatus($status) {
        $stmt = $this->db->prepare("SELECT o.*, u.username, u.email as user_email 
                                    FROM orders o 
                                    LEFT JOIN users u ON o.user_id = u.id 
                                    WHERE o.status = ? 
                                    ORDER BY o.created_at DESC");
        $stmt->execute([$status]);
        return $stmt->fetchAll();
    }

    public function getByUserId($userId) {
        $stmt = $this->db->prepare("SELECT o.*, u.username, u.email as user_email 
                                    FROM orders o 
                                    LEFT JOIN users u ON o.user_id = u.id 
                                    WHERE o.user_id = ? 
                                    ORDER BY o.created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}

