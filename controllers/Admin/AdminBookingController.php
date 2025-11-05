<?php
require_once 'models/Booking.php';
require_once 'models/Court.php';
require_once 'models/User.php';
require_once 'helpers/session.php';
require_once 'helpers/middleware.php';

class AdminBookingController
{
    private $bookingModel;
    private $courtModel;
    private $userModel;

    public function __construct()
    {
        $this->bookingModel = new Booking();
        $this->courtModel = new Court();
        $this->userModel = new User();
    }

    // Hiển thị danh sách đặt sân
    // Hiển thị danh sách đặt sân
    public function index()
    {
        requireAdmin();

        // ✅ Lấy tất cả filter params
        $filters = [
            'status' => $_GET['status'] ?? null,
            'payment_status' => $_GET['payment_status'] ?? null,
            'date_from' => $_GET['date_from'] ?? null,
            'date_to' => $_GET['date_to'] ?? null,
            'court_id' => $_GET['court_id'] ?? null,
        ];

        try {
            $bookings = $this->bookingModel->getAll() ?? []; // Đảm bảo luôn là mảng

            // ✅ Filter by Booking Status
            if (!empty($filters['status'])) {
                $bookings = array_filter($bookings, function ($booking) use ($filters) {
                    return isset($booking['status']) && $booking['status'] === $filters['status'];
                });
            }

            // ✅ Filter by Payment Status
            if (!empty($filters['payment_status'])) {
                $bookings = array_filter($bookings, function ($booking) use ($filters) {
                    $paymentStatus = $booking['payment_status'] ?? 'UNPAID';
                    return $paymentStatus === $filters['payment_status'];
                });
            }

            // ✅ Filter by Date Range (date_from)
            if (!empty($filters['date_from'])) {
                $bookings = array_filter($bookings, function ($booking) use ($filters) {
                    $bookingDate = $booking['booking_date'] ?? $booking['date'] ?? null;
                    if (!$bookingDate) return false;
                    return strtotime($bookingDate) >= strtotime($filters['date_from']);
                });
            }

            // ✅ Filter by Date Range (date_to)
            if (!empty($filters['date_to'])) {
                $bookings = array_filter($bookings, function ($booking) use ($filters) {
                    $bookingDate = $booking['booking_date'] ?? $booking['date'] ?? null;
                    if (!$bookingDate) return false;
                    return strtotime($bookingDate) <= strtotime($filters['date_to']);
                });
            }

            // ✅ Filter by Court ID
            if (!empty($filters['court_id'])) {
                $bookings = array_filter($bookings, function ($booking) use ($filters) {
                    return isset($booking['court_id']) && $booking['court_id'] == $filters['court_id'];
                });
            }

            // ✅ Lấy danh sách courts cho dropdown filter
            $courts = $this->courtModel->getAll() ?? [];

            $pageTitle = 'Quản lý đặt sân';
            $page = 'admin-bookings';

            include 'views/admin/bookings/index.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải danh sách đặt sân: ' . $e->getMessage());
            redirect('index.php?page=admin-dashboard');
        }
    }


    // Hiển thị form tạo đặt sân
    public function create()
    {
        requireAdmin();

        try {
            $courts = $this->courtModel->getAll() ?? [];
            $users = $this->userModel->getAll() ?? [];

            $pageTitle = 'Tạo đặt sân mới';
            $page = 'admin-bookings';

            include 'views/admin/bookings/create.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải form tạo đặt sân: ' . $e->getMessage());
            redirect('index.php?page=admin-bookings');
        }
    }


    /**
     * ✅ API: Lấy giá sân theo court_id VÀ NGÀY (AJAX)
     */
    public function getPricing()
    {
        while (ob_get_level()) {
            ob_end_clean();
        }

        ini_set('display_errors', 0);
        error_reporting(0);

        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-cache, must-revalidate');

        try {
            $courtId = $_GET['court_id'] ?? null;
            $date = $_GET['date'] ?? date('Y-m-d'); // ✅ Thêm tham số date

            if (!$courtId || !is_numeric($courtId)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Missing or invalid court_id'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $court = $this->courtModel->getById($courtId);
            if (!$court) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Court not found'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            // ✅ Tính day_of_week từ date (1=Monday, 7=Sunday)
            $dayOfWeek = date('w', strtotime($date)); // 0=CN, 6=T7
            if ($dayOfWeek == 0) {
                $dayOfWeek = 1; // Chuyển CN từ 0 → 1
            } else {
                $dayOfWeek += 1; // Chuyển 1-6 → 2-7
            }

            // ✅ Lấy pricing VÀ LỌC THEO DAY_OF_WEEK
            $pricing = $this->courtModel->getPricing($courtId);

            if (!$pricing || empty($pricing)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'No pricing found for this court'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            // ✅ LỌC theo day_of_week
            // ✅ LỌC theo day_of_week (ưu tiên giá theo ngày cụ thể)
            $specificPricing = array_filter($pricing, function ($price) use ($dayOfWeek) {
                return $price['day_of_week'] == $dayOfWeek;
            });

            // ✅ Lấy giá mặc định (day_of_week = NULL)
            $defaultPricing = array_filter($pricing, function ($price) {
                return $price['day_of_week'] === null;
            });

            // ✅ MERGE: Ưu tiên giá theo ngày, fallback về giá mặc định
            $mergedPricing = [];
            $timeSlots = [];

            // ✅ Thêm giá theo ngày cụ thể trước
            foreach ($specificPricing as $price) {
                $key = $price['time_start'] . '-' . $price['time_end'];
                $timeSlots[$key] = true;
                $mergedPricing[] = $price;
            }

            // ✅ Thêm giá mặc định cho các khung giờ chưa có
            foreach ($defaultPricing as $price) {
                $key = $price['time_start'] . '-' . $price['time_end'];
                if (!isset($timeSlots[$key])) {
                    $mergedPricing[] = $price;
                }
            }

            // ✅ Nếu vẫn không có giá nào, báo lỗi
            if (empty($mergedPricing)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'No pricing found for this court and date'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $filteredPricing = $mergedPricing;


            // ✅ Format pricing
            $formattedPricing = array_map(function ($price) {
                $priceValue = $price['price_per_hour'] ?? $price['price'] ?? 0;

                return [
                    'time_start' => $price['time_start'],
                    'time_end' => $price['time_end'],
                    'price_per_hour' => (float) $priceValue,
                    'day_of_week' => $price['day_of_week']
                ];
            }, $filteredPricing);

            // ✅ Sắp xếp theo time_start
            usort($formattedPricing, function ($a, $b) {
                return strcmp($a['time_start'], $b['time_start']);
            });

            echo json_encode([
                'success' => true,
                'pricing' => array_values($formattedPricing), // ✅ Reset array keys
                'debug' => [
                    'court_id' => $courtId,
                    'date' => $date,
                    'day_of_week' => $dayOfWeek,
                    'pricing_count' => count($formattedPricing)
                ]
            ], JSON_UNESCAPED_UNICODE);
        } catch (Exception $e) {
            error_log("getPricing error: " . $e->getMessage());

            echo json_encode([
                'success' => false,
                'message' => 'Server error occurred'
            ], JSON_UNESCAPED_UNICODE);
        }

        exit;
    }

    /**
     * Xử lý tạo đặt sân
     */
    public function store()
    {
        requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = sanitize($_POST['user_id'] ?? '');
            $courtId = sanitize($_POST['court_id'] ?? '');
            $date = sanitize($_POST['date'] ?? '');
            $timeStart = sanitize($_POST['time_start'] ?? '');
            $timeEnd = sanitize($_POST['time_end'] ?? '');
            $totalAmount = (float) ($_POST['total_amount'] ?? 0);
            $depositAmount = (float) ($_POST['deposit_amount'] ?? 0);
            $paymentType = sanitize($_POST['payment_type'] ?? 'deposit');
            $paymentMethod = sanitize($_POST['payment_method'] ?? 'cash');
            $amountToPay = (float) ($_POST['amount_to_pay'] ?? 0);
            $notes = sanitize($_POST['notes'] ?? '');

            // Validation
            if (empty($userId) || empty($courtId) || empty($date) || empty($timeStart) || empty($timeEnd)) {
                setFlashMessage('danger', 'Vui lòng nhập đầy đủ thông tin!');
                redirect('index.php?page=admin-bookings-create');
            }

            if (strtotime($timeStart) >= strtotime($timeEnd)) {
                setFlashMessage('danger', 'Thời gian bắt đầu phải nhỏ hơn thời gian kết thúc!');
                redirect('index.php?page=admin-bookings-create');
            }

            // ✅ Verify pricing server-side (PHẢI LỌC THEO NGÀY)
            $allPricing = $this->courtModel->getPricing($courtId);
            if (!$allPricing || empty($allPricing)) {
                setFlashMessage('danger', 'Không tìm thấy giá cho sân này!');
                redirect('index.php?page=admin-bookings-create');
            }

            // ✅ Tính day_of_week từ date (GIỐNG HÀM getPricing)
            $phpDayOfWeek = date('w', strtotime($date)); // 0=CN, 6=T7
            if ($phpDayOfWeek == 0) {
                $dayOfWeek = 1; // Chủ nhật
            } else {
                $dayOfWeek = $phpDayOfWeek + 1; // T2-T7
            }

            // ✅ LỌC pricing theo day_of_week (ưu tiên giá theo ngày)
            $specificPricing = array_filter($allPricing, function ($price) use ($dayOfWeek) {
                return $price['day_of_week'] == $dayOfWeek;
            });

            $defaultPricing = array_filter($allPricing, function ($price) {
                return $price['day_of_week'] === null;
            });

            // ✅ MERGE pricing
            $pricing = [];
            $timeSlots = [];

            foreach ($specificPricing as $price) {
                $key = $price['time_start'] . '-' . $price['time_end'];
                $timeSlots[$key] = true;
                $pricing[] = $price;
            }

            foreach ($defaultPricing as $price) {
                $key = $price['time_start'] . '-' . $price['time_end'];
                if (!isset($timeSlots[$key])) {
                    $pricing[] = $price;
                }
            }

            if (empty($pricing)) {
                setFlashMessage('danger', 'Không tìm thấy giá cho ngày này!');
                redirect('index.php?page=admin-bookings-create');
            }

            // ✅ Calculate total amount server-side
            $start = new DateTime("2000-01-01 $timeStart");
            $end = new DateTime("2000-01-01 $timeEnd");
            $calculatedTotal = 0;

            foreach ($pricing as $range) {
                $rangeStart = new DateTime("2000-01-01 {$range['time_start']}");
                $rangeEnd = new DateTime("2000-01-01 {$range['time_end']}");
                $overlapStart = max($start, $rangeStart);
                $overlapEnd = min($end, $rangeEnd);

                if ($overlapEnd > $overlapStart) {
                    $overlapHours = ($overlapEnd->getTimestamp() - $overlapStart->getTimestamp()) / 3600;
                    $priceValue = $range['price_per_hour'] ?? $range['price'] ?? 0;
                    $calculatedTotal += $overlapHours * (float) $priceValue;
                }
            }

            $calculatedTotal = round($calculatedTotal);

            // ✅ Debug log (xóa sau khi test xong)
            error_log("=== PRICING VERIFICATION ===");
            error_log("Date: $date");
            error_log("Day of week: $dayOfWeek");
            error_log("Client total: $totalAmount");
            error_log("Server total: $calculatedTotal");
            error_log("Pricing used: " . json_encode($pricing));

            if (abs($calculatedTotal - $totalAmount) > 0.01) {
                setFlashMessage('danger', "Số tiền tính toán không khớp! Client: $totalAmount, Server: $calculatedTotal");
                redirect('index.php?page=admin-bookings-create');
            }

            if ($totalAmount <= 0) {
                setFlashMessage('danger', 'Số tiền không hợp lệ!');
                redirect('index.php?page=admin-bookings-create');
            }

            if ($paymentType === 'deposit' && $depositAmount != round($totalAmount * 0.2)) {
                setFlashMessage('danger', 'Số tiền cọc không hợp lệ!');
                redirect('index.php?page=admin-bookings-create');
            }

            try {
                // Check availability
                if (!$this->bookingModel->checkAvailability($courtId, $date, $timeStart, $timeEnd)) {
                    setFlashMessage('danger', 'Sân đã được đặt trong khung giờ này!');
                    redirect('index.php?page=admin-bookings-create');
                }

                // Find or create schedule
                $scheduleId = $this->bookingModel->findOrCreateSchedule($courtId, $dayOfWeek, $timeStart, $timeEnd);

                if (!$scheduleId) {
                    setFlashMessage('danger', 'Không thể tạo lịch cho sân!');
                    redirect('index.php?page=admin-bookings-create');
                }

                // Determine payment_status
                $paymentStatus = 'UNPAID';
                if ($paymentType === 'deposit') {
                    $paymentStatus = 'DEPOSIT';
                } elseif ($paymentType === 'full') {
                    $paymentStatus = 'PAID';
                }

                // Create booking
                $data = [
                    'user_id' => $userId,
                    'court_id' => $courtId,
                    'schedule_id' => $scheduleId,
                    'date' => $date,
                    'time_start' => $timeStart,
                    'time_end' => $timeEnd,
                    'total_amount' => $totalAmount,
                    'deposit_amount' => $depositAmount,
                    'booking_type' => 'SINGLE',
                    'payment_status' => $paymentStatus,
                    'notes' => $notes
                ];

                $bookingId = $this->bookingModel->create($data);

                if (!$bookingId) {
                    setFlashMessage('danger', 'Tạo đặt sân thất bại!');
                    redirect('index.php?page=admin-bookings-create');
                }

                // Create payment record
                if ($amountToPay > 0) {
                    $paymentMethodId = $this->getPaymentMethodId($paymentMethod);
                    if ($paymentMethodId) {
                        $transactionId = 'ADMIN' . time() . rand(1000, 9999);

                        $paymentData = [
                            'booking_id' => $bookingId,
                            'method_id' => $paymentMethodId,
                            'amount' => $amountToPay,
                            'transaction_id' => $transactionId,
                            'status' => 'COMPLETED'
                        ];

                        $this->bookingModel->createPayment($paymentData);
                    }
                }

                // Update status to CONFIRMED
                $this->bookingModel->updateStatus($bookingId, 'CONFIRMED');

                setFlashMessage('success', 'Tạo đặt sân thành công! Mã booking: #' . $bookingId);
                redirect('index.php?page=admin-bookings-detail&id=' . $bookingId);
            } catch (Exception $e) {
                error_log("Store booking error: " . $e->getMessage());
                setFlashMessage('danger', 'Lỗi tạo đặt sân: ' . $e->getMessage());
                redirect('index.php?page=admin-bookings-create');
            }
        }
    }


    private function getPaymentMethodId($method)
    {
        try {
            $methodMap = [
                'cash' => 1,
                'transfer' => 2
            ];
            return $methodMap[$method] ?? null;
        } catch (Exception $e) {
            error_log("getPaymentMethodId error: " . $e->getMessage());
            return null;
        }
    }
    // Xem chi tiết đặt sân
    public function detail()
    {
        requireAdmin();

        $id = $_GET['id'] ?? null;

        if (!$id) {
            setFlashMessage('danger', 'Không tìm thấy đặt sân!');
            redirect('index.php?page=admin-bookings');
        }

        try {
            $booking = $this->bookingModel->getById($id);

            if (!$booking) {
                setFlashMessage('danger', 'Không tìm thấy đặt sân!');
                redirect('index.php?page=admin-bookings');
            }

            $pageTitle = 'Chi tiết đặt sân #' . $id;
            $page = 'admin-bookings';

            include 'views/admin/bookings/detail.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải chi tiết đặt sân: ' . $e->getMessage());
            redirect('index.php?page=admin-bookings');
        }
    }

    // Cập nhật trạng thái
    public function updateStatus()
    {
        requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $status = $_POST['status'] ?? null;

            // Validation: Kiểm tra tồn tại và hợp lệ
            $validStatuses = ['PENDING', 'CONFIRMED', 'COMPLETED', 'CANCELLED', 'NO_SHOW'];
            if (!$id || !$status || !in_array($status, $validStatuses)) {
                setFlashMessage('danger', 'Dữ liệu không hợp lệ!');
                redirect('index.php?page=admin-bookings');
            }

            try {
                if ($this->bookingModel->updateStatus($id, $status)) {
                    setFlashMessage('success', 'Cập nhật trạng thái thành công!');
                } else {
                    setFlashMessage('danger', 'Cập nhật trạng thái thất bại!');
                }

                redirect('index.php?page=admin-bookings-detail&id=' . $id);
            } catch (Exception $e) {
                setFlashMessage('danger', 'Lỗi cập nhật trạng thái: ' . $e->getMessage());
                redirect('index.php?page=admin-bookings-detail&id=' . $id);
            }
        }
    }

    // Xác nhận đặt sân
    public function confirm()
    {
        requireAdmin();

        $id = $_GET['id'] ?? null;

        if (!$id) {
            setFlashMessage('danger', 'Không tìm thấy đặt sân!');
            redirect('index.php?page=admin-bookings');
        }

        try {
            if ($this->bookingModel->updateStatus($id, 'CONFIRMED')) {
                setFlashMessage('success', 'Xác nhận đặt sân thành công!');
            } else {
                setFlashMessage('danger', 'Xác nhận đặt sân thất bại!');
            }

            redirect('index.php?page=admin-bookings');
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi xác nhận đặt sân: ' . $e->getMessage());
            redirect('index.php?page=admin-bookings');
        }
    }

    // Hủy đặt sân
    public function cancel()
    {
        requireAdmin();

        $id = $_GET['id'] ?? null;

        if (!$id) {
            setFlashMessage('danger', 'Không tìm thấy đặt sân!');
            redirect('index.php?page=admin-bookings');
        }

        try {
            if ($this->bookingModel->updateStatus($id, 'CANCELLED')) {
                setFlashMessage('success', 'Hủy đặt sân thành công!');
            } else {
                setFlashMessage('danger', 'Hủy đặt sân thất bại!');
            }

            redirect('index.php?page=admin-bookings');
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi hủy đặt sân: ' . $e->getMessage());
            redirect('index.php?page=admin-bookings');
        }
    }

    // Lịch đặt sân (Calendar view)
    public function calendar()
    {
        requireAdmin();

        $date = $_GET['date'] ?? date('Y-m-d');
        $courtId = $_GET['court_id'] ?? null;

        try {
            $courts = $this->courtModel->getAll() ?? [];
            $bookings = $this->bookingModel->getAll() ?? [];

            // Filter by court nếu có
            if ($courtId) {
                $bookings = array_filter($bookings, function ($booking) use ($courtId) {
                    return isset($booking['court_id']) && $booking['court_id'] == $courtId;
                });
            }

            $pageTitle = 'Lịch đặt sân';
            $page = 'admin-bookings';

            include 'views/admin/bookings/calendar.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải lịch đặt sân: ' . $e->getMessage());
            redirect('index.php?page=admin-bookings');
        }
    }
}
