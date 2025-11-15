<?php
require_once __DIR__ . '/../config/database.php';

class Booking
{
    private $conn;
    private $table_name = "bookings";

    public function __construct()
    {
        try {
            $database = new Database();
            $this->conn = $database->getConnection();
        } catch (Exception $e) {
            error_log("Booking constructor error: " . $e->getMessage());
            throw new Exception("Không thể kết nối database");
        }
    }

    /* ======================= 🟢 CẬP NHẬT TRẠNG THÁI ======================= */

    public function updateStatus($id, $status)
    {
        try {
            $query = "UPDATE {$this->table_name} SET status = :status WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':status', $status);

            $result = $stmt->execute();

            // ✅ Kiểm tra lỗi chi tiết
            if (!$result) {
                $errorInfo = $stmt->errorInfo();
                $errorMessage = "SQL Error: " . print_r($errorInfo, true);

                error_log($errorMessage);

                // ✅ HIỂN THỊ TRỰC TIẾP (CHỈ KHI DEBUG)
                echo "<pre>";
                echo "=== DEBUG INFO ===\n";
                echo "Booking ID: $id\n";
                echo "New Status: $status\n";
                echo "Error Info:\n";
                print_r($errorInfo);
                echo "</pre>";
                die(); // Dừng để xem lỗi

                return false;
            }

            // ✅ Kiểm tra số dòng bị ảnh hưởng
            $rowCount = $stmt->rowCount();
            error_log("Rows affected: " . $rowCount);

            // ✅ HIỂN THỊ THÔNG TIN DEBUG
            echo "<pre>";
            echo "=== UPDATE SUCCESS ===\n";
            echo "Booking ID: $id\n";
            echo "New Status: $status\n";
            echo "Rows affected: $rowCount\n";
            echo "</pre>";

            if ($rowCount === 0) {
                error_log("No rows updated for booking ID: " . $id);
                echo "<div style='color: red; padding: 20px; background: #ffe6e6;'>";
                echo "⚠️ WARNING: No rows updated for booking ID: $id";
                echo "</div>";
                return false;
            }

            // ✅ Nếu chuyển sang COMPLETED, xử lý loyalty points
            if ($status === 'COMPLETED') {
                try {
                    echo "<div style='color: blue; padding: 10px;'>Processing loyalty points...</div>";
                    $this->handleLoyaltyPoints($id);
                    echo "<div style='color: green; padding: 10px;'>✅ Loyalty points added successfully!</div>";
                } catch (Exception $e) {
                    $errorMsg = "handleLoyaltyPoints error: " . $e->getMessage();
                    error_log($errorMsg);
                    echo "<div style='color: orange; padding: 10px;'>⚠️ $errorMsg</div>";
                }
            }

            return true;
        } catch (PDOException $e) {
            $errorMsg = "updateStatus PDO error: " . $e->getMessage() . " (Code: " . $e->getCode() . ")";
            error_log($errorMsg);

            // ✅ HIỂN THỊ LỖI PDO
            echo "<pre style='color: red; background: #ffe6e6; padding: 20px;'>";
            echo "=== PDO ERROR ===\n";
            echo "Message: " . $e->getMessage() . "\n";
            echo "Code: " . $e->getCode() . "\n";
            echo "File: " . $e->getFile() . "\n";
            echo "Line: " . $e->getLine() . "\n";
            echo "\nStack Trace:\n";
            echo $e->getTraceAsString();
            echo "</pre>";
            die();

            return false;
        } catch (Exception $e) {
            $errorMsg = "updateStatus error: " . $e->getMessage();
            error_log($errorMsg);

            echo "<pre style='color: red; background: #ffe6e6; padding: 20px;'>";
            echo "=== GENERAL ERROR ===\n";
            echo $e->getMessage();
            echo "</pre>";
            die();

            return false;
        }
    }

    /* ======================= 🟢 XỬ LÝ LOYALTY POINTS THỦ CÔNG ======================= */

