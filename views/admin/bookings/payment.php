<?php

/**
 * Admin Payment Form
 * Form thanh toán phần còn lại cho booking
 * Hỗ trợ thanh toán linh hoạt với nhiều phương thức khác nhau
 */
?>

<?php include 'views/layouts/admin_header.php'; ?>

<div class="container-fluid">
    <!-- ✅ Thông báo về tính linh hoạt thanh toán -->
    <div class="alert alert-success border-start border-5 border-success mb-4">
        <div class="d-flex align-items-start">
            <i class="fas fa-check-circle fa-2x text-success me-3 mt-1"></i>
            <div>
                <h5 class="alert-heading mb-2">
                    <i class="fas fa-info-circle me-2"></i>Thanh toán linh hoạt
                </h5>
                <ul class="mb-0">
                    <li>✅ Bạn có thể chọn <strong>bất kỳ phương thức thanh toán nào</strong></li>
                    <li>✅ Không bắt buộc phải dùng cùng phương thức như lần trước</li>
                    <li>✅ Có thể thanh toán nhiều lần với các phương thức khác nhau</li>
                </ul>
                <hr class="my-2">
                <small class="text-muted">
                    <strong>Ví dụ:</strong> Lần 1 thanh toán bằng tiền mặt, lần 2 có thể dùng chuyển khoản hoặc tiền mặt
                </small>
            </div>
        </div>
    </div>

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fas fa-credit-card me-2 text-primary"></i>
            Thanh toán Booking #<?= htmlspecialchars($booking['id']) ?>
        </h2>
        <a href="index.php?page=admin-bookings-detail&id=<?= $booking['id'] ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Quay lại
        </a>
    </div>

    <?php displayFlashMessage(); ?>

    <div class="row">
        <!-- Left Column: Payment Form -->
        <div class="col-lg-8">
            <!-- Booking Info Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Thông tin đặt sân</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong><i class="fas fa-user me-2 text-primary"></i>Khách hàng:</strong>
                                <span class="ms-2"><?= htmlspecialchars($booking['user_name']) ?></span>
                            </p>
                            <p class="mb-2">
                                <strong><i class="fas fa-phone me-2 text-success"></i>Số điện thoại:</strong>
                                <span class="ms-2"><?= htmlspecialchars($booking['user_phone']) ?></span>
                            </p>
                            <p class="mb-0">
                                <strong><i class="fas fa-building me-2 text-info"></i>Sân:</strong>
                                <span class="ms-2"><?= htmlspecialchars($booking['court_name']) ?></span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong><i class="fas fa-calendar-day me-2 text-warning"></i>Ngày:</strong>
                                <span class="ms-2"><?= date('d/m/Y', strtotime($booking['date'])) ?></span>
                            </p>
                            <p class="mb-2">
                                <strong><i class="fas fa-clock me-2 text-danger"></i>Giờ:</strong>
                                <span class="ms-2"><?= date('H:i', strtotime($booking['time_start'])) ?> - <?= date('H:i', strtotime($booking['time_end'])) ?></span>
                            </p>
                            <p class="mb-0">
                                <strong><i class="fas fa-flag me-2"></i>Trạng thái:</strong>
                                <span class="badge bg-<?= $booking['status'] === 'CONFIRMED' ? 'success' : 'warning' ?> ms-2">
                                    <?= $booking['status'] ?>
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Form Card -->
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-money-bill-wave me-2"></i>
                        Thanh toán phần còn lại
                    </h5>
                </div>
                <div class="card-body">
                    <?php if ($paymentInfo['is_fully_paid']): ?>
                        <!-- Already Fully Paid -->
                        <div class="alert alert-success text-center py-5" role="alert">
                            <i class="fas fa-check-circle fa-3x mb-3 d-block"></i>
                            <h4 class="alert-heading">Đã thanh toán đầy đủ!</h4>
                            <p class="mb-0">Booking này đã được thanh toán 100%</p>
                            <hr>
                            <p class="mb-0">
                                <a href="index.php?page=admin-bookings-payment-history&id=<?= $booking['id'] ?>" class="btn btn-success">
                                    <i class="fas fa-history me-2"></i>Xem lịch sử thanh toán
                                </a>
                            </p>
                        </div>
                    <?php else: ?>
                        <!-- Payment Form -->
                        <form action="index.php?page=admin-bookings-payment-process" method="POST" id="paymentForm">
                            <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                            <input type="hidden" name="payment_type" value="remaining">

                            <!-- Amount Display (Large) -->
                            <div class="text-center mb-4 py-4 bg-light rounded">
                                <label class="form-label text-muted mb-2">Số tiền cần thanh toán</label>
                                <h1 class="display-3 text-danger mb-0 fw-bold">
                                    <?= number_format($paymentInfo['remaining_amount']) ?><small class="fs-4">đ</small>
                                </h1>
                                <small class="text-muted d-block mt-2">
                                    (<?= $paymentInfo['is_deposit_paid'] ? 'Phần còn lại sau khi đặt cọc' : 'Toàn bộ giá trị booking' ?>)
                                </small>
                            </div>

                            <!-- Hidden Amount Input -->
                            <input type="hidden"
                                name="amount"
                                id="amount"
                                value="<?= $paymentInfo['remaining_amount'] ?>">

                            <!-- Payment Breakdown -->
                            <div class="card bg-info bg-opacity-10 border-info mb-4">
                                <div class="card-body">
                                    <h6 class="card-title text-info mb-3">
                                        <i class="fas fa-calculator me-2"></i>Chi tiết thanh toán
                                    </h6>
                                    <div class="row">
                                        <div class="col-6">
                                            <small class="text-muted d-block mb-1">Tổng giá trị booking:</small>
                                            <strong class="fs-5"><?= number_format($paymentInfo['total_amount']) ?>đ</strong>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted d-block mb-1">Đã thanh toán:</small>
                                            <strong class="fs-5 text-success">
                                                <?= number_format($paymentInfo['paid_amount']) ?>đ
                                            </strong>
                                        </div>
                                    </div>
                                    <hr class="my-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong class="text-danger fs-5">Còn phải trả:</strong>
                                        <strong class="text-danger fs-4">
                                            <?= number_format($paymentInfo['remaining_amount']) ?>đ
                                        </strong>
                                    </div>
                                </div>
                            </div>

                            <!-- ✅ Payment Method Selection (Không giới hạn) -->
                            <div class="mb-4">
                                <label for="method_id" class="form-label fw-bold">
                                    <i class="fas fa-wallet me-2"></i>Chọn phương thức thanh toán
                                    <span class="text-danger">*</span>
                                </label>

                                <!-- ✅ Hiển thị lịch sử thanh toán (nếu có) -->
                                <?php if (!empty($paymentHistory)): ?>
                                    <div class="alert alert-info mb-3">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Lịch sử thanh toán:</strong>
                                        <ul class="mb-0 mt-2">
                                            <?php foreach ($paymentHistory as $payment): ?>
                                                <li>
                                                    <strong><?= htmlspecialchars($payment['method_name']) ?></strong> -
                                                    <?= number_format($payment['amount']) ?>đ
                                                    <small class="text-muted">(<?= date('d/m/Y H:i', strtotime($payment['created_at'])) ?>)</small>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <hr class="my-2">
                                        <small class="text-muted">
                                            💡 <strong>Lưu ý:</strong> Bạn có thể chọn phương thức thanh toán khác với lần trước
                                        </small>
                                    </div>
                                <?php endif; ?>

                                <!-- ✅ Dropdown chọn phương thức (TẤT CẢ phương thức) -->
                                <select class="form-select form-select-lg" id="method_id" name="method_id" required>
                                    <option value="">-- Chọn phương thức thanh toán --</option>
                                    <?php if (!empty($paymentMethods)): ?>
                                        <?php foreach ($paymentMethods as $method): ?>
                                            <option value="<?= $method['id'] ?>"
                                                data-provider="<?= htmlspecialchars($method['provider'] ?? '') ?>"
                                                data-icon="<?= htmlspecialchars($method['icon'] ?? 'wallet') ?>">
                                                <?= htmlspecialchars($method['name']) ?>
                                                <?php if (!empty($method['provider'])): ?>
                                                    (<?= htmlspecialchars($method['provider']) ?>)
                                                <?php endif; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="" disabled>Không có phương thức thanh toán nào</option>
                                    <?php endif; ?>
                                </select>

                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-check-circle text-success me-1"></i>
                                    Bạn có thể chọn <strong>bất kỳ phương thức thanh toán nào</strong>, không bắt buộc phải giống lần trước
                                </small>
                            </div>

                            <!-- Selected Method Display -->
                            <div id="selectedMethodDisplay" class="alert alert-light d-none mb-4">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success fa-2x me-3"></i>
                                    <div>
                                        <strong>Phương thức đã chọn:</strong>
                                        <div id="selectedMethodName" class="text-primary fs-5"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Notes -->
                            <div class="mb-4">
                                <label for="notes" class="form-label fw-bold">
                                    <i class="fas fa-sticky-note me-2"></i>Ghi chú
                                    <small class="text-muted fw-normal">(Tùy chọn)</small>
                                </label>
                                <textarea class="form-control"
                                    id="notes"
                                    name="notes"
                                    rows="3"
                                    placeholder="Nhập ghi chú về giao dịch (nếu có)..."></textarea>
                            </div>

                            <!-- Confirmation Checkbox -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input"
                                        type="checkbox"
                                        id="confirmPayment"
                                        required>
                                    <label class="form-check-label" for="confirmPayment">
                                        Tôi xác nhận đã nhận đủ số tiền
                                        <strong class="text-danger"><?= number_format($paymentInfo['remaining_amount']) ?>đ</strong>
                                        từ khách hàng
                                    </label>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid gap-2">
                                <button type="submit"
                                    class="btn btn-success btn-lg"
                                    id="submitBtn"
                                    disabled>
                                    <i class="fas fa-check-circle me-2"></i>
                                    Xác nhận đã thanh toán <?= number_format($paymentInfo['remaining_amount']) ?>đ
                                </button>
                                <button type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="window.history.back()">
                                    <i class="fas fa-times me-2"></i>Hủy bỏ
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right Column: Summary & History -->
        <div class="col-lg-4">
            <!-- Payment Summary Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Tổng quan thanh toán
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                            <span class="text-muted">Tổng tiền booking:</span>
                            <strong class="text-primary fs-5">
                                <?= number_format($paymentInfo['total_amount']) ?>đ
                            </strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                            <span class="text-muted">Đã thanh toán:</span>
                            <strong class="text-success fs-5">
                                <?= number_format($paymentInfo['paid_amount']) ?>đ
                            </strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                            <span class="text-muted">Còn lại:</span>
                            <strong class="text-danger fs-5">
                                <?= number_format($paymentInfo['remaining_amount']) ?>đ
                            </strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Trạng thái:</span>
                            <span class="badge bg-<?= $paymentInfo['payment_status'] === 'PAID' ? 'success' : ($paymentInfo['payment_status'] === 'DEPOSIT' ? 'warning' : 'danger') ?> fs-6">
                                <?php
                                $statusLabels = [
                                    'UNPAID' => 'Chưa thanh toán',
                                    'DEPOSIT' => 'Đã đặt cọc',
                                    'PAID' => 'Đã thanh toán'
                                ];
                                echo $statusLabels[$paymentInfo['payment_status']] ?? $paymentInfo['payment_status'];
                                ?>
                            </span>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mb-3">
                        <label class="form-label small text-muted mb-2">Tiến độ thanh toán</label>
                        <div class="progress" style="height: 30px;">
                            <div class="progress-bar bg-success progress-bar-striped <?= $paymentInfo['is_fully_paid'] ? '' : 'progress-bar-animated' ?>"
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
                            <strong>Chưa hoàn tất!</strong><br>
                            Còn <strong><?= number_format($paymentInfo['remaining_amount']) ?>đ</strong> cần thanh toán.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Payment History Card -->
            <?php if (!empty($paymentHistory)): ?>
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i>
                            Lịch sử thanh toán
                            <span class="badge bg-light text-dark float-end">
                                <?= count($paymentHistory) ?>
                            </span>
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <?php foreach ($paymentHistory as $index => $payment): ?>
                                <div class="list-group-item <?= $index === 0 ? 'border-start border-success border-3' : '' ?>">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <strong class="text-success fs-5">
                                            <i class="fas fa-plus-circle me-1"></i>
                                            <?= number_format($payment['amount']) ?>đ
                                        </strong>
                                        <span class="badge bg-<?= $payment['status'] === 'COMPLETED' ? 'success' : ($payment['status'] === 'REFUNDED' ? 'danger' : 'warning') ?>">
                                            <?= $payment['status'] ?>
                                        </span>
                                    </div>
                                    <small class="text-muted d-block mb-1">
                                        <i class="fas fa-wallet me-1"></i>
                                        <strong><?= htmlspecialchars($payment['method_name']) ?></strong>
                                    </small>
                                    <small class="text-muted d-block mb-1">
                                        <i class="fas fa-clock me-1"></i>
                                        <?= date('d/m/Y H:i', strtotime($payment['created_at'])) ?>
                                    </small>
                                    <?php if (!empty($payment['transaction_id'])): ?>
                                        <small class="text-muted d-block">
                                            <i class="fas fa-hashtag me-1"></i>
                                            <span class="font-monospace"><?= htmlspecialchars($payment['transaction_id']) ?></span>
                                        </small>
                                    <?php endif; ?>
                                    <?php if ($index === 0): ?>
                                        <span class="badge bg-info mt-2">Giao dịch gần nhất</span>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="index.php?page=admin-bookings-payment-history&id=<?= $booking['id'] ?>"
                            class="btn btn-sm btn-outline-secondary w-100">
                            <i class="fas fa-list me-2"></i>Xem đầy đủ lịch sử
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="card shadow-sm">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3 opacity-50"></i>
                        <p class="text-muted mb-0">Chưa có lịch sử thanh toán</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    // ✅ Check form validity
    function checkFormValidity() {
        const methodId = document.getElementById('method_id').value;
        const confirmPayment = document.getElementById('confirmPayment')?.checked || false;
        const submitBtn = document.getElementById('submitBtn');

        if (methodId && confirmPayment) {
            submitBtn.removeAttribute('disabled');
            submitBtn.classList.remove('btn-secondary');
            submitBtn.classList.add('btn-success');
        } else {
            submitBtn.setAttribute('disabled', 'disabled');
            submitBtn.classList.remove('btn-success');
            submitBtn.classList.add('btn-secondary');
        }
    }

    // ✅ Event listeners
    document.addEventListener('DOMContentLoaded', function() {
        const methodSelect = document.getElementById('method_id');
        const confirmCheckbox = document.getElementById('confirmPayment');
        const selectedDisplay = document.getElementById('selectedMethodDisplay');
        const selectedMethodName = document.getElementById('selectedMethodName');

        // Method select change
        if (methodSelect) {
            methodSelect.addEventListener('change', function() {
                checkFormValidity();

                // Show selected method
                if (this.value) {
                    const selectedOption = this.options[this.selectedIndex];
                    const methodName = selectedOption.text;
                    selectedMethodName.textContent = methodName;
                    selectedDisplay.classList.remove('d-none');
                } else {
                    selectedDisplay.classList.add('d-none');
                }
            });
        }

        // Confirm checkbox change
        if (confirmCheckbox) {
            confirmCheckbox.addEventListener('change', checkFormValidity);
        }

        // ✅ Form validation on submit
        const paymentForm = document.getElementById('paymentForm');
        if (paymentForm) {
            paymentForm.addEventListener('submit', function(e) {
                const amount = <?= $paymentInfo['remaining_amount'] ?>;
                const methodSelect = document.getElementById('method_id');

                if (!methodSelect.value) {
                    e.preventDefault();
                    alert('Vui lòng chọn phương thức thanh toán!');
                    return false;
                }

                const methodName = methodSelect.options[methodSelect.selectedIndex].text;

                const confirmMessage = `⚠️ XÁC NHẬN THANH TOÁN\n\n` +
                    `Số tiền: ${amount.toLocaleString('vi-VN')}đ\n` +
                    `Phương thức: ${methodName}\n` +
                    `Booking ID: <?= $booking['id'] ?>\n\n` +
                    `Bạn có chắc chắn đã nhận đủ số tiền từ khách hàng?`;

                if (!confirm(confirmMessage)) {
                    e.preventDefault();
                    return false;
                }

                // Disable submit button to prevent double submit
                const submitBtn = document.getElementById('submitBtn');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang xử lý...';
            });
        }
    });
