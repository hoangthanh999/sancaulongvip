<?php
class Category {
    private $db;
    
    public function __construct() {
        $database = new Database(); // ✅ Không dùng getInstance()
        $this->db = $database->getConnection();
    }
    
    // Lấy danh mục sản phẩm
    public function getProductCategories() {
        $sql = "SELECT c.*, COUNT(p.id) as product_count
                FROM categories c
                LEFT JOIN products p ON c.id = p.category_id AND p.status = 'ACTIVE'
                WHERE c.status = 'ACTIVE'
                AND c.id IN (1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17)
                GROUP BY c.id
                ORDER BY c.id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Lấy danh mục dịch vụ
    public function getServiceCategories() {
        $sql = "SELECT * FROM categories 
                WHERE status = 'ACTIVE'
                AND id > 17
                ORDER BY id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Lấy chi tiết danh mục
    public function getById($id) {
        $sql = "SELECT * FROM categories WHERE id = ? AND status = 'ACTIVE'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
