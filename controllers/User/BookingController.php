<?php
require_once 'models/Booking.php';
require_once 'models/Court.php';
require_once 'helpers/session.php';
require_once 'helpers/middleware.php';

class BookingController
{
    private $bookingModel;
    private $courtModel;

    public function __construct()
    {
        try {
            $this->bookingModel = new Booking();
            $this->courtModel = new Court();
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi khởi tạo model: ' . $e->getMessage());
            redirect('index.php?page=customer-dashboard');
        }
    }

    // Hiển thị danh sách đặt sân của user
    public function index()
    {
        requireCustomer();

        try {
            $userId = getUserId();
            $bookings = $this->bookingModel->getByUserId($userId) ?? [];

            $pageTitle = 'Lịch đặt sân của tôi';
            $page = 'my-bookings';

            include 'views/customer/bookings/index.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải danh sách đặt sân: ' . $e->getMessage());
            redirect('index.php?page=customer-dashboard');
        }
    }

    // Hiển thị form đặt sân
    public function create()
    {
        requireCustomer();

        $courtId = $_GET['court_id'] ?? null;
        $date = $_GET['date'] ?? date('Y-m-d');

        if (!$courtId) {
            setFlashMessage('danger', 'Vui lòng chọn sân!');
            redirect('index.php?page=courts');
        }

        try {
            $court = $this->courtModel->getById($courtId);

            if (!$court) {
                setFlashMessage('danger', 'Không tìm thấy sân!');
                redirect('index.php?page=courts');
            }

            // Lấy giá sân
            $pricing = $this->courtModel->getPricing($courtId);

            // Lấy khung giờ trống
            $bookings = $this->bookingModel->getByCourtAndDate($courtId, $date);

            $pageTitle = 'Đặt sân: ' . $court['name'];
            $page = 'booking';

            include 'views/customer/bookings/create.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải form đặt sân: ' . $e->getMessage());
            redirect('index.php?page=courts');
        }
    }

    // Xử lý đặt sân
    public function store()
    {
        requireCustomer();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = getUserId();
            $courtId = sanitize($_POST['court_id'] ?? '');
            $date = sanitize($_POST['date'] ?? '');
            $timeStart = date('H:i:s', strtotime($_POST['time_start'] ?? ''));
            $timeEnd = date('H:i:s', strtotime($_POST['time_end'] ?? ''));
            $totalAmount = (float) ($_POST['total_amount'] ?? 0);
            $depositAmount = (float) ($_POST['deposit_amount'] ?? 0);
            $paymentType = sanitize($_POST['payment_type'] ?? ''); // 'deposit' or 'full'
            $paymentMethod = sanitize($_POST['payment_method'] ?? ''); // 'cash' or 'transfer'
            $amountToPay = (float) ($_POST['amount_to_pay'] ?? 0);
            $notes = sanitize($_POST['notes'] ?? '');

            // Validation
            if (empty($courtId) || empty($date) || empty($timeStart) || empty($timeEnd)) {
                setFlashMessage('danger', 'Vui lòng nhập đầy đủ thông tin!');
                redirect('index.php?page=booking-create&court_id=' . $courtId . '&date=' . $date);
            }

            if (strtotime($timeEnd) <= strtotime($timeStart)) {
                setFlashMessage('danger', 'Giờ kết thúc phải sau giờ bắt đầu!');
                redirect('index.php?page=booking-create&court_id=' . $courtId . '&date=' . $date);
            }

            if ($totalAmount <= 0 || $amountToPay <= 0) {
                setFlashMessage('danger', 'Số tiền không hợp lệ!');
                redirect('index.php?page=booking-create&court_id=' . $courtId . '&date=' . $date);
            }

            if (!in_array($paymentType, ['deposit', 'full'])) {
                setFlashMessage('danger', 'Loại thanh toán không hợp lệ!');
                redirect('index.php?page=booking-create&court_id=' . $courtId . '&date=' . $date);
            }

            if (!in_array($paymentMethod, ['cash', 'transfer'])) {
                setFlashMessage('danger', 'Phương thức thanh toán không hợp lệ!');
                redirect('index.php?page=booking-create&court_id=' . $courtId . '&date=' . $date);
            }

            try {
                // Check availability
                if (!$this->bookingModel->checkAvailability($courtId, $date, $timeStart, $timeEnd)) {
                    setFlashMessage('danger', 'Khung giờ này đã được đặt!');
                    redirect('index.php?page=booking-create&court_id=' . $courtId . '&date=' . $date);
                }

                // Find or create schedule
                $dayOfWeek = date('N', strtotime($date));
                $scheduleId = $this->bookingModel->findOrCreateSchedule($courtId, $dayOfWeek, $timeStart, $timeEnd);

                if (!$scheduleId) {
                    setFlashMessage('danger', 'Không thể tạo lịch cho sân!');
                    redirect('index.php?page=booking-create&court_id=' . $courtId . '&date=' . $date);
                }

                // ✅ FIX: Luôn tạo booking với status PENDING
                $bookingStatus = 'PENDING'; // Chờ admin xác nhận

                // ✅ FIX: Payment status phụ thuộc vào payment_method
                $paymentStatus = 'UNPAID';
                if ($paymentMethod === 'transfer') {
                    // Nếu chuyển khoản, coi như đã thanh toán (cần verify sau)
                    if ($paymentType === 'deposit') {
                        $paymentStatus = 'DEPOSIT'; // Đã đặt cọc
                    } else {
                        $paymentStatus = 'PAID'; // Đã thanh toán đủ
                    }
                } else {
                    // Nếu tiền mặt, chờ thanh toán khi đến sân
                    $paymentStatus = 'UNPAID';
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
                    'status' => $bookingStatus, // ✅ PENDING
                    'payment_status' => $paymentStatus,
                    'notes' => $notes
                ];

                $bookingId = $this->bookingModel->create($data);

                if (!$bookingId) {
                    setFlashMessage('danger', 'Đặt sân thất bại!');
                    redirect('index.php?page=booking-create&court_id=' . $courtId . '&date=' . $date);
                }

                // Create payment record
                $paymentMethodId = $this->getPaymentMethodId($paymentMethod);
                if (!$paymentMethodId) {
                    setFlashMessage('danger', 'Phương thức thanh toán không hợp lệ!');
                    redirect('index.php?page=booking-detail&id=' . $bookingId);
                }

                $transactionId = 'TXN' . time() . rand(1000, 9999);

                // ✅ FIX: Payment status phụ thuộc vào payment_method
                $paymentRecordStatus = 'PENDING';
                if ($paymentMethod === 'transfer') {
                    $paymentRecordStatus = 'COMPLETED'; // Giả định đã chuyển khoản
                }

                $paymentData = [
                    'booking_id' => $bookingId,
                    'method_id' => $paymentMethodId,
                    'amount' => $amountToPay,
                    'transaction_id' => $transactionId,
                    'status' => $paymentRecordStatus
                ];

                $paymentId = $this->bookingModel->createPayment($paymentData);

                if ($paymentId) {
                    // ✅ FIX: KHÔNG tự động chuyển sang CONFIRMED
                    // Chỉ hiển thị thông báo thành công

                    if ($paymentMethod === 'transfer') {
                        setFlashMessage('success', 'Đặt sân thành công! Đơn đặt sân của bạn đang chờ xác nhận. Mã booking: #' . $bookingId);
                    } else {
                        setFlashMessage('success', 'Đặt sân thành công! Vui lòng thanh toán khi đến sân. Mã booking: #' . $bookingId);
                    }

                    redirect('index.php?page=booking-detail&id=' . $bookingId);
                } else {
                    setFlashMessage('warning', 'Đặt sân thành công nhưng chưa ghi nhận thanh toán!');
                    redirect('index.php?page=booking-detail&id=' . $bookingId);
                }
            } catch (Exception $e) {
                setFlashMessage('danger', 'Lỗi đặt sân: ' . $e->getMessage());
                redirect('index.php?page=booking-create&court_id=' . $courtId . '&date=' . $date);
            }
        }
    }


    /**
     * Helper: Get payment method ID
     */
    private function getPaymentMethodId($method)
    {
        try {
            $methodMap = [
                'cash' => 1,      // ID của Cash trong payment_methods
                'transfer' => 2   // ID của Bank Transfer trong payment_methods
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
        requireCustomer();

        $id = $_GET['id'] ?? null;
        $userId = getUserId();

        if (!$id) {
            setFlashMessage('danger', 'Không tìm thấy đặt sân!');
            redirect('index.php?page=my-bookings');
        }

        try {
            $booking = $this->bookingModel->getById($id);

            if (!$booking) {
                setFlashMessage('danger', 'Không tìm thấy đặt sân!');
                redirect('index.php?page=my-bookings');
            }

            // Kiểm tra quyền xem (chỉ xem được booking của mình)
            if ($booking['user_id'] != $userId) {
                setFlashMessage('danger', 'Bạn không có quyền xem đặt sân này!');
                redirect('index.php?page=my-bookings');
            }

            $pageTitle = 'Chi tiết đặt sân #' . $id;
            $page = 'my-bookings';

            include 'views/customer/bookings/detail.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải chi tiết đặt sân: ' . $e->getMessage());
            redirect('index.php?page=my-bookings');
        }
    }

    // Hủy đặt sân
    public function cancel()
    {
        requireCustomer();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['booking_id'] ?? null;
            $userId = getUserId();

            if (!$id) {
                setFlashMessage('danger', 'Không tìm thấy đặt sân!');
                redirect('index.php?page=my-bookings');
            }

            try {
                $booking = $this->bookingModel->getById($id);

                if (!$booking || $booking['user_id'] != $userId) {
                    setFlashMessage('danger', 'Không tìm thấy đặt sân!');
                    redirect('index.php?page=my-bookings');
                }

                // Kiểm tra trạng thái (chỉ hủy PENDING hoặc CONFIRMED)
                if (!in_array($booking['status'], ['PENDING', 'CONFIRMED'])) {
                    setFlashMessage('danger', 'Không thể hủy đặt sân với trạng thái hiện tại!');
                    redirect('index.php?page=booking-detail&id=' . $id);
                }

                if ($this->bookingModel->cancelBooking($id)) {
                    setFlashMessage('success', 'Hủy đặt sân thành công!');
                    redirect('index.php?page=my-bookings');
                } else {
                    setFlashMessage('danger', 'Hủy đặt sân thất bại!');
                    redirect('index.php?page=booking-detail&id=' . $id);
                }
            } catch (Exception $e) {
                setFlashMessage('danger', 'Lỗi hủy đặt sân: ' . $e->getMessage());
                redirect('index.php?page=my-bookings');
            }
        }
    }

    // Thanh toán
    public function payment()
    {
        requireCustomer();

        $id = $_GET['id'] ?? null;
        $userId = getUserId();

        if (!$id) {
            setFlashMessage('danger', 'Không tìm thấy đặt sân!');
            redirect('index.php?page=my-bookings');
        }

        try {
            $booking = $this->bookingModel->getById($id);

            if (!$booking || $booking['user_id'] != $userId) {
                setFlashMessage('danger', 'Không tìm thấy đặt sân!');
                redirect('index.php?page=my-bookings');
            }

            // Kiểm tra trạng thái (chỉ thanh toán CONFIRMED)
            if ($booking['status'] !== 'CONFIRMED') {
                setFlashMessage('danger', 'Chỉ có thể thanh toán khi đặt sân đã được xác nhận!');
                redirect('index.php?page=booking-detail&id=' . $id);
            }

            // Kiểm tra đã thanh toán chưa (từ payments table)
            $payment = $this->bookingModel->getPaymentByBookingId($id);
            if ($payment && $payment['status'] === 'COMPLETED') {
                setFlashMessage('info', 'Đặt sân này đã được thanh toán!');
                redirect('index.php?page=booking-detail&id=' . $id);
            }

            $pageTitle = 'Thanh toán đặt sân #' . $id;
            $page = 'payment';

            include 'views/customer/bookings/payment.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải trang thanh toán: ' . $e->getMessage());
            redirect('index.php?page=my-bookings');
        }
    }

    // Xử lý thanh toán
    public function processPayment()
    {
        requireCustomer();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['booking_id'] ?? null;
            $userId = getUserId();
            $methodId = sanitize($_POST['payment_method'] ?? '');
            $amount = (float) ($_POST['amount'] ?? 0);
            $transactionId = sanitize($_POST['transaction_id'] ?? '');

            if (!$id || !$methodId) {
                setFlashMessage('danger', 'Thông tin thanh toán không đầy đủ!');
                redirect('index.php?page=payment&id=' . $id);
            }

            try {
                $booking = $this->bookingModel->getById($id);

                if (!$booking || $booking['user_id'] != $userId) {
                    setFlashMessage('danger', 'Không tìm thấy đặt sân!');
                    redirect('index.php?page=my-bookings');
                }

                // Tạo payment record (sử dụng procedure ProcessPayment hoặc insert trực tiếp)
                $paymentData = [
                    'booking_id' => $id,
                    'method_id' => $methodId,
                    'amount' => $amount,
                    'transaction_id' => $transactionId
                ];

                $paymentId = $this->bookingModel->createPayment($paymentData);

                if ($paymentId) {
                    // Cập nhật booking status thành CONFIRMED
                    $this->bookingModel->updateStatus($id, 'CONFIRMED');
                    setFlashMessage('success', 'Thanh toán thành công!');
                    redirect('index.php?page=booking-detail&id=' . $id);
                } else {
                    setFlashMessage('danger', 'Thanh toán thất bại!');
                    redirect('index.php?page=payment&id=' . $id);
                }
            } catch (Exception $e) {
                setFlashMessage('danger', 'Lỗi thanh toán: ' . $e->getMessage());
                redirect('index.php?page=payment&id=' . $id);
            }
        }
    }

    // Lịch sử đặt sân
    public function history()
    {
        requireCustomer();

        try {
            $userId = getUserId();
            $status = $_GET['status'] ?? null;

            $bookings = $this->bookingModel->getByUserId($userId) ?? [];

            // Filter by status
            if ($status) {
                $bookings = array_filter($bookings, function ($booking) use ($status) {
                    return $booking['status'] === $status;
                });
            }

            $pageTitle = 'Lịch sử đặt sân';
            $page = 'booking-history';

            include 'views/customer/bookings/history.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải lịch sử đặt sân: ' . $e->getMessage());
            redirect('index.php?page=customer-dashboard');
        }
    }

    // Đánh giá sau khi sử dụng
    public function review()
    {
        requireCustomer();

        $id = $_GET['id'] ?? null;
        $userId = getUserId();

        if (!$id) {
            setFlashMessage('danger', 'Không tìm thấy đặt sân!');
            redirect('index.php?page=my-bookings');
        }

        try {
            $booking = $this->bookingModel->getById($id);

            if (!$booking || $booking['user_id'] != $userId) {
                setFlashMessage('danger', 'Không tìm thấy đặt sân!');
                redirect('index.php?page=my-bookings');
            }

            // Chỉ đánh giá được khi đã hoàn thành
            if ($booking['status'] !== 'COMPLETED') {
                setFlashMessage('danger', 'Chỉ có thể đánh giá sau khi hoàn thành!');
                redirect('index.php?page=booking-detail&id=' . $id);
            }

            $pageTitle = 'Đánh giá đặt sân #' . $id;
            $page = 'review';

            include 'views/customer/bookings/review.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải form đánh giá: ' . $e->getMessage());
            redirect('index.php?page=my-bookings');
        }
    }

    // Xử lý đánh giá
    public function submitReview()
    {
        requireCustomer();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $bookingId = $_POST['booking_id'] ?? null;
            $userId = getUserId();
            $rating = (int) sanitize($_POST['rating'] ?? 0);
            $comment = sanitize($_POST['comment'] ?? '');

            if (!$bookingId) {
                setFlashMessage('danger', 'Không tìm thấy đặt sân!');
                redirect('index.php?page=my-bookings');
            }

            if ($rating < 1 || $rating > 5) {
                setFlashMessage('danger', 'Đánh giá phải từ 1 đến 5 sao!');
                redirect('index.php?page=booking-review&id=' . $bookingId);
            }

            try {
                $booking = $this->bookingModel->getById($bookingId);

                if (!$booking || $booking['user_id'] != $userId) {
                    setFlashMessage('danger', 'Không tìm thấy đặt sân!');
                    redirect('index.php?page=my-bookings');
                }

                // Lưu đánh giá (cần triển khai model Review)
                // Ví dụ: $reviewModel->create(['booking_id' => $bookingId, 'rating' => $rating, 'comment' => $comment]);
                setFlashMessage('success', 'Cảm ơn bạn đã đánh giá!');
                redirect('index.php?page=booking-detail&id=' . $bookingId);
            } catch (Exception $e) {
                setFlashMessage('danger', 'Lỗi gửi đánh giá: ' . $e->getMessage());
                redirect('index.php?page=booking-review&id=' . $bookingId);
            }
        }
    }
}