    private function handleLoyaltyPoints($bookingId)
    {
        try {
            // Lấy thông tin booking
            $booking = $this->getById($bookingId);
            if (!$booking) {
                return false;
            }

            $userId = $booking['user_id'];
            $totalAmount = $booking['total_amount'];

            // Tính điểm (1 điểm cho mỗi 10,000đ)
            $points = floor($totalAmount / 10000);

            if ($points <= 0) {
                return true; // Không có điểm để thêm
            }

            // Thêm vào bảng loyalty_points
            $query = "INSERT INTO loyalty_points 
                      (user_id, points, transaction_type, reference_type, reference_id, description, created_at)
                      VALUES 
                      (:user_id, :points, 'EARN', 'BOOKING', :booking_id, :description, NOW())";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $userId);
            $stmt->bindParam(':points', $points);
            $stmt->bindParam(':booking_id', $bookingId);
            $description = "Earned from booking #" . $bookingId;
            $stmt->bindParam(':description', $description);
            $stmt->execute();

            // Cập nhật hoặc tạo mới user_loyalty_summary
            $this->updateUserLoyaltySummary($userId, $points);

            return true;
        } catch (Exception $e) {
            error_log("handleLoyaltyPoints error: " . $e->getMessage());
            // Không throw error để không block việc update status
            return false;
        }
    }

    /* ======================= 🟢 CẬP NHẬT LOYALTY SUMMARY ======================= */

