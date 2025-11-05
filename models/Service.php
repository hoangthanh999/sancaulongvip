<?php
class Service {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    // ✅ Lấy tất cả dịch vụ
    public function getAll() {
        $sql = "SELECT * FROM services 
                WHERE status = 'ACTIVE' 
                ORDER BY created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // ✅ Lấy dịch vụ theo loại
    public function getByType($type) {
        $sql = "SELECT * FROM services WHERE status = 'ACTIVE'";
        
        // Mapping type sang điều kiện SQL
        switch ($type) {
            case 'cang-vot':
                $sql .= " AND (name LIKE '%Căng Vợt%' OR name LIKE '%Bảo Dưỡng%')";
                break;
            case 'huan-luyen':
                $sql .= " AND name LIKE '%Huấn Luyện%'";
                break;
            case 'cho-thue':
                $sql .= " AND name LIKE '%Cho Thuê%'";
                break;
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // ✅ Lấy chi tiết dịch vụ
    public function getById($id) {
        $sql = "SELECT * FROM services WHERE id = ? AND status = 'ACTIVE'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // ✅ Lấy dịch vụ phổ biến
    public function getPopular($limit = 6) {
        $sql = "SELECT s.*, COALESCE(COUNT(oi.id), 0) as order_count
                FROM services s
                LEFT JOIN order_items oi ON s.id = oi.item_id AND oi.item_type = 'SERVICE'
                WHERE s.status = 'ACTIVE'
                GROUP BY s.id
                ORDER BY order_count DESC
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // ✅ Tìm kiếm dịch vụ
    public function search($keyword) {
        $sql = "SELECT * FROM services 
                WHERE status = 'ACTIVE' 
                AND (name LIKE ? OR description LIKE ?)
                ORDER BY created_at DESC";
        
        $searchTerm = "%{$keyword}%";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$searchTerm, $searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // ✅ Đếm tổng số dịch vụ
    public function count() {
        $sql = "SELECT COUNT(*) as total FROM services WHERE status = 'ACTIVE'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
    
    // ✅ Lấy dịch vụ theo phân trang
    public function paginate($page = 1, $perPage = 12) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT * FROM services 
                WHERE status = 'ACTIVE' 
                ORDER BY created_at DESC
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $perPage, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // ✅ Kiểm tra dịch vụ có tồn tại không
    public function exists($id) {
        $sql = "SELECT COUNT(*) as count FROM services WHERE id = ? AND status = 'ACTIVE'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }
    
    // ✅ Lấy các dịch vụ liên quan
    public function getRelated($serviceId, $limit = 4) {
        $sql = "SELECT * FROM services 
                WHERE status = 'ACTIVE' 
                AND id != ?
                ORDER BY RAND()
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $serviceId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // ✅ Cập nhật lượt xem
    public function incrementViews($id) {
        $sql = "UPDATE services SET views = views + 1 WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    // ✅ Lấy dịch vụ theo khoảng giá
    public function getByPriceRange($minPrice = 0, $maxPrice = 999999999) {
        $sql = "SELECT * FROM services 
                WHERE status = 'ACTIVE' 
                AND price BETWEEN ? AND ?
                ORDER BY price ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$minPrice, $maxPrice]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // ✅ Lấy dịch vụ mới nhất
    public function getLatest($limit = 6) {
        $sql = "SELECT * FROM services 
                WHERE status = 'ACTIVE' 
                ORDER BY created_at DESC
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // ✅ Lấy dịch vụ miễn phí
    public function getFreeServices() {
        $sql = "SELECT * FROM services 
                WHERE status = 'ACTIVE' 
                AND price = 0
                ORDER BY created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
