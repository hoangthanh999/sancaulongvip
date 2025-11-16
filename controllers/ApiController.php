<?php
require_once 'models/PostModel.php';

class ApiController
{
    private $postModel;

    public function __construct()
    {
        $this->postModel = new PostModel();
    }

    /** ================================
     *  ✅ API TẠO BÀI VIẾT TỰ ĐỘNG
     *  POST /api/posts/create
     *  ================================ */
    public function createPost()
    {
        header('Content-Type: application/json; charset=utf-8');

        // ✅ CHỈ CHO PHÉP POST REQUEST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Method Not Allowed'
            ]);
            exit;
        }

        // ✅ XÁC THỰC API KEY
        $apiKey = $_SERVER['HTTP_X_API_KEY'] ?? '';
        if (!$this->validateApiKey($apiKey)) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Unauthorized - Invalid API Key'
            ]);
            exit;
        }

        // ✅ LẤY DỮ LIỆU TỪ REQUEST
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        // ✅ VALIDATE DỮ LIỆU
        $errors = $this->validatePostData($data);
        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $errors
            ]);
            exit;
        }

        try {
            // ✅ TẠO SLUG TỰ ĐỘNG
            $slug = $this->postModel->generateSlug($data['title']);

            // ✅ XỬ LÝ THUMBNAIL (NẾU CÓ)
            $thumbnail = null;
            if (!empty($data['thumbnail_url'])) {
                $thumbnail = $this->downloadImage($data['thumbnail_url']);
            }

            // ✅ TẠO BÀI VIẾT
            $postId = $this->postModel->create([
                'title' => $data['title'],
                'slug' => $slug,
                'content' => $data['content'],
                'thumbnail' => $thumbnail,
                'status' => $data['status'] ?? 'PUBLISHED',
                'category_id' => $data['category_id'],
                'author_id' => $data['author_id'] ?? 1 // Default admin
            ]);

            if ($postId) {
                // ✅ LẤY THÔNG TIN BÀI VIẾT VỪA TẠO
                $post = $this->postModel->getById($postId);

                http_response_code(201);
                echo json_encode([
                    'success' => true,
                    'message' => 'Post created successfully',
                    'data' => [
                        'id' => $postId,
                        'title' => $post['title'],
                        'slug' => $post['slug'],
                        'url' => $this->getPostUrl($post['slug']),
                        'created_at' => $post['created_at']
                    ]
                ]);
            } else {
                throw new Exception('Failed to create post');
            }
        } catch (Exception $e) {
            error_log("API createPost error: " . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Internal Server Error',
                'error' => $e->getMessage()
            ]);
        }
        exit;
    }

    /** ================================
     *  ✅ API CẬP NHẬT BÀI VIẾT
     *  PUT /api/posts/update/{id}
     *  ================================ */
    public function updatePost()
    {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
            exit;
        }

        $apiKey = $_SERVER['HTTP_X_API_KEY'] ?? '';
        if (!$this->validateApiKey($apiKey)) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $postId = $_GET['id'] ?? null;
        if (!$postId) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Post ID is required']);
            exit;
        }

        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        try {
            $slug = $this->postModel->generateSlug($data['title'], $postId);

            $thumbnail = null;
            if (!empty($data['thumbnail_url'])) {
                $thumbnail = $this->downloadImage($data['thumbnail_url']);
            }

            $result = $this->postModel->update($postId, [
                'title' => $data['title'],
                'slug' => $slug,
                'content' => $data['content'],
                'thumbnail' => $thumbnail,
                'status' => $data['status'] ?? 'PUBLISHED',
                'category_id' => $data['category_id']
            ]);

            if ($result) {
                $post = $this->postModel->getById($postId);
                echo json_encode([
                    'success' => true,
                    'message' => 'Post updated successfully',
                    'data' => $post
                ]);
            } else {
                throw new Exception('Failed to update post');
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    /** ================================
     *  ✅ API XÓA BÀI VIẾT
     *  DELETE /api/posts/delete/{id}
     *  ================================ */
    public function deletePost()
    {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
            exit;
        }

        $apiKey = $_SERVER['HTTP_X_API_KEY'] ?? '';
        if (!$this->validateApiKey($apiKey)) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $postId = $_GET['id'] ?? null;
        if (!$postId) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Post ID is required']);
            exit;
        }

        try {
            $result = $this->postModel->delete($postId);

            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Post deleted successfully'
                ]);
            } else {
                throw new Exception('Failed to delete post');
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    /** ================================
     *  ✅ API LẤY DANH SÁCH DANH MỤC
     *  GET /api/categories
     *  ================================ */
    public function getCategories()
    {
        header('Content-Type: application/json; charset=utf-8');

        $apiKey = $_SERVER['HTTP_X_API_KEY'] ?? '';
        if (!$this->validateApiKey($apiKey)) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        try {
            $categories = $this->postModel->getAllCategories();
            echo json_encode([
                'success' => true,
                'data' => $categories
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    /** ================================
     *  🔒 XÁC THỰC API KEY
     *  ================================ */
    private function validateApiKey($apiKey)
    {
        // ✅ LƯU API KEY VÀO FILE CONFIG
        $validApiKeys = [
            'my-secret-2025',
            'your-secret-api-key-here',
            'n8n-webhook-key-12345'
        ];

        return in_array($apiKey, $validApiKeys);
    }

    /** ================================
     *  ✅ VALIDATE DỮ LIỆU BÀI VIẾT
     *  ================================ */
    private function validatePostData($data)
    {
        $errors = [];

        if (empty($data['title'])) {
            $errors['title'] = 'Title is required';
        }

        if (empty($data['content'])) {
            $errors['content'] = 'Content is required';
        }

        if (empty($data['category_id'])) {
            $errors['category_id'] = 'Category ID is required';
        }

        if (isset($data['status']) && !in_array($data['status'], ['DRAFT', 'PUBLISHED'])) {
            $errors['status'] = 'Invalid status';
        }

        return $errors;
    }

    /** ================================
     *  ✅ TẢI ẢNH TỪ URL
     *  ================================ */
    private function downloadImage($url)
    {
        try {
            $uploadDir = 'uploads/posts/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $imageData = file_get_contents($url);
            if ($imageData === false) {
                return null;
            }

            $extension = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
            if (empty($extension)) {
                $extension = 'jpg';
            }

            $filename = uniqid() . '_' . time() . '.' . $extension;
            $filepath = $uploadDir . $filename;

            if (file_put_contents($filepath, $imageData)) {
                return $filepath;
            }

            return null;
        } catch (Exception $e) {
            error_log("Download image error: " . $e->getMessage());
            return null;
        }
    }

    /** ================================
     *  ✅ LẤY URL BÀI VIẾT
     *  ================================ */
    private function getPostUrl($slug)
    {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        return "{$protocol}://{$host}/index.php?page=posts&action=detail&slug={$slug}";
    }
}
