<?php

/**
 * Admin Payments Management
 * Quản lý tất cả giao dịch thanh toán trong hệ thống
 */
?>

<?php include 'views/layouts/admin_header.php'; ?>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fas fa-money-bill-wave me-2 text-success"></i>
            Quản lý thanh toán
        </h2>
        <div>
            <button class="btn btn-outline-primary me-2" onclick="exportPayments()">
                <i class="fas fa-file-export me-2"></i>Xuất Excel
            </button>
            <a href="index.php?page=admin-bookings" class="btn btn-secondary">
                <i class="fas fa-calendar-check me-2"></i>Quản lý đặt sân
            </a>
        </div>
    </div>

    <?php displayFlashMessage(); ?>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <?php
        $payments = isset($payments) ? $payments : [];

        // Calculate statistics
        $totalPayments = count($payments);
        $completedPayments = array_filter($payments, fn($p) => $p['status'] === 'COMPLETED');
        $totalAmount = array_sum(array_column($completedPayments, 'amount'));
        $pendingPayments = array_filter($payments, fn($p) => $p['status'] === 'PENDING');
        $refundedPayments = array_filter($payments, fn($p) => $p['status'] === 'REFUNDED');
        $refundedAmount = array_sum(array_column($refundedPayments, 'amount'));

        $stats = [
            [
                'title' => 'Tổng giao dịch',
                'value' => number_format($totalPayments),
                'icon' => 'receipt',
                'color' => 'primary',
                'subtitle' => 'Tất cả giao dịch'
            ],
            [
                'title' => 'Thành công',
                'value' => number_format(count($completedPayments)),
                'icon' => 'check-circle',
                'color' => 'success',
                'subtitle' => number_format($totalAmount) . 'đ'
            ],
            [
                'title' => 'Đang xử lý',
                'value' => number_format(count($pendingPayments)),
                'icon' => 'clock',
                'color' => 'warning',
                'subtitle' => 'Chờ xác nhận'
            ],
            [
                'title' => 'Đã hoàn tiền',
                'value' => number_format(count($refundedPayments)),
                'icon' => 'undo',
                'color' => 'danger',
                'subtitle' => number_format($refundedAmount) . 'đ'
            ]
        ];
        ?>

        <?php foreach ($stats as $stat): ?>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-<?= $stat['color'] ?> shadow h-100 py-2 hover-lift">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-<?= $stat['color'] ?> text-uppercase mb-1">
                                    <?= $stat['title'] ?>
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= $stat['value'] ?>
                                </div>
                                <small class="text-muted"><?= $stat['subtitle'] ?></small>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-<?= $stat['icon'] ?> fa-2x text-<?= $stat['color'] ?> opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Filter Section -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-3">
                <input type="hidden" name="page" value="admin-payments">

                <div class="col-md-2">
                    <label class="form-label">
                        <i class="fas fa-tasks me-1"></i>Trạng thái
                    </label>
                    <select name="status" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="PENDING" <?= (isset($_GET['status']) && $_GET['status'] === 'PENDING') ? 'selected' : '' ?>>
                            Đang xử lý
                        </option>
                        <option value="COMPLETED" <?= (isset($_GET['status']) && $_GET['status'] === 'COMPLETED') ? 'selected' : '' ?>>
                            Thành công
                        </option>
                        <option value="FAILED" <?= (isset($_GET['status']) && $_GET['status'] === 'FAILED') ? 'selected' : '' ?>>
                            Thất bại
                        </option>
                        <option value="REFUNDED" <?= (isset($_GET['status']) && $_GET['status'] === 'REFUNDED') ? 'selected' : '' ?>>
                            Đã hoàn tiền
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">
                        <i class="fas fa-wallet me-1"></i>Phương thức
                    </label>
                    <select name="method_id" class="form-select">
                        <option value="">Tất cả</option>
                        <?php if (!empty($paymentMethods)): ?>
                            <?php foreach ($paymentMethods as $method): ?>
                                <option value="<?= $method['id'] ?>" <?= (isset($_GET['method_id']) && $_GET['method_id'] == $method['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($method['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">
                        <i class="fas fa-calendar me-1"></i>Từ ngày
                    </label>
                    <input type="date" name="date_from" class="form-control" value="<?= $_GET['date_from'] ?? '' ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label">
                        <i class="fas fa-calendar me-1"></i>Đến ngày
                    </label>
                    <input type="date" name="date_to" class="form-control" value="<?= $_GET['date_to'] ?? '' ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label">
                        <i class="fas fa-sort-amount-down me-1"></i>Số lượng
                    </label>
                    <select name="limit" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="10" <?= (isset($_GET['limit']) && $_GET['limit'] == '10') ? 'selected' : '' ?>>10</option>
                        <option value="25" <?= (isset($_GET['limit']) && $_GET['limit'] == '25') ? 'selected' : '' ?>>25</option>
                        <option value="50" <?= (isset($_GET['limit']) && $_GET['limit'] == '50') ? 'selected' : '' ?>>50</option>
                        <option value="100" <?= (isset($_GET['limit']) && $_GET['limit'] == '100') ? 'selected' : '' ?>>100</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-2"></i>Lọc
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div class="input-group w-50">
                <span class="input-group-text bg-light border-end-0">
                    <i class="fas fa-search text-muted"></i>
                </span>
                <input type="text" id="searchInput" class="form-control border-start-0"
                    placeholder="Tìm kiếm theo mã GD, khách hàng, sân..."
                    onkeyup="searchTable('searchInput', 'paymentsTable')">
            </div>
            <span class="text-muted">
                <i class="fas fa-list me-1"></i>Tổng: <strong class="text-primary"><?= count($payments) ?></strong> giao dịch
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="paymentsTable">
                <thead class="table-light">
                    <tr>
                        <th width="80" class="text-center">ID</th>
                        <th width="150">Mã giao dịch</th>
                        <th width="120" class="text-center">Booking ID</th>
                        <th width="180">Khách hàng</th>
                        <th width="150">Sân</th>
                        <th width="120" class="text-end">Số tiền</th>
                        <th width="150">Phương thức</th>
                        <th width="130" class="text-center">Trạng thái</th>
                        <th width="150" class="text-center">Thời gian</th>
                        <th width="100" class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)): ?>
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 d-block opacity-50"></i>
                                <p class="mb-0 fs-5">Không có dữ liệu giao dịch</p>
                                <small>Thử thay đổi bộ lọc</small>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php
                        $statusMap = [
                            'PENDING' => ['label' => 'Đang xử lý', 'class' => 'warning', 'icon' => 'clock'],
                            'COMPLETED' => ['label' => 'Thành công', 'class' => 'success', 'icon' => 'check-circle'],
                            'FAILED' => ['label' => 'Thất bại', 'class' => 'danger', 'icon' => 'times-circle'],
                            'REFUNDED' => ['label' => 'Đã hoàn', 'class' => 'secondary', 'icon' => 'undo']
                        ];
                        ?>

                        <?php foreach ($payments as $payment): ?>
                            <tr class="payment-row">
                                <td class="text-center">
                                    <strong class="text-primary">#<?= htmlspecialchars($payment['id']) ?></strong>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border font-monospace">
                                        <?= htmlspecialchars($payment['transaction_id']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="index.php?page=admin-bookings-detail&id=<?= $payment['booking_id'] ?>"
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="tooltip"
                                        title="Xem booking">
                                        #<?= htmlspecialchars($payment['booking_id']) ?>
                                    </a>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle bg-info text-white me-2">
                                            <?= strtoupper(substr($payment['user_name'] ?? 'N', 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold"><?= htmlspecialchars($payment['user_name'] ?? 'N/A') ?></div>
                                            <small class="text-muted">
                                                <i class="fas fa-envelope"></i> <?= htmlspecialchars($payment['user_email'] ?? 'N/A') ?>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold">
                                        <i class="fas fa-building text-primary me-1"></i>
                                        <?= htmlspecialchars($payment['court_name'] ?? 'N/A') ?>
                                    </div>
                                    <?php if (!empty($payment['booking_date'])): ?>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar-day"></i>
                                            <?= date('d/m/Y', strtotime($payment['booking_date'])) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <strong class="<?= $payment['status'] === 'REFUNDED' ? 'text-danger' : 'text-success' ?> fs-6">
                                        <?= $payment['status'] === 'REFUNDED' ? '-' : '' ?>
                                        <?= number_format($payment['amount']) ?>đ
                                    </strong>
                                    <?php if (!empty($payment['booking_total'])): ?>
                                        <br>
                                        <small class="text-muted">
                                            / <?= number_format($payment['booking_total']) ?>đ
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold">
                                        <i class="fas fa-wallet text-success me-1"></i>
                                        <?= htmlspecialchars($payment['method_name'] ?? 'N/A') ?>
                                    </div>
                                    <?php if (!empty($payment['method_provider'])): ?>
                                        <small class="text-muted">
                                            <?= htmlspecialchars($payment['method_provider']) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $status = $payment['status'] ?? 'PENDING';
                                    $statusInfo = $statusMap[$status] ?? ['label' => $status, 'class' => 'secondary', 'icon' => 'question'];
                                    ?>
                                    <span class="badge bg-<?= $statusInfo['class'] ?> px-3 py-2"
                                        data-bs-toggle="tooltip"
                                        title="Trạng thái giao dịch">
                                        <i class="fas fa-<?= $statusInfo['icon'] ?> me-1"></i>
                                        <?= $statusInfo['label'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">
                                        <i class="fas fa-clock me-1"></i>
                                        <?= date('d/m/Y', strtotime($payment['created_at'])) ?>
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        <?= date('H:i:s', strtotime($payment['created_at'])) ?>
                                    </small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="index.php?page=admin-bookings-payment-history&id=<?= $payment['booking_id'] ?>"
                                            class="btn btn-info btn-sm"
                                            data-bs-toggle="tooltip"
                                            title="Xem chi tiết">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <?php if ($status === 'COMPLETED'): ?>
                                            <button class="btn btn-danger btn-sm"
                                                onclick="showRefundModal(<?= $payment['id'] ?>, <?= $payment['amount'] ?>)"
                                                data-bs-toggle="tooltip"
                                                title="Hoàn tiền">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>

                <?php if (!empty($payments)): ?>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="5" class="text-end fw-bold">Tổng cộng:</td>
                            <td class="text-end fw-bold text-success fs-5">
                                <?= number_format($totalAmount) ?>đ
                            </td>
                            <td colspan="4"></td>
                        </tr>
                    </tfoot>
                <?php endif; ?>
            </table>
        </div>

        <?php if (!empty($payments)): ?>
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Hiển thị <strong><?= count($payments) ?></strong> kết quả
                    </div>
                    <div>
                        <small class="text-muted">
                            Tổng tiền thành công: <strong class="text-success"><?= number_format($totalAmount) ?>đ</strong>
                        </small>
                    </div>
                </div>
            </div>
        <?php endif; ?>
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
                        <div class="input-group input-group-lg">
                            <input type="text" class="form-control" id="refundAmount" readonly>
                            <span class="input-group-text">VNĐ</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="refundReason" class="form-label">
                            Lý do hoàn tiền: <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="refundReason" name="reason" rows="3" required
                            placeholder="Nhập lý do hoàn tiền..."></textarea>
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

<!-- Scripts -->
<script>
    // Search function
    function searchTable(inputId, tableId) {
        const input = document.getElementById(inputId);
        const filter = input.value.toUpperCase();
        const table = document.getElementById(tableId);
        const tr = table.getElementsByTagName('tr');

        for (let i = 1; i < tr.length; i++) {
            let txtValue = tr[i].textContent || tr[i].innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = '';
            } else {
                tr[i].style.display = 'none';
            }
        }
    }

    // Show refund modal
    function showRefundModal(paymentId, amount) {
        document.getElementById('refundPaymentId').value = paymentId;
        document.getElementById('refundAmount').value = amount.toLocaleString('vi-VN');

        const modal = new bootstrap.Modal(document.getElementById('refundModal'));
        modal.show();
    }

    // Export payments to Excel
    function exportPayments() {
        // Get current filters
        const params = new URLSearchParams(window.location.search);
        params.set('export', 'excel');

        // Create download link
        window.location.href = 'index.php?' + params.toString();
    }

    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>

<style>
    /* Card Border Styles */
    .border-left-primary {
        border-left: 4px solid #4e73df !important;
    }

    .border-left-success {
        border-left: 4px solid #1cc88a !important;
    }

    .border-left-warning {
        border-left: 4px solid #f6c23e !important;
    }

    .border-left-danger {
        border-left: 4px solid #e74a3b !important;
    }

    /* Hover Effects */
    .hover-lift {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }

    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
        cursor: pointer;
    }

    .payment-row {
        transition: all 0.2s ease;
    }

    /* Avatar Circle */
    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.1rem;
    }

    /* Badge Styles */
    .badge {
        font-weight: 500;
        font-size: 0.85em;
        letter-spacing: 0.3px;
    }

    .font-monospace {
        font-family: 'Courier New', monospace;
        font-size: 0.9em;
    }

    /* Button Group */
    .btn-group .btn {
        padding: 0.35rem 0.6rem;
        transition: all 0.2s ease;
    }

    .btn-group .btn:hover {
        transform: scale(1.1);
    }

    /* Search Input */
    .input-group .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    /* Opacity Helper */
    .opacity-75 {
        opacity: 0.75;
    }

    .opacity-50 {
        opacity: 0.5;
    }

    /* Table Footer */
    tfoot tr {
        background-color: #f8f9fa;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .table-responsive {
            font-size: 0.875rem;
        }

        .btn-group .btn {
            padding: 0.25rem 0.4rem;
            font-size: 0.75rem;
        }

        .avatar-circle {
            width: 32px;
            height: 32px;
            font-size: 0.9rem;
        }

        .badge {
            font-size: 0.75em;
            padding: 0.25em 0.5em !important;
        }
    }

    /* Print Styles */
    @media print {

        .btn,
        .card-header,
        nav,
        footer,
        .modal {
            display: none !important;
        }

        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>

<?php include 'views/layouts/admin_footer.php'; ?>