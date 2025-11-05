<?php
require_once 'config/database.php';
require_once 'helpers/functions.php';
require_once 'helpers/session.php';

// Nếu đã đăng nhập, redirect về dashboard
if (isLoggedIn()) {
    redirect('index.php?page=dashboard');
}

// Xử lý form đăng nhập
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        setFlashMessage('danger', 'Vui lòng nhập đầy đủ thông tin');
    } else {
        try {
            $database = new Database();  // ✅ Thay vì Database::getInstance()
            $db = $database->getConnection();

            // Lấy thông tin user kèm role
            $stmt = $db->prepare("
                SELECT u.*, r.role_name 
                FROM users u
                JOIN roles r ON u.role_id = r.id
                WHERE u.email = ? AND u.status = 'ACTIVE'
            ");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                // Đăng nhập thành công
                setUserSession($user);
                setFlashMessage('success', 'Đăng nhập thành công!');

                // Redirect theo role
                if ($user['role_name'] === 'ADMIN' || $user['role_name'] === 'STAFF') {
                    redirect('index.php?page=admin_dashboard');
                } else {
                    redirect('index.php?page=dashboard');
                }
            } else {
                setFlashMessage('danger', 'Email hoặc mật khẩu không đúng');
            }
        } catch (Exception $e) {
            setFlashMessage('danger', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Badminton Court Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
        }

        .login-left {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .login-left i {
            font-size: 80px;
            margin-bottom: 30px;
        }

        .login-right {
            padding: 60px 40px;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
    </style>
    <link rel="icon" href="views/layouts/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="views/layouts/favicon.ico" type="image/x-icon">
</head>

<body>
    <div class="container">
        <div class="login-card">
            <div class="row g-0">
                <!-- Left Side -->
                <div class="col-md-5 login-left">
                    <i class="fas fa-volleyball-ball"></i>
                    <h2 class="fw-bold mb-3">Badminton Court</h2>
                    <p class="lead">Hệ thống đặt sân cầu lông trực tuyến</p>
                    <p class="mt-4">Đặt sân nhanh chóng, tiện lợi và dễ dàng</p>
                </div>

                <!-- Right Side -->
                <div class="col-md-7 login-right">
                    <h3 class="fw-bold mb-4">Đăng nhập</h3>

                    <?php displayFlashMessage(); ?>

                    <form method="POST" action="index.php?page=login">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-envelope me-2"></i>Email
                            </label>
                            <input type="email" name="email" class="form-control form-control-lg"
                                placeholder="example@email.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-lock me-2"></i>Mật khẩu
                            </label>
                            <input type="password" name="password" class="form-control form-control-lg"
                                placeholder="••••••••" required>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">
                                Ghi nhớ đăng nhập
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary btn-login w-100 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập
                        </button>

                        <div class="text-center">
                            <p class="text-muted">
                                Chưa có tài khoản?
                                <a href="index.php?page=register" class="text-decoration-none fw-bold">
                                    Đăng ký ngay
                                </a>
                            </p>
                            <a href="index.php?page=home" class="text-muted text-decoration-none">
                                <i class="fas fa-arrow-left me-2"></i>Quay lại trang chủ
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>