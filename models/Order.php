<?php
class Order {
    private $db;
    
    public function __construct() {
        $database = new Database(); // ✅ Không dùng getInstance()
        $this->db = $database->getConnection();
    }
    
    // ✅ Tạo đơn hàng - ĐÃ SỬA THÊM $paymentMethod và $notes
    public function create($userId, $items, $promotionCode = null, $paymentMethod = null, $notes = '') {
        try {
            $this->db->beginTransaction();
            
            // Tính tổng tiền
            $totalAmount = 0;
            foreach ($items as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
            }
            
            // Áp dụng khuyến mãi
            $discountAmount = 0;
            if ($promotionCode) {
                $sql = "CALL ApplyPromotion(?, ?, ?, @discount, @message)";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([$promotionCode, $userId, $totalAmount]);
                
                $result = $this->db->query("SELECT @discount as discount, @message as message")->fetch();
                $discountAmount = $result['discount'] ?? 0;
            }
            
            $finalAmount = $totalAmount - $discountAmount;
            
            // ✅ Tạo order với notes
            $sql = "INSERT INTO orders (user_id, status, total_amount, notes, created_by) 
                    VALUES (?, 'PENDING', ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId, $finalAmount, $notes, $userId]);
            
            $orderId = $this->db->lastInsertId();
            
            // Thêm order items
            $sql = "INSERT INTO order_items (order_id, item_id, item_type, quantity, price) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            
            foreach ($items as $item) {
                $stmt->execute([
                    $orderId,
                    $item['id'],
                    $item['type'],
                    $item['quantity'],
                    $item['price']
                ]);
                
                // ✅ Cập nhật stock nếu là PRODUCT
                if ($item['type'] === 'PRODUCT') {
                    $updateStock = $this->db->prepare(
                        "UPDATE products SET stock = stock - ? WHERE id = ?"
                    );
                    $updateStock->execute([$item['quantity'], $item['id']]);
                }
            }
            
            // ✅ Tạo payment record nếu có payment method
            if ($paymentMethod) {
                $paymentSql = "INSERT INTO payments (booking_id, method_id, amount, status, transaction_id) 
                              VALUES (?, ?, ?, 'PENDING', ?)";
                $paymentStmt = $this->db->prepare($paymentSql);
                $transactionId = 'ORD' . $orderId . '_' . time();
                $paymentStmt->execute([$orderId, $paymentMethod, $finalAmount, $transactionId]);
            }
            
            $this->db->commit();
            
            return [
                'success' => true,
                'order_id' => $orderId,
                'total_amount' => $finalAmount,
                'discount' => $discountAmount
            ];
            
        } catch (Exception $e) {
            $this->db->rollBack();
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    
    // Lấy đơn hàng của user
    public function getUserOrders($userId, $limit = 10, $offset = 0) {
        $sql = "SELECT o.*, 
                       COUNT(oi.id) as item_count,
                       GROUP_CONCAT(
                           CASE 
                               WHEN oi.item_type = 'PRODUCT' THEN p.name
                               WHEN oi.item_type = 'SERVICE' THEN s.name
                           END SEPARATOR ', '
                       ) as items
                FROM orders o
                LEFT JOIN order_items oi ON o.id = oi.order_id
                LEFT JOIN products p ON oi.item_id = p.id AND oi.item_type = 'PRODUCT'
                LEFT JOIN services s ON oi.item_id = s.id AND oi.item_type = 'SERVICE'
                WHERE o.user_id = ?
                GROUP BY o.id
                ORDER BY o.created_at DESC
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->bindValue(3, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Lấy chi tiết đơn hàng
    public function getById($orderId) {
        $sql = "SELECT o.*, u.name as user_name, u.email, u.phone
                FROM orders o
                JOIN users u ON o.user_id = u.id
                WHERE o.id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($order) {
            // Lấy items
            $sql = "SELECT oi.*,
                           CASE 
                               WHEN oi.item_type = 'PRODUCT' THEN p.name
                               WHEN oi.item_type = 'SERVICE' THEN s.name
                           END as item_name,
                           CASE 
                               WHEN oi.item_type = 'PRODUCT' THEN p.slug
                               WHEN oi.item_type = 'SERVICE' THEN s.slug
                           END as item_slug
                    FROM order_items oi
                    LEFT JOIN products p ON oi.item_id = p.id AND oi.item_type = 'PRODUCT'
                    LEFT JOIN services s ON oi.item_id = s.id AND oi.item_type = 'SERVICE'
                    WHERE oi.order_id = ?";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$orderId]);
            $order['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
        return $order;
    }
    
    // Cập nhật trạng thái
    public function updateStatus($orderId, $status) {
        $sql = "UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$status, $orderId]);
    }
    
    // Đếm tổng đơn hàng của user
    public function countUserOrders($userId) {
        $sql = "SELECT COUNT(*) as total FROM orders WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
}
