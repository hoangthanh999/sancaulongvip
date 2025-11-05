<?php
// Đảm bảo session đã start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header('Location: index.php?page=login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Admin Dashboard') ?> - Badminton Management</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="views/layouts/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="views/layouts/favicon.ico" type="image/x-icon">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/admin.css">

    <style>
        /* Đảm bảo CSS cơ bản hoạt động */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 260px;
            background: #2c3e50;
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s;
            z-index: 1000;
        }

        .admin-sidebar.collapsed {
            margin-left: -260px;
        }

        .admin-content {
            flex: 1;
            margin-left: 260px;
            transition: all 0.3s;
            background: #f8f9fa;
        }

        .admin-sidebar.collapsed~.admin-content {
            margin-left: 0;
        }

        .admin-header {
            background: white;
            padding: 15px 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-body {
            padding: 20px;
        }

        .admin-footer {
            background: white;
            padding: 15px 20px;
            text-align: center;
            border-top: 1px solid #dee2e6;
        }

        .btn-toggle-sidebar {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            padding: 5px 10px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .btn-icon {
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            position: relative;
        }

        .btn-icon .badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 10px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            background: none;
            border: none;
            cursor: pointer;
        }

        .user-profile img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
</head>

<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <?php
        $sidebarPath = __DIR__ . '/admin_sidebar.php';
        if (file_exists($sidebarPath)) {
            include $sidebarPath;
        } else {
            echo '<!-- ⚠️ Sidebar file not found: ' . htmlspecialchars($sidebarPath) . ' -->';
        }
        ?>

        <!-- Main Content -->
        <div class="admin-content">
            <!-- Top Header -->
            <header class="admin-header">
                <div class="header-left">
                    <button class="btn-toggle-sidebar" id="toggleSidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h4 class="page-title mb-0"><?= htmlspecialchars($title ?? 'Dashboard') ?></h4>
                </div>

                <div class="header-right">
                    <!-- Notifications -->
                    <div class="dropdown">
                        <button class="btn-icon" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-bell"></i>
                            <span class="badge">3</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <h6 class="dropdown-header">Thông báo</h6>
                            </li>
                            <li><a class="dropdown-item" href="index.php?page=admin-bookings&status=PENDING">
                                    <i class="fas fa-calendar text-primary"></i>
                                    Có 3 booking mới chờ xác nhận
                                </a></li>
                        </ul>
                    </div>

                    <!-- User Profile -->
                    <div class="dropdown">
                        <button class="user-profile" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="<?= htmlspecialchars($_SESSION['user_avatar'] ?? '/assets/images/default-avatar.png') ?>" alt="Avatar">
                            <span><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="index.php?page=profile">
                                    <i class="fas fa-user"></i> Hồ sơ
                                </a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="index.php?page=logout">
                                    <i class="fas fa-sign-out-alt"></i> Đăng xuất
                                </a></li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            <?php
            if (function_exists('getFlashMessage')) {
                $flash = getFlashMessage();
                if ($flash):
            ?>
                    <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : htmlspecialchars($flash['type']) ?> alert-dismissible fade show m-3" role="alert">
                        <?= htmlspecialchars($flash['message']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
            <?php
                endif;
            }
            ?>

            <!-- Page Content -->
            <div class="admin-body">