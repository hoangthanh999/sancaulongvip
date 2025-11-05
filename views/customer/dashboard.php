<?php
// views/customer/dashboard.php
include 'views/layouts/customer_header.php';
$user = getCurrentUser();
?>

<style>
  /* Animated Gradient Background */
  .dashboard-wrapper {
    background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
    min-height: 100vh;
    position: relative;
  }

  @keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }

  /* Glass Morphism Effect */
  .glass-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .glass-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.25);
  }

  /* Page Header with Gradient */
  .page-header {
    background: linear-gradient(135deg, rgba(30, 136, 229, 0.9), rgba(21, 101, 192, 0.9));
    border-radius: 20px;
    padding: 30px;
    color: white;
    margin-bottom: 30px;
    box-shadow: 0 10px 30px rgba(30, 136, 229, 0.3);
    position: relative;
    overflow: hidden;
  }

  .page-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: rotate 20s linear infinite;
  }

  @keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
  }

  .page-header h2 {
    font-weight: 700;
    margin-bottom: 10px;
    position: relative;
    z-index: 1;
  }

  .page-header p {
    opacity: 0.95;
    position: relative;
    z-index: 1;
  }

  /* Stats Cards with Gradient */
  .stat-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 25px;
    color: white;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
  }

  .stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 100px;
    height: 100px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    transform: translate(30%, -30%);
  }

  .stat-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
  }

  .stat-card.primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  }

  .stat-card.warning {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
  }

  .stat-card.success {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
  }

  .stat-card.info {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
  }

  .stat-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    margin-bottom: 15px;
  }

  .stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 10px 0;
  }

  .stat-label {
    font-size: 0.9rem;
    opacity: 0.9;
  }

  /* Booking Cards */
  .booking-card {
    background: white;
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 15px;
    border-left: 4px solid #667eea;
    transition: all 0.3s ease;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
  }

  .booking-card:hover {
    transform: translateX(10px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
  }

  /* Status Badges with Pulse */
  .status-badge {
    padding: 6px 15px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    animation: pulse 2s infinite;
  }

  @keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.8; }
  }

  /* Promo Section */
  .promo-card {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    border-radius: 20px;
    padding: 40px;
    color: white;
    position: relative;
    overflow: hidden;
  }

  .promo-card::before {
    content: '🎉';
    position: absolute;
    font-size: 150px;
    opacity: 0.1;
    right: -20px;
    top: -20px;
    animation: float 3s ease-in-out infinite;
  }

  @keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
  }

  /* Chat Button */
  .chat-button {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    font-size: 28px;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
    cursor: pointer;
    transition: all 0.3s ease;
    z-index: 999;
    animation: bounce 2s infinite;
  }

  @keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
  }

  .chat-button:hover {
    transform: scale(1.1);
    box-shadow: 0 12px 35px rgba(102, 126, 234, 0.7);
  }

  /* Empty State */
  .empty-state {
    text-align: center;
    padding: 60px 20px;
  }

  .empty-state i {
    font-size: 80px;
    color: #e0e0e0;
    margin-bottom: 20px;
    animation: fadeIn 1s ease-in;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: scale(0.5); }
    to { opacity: 1; transform: scale(1); }
  }

  /* Section Headers */
  .section-header {
    display: flex;
    align-items: center;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 3px solid;
    border-image: linear-gradient(90deg, #667eea 0%, #764ba2 100%) 1;
  }

  .section-header i {
    font-size: 28px;
    margin-right: 15px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  .section-header h4 {
    font-weight: 700;
    margin: 0;
  }

  /* Button Styles */
  .btn-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    padding: 12px 30px;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
  }

  .btn-gradient:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
    color: white;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .stat-number { font-size: 2rem; }
    .page-header { padding: 20px; }
    .promo-card { padding: 25px; }
  }
</style>

