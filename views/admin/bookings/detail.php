<?php include 'views/layouts/admin_header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-info-circle me-2"></i>Chi tiết đặt sân #<?= $booking['id'] ?></h2>
        <a href="index.php?page=admin-bookings" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Quay lại
        </a>
    </div>

    <?php displayFlashMessage(); ?>

    <div class="row">
        <!-- Thông tin đặt sân -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Thông tin đặt sân</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Sân</label>
                            <p class="h5">
                                <i class="fas fa-basketball-ball text-success me-2"></i>
                                <?= htmlspecialchars($booking['court_name']) ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Vị trí</label>
                            <p>
                                <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                <?= htmlspecialchars($booking['court_location'] ?? '-') ?>
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Ngày đặt</label>
                            <p class="h5">
                                <i class="far fa-calendar me-2"></i>
                                <?= date('d/m/Y', strtotime($booking['booking_date'])) ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Khung giờ</label>
                            <p class="h5">
                                <i class="far fa-clock me-2"></i>
                                <?= date('H:i', strtotime($booking['start_time'])) ?> -
                                <?= date('H:i', strtotime($booking['end_time'])) ?>
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Loại đặt sân</label>
                            <p>
                                <span class="badge bg-<?= $booking['booking_type'] === 'SINGLE' ? 'primary' : 'info' ?>">
                                    <?= $booking['booking_type'] === 'SINGLE' ? 'Đặt lẻ' : 'Đặt cố định' ?>
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Trạng thái</label>
                            <?php
                            $statusClass = [
                                'PENDING' => 'warning',
                                'CONFIRMED' => 'info',
                                'COMPLETED' => 'success',
                                'CANCELLED' => 'danger'
                            ];
                            $statusText = [
                                'PENDING' => 'Chờ xác nhận',
                                'CONFIRMED' => 'Đã xác nhận',
                                'COMPLETED' => 'Hoàn thành',
                                'CANCELLED' => 'Đã hủy'
                            ];
                            ?>
                            <p>
                                <span class="badge bg-<?= $statusClass[$booking['status']] ?? 'secondary' ?> fs-6">
                                    <?= $statusText[$booking['status']] ?? $booking['status'] ?>
                                </span>
                            </p>
                        </div>
                    </div>

                    <?php if (!empty($booking['notes'])): ?>
                        <div class="mb-3">
                            <label class="text-muted small">Ghi chú</label>
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-sticky-note me-2"></i>
                                <?= nl2br(htmlspecialchars($booking['notes'])) ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <label class="text-muted small">Ngày tạo</label>
                            <p>
                                <i class="far fa-calendar-plus me-1"></i>
                                <?= date('d/m/Y H:i', strtotime($booking['created_at'])) ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Cập nhật lần cuối</label>
                            <p>
                                <i class="far fa-clock me-1"></i>
                                <?= isset($booking['updated_at']) ? date('d/m/Y H:i', strtotime($booking['updated_at'])) : '-' ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thông tin khách hàng -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Thông tin khách hàng</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Họ tên</label>
                            <p class="h5">
                                <i class="fas fa-user-circle me-2"></i>
                                <?= htmlspecialchars($booking['user_name'] ?? $booking['full_name'] ?? '-') ?>
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Email</label>
                            <p>
                                <i class="fas fa-envelope me-2"></i>
                                <a href="mailto:<?= $booking['user_email'] ?? '' ?>">
                                    <?= htmlspecialchars($booking['user_email'] ?? '-') ?>
                                </a>
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Số điện thoại</label>
                            <p>
                                <i class="fas fa-phone me-2"></i>
                                <a href="tel:<?= $booking['user_phone'] ?? '' ?>">
                                    <?= htmlspecialchars($booking['user_phone'] ?? '-') ?>
                                </a>
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Vai trò</label>
                            <p>
                                <span class="badge bg-secondary">
                                    <?= htmlspecialchars($booking['user_role'] ?? 'USER') ?>
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thanh toán & hành động -->
        <div class="col-lg-4">
            <!-- Thanh toán -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-dollar-sign me-2"></i>Thông tin thanh toán</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tổng tiền:</span>
                            <strong class="text-success">
                                <?= number_format($booking['total_amount'] ?? $booking['total_price']) ?>đ
                            </strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Đặt cọc:</span>
                            <strong class="text-warning">
                                <?= number_format($booking['deposit_amount'] ?? 0) ?>đ
                            </strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span>Còn lại:</span>
                            <strong class="text-danger h5">
                                <?= number_format(($booking['total_amount'] ?? $booking['total_price']) - ($booking['deposit_amount'] ?? 0)) ?>đ
                            </strong>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Trạng thái thanh toán</label>
                        <?php
                        $paymentClass = [
                            'UNPAID' => 'danger',
                            'DEPOSIT' => 'warning',
                            'PAID' => 'success'
                        ];
                        $paymentText = [
                            'UNPAID' => 'Chưa thanh toán',
                            'DEPOSIT' => 'Đã đặt cọc',
                            'PAID' => 'Đã thanh toán'
                        ];
                        $ps = $booking['payment_status'] ?? 'UNPAID';
                        ?>
                        <p>
                            <span class="badge bg-<?= $paymentClass[$ps] ?? 'secondary' ?> fs-6">
                                <?= $paymentText[$ps] ?? 'Không rõ' ?>
                            </span>
                        </p>
                    </div>

                    <?php if (!empty($booking['payment_method'])): ?>
                        <div class="mb-3">
                            <label class="text-muted small">Phương thức thanh toán</label>
                            <p>
                                <i class="fas fa-credit-card me-2"></i>
                                <?= htmlspecialchars($booking['payment_method']) ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Hành động -->
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Thao tác</h5>
                </div>
                <div class="card-body">
                    <?php if ($booking['status'] === 'PENDING'): ?>
                        <form method="POST" action="index.php?page=admin-bookings-update-status" class="mb-2">
                            <input type="hidden" name="id" value="<?= $booking['id'] ?>">
                            <input type="hidden" name="status" value="CONFIRMED">
                            <button type="submit" class="btn btn-success w-100 mb-2"
                                onclick="return confirm('Xác nhận đặt sân này?')">
                                <i class="fas fa-check me-2"></i>Xác nhận đặt sân
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php if ($booking['status'] === 'CONFIRMED'): ?>
                        <form method="POST" action="index.php?page=admin-bookings-update-status" class="mb-2">
                            <input type="hidden" name="id" value="<?= $booking['id'] ?>">
                            <input type="hidden" name="status" value="COMPLETED">
                            <button type="submit" class="btn btn-primary w-100 mb-2"
                                onclick="return confirm('Đánh dấu hoàn thành?')">
                                <i class="fas fa-check-double me-2"></i>Hoàn thành
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php if (in_array($booking['status'], ['PENDING', 'CONFIRMED'])): ?>
                        <form method="POST" action="index.php?page=admin-bookings-update-status" class="mb-2">
                            <input type="hidden" name="id" value="<?= $booking['id'] ?>">
                            <input type="hidden" name="status" value="CANCELLED">
                            <button type="submit" class="btn btn-danger w-100 mb-2"
                                onclick="return confirm('Hủy đặt sân này?')">
                                <i class="fas fa-times me-2"></i>Hủy đặt sân
                            </button>
                        </form>
                    <?php endif; ?>

                    <a href="index.php?page=admin-bookings" class="btn btn-secondary w-100">
                        <i class="fas fa-arrow-left me-2"></i>Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layouts/admin_footer.php'; ?>