<?php
// File: models/Payment.php

class Payment
{
    private $conn;
    private $table_name = "payments";

    public $id;
    public $booking_id;
    public $method_id;
    public $amount;
    public $status;
    public $transaction_id;
    public $created_at;
    public $updated_at;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Tạo payment mới và cập nhật booking
     */
    public function create()
    {
        try {
            // Gọi stored procedure ProcessPayment
            $query = "CALL ProcessPayment(
                :booking_id, 
                :method_id, 
                :amount, 
                :transaction_id, 
                @payment_id, 
                @message
            )";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':booking_id', $this->booking_id, PDO::PARAM_INT);
            $stmt->bindParam(':method_id', $this->method_id, PDO::PARAM_INT);
            $stmt->bindParam(':amount', $this->amount);
            $stmt->bindParam(':transaction_id', $this->transaction_id);

            $stmt->execute();

            // Lấy output parameters
            $result = $this->conn->query("SELECT @payment_id as payment_id, @message as message")->fetch(PDO::FETCH_ASSOC);

            if ($result['payment_id']) {
                $this->id = $result['payment_id'];
                return [
                    'success' => true,
                    'payment_id' => $result['payment_id'],
                    'message' => $result['message']
                ];
            } else {
                return [
                    'success' => false,
                    'message' => $result['message'] ?? 'Lỗi khi tạo payment'
                ];
            }
        } catch (Exception $e) {
            error_log("Payment create error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Lỗi hệ thống: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Lấy danh sách payment theo booking_id
     */
    public function getByBookingId($bookingId)
    {
        try {
            $query = "SELECT p.*, 
                             pm.name as method_name,
                             pm.provider as method_provider
                      FROM {$this->table_name} p
                      LEFT JOIN payment_methods pm ON p.method_id = pm.id
                      WHERE p.booking_id = :booking_id
                      ORDER BY p.created_at DESC";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':booking_id', $bookingId, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getByBookingId error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Lấy tổng số tiền đã thanh toán
     */
    public function getTotalPaidAmount($bookingId)
    {
        try {
            $query = "SELECT COALESCE(SUM(amount), 0) as total 
                      FROM {$this->table_name}
                      WHERE booking_id = :booking_id 
                      AND status = 'COMPLETED'";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':booking_id', $bookingId, PDO::PARAM_INT);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return floatval($result['total'] ?? 0);
        } catch (Exception $e) {
            error_log("getTotalPaidAmount error: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Lấy thông tin payment status của booking
     */
    public function getPaymentStatusInfo($bookingId)
    {
        try {
            $bookingModel = new Booking($this->conn);
            $booking = $bookingModel->getById($bookingId);

            if (!$booking) {
                return null;
            }

            $totalAmount = floatval($booking['total_amount']);
            $depositAmount = floatval($booking['deposit_amount']);
            $paidAmount = $this->getTotalPaidAmount($bookingId);
            $remainingAmount = $totalAmount - $paidAmount;

            return [
                'booking_id' => $bookingId,
                'total_amount' => $totalAmount,
                'deposit_amount' => $depositAmount,
                'paid_amount' => $paidAmount,
                'remaining_amount' => max(0, $remainingAmount),
                'payment_status' => $booking['payment_status'] ?? 'UNPAID',
                'is_fully_paid' => $paidAmount >= $totalAmount,
                'is_deposit_paid' => $paidAmount >= $depositAmount,
                'percentage_paid' => $totalAmount > 0 ? round(($paidAmount / $totalAmount) * 100, 2) : 0,
                'can_pay_deposit' => $paidAmount < $depositAmount && $depositAmount > 0,
                'can_pay_remaining' => $paidAmount >= $depositAmount && $paidAmount < $totalAmount
            ];
        } catch (Exception $e) {
            error_log("getPaymentStatusInfo error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Lấy payment theo ID
     */
    public function getById($id)
    {
        try {
            $query = "SELECT p.*, 
                             pm.name as method_name,
                             pm.provider as method_provider,
                             b.user_id,
                             u.name as user_name,
                             u.email as user_email
                      FROM {$this->table_name} p
                      LEFT JOIN payment_methods pm ON p.method_id = pm.id
                      LEFT JOIN bookings b ON p.booking_id = b.id
                      LEFT JOIN users u ON b.user_id = u.id
                      WHERE p.id = :id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getById error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Lấy tất cả payment methods
     */
    public function getPaymentMethods()
    {
        try {
            $query = "SELECT * FROM payment_methods WHERE is_active = 1 ORDER BY name";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getPaymentMethods error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Cập nhật trạng thái payment
     */
    public function updateStatus($id, $status)
    {
        try {
            $validStatuses = ['PENDING', 'COMPLETED', 'FAILED', 'REFUNDED'];
            if (!in_array($status, $validStatuses)) {
                return false;
            }

            $query = "UPDATE {$this->table_name} 
                      SET status = :status, 
                          updated_at = NOW() 
                      WHERE id = :id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (Exception $e) {
            error_log("updateStatus error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Refund payment
     */
    public function refund($id, $reason = '')
    {
        try {
            $this->conn->beginTransaction();

            // Cập nhật status payment
            $this->updateStatus($id, 'REFUNDED');

            // Lấy thông tin payment
            $payment = $this->getById($id);

            if ($payment) {
                // Log refund
                $logQuery = "INSERT INTO payment_logs (payment_id, message, response_code, created_at)
                             VALUES (:payment_id, :message, 'REFUND', NOW())";
                $stmt = $this->conn->prepare($logQuery);
                $message = "Refund payment. Reason: " . $reason;
                $stmt->bindParam(':payment_id', $id, PDO::PARAM_INT);
                $stmt->bindParam(':message', $message);
                $stmt->execute();

                // Cập nhật booking payment_status
                $bookingModel = new Booking($this->conn);
                $paymentInfo = $this->getPaymentStatusInfo($payment['booking_id']);

                if ($paymentInfo) {
                    $newStatus = 'UNPAID';
                    if ($paymentInfo['paid_amount'] >= $paymentInfo['deposit_amount']) {
                        $newStatus = 'DEPOSIT';
                    }
                    if ($paymentInfo['paid_amount'] >= $paymentInfo['total_amount']) {
                        $newStatus = 'PAID';
                    }

                    $bookingModel->updatePaymentStatus($payment['booking_id'], $newStatus);
                }
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("refund error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Lấy danh sách tất cả payments (cho admin)
     */
    public function getAll($filters = [])
    {
        try {
            $query = "SELECT p.*, 
                             pm.name as method_name,
                             pm.provider as method_provider,
                             b.id as booking_id,
                             b.date as booking_date,
                             b.total_amount as booking_total,
                             u.name as user_name,
                             u.email as user_email,
                             c.name as court_name
                      FROM {$this->table_name} p
                      LEFT JOIN payment_methods pm ON p.method_id = pm.id
                      LEFT JOIN bookings b ON p.booking_id = b.id
                      LEFT JOIN users u ON b.user_id = u.id
                      LEFT JOIN courts c ON b.court_id = c.id
                      WHERE 1=1";

            // Apply filters
            if (!empty($filters['status'])) {
                $query .= " AND p.status = :status";
            }
            if (!empty($filters['date_from'])) {
                $query .= " AND DATE(p.created_at) >= :date_from";
            }
            if (!empty($filters['date_to'])) {
                $query .= " AND DATE(p.created_at) <= :date_to";
            }
            if (!empty($filters['method_id'])) {
                $query .= " AND p.method_id = :method_id";
            }

            $query .= " ORDER BY p.created_at DESC";

            if (!empty($filters['limit'])) {
                $query .= " LIMIT :limit";
            }

            $stmt = $this->conn->prepare($query);

            // Bind parameters
            if (!empty($filters['status'])) {
                $stmt->bindParam(':status', $filters['status']);
            }
            if (!empty($filters['date_from'])) {
                $stmt->bindParam(':date_from', $filters['date_from']);
            }
            if (!empty($filters['date_to'])) {
                $stmt->bindParam(':date_to', $filters['date_to']);
            }
            if (!empty($filters['method_id'])) {
                $stmt->bindParam(':method_id', $filters['method_id'], PDO::PARAM_INT);
            }
            if (!empty($filters['limit'])) {
                $stmt->bindParam(':limit', $filters['limit'], PDO::PARAM_INT);
            }

            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getAll error: " . $e->getMessage());
            return [];
        }
    }
}
