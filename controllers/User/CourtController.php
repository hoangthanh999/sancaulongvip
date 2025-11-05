<?php
// controllers/User/CourtController.php
require_once __DIR__ . '/../../models/Court.php';
require_once __DIR__ . '/../../models/Booking.php';
require_once __DIR__ . '/../../helpers/session.php';
require_once __DIR__ . '/../../helpers/middleware.php';
require_once __DIR__ . '/../../helpers/functions.php';

class CourtController {
    private $courtModel;
    private $bookingModel;

    public function __construct() {
        try {
            $this->courtModel = new Court();
            $this->bookingModel = new Booking();
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi khởi tạo model: ' . $e->getMessage());
            redirect('index.php?page=customer-dashboard');
            exit;
        }
    }

    /**
     * ==============================
     * TRANG DANH SÁCH SÂN CẦU LÔNG
     * ==============================
     */
    public function index() {
        requireCustomer();

        try {
            // ===== Lấy tham số lọc + phân trang =====
            $search      = sanitize($_GET['search'] ?? '');
            $location    = sanitize($_GET['location'] ?? '');
            $priceRange  = sanitize($_GET['price_range'] ?? '');
            $currentPage = isset($_GET['p']) ? max(1, (int)$_GET['p']) : 1;
            $perPage     = 6;

            // ===== Gọi model =====
            $courts      = $this->courtModel->searchCourtsWithPagination($search, $location, $priceRange, $currentPage, $perPage);
            $totalCourts = $this->courtModel->countSearchResults($search, $location, $priceRange);
            $totalPages  = ceil($totalCourts / $perPage);
            $locations   = $this->courtModel->getAllLocations();

            // ✅ Đảm bảo mỗi sân có ảnh (fallback nếu không có)
            foreach ($courts as &$court) {
                if (empty($court['primary_image'])) {
                    $court['primary_image'] = 'https://via.placeholder.com/800x600?text=No+Image';
                }
            }
            unset($court);

            // ===== Gửi dữ liệu sang view =====
            $pageTitle = 'Danh sách sân cầu lông';
            $page = 'courts';
            include 'views/customer/courts/index.php';
        } catch (Exception $e) {
            error_log("CourtController index error: " . $e->getMessage());
            setFlashMessage('danger', 'Lỗi tải danh sách sân: ' . $e->getMessage());
            redirect('index.php?page=customer-dashboard');
        }
    }

    /**
     * ==============================
     * TRANG CHI TIẾT SÂN
     * ==============================
     */
    public function detail() {
        requireCustomer();

        $id   = sanitize($_GET['id'] ?? '');
        $date = sanitize($_GET['date'] ?? date('Y-m-d'));

        if (!$id || !is_numeric($id)) {
            setFlashMessage('danger', 'Không tìm thấy sân!');
            redirect('index.php?page=user-courts');
        }

        try {
            // ✅ Lấy thông tin sân (đã có tất cả ảnh và primary_image)
            $court = $this->courtModel->getById($id);
            
            if (!$court) {
                setFlashMessage('danger', 'Không tìm thấy sân!');
                redirect('index.php?page=user-courts');
            }

            if ($court['status'] !== 'ACTIVE') {
                setFlashMessage('danger', 'Sân này hiện không khả dụng!');
                redirect('index.php?page=user-courts');
            }

            // ✅ Đảm bảo có ảnh
            if (empty($court['primary_image'])) {
                $court['primary_image'] = 'https://via.placeholder.com/800x600?text=No+Image';
            }

            // ✅ Lấy giá và booking
            $pricing  = $this->courtModel->getCourtPricing($id) ?? [];
            $bookings = $this->bookingModel->getByCourtAndDate($id, $date) ?? [];

            // ✅ Nhóm giá theo ngày trong tuần
            $pricingByDay = [];
            foreach ($pricing as $p) {
                $dayName = $this->getDayName($p['day_of_week']);
                if (!isset($pricingByDay[$dayName])) {
                    $pricingByDay[$dayName] = [];
                }
                $pricingByDay[$dayName][] = $p;
            }

            $pageTitle = 'Chi tiết sân: ' . htmlspecialchars($court['name']);
            $page = 'courts';
            include 'views/customer/courts/detail.php';
        } catch (Exception $e) {
            error_log("CourtController detail error: " . $e->getMessage());
            setFlashMessage('danger', 'Lỗi tải chi tiết sân: ' . $e->getMessage());
            redirect('index.php?page=user-courts');
        }
    }