</script>

<style>
    /* Card hover effect */
    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
    }

    /* Progress bar animation */
    .progress-bar-animated {
        animation: progress-bar-stripes 1s linear infinite;
    }

    @keyframes progress-bar-stripes {
        0% {
            background-position: 1rem 0;
        }

        100% {
            background-position: 0 0;
        }
    }

    /* List group item hover */
    .list-group-item {
        transition: background-color 0.2s ease;
    }

    .list-group-item:hover {
        background-color: #f8f9fa;
    }

    /* Font monospace */
    .font-monospace {
        font-family: 'Courier New', Consolas, monospace;
        font-size: 0.9em;
        background-color: #f8f9fa;
        padding: 2px 6px;
        border-radius: 3px;
    }

    /* Alert custom border */
    .alert {
        border-left: 4px solid;
    }

    .alert-success {
        border-left-color: #198754;
    }

    .alert-warning {
        border-left-color: #ffc107;
    }

    .alert-info {
        border-left-color: #0dcaf0;
    }

    .alert-danger {
        border-left-color: #dc3545;
    }

    /* Form select large */
    .form-select-lg {
        font-size: 1.1rem;
        padding: 0.75rem 1rem;
    }

    /* Button disabled state */
    .btn:disabled {
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Badge custom */
    .badge {
        font-weight: 500;
        padding: 0.5em 0.75em;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .display-3 {
            font-size: 2.5rem;
        }

        .fs-5 {
            font-size: 1rem !important;
        }

        .card-body {
            padding: 1rem;
        }
    }

    /* Print styles */
    @media print {

        .btn,
        .alert-success.border-start {
            display: none !important;
        }
    }
</style>

<?php include 'views/layouts/admin_footer.php'; ?>