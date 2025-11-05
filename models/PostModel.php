<?php
require_once 'config/database.php';
class PostModel {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        
        // ✅ KIỂM TRA CONNECTION
        if ($this->db === null) {
            die("ERROR: Cannot connect to database!");
        }
    }
    
    /** ================================
     *  LẤY DANH SÁCH BÀI VIẾT
     *  ================================ */
    public function getAll($filters = []) {
        $sql = "SELECT 
                    p.*,
                    pc.name as category_name,
                    pc.slug as category_slug,
                    u.name as author_name,
                    u.avatar as author_avatar,
                    (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id) as like_count,
                    (SELECT COUNT(*) FROM post_comments WHERE post_id = p.id) as comment_count
                FROM posts p
                LEFT JOIN post_categories pc ON p.category_id = pc.id
                LEFT JOIN users u ON p.author_id = u.id
                WHERE 1=1";
        
        $params = [];
        
        // Filter by status
        if (!empty($filters['status'])) {
            $sql .= " AND p.status = :status";
            $params[':status'] = $filters['status'];
        }
        
        // Filter by category
        if (!empty($filters['category_id'])) {
            $sql .= " AND p.category_id = :category_id";
            $params[':category_id'] = $filters['category_id'];
        }
        
        // Search
        if (!empty($filters['search'])) {
            $sql .= " AND (p.title LIKE :search OR p.content LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        
        // Order
        $orderBy = $filters['order_by'] ?? 'created_at';
        $orderDir = $filters['order_dir'] ?? 'DESC';
        
        // ✅ VALIDATE ORDER BY (Bảo mật)
        $allowedOrderBy = ['created_at', 'updated_at', 'title', 'view_count'];
        if (!in_array($orderBy, $allowedOrderBy)) {
            $orderBy = 'created_at';
        }
        
        // ✅ VALIDATE ORDER DIR (Bảo mật)
        $orderDir = strtoupper($orderDir);
        if (!in_array($orderDir, ['ASC', 'DESC'])) {
            $orderDir = 'DESC';
        }
        
        $sql .= " ORDER BY p.{$orderBy} {$orderDir}";
        
        // ✅ SỬA: Pagination - KHÔNG DÙNG BIND CHO LIMIT/OFFSET
        if (!empty($filters['limit'])) {
            $limit = (int)$filters['limit'];
            $offset = (int)(($filters['page'] ?? 0) * $filters['limit']);
            
            // ✅ THÊM TRỰC TIẾP VÀO SQL (Đã cast sang int nên an toàn)
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }
        
        try {
            $stmt = $this->db->prepare($sql);
            
            // ✅ CHỈ BIND CÁC THAM SỐ TRONG $params (KHÔNG CÓ LIMIT/OFFSET)
            $stmt->execute($params);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            // Debug: Hiển thị SQL và lỗi
            echo "<pre>";
            echo "SQL Error: " . $e->getMessage() . "\n";
            echo "SQL Query: " . $sql . "\n";
            echo "Params: ";
            print_r($params);
            echo "</pre>";
            die();
        }
    }
    
    /** ================================
     *  LẤY CHI TIẾT BÀI VIẾT
     *  ================================ */
    public function getById($id) {
        $sql = "SELECT 
                    p.*,
                    pc.name as category_name,
                    pc.slug as category_slug,
                    u.name as author_name,
                    u.email as author_email,
                    u.avatar as author_avatar,
                    (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id) as like_count,
                    (SELECT COUNT(*) FROM post_comments WHERE post_id = p.id) as comment_count
                FROM posts p
                LEFT JOIN post_categories pc ON p.category_id = pc.id
                LEFT JOIN users u ON p.author_id = u.id
                WHERE p.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /** ================================
     *  LẤY BÀI VIẾT THEO SLUG
     *  ================================ */
    public function getBySlug($slug) {
        $sql = "SELECT 
                    p.*,
                    pc.name as category_name,
                    pc.slug as category_slug,
                    u.name as author_name,
                    u.email as author_email,
                    u.avatar as author_avatar,
                    (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id) as like_count,
                    (SELECT COUNT(*) FROM post_comments WHERE post_id = p.id) as comment_count
                FROM posts p
                LEFT JOIN post_categories pc ON p.category_id = pc.id
                LEFT JOIN users u ON p.author_id = u.id
                WHERE p.slug = :slug AND p.status = 'PUBLISHED'";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':slug' => $slug]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /** ================================
     *  TẠO BÀI VIẾT MỚI
     *  ================================ */
    public function create($data) {
        $sql = "INSERT INTO posts (
                    title, slug, content, thumbnail, 
                    status, category_id, author_id
                ) VALUES (
                    :title, :slug, :content, :thumbnail,
                    :status, :category_id, :author_id
                )";
        
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            ':title' => $data['title'],
            ':slug' => $data['slug'],
            ':content' => $data['content'],
            ':thumbnail' => $data['thumbnail'] ?? null,
            ':status' => $data['status'] ?? 'DRAFT',
            ':category_id' => $data['category_id'],
            ':author_id' => $data['author_id']
        ]);
        
        return $result ? $this->db->lastInsertId() : false;
    }
    
    /** ================================
     *  CẬP NHẬT BÀI VIẾT
     *  ================================ */
    public function update($id, $data) {
        $sql = "UPDATE posts SET
                    title = :title,
                    slug = :slug,
                    content = :content,
                    thumbnail = :thumbnail,
                    status = :status,
                    category_id = :category_id
                WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':title' => $data['title'],
            ':slug' => $data['slug'],
            ':content' => $data['content'],
            ':thumbnail' => $data['thumbnail'] ?? null,
            ':status' => $data['status'],
            ':category_id' => $data['category_id']
        ]);
    }
    
    /** ================================
     *  XÓA BÀI VIẾT
     *  ================================ */
    public function delete($id) {
        $sql = "DELETE FROM posts WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
    
    /** ================================
     *  TĂNG LƯỢT XEM
     *  ================================ */
    public function incrementViewCount($id) {
        $sql = "UPDATE posts SET view_count = view_count + 1 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
    
    /** ================================
     *  LẤY BÀI VIẾT LIÊN QUAN
     *  ================================ */
    public function getRelated($postId, $categoryId, $limit = 5) {
        // ✅ SỬA: Cast limit sang integer
        $limit = (int)$limit;
        
        $sql = "SELECT 
                    p.*,
                    pc.name as category_name,
                    u.name as author_name,
                    (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id) as like_count,
                    (SELECT COUNT(*) FROM post_comments WHERE post_id = p.id) as comment_count
                FROM posts p
                LEFT JOIN post_categories pc ON p.category_id = pc.id
                LEFT JOIN users u ON p.author_id = u.id
                WHERE p.category_id = :category_id 
                AND p.id != :post_id
                AND p.status = 'PUBLISHED'
                ORDER BY p.created_at DESC
                LIMIT {$limit}"; // ✅ SỬA: Thêm trực tiếp vào SQL
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':category_id' => $categoryId,
            ':post_id' => $postId
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /** ================================
     *  LẤY BÀI VIẾT PHỔ BIẾN
     *  ================================ */
    public function getPopular($limit = 5) {
        // ✅ SỬA: Cast limit sang integer
        $limit = (int)$limit;
        
        $sql = "SELECT 
                    p.*,
                    pc.name as category_name,
                    u.name as author_name,
                    (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id) as like_count
                FROM posts p
                LEFT JOIN post_categories pc ON p.category_id = pc.id
                LEFT JOIN users u ON p.author_id = u.id
                WHERE p.status = 'PUBLISHED'
                ORDER BY p.view_count DESC, like_count DESC
                LIMIT {$limit}"; // ✅ SỬA: Thêm trực tiếp vào SQL
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ================================
     *  LIKE/UNLIKE BÀI VIẾT
     *  ================================ */
    public function toggleLike($postId, $userId) {
        try {
            // Check if already liked
            $checkSql = "SELECT id FROM post_likes WHERE post_id = :post_id AND user_id = :user_id";
            $stmt = $this->db->prepare($checkSql);
            $stmt->execute([':post_id' => $postId, ':user_id' => $userId]);
            $exists = $stmt->fetch();
            
            if ($exists) {
                // Unlike
                $deleteSql = "DELETE FROM post_likes WHERE post_id = :post_id AND user_id = :user_id";
                $stmt = $this->db->prepare($deleteSql);
                $stmt->execute([':post_id' => $postId, ':user_id' => $userId]);
                $liked = false;
            } else {
                // Like
                $insertSql = "INSERT INTO post_likes (post_id, user_id) VALUES (:post_id, :user_id)";
                $stmt = $this->db->prepare($insertSql);
                $stmt->execute([':post_id' => $postId, ':user_id' => $userId]);
                $liked = true;
            }
            
            // Get new like count
            $countSql = "SELECT COUNT(*) as count FROM post_likes WHERE post_id = :post_id";
            $stmt = $this->db->prepare($countSql);
            $stmt->execute([':post_id' => $postId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // ✅ RETURN ĐÚNG FORMAT
            return [
                'liked' => $liked,
                'like_count' => (int)$result['count']
            ];
            
        } catch (PDOException $e) {
            error_log("Error in toggleLike: " . $e->getMessage());
            throw new Exception("Không thể thực hiện thao tác");
        }
    }
    /** ================================
     *  KIỂM TRA USER ĐÃ LIKE CHƯA
     *  ✅ THÊM MỚI
     *  ================================ */
    public function checkUserLiked($postId, $userId) {
        try {
            $sql = "SELECT id FROM post_likes WHERE post_id = :post_id AND user_id = :user_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':post_id' => $postId, ':user_id' => $userId]);
            return $stmt->fetch() !== false;
        } catch (PDOException $e) {
            error_log("Error in checkUserLiked: " . $e->getMessage());
            return false;
        }
    }
    
    
   /*  THÊM BÌNH LUẬN
     *  ✅ GIỮ NGUYÊN NHƯNG THÊM ERROR HANDLING
     *  ================================ */
    public function addComment($postId, $userId, $comment) {
        try {
            $sql = "INSERT INTO post_comments (post_id, user_id, comment) 
                    VALUES (:post_id, :user_id, :comment)";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':post_id' => $postId,
                ':user_id' => $userId,
                ':comment' => $comment
            ]);
        } catch (PDOException $e) {
            error_log("Error in addComment: " . $e->getMessage());
            throw new Exception("Không thể thêm bình luận");
        }
    }
    
    
    /** ================================
     *  LẤY BÌNH LUẬN
     *  ================================ */
    public function getComments($postId) {
        $sql = "SELECT 
                    pc.*,
                    u.name as user_name,
                    u.avatar as user_avatar
                FROM post_comments pc
                LEFT JOIN users u ON pc.user_id = u.id
                WHERE pc.post_id = :post_id
                ORDER BY pc.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':post_id' => $postId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /** ================================
     *  TẠO SLUG TỰ ĐỘNG
     *  ================================ */
    public function generateSlug($title, $postId = null) {
        $slug = $this->slugify($title);
        $originalSlug = $slug;
        $counter = 1;
        
        while ($this->slugExists($slug, $postId)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
    
    private function slugify($text) {
        // Vietnamese to ASCII
        $text = $this->removeVietnamese($text);
        // Lowercase
        $text = strtolower($text);
        // Replace non letter or digits by -
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        // Trim
        $text = trim($text, '-');
        // Remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', $text);
        
        return $text;
    }
    
    private function removeVietnamese($str) {
        $vietnamese = [
            'à','á','ạ','ả','ã','â','ầ','ấ','ậ','ẩ','ẫ','ă','ằ','ắ','ặ','ẳ','ẵ',
            'è','é','ẹ','ẻ','ẽ','ê','ề','ế','ệ','ể','ễ',
            'ì','í','ị','ỉ','ĩ',
            'ò','ó','ọ','ỏ','õ','ô','ồ','ố','ộ','ổ','ỗ','ơ','ờ','ớ','ợ','ở','ỡ',
            'ù','ú','ụ','ủ','ũ','ư','ừ','ứ','ự','ử','ữ',
            'ỳ','ý','ỵ','ỷ','ỹ',
            'đ',
            'À','Á','Ạ','Ả','Ã','Â','Ầ','Ấ','Ậ','Ẩ','Ẫ','Ă','Ằ','Ắ','Ặ','Ẳ','Ẵ',
            'È','É','Ẹ','Ẻ','Ẽ','Ê','Ề','Ế','Ệ','Ể','Ễ',
            'Ì','Í','Ị','Ỉ','Ĩ',
            'Ò','Ó','Ọ','Ỏ','Õ','Ô','Ồ','Ố','Ộ','Ổ','Ỗ','Ơ','Ờ','Ớ','Ợ','Ở','Ỡ',
            'Ù','Ú','Ụ','Ủ','Ũ','Ư','Ừ','Ứ','Ự','Ử','Ữ',
            'Ỳ','Ý','Ỵ','Ỷ','Ỹ',
            'Đ'
        ];
        
        $ascii = [
            'a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a',
            'e','e','e','e','e','e','e','e','e','e','e',
            'i','i','i','i','i',
            'o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o',
            'u','u','u','u','u','u','u','u','u','u','u',
            'y','y','y','y','y',
            'd',
            'A','A','A','A','A','A','A','A','A','A','A','A','A','A','A','A','A',
            'E','E','E','E','E','E','E','E','E','E','E',
            'I','I','I','I','I',
            'O','O','O','O','O','O','O','O','O','O','O','O','O','O','O','O','O',
            'U','U','U','U','U','U','U','U','U','U','U',
            'Y','Y','Y','Y','Y',
            'D'
        ];
        
        return str_replace($vietnamese, $ascii, $str);
    }
    
    private function slugExists($slug, $excludeId = null) {
        $sql = "SELECT id FROM posts WHERE slug = :slug";
        if ($excludeId) {
            $sql .= " AND id != :id";
        }
        
        $stmt = $this->db->prepare($sql);
        $params = [':slug' => $slug];
        if ($excludeId) {
            $params[':id'] = $excludeId;
        }
        
        $stmt->execute($params);
        return $stmt->fetch() !== false;
    }
    
    /** ================================
     *  QUẢN LÝ DANH MỤC
     *  ================================ */
    public function getAllCategories() {
        $sql = "SELECT * FROM post_categories ORDER BY name ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getCategoryById($id) {
        $sql = "SELECT * FROM post_categories WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function createCategory($data) {
        $sql = "INSERT INTO post_categories (name, slug, description) 
                VALUES (:name, :slug, :description)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name' => $data['name'],
            ':slug' => $data['slug'],
            ':description' => $data['description'] ?? null
        ]);
    }
    
    public function updateCategory($id, $data) {
        $sql = "UPDATE post_categories SET
                    name = :name,
                    slug = :slug,
                    description = :description
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':slug' => $data['slug'],
            ':description' => $data['description'] ?? null
        ]);
    }
    
    public function deleteCategory($id) {
        $sql = "DELETE FROM post_categories WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
