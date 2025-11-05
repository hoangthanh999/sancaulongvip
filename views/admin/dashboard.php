<?php

/**
 * Admin Dashboard View
 * Hiển thị tổng quan hệ thống quản lý sân cầu lông
 */
?>

<?php include 'views/layouts/admin_header.php'; ?>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fas fa-tachometer-alt me-2"></i>
            Dashboard - Tổng quan hệ thống
        </h2>
        <div>
            <button class="btn btn-outline-secondary" onclick="window.print()">
                <i class="fas fa-print me-2"></i>In báo cáo
            </button>
        </div>
    </div>

    <?php
    // ✅ Khởi tạo biến từ stats
    $totalBookings = $stats['total_bookings'] ?? 0;
    $pendingCount = $stats['pending_bookings'] ?? 0;
    $confirmedBookings = $stats['confirmed_today'] ?? 0;
    $completedBookings = $stats['completed_bookings'] ?? 0;
    $cancelledBookings = $stats['cancelled_bookings'] ?? 0;
    $noShowBookings = $stats['no_show_bookings'] ?? 0;
    $totalRevenue = $stats['total_revenue'] ?? 0;
    $todayRevenue = $stats['today_revenue'] ?? 0;
    $monthRevenue = $stats['month_revenue'] ?? 0;
    $totalUsers = $stats['total_users'] ?? 0;
    $newUsers = $stats['new_users'] ?? 0;
    $totalCourts = $stats['total_courts'] ?? 0;
    $activeCourts = $stats['active_courts'] ?? 0;
    $maintenanceCourts = $stats['maintenance_courts'] ?? 0;
    $todayBookings = $stats['today_bookings'] ?? 0;
    ?>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <!-- Total Bookings -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Tổng đặt sân
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= number_format($totalBookings) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Bookings -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Chờ xác nhận
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= number_format($pendingCount) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Tổng doanh thu
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= number_format($totalRevenue) ?>đ
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Users -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Người dùng
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= number_format($totalUsers) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Stats Row -->
    <div class="row mb-4">
        <!-- Today's Bookings -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Đặt sân hôm nay
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= number_format($todayBookings) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Revenue -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Doanh thu hôm nay
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= number_format($todayRevenue) ?>đ
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Month Revenue -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Doanh thu tháng này
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= number_format($monthRevenue) ?>đ
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- New Users -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Người dùng mới (tháng)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= number_format($newUsers) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-plus fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Revenue Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-area me-2"></i>Doanh thu 7 ngày gần đây
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Booking Status Pie Chart -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-pie me-2"></i>Trạng thái đặt sân
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="bookingStatusChart" style="max-height: 250px;"></canvas>
                    <div class="mt-4 text-center small">
                        <span class="mr-2 mb-2 d-inline-block">
                            <i class="fas fa-circle text-warning"></i> Chờ XN
                        </span>
                        <span class="mr-2 mb-2 d-inline-block">
                            <i class="fas fa-circle text-info"></i> Đã XN
                        </span>
                        <span class="mr-2 mb-2 d-inline-block">
                            <i class="fas fa-circle text-success"></i> Hoàn thành
                        </span>
                        <span class="mr-2 mb-2 d-inline-block">
                            <i class="fas fa-circle text-danger"></i> Đã hủy
                        </span>
                        <span class="mr-2 mb-2 d-inline-block">
                            <i class="fas fa-circle text-secondary"></i> Không đến
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tables Row -->
    <div class="row">
        <!-- Recent Bookings -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-list me-2"></i>Đặt sân gần đây
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Khách hàng</th>
                                    <th>Sân</th>
                                    <th>Ngày</th>
                                    <th>Giờ</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recentBookings = isset($recentBookings) ? $recentBookings : [];

                                // ✅ Định nghĩa status class mapping
                                $statusClassMap = [
                                    'PENDING' => 'warning',
                                    'CONFIRMED' => 'info',
                                    'COMPLETED' => 'success',
                                    'CANCELLED' => 'danger',
                                    'NO_SHOW' => 'secondary'
                                ];

                                $statusLabelMap = [
                                    'PENDING' => 'Chờ xác nhận',
                                    'CONFIRMED' => 'Đã xác nhận',
                                    'COMPLETED' => 'Hoàn thành',
                                    'CANCELLED' => 'Đã hủy',
                                    'NO_SHOW' => 'Không đến'
                                ];

                                if (!empty($recentBookings)):
                                    foreach ($recentBookings as $booking):
                                        $bookingStatus = $booking['status'] ?? 'PENDING';
                                        $badgeClass = $statusClassMap[$bookingStatus] ?? 'secondary';
                                        $statusLabel = $statusLabelMap[$bookingStatus] ?? $bookingStatus;
                                ?>
                                        <tr>
                                            <td><strong>#<?= htmlspecialchars($booking['id'] ?? '') ?></strong></td>
                                            <td>
                                                <div><?= htmlspecialchars($booking['user_name'] ?? 'N/A') ?></div>
                                                <small class="text-muted"><?= htmlspecialchars($booking['user_phone'] ?? '') ?></small>
                                            </td>
                                            <td>
                                                <div><?= htmlspecialchars($booking['court_name'] ?? 'N/A') ?></div>
                                                <small class="text-muted"><?= htmlspecialchars($booking['location'] ?? '') ?></small>
                                            </td>
                                            <td><?= date('d/m/Y', strtotime($booking['date'] ?? 'now')) ?></td>
                                            <td>
                                                <small>
                                                    <?= date('H:i', strtotime($booking['time_start'] ?? 'now')) ?> -
                                                    <?= date('H:i', strtotime($booking['time_end'] ?? 'now')) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= $badgeClass ?>">
                                                    <?= htmlspecialchars($statusLabel) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="index.php?page=admin-bookings-detail&id=<?= htmlspecialchars($booking['id'] ?? '') ?>"
                                                    class="btn btn-sm btn-info" title="Xem chi tiết">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                    endforeach;
                                else:
                                    ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                            <p class="mb-0">Chưa có đặt sân nào</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if (!empty($recentBookings)): ?>
                        <div class="text-center mt-3">
                            <a href="index.php?page=admin-bookings" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-list me-1"></i> Xem tất cả đặt sân
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4 mb-4">
            <!-- Court Status -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-basketball-ball me-2"></i>Trạng thái sân
                    </h6>
                </div>
                <div class="card-body">
                    <?php
                    $activeCount = $activeCourts;
                    $maintenanceCount = $maintenanceCourts;
                    $inactiveCount = max(0, $totalCourts - $activeCount - $maintenanceCount);
                    ?>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-circle text-success me-2"></i>Hoạt động</span>
                            <strong><?= number_format($activeCount) ?></strong>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-success" role="progressbar"
                                style="width: <?= $totalCourts > 0 ? round(($activeCount / $totalCourts) * 100, 2) : 0 ?>%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-circle text-warning me-2"></i>Bảo trì</span>
                            <strong><?= number_format($maintenanceCount) ?></strong>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-warning" role="progressbar"
                                style="width: <?= $totalCourts > 0 ? round(($maintenanceCount / $totalCourts) * 100, 2) : 0 ?>%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-circle text-secondary me-2"></i>Không hoạt động</span>
                            <strong><?= number_format($inactiveCount) ?></strong>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-secondary" role="progressbar"
                                style="width: <?= $totalCourts > 0 ? round(($inactiveCount / $totalCourts) * 100, 2) : 0 ?>%"></div>
                        </div>
                    </div>

                    <hr>

                    <div class="text-center">
                        <h4 class="text-primary fw-bold mb-1"><?= number_format($totalCourts) ?></h4>
                        <p class="text-muted mb-0">Tổng số sân</p>
                    </div>

                    <div class="text-center mt-3">
                        <a href="index.php?page=admin-courts" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-cog me-1"></i> Quản lý sân
                        </a>
                    </div>
                </div>
            </div>

            <!-- Today's Stats -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-calendar-day me-2"></i>Thống kê hôm nay
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-calendar-check text-primary me-2"></i>
                                <span>Đặt sân</span>
                            </div>
                            <strong class="text-primary"><?= number_format($todayBookings) ?></strong>
                        </div>
                    </div>

                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-dollar-sign text-success me-2"></i>
                                <span>Doanh thu</span>
                            </div>
                            <strong class="text-success"><?= number_format($todayRevenue) ?>đ</strong>
                        </div>
                    </div>

                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-clock text-warning me-2"></i>
                                <span>Chờ xác nhận</span>
                            </div>
                            <strong class="text-warning"><?= number_format($pendingCount) ?></strong>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-check-circle text-info me-2"></i>
                                <span>Đã xác nhận</span>
                            </div>
                            <strong class="text-info"><?= number_format($confirmedBookings) ?></strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-bolt me-2"></i>Thao tác nhanh
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="index.php?page=admin-bookings-create" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-2"></i>Tạo đặt sân mới
                        </a>
                        <a href="index.php?page=admin-courts-create" class="btn btn-success btn-sm">
                            <i class="fas fa-plus me-2"></i>Thêm sân mới
                        </a>
                        <a href="index.php?page=admin-users" class="btn btn-info btn-sm">
                            <i class="fas fa-users me-2"></i>Quản lý người dùng
                        </a>
                        <a href="index.php?page=admin-reports" class="btn btn-warning btn-sm">
                            <i class="fas fa-chart-bar me-2"></i>Xem báo cáo
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
    // ============================================
    // REVENUE CHART (7 DAYS)
    // ============================================
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        <?php
        $dailyRevenue = isset($dailyRevenue) ? $dailyRevenue : [];
        $labels = array_column($dailyRevenue, 'date');
        $revenues = array_column($dailyRevenue, 'revenue');

        // Format dates
        $formattedLabels = array_map(function ($date) {
            return date('d/m', strtotime($date));
        }, $labels);
        ?>

        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode($formattedLabels) ?>,
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: <?= json_encode($revenues) ?>,
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Doanh thu: ' + context.parsed.y.toLocaleString('vi-VN') + 'đ';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString('vi-VN') + 'đ';
                            }
                        }
                    }
                }
            }
        });
    }

    // ============================================
    // BOOKING STATUS CHART
    // ============================================
    const statusCtx = document.getElementById('bookingStatusChart');
    if (statusCtx) {
        const chartData = {
            pending: <?= $pendingCount ?>,
            confirmed: <?= $confirmedBookings ?>,
            completed: <?= $completedBookings ?>,
            cancelled: <?= $cancelledBookings ?>,
            noShow: <?= $noShowBookings ?>
        };

        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Chờ xác nhận', 'Đã xác nhận', 'Hoàn thành', 'Đã hủy', 'Không đến'],
                datasets: [{
                    data: [
                        chartData.pending,
                        chartData.confirmed,
                        chartData.completed,
                        chartData.cancelled,
                        chartData.noShow
                    ],
                    backgroundColor: [
                        'rgb(255, 205, 86)', // warning - pending
                        'rgb(54, 162, 235)', // info - confirmed
                        'rgb(75, 192, 192)', // success - completed
                        'rgb(255, 99, 132)', // danger - cancelled
                        'rgb(201, 203, 207)' // secondary - no_show
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: {
                                size: 11
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return label + ': ' + value + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }
</script>

<style>
    /* Card Border Styles */
    .border-left-primary {
        border-left: 4px solid #4e73df !important;
    }

    .border-left-success {
        border-left: 4px solid #1cc88a !important;
    }

    .border-left-info {
        border-left: 4px solid #36b9cc !important;
    }

    .border-left-warning {
        border-left: 4px solid #f6c23e !important;
    }

    /* Card Hover Effect */
    .card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }

    /* Table Styles */
    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }

    /* Badge Styles */
    .badge {
        padding: 0.35em 0.65em;
        font-weight: 500;
    }

    /* Progress Bar Animation */
    .progress-bar {
        transition: width 0.6s ease;
    }

    /* Responsive Text */
    @media (max-width: 768px) {
        .text-xs {
            font-size: 0.7rem;
        }

        .h5 {
            font-size: 1.1rem;
        }
    }

    /* Print Styles */
    @media print {

        .btn,
        .card-header .dropdown {
            display: none !important;
        }

        .card {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
        }
    }
</style>

<?php include 'views/layouts/admin_footer.php'; ?>