<?php
// KHÔNG dùng namespace nữa
// KHÔNG dùng autoload — chỉ require thủ công

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/functions.php';

class CustomerDashboardController {
    private $db;
    private $userId;
    
    public function __construct() {
        requireLogin(); // Bảo vệ controller

        // Kết nối DB
        $database = new Database();
        $this->db = $database->getConnection();
        $this->userId = getUserId();

        // Kiểm tra role USER (customer)
        $this->checkUserRole();
    }

    public function index() {
        try {
            $stats = $this->getStats();
            $upcomingBookings = $this->getUpcomingBookings();
            $recentBookings = $this->getRecentBookings(5);
            $favoriteCourts = $this->getFavoriteCourts();

            include 'views/layouts/header.php';
            include 'views/customer/dashboard.php';
            include 'views/layouts/footer.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải dashboard: ' . $e->getMessage());
            redirect('index.php?page=login');
        }
    }

    // ============================================
    // PRIVATE METHODS
    // ============================================

    private function checkUserRole() {
        try {
            $stmt = $this->db->prepare("
                SELECT r.role_name 
                FROM users u 
                JOIN roles r ON u.role_id = r.id 
                WHERE u.id = ? AND u.deleted_at IS NULL
            ");
            $stmt->execute([$this->userId]);
            $role = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$role || $role['role_name'] !== 'USER') {
                setFlashMessage('danger', 'Bạn không có quyền truy cập trang này!');
                redirect('index.php?page=login');
            }
        } catch (PDOException $e) {
            setFlashMessage('danger', 'Lỗi kiểm tra quyền: ' . $e->getMessage());
            redirect('index.php?page=login');
        }
    }

    // ============================================
    // STATS
    // ============================================

    private function getStats() {
        try {
            $stmt = $this->db->prepare("
                SELECT 
                    total_bookings,
                    total_spent,
                    total_orders,
                    unread_notifications
                FROM user_dashboard_view 
                WHERE id = ?
            ");
            $stmt->execute([$this->userId]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC) ?? [];

            $additionalStats = $this->getAdditionalStats();
            return array_merge($data, $additionalStats);
        } catch (PDOException $e) {
            throw new Exception('Lỗi tải thống kê: ' . $e->getMessage());
        }
    }

    private function getAdditionalStats() {
        $stats = [];
        try {
            $queries = [
                'pending_bookings' => "SELECT COUNT(*) as total FROM bookings WHERE user_id = ? AND status = 'PENDING'",
                'confirmed_bookings' => "SELECT COUNT(*) as total FROM bookings WHERE user_id = ? AND status = 'CONFIRMED'",
                'completed_bookings' => "SELECT COUNT(*) as total FROM bookings WHERE user_id = ? AND status = 'COMPLETED'",
                'cancelled_bookings' => "SELECT COUNT(*) as total FROM bookings WHERE user_id = ? AND status = 'CANCELLED'",
                'month_spent' => "
                    SELECT SUM(total_amount) as total 
                    FROM bookings 
                    WHERE user_id = ? 
                    AND status IN ('CONFIRMED', 'COMPLETED')
                    AND MONTH(date) = MONTH(CURDATE()) 
                    AND YEAR(date) = YEAR(CURDATE())
                ",
                'total_deposit' => "
                    SELECT SUM(deposit_amount) as total 
                    FROM bookings 
                    WHERE user_id = ? 
                    AND status = 'PENDING'
                "
            ];

            foreach ($queries as $key => $sql) {
                $stmt = $this->db->prepare($sql);
                $stmt->execute([$this->userId]);
                $stats[$key] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
            }
        } catch (PDOException $e) {
            throw new Exception('Lỗi tải thống kê bổ sung: ' . $e->getMessage());
        }

        return $stats;
    }

    // ============================================
    // BOOKINGS
    // ============================================

    private function getUpcomingBookings() {
        try {
            $query = "
                SELECT 
                    id,
                    date,
                    time_start,
                    time_end,
                    status,
                    total_amount,
                    court_name,
                    location,
                    payment_status
                FROM booking_details_view
                WHERE id IN (
                    SELECT id FROM bookings 
                    WHERE user_id = ?
                    AND date >= CURDATE()
                    AND status IN ('PENDING', 'CONFIRMED')
                )
                ORDER BY date ASC, time_start ASC
                LIMIT 5
            ";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$this->userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?? [];
        } catch (PDOException $e) {
            throw new Exception('Lỗi tải lịch sắp tới: ' . $e->getMessage());
        }
    }

    private function getRecentBookings($limit = 5) {
        try {
            $query = "
                SELECT 
                    id,
                    date,
                    time_start,
                    time_end,
                    status,
                    total_amount,
                    court_name,
                    location,
                    payment_status,
                    created_at
                FROM booking_details_view
                WHERE id IN (
                    SELECT id FROM bookings WHERE user_id = ?
                )
                ORDER BY created_at DESC
                LIMIT $limit
            ";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$this->userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?? [];
        } catch (PDOException $e) {
            throw new Exception('Lỗi tải lịch sử gần đây: ' . $e->getMessage());
        }
    }

    // ============================================
    // FAVORITE COURTS
    // ============================================

    private function getFavoriteCourts($limit = 3) {
        try {
            $query = "
                SELECT 
                    c.id,
                    c.name as court_name,
                    c.location,
                    COUNT(b.id) as booking_count,
                    SUM(b.total_amount) as total_spent
                FROM courts c
                JOIN bookings b ON c.id = b.court_id
                WHERE b.user_id = ?
                AND b.status IN ('CONFIRMED', 'COMPLETED')
                GROUP BY c.id
                ORDER BY booking_count DESC
                LIMIT $limit
            ";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$this->userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?? [];
        } catch (PDOException $e) {
            throw new Exception('Lỗi tải sân yêu thích: ' . $e->getMessage());
        }
    }
}
