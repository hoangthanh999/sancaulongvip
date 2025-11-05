<?php
require_once 'config/database.php';
require_once 'helpers/functions.php';
require_once 'helpers/session.php';

// Xử lý form đăng ký
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate
    $errors = [];

    if (empty($name)) {
        $errors[] = 'Vui lòng nhập họ tên';
    }

    if (empty($email) || !isValidEmail($email)) {
        $errors[] = 'Email không hợp lệ';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự';
    }

    if ($password !== $confirm_password) {
        $errors[] = 'Mật khẩu xác nhận không khớp';
    }

    // Kiểm tra email đã tồn tại
    if (empty($errors)) {
        $database = new Database();  // ✅ SỬA Ở ĐÂY
        $db = $database->getConnection();

        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errors[] = 'Email đã được sử dụng';
        }
    }

    // Nếu không có lỗi, tạo tài khoản
    if (empty($errors)) {
        try {
            // Lấy role_id của USER
            $stmt = $db->prepare("SELECT id FROM roles WHERE role_name = 'USER'");
            $stmt->execute();
            $role = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$role) {
                throw new Exception('Không tìm thấy role USER');
            }

            $role_id = $role['id'];
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $stmt = $db->prepare("
                INSERT INTO users (name, email, phone, password, role_id, status, created_at, updated_at) 
                VALUES (?, ?, ?, ?, ?, 'ACTIVE', NOW(), NOW())
            ");

            $stmt->execute([
                $name,
                $email,
                $phone,
                $hashed_password,
                $role_id
            ]);

            setFlashMessage('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
            redirect('index.php?page=login');
        } catch (Exception $e) {
            setFlashMessage('danger', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    } else {
        setFlashMessage('danger', implode('<br>', $errors));
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - Badminton Court Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="views/layouts/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="views/layouts/favicon.ico" type="image/x-icon">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
        }

        .register-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
        }

        .register-left {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .register-left i {
            font-size: 80px;
            margin-bottom: 30px;
        }

        .register-right {
            padding: 60px 40px;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="register-card">
            <div class="row g-0">
                <!-- Left Side -->
                <div class="col-md-5 register-left">
                    <i class="fas fa-user-plus"></i>
                    <h2 class="fw-bold mb-3">Tham gia ngay!</h2>
                    <p class="lead">Tạo tài khoản để bắt đầu đặt sân</p>
                    <ul class="list-unstyled mt-4 text-start">
                        <li class="mb-2"><i class="fas fa-check-circle me-2"></i>Đặt sân nhanh chóng</li>
                        <li class="mb-2"><i class="fas fa-check-circle me-2"></i>Quản lý lịch đặt dễ dàng</li>
                        <li class="mb-2"><i class="fas fa-check-circle me-2"></i>Thanh toán an toàn</li>
                        <li class="mb-2"><i class="fas fa-check-circle me-2"></i>Hỗ trợ 24/7</li>
                    </ul>
                </div>

                <!-- Right Side -->
                <div class="col-md-7 register-right">
                    <h3 class="fw-bold mb-4">Đăng ký tài khoản</h3>

                    <?php displayFlashMessage(); ?>

                    <form method="POST" action="index.php?page=register" id="registerForm">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-user me-2"></i>Họ và tên <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name" class="form-control"
                                    placeholder="Nguyễn Văn A" required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-envelope me-2"></i>Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" name="email" class="form-control"
                                    placeholder="example@email.com" required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-phone me-2"></i>Số điện thoại
                                </label>
                                <input type="tel" name="phone" class="form-control"
                                    placeholder="0123456789">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-lock me-2"></i>Mật khẩu <span class="text-danger">*</span>
                                </label>
                                <input type="password" name="password" class="form-control"
                                    id="password" placeholder="••••••••" minlength="6" required>
                                <small class="text-muted">Tối thiểu 6 ký tự</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-lock me-2"></i>Xác nhận mật khẩu <span class="text-danger">*</span>
                                </label>
                                <input type="password" name="confirm_password" class="form-control"
                                    id="confirmPassword" placeholder="••••••••" required>
                                <div id="passwordError" class="text-danger small mt-1" style="display: none;">
                                    Mật khẩu không khớp
                                </div>
                            </div>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="terms" required>
                            <label class="form-check-label" for="terms">
                                Tôi đồng ý với <a href="#" class="text-decoration-none">Điều khoản sử dụng</a>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary btn-register w-100 mb-3">
                            <i class="fas fa-user-plus me-2"></i>Đăng ký
                        </button>

                        <div class="text-center">
                            <p class="text-muted">
                                Đã có tài khoản?
                                <a href="index.php?page=login" class="text-decoration-none fw-bold">
                                    Đăng nhập ngay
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
    <script>
        // Password validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const errorDiv = document.getElementById('passwordError');

            if (password !== confirmPassword) {
                e.preventDefault();
                errorDiv.style.display = 'block';
                document.getElementById('confirmPassword').classList.add('is-invalid');
            }
        });

        document.getElementById('confirmPassword').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            const errorDiv = document.getElementById('passwordError');

            if (confirmPassword && password !== confirmPassword) {
                errorDiv.style.display = 'block';
                this.classList.add('is-invalid');
            } else {
                errorDiv.style.display = 'none';
                this.classList.remove('is-invalid');
            }
        });
    </script>
</body>

</html>