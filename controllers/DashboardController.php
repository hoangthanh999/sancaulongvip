<?php
class DashboardController
{
    private $logger;

    public function __construct()
    {
        // $this->logger = new Monolog\Logger('dashboard');
    }

    public function index()
    {
        try {
            if (!isset($_SESSION['user_id']) || !is_numeric($_SESSION['user_id'])) {
                throw new Exception('Session không hợp lệ');
            }

            if (!isLoggedIn()) {
                setFlashMessage('error', 'Vui lòng đăng nhập!');
                redirect('index.php?page=login');
                exit;
            }

            $userRole = getUserRole();
            
            if (in_array($userRole, ['ADMIN', 'STAFF', 'MANAGER'])) {
                $this->loadAdminDashboard();
            } else {
                $this->loadCustomerDashboard();
            }

        } catch (Exception $e) {
            error_log('Dashboard error: ' . $e->getMessage());
            setFlashMessage('error', 'Có lỗi xảy ra!');
            redirect('index.php?page=login');
            exit;
        }
    }

     public function adminDashboard()
    {
        try {
            if (!in_array(getUserRole(), ['ADMIN', 'STAFF', 'MANAGER'])) {
                throw new Exception('Không có quyền truy cập');
            }
            $this->loadAdminDashboard();
        } catch (Exception $e) {
            error_log('Admin dashboard error: ' . $e->getMessage());
            setFlashMessage('error', 'Không có quyền truy cập!');
            redirect('index.php?page=login');
            exit;
        }
    }
 private function loadAdminDashboard()
    {
        $controllerPath = __DIR__ . '/Admin/AdminDashboardController.php';
        if (!file_exists($controllerPath)) {
            throw new Exception('AdminDashboardController không tồn tại');
        }
        require_once $controllerPath;
        $controller = new AdminDashboardController();
        $controller->index();
    }

    private function loadCustomerDashboard()
    {
        $controllerPath = __DIR__ . '/User/CustomerDashboardController.php';
        if (!file_exists($controllerPath)) {
            throw new Exception('CustomerDashboardController không tồn tại');
        }
        require_once $controllerPath;
        $controller = new CustomerDashboardController();
        $controller->index();
    }
}

