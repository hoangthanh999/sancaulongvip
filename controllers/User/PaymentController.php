<?php
require_once 'models/Payment.php';
require_once 'models/Booking.php';
require_once 'helpers/session.php';

class PaymentController
{
    private $paymentModel;
    private $bookingModel;

    public function __construct()
    {
        $database = new Database();
        $db = $database->getConnection();

        $this->paymentModel = new Payment($db);
        $this->bookingModel = new Booking();
    }

    /**
     * Xử lý thanh toán phần còn lại
     */
    public function payRemaining()
    {
        requireCustomer();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $bookingId = (int) ($_POST['booking_id'] ?? 0);
            $methodId = (int) ($_POST['method_id'] ?? 0);
            $userId = getUserId();

            try {
                // Validate booking
                $booking = $this->bookingModel->getById($bookingId);

                if (!$booking || $booking['user_id'] != $userId) {
                    setFlashMessage('danger', 'Booking không tồn tại!');
                    redirect('index.php?page=my-bookings');
                }

                // Get payment info
                $paymentInfo = $this->bookingModel->getPaymentStatusInfo($bookingId);

                if ($paymentInfo['is_fully_paid']) {
                    setFlashMessage('info', 'Booking đã thanh toán đủ!');
                    redirect('index.php?page=booking-detail&id=' . $bookingId);
                }

                $remainingAmount = $paymentInfo['remaining_amount'];

                // Create payment
                $transactionId = 'TXN' . time() . rand(1000, 9999);

                $this->paymentModel->booking_id = $bookingId;
                $this->paymentModel->method_id = $methodId;
                $this->paymentModel->amount = $remainingAmount;
                $this->paymentModel->transaction_id = $transactionId;

                $result = $this->paymentModel->create();

                if ($result['success']) {
                    // Update payment_status to PAID
                    $this->bookingModel->updatePaymentStatus($bookingId, 'PAID');

                    setFlashMessage('success', 'Thanh toán thành công!');
                    redirect('index.php?page=booking-detail&id=' . $bookingId);
                } else {
                    setFlashMessage('danger', $result['message']);
                    redirect('index.php?page=booking-detail&id=' . $bookingId);
                }
            } catch (Exception $e) {
                setFlashMessage('danger', 'Lỗi thanh toán: ' . $e->getMessage());
                redirect('index.php?page=my-bookings');
            }
        }
    }
}