    /**
     * ==============================
     * KIỂM TRA SÂN TRỐNG (AJAX)
     * ==============================
     */
    public function checkAvailability() {
        requireCustomer();
        header('Content-Type: application/json');

        $courtId   = sanitize($_GET['court_id'] ?? '');
        $date      = sanitize($_GET['date'] ?? '');
        $timeStart = sanitize($_GET['time_start'] ?? '');
        $timeEnd   = sanitize($_GET['time_end'] ?? '');

        if (!$courtId || !$date || !$timeStart || !$timeEnd) {
            echo json_encode(['success' => false, 'message' => 'Thiếu thông tin!']);
            exit;
        }

        // ✅ Validate date format
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            echo json_encode(['success' => false, 'message' => 'Định dạng ngày không hợp lệ!']);
            exit;
        }

        // ✅ Validate time format
        if (!preg_match('/^\d{2}:\d{2}:\d{2}$/', $timeStart) || !preg_match('/^\d{2}:\d{2}:\d{2}$/', $timeEnd)) {
            echo json_encode(['success' => false, 'message' => 'Định dạng giờ không hợp lệ!']);
            exit;
        }

        try {
            $available = $this->bookingModel->checkAvailability($courtId, $date, $timeStart, $timeEnd);
            echo json_encode([
                'success'   => true,
                'available' => $available,
                'message'   => $available ? 'Sân còn trống' : 'Đã có người đặt'
            ]);
        } catch (Exception $e) {
            error_log("checkAvailability error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Lỗi kiểm tra sân: ' . $e->getMessage()]);
        }
        exit;
    }

    /**
     * ==============================
     * LẤY KHUNG GIỜ TRỐNG (AJAX)
     * ==============================
     */
    public function getAvailableSlots() {
        requireCustomer();
        header('Content-Type: application/json');

        $courtId = sanitize($_GET['court_id'] ?? '');
        $date    = sanitize($_GET['date'] ?? '');

        if (!$courtId || !$date) {
            echo json_encode(['success' => false, 'message' => 'Thiếu thông tin!']);
            exit;
        }

        // ✅ Validate date
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            echo json_encode(['success' => false, 'message' => 'Định dạng ngày không hợp lệ!']);
            exit;
        }

        try {
            $bookings = $this->bookingModel->getByCourtAndDate($courtId, $date) ?? [];
            $slots = [];

            // ✅ Tạo khung giờ từ 6h - 23h
            for ($hour = 6; $hour < 23; $hour++) {
                $start = sprintf('%02d:00:00', $hour);
                $end   = sprintf('%02d:00:00', $hour + 1);
                $isBooked = false;

                // ✅ Kiểm tra xem khung giờ này có bị đặt không
                foreach ($bookings as $b) {
                    if (in_array($b['status'], ['PENDING', 'CONFIRMED', 'COMPLETED'])) {
                        if (
                            ($start >= $b['start_time'] && $start < $b['end_time']) ||
                            ($end > $b['start_time'] && $end <= $b['end_time']) ||
                            ($start <= $b['start_time'] && $end >= $b['end_time'])
                        ) {
                            $isBooked = true;
                            break;
                        }
                    }
                }

                $slots[] = [
                    'display'   => sprintf('%02d:00 - %02d:00', $hour, $hour + 1),
                    'start'     => $start,
                    'end'       => $end,
                    'available' => !$isBooked
                ];
            }

            echo json_encode(['success' => true, 'slots' => $slots]);
        } catch (Exception $e) {
            error_log("getAvailableSlots error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Lỗi tải khung giờ: ' . $e->getMessage()]);
        }
        exit;
    }

    /**
     * ==============================
     * HÀM PHỤ: Lấy tên ngày trong tuần
     * ==============================
     */
    private function getDayName($dayOfWeek) {
        $days = [
            0 => 'Chủ nhật',
            1 => 'Thứ 2',
            2 => 'Thứ 3',
            3 => 'Thứ 4',
            4 => 'Thứ 5',
            5 => 'Thứ 6',
            6 => 'Thứ 7'
        ];
        return $days[$dayOfWeek] ?? 'Không xác định';
    }

    /**
     * ==============================
     * XEM GALLERY ẢNH SÂN (AJAX)
     * ==============================
     */
    public function getCourtImages() {
        requireCustomer();
        header('Content-Type: application/json');

        $courtId = sanitize($_GET['court_id'] ?? '');

        if (!$courtId || !is_numeric($courtId)) {
            echo json_encode(['success' => false, 'message' => 'ID sân không hợp lệ!']);
            exit;
        }

        try {
            $images = $this->courtModel->getCourtImages($courtId);
            
            if (empty($images)) {
                echo json_encode([
                    'success' => true, 
                    'images' => [
                        ['image_url' => 'https://via.placeholder.com/800x600?text=No+Image', 'caption' => 'Không có ảnh']
                    ]
                ]);
                exit;
            }

            echo json_encode(['success' => true, 'images' => $images]);
        } catch (Exception $e) {
            error_log("getCourtImages error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Lỗi tải ảnh: ' . $e->getMessage()]);
        }
        exit;
    }
}
