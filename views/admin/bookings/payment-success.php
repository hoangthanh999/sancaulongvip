<?php

/**
 * Admin Payment Success Page
 * Hiển thị thông báo thanh toán thành công
 */
?>

<?php include 'views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Success Card -->
            <div class="card shadow-lg border-0 mt-5">
                <div class="card-body text-center py-5">
                    <!-- Success Icon -->
                    <div class="mb-4">
                        <div class="success-checkmark">
                            <div class="check-icon">
                                <span class="icon-line line-tip"></span>
                                <span class="icon-line line-long"></span>
                                <div class="icon-circle"></div>
                                <div class="icon-fix"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Success Message -->
                    <h1 class="text-success mb-3">
                        <i class="fas fa-check-circle"></i> Thanh toán thành công!
                    </h1>
                    <p class="lead text-muted mb-4">
                        Giao dịch của bạn đã được xử lý thành công
                    </p>

                    <!-- Payment Details -->
                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-4">
                                <i class="fas fa-receipt me-2"></i>Chi tiết giao dịch
                            </h5>

                            <div class="row text-start">
                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block mb-1">Mã giao dịch</small>
                                    <strong class="text-primary">
                                        <i class="fas fa-hashtag me-1"></i>
                                        <?= htmlspecialchars($payment['transaction_id']) ?>
                                    </strong>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block mb-1">Booking ID</small>
                                    <strong>
                                        <i class="fas fa-calendar-check me-1"></i>
                                        #<?= htmlspecialchars($payment['booking_id']) ?>
                                    </strong>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block mb-1">Số tiền thanh toán</small>
                                    <strong class="text-success fs-4">
                                        <i class="fas fa-money-bill-wave me-1"></i>
                                        <?= number_format($payment['amount']) ?>đ
                                    </strong>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block mb-1">Phương thức</small>
                                    <strong>
                                        <i class="fas fa-wallet me-1"></i>
                                        <?= htmlspecialchars($payment['method_name']) ?>
                                    </strong>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block mb-1">Thời gian</small>
                                    <strong>
                                        <i class="fas fa-clock me-1"></i>
                                        <?= date('d/m/Y H:i:s', strtotime($payment['created_at'])) ?>
                                    </strong>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block mb-1">Trạng thái</small>
                                    <span class="badge bg-success fs-6">
                                        <i class="fas fa-check-circle me-1"></i>
                                        <?= htmlspecialchars($payment['status']) ?>
                                    </span>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Payment Status Info -->
                            <div class="row text-start">
                                <div class="col-12 mb-3">
                                    <h6 class="text-muted mb-3">
                                        <i class="fas fa-info-circle me-2"></i>Tình trạng thanh toán
                                    </h6>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <small class="text-muted d-block">Tổng tiền booking</small>
                                    <strong><?= number_format($paymentInfo['total_amount']) ?>đ</strong>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <small class="text-muted d-block">Đã thanh toán</small>
                                    <strong class="text-success"><?= number_format($paymentInfo['paid_amount']) ?>đ</strong>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <small class="text-muted d-block">Còn lại</small>
                                    <strong class="<?= $paymentInfo['remaining_amount'] > 0 ? 'text-danger' : 'text-success' ?>">
                                        <?= number_format($paymentInfo['remaining_amount']) ?>đ
                                    </strong>
                                </div>

                                <div class="col-12 mt-3">
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar bg-success progress-bar-striped progress-bar-animated"
                                            role="progressbar"
                                            style="width: <?= $paymentInfo['percentage_paid'] ?>%"
                                            aria-valuenow="<?= $paymentInfo['percentage_paid'] ?>"
                                            aria-valuemin="0"
                                            aria-valuemax="100">
                                            <?= round($paymentInfo['percentage_paid']) ?>% đã thanh toán
                                        </div>
                                    </div>
                                </div>

                                <?php if ($paymentInfo['is_fully_paid']): ?>
                                    <div class="col-12 mt-3">
                                        <div class="alert alert-success mb-0" role="alert">
                                            <i class="fas fa-check-circle me-2"></i>
                                            <strong>Hoàn tất!</strong> Booking này đã được thanh toán đầy đủ.
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="col-12 mt-3">
                                        <div class="alert alert-warning mb-0" role="alert">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            <strong>Lưu ý:</strong> Còn <?= number_format($paymentInfo['remaining_amount']) ?>đ chưa thanh toán.
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Booking Info -->
                    <?php if ($booking): ?>
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title mb-4">
                                    <i class="fas fa-calendar-alt me-2"></i>Thông tin đặt sân
                                </h5>

                                <div class="row text-start">
                                    <div class="col-md-6 mb-3">
                                        <small class="text-muted d-block mb-1">Khách hàng</small>
                                        <strong>
                                            <i class="fas fa-user me-1"></i>
                                            <?= htmlspecialchars($booking['user_name']) ?>
                                        </strong>
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-phone me-1"></i>
                                            <?= htmlspecialchars($booking['user_phone']) ?>
                                        </small>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <small class="text-muted d-block mb-1">Sân</small>
                                        <strong>
                                            <i class="fas fa-building me-1"></i>
                                            <?= htmlspecialchars($booking['court_name']) ?>
                                        </strong>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <small class="text-muted d-block mb-1">Ngày đặt</small>
                                        <strong>
                                            <i class="fas fa-calendar-day me-1"></i>
                                            <?= date('d/m/Y', strtotime($booking['date'])) ?>
                                        </strong>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <small class="text-muted d-block mb-1">Giờ</small>
                                        <strong>
                                            <i class="fas fa-clock me-1"></i>
                                            <?= date('H:i', strtotime($booking['time_start'])) ?> - <?= date('H:i', strtotime($booking['time_end'])) ?>
                                        </strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Action Buttons -->
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="index.php?page=admin-bookings-detail&id=<?= $payment['booking_id'] ?>"
                                class="btn btn-outline-primary w-100">
                                <i class="fas fa-eye me-2"></i>Xem booking
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href="index.php?page=admin-bookings-payment-history&id=<?= $payment['booking_id'] ?>"
                                class="btn btn-outline-info w-100">
                                <i class="fas fa-history me-2"></i>Lịch sử TT
                            </a>
                        </div>

                        <?php if (!$paymentInfo['is_fully_paid']): ?>
                            <div class="col-md-3">
                                <a href="index.php?page=admin-bookings-payment&id=<?= $payment['booking_id'] ?>"
                                    class="btn btn-outline-warning w-100">
                                    <i class="fas fa-credit-card me-2"></i>TT tiếp
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="col-md-3">
                            <a href="index.php?page=admin-bookings"
                                class="btn btn-primary w-100">
                                <i class="fas fa-list me-2"></i>DS đặt sân
                            </a>
                        </div>
                    </div>

                    <!-- Print Button -->
                    <div class="mt-4">
                        <button onclick="window.print()" class="btn btn-outline-secondary">
                            <i class="fas fa-print me-2"></i>In hóa đơn
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Success Checkmark Animation */
    .success-checkmark {
        width: 80px;
        height: 80px;
        margin: 0 auto;
    }

    .success-checkmark .check-icon {
        width: 80px;
        height: 80px;
        position: relative;
        border-radius: 50%;
        box-sizing: content-box;
        border: 4px solid #4CAF50;
    }

    .success-checkmark .check-icon::before {
        top: 3px;
        left: -2px;
        width: 30px;
        transform-origin: 100% 50%;
        border-radius: 100px 0 0 100px;
    }

    .success-checkmark .check-icon::after {
        top: 0;
        left: 30px;
        width: 60px;
        transform-origin: 0 50%;
        border-radius: 0 100px 100px 0;
        animation: rotate-circle 4.25s ease-in;
    }

    .success-checkmark .check-icon::before,
    .success-checkmark .check-icon::after {
        content: '';
        height: 100px;
        position: absolute;
        background: #FFFFFF;
        transform: rotate(-45deg);
    }

    .success-checkmark .icon-line {
        height: 5px;
        background-color: #4CAF50;
        display: block;
        border-radius: 2px;
        position: absolute;
        z-index: 10;
    }

    .success-checkmark .icon-line.line-tip {
        top: 46px;
        left: 14px;
        width: 25px;
        transform: rotate(45deg);
        animation: icon-line-tip 0.75s;
    }

    .success-checkmark .icon-line.line-long {
        top: 38px;
        right: 8px;
        width: 47px;
        transform: rotate(-45deg);
        animation: icon-line-long 0.75s;
    }

    .success-checkmark .icon-circle {
        top: -4px;
        left: -4px;
        z-index: 10;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        position: absolute;
        box-sizing: content-box;
        border: 4px solid rgba(76, 175, 80, .5);
    }

    .success-checkmark .icon-fix {
        top: 8px;
        width: 5px;
        left: 26px;
        z-index: 1;
        height: 85px;
        position: absolute;
        transform: rotate(-45deg);
        background-color: #FFFFFF;
    }

    @keyframes rotate-circle {
        0% {
            transform: rotate(-45deg);
        }

        5% {
            transform: rotate(-45deg);
        }

        12% {
            transform: rotate(-405deg);
        }

        100% {
            transform: rotate(-405deg);
        }
    }

    @keyframes icon-line-tip {
        0% {
            width: 0;
            left: 1px;
            top: 19px;
        }

        54% {
            width: 0;
            left: 1px;
            top: 19px;
        }

        70% {
            width: 50px;
            left: -8px;
            top: 37px;
        }

        84% {
            width: 17px;
            left: 21px;
            top: 48px;
        }

        100% {
            width: 25px;
            left: 14px;
            top: 45px;
        }
    }

    @keyframes icon-line-long {
        0% {
            width: 0;
            right: 46px;
            top: 54px;
        }

        65% {
            width: 0;
            right: 46px;
            top: 54px;
        }

        84% {
            width: 55px;
            right: 0px;
            top: 35px;
        }

        100% {
            width: 47px;
            right: 8px;
            top: 38px;
        }
    }

    /* Print Styles */
    @media print {

        .btn,
        .card-header,
        nav,
        footer {
            display: none !important;
        }

        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }

    /* Card hover effect */
    .card {
        transition: transform 0.2s ease;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .success-checkmark {
            width: 60px;
            height: 60px;
        }

        .success-checkmark .check-icon {
            width: 60px;
            height: 60px;
        }
    }
</style>

<?php include 'views/layouts/footer.php'; ?>