<?php include 'views/layouts/admin_header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-user-circle me-2"></i>Chi tiết người dùng #<?= htmlspecialchars($user['id']) ?></h2>
        <div>
            <a href="index.php?page=admin-users-edit&id=<?= htmlspecialchars($user['id']) ?>" class="btn btn-warning me-2">
                <i class="fas fa-edit me-2"></i>Sửa
            </a>
            <a href="index.php?page=admin-users" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Quay lại
            </a>
        </div>
    </div>

    <?php displayFlashMessage(); ?>


    <div class="row">
        <!-- User Info -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <?php if (!empty($user['avatar'])): ?>
                            <img src="public/uploads/avatars/<?= htmlspecialchars($user['avatar']) ?>"
                                class="rounded-circle" width="150" height="150"
                                style="object-fit: cover;" alt="Avatar">
                        <?php else: ?>
                            <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center"
                                style="width: 150px; height: 150px; font-size: 60px;">
                                <?= strtoupper(substr($user['name'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <h4 class="mb-1"><?= htmlspecialchars($user['name']) ?></h4>

                    <?php
                    $roleClass = [
                        'ADMIN' => 'danger',
                        'STAFF' => 'info',
                        'USER' => 'success',
                        'MANAGER' => 'warning'
                    ];
                    $class = $roleClass[$user['role_name']] ?? 'secondary';
                    ?>
                    <span class="badge bg-<?= $class ?> mb-3">
                        <?= htmlspecialchars($user['role_name']) ?>
                    </span>

                    <div class="mb-3">
                        <?php
                        $statusConfig = [
                            'ACTIVE' => ['class' => 'success', 'text' => 'Hoạt động'],
                            'BANNED' => ['class' => 'danger', 'text' => 'Bị cấm'],
                            'INACTIVE' => ['class' => 'secondary', 'text' => 'Không hoạt động'],
                            'PENDING_VERIFICATION' => ['class' => 'warning', 'text' => 'Chờ xác thực']
                        ];
                        $config = $statusConfig[$user['status']] ?? ['class' => 'secondary', 'text' => $user['status']];
                        ?>
                        <span class="badge bg-<?= $config['class'] ?>">
                            <i class="fas fa-circle me-1"></i><?= $config['text'] ?>
                        </span>
                    </div>

                    <hr>

                    <div class="text-start">
                        <p class="mb-2">
                            <i class="fas fa-envelope text-primary me-2"></i>
                            <a href="mailto:<?= htmlspecialchars($user['email']) ?>">
                                <?= htmlspecialchars($user['email']) ?>
                            </a>
                        </p>
                        <p class="mb-2">
                            <i class="fas fa-phone text-success me-2"></i>
                            <?php if (!empty($user['phone'])): ?>
                                <a href="tel:<?= htmlspecialchars($user['phone']) ?>">
                                    <?= htmlspecialchars($user['phone']) ?>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">Chưa cập nhật</span>
                            <?php endif; ?>
                        </p>
                        <?php if (!empty($user['address'])): ?>
                            <p class="mb-2">
                                <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                <?= htmlspecialchars($user['address']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <hr>

                    <div class="text-start">
                        <small class="text-muted">
                            <i class="far fa-calendar-plus me-1"></i>
                            Tham gia: <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                        </small>
                        <br>
                        <small class="text-muted">
                            <i class="far fa-clock me-1"></i>
                            Cập nhật: <?= date('d/m/Y H:i', strtotime($user['updated_at'])) ?>
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics & Activity -->
        <div class="col-lg-8">
            <!-- Statistics -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-left-primary shadow h-100">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Tổng đặt sân
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?= isset($bookings) ? count($bookings) : 0 ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar-check fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-left-success shadow h-100">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Hoàn thành
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php
                                        if (isset($bookings) && !empty($bookings)) {
                                            echo count(array_filter($bookings, fn($b) => $b['status'] === 'COMPLETED'));
                                        } else {
                                            echo 0;
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-check-double fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-left-warning shadow h-100">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Tổng chi tiêu
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php
                                        if (isset($bookings) && !empty($bookings)) {
                                            $totalSpent = array_sum(array_map(
                                                fn($b) => $b['total_amount'],
                                                array_filter($bookings, fn($b) => $b['status'] === 'COMPLETED')
                                            ));
                                            echo number_format($totalSpent);
                                        } else {
                                            echo '0';
                                        }
                                        ?>đ
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-dollar-sign fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Bookings -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>Lịch sử đặt sân gần đây
                    </h5>
                </div>
                <div class="card-body p-0">
                    <?php if (!isset($bookings) || empty($bookings)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                            <p>Chưa có lịch sử đặt sân</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>User ID</th> <!-- ✅ THÊM CỘT DEBUG -->
                                        <th>Sân</th>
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
                                    ?>
                                        <tr>
                                            <td><strong>#<?= htmlspecialchars($booking['id']) ?></strong></td>
                                            <td>
                                                <!-- ✅ HIỂN THỊ USER_ID ĐỂ DEBUG -->
                                                <span class="badge bg-<?= ($booking['user_id'] == $user['id']) ? 'success' : 'danger' ?>">
                                                    <?= htmlspecialchars($booking['user_id']) ?>
                                                </span>
                                            </td>
                                            <td><?= htmlspecialchars($booking['court_name'] ?? 'N/A') ?></td>
                                            <td>
                                                <small>
                                                    <?= date('d/m/Y', strtotime($booking['date'])) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <small>
                                                    <?= date('H:i', strtotime($booking['time_start'])) ?> -
                                                    <?= date('H:i', strtotime($booking['time_end'])) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <strong class="text-success">
                                                    <?= number_format($booking['total_amount']) ?>đ
                                                </strong>
                                            </td>
                                            <td>
                                                <?php
                                                $statusClass = [
                                                    'PENDING' => 'warning',
                                                    'CONFIRMED' => 'info',
                                                    'COMPLETED' => 'success',
                                                    'CANCELLED' => 'danger'
                                                ];
                                                $statusText = [
                                                    'PENDING' => 'Chờ XN',
                                                    'CONFIRMED' => 'Đã XN',
                                                    'COMPLETED' => 'Hoàn thành',
                                                    'CANCELLED' => 'Đã hủy'
                                                ];
                                                $status = $booking['status'];
                                                ?>
                                                <span class="badge bg-<?= $statusClass[$status] ?? 'secondary' ?>">
                                                    <?= $statusText[$status] ?? $status ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <a href="index.php?page=admin-bookings-detail&id=<?= htmlspecialchars($booking['id']) ?>"
                                                    class="btn btn-sm btn-info" title="Xem chi tiết">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if (count($bookings) > 10): ?>
                            <div class="card-footer text-center">
                                <a href="index.php?page=admin-bookings&user_id=<?= htmlspecialchars($user['id']) ?>"
                                    class="btn btn-sm btn-primary">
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

    .border-left-warning {
        border-left: 4px solid #f6c23e !important;
    }
</style>

<?php include 'views/layouts/admin_footer.php'; ?>