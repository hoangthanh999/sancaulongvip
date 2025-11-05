<?php include 'views/layouts/admin_header.php'; ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-calendar-alt me-2"></i>Lịch đặt sân</h2>
        <div>
            <a href="index.php?page=admin-bookings" class="btn btn-secondary me-2">
                <i class="fas fa-list me-2"></i>Xem danh sách
            </a>
            <a href="index.php?page=admin-bookings-create" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Tạo đặt sân
            </a>
        </div>
    </div>

    <?php displayFlashMessage(); ?>

    <!-- Filter -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-3">
                <input type="hidden" name="page" value="admin-bookings-calendar">

                <div class="col-md-4">
                    <label class="form-label">Ngày</label>
                    <input type="date" name="date" class="form-control"
                        value="<?= $date ?>" onchange="this.form.submit()">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Sân</label>
                    <select name="court_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả sân</option>
                        <?php foreach ($courts as $court): ?>
                            <option value="<?= $court['id'] ?>"
                                <?= ($courtId == $court['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($court['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-2"></i>Lọc
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Calendar View -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="far fa-calendar me-2"></i>
                Lịch ngày <?= date('d/m/Y', strtotime($date)) ?>
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="100">Giờ</th>
                            <?php
                            $displayCourts = $courtId ? array_filter($courts, fn($c) => $c['id'] == $courtId) : $courts;
                            foreach ($displayCourts as $court):
                            ?>
                                <th class="text-center">
                                    <i class="fas fa-basketball-ball me-1"></i>
                                    <?= htmlspecialchars($court['name']) ?>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Generate time slots from 6:00 to 23:00
                        for ($hour = 6; $hour < 23; $hour++):
                            $timeStart = sprintf('%02d:00:00', $hour);
                            $timeEnd = sprintf('%02d:00:00', $hour + 1);
                        ?>
                            <tr>
                                <td class="text-center align-middle bg-light">
                                    <strong><?= sprintf('%02d:00', $hour) ?></strong>
                                    <br>
                                    <small class="text-muted"><?= sprintf('%02d:00', $hour + 1) ?></small>
                                </td>
                                <?php foreach ($displayCourts as $court): ?>
                                    <?php
                                    // Check if this slot is booked
                                    $booked = null;
                                    foreach ($bookings as $booking) {
                                        if (
                                            $booking['court_id'] == $court['id'] &&
                                            $booking['date'] == $date &&
                                            $booking['status'] !== 'CANCELLED'
                                        ) {

                                            $bookingStart = strtotime($booking['time_start']);
                                            $bookingEnd = strtotime($booking['time_end']);
                                            $slotStart = strtotime($timeStart);
                                            $slotEnd = strtotime($timeEnd);

                                            if ($slotStart >= $bookingStart && $slotStart < $bookingEnd) {
                                                $booked = $booking;
                                                break;
                                            }
                                        }
                                    }
                                    ?>
                                    <td class="text-center align-middle <?= $booked ? 'table-danger' : 'table-success' ?>">
                                        <?php if ($booked): ?>
                                            <div class="booking-info">
                                                <strong><?= htmlspecialchars($booked['user_name']) ?></strong>
                                                <br>
                                                <small>
                                                    <i class="far fa-clock me-1"></i>
                                                    <?= date('H:i', strtotime($booked['time_start'])) ?> -
                                                    <?= date('H:i', strtotime($booked['time_end'])) ?>
                                                </small>
                                                <br>
                                                <?php
                                                $statusClass = [
                                                    'PENDING' => 'warning',
                                                    'CONFIRMED' => 'info',
                                                    'COMPLETED' => 'success'
                                                ];
                                                ?>
                                                <span class="badge bg-<?= $statusClass[$booked['status']] ?>">
                                                    <?= $booked['status'] ?>
                                                </span>
                                                <br>
                                                <a href="index.php?page=admin-bookings-detail&id=<?= $booked['id'] ?>"
                                                    class="btn btn-sm btn-info mt-1">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <i class="fas fa-check text-success"></i>
                                            <br>
                                            <small class="text-muted">Trống</small>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Legend -->
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <h6 class="mb-3">Chú thích:</h6>
            <div class="row">
                <div class="col-md-3">
                    <span class="badge bg-success me-2">■</span> Sân trống
                </div>
                <div class="col-md-3">
                    <span class="badge bg-danger me-2">■</span> Đã đặt
                </div>
                <div class="col-md-3">
                    <span class="badge bg-warning me-2">■</span> Chờ xác nhận
                </div>
                <div class="col-md-3">
                    <span class="badge bg-info me-2">■</span> Đã xác nhận
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .booking-info {
        padding: 5px;
        font-size: 0.85rem;
    }

    .table td {
        padding: 10px 5px;
    }
</style>

<?php include 'views/layouts/admin_footer.php'; ?>