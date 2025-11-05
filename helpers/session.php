<?php
// File: helpers/session.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// SESSION & AUTH FUNCTIONS
// ============================================

// Kiểm tra user đã đăng nhập chưa
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Lấy thông tin user hiện tại
function getCurrentUser() {
    if (!isLoggedIn()) return null;

    return [
        'id' => $_SESSION['user_id'] ?? null,
        'name' => $_SESSION['user_name'] ?? null,
        'email' => $_SESSION['user_email'] ?? null,
        'role' => $_SESSION['role_name'] ?? null,
        'role_id' => $_SESSION['role_id'] ?? null,
        'status' => $_SESSION['user_status'] ?? null,
        'phone' => $_SESSION['user_phone'] ?? null,
        'avatar' => $_SESSION['user_avatar'] ?? null,
        'created_at' => $_SESSION['user_created_at'] ?? null
    ];
}


// Lấy user ID
function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

// Lấy user role
/**
 * 🔹 Lấy role name (ADMIN / STAFF / USER) của user hiện tại
 */
function getUserRole() {
    // Trường hợp session đơn giản (role)
    if (isset($_SESSION['role'])) {
        return $_SESSION['role'];
    }

    // Trường hợp lưu dạng mảng user
    if (isset($_SESSION['user']['role_name'])) {
        return $_SESSION['user']['role_name'];
    }

    if (isset($_SESSION['user']['role_id'])) {
        require_once __DIR__ . '/../config/database.php';
        $db = (new Database())->getConnection();

        $stmt = $db->prepare("SELECT role_name FROM roles WHERE id = :id");
        $stmt->bindParam(':id', $_SESSION['user']['role_id'], PDO::PARAM_INT);
        $stmt->execute();
        $role = $stmt->fetchColumn();

        $_SESSION['user']['role_name'] = $role;
        return $role;
    }

    return null;
}


// ============================================
// ROLE CHECK FUNCTIONS
// ============================================

// Kiểm tra có phải admin không


// Kiểm tra có phải staff không
function isStaff() {
    $role = getUserRole();
    return $role === 'STAFF';
}


// ============================================
// REQUIRE FUNCTIONS (WITH REDIRECT)
// ============================================

// Kiểm tra đăng nhập (redirect nếu chưa đăng nhập)
function requireLogin() {
    if (!isLoggedIn()) {
        setFlashMessage('error', 'Vui lòng đăng nhập để tiếp tục');
        redirect('index.php?page=login');
        exit;
    }
}


function requireRole($allowedRoles = []) {
    requireLogin();
    
    $userRole = getUserRole();
    
    if (!in_array($userRole, $allowedRoles)) {
        setFlashMessage('error', 'Bạn không có quyền truy cập trang này');
        redirect('index.php?page=dashboard');
        exit;
    }
}

// ============================================
// PERMISSION FUNCTIONS
// ============================================

// Check if user has permission
function hasPermission($permission) {
    $userRole = getUserRole();
    
    $permissions = [
        'ADMIN' => ['*'],
        'STAFF' => ['view_bookings', 'manage_bookings', 'view_courts', 'manage_courts', 'view_users'],
        'USER' => ['view_own_bookings', 'create_booking', 'cancel_own_booking']
    ];
    
    if (isset($permissions[$userRole])) {
        return in_array('*', $permissions[$userRole]) || in_array($permission, $permissions[$userRole]);
    }
    
    return false;
}

// ============================================
// LOGOUT FUNCTION
// ============================================

// Đăng xuất
function logout() {
    session_unset();
    session_destroy();
    header('Location: index.php?page=login');
    exit;
}

// ============================================
// REDIRECT & FLASH MESSAGE FUNCTIONS
// ============================================

// Redirect with message
function redirect($url, $message = '', $type = 'success') {
    if ($message) {
        setFlashMessage($type, $message);
    }
    
    // Xử lý URL
    if (strpos($url, 'http') === 0 || strpos($url, 'index.php') === 0) {
        header("Location: $url");
    } else {
        header("Location: index.php?page=$url");
    }
    exit;
}

// Set flash message
function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

// Get flash message
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $flash;
    }
    return null;
}

// Display flash message (Bootstrap 5)
function displayFlashMessage() {
    $flash = getFlashMessage();
    
    if ($flash) {
        $alertClass = [
            'success' => 'alert-success',
            'error' => 'alert-danger',
            'danger' => 'alert-danger',
            'warning' => 'alert-warning',
            'info' => 'alert-info'
        ];
        
        $type = $flash['type'];
        $message = $flash['message'];
        $class = $alertClass[$type] ?? 'alert-info';
        
        echo '<div class="alert ' . $class . ' alert-dismissible fade show" role="alert">';
        echo htmlspecialchars($message);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        echo '</div>';
    }
}

// Display inline flash (for specific types)
function displayFlash($type = null) {
    if ($type) {
        if (isset($_SESSION[$type])) {
            $message = $_SESSION[$type];
            unset($_SESSION[$type]);
            
            $alertClass = [
                'success' => 'alert-success',
                'error' => 'alert-danger',
                'warning' => 'alert-warning',
                'info' => 'alert-info'
            ];
            
            $class = $alertClass[$type] ?? 'alert-info';
            
            echo '<div class="alert ' . $class . ' alert-dismissible fade show" role="alert">';
            echo htmlspecialchars($message);
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            echo '</div>';
        }
    } else {
        displayFlashMessage();
    }
}
