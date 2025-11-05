<?php
// controllers/Admin/AdminDashboardController.php

// Require helpers
require_once __DIR__ . '/../../helpers/session.php';
require_once __DIR__ . '/../../helpers/middleware.php';
require_once __DIR__ . '/../../helpers/functions.php';

class AdminDashboardController
{
    private $db;

    public function __construct()
    {
        // ✅ Bảo vệ controller
        requireAdmin();

        // ✅ Kết nối database
        require_once __DIR__ . '/../../config/database.php';

        try {
            $database = new Database();
            $this->db = $database->getConnection();
        } catch (Exception $e) {
            die('❌ Lỗi kết nối database: ' . $e->getMessage());
        }
    }

    public function index()
    {
        try {
            // ✅ Lấy dữ liệu
            $stats = $this->getStats();
            $recentBookings = $this->getRecentBookings(10);
            $pendingBookings = $this->getPendingBookings();
            $monthlyRevenue = $this->getMonthlyRevenue();
            $topCourts = $this->getTopCourts();
            $newUsers = $this->getNewUsers();
            $dailyRevenue = $this->getDailyRevenue();

            // ⚠️ SỬA: Thêm biến $db để view có thể dùng
            $db = $this->db;

            // ✅ Load view
            include __DIR__ . '/../../views/layouts/header.php';
            include __DIR__ . '/../../views/admin/dashboard.php';
            include __DIR__ . '/../../views/layouts/footer.php';
        } catch (Exception $e) {
            die('❌ Lỗi tải dashboard: ' . $e->getMessage());
        }
    }

    // ============================================
    // STATS
    // ============================================

