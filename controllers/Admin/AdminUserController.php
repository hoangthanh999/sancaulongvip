<?php
require_once 'models/User.php';
require_once 'helpers/session.php';
require_once 'helpers/middleware.php';

class AdminUserController
{
    private $userModel;

    public function __construct()
    {
        try {
            $this->userModel = new User();
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi khởi tạo model: ' . $e->getMessage());
            redirect('index.php?page=admin-dashboard');
        }
    }

    // Hiển thị danh sách người dùng
    public function index()
    {
        requireAdmin();

        try {
            $users = $this->userModel->getAll() ?? [];

            $pageTitle = 'Quản lý người dùng';
            $page = 'admin-users';

            include 'views/admin/users/index.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải danh sách người dùng: ' . $e->getMessage());
            redirect('index.php?page=admin-dashboard');
        }
    }

    // Hiển thị form thêm người dùng
    public function create()
    {
        requireAdmin();

        $pageTitle = 'Thêm người dùng';
        $page = 'admin-users';

        include 'views/admin/users/create.php';
    }

    // Xử lý thêm người dùng
    public function store()
    {
        requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => sanitize($_POST['name'] ?? ''),
                'email' => sanitize($_POST['email'] ?? ''),
                'password' => $_POST['password'] ?? '',
                'phone' => sanitize($_POST['phone'] ?? ''),
                'role_id' => sanitize($_POST['role_id'] ?? 4) // Default to USER role
            ];

            // Validation
            if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
                setFlashMessage('danger', 'Vui lòng nhập đầy đủ thông tin!');
                redirect('index.php?page=admin-users-create');
            }

            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                setFlashMessage('danger', 'Email không hợp lệ!');
                redirect('index.php?page=admin-users-create');
            }

            // Kiểm tra role_id hợp lệ (dựa trên table roles)
            if (!in_array($data['role_id'], [1, 2, 3, 4])) { // ADMIN, MANAGER, STAFF, USER
                setFlashMessage('danger', 'Vai trò không hợp lệ!');
                redirect('index.php?page=admin-users-create');
            }

            try {
                if ($this->userModel->register($data)) {
                    setFlashMessage('success', 'Thêm người dùng thành công!');
                    redirect('index.php?page=admin-users');
                } else {
                    setFlashMessage('danger', 'Thêm người dùng thất bại!');
                    redirect('index.php?page=admin-users-create');
                }
            } catch (Exception $e) {
                setFlashMessage('danger', 'Lỗi thêm người dùng: ' . $e->getMessage());
                redirect('index.php?page=admin-users-create');
            }
        }
    }

    // Hiển thị form sửa người dùng
    public function edit()
    {
        requireAdmin();

        $id = $_GET['id'] ?? null;

        if (!$id) {
            setFlashMessage('danger', 'Không tìm thấy người dùng!');
            redirect('index.php?page=admin-users');
        }

        try {
            $user = $this->userModel->getById($id);

            if (!$user) {
                setFlashMessage('danger', 'Không tìm thấy người dùng!');
                redirect('index.php?page=admin-users');
            }

            $pageTitle = 'Sửa thông tin người dùng';
            $page = 'admin-users';

            include 'views/admin/users/edit.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải form sửa người dùng: ' . $e->getMessage());
            redirect('index.php?page=admin-users');
        }
    }

    // Xử lý cập nhật người dùng
    public function update()
    {
        requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;

            if (!$id) {
                setFlashMessage('danger', 'Không tìm thấy người dùng!');
                redirect('index.php?page=admin-users');
            }

            $data = [
                'name' => sanitize($_POST['name'] ?? ''),
                'email' => sanitize($_POST['email'] ?? ''),
                'phone' => sanitize($_POST['phone'] ?? ''),
                'address' => sanitize($_POST['address'] ?? ''),
                'status' => sanitize($_POST['status'] ?? 'ACTIVE'),
                'role_id' => (int)($_POST['role_id'] ?? 3)
            ];

            // Xử lý mật khẩu
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if (!empty($newPassword)) {
                if ($newPassword !== $confirmPassword) {
                    setFlashMessage('danger', 'Mật khẩu xác nhận không khớp!');
                    redirect('index.php?page=admin-users-edit&id=' . $id);
                }

                if (strlen($newPassword) < 6) {
                    setFlashMessage('danger', 'Mật khẩu phải có ít nhất 6 ký tự!');
                    redirect('index.php?page=admin-users-edit&id=' . $id);
                }

                $data['password'] = $newPassword;
            }

            // Validation
            if (empty($data['name']) || empty($data['email'])) {
                setFlashMessage('danger', 'Vui lòng nhập đầy đủ thông tin!');
                redirect('index.php?page=admin-users-edit&id=' . $id);
            }

            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                setFlashMessage('danger', 'Email không hợp lệ!');
                redirect('index.php?page=admin-users-edit&id=' . $id);
            }

            $validStatuses = ['ACTIVE', 'BANNED', 'INACTIVE', 'PENDING_VERIFICATION'];
            if (!in_array($data['status'], $validStatuses)) {
                setFlashMessage('danger', 'Trạng thái không hợp lệ!');
                redirect('index.php?page=admin-users-edit&id=' . $id);
            }

            try {
                if ($this->userModel->update($id, $data)) {
                    setFlashMessage('success', 'Cập nhật người dùng thành công!');
                    redirect('index.php?page=admin-users');
                } else {
                    setFlashMessage('danger', 'Cập nhật người dùng thất bại!');
                    redirect('index.php?page=admin-users-edit&id=' . $id);
                }
            } catch (Exception $e) {
                setFlashMessage('danger', 'Lỗi cập nhật người dùng: ' . $e->getMessage());
                redirect('index.php?page=admin-users-edit&id=' . $id);
            }
        }
    }



    // Xóa người dùng
    public function delete()
    {
        requireAdmin();

        $id = $_GET['id'] ?? null;

        if (!$id) {
            setFlashMessage('danger', 'Không tìm thấy người dùng!');
            redirect('index.php?page=admin-users');
        }

        // Không cho xóa chính mình
        if ($id == getUserId()) {
            setFlashMessage('danger', 'Không thể xóa tài khoản của chính mình!');
            redirect('index.php?page=admin-users');
        }

        try {
            if ($this->userModel->delete($id)) {
                setFlashMessage('success', 'Xóa người dùng thành công!');
            } else {
                setFlashMessage('danger', 'Xóa người dùng thất bại!');
            }

            redirect('index.php?page=admin-users');
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi xóa người dùng: ' . $e->getMessage());
            redirect('index.php?page=admin-users');
        }
    }

    /**
     * Xem chi tiết người dùng
     */
    public function detail()
    {
        requireAdmin();

        $id = $_GET['id'] ?? null;

        if (!$id) {
            setFlashMessage('danger', 'Không tìm thấy người dùng!');
            redirect('index.php?page=admin-users');
        }

        try {
            $user = $this->userModel->getById($id);

            if (!$user) {
                setFlashMessage('danger', 'Người dùng không tồn tại!');
                redirect('index.php?page=admin-users');
            }

            // Lấy bookings từ Model
            $bookings = $this->userModel->getBookingsByUserId($id);

            $pageTitle = 'Chi tiết người dùng';
            $page = 'admin-users';

            include 'views/admin/users/detail.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải chi tiết người dùng: ' . $e->getMessage());
            redirect('index.php?page=admin-users');
        }
    }

    // ❌ XÓA HOÀN TOÀN method getBookingsByUserId() ở đây
    // ← Dấu } cuối cùng của class



    /**
     * Lấy danh sách bookings của user
     */
}
