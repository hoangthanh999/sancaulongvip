<?php
require_once 'models/PostModel.php';

class PostController {
    private $postModel;
    
    public function __construct() {
        $this->postModel = new PostModel();
    }
    
    /** ================================
     *  DANH SÁCH BÀI VIẾT (PUBLIC)
     *  ================================ */
    public function index() {
        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $limit = 12;
        
        $filters = [
            'status' => 'PUBLISHED',
            'limit' => $limit,
            'page' => $page - 1,
            'order_by' => 'created_at',
            'order_dir' => 'DESC'
        ];
        
        if (!empty($_GET['category'])) {
            $filters['category_id'] = $_GET['category'];
        }
        
        if (!empty($_GET['search'])) {
            $filters['search'] = $_GET['search'];
        }
        
        $posts = $this->postModel->getAll($filters);
        $categories = $this->postModel->getAllCategories();
        $popularPosts = $this->postModel->getPopular(5);
        
        require_once 'views/posts/index.php';
    }
    
    /** ================================
     *  CHI TIẾT BÀI VIẾT
     *  ================================ */
    public function detail() {
        $slug = $_GET['slug'] ?? null;
        
        if (!$slug) {
            header('Location: index.php?page=posts');
            exit;
        }
        
        $post = $this->postModel->getBySlug($slug);
        
        if (!$post) {
            $_SESSION['error'] = 'Bài viết không tồn tại';
            header('Location: index.php?page=posts');
            exit;
        }
        
        // Increment view count
        $this->postModel->incrementViewCount($post['id']);
        
        // Get related posts
        $relatedPosts = $this->postModel->getRelated($post['id'], $post['category_id'], 4);
        
        // Get comments
        $comments = $this->postModel->getComments($post['id']);
        
        require_once 'views/posts/detail.php';
    }
    
