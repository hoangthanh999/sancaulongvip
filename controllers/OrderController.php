<?php
class OrderController {
    private $orderModel;
    private $productModel;
    
    public function __construct() {
        $this->orderModel = new Order();
        $this->productModel = new Product();
    }
    
    // Danh sách đơn hàng
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập';
            header('Location: /login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;
        
        $orders = $this->orderModel->getUserOrders($userId, $limit, $offset);
        $totalOrders = $this->orderModel->countUserOrders($userId);
        $totalPages = ceil($totalOrders / $limit);
        
        require_once 'app/Views/orders/index.php';
    }
    
    // Chi tiết đơn hàng
    public function detail($id) {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập';
            header('Location: /login');
            exit;
        }
        
        if (!$id) {
            $_SESSION['error'] = 'Không tìm thấy đơn hàng';
            header('Location: /orders');
            exit;
        }
        
        $order = $this->orderModel->getById($id);
        
        if (!$order || $order['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Không có quyền xem đơn hàng này';
            header('Location: /orders');
            exit;
        }
        
        require_once 'app/Views/orders/detail.php';
    }
    
    // Hủy đơn hàng
    public function cancel() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
            exit;
        }
        
        $orderId = isset($_POST['order_id']) ? (int)$_POST['order_id'] : null;
        
        if (!$orderId) {
            echo json_encode(['success' => false, 'message' => 'Thiếu thông tin đơn hàng']);
            exit;
        }
        
        $order = $this->orderModel->getById($orderId);
        
        if (!$order || $order['user_id'] != $_SESSION['user_id']) {
            echo json_encode(['success' => false, 'message' => 'Không có quyền hủy đơn hàng này']);
            exit;
        }
        
        if ($order['status'] !== 'PENDING') {
            echo json_encode(['success' => false, 'message' => 'Không thể hủy đơn hàng đã xác nhận']);
            exit;
        }
        
        $result = $this->orderModel->updateStatus($orderId, 'CANCELLED');
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Đã hủy đơn hàng']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra']);
        }
    }
}