<div class="dashboard-wrapper">
  <div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="page-header">
      <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
          <h2 class="mb-2">Xin chào, <?= htmlspecialchars($user['name']) ?> 👋</h2>
          <p class="mb-0">Chúc bạn có một ngày tuyệt vời trên sân cầu lông!</p>
        </div>
        <a href="index.php?page=booking-create" class="btn btn-light btn-lg mt-3 mt-md-0">
          <i class="fas fa-calendar-plus me-2"></i>Đặt sân ngay
        </a>
      </div>
    </div>

    <?php displayFlashMessage(); ?>

    <!-- ====== Tổng quan ====== -->
    <div class="row g-4 mb-4">
      <div class="col-md-6 col-lg-3">
        <div class="stat-card primary">
          <div class="stat-icon">
            <i class="fas fa-calendar-check"></i>
          </div>
          <div class="stat-label">Tổng lượt đặt</div>
          <div class="stat-number"><?= number_format($stats['total_bookings']) ?></div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="stat-card warning">
          <div class="stat-icon">
            <i class="fas fa-clock"></i>
          </div>
          <div class="stat-label">Chờ xác nhận</div>
          <div class="stat-number"><?= number_format($stats['pending_bookings']) ?></div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="stat-card success">
          <div class="stat-icon">
            <i class="fas fa-check-circle"></i>
          </div>
          <div class="stat-label">Đã xác nhận</div>
          <div class="stat-number"><?= number_format($stats['confirmed_bookings']) ?></div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="stat-card info">
          <div class="stat-icon">
            <i class="fas fa-money-bill-wave"></i>
          </div>
          <div class="stat-label">Tổng chi tiêu</div>
          <div class="stat-number" style="font-size: 1.8rem;"><?= formatCurrency($stats['total_spent']) ?></div>
        </div>
      </div>
    </div>

    <!-- ====== Lịch sắp tới & Lịch sử ====== -->
    <div class="row g-4 mb-4">
      <div class="col-lg-6">
        <div class="glass-card p-0">
          <div class="p-4 border-bottom">
            <div class="section-header border-0 mb-0 pb-0">
              <i class="fas fa-calendar-alt"></i>
              <h4>Lịch sắp tới</h4>
            </div>
          </div>
          <div class="p-3">
            <?php if (empty($upcomingBookings)): ?>
              <div class="empty-state">
                <i class="fas fa-calendar-times"></i>
                <p class="text-muted mb-3">Bạn chưa có lịch đặt sân nào sắp tới.</p>
                <a href="index.php?page=booking-create" class="btn btn-gradient">
                  <i class="fas fa-plus me-2"></i>Đặt sân ngay
                </a>
              </div>
            <?php else: ?>
              <?php foreach ($upcomingBookings as $booking): ?>
                <a href="index.php?page=booking-detail&id=<?= $booking['id'] ?>" class="booking-card text-decoration-none text-dark d-block">
                  <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                      <h6 class="fw-bold mb-2">
                        <i class="fas fa-map-marker-alt text-primary me-2"></i>
                        <?= htmlspecialchars($booking['court_name']) ?>
                      </h6>
                      <p class="text-muted small mb-0">
                        <i class="fas fa-calendar me-2"></i><?= formatDate($booking['date']) ?>
                      </p>
                      <p class="text-muted small mb-0">
                        <i class="fas fa-clock me-2"></i><?= formatTime($booking['time_start']) ?> - <?= formatTime($booking['time_end']) ?>
                      </p>
                    </div>
                    <span class="status-badge bg-<?= getStatusBadge($booking['status']) ?>">
                      <?= getStatusText($booking['status']) ?>
                    </span>
                  </div>
                </a>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="glass-card p-0">
          <div class="p-4 border-bottom">
            <div class="section-header border-0 mb-0 pb-0">
              <i class="fas fa-history"></i>
              <h4>Lịch sử gần đây</h4>
            </div>
          </div>
          <div class="p-3">
            <?php if (empty($recentBookings)): ?>
              <div class="empty-state">
                <i class="fas fa-info-circle"></i>
                <p class="text-muted">Bạn chưa có lịch sử đặt sân.</p>
              </div>
            <?php else: ?>
              <?php foreach ($recentBookings as $booking): ?>
                <a href="index.php?page=booking-detail&id=<?= $booking['id'] ?>" class="booking-card text-decoration-none text-dark d-block">
                  <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                      <h6 class="fw-bold mb-2">
                        <i class="fas fa-map-marker-alt text-success me-2"></i>
                        <?= htmlspecialchars($booking['court_name']) ?>
                      </h6>
                      <p class="text-muted small mb-0">
                        <i class="fas fa-calendar me-2"></i><?= formatDate($booking['date']) ?>
                      </p>
                      <p class="text-muted small mb-0">
                        <i class="fas fa-clock me-2"></i><?= formatTime($booking['time_start']) ?> - <?= formatTime($booking['time_end']) ?>
                      </p>
                    </div>
                    <span class="status-badge bg-<?= getStatusBadge($booking['status']) ?>">
                      <?= getStatusText($booking['status']) ?>
                    </span>
                  </div>
                </a>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- ====== Giải đấu ====== -->
    <div class="glass-card p-4 mb-4">
      <?php include 'views/sections/tournaments.php'; ?>
    </div>

    <!-- ====== Dịch vụ & Tiện ích ====== -->
    <div class="glass-card p-4 mb-4">
      <?php include 'views/sections/services.php'; ?>
    </div>

    <!-- ====== Ưu đãi sắp tới ====== -->
    <div class="promo-card">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <h3 class="fw-bold mb-3">🎉 Giảm 20% khi đặt sân trước 2 ngày</h3>
          <p class="mb-3 mb-lg-0">Áp dụng đến hết tháng này. Hãy đặt ngay để tiết kiệm chi phí!</p>
        </div>
        <div class="col-lg-4 text-lg-end">
          <a href="index.php?page=booking-create" class="btn btn-light btn-lg px-5">
            <i class="fas fa-gift me-2"></i>Đặt ngay
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ====== Chat Button ====== -->
<button id="chatToggle" class="chat-button" onclick="toggleChatWidget()">
  <i class="fas fa-comments"></i>
