<?php

/**
 * Admin Payment History Page
 * Hiển thị lịch sử thanh toán của booking
 */
?>

<?php include 'views/layouts/header.php'; ?>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fas fa-history me-2 text-primary"></i>
            Lịch sử thanh toán - Booking #<?= htmlspecialchars($booking['id']) ?>
        </h2>
        <div>
            <a href="index.php?page=admin-bookings-detail&id=<?= $booking['id'] ?>" class="btn btn-secondary me-2">
                <i class="fas fa-arrow-left me-2"></i>Quay lại
            </a>
            <?php if (!$paymentInfo['is_fully_paid']): ?>
                <a href="index.php?page=admin-bookings-payment&id=<?= $booking['id'] ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Thanh toán thêm
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?php displayFlashMessage(); ?>

    <div class="row">
        <!-- Left Column: Payment History -->
        <div class="col-lg-8">
            <!-- Booking Info Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Thông tin đặt sân</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <p class="mb-2">
                                <strong>Khách hàng:</strong><br>
                                <i class="fas fa-user me-1"></i><?= htmlspecialchars($booking['user_name']) ?><br>
                                <small class="text-muted">
                                    <i class="fas fa-phone me-1"></i><?= htmlspecialchars($booking['user_phone']) ?>
                                </small>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-2">
                                <strong>Sân:</strong><br>
                                <i class="fas fa-building me-1"></i><?= htmlspecialchars($booking['court_name']) ?>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-2">
                                <strong>Ngày & Giờ:</strong><br>
                                <i class="fas fa-calendar-day me-1"></i><?= date('d/m/Y', strtotime($booking['date'])) ?><br>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i><?= date('H:i', strtotime($booking['time_start'])) ?> - <?= date('H:i', strtotime($booking['time_end'])) ?>
                                </small>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment History Timeline -->
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Lịch sử giao dịch</h5>
                    <span class="badge bg-primary"><?= count($payments) ?> giao dịch</span>
                </div>
                <div class="card-body">
                    <?php if (empty($payments)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 d-block opacity-50"></i>
                            <p class="mb-0">Chưa có giao dịch nào</p>
                        </div>
                    <?php else: ?>
                        <div class="timeline">
                            <?php foreach ($payments as $index => $payment): ?>
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-<?= $payment['status'] === 'COMPLETED' ? 'success' : ($payment['status'] === 'REFUNDED' ? 'danger' : 'warning') ?>">
                                        <i class="fas fa-<?= $payment['status'] === 'COMPLETED' ? 'check' : ($payment['status'] === 'REFUNDED' ? 'undo' : 'clock') ?>"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="card mb-3">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-3">
                                                    <div>
                                                        <h5 class="mb-1">
                                                            <span class="badge bg-<?= $payment['status'] === 'COMPLETED' ? 'success' : ($payment['status'] === 'REFUNDED' ? 'danger' : 'warning') ?>">
                                                                <?= $payment['status'] ?>
                                                            </span>
                                                        </h5>
                                                        <small class="text-muted">
                                                            <i class="fas fa-clock me-1"></i>
                                                            <?= date('d/m/Y H:i:s', strtotime($payment['created_at'])) ?>
                                                        </small>
                                                    </div>
                                                    <div class="text-end">
                                                        <h3 class="mb-0 text-<?= $payment['status'] === 'REFUNDED' ? 'danger' : 'success' ?>">
                                                            <?= $payment['status'] === 'REFUNDED' ? '-' : '+' ?><?= number_format($payment['amount']) ?>đ
                                                        </h3>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <small class="text-muted d-block mb-1">Mã giao dịch</small>
                                                        <strong class="text-primary">
                                                            <i class="fas fa-hashtag me-1"></i>
                                                            <?= htmlspecialchars($payment['transaction_id']) ?>
                                                        </strong>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <small class="text-muted d-block mb-1">Phương thức</small>
                                                        <strong>
                                                            <i class="fas fa-wallet me-1"></i>
                                                            <?= htmlspecialchars($payment['method_name']) ?>
                                                            <small class="text-muted">(<?= htmlspecialchars($payment['method_provider']) ?>)</small>
                                                        </strong>
                                                    </div>
                                                </div>

                                                <?php if ($payment['status'] === 'COMPLETED' && $index === 0): ?>
                                                    <div class="mt-3">
                                                        <button class="btn btn-sm btn-outline-danger"
                                                            onclick="showRefundModal(<?= $payment['id'] ?>, <?= $payment['amount'] ?>)">
                                                            <i class="fas fa-undo me-1"></i>Hoàn tiền
                                                        </button>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right Column: Summary -->
        <div class="col-lg-4">
            <!-- Payment Summary Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Tổng quan thanh toán</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Tổng tiền booking:</span>
                            <strong class="fs-5 text-primary"><?= number_format($paymentInfo['total_amount']) ?>đ</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Đã thanh toán:</span>
                            <strong class="fs-5 text-success"><?= number_format($paymentInfo['paid_amount']) ?>đ</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Còn lại:</span>
                            <strong class="fs-5 text-danger"><?= number_format($paymentInfo['remaining_amount']) ?>đ</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Trạng thái:</span>
                            <span class="badge bg-<?= $paymentInfo['payment_status'] === 'PAID' ? 'success' : ($paymentInfo['payment_status'] === 'DEPOSIT' ? 'warning' : 'danger') ?> fs-6">
                                <?= $paymentInfo['payment_status'] ?>
                            </span>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mb-3">
                        <label class="form-label small text-muted">Tiến độ thanh toán</label>
                        <div class="progress" style="height: 30px;">
                            <div class="progress-bar bg-success progress-bar-striped"
                                role="progressbar"
                                style="width: <?= $paymentInfo['percentage_paid'] ?>%"
                                aria-valuenow="<?= $paymentInfo['percentage_paid'] ?>"
                                aria-valuemin="0"
                                aria-valuemax="100">
                                <strong><?= round($paymentInfo['percentage_paid']) ?>%</strong>
                            </div>
                        </div>
                    </div>

                    <?php if ($paymentInfo['is_fully_paid']): ?>
                        <div class="alert alert-success mb-0" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Hoàn tất!</strong> Đã thanh toán đầy đủ.
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning mb-0" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Chưa hoàn tất!</strong> Còn <?= number_format($paymentInfo['remaining_amount']) ?>đ.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Statistics Card -->
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Thống kê</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Tổng giao dịch:</span>
                            <strong><?= count($payments) ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Thành công:</span>
                            <strong class="text-success">
                                <?= count(array_filter($payments, fn($p) => $p['status'] === 'COMPLETED')) ?>
                            </strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Hoàn tiền:</span>
                            <strong class="text-danger">
                                <?= count(array_filter($payments, fn($p) => $p['status'] === 'REFUNDED')) ?>
                            </strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Đang xử lý:</span>
                            <strong class="text-warning">
                                <?= count(array_filter($payments, fn($p) => $p['status'] === 'PENDING')) ?>
                            </strong>
                        </div>
                    </div>

                    <hr>

                    <div>
                        <small class="text-muted d-block mb-2">Giao dịch gần nhất:</small>
                        <?php if (!empty($payments)): ?>
                            <strong><?= date('d/m/Y H:i', strtotime($payments[0]['created_at'])) ?></strong>
                        <?php else: ?>
                            <span class="text-muted">Chưa có</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Refund Modal -->
<div class="modal fade" id="refundModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="index.php?page=admin-bookings-payment-refund" method="POST">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-undo me-2"></i>Xác nhận hoàn tiền
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="payment_id" id="refundPaymentId">

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Cảnh báo:</strong> Hành động này không thể hoàn tác!
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Số tiền hoàn:</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="refundAmount" readonly>
                            <span class="input-group-text">VNĐ</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="refundReason" class="form-label">Lý do hoàn tiền: <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="refundReason" name="reason" rows="3" required placeholder="Nhập lý do hoàn tiền..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Hủy
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-check me-2"></i>Xác nhận hoàn tiền
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function showRefundModal(paymentId, amount) {
        document.getElementById('refundPaymentId').value = paymentId;
        document.getElementById('refundAmount').value = amount.toLocaleString('vi-VN');

        const modal = new bootstrap.Modal(document.getElementById('refundModal'));
        modal.show();
    }
</script>

<style>
    /* Timeline Styles */
    .timeline {
        position: relative;
        padding-left: 50px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 20px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e9ecef;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 30px;
    }

    .timeline-marker {
        position: absolute;
        left: -38px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        box-shadow: 0 0 0 4px #fff;
        z-index: 1;
    }

    .timeline-content {
        position: relative;
    }

    .timeline-item:last-child {
        margin-bottom: 0;
    }

    /* Card hover effect */
    .timeline-content .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .timeline-content .card:hover {
        transform: translateX(5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .timeline {
            padding-left: 30px;
        }

        .timeline::before {
            left: 10px;
        }

        .timeline-marker {
            left: -28px;
            width: 30px;
            height: 30px;
            font-size: 1rem;
        }
    }
</style>

<?php include 'views/layouts/footer.php'; ?>