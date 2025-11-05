<?php include 'views/layouts/customer_header.php'; ?>

<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="fw-bold mb-0">
        <i class="fas fa-history me-2 text-primary"></i>Lịch sử đặt sân
      </h2>
      <p class="text-muted mb-0">Xem lại các sân bạn đã đặt trước đây</p>
    </div>
    <a href="index.php?page=courts" class="btn btn-outline-primary">
      <i class="fas fa-plus-circle me-1"></i>Đặt sân mới
    </a>
  </div>

  <?php if (empty($bookings)): ?>
    <div class="alert alert-info text-center py-5 rounded-4 shadow-sm">
      <i class="fas fa-info-circle fa-3x mb-3 text-primary"></i>
      <h4>Chưa có đặt sân nào</h4>
      <p>Hãy chọn sân và đặt lịch ngay hôm nay để bắt đầu!</p>
      <a href="index.php?page=courts" class="btn btn-primary mt-2">
        <i class="fas fa-calendar-plus me-1"></i>Đặt sân ngay
      </a>
    </div>
  <?php else: ?>
    <div class="table-responsive shadow-sm rounded-4 bg-white p-3">
      <table class="table align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Tên sân</th>
            <th>Ngày đặt</th>
            <th>Giờ</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Ghi chú</th>
            <th>Thao tác</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($bookings as $index => $b): ?>
            <tr>
              <td><?= $index + 1 ?></td>
              <td class="fw-semibold text-primary"><?= htmlspecialchars($b['court_name']) ?></td>
              <td><?= date('d/m/Y', strtotime($b['date'])) ?></td>
              <td><?= date('H:i', strtotime($b['time_start'])) ?> - <?= date('H:i', strtotime($b['time_end'])) ?></td>
              <td class="text-success fw-bold"><?= number_format($b['total_amount'], 0, ',', '.') ?>đ</td>
              <td>
                <?php
                  $statusColors = [
                    'PENDING' => 'warning',
                    'CONFIRMED' => 'info',
                    'COMPLETED' => 'success',
                    'CANCELLED' => 'danger',
                    'NO_SHOW' => 'secondary'
                  ];
                  $color = $statusColors[$b['status']] ?? 'secondary';
                ?>
                <span class="badge bg-<?= $color ?>"><?= $b['status'] ?></span>
              </td>
              <td><?= htmlspecialchars($b['notes'] ?? '-') ?></td>
              <td>
                <a href="index.php?page=booking-detail&id=<?= $b['id'] ?>" 
                   class="btn btn-sm btn-outline-primary">
                  <i class="fas fa-eye"></i>
                </a>
                <?php if ($b['status'] === 'PENDING'): ?>
                  <a href="index.php?page=booking-cancel&id=<?= $b['id'] ?>" 
                     class="btn btn-sm btn-outline-danger"
                     onclick="return confirm('Bạn có chắc muốn hủy đặt sân này không?')">
                    <i class="fas fa-times"></i>
                  </a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<style>
body {
  background-color: #f8f9fa;
  font-family: 'Poppins', sans-serif;
}
.table thead th {
  white-space: nowrap;
}
.table td, .table th {
  vertical-align: middle;
}
</style>

<?php  include 'views/layouts/customer_footer.php'; ?>
