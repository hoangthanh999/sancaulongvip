<?php
// File: helpers/functions.php

// ============================================
// CURRENCY & DATE FORMAT
// ============================================

function formatCurrency($amount) {
    return number_format($amount, 0, ',', '.') . 'đ';
}

function formatDate($date, $format = 'd/m/Y') {
    return date($format, strtotime($date));
}

function formatTime($time) {
    return date('H:i', strtotime($time));
}

function sanitize($value) {
    if (!isset($value)) return '';
    return trim(htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'));
}

// ============================================
// STATUS HELPERS
// ============================================

function getStatusBadge($status) {
    $badges = [
        'PENDING' => 'warning',
        'CONFIRMED' => 'success',
        'CANCELLED' => 'danger',
        'COMPLETED' => 'info',
        'NO_SHOW' => 'secondary',
        'ACTIVE' => 'success',
        'INACTIVE' => 'secondary',
        'MAINTENANCE' => 'warning'
    ];
    
    return $badges[$status] ?? 'secondary';
}

function getStatusText($status) {
    $texts = [
        'PENDING' => 'Chờ xác nhận',
        'CONFIRMED' => 'Đã xác nhận',
        'CANCELLED' => 'Đã hủy',
        'COMPLETED' => 'Hoàn thành',
        'NO_SHOW' => 'Không đến',
        'ACTIVE' => 'Hoạt động',
        'INACTIVE' => 'Không hoạt động',
        'MAINTENANCE' => 'Bảo trì'
    ];
    
    return $texts[$status] ?? $status;
}

// ============================================
// VALIDATION
// ============================================

function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function isValidPhone($phone) {
    return preg_match('/^(0|\+84)[0-9]{9,10}$/', $phone);
}

// ============================================
// UTILITY FUNCTIONS
// ============================================

function generateRandomString($length = 10) {
    return bin2hex(random_bytes($length / 2));
}

function calculateDuration($timeStart, $timeEnd) {
    $start = strtotime($timeStart);
    $end = strtotime($timeEnd);
    return ($end - $start) / 3600;
}

function getDayOfWeekVN($date) {
    $days = [
        'Monday' => 'Thứ 2',
        'Tuesday' => 'Thứ 3',
        'Wednesday' => 'Thứ 4',
        'Thursday' => 'Thứ 5',
        'Friday' => 'Thứ 6',
        'Saturday' => 'Thứ 7',
        'Sunday' => 'Chủ nhật'
    ];
    
    $dayName = date('l', strtotime($date));
    return $days[$dayName] ?? $dayName;
}

function calculateAge($birthdate) {
    $birth = new DateTime($birthdate);
    $today = new DateTime();
    return $today->diff($birth)->y;
}

function truncateText($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . $suffix;
}

function dd($data) {
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    die();
}

// ============================================
// BOOKING HELPERS
// ============================================

function isTimeSlotAvailable($db, $courtId, $date, $timeStart, $timeEnd, $excludeBookingId = null) {
    $query = "
        SELECT COUNT(*) as count
        FROM bookings
        WHERE court_id = ?
        AND date = ?
        AND status NOT IN ('CANCELLED')
        AND (
            (time_start < ? AND time_end > ?)
            OR (time_start < ? AND time_end > ?)
            OR (time_start >= ? AND time_end <= ?)
        )
    ";
    
    $params = [$courtId, $date, $timeEnd, $timeStart, $timeEnd, $timeStart, $timeStart, $timeEnd];
    
    if ($excludeBookingId) {
        $query .= " AND id != ?";
        $params[] = $excludeBookingId;
    }
    
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return $result['count'] == 0;
}

// ============================================
// USER SESSION (THÊM LẠI NẾU CẦN)
// ============================================

if (!function_exists('setUserSession')) {
    function setUserSession($user) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'] ?? null;
        $_SESSION['user_email'] = $user['email'] ?? null;
        $_SESSION['role'] = strtoupper($user['role_name'] ?? 'USER'); // ⚠️ Chuẩn hóa
        
        error_log("✅ setUserSession - Role set to: " . $_SESSION['role']);
    }
}

if (!function_exists('logoutUser')) {
    function logoutUser() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION = [];
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
        header("Location: index.php?page=login");
        exit;
    }
}
?>
