<?php

/**
 * Admin Bookings List View
 * Hiển thị danh sách đặt sân với Payment Status
 */
?>

<?php include 'views/layouts/admin_header.php'; ?>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-calendar-check me-2 text-primary"></i>Quản lý đặt sân</h2>
        <div>
            <a href="index.php?page=admin-bookings-calendar" class="btn btn-info me-2">
                <i class="fas fa-calendar-alt me-2"></i>Xem lịch
            </a>
            <a href="index.php?page=admin-bookings-create" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Tạo đặt sân
            </a>
        </div>
    </div>

    <?php displayFlashMessage(); ?>

    <!-- Filter Section -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-3">
                <input type="hidden" name="page" value="admin-bookings">

                <div class="col-md-2">
                    <label class="form-label"><i class="fas fa-tasks me-1"></i>Trạng thái đặt sân</label>
                    <select name="status" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="PENDING" <?= (isset($_GET['status']) && $_GET['status'] === 'PENDING') ? 'selected' : '' ?>>
                            Chờ xác nhận
                        </option>
                        <option value="CONFIRMED" <?= (isset($_GET['status']) && $_GET['status'] === 'CONFIRMED') ? 'selected' : '' ?>>
                            Đã xác nhận
                        </option>
                        <option value="COMPLETED" <?= (isset($_GET['status']) && $_GET['status'] === 'COMPLETED') ? 'selected' : '' ?>>
                            Hoàn thành
                        </option>
                        <option value="CANCELLED" <?= (isset($_GET['status']) && $_GET['status'] === 'CANCELLED') ? 'selected' : '' ?>>
                            Đã hủy
                        </option>
                        <option value="NO_SHOW" <?= (isset($_GET['status']) && $_GET['status'] === 'NO_SHOW') ? 'selected' : '' ?>>
                            Không đến
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label"><i class="fas fa-credit-card me-1"></i>Trạng thái thanh toán</label>
                    <select name="payment_status" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="UNPAID" <?= (isset($_GET['payment_status']) && $_GET['payment_status'] === 'UNPAID') ? 'selected' : '' ?>>
                            Chưa thanh toán
                        </option>
                        <option value="DEPOSIT" <?= (isset($_GET['payment_status']) && $_GET['payment_status'] === 'DEPOSIT') ? 'selected' : '' ?>>
                            Đã đặt cọc
                        </option>
                        <option value="PAID" <?= (isset($_GET['payment_status']) && $_GET['payment_status'] === 'PAID') ? 'selected' : '' ?>>
                            Đã thanh toán
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label"><i class="fas fa-calendar me-1"></i>Từ ngày</label>
                    <input type="date" name="date_from" class="form-control" value="<?= $_GET['date_from'] ?? '' ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label"><i class="fas fa-calendar me-1"></i>Đến ngày</label>
                    <input type="date" name="date_to" class="form-control" value="<?= $_GET['date_to'] ?? '' ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label"><i class="fas fa-building me-1"></i>Sân</label>
                    <select name="court_id" class="form-select">
                        <option value="">Tất cả</option>
                        <?php if (!empty($courts)): ?>
                            <?php foreach ($courts as $court): ?>
                                <option value="<?= $court['id'] ?>" <?= (isset($_GET['court_id']) && $_GET['court_id'] == $court['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($court['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 me-2">
                        <i class="fas fa-filter me-2"></i>Lọc
                    </button>
                    <a href="index.php?page=admin-bookings" class="btn btn-outline-secondary">
                        <i class="fas fa-redo"></i>
                    </a>
                </div>

            </form>
        </div>
    </div>
    <!-- Active Filters Display -->
    <?php
    $activeFilters = [];
    if (!empty($_GET['status'])) $activeFilters[] = 'Trạng thái: ' . $_GET['status'];
    if (!empty($_GET['payment_status'])) $activeFilters[] = 'Thanh toán: ' . $_GET['payment_status'];
    if (!empty($_GET['date_from'])) $activeFilters[] = 'Từ: ' . date('d/m/Y', strtotime($_GET['date_from']));
    if (!empty($_GET['date_to'])) $activeFilters[] = 'Đến: ' . date('d/m/Y', strtotime($_GET['date_to']));
    if (!empty($_GET['court_id'])) {
        $courtName = '';
        foreach ($courts as $court) {
            if ($court['id'] == $_GET['court_id']) {
                $courtName = $court['name'];
                break;
            }
        }
        $activeFilters[] = 'Sân: ' . $courtName;
    }
    ?>

    <?php if (!empty($activeFilters)): ?>
        <div class="alert alert-info mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-filter me-2"></i>
                    <strong>Đang lọc:</strong>
                    <?php foreach ($activeFilters as $filter): ?>
                        <span class="badge bg-primary me-1"><?= $filter ?></span>
                    <?php endforeach; ?>
                </div>
                <a href="index.php?page=admin-bookings" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-times me-1"></i>Xóa bộ lọc
                </a>
            </div>
        </div>
    <?php endif; ?>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <?php
        $bookings = isset($bookings) ? $bookings : [];

        // Stats cho Booking Status
        $bookingStats = [
            'PENDING' => ['title' => 'Chờ xác nhận', 'color' => 'warning', 'icon' => 'clock'],
            'CONFIRMED' => ['title' => 'Đã xác nhận', 'color' => 'info', 'icon' => 'check-circle'],
            'COMPLETED' => ['title' => 'Hoàn thành', 'color' => 'success', 'icon' => 'check-double']
        ];

        // Stats cho Payment Status
        $paymentStats = [
            'UNPAID' => ['title' => 'Chưa thanh toán', 'color' => 'danger', 'icon' => 'times-circle'],
            'DEPOSIT' => ['title' => 'Đã đặt cọc', 'color' => 'warning', 'icon' => 'clock'],
            'PAID' => ['title' => 'Đã thanh toán', 'color' => 'success', 'icon' => 'check-circle']
        ];
        ?>

        <!-- Booking Status Stats -->
        <?php foreach ($bookingStats as $key => $stat): ?>
            <div class="col-md-3 mb-3">
                <div class="card border-left-<?= $stat['color'] ?> shadow h-100 hover-lift">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-<?= $stat['color'] ?> text-uppercase mb-1">
                                <?= $stat['title'] ?>
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count(array_filter($bookings, fn($b) => ($b['status'] ?? '') === $key)) ?>
                            </div>
                        </div>
                        <i class="fas fa-<?= $stat['icon'] ?> fa-2x text-<?= $stat['color'] ?> opacity-75"></i>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Payment Status Stats (Thêm row mới) -->
        <?php foreach ($paymentStats as $key => $stat): ?>
            <div class="col-md-4 mb-3">
                <div class="card border-left-<?= $stat['color'] ?> shadow h-100 hover-lift">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-<?= $stat['color'] ?> text-uppercase mb-1">
                                <i class="fas fa-credit-card me-1"></i><?= $stat['title'] ?>
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count(array_filter($bookings, fn($b) => ($b['payment_status'] ?? 'UNPAID') === $key)) ?>
                            </div>
                        </div>
                        <i class="fas fa-<?= $stat['icon'] ?> fa-2x text-<?= $stat['color'] ?> opacity-75"></i>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Bookings Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div class="input-group w-50">
                <span class="input-group-text bg-light border-end-0">
                    <i class="fas fa-search text-muted"></i>
                </span>
                <input type="text" id="searchInput" class="form-control border-start-0"
                    placeholder="Tìm kiếm theo tên, số điện thoại, sân..."
                    onkeyup="searchTable('searchInput', 'bookingsTable')">
            </div>
            <span class="text-muted">
                <i class="fas fa-list me-1"></i>Tổng: <strong class="text-primary"><?= count($bookings) ?></strong> đặt sân
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="bookingsTable">
                <thead class="table-light">
                    <tr>
                        <th width="80" class="text-center">ID</th>
                        <th width="180">Khách hàng</th>
                        <th width="150">Sân</th>
                        <th width="110" class="text-center">Ngày</th>
                        <th width="130" class="text-center">Giờ</th>
                        <th width="120" class="text-end">Tổng tiền</th>
                        <th width="130" class="text-center">Thanh toán</th>
                        <th width="130" class="text-center">Trạng thái</th>
                        <th width="120" class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 d-block opacity-50"></i>
                                <p class="mb-0 fs-5">Không có dữ liệu đặt sân</p>
                                <small>Thử thay đổi bộ lọc hoặc tạo đặt sân mới</small>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php
                        // Mapping status
                        $statusMap = [
                            'PENDING' => ['label' => 'Chờ XN', 'class' => 'warning', 'icon' => 'clock'],
                            'CONFIRMED' => ['label' => 'Đã XN', 'class' => 'info', 'icon' => 'check-circle'],
                            'COMPLETED' => ['label' => 'Hoàn thành', 'class' => 'success', 'icon' => 'check-double'],
                            'CANCELLED' => ['label' => 'Đã hủy', 'class' => 'danger', 'icon' => 'times-circle'],
                            'NO_SHOW' => ['label' => 'Không đến', 'class' => 'secondary', 'icon' => 'user-slash']
                        ];

                        $paymentStatusMap = [
                            'UNPAID' => ['label' => 'Chưa TT', 'class' => 'danger', 'icon' => 'times-circle'],
                            'DEPOSIT' => ['label' => 'Đặt cọc', 'class' => 'warning', 'icon' => 'clock'],
                            'PAID' => ['label' => 'Đã TT', 'class' => 'success', 'icon' => 'check-circle']
                        ];
                        ?>

                        <?php foreach ($bookings as $b): ?>
                            <tr class="booking-row">
                                <td class="text-center">
                                    <strong class="text-primary">#<?= htmlspecialchars($b['id'] ?? '') ?></strong>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle bg-primary text-white me-2">
                                            <?= strtoupper(substr($b['user_name'] ?? 'N', 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold"><?= htmlspecialchars($b['user_name'] ?? 'N/A') ?></div>
                                            <small class="text-muted">
                                                <i class="fas fa-phone"></i> <?= htmlspecialchars($b['user_phone'] ?? 'N/A') ?>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold">
                                        <i class="fas fa-building text-primary me-1"></i>
                                        <?= htmlspecialchars($b['court_name'] ?? 'N/A') ?>
                                    </div>
                                    <?php if (!empty($b['court_location'])): ?>
                                        <small class="text-muted">
                                            <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($b['court_location']) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">
                                        <i class="fas fa-calendar-day me-1"></i>
                                        <?php
                                        $bookingDate = $b['booking_date'] ?? $b['date'] ?? null;
                                        echo $bookingDate ? date('d/m/Y', strtotime($bookingDate)) : 'N/A';
                                        ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">
                                        <i class="fas fa-clock me-1"></i>
                                        <?php
                                        $startTime = $b['start_time'] ?? $b['time_start'] ?? null;
                                        $endTime = $b['end_time'] ?? $b['time_end'] ?? null;

                                        if ($startTime && $endTime) {
                                            echo date('H:i', strtotime($startTime)) . ' - ' . date('H:i', strtotime($endTime));
                                        } else {
                                            echo 'N/A';
                                        }
                                        ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <strong class="text-success fs-6">
                                        <?php
                                        $totalAmount = $b['total_amount'] ?? 0;
                                        echo number_format($totalAmount);
                                        ?>đ
                                    </strong>
                                    <?php if (!empty($b['deposit_amount']) && $b['deposit_amount'] > 0): ?>
                                        <br>
                                        <small class="text-muted">
                                            Cọc: <?= number_format($b['deposit_amount']) ?>đ
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $paymentStatus = $b['payment_status'] ?? 'UNPAID';
                                    $paymentInfo = $paymentStatusMap[$paymentStatus] ?? ['label' => $paymentStatus, 'class' => 'secondary', 'icon' => 'question'];
                                    ?>
                                    <span class="badge bg-<?= $paymentInfo['class'] ?> px-3 py-2"
                                        data-bs-toggle="tooltip"
                                        title="Trạng thái thanh toán">
                                        <i class="fas fa-<?= $paymentInfo['icon'] ?> me-1"></i>
                                        <?= $paymentInfo['label'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $status = $b['status'] ?? 'PENDING';
                                    $statusInfo = $statusMap[$status] ?? ['label' => $status, 'class' => 'secondary', 'icon' => 'question'];
                                    ?>
                                    <span class="badge bg-<?= $statusInfo['class'] ?> px-3 py-2"
                                        data-bs-toggle="tooltip"
                                        title="Trạng thái đặt sân">
                                        <i class="fas fa-<?= $statusInfo['icon'] ?> me-1"></i>
                                        <?= $statusInfo['label'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="index.php?page=admin-bookings-detail&id=<?= $b['id'] ?>"
                                            class="btn btn-info btn-sm"
                                            data-bs-toggle="tooltip"
                                            title="Xem chi tiết">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <?php if ($status === 'PENDING'): ?>
                                            <a href="index.php?page=admin-bookings-confirm&id=<?= $b['id'] ?>"
                                                class="btn btn-success btn-sm"
                                                data-bs-toggle="tooltip"
                                                title="Xác nhận"
                                                onclick="return confirm('Xác nhận đặt sân này?')">
                                                <i class="fas fa-check"></i>
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($paymentStatus !== 'PAID'): ?>
                                            <a href="index.php?page=admin-bookings-payment&id=<?= $b['id'] ?>"
                                                class="btn btn-primary btn-sm"
                                                data-bs-toggle="tooltip"
                                                title="Thanh toán">
                                                <i class="fas fa-credit-card"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (!empty($bookings)): ?>
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Hiển thị <strong><?= count($bookings) ?></strong> kết quả
                    </div>
                    <!-- Có thể thêm pagination ở đây -->
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Search Function -->
<script>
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

    // Initialize Bootstrap tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>

<style>
    /* Card Border Styles */
    .border-left-warning {
        border-left: 4px solid #f6c23e !important;
    }

    .border-left-info {
        border-left: 4px solid #36b9cc !important;
    }

    .border-left-success {
        border-left: 4px solid #1cc88a !important;
    }

    .border-left-danger {
        border-left: 4px solid #e74a3b !important;
    }

    /* Hover Effect for Cards */
    .hover-lift {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }

    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }

    /* Table Styles */
    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
        cursor: pointer;
    }

    .booking-row {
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
</style>

<?php include 'views/layouts/admin_footer.php'; ?>