</button>
<!-- ====== Chat Box ====== -->
<!-- ====== Chat Widget ====== -->
<?php include 'views/chat/widget.php'; ?>

<!-- ====== Profile Section ====== -->
<div id="profileSection" class="container mt-4" style="display:none;">
  <div class="glass-card p-4">
    <div class="section-header">
      <i class="fas fa-user"></i>
      <h4>Hồ sơ của bạn</h4>
    </div>
    <div class="row g-3">
      <div class="col-md-6">
        <p><strong><i class="fas fa-user me-2 text-primary"></i>Họ tên:</strong> <?= htmlspecialchars($user['name']) ?></p>
      </div>
      <div class="col-md-6">
        <p><strong><i class="fas fa-envelope me-2 text-primary"></i>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
      </div>
      <div class="col-md-6">
        <p><strong><i class="fas fa-phone me-2 text-primary"></i>Số điện thoại:</strong> <?= htmlspecialchars($user['phone'] ?? 'Chưa cập nhật') ?></p>
      </div>
      <div class="col-md-6">
        <p><strong><i class="fas fa-check-circle me-2 text-success"></i>Trạng thái:</strong> <?= htmlspecialchars($user['status'] ?? 'ACTIVE') ?></p>
      </div>
    </div>
    <button class="btn btn-gradient mt-3" id="btnCloseProfile">
      <i class="fas fa-times me-2"></i>Đóng
    </button>
  </div>
</div>

<script>
// Chat toggle
document.getElementById('chatToggle')?.addEventListener('click', function() {
  const chatBox = document.getElementById('chatBox');
  chatBox.style.display = chatBox.style.display === 'none' ? 'block' : 'none';
});

// Profile toggle
document.getElementById('btnCloseProfile')?.addEventListener('click', function() {
  document.getElementById('profileSection').style.display = 'none';
});
</script>

<?php  include 'views/layouts/customer_footer.php'; ?>