    private function getStats()
    {
        $stats = [];

        try {
            // Tổng số bookings
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM bookings");
            $stats['total_bookings'] = $stmt->fetchColumn() ?: 0;

            // Bookings hôm nay
            $stmt = $this->db->query("
                SELECT COUNT(*) as total 
                FROM bookings 
                WHERE date = CURDATE()
            ");
            $stats['today_bookings'] = $stmt->fetchColumn() ?: 0;
            // ⚠️ THÊM: Bookings NO_SHOW
            $stmt = $this->db->query("
    SELECT COUNT(*) as total 
    FROM bookings 
    WHERE status = 'NO_SHOW'
");
            $stats['no_show_bookings'] = $stmt->fetchColumn() ?: 0;

            // Bookings chờ xác nhận
            $stmt = $this->db->query("
                SELECT COUNT(*) as total 
                FROM bookings 
                WHERE status = 'PENDING'
            ");
            $stats['pending_bookings'] = $stmt->fetchColumn() ?: 0;

            // Bookings đã xác nhận (hôm nay)
            $stmt = $this->db->query("
                SELECT COUNT(*) as total 
                FROM bookings 
                WHERE status = 'CONFIRMED' 
                AND date = CURDATE()
            ");
            $stats['confirmed_today'] = $stmt->fetchColumn() ?: 0;

            // ⚠️ THÊM: Bookings đã hoàn thành
            $stmt = $this->db->query("
                SELECT COUNT(*) as total 
                FROM bookings 
                WHERE status = 'COMPLETED'
            ");
            $stats['completed_bookings'] = $stmt->fetchColumn() ?: 0;

            // ⚠️ THÊM: Bookings đã hủy
            $stmt = $this->db->query("
                SELECT COUNT(*) as total 
                FROM bookings 
                WHERE status = 'CANCELLED'
            ");
            $stats['cancelled_bookings'] = $stmt->fetchColumn() ?: 0;

            // Tổng doanh thu
            $stmt = $this->db->query("
                SELECT COALESCE(SUM(total_amount), 0) as total 
                FROM bookings 
                WHERE status IN ('CONFIRMED', 'COMPLETED')
            ");
            $stats['total_revenue'] = $stmt->fetchColumn() ?: 0;

            // Doanh thu hôm nay
            $stmt = $this->db->query("
                SELECT COALESCE(SUM(total_amount), 0) as total 
                FROM bookings 
                WHERE status IN ('CONFIRMED', 'COMPLETED')
                AND date = CURDATE()
            ");
            $stats['today_revenue'] = $stmt->fetchColumn() ?: 0;

            // Doanh thu tháng này
            $stmt = $this->db->query("
                SELECT COALESCE(SUM(total_amount), 0) as total 
                FROM bookings 
                WHERE status IN ('CONFIRMED', 'COMPLETED')
                AND MONTH(date) = MONTH(CURDATE()) 
                AND YEAR(date) = YEAR(CURDATE())
            ");
            $stats['month_revenue'] = $stmt->fetchColumn() ?: 0;

            // Tổng số users
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM users");
            $stats['total_users'] = $stmt->fetchColumn() ?: 0;

            // Users mới tháng này
            $stmt = $this->db->query("
                SELECT COUNT(*) as total 
                FROM users 
                WHERE MONTH(created_at) = MONTH(CURDATE()) 
                AND YEAR(created_at) = YEAR(CURDATE())
            ");
            $stats['new_users'] = $stmt->fetchColumn() ?: 0;

            // Tổng số courts
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM courts");
            $stats['total_courts'] = $stmt->fetchColumn() ?: 0;

            // Courts đang hoạt động
            $stmt = $this->db->query("
                SELECT COUNT(*) as total 
                FROM courts 
                WHERE status = 'ACTIVE'
            ");
            $stats['active_courts'] = $stmt->fetchColumn() ?: 0;

            // ⚠️ THÊM: Courts đang bảo trì
            $stmt = $this->db->query("
                SELECT COUNT(*) as total 
                FROM courts 
                WHERE status = 'MAINTENANCE'
            ");
            $stats['maintenance_courts'] = $stmt->fetchColumn() ?: 0;
        } catch (PDOException $e) {
            error_log('❌ Database error in getStats: ' . $e->getMessage());
        }

        return $stats;
    }

    // ============================================
    // DAILY REVENUE (7 DAYS)
    // ============================================

    private function getDailyRevenue()
    {
        try {
            $query = "
                SELECT 
                    DATE(date) as date,
                    COALESCE(SUM(total_amount), 0) as revenue
                FROM bookings
                WHERE status IN ('CONFIRMED', 'COMPLETED')
                AND date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                GROUP BY DATE(date)
                ORDER BY date ASC
            ";

            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log('❌ Database error in getDailyRevenue: ' . $e->getMessage());
            return [];
        }
    }

    // ============================================
    // RECENT BOOKINGS
    // ============================================

    private function getRecentBookings($limit = 10)
    {
        try {
            $query = "
                SELECT 
                    b.*,
                    u.name as user_name,
                    u.email as user_email,
                    u.phone as user_phone,
                    c.name as court_name,
                    c.location
                FROM bookings b
                JOIN users u ON b.user_id = u.id
                JOIN courts c ON b.court_id = c.id
                ORDER BY b.created_at DESC
                LIMIT " . (int)$limit;

            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log('❌ Database error in getRecentBookings: ' . $e->getMessage());
            return [];
        }
    }

    // ============================================
    // PENDING BOOKINGS
    // ============================================

    private function getPendingBookings()
    {
        try {
            $query = "
                SELECT 
                    b.*,
                    u.name as user_name,
                    u.email as user_email,
                    u.phone as user_phone,
                    c.name as court_name,
                    c.location
                FROM bookings b
                JOIN users u ON b.user_id = u.id
                JOIN courts c ON b.court_id = c.id
                WHERE b.status = 'PENDING'
                ORDER BY b.date ASC, b.time_start ASC
                LIMIT 10
            ";

            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log('❌ Database error in getPendingBookings: ' . $e->getMessage());
            return [];
        }
    }

    // ============================================
    // MONTHLY REVENUE
    // ============================================

    private function getMonthlyRevenue()
    {
        try {
            $query = "
                SELECT 
                    DATE_FORMAT(date, '%Y-%m') as month,
                    COALESCE(SUM(total_amount), 0) as revenue,
                    COUNT(*) as bookings
                FROM bookings
                WHERE status IN ('CONFIRMED', 'COMPLETED')
                AND date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                GROUP BY DATE_FORMAT(date, '%Y-%m')
                ORDER BY month ASC
            ";

            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log('❌ Database error in getMonthlyRevenue: ' . $e->getMessage());
            return [];
        }
    }

    // ============================================
    // TOP COURTS
    // ============================================

    private function getTopCourts($limit = 5)
    {
        try {
            $query = "
                SELECT 
                    c.id,
                    c.name as court_name,
                    c.location,
                    c.status,
                    COUNT(b.id) as total_bookings,
                    COALESCE(SUM(b.total_amount), 0) as total_revenue
                FROM courts c
                LEFT JOIN bookings b ON c.id = b.court_id 
                    AND b.status IN ('CONFIRMED', 'COMPLETED')
                GROUP BY c.id
                ORDER BY total_bookings DESC
                LIMIT " . (int)$limit;

            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log('❌ Database error in getTopCourts: ' . $e->getMessage());
            return [];
        }
    }

    // ============================================
    // NEW USERS
    // ============================================

    private function getNewUsers($limit = 5)
    {
        try {
            $query = "
                SELECT 
                    u.*,
                    r.role_name
                FROM users u
                JOIN roles r ON u.role_id = r.id
                ORDER BY u.created_at DESC
                LIMIT " . (int)$limit;

            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log('❌ Database error in getNewUsers: ' . $e->getMessage());
            return [];
        }
    }
}
