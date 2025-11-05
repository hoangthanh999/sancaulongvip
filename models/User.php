<?php
// KHÔNG dùng namespace, KHÔNG dùng autoload
// Gọi file database thủ công
require_once __DIR__ . '/../config/database.php';

/**
 * Class User
 * Quản lý người dùng hệ thống (users table)
 */
class User
{
    private $conn;
    private $table_name = "users";

    public function __construct()
    {
        try {
            $database = new Database();
            $this->conn = $database->getConnection();
        } catch (Exception $e) {
            error_log("User constructor error: " . $e->getMessage());
            throw new Exception("Không thể kết nối database");
        }
    }

    /* ======================================================
     * ĐĂNG NHẬP
     * ====================================================== */
    public function login($email, $password)
    {
        try {
            $query = "SELECT u.*, r.role_name 
                      FROM {$this->table_name} u
                      LEFT JOIN roles r ON u.role_id = r.id
                      WHERE u.email = :email 
                        AND u.status = 'ACTIVE' 
                        AND u.deleted_at IS NULL
                      LIMIT 1";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                if (password_verify($password, $user['password'])) {
                    $this->updateLastLogin($user['id']);
                    return $user;
                }
            }
            return false;
        } catch (Exception $e) {
            error_log("Lỗi đăng nhập: " . $e->getMessage());
            return false;
        }
    }

    /* ======================================================
     * ĐĂNG KÝ USER MỚI
     * ====================================================== */
    public function register($data)
    {
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Email không hợp lệ.'];
        }
        if ($this->isEmailExists($data['email'])) {
            return ['success' => false, 'message' => 'Email đã tồn tại.'];
        }
        if (!empty($data['phone']) && $this->isPhoneExists($data['phone'])) {
            return ['success' => false, 'message' => 'Số điện thoại đã tồn tại.'];
        }

        try {
            $query = "INSERT INTO {$this->table_name}
                      (name, email, password, phone, avatar, role_id, status, created_at)
                      VALUES (:name, :email, :password, :phone, :avatar, :role_id, 'PENDING_VERIFICATION', NOW())";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':name', $data['name'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $data['email'], PDO::PARAM_STR);
            $stmt->bindParam(':password', password_hash($data['password'], PASSWORD_DEFAULT), PDO::PARAM_STR);
            $stmt->bindParam(':phone', $data['phone'], PDO::PARAM_STR);
            $stmt->bindParam(':avatar', $data['avatar'] ?? null, PDO::PARAM_STR);
            $stmt->bindParam(':role_id', $data['role_id'], PDO::PARAM_INT);

            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Đăng ký thành công.'];
            } else {
                return ['success' => false, 'message' => 'Lỗi khi đăng ký.'];
            }
        } catch (Exception $e) {
            error_log("Lỗi đăng ký: " . $e->getMessage());
            return ['success' => false, 'message' => 'Lỗi hệ thống.'];
        }
    }

    /* ======================================================
     * LẤY DANH SÁCH USER
     * ====================================================== */
    public function getAll()
    {
        try {
            $query = "SELECT u.*, r.role_name 
                      FROM {$this->table_name} u
                      LEFT JOIN roles r ON u.role_id = r.id
                      WHERE u.deleted_at IS NULL
                      ORDER BY u.created_at DESC";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Lỗi lấy danh sách user: " . $e->getMessage());
            return [];
        }
    }

    /* ======================================================
     * LẤY USER THEO ID
     * ====================================================== */

    public function getById($id)
    {
        if (!is_numeric($id) || $id <= 0) {
            return false;
        }

        try {
            // ✅ Thêm address vào SELECT
            $query = "SELECT u.*, r.role_name 
                  FROM {$this->table_name} u
                  LEFT JOIN roles r ON u.role_id = r.id
                  WHERE u.id = :id 
                    AND u.deleted_at IS NULL
                  LIMIT 1";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // ✅ Đảm bảo các field luôn tồn tại (tránh undefined key)
            if ($user) {
                $user['address'] = $user['address'] ?? '';
                $user['phone'] = $user['phone'] ?? '';
                $user['avatar'] = $user['avatar'] ?? '';
            }

            return $user;
        } catch (Exception $e) {
            error_log("Lỗi lấy user theo ID: " . $e->getMessage());
            return false;
        }
    }

    /* ======================================================
     * CẬP NHẬT THÔNG TIN USER
     * ====================================================== */
    public function update($id, $data)
    {
        if (!is_numeric($id) || $id <= 0) {
            return false;
        }

        try {
            $params = [
                ':id' => (int)$id,
                ':name' => $data['name'] ?? '',
                ':email' => $data['email'] ?? '',
                ':phone' => $data['phone'] ?? '',
                ':address' => $data['address'] ?? '',
                ':role_id' => (int)($data['role_id'] ?? 3),
                ':status' => $data['status'] ?? 'ACTIVE'
            ];

            $query = "UPDATE {$this->table_name}
                  SET name = :name,
                      email = :email,
                      phone = :phone,
                      address = :address,
                      role_id = :role_id,
                      status = :status";

            if (!empty($data['password'])) {
                $query .= ", password = :password";
                $params[':password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            }

            $query .= ", updated_at = NOW()
                   WHERE id = :id AND deleted_at IS NULL";

            $stmt = $this->conn->prepare($query);
            return $stmt->execute($params);
        } catch (Exception $e) {
            error_log("Error updating user: " . $e->getMessage());
            return false;
        }
    }




    /* ======================================================
     * XÓA MỀM USER
     * ====================================================== */
    public function delete($id)
    {
        if (!is_numeric($id) || $id <= 0) {
            return false;
        }

        try {
            $stmt = $this->conn->prepare(
                "UPDATE {$this->table_name} 
                 SET deleted_at = NOW() 
                 WHERE id = :id AND deleted_at IS NULL"
            );
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (Exception $e) {
            error_log("Lỗi xóa user: " . $e->getMessage());
            return false;
        }
    }

    /* ======================================================
     * PROFILE / PASSWORD
     * ====================================================== */
    public function updatePassword($userId, $newPassword)
    {
        if (!is_numeric($userId) || $userId <= 0 || empty($newPassword)) {
            return false;
        }

        try {
            $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $this->conn->prepare(
                "UPDATE {$this->table_name}
                 SET password = :pw, updated_at = NOW()
                 WHERE id = :id AND deleted_at IS NULL"
            );
            $stmt->bindParam(':pw', $hashed);
            $stmt->bindParam(':id', $userId);
            return $stmt->execute();
        } catch (Exception $e) {
            error_log("Lỗi cập nhật mật khẩu: " . $e->getMessage());
            return false;
        }
    }

    public function verifyPassword($userId, $password)
    {
        if (!is_numeric($userId) || $userId <= 0) {
            return false;
        }

        try {
            $stmt = $this->conn->prepare(
                "SELECT password FROM {$this->table_name}
                 WHERE id = :id AND deleted_at IS NULL"
            );
            $stmt->bindParam(':id', $userId);
            $stmt->execute();

            $r = $stmt->fetch(PDO::FETCH_ASSOC);
            return $r ? password_verify($password, $r['password']) : false;
        } catch (Exception $e) {
            error_log("Lỗi xác minh mật khẩu: " . $e->getMessage());
            return false;
        }
    }

    /* ======================================================
     * CÁC HÀM HỖ TRỢ KHÁC
     * ====================================================== */
    public function updateLastLogin($userId)
    {
        try {
            $stmt = $this->conn->prepare(
                "UPDATE {$this->table_name}
                 SET last_login = NOW()
                 WHERE id = :id AND deleted_at IS NULL"
            );
            $stmt->bindParam(':id', $userId);
            return $stmt->execute();
        } catch (Exception $e) {
            error_log("Lỗi cập nhật last_login: " . $e->getMessage());
            return false;
        }
    }

    public function isEmailExists($email)
    {
        try {
            $stmt = $this->conn->prepare(
                "SELECT COUNT(*) FROM {$this->table_name}
                 WHERE email = :email AND deleted_at IS NULL"
            );
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            return $stmt->fetchColumn() > 0;
        } catch (Exception $e) {
            error_log("Lỗi kiểm tra email: " . $e->getMessage());
            return false;
        }
    }

    public function isPhoneExists($phone)
    {
        try {
            $stmt = $this->conn->prepare(
                "SELECT COUNT(*) FROM {$this->table_name}
                 WHERE phone = :phone AND deleted_at IS NULL"
            );
            $stmt->bindParam(':phone', $phone);
            $stmt->execute();
            return $stmt->fetchColumn() > 0;
        } catch (Exception $e) {
            error_log("Lỗi kiểm tra phone: " . $e->getMessage());
            return false;
        }
    }

    public function getTotalCustomers()
    {
        try {
            $query = "SELECT COUNT(*) as total
                      FROM {$this->table_name} u
                      LEFT JOIN roles r ON u.role_id = r.id
                      WHERE r.role_name = 'USER'
                        AND u.status = 'ACTIVE'
                        AND u.deleted_at IS NULL";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] ?? 0;
        } catch (Exception $e) {
            error_log("Lỗi lấy tổng khách hàng: " . $e->getMessage());
            return 0;
        }
    }
    /**
     * Lấy danh sách bookings của user
     */
    /**
     * Lấy danh sách bookings của user
     */
    public function getBookingsByUserId($userId)
    {
        if (!is_numeric($userId) || $userId <= 0) {
            error_log("Invalid userId: " . var_export($userId, true));
            return [];
        }

        try {
            $query = "SELECT 
                    b.id,
                    b.user_id,
                    b.date,
                    b.time_start,
                    b.time_end,
                    b.total_amount,
                    b.status,
                    b.created_at,
                    c.name as court_name
                  FROM bookings b
                  LEFT JOIN courts c ON b.court_id = c.id
                  WHERE b.user_id = :user_id
                  ORDER BY b.created_at DESC";

            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':user_id', (int)$userId, PDO::PARAM_INT);
            $stmt->execute();

            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            error_log("✅ getBookingsByUserId({$userId}): Found " . count($results) . " bookings");

            return $results;
        } catch (Exception $e) {
            error_log("❌ Error in getBookingsByUserId: " . $e->getMessage());
            return [];
        }
    }
}
