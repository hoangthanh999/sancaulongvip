<?php
class ServiceController {
    private $serviceModel;
    
    public function __construct() {
        require_once 'models/Service.php';
        $this->serviceModel = new Service();
    }
    
    // ✅ Trang danh sách dịch vụ
    public function index() {
        $type = $_GET['type'] ?? null;
        
        if ($type) {
            $services = $this->serviceModel->getByType($type);
        } else {
            $services = $this->serviceModel->getAll();
        }
        
        $popularServices = $this->serviceModel->getPopular(6);
        $latestServices = $this->serviceModel->getLatest(4);
        $freeServices = $this->serviceModel->getFreeServices();
        
        require_once 'views/services/index.php';
    }
    
    // ✅ Trang chi tiết dịch vụ
    public function detail() {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: index.php?page=services');
            exit;
        }
        
        $service = $this->serviceModel->getById($id);
        
        if (!$service) {
            $_SESSION['error'] = "Dịch vụ không tồn tại";
            header('Location: index.php?page=services');
            exit;
        }
        
        // Tăng lượt xem
        $this->serviceModel->incrementViews($id);
        
        // Lấy dịch vụ liên quan
        $relatedServices = $this->serviceModel->getRelated($id, 4);
        
        require_once 'views/services/detail.php';
    }
    
    // ✅ API: Thêm dịch vụ vào giỏ hàng
    public function addToCart() {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode([
                'success' => false, 
                'message' => 'Vui lòng đăng nhập để sử dụng dịch vụ'
            ]);
            exit;
        }
        
        $serviceId = $_POST['service_id'] ?? null;
        $quantity = $_POST['quantity'] ?? 1;
        
        if (!$serviceId) {
            echo json_encode(['success' => false, 'message' => 'Thiếu thông tin dịch vụ']);
            exit;
        }
        
        // Kiểm tra dịch vụ tồn tại
        if (!$this->serviceModel->exists($serviceId)) {
            echo json_encode(['success' => false, 'message' => 'Dịch vụ không tồn tại']);
            exit;
        }
        
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        $service = $this->serviceModel->getById($serviceId);
        
        $cartKey = 'service_' . $serviceId;
        
        if (isset($_SESSION['cart'][$cartKey])) {
            $_SESSION['cart'][$cartKey]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$cartKey] = [
                'id' => $service['id'],
                'name' => $service['name'],
                'price' => $service['price'],
                'quantity' => $quantity,
                'type' => 'SERVICE',
                'description' => $service['description']
            ];
        }
        
        $cartCount = count($_SESSION['cart']);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Đã thêm dịch vụ vào giỏ hàng',
            'cart_count' => $cartCount
        ]);
    }
    
    // ✅ Tìm kiếm dịch vụ
    public function search() {
        $keyword = $_GET['q'] ?? '';
        
        if (empty($keyword)) {
            header('Location: index.php?page=services');
            exit;
        }
        
        $services = $this->serviceModel->search($keyword);
        $popularServices = $this->serviceModel->getPopular(6);
        
        require_once 'views/services/search.php';
    }
}
