<?php
// File: helpers/middleware.php

require_once __DIR__ . '/session.php';

/**
 * Require Admin hoặc Staff
 */
function requireAdmin() {
    if (!isLoggedIn()) {
        setFlashMessage('danger', 'Vui lòng đăng nhập!');
        redirect('index.php?page=login');
        exit();
    }
    
    $role = getUserRole();
    error_log("🔍 requireAdmin() - Role: " . $role);

    if ($role !== 'ADMIN' && $role !== 'STAFF') {
        setFlashMessage('danger', 'Bạn không có quyền truy cập trang này!');
        redirect('index.php?page=home'); // ⚠️ QUAN TRỌNG: về home, không về admin-dashboard
        exit();
    }
}

/**
 * Require Staff
 */
function requireStaff() {
    if (!isLoggedIn()) {
        setFlashMessage('danger', 'Vui lòng đăng nhập!');
        redirect('index.php?page=login');
        exit();
    }
    
    $role = getUserRole();
    if ($role !== 'ADMIN' && $role !== 'STAFF') {
        setFlashMessage('danger', 'Bạn không có quyền truy cập!');
        redirect('index.php?page=home');
        exit();
    }
}

/**
 * Require Customer (bất kỳ user nào đã login)
 */
function requireCustomer() {
    if (!isLoggedIn()) {
        setFlashMessage('danger', 'Vui lòng đăng nhập!');
        redirect('index.php?page=login');
        exit();
    }
}
?>