    private function updateUserLoyaltySummary($userId, $points)
    {
        try {
            // Kiểm tra xem user đã có record chưa
            $checkQuery = "SELECT id, lifetime_points FROM user_loyalty_summary WHERE user_id = :user_id";
            $stmt = $this->conn->prepare($checkQuery);
            $stmt->bindParam(':user_id', $userId);
            $stmt->execute();
            $existing = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($existing) {
                // Update existing record
                $query = "UPDATE user_loyalty_summary 
                          SET total_points = total_points + :points,
                              available_points = available_points + :points,
                              lifetime_points = lifetime_points + :points,
                              updated_at = NOW()
                          WHERE user_id = :user_id";
            } else {
                // Insert new record
                $query = "INSERT INTO user_loyalty_summary 
                          (user_id, total_points, available_points, lifetime_points, tier, created_at, updated_at)
                          VALUES 
                          (:user_id, :points, :points, :points, 'BRONZE', NOW(), NOW())";
            }

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $userId);
            $stmt->bindParam(':points', $points);
            $stmt->execute();

            // Cập nhật tier
            $this->updateUserTier($userId);

            return true;
        } catch (Exception $e) {
            error_log("updateUserLoyaltySummary error: " . $e->getMessage());
            return false;
        }
    }

    /* ======================= 🟢 CẬP NHẬT TIER ======================= */

    private function updateUserTier($userId)
    {
        try {
            // Lấy lifetime points
            $query = "SELECT lifetime_points FROM user_loyalty_summary WHERE user_id = :user_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $userId);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$result) {
                return false;
            }

            $lifetimePoints = $result['lifetime_points'];

            // Xác định tier
            if ($lifetimePoints >= 1000) {
                $tier = 'PLATINUM';
            } elseif ($lifetimePoints >= 500) {
                $tier = 'GOLD';
            } elseif ($lifetimePoints >= 200) {
                $tier = 'SILVER';
            } else {
                $tier = 'BRONZE';
            }

            // Update tier
            $updateQuery = "UPDATE user_loyalty_summary 
                            SET tier = :tier, 
                                tier_updated_at = NOW() 
                            WHERE user_id = :user_id";
            $stmt = $this->conn->prepare($updateQuery);
            $stmt->bindParam(':tier', $tier);
            $stmt->bindParam(':user_id', $userId);
            $stmt->execute();

            return true;
        } catch (Exception $e) {
            error_log("updateUserTier error: " . $e->getMessage());
            return false;
        }
    }

    /* ======================= 🟢 CÁC METHOD CŨ GIỮ NGUYÊN ======================= */


    public function getById($id)
    {
        try {
            $query = "SELECT b.*, 
                             b.date AS booking_date,
                             b.time_start AS start_time,
                             b.time_end AS end_time,
                             c.name AS court_name, 
                             c.location AS court_location,
                             u.name AS user_name, 
                             u.email AS user_email, 
                             u.phone AS user_phone,
                             r.role_name AS user_role
                      FROM {$this->table_name} b
                      JOIN courts c ON b.court_id = c.id
                      JOIN users u ON b.user_id = u.id
                      LEFT JOIN roles r ON u.role_id = r.id
                      WHERE b.id = :id
                      LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getById error: " . $e->getMessage());
            return null;
        }
    }

    public function getByUserId($user_id)
    {
        try {
            $sql = "SELECT b.*, 
                           b.date AS booking_date,
                           b.time_start AS start_time,
                           b.time_end AS end_time,
                           c.name AS court_name, 
                           c.location AS court_location
                    FROM bookings b
                    JOIN courts c ON b.court_id = c.id
                    WHERE b.user_id = :user_id
                    ORDER BY b.date DESC, b.time_start ASC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getByUserId error: " . $e->getMessage());
            return [];
        }
    }

    public function getByCourtAndDate($courtId, $date)
    {
        try {
            $sql = "SELECT * FROM bookings 
                    WHERE court_id = :court_id 
                      AND date = :date
                      AND status NOT IN ('CANCELLED')";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':court_id', $courtId, PDO::PARAM_INT);
            $stmt->bindParam(':date', $date);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getByCourtAndDate error: " . $e->getMessage());
            return [];
        }
    }

    public function create($data)
    {
        try {
            $sql = "INSERT INTO {$this->table_name} 
                (user_id, court_id, schedule_id, date, time_start, time_end, 
                 total_amount, deposit_amount, booking_type, payment_status, status, notes, created_at)
                VALUES 
                (:user_id, :court_id, :schedule_id, :date, :time_start, :time_end,
                 :total_amount, :deposit_amount, :booking_type, :payment_status, 'PENDING', :notes, NOW())";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':user_id', $data['user_id']);
            $stmt->bindParam(':court_id', $data['court_id']);
            $stmt->bindParam(':schedule_id', $data['schedule_id']);
            $stmt->bindParam(':date', $data['date']);
            $stmt->bindParam(':time_start', $data['time_start']);
            $stmt->bindParam(':time_end', $data['time_end']);
            $stmt->bindParam(':total_amount', $data['total_amount']);
            $stmt->bindParam(':deposit_amount', $data['deposit_amount']);
            $stmt->bindParam(':booking_type', $data['booking_type']);
            $stmt->bindParam(':payment_status', $data['payment_status']); // ✅ NEW
            $stmt->bindParam(':notes', $data['notes']);

            if ($stmt->execute()) {
                return $this->conn->lastInsertId();
            }
            return false;
        } catch (Exception $e) {
            error_log("create error: " . $e->getMessage());
            return false;
        }
    }


    public function cancelBooking($bookingId, $reason = null)
    {
        try {
            $sql = "UPDATE bookings 
                    SET status = 'CANCELLED',
                        notes = CONCAT(IFNULL(notes, ''), 
                            CASE 
                                WHEN :reason <> '' THEN CONCAT('\nLý do hủy: ', :reason)
                                ELSE ''
                            END)
                    WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $bookingId, PDO::PARAM_INT);
            $stmt->bindParam(':reason', $reason);
            return $stmt->execute();
        } catch (Exception $e) {
            error_log("cancelBooking error: " . $e->getMessage());
            return false;
        }
    }

    public function getTodayCount()
    {
        try {
            $sql = "SELECT COUNT(*) AS total FROM {$this->table_name} WHERE date = CURDATE()";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        } catch (Exception $e) {
            error_log("getTodayCount error: " . $e->getMessage());
            return 0;
        }
    }

    public function getMonthRevenue()
    {
        try {
            $sql = "SELECT SUM(total_amount) AS total 
                    FROM {$this->table_name} 
                    WHERE MONTH(date) = MONTH(CURDATE()) 
                    AND YEAR(date) = YEAR(CURDATE())
                    AND status IN ('CONFIRMED', 'COMPLETED')";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0.0;
        } catch (Exception $e) {
            error_log("getMonthRevenue error: " . $e->getMessage());
            return 0.0;
        }
    }

    public function getTotalRevenue()
    {
        try {
            $sql = "SELECT SUM(total_amount) AS total 
                    FROM {$this->table_name}
                    WHERE status IN ('CONFIRMED', 'COMPLETED')";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0.0;
        } catch (Exception $e) {
            error_log("getTotalRevenue error: " . $e->getMessage());
            return 0.0;
        }
    }

    public function getRecentBookings($limit = 10)
    {
        try {
            $sql = "SELECT b.*, 
                           b.date AS booking_date,
                           b.time_start AS start_time,
                           b.time_end AS end_time,
                           c.name AS court_name, 
                           c.location AS court_location, 
                           u.name AS user_name
                    FROM {$this->table_name} b
                    JOIN courts c ON b.court_id = c.id
                    JOIN users u ON b.user_id = u.id
                    ORDER BY b.created_at DESC
                    LIMIT :limit";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getRecentBookings error: " . $e->getMessage());
            return [];
        }
    }

    public function getBookingsByStatus($status)
    {
        try {
            $sql = "SELECT b.*, 
                           b.date AS booking_date,
                           b.time_start AS start_time,
                           b.time_end AS end_time,
                           c.name AS court_name, 
                           c.location AS court_location,
                           u.name AS user_name, 
                           u.phone AS user_phone
                    FROM {$this->table_name} b
                    JOIN courts c ON b.court_id = c.id
                    JOIN users u ON b.user_id = u.id
                    WHERE b.status = :status
                    ORDER BY b.date DESC, b.time_start ASC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':status', $status);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getBookingsByStatus error: " . $e->getMessage());
            return [];
        }
    }

    public function checkAvailability($court_id, $date, $start_time, $end_time)
    {
        try {
            $sql = "SELECT COUNT(*) AS total
                    FROM {$this->table_name}
                    WHERE court_id = :court_id
                      AND date = :date
                      AND status NOT IN ('CANCELLED')
                      AND (time_start < :end_time AND time_end > :start_time)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':court_id', $court_id);
            $stmt->bindParam(':date', $date);
            $stmt->bindParam(':start_time', $start_time);
            $stmt->bindParam(':end_time', $end_time);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row && $row['total'] == 0;
        } catch (Exception $e) {
            error_log("checkAvailability error: " . $e->getMessage());
            return false;
        }
    }

    public function getTotalBookings()
    {
        try {
            $sql = "SELECT COUNT(*) AS total FROM bookings";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)($result['total'] ?? 0);
        } catch (Exception $e) {
            error_log("getTotalBookings error: " . $e->getMessage());
            return 0;
        }
    }

    public function findOrCreateSchedule($courtId, $dayOfWeek, $timeStart, $timeEnd)
    {
        try {
            $query = "SELECT id FROM schedules WHERE court_id = :court_id AND day_of_week = :day_of_week AND time_start = :time_start AND time_end = :time_end LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':court_id', $courtId, PDO::PARAM_INT);
            $stmt->bindParam(':day_of_week', $dayOfWeek, PDO::PARAM_INT);
            $stmt->bindParam(':time_start', $timeStart);
            $stmt->bindParam(':time_end', $timeEnd);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                return $result['id'];
            } else {
                $insertQuery = "INSERT INTO schedules (court_id, day_of_week, time_start, time_end) VALUES (:court_id, :day_of_week, :time_start, :time_end)";
                $stmt2 = $this->conn->prepare($insertQuery);
                $stmt2->bindParam(':court_id', $courtId, PDO::PARAM_INT);
                $stmt2->bindParam(':day_of_week', $dayOfWeek, PDO::PARAM_INT);
                $stmt2->bindParam(':time_start', $timeStart);
                $stmt2->bindParam(':time_end', $timeEnd);
                if ($stmt2->execute()) {
                    return $this->conn->lastInsertId();
                }
            }
        } catch (Exception $e) {
            error_log("findOrCreateSchedule error: " . $e->getMessage());
            return false;
        }
        return false;
    }

    public function getPaymentByBookingId($bookingId)
    {
        try {
            $query = "SELECT * FROM payments WHERE booking_id = :booking_id LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':booking_id', $bookingId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getPaymentByBookingId error: " . $e->getMessage());
            return null;
        }
    }

    public function createPayment($data)
    {
        try {
            // ✅ Lấy status từ $data, mặc định là PENDING
            $status = $data['status'] ?? 'PENDING';

            $query = "INSERT INTO payments (booking_id, method_id, amount, transaction_id, status, created_at) 
                  VALUES (:booking_id, :method_id, :amount, :transaction_id, :status, NOW())";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':booking_id', $data['booking_id'], PDO::PARAM_INT);
            $stmt->bindParam(':method_id', $data['method_id'], PDO::PARAM_INT);
            $stmt->bindParam(':amount', $data['amount']);
            $stmt->bindParam(':transaction_id', $data['transaction_id']);
            $stmt->bindParam(':status', $status);

            if ($stmt->execute()) {
                return $this->conn->lastInsertId();
            }
            return false;
        } catch (Exception $e) {
            error_log("createPayment error: " . $e->getMessage());
            return false;
        }
    }

    public function updatePaymentStatus($bookingId, $paymentStatus)
    {
        try {
            $validStatuses = ['UNPAID', 'DEPOSIT', 'PAID'];
            if (!in_array($paymentStatus, $validStatuses)) {
                throw new Exception("Invalid payment status: $paymentStatus");
            }

            $query = "UPDATE {$this->table_name} 
                      SET payment_status = :payment_status 
                      WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':payment_status', $paymentStatus);
            $stmt->bindParam(':id', $bookingId, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (Exception $e) {
            error_log("updatePaymentStatus error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Lấy tổng số tiền đã thanh toán
     */
    public function getTotalPaidAmount($bookingId)
    {
        try {
            $query = "SELECT COALESCE(SUM(amount), 0) as total 
                      FROM payments 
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
     * Lấy thông tin chi tiết thanh toán
     */
    public function getPaymentStatusInfo($bookingId)
    {
        try {
            $booking = $this->getById($bookingId);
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
     * Lấy lịch sử thanh toán
     */
    public function getPaymentHistory($bookingId)
    {
        try {
            $query = "SELECT p.*, 
                             pm.name as method_name,
                             pm.provider as method_provider
                      FROM payments p
                      LEFT JOIN payment_methods pm ON p.method_id = pm.id
                      WHERE p.booking_id = :booking_id
                      ORDER BY p.created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':booking_id', $bookingId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getPaymentHistory error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Cập nhật getAll() để lấy payment_status
     */
    public function getAll($limit = null)
    {
        try {
            $query = "SELECT b.*, 
                             b.date AS booking_date,
                             b.time_start AS start_time,
                             b.time_end AS end_time,
                             b.payment_status,
                             c.name AS court_name, 
                             c.location AS court_location,
                             u.name AS user_name, 
                             u.phone AS user_phone
                      FROM {$this->table_name} b
                      JOIN courts c ON b.court_id = c.id
                      JOIN users u ON b.user_id = u.id
                      ORDER BY b.created_at DESC";

            if ($limit && is_numeric($limit) && $limit > 0) {
                $query .= " LIMIT " . (int)$limit;
            }

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getAll error: " . $e->getMessage());
            return [];
        }
    }
}
