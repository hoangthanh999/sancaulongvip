<?php

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'vendor/autoload.php';  // Thay spl_autoload_register bằng này
require_once 'config/database.php';
require_once 'helpers/functions.php';
require_once 'helpers/session.php';

// ============================================
// AUTOLOAD CLASSES
// ============================================
spl_autoload_register(function ($class_name) {
    $paths = [
        __DIR__ . '/models/' . $class_name . '.php',
        __DIR__ . '/controllers/' . $class_name . '.php',
        __DIR__ . '/controllers/Admin/' . $class_name . '.php',
        __DIR__ . '/controllers/User/' . $class_name . '.php',
        __DIR__ . '/config/' . $class_name . '.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Get page parameter
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

// Routing
switch ($page) {
    // Auth Routes
    case 'login':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        if ($action === 'process') {
            $controller->login();
        } else {
            $controller->showLogin();
        }
        break;
    case 'profile':
        require_once 'controllers/User/ProfileController.php';
        $controller = new ProfileController();
        $controller->index();
        break;

    case 'profile-edit':
        require_once 'controllers/User/ProfileController.php';
        $controller = new ProfileController();
        $controller->edit();
        break;

    case 'profile-update':
        require_once 'controllers/User/ProfileController.php';
        $controller = new ProfileController();
        $controller->update();
        break;

    case 'change-password':
        require_once 'controllers/User/ProfileController.php';
        $controller = new ProfileController();
        $controller->changePassword();
        break;

    case 'update-password':
        require_once 'controllers/User/ProfileController.php';
        $controller = new ProfileController();
        $controller->updatePassword();
        break;

    case 'upload-avatar':
        require_once 'controllers/User/ProfileController.php';
        $controller = new ProfileController();
        $controller->uploadAvatar();
        break;


    case 'register':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        if ($action === 'process') {
            $controller->register();
        } else {
            $controller->showRegister();
        }
        break;
    case 'user-bookings-cancel':
        require_once 'controllers/User/BookingController.php';
        $controller = new BookingController();
        $controller->cancel(); // gọi tới hàm cancel()
        break;


    case 'logout':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();

        $controller->logout();
        break;

    // Dashboard
    case 'dashboard':
        require_once 'controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;

    // ============================================
    // ADMIN ROUTES
    // ============================================

    // Admin - Courts Management
    case 'admin-courts':
        require_once 'controllers/Admin/AdminCourtController.php';
        $controller = new AdminCourtController();
        $controller->index();
        break;

    case 'admin-courts-create':
        require_once 'controllers/Admin/AdminCourtController.php';
        $controller = new AdminCourtController();
        if ($action === 'store') {
            $controller->store();
        } else {
            $controller->create();
        }
        break;

    case 'admin-courts-edit':
        require_once 'controllers/Admin/AdminCourtController.php';
        $controller = new AdminCourtController();
        if ($action === 'update') {
            $controller->update();
        } else {
            $controller->edit();
        }
        break;

    case 'admin-courts-delete':
        require_once 'controllers/Admin/AdminCourtController.php';
        $controller = new AdminCourtController();
        $controller->delete();
        break;

    case 'admin-courts-detail':
        require_once 'controllers/Admin/AdminCourtController.php';
        $controller = new AdminCourtController();
        $controller->detail();
        break;

    case 'admin-courts-pricing':
        require_once 'controllers/Admin/AdminCourtController.php';
        $controller = new AdminCourtController();
        $controller->pricing();
        break;
    // ============================================
    // API ROUTES (CHO N8N & AUTOMATION)
    // ============================================
    case 'api':
        require_once 'controllers/ApiController.php';
        $controller = new ApiController();

        $endpoint = $_GET['endpoint'] ?? '';
        $method = $_SERVER['REQUEST_METHOD'];

        switch ($endpoint) {
            case 'posts-create':
                $controller->createPost();
                break;

            case 'posts-update':
                $controller->updatePost();
                break;

            case 'posts-delete':
                $controller->deletePost();
                break;

            case 'categories':
                $controller->getCategories();
                break;

            default:
                header('Content-Type: application/json');
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'API endpoint not found'
                ]);
                exit;
        }
        break;

    // ============================================
    // ADMIN - COURTS IMAGE MANAGEMENT (QUẢN LÝ ẢNH SÂN)
    // ============================================
    case 'admin-courts-images':
        require_once 'controllers/Admin/AdminCourtController.php';
        $controller = new AdminCourtController();

        // ✅ KIỂM TRA POST REQUEST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            // ✅ BẮT ĐẦU OUTPUT BUFFERING
            ob_start();

            switch ($action) {
                case 'upload':
                    ob_end_clean(); // ✅ Xóa buffer trước khi gọi
                    $controller->uploadImage();
                    exit;

                case 'delete':
                    ob_end_clean();
                    $controller->deleteImage();
                    exit;

                case 'set_primary':
                    ob_end_clean();
                    $controller->setPrimaryImage($_POST['court_id'] ?? $_GET['id'] ?? null);
                    exit;

                case 'reorder':
                    ob_end_clean();
                    $controller->reorderImages($_POST['court_id'] ?? $_GET['id'] ?? null);
                    exit;

                default:
                    ob_end_clean();
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'success' => false,
                        'message' => 'Action không hợp lệ: ' . $action
                    ]);
                    exit;
            }
        }

        // ✅ Nếu là GET → Hiển thị trang
        $controller->images();
        break;

    case 'admin-bookings-payment':
        $controller = new AdminPaymentController();
        $controller->showPaymentForm();
        break;

    case 'admin-bookings-payment-process':
        $controller = new AdminPaymentController();
        $controller->processPayment();
        break;

    case 'admin-bookings-payment-success':
        $controller = new AdminPaymentController();
        $controller->showPaymentSuccess();
        break;

    case 'admin-bookings-payment-history':
        $controller = new AdminPaymentController();
        $controller->showPaymentHistory();
        break;

    case 'admin-bookings-payment-refund':
        $controller = new AdminPaymentController();
        $controller->refundPayment();
        break;

    case 'admin-payments':
        $controller = new AdminPaymentController();
        $controller->index();
        break;
    // Admin - Bookings Management
    case 'admin-bookings-get-pricing':
        require_once 'controllers/Admin/AdminBookingController.php';
        $controller = new AdminBookingController();
        $controller->getPricing();
        exit; // ✅ Dừng ngay lập tức

        // Admin - Bookings Management
    case 'admin-bookings':
        require_once 'controllers/Admin/AdminBookingController.php';
        $controller = new AdminBookingController();
        $controller->index();
        break;

    case 'admin-bookings-create':
        require_once 'controllers/Admin/AdminBookingController.php';
        $controller = new AdminBookingController();
        if ($action === 'store') {
            $controller->store();
        } else {
            $controller->create();
        }
        break;
    case 'admin-bookings':
        require_once 'controllers/Admin/AdminBookingController.php';
        $controller = new AdminBookingController();
        $controller->index();
        break;



    case 'admin-bookings-detail':
        require_once 'controllers/Admin/AdminBookingController.php';
        $controller = new AdminBookingController();
        $controller->detail();
        break;

    case 'admin-bookings-update-status':
        require_once 'controllers/Admin/AdminBookingController.php';
        $controller = new AdminBookingController();
        $controller->updateStatus();
        break;

    case 'admin-bookings-confirm':
        require_once 'controllers/Admin/AdminBookingController.php';
        $controller = new AdminBookingController();
        $controller->confirm();
        break;

    case 'admin-bookings-cancel':
        require_once 'controllers/Admin/AdminBookingController.php';
        $controller = new AdminBookingController();
        $controller->cancel();
        break;

    case 'admin-bookings-calendar':
        require_once 'controllers/Admin/AdminBookingController.php';
        $controller = new AdminBookingController();
        $controller->calendar();
        break;


    // Admin - Users Management
    case 'admin-users':
        require_once 'controllers/Admin/AdminUserController.php';
        $controller = new AdminUserController();
        $controller->index();
        break;

    case 'admin-users-create':
        require_once 'controllers/Admin/AdminUserController.php';
        $controller = new AdminUserController();
        if ($action === 'store') {
            $controller->store();
        } else {
            $controller->create();
        }
        break;

    case 'admin-users-edit':
        require_once 'controllers/Admin/AdminUserController.php';
        $controller = new AdminUserController();
        if ($action === 'update') {
            $controller->update();
        } else {
            $controller->edit();
        }
        break;

    case 'admin-users-delete':
        require_once 'controllers/Admin/AdminUserController.php';
        $controller = new AdminUserController();
        $controller->delete();
        break;

    case 'admin-users-detail':
        require_once 'controllers/Admin/AdminUserController.php';
        $controller = new AdminUserController();
        $controller->detail();
        break;

    // ============================================
    // USER ROUTES
    // ============================================

    // User - Courts
    case 'courts':
        require_once 'controllers/User/CourtController.php';
        $controller = new CourtController();
        $controller->index();
        break;
    case 'user-courts':
        require_once 'controllers/User/CourtController.php';
        $controller = new CourtController();
        $controller->index();
        break;


    case 'courts-detail':
        require_once 'controllers/User/CourtController.php';
        $controller = new CourtController();
        $controller->detail();
        break;



    case 'courts-check-availability':
        require_once 'controllers/User/CourtController.php';
        $controller = new CourtController();
        $controller->checkAvailability();
        break;

    case 'courts-available-slots':
        require_once 'controllers/User/CourtController.php';
        $controller = new CourtController();
        $controller->getAvailableSlots();
        break;

    // User - Bookings
    case 'my-bookings':
        require_once 'controllers/User/BookingController.php';
        $controller = new BookingController();
        $controller->index();
        break;

    case 'booking-create':
        require_once 'controllers/User/BookingController.php';
        $controller = new BookingController();
        if ($action === 'store') {
            $controller->store();
        } else {
            $controller->create();
        }
        break;

    case 'booking-detail':
        require_once 'controllers/User/BookingController.php';
        $controller = new BookingController();
        $controller->detail();
        break;

    case 'booking-cancel':
        require_once 'controllers/User/BookingController.php';
        $controller = new BookingController();
        $controller->cancel();
        break;

    case 'booking-history':
        require_once 'controllers/User/BookingController.php';
        $controller = new BookingController();
        $controller->index();
        break;

    case 'payment':
        require_once 'controllers/User/BookingController.php';
        $controller = new BookingController();
        if ($action === 'process') {
            $controller->processPayment();
        } else {
            $controller->payment();
        }
        break;

    case 'review':
        require_once 'controllers/User/BookingController.php';
        $controller = new BookingController();
        if ($action === 'submit') {
            $controller->submitReview();
        } else {
            $controller->review();
        }
        break;

    // User - Profile
    case 'profile':
        require_once 'controllers/User/ProfileController.php';
        $controller = new ProfileController();
        $controller->index();
        break;

    case 'profile-edit':
        require_once 'controllers/User/ProfileController.php';
        $controller = new ProfileController();
        if ($action === 'update') {
            $controller->update();
        } else {
            $controller->edit();
        }
        break;

    case 'change-password':
        require_once 'controllers/User/ProfileController.php';
        $controller = new ProfileController();
        if ($action === 'update') {
            $controller->updatePassword();
        } else {
            $controller->changePassword();
        }
        break;

    case 'upload-avatar':
        require_once 'controllers/User/ProfileController.php';
        $controller = new ProfileController();
        $controller->uploadAvatar();
        break;

    // Home Page
    // ============================================
    // CHAT ROUTES
    // ============================================

    // Trong file index.php, thêm các route cho chat

    case 'chat':
        require_once 'controllers/ChatController.php';
        $controller = new ChatController();

        $action = $_GET['action'] ?? 'index';

        switch ($action) {
            case 'index':
                $controller->index();
                break;
            case 'room':
                $controller->room();
                break;
            case 'createRoom':
                $controller->createRoom();
                break;
            case 'joinRoom':
                $controller->joinRoom();
                break;
            case 'leaveRoom':
                $controller->leaveRoom();
                break;
            case 'getMyRooms':
                $controller->getMyRooms();
                break;
            // API endpoints
            case 'getMessages':
                $controller->getMessages();
                break;
            case 'getNewMessages':
                $controller->getNewMessages();
                break;
            case 'sendMessage':
                $controller->sendMessage();
                break;
            case 'editMessage':
                $controller->editMessage();
                break;
            case 'deleteMessage':
                $controller->deleteMessage();
                break;
            case 'markAllAsRead':
                $controller->markAllAsRead();
                break;
            case 'addReaction':
                $controller->addReaction();
                break;
            case 'removeReaction':
                $controller->removeReaction();
                break;
            case 'getReactions':
                $controller->getReactions();
                break;
            case 'searchMessages':
                $controller->searchMessages();
                break;
            case 'uploadFile':
                $controller->uploadFile();
                break;
            case 'updateTypingStatus':
                $controller->updateTypingStatus();
                break;
            case 'getTypingUsers':
                $controller->getTypingUsers();
                break;
            case 'getOnlineUsers':
                $controller->getOnlineUsers();
                break;
            case 'getMessageById':
                $controller->getMessageById();
                break;
            default:
                $controller->index();
        }
        break;
    // ============================================
    // POST/NEWS ROUTES (TIN TỨC) - THÊM VÀO ĐÂY
    // ============================================
    case 'payment-remaining':
        require_once 'controllers/PaymentController.php';
        $controller = new PaymentController();
        $controller->payRemaining();
        break;
    // ===== POSTS & NEWS =====
    case 'posts':
    case 'news':
        require_once 'controllers/PostController.php';
        $controller = new PostController();

        $action = $_GET['action'] ?? 'index';

        switch ($action) {
            case 'index':
                $controller->index();
                break;

            case 'detail':
                $controller->detail();
                break;

            // ✅ AJAX ENDPOINTS
            case 'like':
                $controller->toggleLike();
                break;

            case 'check_like':
                $controller->checkLike();
                break;

            case 'comment':
                $controller->addComment();
                break;

            // ✅ ADMIN ACTIONS
            case 'manage':
                if (!isset($_SESSION['user_id']) || $_SESSION['role_name'] !== 'ADMIN') {
                    $_SESSION['error'] = "Bạn không có quyền truy cập";
                    header('Location: index.php?page=home');
                    exit;
                }
                $controller->manage();
                break;

            case 'create':
                if (!isset($_SESSION['user_id']) || $_SESSION['role_name'] !== 'ADMIN') {
                    $_SESSION['error'] = "Bạn không có quyền truy cập";
                    header('Location: index.php?page=home');
                    exit;
                }
                $controller->create();
                break;

            case 'edit':
                if (!isset($_SESSION['user_id']) || $_SESSION['role_name'] !== 'ADMIN') {
                    $_SESSION['error'] = "Bạn không có quyền truy cập";
                    header('Location: index.php?page=home');
                    exit;
                }
                $controller->edit();
                break;

            case 'delete':
                if (!isset($_SESSION['user_id']) || $_SESSION['role_name'] !== 'ADMIN') {
                    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                    exit;
                }
                $controller->delete();
                break;

            default:
                $controller->index();
        }
        break;

    // ✅ BACKWARD COMPATIBILITY (Giữ lại để tương thích code cũ)
    case 'post-like':
        require_once 'controllers/PostController.php';
        $controller = new PostController();
        $controller->toggleLike();
        break;

    case 'post-comment':
        require_once 'controllers/PostController.php';
        $controller = new PostController();
        $controller->addComment();
        break;
    // Home Page

    // Home Page
    case 'home':
    default:
        if (isLoggedIn()) {
            header('Location: index.php?page=dashboard'); // Sửa lại
            exit;
        } else {
            include 'views/home/index.php';
        }
        break;

    // Dashboard
    case 'dashboard':
        require_once 'controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;

    // Dashboard admin (truy cập trực tiếp)
    case 'admin-dashboard':
        require_once 'controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->adminDashboard();
        break;
    // ============================================
    // PRODUCT & SERVICE ROUTES (SẢN PHẨM & DỊCH VỤ)
    // ============================================

    // Products
    case 'products':
        require_once 'controllers/ProductController.php';
        $controller = new ProductController();

        $action = $_GET['action'] ?? 'index';

        switch ($action) {
            case 'index':
                $controller->index();
                break;

            case 'detail':
                $controller->detail(); // ✅ Không truyền tham số
                break;

            case 'search':
                $controller->search();
                break;

            case 'add-to-cart':
                $controller->addToCart();
                break;

            default:
                // ✅ Nếu có ID thì hiển thị detail
                if (isset($_GET['id'])) {
                    $controller->detail();
                } else {
                    $controller->index();
                }
        }
        break;

    // Services
    case 'services':
        require_once 'controllers/ServiceController.php';
        $controller = new ServiceController();

        $action = $_GET['action'] ?? 'index';

        switch ($action) {
            case 'index':
                $controller->index();
                break;

            case 'detail':
                $controller->detail($_GET['id'] ?? null);
                break;

            case 'add-to-cart':
                $controller->addToCart();
                break;

            default:
                $controller->index();
        }
        break;

    // Cart
    case 'cart':
        require_once 'controllers/CartController.php';
        $controller = new CartController();

        $action = $_GET['action'] ?? 'index';

        switch ($action) {
            case 'index':
                $controller->index();
                break;

            case 'update':
                $controller->update();
                break;

            case 'remove':
                $controller->remove();
                break;

            case 'checkout':
                $controller->checkout();
                break;

            default:
                $controller->index();
        }
        break;

    // Orders
    case 'orders':
        require_once 'controllers/OrderController.php';
        $controller = new OrderController();

        $action = $_GET['action'] ?? 'index';

        switch ($action) {
            case 'index':
                $controller->index();
                break;

            case 'detail':
                $controller->detail($_GET['id'] ?? null);
                break;

            case 'cancel':
                $controller->cancel();
                break;

            default:
                $controller->index();
        }
        break;

    // Categories
    case 'categories':
        require_once 'controllers/CategoryController.php';
        $controller = new CategoryController();
        $controller->index();
        break;
}
