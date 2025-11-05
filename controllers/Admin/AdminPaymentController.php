<?php
// File: controllers/AdminPaymentController.php

class AdminPaymentController
{
    private $db;
    private $paymentModel;
    private $bookingModel;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->paymentModel = new Payment($this->db);
        $this->bookingModel = new Booking($this->db);
    }

    /**
     * Hiển thị form thanh toán
     */
    public function showPaymentForm()
    {
        try {
            $bookingId = $_GET['id'] ?? 0;

            if (!$bookingId) {
                setFlashMessage('error', 'Không tìm thấy booking');
                redirect('index.php?page=admin-bookings');
                return;
            }

            // Lấy thông tin booking
            $booking = $this->bookingModel->getById($bookingId);

            if (!$booking) {
                setFlashMessage('error', 'Booking không tồn tại');
                redirect('index.php?page=admin-bookings');
                return;
            }

            // Lấy payment status info
            $paymentInfo = $this->paymentModel->getPaymentStatusInfo($bookingId);

            // Lấy lịch sử thanh toán
            $paymentHistory = $this->paymentModel->getByBookingId($bookingId);

            // Lấy payment methods
            $paymentMethods = $this->paymentModel->getPaymentMethods();

            // Include view
            include 'views/admin/bookings/payment.php';
        } catch (Exception $e) {
            error_log("showPaymentForm error: " . $e->getMessage());
            setFlashMessage('error', 'Lỗi hệ thống: ' . $e->getMessage());
            redirect('index.php?page=admin-bookings');
        }
    }

    /**
     * Xử lý thanh toán
     */
    /**
     * Xử lý thanh toán
     */
    public function processPayment()
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                redirect('index.php?page=admin-bookings');
                return;
            }

            $bookingId = $_POST['booking_id'] ?? 0;
            $methodId = $_POST['method_id'] ?? 0;
            $amount = $_POST['amount'] ?? 0;
            $notes = $_POST['notes'] ?? '';
            $paymentType = $_POST['payment_type'] ?? 'remaining';

            // Validate
            if (!$bookingId || !$methodId || !$amount || $amount <= 0) {
                setFlashMessage('error', 'Vui lòng điền đầy đủ thông tin thanh toán');
                redirect('index.php?page=admin-bookings-payment&id=' . $bookingId);
                return;
            }

            // Lấy thông tin booking
            $booking = $this->bookingModel->getById($bookingId);
            if (!$booking) {
                setFlashMessage('error', 'Booking không tồn tại');
                redirect('index.php?page=admin-bookings');
                return;
            }

            // Lấy payment info
            $paymentInfo = $this->paymentModel->getPaymentStatusInfo($bookingId);

            // ✅ Kiểm tra đã thanh toán đủ chưa
            if ($paymentInfo['is_fully_paid']) {
                setFlashMessage('info', 'Booking này đã thanh toán đầy đủ!');
                redirect('index.php?page=admin-bookings-detail&id=' . $bookingId);
                return;
            }

            // ✅ Validate số tiền không vượt quá còn lại
            if ($amount > $paymentInfo['remaining_amount']) {
                setFlashMessage('error', 'Số tiền thanh toán (' . number_format($amount) . 'đ) vượt quá số tiền còn lại (' . number_format($paymentInfo['remaining_amount']) . 'đ)');
                redirect('index.php?page=admin-bookings-payment&id=' . $bookingId);
                return;
            }

            // ✅ KHÔNG KIỂM TRA PHƯƠNG THỨC ĐÃ DÙNG - Cho phép chọn tự do

            // Tạo transaction ID
            $transactionId = 'ADM' . time() . rand(1000, 9999);

            // Tạo payment
            $payment = new Payment($this->db);
            $payment->booking_id = $bookingId;
            $payment->method_id = $methodId;
            $payment->amount = $amount;
            $payment->transaction_id = $transactionId;
            $payment->status = 'COMPLETED'; // Admin payment luôn COMPLETED

            $result = $payment->create();

            if ($result['success']) {
                // ✅ Thêm notes nếu có
                if (!empty($notes)) {
                    $currentNotes = $booking['notes'] ?? '';
                    $timestamp = date('d/m/Y H:i');
                    $newNotes = trim($currentNotes . "\n[Admin Payment - $timestamp] $notes");

                    $updateQuery = "UPDATE bookings SET notes = :notes WHERE id = :id";
                    $stmt = $this->db->prepare($updateQuery);
                    $stmt->bindParam(':notes', $newNotes);
                    $stmt->bindParam(':id', $bookingId, PDO::PARAM_INT);
                    $stmt->execute();
                }

                setFlashMessage('success', '✅ Thanh toán thành công! Mã giao dịch: ' . $transactionId);
                redirect('index.php?page=admin-bookings-detail&id=' . $bookingId);
            } else {
                setFlashMessage('error', '❌ Thanh toán thất bại: ' . $result['message']);
                redirect('index.php?page=admin-bookings-payment&id=' . $bookingId);
            }
        } catch (Exception $e) {
            error_log("processPayment error: " . $e->getMessage());
            setFlashMessage('error', 'Lỗi hệ thống: ' . $e->getMessage());
            redirect('index.php?page=admin-bookings-payment&id=' . ($bookingId ?? 0));
        }
    }


    /**
     * Hiển thị trang thanh toán thành công
     */
    public function showPaymentSuccess()
    {
        try {
            $paymentId = $_GET['id'] ?? 0;

            if (!$paymentId) {
                redirect('index.php?page=admin-bookings');
                return;
            }

            // Lấy thông tin payment
            $payment = $this->paymentModel->getById($paymentId);

            if (!$payment) {
                setFlashMessage('error', 'Payment không tồn tại');
                redirect('index.php?page=admin-bookings');
                return;
            }

            // Lấy thông tin booking
            $booking = $this->bookingModel->getById($payment['booking_id']);

            // Lấy payment info
            $paymentInfo = $this->paymentModel->getPaymentStatusInfo($payment['booking_id']);

            include 'views/admin/bookings/payment-success.php';
        } catch (Exception $e) {
            error_log("showPaymentSuccess error: " . $e->getMessage());
            setFlashMessage('error', 'Lỗi hệ thống');
            redirect('index.php?page=admin-bookings');
        }
    }

    /**
     * Hiển thị lịch sử thanh toán
     */
    public function showPaymentHistory()
    {
        try {
            $bookingId = $_GET['id'] ?? 0;

            if (!$bookingId) {
                redirect('index.php?page=admin-bookings');
                return;
            }

            // Lấy thông tin booking
            $booking = $this->bookingModel->getById($bookingId);

            if (!$booking) {
                setFlashMessage('error', 'Booking không tồn tại');
                redirect('index.php?page=admin-bookings');
                return;
            }

            // Lấy lịch sử thanh toán
            $payments = $this->paymentModel->getByBookingId($bookingId);

            // Lấy payment info
            $paymentInfo = $this->paymentModel->getPaymentStatusInfo($bookingId);

            include 'views/admin/bookings/payment-history.php';
        } catch (Exception $e) {
            error_log("showPaymentHistory error: " . $e->getMessage());
            setFlashMessage('error', 'Lỗi hệ thống');
            redirect('index.php?page=admin-bookings');
        }
    }

    /**
     * Refund payment
     */
    public function refundPayment()
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                redirect('index.php?page=admin-bookings');
                return;
            }

            $paymentId = $_POST['payment_id'] ?? 0;
            $reason = $_POST['reason'] ?? '';

            if (!$paymentId) {
                setFlashMessage('error', 'Payment không tồn tại');
                redirect('index.php?page=admin-bookings');
                return;
            }

            $result = $this->paymentModel->refund($paymentId, $reason);

            if ($result) {
                setFlashMessage('success', 'Hoàn tiền thành công');
            } else {
                setFlashMessage('error', 'Hoàn tiền thất bại');
            }

            // Redirect back
            $payment = $this->paymentModel->getById($paymentId);
            if ($payment) {
                redirect('index.php?page=admin-bookings-payment-history&id=' . $payment['booking_id']);
            } else {
                redirect('index.php?page=admin-bookings');
            }
        } catch (Exception $e) {
            error_log("refundPayment error: " . $e->getMessage());
            setFlashMessage('error', 'Lỗi hệ thống');
            redirect('index.php?page=admin-bookings');
        }
    }

    /**
     * Danh sách tất cả payments (cho admin)
     */
    public function index()
    {
        try {
            $filters = [
                'status' => $_GET['status'] ?? '',
                'date_from' => $_GET['date_from'] ?? '',
                'date_to' => $_GET['date_to'] ?? '',
                'method_id' => $_GET['method_id'] ?? ''
            ];

            $payments = $this->paymentModel->getAll($filters);
            $paymentMethods = $this->paymentModel->getPaymentMethods();

            include 'views/admin/payments/index.php';
        } catch (Exception $e) {
            error_log("index error: " . $e->getMessage());
            setFlashMessage('error', 'Lỗi hệ thống');
            $payments = [];
            $paymentMethods = [];
            include 'views/admin/payments/index.php';
        }
    }
}
