<?php
require_once 'config/Database.php';

class Product
{
    private $conn;
    private $table = 'products';

    public function __construct()
    {
        $database = new Database(); // ✅ Không dùng getInstance()
        $this->conn = $database->getConnection();
    }

    // Lấy tất cả sản phẩm với phân trang
    public function getAll($limit = null, $offset = 0)
    {
        $sql = "SELECT p.*, c.name as category_name 
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.status = 'ACTIVE'
                ORDER BY p.created_at DESC";

        if ($limit) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->conn->prepare($sql);

        if ($limit) {
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy sản phẩm theo ID
    // Lấy sản phẩm theo ID
    public function getById($id)
    {
        $sql = "SELECT 
                p.*, 
                c.name as category_name,
                COALESCE(SUM(oi.quantity), 0) as total_sold
            FROM {$this->table} p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN order_items oi ON p.id = oi.item_id 
                AND oi.item_type = 'PRODUCT'
            LEFT JOIN orders o ON oi.order_id = o.id 
                AND o.status IN ('CONFIRMED', 'COMPLETED')
            WHERE p.id = :id AND p.status = 'ACTIVE'
            GROUP BY p.id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // Lấy sản phẩm theo danh mục với phân trang
    public function getByCategory($categoryId, $limit = null, $offset = 0)
    {
        $sql = "SELECT p.*, c.name as category_name 
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.category_id = :category_id AND p.status = 'ACTIVE'
                ORDER BY p.created_at DESC";

        if ($limit) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':category_id', (int)$categoryId, PDO::PARAM_INT);

        if ($limit) {
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Đếm sản phẩm theo danh mục
    public function countByCategory($categoryId)
    {
        $sql = "SELECT COUNT(*) as total 
                FROM {$this->table} 
                WHERE category_id = :category_id AND status = 'ACTIVE'";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':category_id', (int)$categoryId, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    // Tìm kiếm sản phẩm nâng cao
    public function search($keyword, $categoryId = null, $minPrice = null, $maxPrice = null)
    {
        $sql = "SELECT p.*, c.name as category_name 
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.status = 'ACTIVE'";

        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (p.name LIKE :keyword OR p.description LIKE :keyword)";
            $params[':keyword'] = "%{$keyword}%";
        }

        if ($categoryId) {
            $sql .= " AND p.category_id = :category_id";
            $params[':category_id'] = (int)$categoryId;
        }

        if ($minPrice !== null) {
            $sql .= " AND p.price >= :min_price";
            $params[':min_price'] = (float)$minPrice;
        }

        if ($maxPrice !== null) {
            $sql .= " AND p.price <= :max_price";
            $params[':max_price'] = (float)$maxPrice;
        }

        $sql .= " ORDER BY p.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Kiểm tra tồn kho
    public function checkStock($productId, $quantity)
    {
        $sql = "SELECT stock FROM {$this->table} 
                WHERE id = :id AND status = 'ACTIVE'";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', (int)$productId, PDO::PARAM_INT);
        $stmt->execute();

        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            return false;
        }

        return $product['stock'] >= $quantity;
    }

    // Lấy sản phẩm liên quan
    public function getRelatedProducts($productId, $categoryId, $limit = 4)
    {
        $sql = "SELECT p.*, c.name as category_name 
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.category_id = :category_id 
                AND p.id != :product_id 
                AND p.status = 'ACTIVE'
                ORDER BY RAND()
                LIMIT :limit";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':category_id', (int)$categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':product_id', (int)$productId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy sản phẩm bán chạy
    public function getBestSellers($limit = 8)
    {
        $sql = "SELECT p.*, c.name as category_name, 
                COALESCE(SUM(oi.quantity), 0) as total_sold
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN order_items oi ON p.id = oi.item_id AND oi.item_type = 'PRODUCT'
                LEFT JOIN orders o ON oi.order_id = o.id AND o.status IN ('CONFIRMED', 'COMPLETED')
                WHERE p.status = 'ACTIVE'
                GROUP BY p.id
                ORDER BY total_sold DESC
                LIMIT :limit";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy sản phẩm mới
    public function getNewProducts($limit = 8)
    {
        $sql = "SELECT p.*, c.name as category_name 
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.status = 'ACTIVE'
                ORDER BY p.created_at DESC
                LIMIT :limit";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Đếm tổng số sản phẩm
    public function count($categoryId = null)
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE status = 'ACTIVE'";

        if ($categoryId) {
            $sql .= " AND category_id = :category_id";
        }

        $stmt = $this->conn->prepare($sql);

        if ($categoryId) {
            $stmt->bindValue(':category_id', (int)$categoryId, PDO::PARAM_INT);
        }

        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    // Cập nhật số lượng tồn kho
    public function updateStock($id, $quantity)
    {
        $sql = "UPDATE {$this->table} 
                SET stock = stock - :quantity,
                    updated_at = NOW()
                WHERE id = :id AND stock >= :quantity";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        $stmt->bindValue(':quantity', (int)$quantity, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
