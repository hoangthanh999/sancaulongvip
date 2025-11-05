<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ============================================
// LOAD DEPENDENCIES
// ============================================
require_once 'vendor/autoload.php';
require_once 'config/database.php';
require_once 'helpers/functions.php';
require_once 'helpers/session.php';
require_once 'helpers/middleware.php';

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

// ============================================
// GET ROUTING PARAMETERS
// ============================================
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

// ============================================
// ROUTING LOGIC
// ============================================
try {
    switch ($page) {
        // ============================================
        // AUTH ROUTES
        // ============================================
        case 'login':
            $controller = new AuthController();
            if ($action === 'process') {
                $controller->login();
            } else {
                $controller->showLogin();
            }
            break;

        case 'register':
            $controller = new AuthController();
            if ($action === 'process') {
                $controller->register();
            } else {
                $controller->showRegister();
            }
            break;

        case 'logout':
            $controller = new AuthController();
            $controller->logout();
            break;

        // ============================================
        // PROFILE ROUTES
        // ============================================
        case 'profile':
            $controller = new ProfileController();
            $controller->index();
            break;

        case 'profile-edit':
            $controller = new ProfileController();
            if ($action === 'update') {
                $controller->update();
            } else {
                $controller->edit();
            }
            break;

        case 'change-password':
            $controller = new ProfileController();
            if ($action === 'update') {
                $controller->updatePassword();
            } else {
                $controller->changePassword();
            }
            break;

        case 'upload-avatar':
            $controller = new ProfileController();
            $controller->uploadAvatar();
            break;

        // ============================================
        // DASHBOARD ROUTES
        // ============================================
        case 'dashboard':
            $controller = new DashboardController();
            $controller->index();
            break;

        case 'admin-dashboard':
            requireAdmin(); // ✅ Kiểm tra quyền
            $controller = new AdminDashboardController(); // ⚠️ ĐỔI TÊN
            $controller->index(); // ⚠️ GỌI METHOD index()
            break;

        // ============================================
        // ADMIN - COURTS MANAGEMENT
        // ============================================
        case 'admin-courts':
            requireAdmin();
            $controller = new AdminCourtController();
            $controller->index();
            break;

        case 'admin-courts-create':
            requireAdmin();
            $controller = new AdminCourtController();
            if ($action === 'store') {
                $controller->store();
            } else {
                $controller->create();
            }
            break;

        case 'admin-courts-edit':
            requireAdmin();
            $controller = new AdminCourtController();
            if ($action === 'update') {
                $controller->update();
            } else {
                $controller->edit();
            }
            break;

        case 'admin-courts-delete':
            requireAdmin();
            $controller = new AdminCourtController();
            $controller->delete();
            break;

        case 'admin-courts-detail':
            requireAdmin();
            $controller = new AdminCourtController();
            $controller->detail();
            break;

        case 'admin-courts-pricing':
            requireAdmin();
            $controller = new AdminCourtController();
            $controller->pricing();
            break;

        // ============================================
        // ADMIN - BOOKINGS MANAGEMENT
        // ============================================
        case 'admin-bookings':
            requireAdmin();
            $controller = new AdminBookingController();
            $controller->index();
            break;

        case 'admin-bookings-create':
            requireAdmin();
            $controller = new AdminBookingController();
            if ($action === 'store') {
                $controller->store();
            } else {
                $controller->create();
            }
            break;

        case 'admin-bookings-detail':
            requireAdmin();
            $controller = new AdminBookingController();
            $controller->detail();
            break;

        case 'admin-bookings-update-status':
            requireAdmin();
            $controller = new AdminBookingController();
            $controller->updateStatus();
            break;

        case 'admin-bookings-confirm':
            requireAdmin();
            $controller = new AdminBookingController();
            $controller->confirm();
            break;

        case 'admin-bookings-cancel':
            requireAdmin();
            $controller = new AdminBookingController();
            $controller->cancel();
            break;

        case 'admin-bookings-calendar':
            requireAdmin();
            $controller = new AdminBookingController();
            $controller->calendar();
            break;

        // ============================================
        // ADMIN - USERS MANAGEMENT
        // ============================================
        case 'admin-users':
            requireAdmin();
            $controller = new AdminUserController();
            $controller->index();
            break;

        case 'admin-users-create':
            requireAdmin();
            $controller = new AdminUserController();
            if ($action === 'store') {
                $controller->store();
            } else {
                $controller->create();
            }
            break;

        case 'admin-users-edit':
            requireAdmin();
            $controller = new AdminUserController();
            if ($action === 'update') {
                $controller->update();
            } else {
                $controller->edit();
            }
            break;

        case 'admin-users-delete':
            requireAdmin();
            $controller = new AdminUserController();
            $controller->delete();
            break;

        case 'admin-users-detail':
            requireAdmin();
            $controller = new AdminUserController();
            $controller->detail();
            break;

        // ============================================
        // USER - COURTS
        // ============================================
        case 'courts':
        case 'user-courts':
            $controller = new CourtController();
            $controller->index();
            break;

        case 'courts-detail':
            $controller = new CourtController();
            $controller->detail();
            break;

        case 'courts-check-availability':
            $controller = new CourtController();
            $controller->checkAvailability();
            break;

        case 'courts-available-slots':
            $controller = new CourtController();
            $controller->getAvailableSlots();
            break;

        // ============================================
        // USER - BOOKINGS
        // ============================================
        case 'my-bookings':
        case 'booking-history':
            requireLogin();
            $controller = new BookingController();
            $controller->index();
            break;

        case 'booking-create':
            requireLogin();
            $controller = new BookingController();
            if ($action === 'store') {
                $controller->store();
            } else {
                $controller->create();
            }
            break;

        case 'booking-detail':
            requireLogin();
            $controller = new BookingController();
            $controller->detail();
            break;

        case 'booking-cancel':
        case 'user-bookings-cancel':
            requireLogin();
            $controller = new BookingController();
            $controller->cancel();
            break;

        case 'payment':
            requireLogin();
            $controller = new BookingController();
            if ($action === 'process') {
                $controller->processPayment();
            } else {
                $controller->payment();
            }
            break;

        case 'review':
            requireLogin();
            $controller = new BookingController();
            if ($action === 'submit') {
                $controller->submitReview();
            } else {
                $controller->review();
            }
            break;

        // ============================================
        // CHAT ROUTES
        // ============================================
        case 'chat':
            requireLogin();
            $controller = new ChatController();

            switch ($action) {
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
        // POSTS & NEWS ROUTES
        // ============================================
        case 'posts':
        case 'news':
            $controller = new PostController();

            switch ($action) {
                case 'detail':
                    $controller->detail();
                    break;
                case 'like':
                    requireLogin();
                    $controller->toggleLike();
                    break;
                case 'check_like':
                    $controller->checkLike();
                    break;
                case 'comment':
                    requireLogin();
                    $controller->addComment();
                    break;
                case 'manage':
                    requireAdmin();
                    $controller->manage();
                    break;
                case 'create':
                    requireAdmin();
                    $controller->create();
                    break;
                case 'edit':
                    requireAdmin();
                    $controller->edit();
                    break;
                case 'delete':
                    requireAdmin();
                    $controller->delete();
                    break;
                default:
                    $controller->index();
            }
            break;

        // ✅ Backward compatibility
        case 'post-like':
            requireLogin();
            $controller = new PostController();
            $controller->toggleLike();
            break;

        case 'post-comment':
            requireLogin();
            $controller = new PostController();
            $controller->addComment();
            break;

        // ============================================
        // PRODUCTS & SERVICES ROUTES
        // ============================================
        case 'products':
            $controller = new ProductController();

            switch ($action) {
                case 'detail':
                    $controller->detail();
                    break;
                case 'search':
                    $controller->search();
                    break;
                case 'add-to-cart':
                    requireLogin();
                    $controller->addToCart();
                    break;
                default:
                    if (isset($_GET['id'])) {
                        $controller->detail();
                    } else {
                        $controller->index();
                    }
            }
            break;

        case 'services':
            $controller = new ServiceController();

            switch ($action) {
                case 'detail':
                    $controller->detail($_GET['id'] ?? null);
                    break;
                case 'add-to-cart':
                    requireLogin();
                    $controller->addToCart();
                    break;
                default:
                    $controller->index();
            }
            break;

        // ============================================
        // CART & ORDERS ROUTES
        // ============================================
        case 'cart':
            requireLogin();
            $controller = new CartController();

            switch ($action) {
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

        case 'orders':
            requireLogin();
            $controller = new OrderController();

            switch ($action) {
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

        // ============================================
        // CATEGORIES
        // ============================================


        // ============================================
        // HOME PAGE
        // ============================================
        case 'home':
        default:
            if (isLoggedIn()) {
                header('Location: index.php?page=dashboard');
                exit;
            } else {
                include 'views/home/index.php';
            }
            break;
    }
} catch (Exception $e) {
    // ✅ XỬ LÝ LỖI TOÀN CỤC
    error_log($e->getMessage());
    $_SESSION['error'] = 'Đã xảy ra lỗi: ' . $e->getMessage();
    header('Location: index.php?page=home');
    exit;
}
