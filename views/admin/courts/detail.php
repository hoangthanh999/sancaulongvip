<?php include 'views/layouts/admin_header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-basketball-ball me-2"></i>Chi tiết sân: <?= htmlspecialchars($court['name']) ?></h2>
        <div>
            <a href="index.php?page=admin-courts-pricing&id=<?= $court['id'] ?>" class="btn btn-success me-2">
                <i class="fas fa-dollar-sign me-2"></i>Quản lý giá
            </a>
            <a href="index.php?page=admin-courts-edit&id=<?= $court['id'] ?>" class="btn btn-warning me-2">
                <i class="fas fa-edit me-2"></i>Sửa
            </a>
            <a href="index.php?page=admin-courts" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Quay lại
            </a>
        </div>
    </div>

    <?php displayFlashMessage(); ?>

    <div class="row">
        <!-- Court Info -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Thông tin sân</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Tên sân</label>
                        <h4><?= htmlspecialchars($court['name']) ?></h4>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Vị trí</label>
                        <p>
                            <i class="fas fa-map-marker-alt text-danger me-2"></i>
                            <?= htmlspecialchars($court['location']) ?>
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Trạng thái</label>
                        <p>
                            <?php
                            $statusClass = [
                                'ACTIVE' => 'success',
                                'INACTIVE' => 'secondary',
                                'MAINTENANCE' => 'warning'
                            ];
                            $statusText = [
                                'ACTIVE' => 'Hoạt động',
                                'INACTIVE' => 'Không hoạt động',
                                'MAINTENANCE' => 'Bảo trì'
                            ];
                            ?>
                            <span class="badge bg-<?= $statusClass[$court['status']] ?> fs-6">
                                <?= $statusText[$court['status']] ?>
                            </span>
                        </p>
                    </div>

                    <hr>

                    <div class="mb-2">
                        <small class="text-muted">
                            <i class="far fa-calendar-plus me-1"></i>
                            Ngày tạo: <?= date('d/m/Y H:i', strtotime($court['created_at'])) ?>
                        </small>
                    </div>
                    <div>
                        <small class="text-muted">
                            <i class="far fa-clock me-1"></i>
                            Cập nhật: <?= date('d/m/Y H:i', strtotime($court['updated_at'])) ?>
                        </small>
                    </div>
                </div>
            </div>

            <!-- Pricing Info -->
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-dollar-sign me-2"></i>Bảng giá</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($pricing)): ?>
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2 d-block"></i>
                            <p class="mb-3">Chưa có giá</p>
                            <a href="index.php?page=admin-courts-pricing&id=<?= $court['id'] ?>"
                                class="btn btn-sm btn-success">
                                <i class="fas fa-plus me-1"></i>Thêm giá
                            </a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($pricing as $price): ?>
                            <div class="mb-2 pb-2 border-bottom">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted">
                                            <?= date('H:i', strtotime($price['time_start'])) ?> -
                                            <?= date('H:i', strtotime($price['time_end'])) ?>
                                        </small>
                                    </div>
                                    <div>
                                        <strong class="text-success">
                                            <?= number_format($price['price']) ?>đ
                                        </strong>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Statistics & Bookings -->
        <div class="col-lg-8">
            <!-- Statistics -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-left-primary shadow h-100">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Tổng đặt sân
                            </div>
                            <div class="h5 mb-0 font-weight-bold">
                                <?= isset($bookings) ? count($bookings) : 0 ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-left-warning shadow h-100">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Chờ xác nhận
                            </div>
                            <div class="h5 mb-0 font-weight-bold">
                                <?php
                                if (isset($bookings)) {
                                    echo count(array_filter($bookings, fn($b) => ($b['status'] ?? '') === 'PENDING'));
                                } else {
                                    echo 0;
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-left-success shadow h-100">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Hoàn thành
                            </div>
                            <div class="h5 mb-0 font-weight-bold">
                                <?php
                                if (isset($bookings)) {
                                    echo count(array_filter($bookings, fn($b) => ($b['status'] ?? '') === 'COMPLETED'));
                                } else {
                                    echo 0;
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-left-info shadow h-100">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Doanh thu
                            </div>
                            <div class="h6 mb-0 font-weight-bold">
                                <?php
                                if (isset($bookings)) {
                                    $completedBookings = array_filter($bookings, fn($b) => ($b['status'] ?? '') === 'COMPLETED');
                                    $revenue = array_sum(array_map(fn($b) => $b['total_amount'] ?? 0, $completedBookings));
                                    echo number_format($revenue);
                                } else {
                                    echo '0';
                                }
                                ?>đ
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Recent Bookings -->
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-check me-2"></i>Lịch đặt sân gần đây
                    </h5>
                </div>
                <div class="card-body p-0">
                    <?php if (!isset($bookings) || empty($bookings)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                            <p>Chưa có lịch đặt sân</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Khách hàng</th>
                                        <th>Ngày</th>
                                        <th>Giờ</th>
                                        <th>Tổng tiền</th>
                                        <th>Trạng thái</th>
                                        <th class="text-center">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Show only latest 10 bookings
                                    $recentBookings = array_slice($bookings, 0, 10);
                                    foreach ($recentBookings as $booking):
                                        $bookingDate = $booking['booking_date'] ?? $booking['date'] ?? null;
                                        $startTime = $booking['start_time'] ?? $booking['time_start'] ?? null;
                                        $endTime = $booking['end_time'] ?? $booking['time_end'] ?? null;
                                    ?>
                                        <tr>
                                            <td><strong>#<?= $booking['id'] ?? 'N/A' ?></strong></td>
                                            <td>
                                                <i class="fas fa-user me-1"></i>
                                                <?= htmlspecialchars($booking['user_name'] ?? 'N/A') ?>
                                            </td>
                                            <td>
                                                <small>
                                                    <?= $bookingDate ? date('d/m/Y', strtotime($bookingDate)) : 'N/A' ?>
                                                </small>
                                            </td>
                                            <td>
                                                <small>
                                                    <?php if ($startTime && $endTime): ?>
                                                        <?= date('H:i', strtotime($startTime)) ?> -
                                                        <?= date('H:i', strtotime($endTime)) ?>
                                                    <?php else: ?>
                                                        N/A
                                                    <?php endif; ?>
                                                </small>
                                            </td>
                                            <td>
                                                <strong class="text-success">
                                                    <?= number_format($booking['total_amount'] ?? 0) ?>đ
                                                </strong>
                                            </td>
                                            <td>
                                                <?php
                                                $status = $booking['status'] ?? 'PENDING';
                                                $statusClass = [
                                                    'PENDING' => 'warning',
                                                    'CONFIRMED' => 'info',
                                                    'COMPLETED' => 'success',
                                                    'CANCELLED' => 'danger',
                                                    'NO_SHOW' => 'secondary'
                                                ];
                                                $statusText = [
                                                    'PENDING' => 'Chờ XN',
                                                    'CONFIRMED' => 'Đã XN',
                                                    'COMPLETED' => 'Hoàn thành',
                                                    'CANCELLED' => 'Đã hủy',
                                                    'NO_SHOW' => 'Không đến'
                                                ];
                                                ?>
                                                <span class="badge bg-<?= $statusClass[$status] ?? 'secondary' ?>">
                                                    <?= $statusText[$status] ?? $status ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <a href="index.php?page=admin-bookings-detail&id=<?= $booking['id'] ?>"
                                                    class="btn btn-sm btn-info"
                                                    data-bs-toggle="tooltip"
                                                    title="Xem chi tiết">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if (count($bookings) > 10): ?>
                            <div class="card-footer text-center bg-light">
                                <a href="index.php?page=admin-bookings&court_id=<?= $court['id'] ?>"
                                    class="btn btn-sm btn-info">
                                    <i class="fas fa-list me-1"></i>
                                    Xem tất cả (<?= count($bookings) ?>)
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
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
</style>

<?php include 'views/layouts/admin_footer.php'; ?>