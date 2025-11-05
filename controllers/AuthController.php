<?php
require_once 'models/User.php';
require_once 'config/database.php';
require_once 'helpers/functions.php';

class AuthController
{
    private $db;
    private $userModel;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->userModel = new User();
    }
    // Hiển thị trang đăng nhập
    public function showLogin() {
        try {
            if (isLoggedIn()) {
                redirect('index.php?page=dashboard');
            }
            include 'views/auth/login.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải trang đăng nhập: ' . $e->getMessage());
            include 'views/errors/500.php'; // Giả sử view lỗi tồn tại
        }
    }
    
    // Hiển thị trang đăng ký
    public function showRegister() {
        try {
            if (isLoggedIn()) {
                redirect('index.php?page=dashboard');
            }
            include 'views/auth/register.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải trang đăng ký: ' . $e->getMessage());
            include 'views/errors/500.php'; // Giả sử view lỗi tồn tại
        }
    }
    
    // Xử lý đăng nhập
    public function login() {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $email = sanitize($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                
                // Validate
                if (empty($email) || empty($password)) {
                    setFlashMessage('danger', 'Vui lòng nhập đầy đủ thông tin!');
                    redirect('index.php?page=login');
                }

                if (!isValidEmail($email)) {
                    setFlashMessage('danger', 'Email không hợp lệ!');
                    redirect('index.php?page=login');
                }
                
                // Lấy user từ database (JOIN với roles để lấy role_name)
                $stmt = $this->db->prepare("
                    SELECT u.*, r.role_name 
                    FROM users u 
                    JOIN roles r ON u.role_id = r.id 
                    WHERE u.email = :email AND u.deleted_at IS NULL
                ");
                $stmt->execute(['email' => $email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Kiểm tra user, password và status
                if ($user && password_verify($password, $user['password']) && $user['status'] === 'ACTIVE') {
                    // Cập nhật last_login
                    $updateStmt = $this->db->prepare("UPDATE users SET last_login = NOW() WHERE id = :id");
                    $updateStmt->execute(['id' => $user['id']]);
                    
                    // Lưu vào session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['role_id'] = $user['role_id'];
                    $_SESSION['role_name'] = $user['role_name'];
                    $_SESSION['user_status'] = $user['status'];
$_SESSION['user_phone'] = $user['phone'];
$_SESSION['user_avatar'] = $user['avatar'];
$_SESSION['user_created_at'] = $user['created_at'];
                    
                    // Redirect theo role
                    if (in_array($user['role_name'], ['ADMIN', 'MANAGER', 'STAFF'])) {
                        setFlashMessage('success', 'Đăng nhập thành công!');
                        redirect('index.php?page=dashboard');
                    } else {
                        setFlashMessage('success', 'Đăng nhập thành công!');
                        redirect('index.php?page=dashboard');
                    }
                } else {
                    setFlashMessage('danger', 'Email, mật khẩu không đúng hoặc tài khoản bị khóa!');
                    redirect('index.php?page=login');
                }
            } else {
                $this->showLogin();
            }
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi đăng nhập: ' . $e->getMessage());
            redirect('index.php?page=login');
        }
    }

    // Xử lý đăng ký
    public function register() {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $name = sanitize($_POST['name'] ?? '');
                $email = sanitize($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                $confirmPassword = $_POST['confirm_password'] ?? '';
                $phone = sanitize($_POST['phone'] ?? '');
                
                // Validate
                if (empty($name) || empty($email) || empty($password)) {
                    throw new Exception('Vui lòng nhập đầy đủ thông tin!');
                }

                if (!isValidEmail($email)) {
                    throw new Exception('Email không hợp lệ!');
                }

                if (strlen($password) < 6) {
                    throw new Exception('Mật khẩu phải có ít nhất 6 ký tự!');
                }

                if ($password !== $confirmPassword) {
                    throw new Exception('Mật khẩu xác nhận không khớp!');
                }

                if (!empty($phone) && !preg_match('/^[0-9]{10,15}$/', $phone)) {
                    throw new Exception('Số điện thoại không hợp lệ!');
                }
                
                // Check email exists
                if ($this->userModel->getUserByEmail($email)) {
                    throw new Exception('Email đã được sử dụng!');
                }
                
                // Get USER role
                $roleQuery = $this->db->prepare("SELECT id FROM roles WHERE role_name = 'USER' LIMIT 1");
                $roleQuery->execute();
                $role = $roleQuery->fetch(PDO::FETCH_ASSOC);
                
                if (!$role) {
                    throw new Exception('Không tìm thấy vai trò người dùng!');
                }
                
                // Create user
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                
                $data = [
                    'name' => $name,
                    'email' => $email,
                    'password' => $hashedPassword,
                    'phone' => $phone,
                    'role_id' => $role['id'],
                    'status' => 'ACTIVE' // Hoặc 'PENDING_VERIFICATION' nếu cần xác thực email
                ];
                
                if ($this->userModel->create($data)) {
                    setFlashMessage('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
                    redirect('index.php?page=login');
                } else {
                    throw new Exception('Không thể tạo tài khoản!');
                }
            } else {
                $this->showRegister();
            }
        } catch (Exception $e) {
            setFlashMessage('danger', $e->getMessage());
            redirect('index.php?page=register');
        }
    }
    
    // Xử lý đăng xuất
    public function logout() {
        try {
            session_destroy();
            setFlashMessage('success', 'Đăng xuất thành công!');
            redirect('index.php?page=home');
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi đăng xuất: ' . $e->getMessage());
            redirect('index.php?page=dashboard');
        }
    }
}
?>