    /** ================================
     *  QUẢN LÝ BÀI VIẾT (ADMIN)
     *  ================================ */
    public function manage() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role_name'] !== 'ADMIN') {
            header('Location: index.php?page=login');
            exit;
        }
        
        $filters = [];
        if (!empty($_GET['status'])) {
            $filters['status'] = $_GET['status'];
        }
        if (!empty($_GET['category'])) {
            $filters['category_id'] = $_GET['category'];
        }
        
        $posts = $this->postModel->getAll($filters);
        $categories = $this->postModel->getAllCategories();
        
        require_once 'views/posts/manage.php';
    }
    
    /** ================================
     *  TẠO BÀI VIẾT MỚI
     *  ================================ */
    public function create() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role_name'] !== 'ADMIN') {
            header('Location: index.php?page=login');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $categories = $this->postModel->getAllCategories();
            require_once 'views/posts/create.php';
            return;
        }
        
        // POST request
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $categoryId = $_POST['category_id'] ?? null;
        $status = $_POST['status'] ?? 'DRAFT';
        
        // Validation
        if (empty($title) || empty($content) || empty($categoryId)) {
            $_SESSION['error'] = 'Vui lòng điền đầy đủ thông tin';
            header('Location: index.php?page=posts&action=create');
            exit;
        }
        
        // Generate slug
        $slug = $this->postModel->generateSlug($title);
        
        // Handle thumbnail upload
        $thumbnail = null;
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
            $thumbnail = $this->uploadThumbnail($_FILES['thumbnail']);
        }
        
        // Create post
        $postId = $this->postModel->create([
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'thumbnail' => $thumbnail,
            'status' => $status,
            'category_id' => $categoryId,
            'author_id' => $_SESSION['user_id']
        ]);
        
        if ($postId) {
            $_SESSION['success'] = 'Tạo bài viết thành công';
            header('Location: index.php?page=posts&action=manage');
        } else {
            $_SESSION['error'] = 'Không thể tạo bài viết';
            header('Location: index.php?page=posts&action=create');
        }
        exit;
    }
    
    /** ================================
     *  SỬA BÀI VIẾT
     *  ================================ */
    public function edit() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role_name'] !== 'ADMIN') {
            header('Location: index.php?page=login');
            exit;
        }
        
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?page=posts&action=manage');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $post = $this->postModel->getById($id);
            $categories = $this->postModel->getAllCategories();
            require_once 'views/posts/edit.php';
            return;
        }
        
        // POST request
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $categoryId = $_POST['category_id'] ?? null;
        $status = $_POST['status'] ?? 'DRAFT';
        
        // Validation
        if (empty($title) || empty($content) || empty($categoryId)) {
            $_SESSION['error'] = 'Vui lòng điền đầy đủ thông tin';
            header('Location: index.php?page=posts&action=edit&id=' . $id);
            exit;
        }
        
        // Generate slug
        $slug = $this->postModel->generateSlug($title, $id);
        
        // Handle thumbnail upload
        $thumbnail = $_POST['current_thumbnail'] ?? null;
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
            $thumbnail = $this->uploadThumbnail($_FILES['thumbnail']);
        }
        
        // Update post
        $result = $this->postModel->update($id, [
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'thumbnail' => $thumbnail,
            'status' => $status,
            'category_id' => $categoryId
        ]);
        
        if ($result) {
            $_SESSION['success'] = 'Cập nhật bài viết thành công';
        } else {
            $_SESSION['error'] = 'Không thể cập nhật bài viết';
        }
        
        header('Location: index.php?page=posts&action=manage');
        exit;
    }
    
    /** ================================
     *  XÓA BÀI VIẾT
     *  ================================ */
    public function delete() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role_name'] !== 'ADMIN') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        $id = $_POST['id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
            exit;
        }
        
        $result = $this->postModel->delete($id);
        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Xóa bài viết thành công' : 'Không thể xóa bài viết'
        ]);
    }
    
  
    
 
    
    /** ================================
     *  UPLOAD THUMBNAIL
     *  ================================ */
    private function uploadThumbnail($file) {
        $uploadDir = 'uploads/posts/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
          $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (!in_array($extension, $allowedExtensions)) {
            return null;
        }
        
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $filepath = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return $filepath;
        }
        
        return null;
    }
     /** ================================
     *  LIKE/UNLIKE BÀI VIẾT (AJAX)
     *  ✅ SỬA LẠI: Xử lý đúng response
     *  ================================ */
    public function toggleLike() {
        header('Content-Type: application/json');
        
        // Check login
        if (!isset($_SESSION['user_id'])) {
            echo json_encode([
                'success' => false, 
                'message' => 'Vui lòng đăng nhập'
            ]);
            exit;
        }
        
        // Check method
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'success' => false, 
                'message' => 'Invalid request method'
            ]);
            exit;
        }
        
        $postId = $_POST['post_id'] ?? 0;
        $userId = $_SESSION['user_id'];
        
        // Validate
        if (empty($postId)) {
            echo json_encode([
                'success' => false, 
                'message' => 'Post ID is required'
            ]);
            exit;
        }
        
        try {
            $result = $this->postModel->toggleLike($postId, $userId);
            
            // ✅ RETURN ĐÚNG FORMAT
            echo json_encode([
                'success' => true,
                'liked' => $result['liked'],
                'like_count' => $result['like_count']
            ]);
            
        } catch (Exception $e) {
            error_log("Error in PostController::toggleLike - " . $e->getMessage());
            echo json_encode([
                'success' => false, 
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }
    
    /** ================================
     *  KIỂM TRA ĐÃ LIKE CHƯA (AJAX)
     *  ✅ THÊM MỚI
     *  ================================ */
    public function checkLike() {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['liked' => false]);
            exit;
        }
        
        $postId = $_GET['post_id'] ?? 0;
        $userId = $_SESSION['user_id'];
        
        if (empty($postId)) {
            echo json_encode(['liked' => false]);
            exit;
        }
        
        try {
            $liked = $this->postModel->checkUserLiked($postId, $userId);
            echo json_encode(['liked' => $liked]);
        } catch (Exception $e) {
            error_log("Error in PostController::checkLike - " . $e->getMessage());
            echo json_encode(['liked' => false]);
        }
        exit;
    }
    
    /** ================================
     *  THÊM BÌNH LUẬN (AJAX)
     *  ✅ SỬA LẠI: Xử lý đúng response
     *  ================================ */
    public function addComment() {
        header('Content-Type: application/json');
        
        // Check login
        if (!isset($_SESSION['user_id'])) {
            echo json_encode([
                'success' => false, 
                'message' => 'Vui lòng đăng nhập'
            ]);
            exit;
        }
        
        // Check method
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'success' => false, 
                'message' => 'Invalid request method'
            ]);
            exit;
        }
        
        $postId = $_POST['post_id'] ?? 0;
        $userId = $_SESSION['user_id'];
        $comment = trim($_POST['comment'] ?? '');
        
        // Validate
        if (empty($postId)) {
            echo json_encode([
                'success' => false, 
                'message' => 'Post ID is required'
            ]);
            exit;
        }
        
        if (empty($comment)) {
            echo json_encode([
                'success' => false, 
                'message' => 'Vui lòng nhập nội dung bình luận'
            ]);
            exit;
        }
        
        if (strlen($comment) < 5) {
            echo json_encode([
                'success' => false, 
                'message' => 'Bình luận phải có ít nhất 5 ký tự'
            ]);
            exit;
        }
        
        if (strlen($comment) > 1000) {
            echo json_encode([
                'success' => false, 
                'message' => 'Bình luận không được quá 1000 ký tự'
            ]);
            exit;
        }
        
        try {
            $result = $this->postModel->addComment($postId, $userId, $comment);
            
            if ($result) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Bình luận đã được gửi'
                ]);
            } else {
                echo json_encode([
                    'success' => false, 
                    'message' => 'Không thể thêm bình luận'
                ]);
            }
        } catch (Exception $e) {
            error_log("Error in PostController::addComment - " . $e->getMessage());
            echo json_encode([
                'success' => false, 
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }
    
}

