<?php
require_once 'models/User.php';
require_once 'helpers/session.php';
require_once 'helpers/middleware.php';

class ProfileController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /** ===============================
     * HIỂN THỊ TRANG THÔNG TIN CÁ NHÂN
     * =============================== */
    public function index()
    {
        try {
            requireCustomer();

            $userId = getUserId();
            $user = $this->userModel->getById($userId);

            if (!$user) {
                setFlashMessage('danger', 'Không tìm thấy thông tin người dùng!');
                logout();
            }

            // Kiểm tra role USER
            if ($user['role_name'] !== 'USER') {
                setFlashMessage('danger', 'Bạn không có quyền truy cập!');
                logout();
            }

            $pageTitle = 'Thông tin cá nhân';
            $page = 'profile';

            include 'views/customer/profile/index.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải trang cá nhân: ' . $e->getMessage());
            redirect('index.php?page=dashboard');
        }
    }

    /** ===============================
     * HIỂN THỊ FORM CHỈNH SỬA
     * =============================== */
    public function edit()
    {
        try {
            requireCustomer();

            $userId = getUserId();
            $user = $this->userModel->getById($userId);

            if (!$user) {
                setFlashMessage('danger', 'Không tìm thấy thông tin người dùng!');
                logout();
            }

            if ($user['role_name'] !== 'USER') {
                setFlashMessage('danger', 'Bạn không có quyền truy cập!');
                logout();
            }

            $pageTitle = 'Chỉnh sửa thông tin';

            include 'views/customer/profile/edit.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải trang chỉnh sửa: ' . $e->getMessage());
            redirect('index.php?page=profile');
        }
    }

    /** ===============================
     * CẬP NHẬT THÔNG TIN CÁ NHÂN
     * =============================== */
    public function update()
    {
        try {
            requireCustomer();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $userId = getUserId();
                $oldUser = $this->userModel->getById($userId);

                if (!$oldUser) {
                    setFlashMessage('danger', 'Không tìm thấy người dùng!');
                    redirect('index.php?page=profile');
                }

                $data = [
                    'name'   => trim($_POST['name'] ?? ''),
                    'phone'  => trim($_POST['phone'] ?? ''),
                    'email'  => $oldUser['email'], // không cho sửa email ở đây
                    'avatar' => $oldUser['avatar'],
                    'status' => $oldUser['status']
                ];

                if (empty($data['name'])) {
                    setFlashMessage('danger', 'Tên không được để trống!');
                    redirect('index.php?page=profile-edit');
                }

                if (!empty($data['phone']) && !preg_match('/^[0-9]{10,15}$/', $data['phone'])) {
                    setFlashMessage('danger', 'Số điện thoại không hợp lệ!');
                    redirect('index.php?page=profile-edit');
                }

                if ($this->userModel->update($userId, $data)) {
                    $_SESSION['user']['name'] = $data['name'];
                    $_SESSION['user']['phone'] = $data['phone'];

                    setFlashMessage('success', 'Cập nhật thành công!');
                    redirect('index.php?page=profile');
                } else {
                    setFlashMessage('danger', 'Cập nhật thất bại!');
                    redirect('index.php?page=profile-edit');
                }
            }
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi cập nhật: ' . $e->getMessage());
            redirect('index.php?page=profile-edit');
        }
    }

    /** ===============================
     * ĐỔI MẬT KHẨU
     * =============================== */
    public function changePassword()
    {
        try {
            requireCustomer();

            $user = $this->userModel->getById(getUserId());

            if (!$user || $user['role_name'] !== 'USER') {
                setFlashMessage('danger', 'Không có quyền truy cập!');
                logout();
            }

            $pageTitle = 'Đổi mật khẩu';

            include 'views/customer/profile/change_password.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải form: ' . $e->getMessage());
            redirect('index.php?page=profile');
        }
    }

    public function updatePassword()
    {
        try {
            requireCustomer();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $userId = getUserId();
                $user = $this->userModel->getById($userId);

                $current = $_POST['current_password'];
                $new = $_POST['new_password'];
                $confirm = $_POST['confirm_password'];

                if (empty($current) || empty($new) || empty($confirm)) {
                    setFlashMessage('danger', 'Vui lòng nhập đầy đủ!');
                    redirect('index.php?page=profile-change-password');
                }

                if ($new !== $confirm) {
                    setFlashMessage('danger', 'Mật khẩu mới không khớp!');
                    redirect('index.php?page=profile-change-password');
                }

                if (!password_verify($current, $user['password'])) {
                    setFlashMessage('danger', 'Mật khẩu hiện tại sai!');
                    redirect('index.php?page=profile-change-password');
                }

                if ($this->userModel->updatePassword($userId, $new)) {
                    setFlashMessage('success', 'Đổi mật khẩu thành công!');
                } else {
                    setFlashMessage('danger', 'Không thể đổi mật khẩu!');
                }

                redirect('index.php?page=profile');
            }
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi đổi mật khẩu: ' . $e->getMessage());
            redirect('index.php?page=profile-change-password');
        }
    }

    /** ===============================
     * UPLOAD ẢNH ĐẠI DIỆN
     * =============================== */
    public function uploadAvatar()
    {
        try {
            requireCustomer();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $userId = getUserId();
                $file = $_FILES['avatar'] ?? null;

                if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
                    setFlashMessage('danger', 'Vui lòng chọn ảnh!');
                    redirect('index.php?page=profile-edit');
                }

                $allowed = ['image/jpeg', 'image/png', 'image/jpg'];

                if (!in_array($file['type'], $allowed)) {
                    setFlashMessage('danger', 'Chỉ chấp nhận JPG, JPEG, PNG!');
                    redirect('index.php?page=profile-edit');
                }

                $uploadDir = 'public/uploads/avatars/';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $user = $this->userModel->getById($userId);

                if (!empty($user['avatar']) && file_exists($uploadDir . $user['avatar'])) {
                    unlink($uploadDir . $user['avatar']);
                }

                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $newFile = 'avatar_' . $userId . '_' . time() . '.' . $ext;
                $path = $uploadDir . $newFile;

                if (move_uploaded_file($file['tmp_name'], $path)) {
                    $this->userModel->update($userId, [
                        'name'   => $user['name'],
                        'email'  => $user['email'],
                        'phone'  => $user['phone'],
                        'avatar' => $newFile,
                        'status' => $user['status']
                    ]);

                    $_SESSION['user']['avatar'] = $newFile;

                    setFlashMessage('success', 'Cập nhật ảnh thành công!');
                } else {
                    setFlashMessage('danger', 'Upload thất bại!');
                }

                redirect('index.php?page=profile-edit');
            }
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi upload: ' . $e->getMessage());
            redirect('index.php?page=profile-edit');
        }
    }
}
?>
