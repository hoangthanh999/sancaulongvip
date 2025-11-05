 <?php include 'views/layouts/customer_header.php'; ?>

  <style>
  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(30px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes slideInLeft {
    from {
      opacity: 0;
      transform: translateX(-50px);
    }
    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  @keyframes slideInRight {
    from {
      opacity: 0;
      transform: translateX(50px);
    }
    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  @keyframes pulse {
    0%, 100% {
      transform: scale(1);
    }
    50% {
      transform: scale(1.05);
    }
  }

  @keyframes rotate {
    from {
      transform: rotate(0deg);
    }
    to {
      transform: rotate(360deg);
    }
  }

  @keyframes shimmer {
    0% {
      background-position: -1000px 0;
    }
    100% {
      background-position: 1000px 0;
    }
  }

  @keyframes float {
    0%, 100% {
      transform: translateY(0);
    }
    50% {
      transform: translateY(-10px);
    }
  }

  .booking-detail-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 2rem 0;
    position: relative;
    overflow: hidden;
  }

  .booking-detail-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="100" height="100" patternUnits="userSpaceOnUse"><path d="M 100 0 L 0 0 0 100" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="1"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grid)"/></svg>');
    animation: slideBackground 20s linear infinite;
  }

  @keyframes slideBackground {
    0% {
      transform: translateX(0) translateY(0);
    }
    100% {
      transform: translateX(100px) translateY(100px);
    }
  }

  .breadcrumb-modern {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 1rem 1.5rem;
    border-radius: 15px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    animation: fadeInUp 0.6s ease;
    border: 1px solid rgba(255, 255, 255, 0.3);
    margin-bottom: 2rem;
  }

  .breadcrumb-modern .breadcrumb {
    margin: 0;
    background: transparent;
  }

  .breadcrumb-modern .breadcrumb-item a {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    position: relative;
  }

  .breadcrumb-modern .breadcrumb-item a::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    transition: width 0.3s ease;
  }

  .breadcrumb-modern .breadcrumb-item a:hover::after {
    width: 100%;
  }

  .card-modern {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(20px);
    border-radius: 25px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    border: 1px solid rgba(255, 255, 255, 0.5);
    overflow: hidden;
    transition: all 0.3s ease;
    position: relative;
  }

  .card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.7s ease;
  }

  .card-modern:hover::before {
    left: 100%;
  }

  .card-modern:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 70px rgba(0, 0, 0, 0.4);
  }

  .card-header-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 1.5rem;
    position: relative;
    overflow: hidden;
  }

  .card-header-gradient::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    animation: rotate 10s linear infinite;
  }

  .card-header-gradient h5,
  .card-header-gradient h6 {
    position: relative;
    z-index: 1;
    margin: 0;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
  }

  .card-header-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
  }

  .card-header-secondary {
    background: linear-gradient(135deg, #434343 0%, #000000 100%);
  }

  .status-badge {
    padding: 0.5rem 1.5rem;
    border-radius: 25px;
    font-weight: 600;
    font-size: 0.95rem;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    animation: pulse 2s ease infinite;
  }

  .info-section {
    padding: 1.5rem;
    border-radius: 15px;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    margin-bottom: 1rem;
    transition: all 0.3s ease;
    border: 2px solid transparent;
  }

  .info-section:hover {
    transform: translateX(5px);
    border-color: #667eea;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
  }

  .info-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    animation: float 3s ease-in-out infinite;
  }

  .info-label {
    font-size: 0.85rem;
    color: #6c757d;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
  }

  .info-value {
    font-size: 1.2rem;
    font-weight: 700;
    color: #2d3748;
  }

  .divider-gradient {
    height: 2px;
    background: linear-gradient(90deg, transparent, #667eea, transparent);
    border: none;
    margin: 1.5rem 0;
  }

  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 1rem;
    margin-top: 1.5rem;
  }

  .stat-card {
    background: white;
    padding: 1.5rem;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    border: 2px solid transparent;
  }

  .stat-card:hover {
    transform: translateY(-5px);
    border-color: #667eea;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
  }

  .stat-label {
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 0.5rem;
    font-weight: 600;
  }

  .stat-value {
    font-size: 1.1rem;
    font-weight: 700;
    color: #2d3748;
  }

  .action-btn {
    border-radius: 12px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    position: relative;
    overflow: hidden;
  }

  .action-btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
  }

  .action-btn:hover::before {
    width: 300px;
    height: 300px;
  }

  .action-btn span {
    position: relative;
    z-index: 1;
  }

  .action-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
  }

  .btn-danger-gradient {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
  }

  .btn-success-gradient {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
  }

  .btn-primary-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
  }

  .btn-outline-modern {
    border: 2px solid #667eea;
    color: #667eea;
    background: white;
  }

  .btn-outline-modern:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-color: transparent;
  }

  .qr-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 2rem;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
    animation: pulse 3s ease infinite;
  }

  .qr-wrapper {
    background: white;
    padding: 1.5rem;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
  }

  .qr-wrapper img {
    border-radius: 10px;
    transition: transform 0.3s ease;
  }

  .qr-wrapper:hover img {
    transform: scale(1.05) rotate(2deg);
  }

  .contact-card {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    padding: 1.5rem;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
  }

  .contact-item {
    padding: 0.75rem;
    background: white;
    border-radius: 10px;
    margin-bottom: 0.75rem;
    transition: all 0.3s ease;
    border: 2px solid transparent;
  }

  .contact-item:hover {
    transform: translateX(5px);
    border-color: #667eea;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
  }

  .contact-item a {
    color: #2d3748;
    text-decoration: none;
    font-weight: 600;
  }

  .payment-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    padding: 1.5rem;
  }

  .payment-item {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    padding: 1.5rem;
    border-radius: 15px;
    text-align: center;
    transition: all 0.3s ease;
    border: 2px solid transparent;
  }

  .payment-item:hover {
    transform: translateY(-5px);
    border-color: #11998e;
    box-shadow: 0 10px 30px rgba(17, 153, 142, 0.3);
  }

  .modal-modern .modal-content {
    border-radius: 25px;
    border: none;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  }

  .modal-modern .modal-header {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    border: none;
    padding: 1.5rem;
  }

  .modal-modern .modal-body {
    padding: 2rem;
  }

  .alert-modern {
    border-radius: 15px;
    border: none;
    padding: 1.5rem;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    animation: fadeInUp 0.6s ease;
  }

  .alert-warning-modern {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
  }

  .form-control-modern {
    border: 2px solid #e0e6ed;
    border-radius: 12px;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
  }

  .form-control-modern:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    transform: translateY(-2px);
  }

  .floating-shapes {
    position: absolute;
    width: 100%;
    height: 100%;
    overflow: hidden;
    pointer-events: none;
  }

  .shape {
    position: absolute;
    opacity: 0.1;
    animation: float 20s infinite ease-in-out;
  }

  .shape-1 {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    top: 10%;
    left: 10%;
    animation-delay: 0s;
  }

  .shape-2 {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #f093fb, #f5576c);
    border-radius: 30%;
    top: 60%;
    right: 15%;
    animation-delay: 5s;
  }

  .shape-3 {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #11998e, #38ef7d);
    border-radius: 20%;
    bottom: 20%;
    left: 20%;
    animation-delay: 10s;
  }

  .animate-left {
    animation: slideInLeft 0.8s ease;
  }

  .animate-right {
    animation: slideInRight 0.8s ease;
  }

  .animate-up {
    animation: fadeInUp 0.8s ease;
  }

  .stagger-1 { animation-delay: 0.1s; }
  .stagger-2 { animation-delay: 0.2s; }
  .stagger-3 { animation-delay: 0.3s; }
  .stagger-4 { animation-delay: 0.4s; }

  @media print {
    .booking-detail-container {
      background: white;
    }
    
    .action-btn,
    .breadcrumb-modern {
      display: none;
    }
  }

  @media (max-width: 768px) {
    .card-modern {
      border-radius: 20px;
    }
    
    .stats-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    
    .payment-info-grid {
      grid-template-columns: 1fr;
    }
  }
  </style>

  <div class="booking-detail-container">
    <div class="floating-shapes">
      <div class="shape shape-1"></div>
      <div class="shape shape-2"></div>
      <div class="shape shape-3"></div>
    </div>

    <div class="container py-4" style="position: relative; z-index: 1;">
      <!-- Breadcrumb -->
      <div class="breadcrumb-modern">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="index.php">
                <i class="fas fa-home me-1"></i>Trang chủ
              </a>
            </li>
            <li class="breadcrumb-item">
              <a href="index.php?page=user-bookings">
                <i class="fas fa-history me-1"></i>Lịch sử đặt sân
              </a>
            </li>
            <li class="breadcrumb-item active">
              <i class="fas fa-info-circle me-1"></i>Chi tiết đặt sân #<?= $booking['id'] ?>
            </li>
          </ol>
        </nav>
      </div>

      <?php displayFlashMessage(); ?>

      <div class="row">
        <!-- Booking Details -->
        <div class="col-lg-8">
          <div class="card-modern mb-4 animate-left">
            <div class="card-header-gradient">
              <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h5 class="text-white mb-0">
                  <i class="fas fa-info-circle me-2"></i>
                  Thông tin đặt sân #<?= $booking['id'] ?>
                </h5>
                <?php
                $statusClass = [
                    'PENDING' => 'warning',
                    'CONFIRMED' => 'info',
                    'COMPLETED' => 'success',
                    'CANCELLED' => 'danger'
                ];
                $statusText = [
                    'PENDING' => 'Chờ xác nhận',
                    'CONFIRMED' => 'Đã xác nhận',
                    'COMPLETED' => 'Hoàn thành',
                    'CANCELLED' => 'Đã hủy'
                ];
                ?>
                <span class="status-badge bg-<?= $statusClass[$booking['status']] ?> text-white mt-2 mt-md-0">
                  <i class="fas fa-circle me-2" style="font-size: 0.6rem;"></i>
                  <?= $statusText[$booking['status']] ?>
                </span>
              </div>
            </div>
            
            <div class="card-body p-4">
              <!-- Court Info -->
              <div class="row mb-4">
                <div class="col-md-6 mb-3 mb-md-0">
                  <div class="info-section stagger-1">
                    <div class="d-flex align-items-center">
                      <div class="info-icon me-3">
                        <i class="fas fa-basketball-ball"></i>
                      </div>
                      <div>
                        <div class="info-label">
                          <i class="fas fa-basketball-ball me-1"></i>Sân
                        </div>
                        <div class="info-value"><?= htmlspecialchars($booking['court_name']) ?></div>
                        <p class="text-muted mb-0 mt-1">
                          <i class="fas fa-map-marker-alt me-2"></i>
                          <?= htmlspecialchars($booking['court_location']) ?>
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="info-section stagger-2">
                    <div class="d-flex align-items-center">
                      <div class="info-icon me-3">
                        <i class="far fa-calendar"></i>
                      </div>
                      <div>
                        <div class="info-label">
                          <i class="far fa-calendar me-1"></i>Ngày đặt
                        </div>
                        <div class="info-value">
                          <?= date('d/m/Y', strtotime($booking['date'])) ?>
                        </div>
                        <p class="text-muted mb-0 mt-1">
                          <?php
                          $daysOfWeek = ['Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'];
                          echo $daysOfWeek[date('w', strtotime($booking['date']))];
                          ?>
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <hr class="divider-gradient">

              <!-- Time & Price Info -->
              <div class="row mb-4">
                <div class="col-md-6 mb-3 mb-md-0">
                  <div class="info-section stagger-3">
                    <div class="d-flex align-items-center">
                      <div class="info-icon me-3">
                        <i class="far fa-clock"></i>
                      </div>
                      <div>
                        <div class="info-label">
                          <i class="far fa-clock me-1"></i>Thời gian
                        </div>
                        <?php
                        $startVal = $booking['time_start'];
                        $endVal = $booking['time_end'];
                        $start = new DateTime($startVal);
                        $end = new DateTime($endVal);
                        if ($end <= $start) {
                            $end->modify('+1 day');
                        }
                        $duration = $start->diff($end);
                        $totalHours = $duration->h + ($duration->i / 60);
                        ?>
                        <div class="info-value">
                          <?= $start->format('H:i') ?> - <?= $end->format('H:i') ?>
                        </div>
                        <p class="text-muted mb-0 mt-1">
                          <i class="fas fa-hourglass-half me-2"></i>
                          <?= number_format($totalHours, 2) ?> giờ 
                          (≈ <?= $duration->h ?>h<?= str_pad($duration->i, 2, '0', STR_PAD_LEFT) ?>m)
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="info-section stagger-4">
                    <div class="d-flex align-items-center">
                      <div class="info-icon me-3">
                        <i class="fas fa-dollar-sign"></i>
                      </div>
                      <div>
                        <div class="info-label">
                          <i class="fas fa-dollar-sign me-1"></i>Tổng tiền
                        </div>
                        <div class="info-value text-success">
                          <?= number_format($booking['total_amount']) ?>đ
                        </div>
                        <?php if (!empty($booking['deposit_amount'])): ?>
                          <p class="text-muted mb-0 mt-1">
                            <i class="fas fa-hand-holding-usd me-2"></i>
                            Đã cọc: <?= number_format($booking['deposit_amount']) ?>đ
                          </p>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <?php if (!empty($booking['notes'])): ?>
                <hr class="divider-gradient">
                <div class="info-section mb-4">
                  <div class="info-label">
                    <i class="fas fa-sticky-note me-2"></i>Ghi chú
                  </div>
                  <p class="mb-0 mt-2"><?= nl2br(htmlspecialchars($booking['notes'])) ?></p>
                </div>
              <?php endif; ?>

              <hr class="divider-gradient">

              <!-- Stats Grid -->
              <div class="stats-grid">
                <div class="stat-card">
                  <div class="stat-label">
                    <i class="far fa-calendar-plus me-1"></i>Ngày tạo
                  </div>
                  <div class="stat-value">
                    <?= date('d/m/Y', strtotime($booking['created_at'])) ?>
                  </div>
                  <small class="text-muted"><?= date('H:i', strtotime($booking['created_at'])) ?></small>
                </div>
                
                <div class="stat-card">
                  <div class="stat-label">
                    <i class="fas fa-sync-alt me-1"></i>Cập nhật
                  </div>
                  <div class="stat-value">
                    <?php 
                    if (!empty($booking['updated_at'])) {
                        echo date('d/m/Y', strtotime($booking['updated_at']));
                    } else {
                        echo '<span class="text-muted">Chưa có</span>';
                    }
                    ?>
                  </div>
                  <?php if (!empty($booking['updated_at'])): ?>
                    <small class="text-muted"><?= date('H:i', strtotime($booking['updated_at'])) ?></small>
                  <?php endif; ?>
                </div>

                <div class="stat-card">
                  <div class="stat-label">
                    <i class="fas fa-layer-group me-1"></i>Loại đặt
                  </div>
                  <div class="stat-value">
                    <?php
                    $typeText = [
                        'SINGLE' => 'Đơn lẻ',
                        'RECURRING' => 'Định kỳ',
                        'TOURNAMENT' => 'Giải đấu'
                    ];
                    echo $typeText[$booking['booking_type']] ?? $booking['booking_type'];
                    ?>
                  </div>
                </div>

                <div class="stat-card">
                  <div class="stat-label">
                    <i class="fas fa-barcode me-1"></i>Mã đặt sân
                  </div>
                  <div class="stat-value text-primary">
                    #<?= str_pad($booking['id'], 6, '0', STR_PAD_LEFT) ?>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Payment Info -->
          <?php if (!empty($payment)): ?>
            <div class="card-modern mb-4 animate-left stagger-2">
              <div class="card-header-gradient card-header-success">
                <h5 class="text-white mb-0">
                  <i class="fas fa-credit-card me-2"></i>Thông tin thanh toán
                </h5>
              </div>
              <div class="card-body p-0">
                <div class="payment-info-grid">
                  <div class="payment-item">
                    <div class="stat-label">
                      <i class="fas fa-wallet me-1"></i>Phương thức
                    </div>
                    <div class="stat-value"><?= htmlspecialchars($payment['method_name']) ?></div>
                  </div>
                  
                  <div class="payment-item">
                    <div class="stat-label">
                      <i class="fas fa-money-bill-wave me-1"></i>Số tiền
                    </div>
                    <div class="stat-value text-success"><?= number_format($payment['amount']) ?>đ</div>
                  </div>
                  
                  <div class="payment-item">
                    <div class="stat-label">
                      <i class="fas fa-info-circle me-1"></i>Trạng thái
                    </div>
                    <span class="badge bg-<?= $payment['status'] === 'COMPLETED' ? 'success' : 'warning' ?>" 
                          style="padding: 0.5rem 1rem; font-size: 0.9rem;">
                      <?= $payment['status'] ?>
                    </span>
                  </div>
                  
                  <div class="payment-item">
                    <div class="stat-label
                    <div class="stat-label">
                      <i class="far fa-clock me-1"></i>Thời gian
                    </div>
                    <div class="stat-value"><?= date('d/m/Y', strtotime($payment['created_at'])) ?></div>
                    <small class="text-muted"><?= date('H:i', strtotime($payment['created_at'])) ?></small>
                  </div>
                </div>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <!-- Actions & Info Sidebar -->
        <div class="col-lg-4">
          <!-- Actions Card -->
          <div class="card-modern mb-4 animate-right">
            <div class="card-header-gradient card-header-secondary">
              <h6 class="text-white mb-0">
                <i class="fas fa-cog me-2"></i>Thao tác
              </h6>
            </div>
            <div class="card-body p-4">
              <div class="d-grid gap-3">
                <?php if ($booking['status'] === 'PENDING'): ?>
                  <button class="action-btn btn-danger-gradient" onclick="cancelBooking(<?= $booking['id'] ?>)">
                    <span>
                      <i class="fas fa-times me-2"></i>Hủy đặt sân
                    </span>
                  </button>
                <?php endif; ?>

                <?php if ($booking['status'] === 'CONFIRMED'): ?>
                  <a href="index.php?page=user-bookings-checkin&id=<?= $booking['id'] ?>" 
                    class="action-btn btn-success-gradient text-center text-white text-decoration-none">
                    <span>
                      <i class="fas fa-check-circle me-2"></i>Check-in
                    </span>
                  </a>
                <?php endif; ?>

                <button class="action-btn btn-primary-gradient" onclick="window.print()">
                  <span>
                    <i class="fas fa-print me-2"></i>In phiếu đặt sân
                  </span>
                </button>

                <a href="index.php?page=user-bookings" 
                  class="action-btn btn-outline-modern text-center text-decoration-none">
                  <span>
                    <i class="fas fa-arrow-left me-2"></i>Quay lại
                  </span>
                </a>
              </div>
            </div>
          </div>

          <!-- QR Code Card -->
          <div class="card-modern mb-4 animate-right stagger-1">
            <div class="card-body p-0">
              <div class="qr-container text-center">
                <h6 class="text-white fw-bold mb-3">
                  <i class="fas fa-qrcode me-2"></i>Mã QR Check-in
                </h6>
                <div class="qr-wrapper">
                  <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=BOOKING-<?= $booking['id'] ?>" 
                      alt="QR Code" class="img-fluid">
                </div>
                <small class="text-white d-block mt-3" style="opacity: 0.9;">
                  <i class="fas fa-mobile-alt me-2"></i>Quét mã này khi đến sân
                </small>
              </div>
            </div>
          </div>

          <!-- Contact Card -->
          <div class="card-modern animate-right stagger-2">
            <div class="card-body p-0">
              <div class="contact-card">
                <h6 class="fw-bold mb-3" style="color: #2d3748;">
                  <i class="fas fa-headset me-2"></i>Cần hỗ trợ?
                </h6>
                
                <div class="contact-item">
                  <i class="fas fa-phone text-success me-2"></i>
                  <a href="tel:0123456789">0123 456 789</a>
                </div>
                
                <div class="contact-item">
                  <i class="fas fa-envelope text-primary me-2"></i>
                  <a href="mailto:support@badminton.com">support@badminton.com</a>
                </div>
                
                <div class="contact-item mb-0">
                  <i class="fas fa-clock text-warning me-2"></i>
                  <span style="font-weight: 600; color: #2d3748;">Hỗ trợ 24/7</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Cancel Modal -->
  <div class="modal fade modal-modern" id="cancelModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title text-white mb-0">
            <i class="fas fa-exclamation-triangle me-2"></i>Xác nhận hủy đặt sân
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="index.php?page=user-bookings-cancel">
          <div class="modal-body">
            <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
            
            <div class="text-center mb-4">
              <div class="info-icon mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                <i class="fas fa-exclamation-triangle"></i>
              </div>
              <p class="mb-0 fs-5 fw-bold">Bạn có chắc chắn muốn hủy đặt sân này?</p>
            </div>
            
            <div class="alert alert-warning-modern alert-modern">
              <i class="fas fa-info-circle me-2"></i>
              <strong>Lưu ý:</strong> Việc hủy đặt sân có thể ảnh hưởng đến lịch trình của bạn.
            </div>
            
            <div class="mb-3">
              <label class="form-label fw-bold">
                <i class="fas fa-comment-dots me-2"></i>Lý do hủy (tùy chọn)
              </label>
              <textarea name="cancel_reason" class="form-control form-control-modern" rows="4" 
                        placeholder="Nhập lý do hủy để chúng tôi cải thiện dịch vụ..."></textarea>
            </div>
          </div>
          <div class="modal-footer border-0 pt-0">
            <button type="button" class="action-btn btn-outline-modern" data-bs-dismiss="modal">
              <span>
                <i class="fas fa-times me-2"></i>Đóng
              </span>
            </button>
            <button type="submit" class="action-btn btn-danger-gradient">
              <span>
                <i class="fas fa-check me-2"></i>Xác nhận hủy
              </span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
  function cancelBooking(bookingId) {
      const modal = new bootstrap.Modal(document.getElementById('cancelModal'));
      modal.show();
  }

  // Add smooth scroll behavior
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
          e.preventDefault();
          const target = document.querySelector(this.getAttribute('href'));
          if (target) {
              target.scrollIntoView({
                  behavior: 'smooth',
                  block: 'start'
              });
          }
      });
  });

  // Add animation on scroll
  const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
          if (entry.isIntersecting) {
              entry.target.style.opacity = '1';
              entry.target.style.transform = 'translateY(0)';
          }
      });
  }, observerOptions);

  document.querySelectorAll('.card-modern').forEach(card => {
      card.style.opacity = '0';
      card.style.transform = 'translateY(20px)';
      card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
      observer.observe(card);
  });

  // Print optimization
  window.addEventListener('beforeprint', () => {
      document.querySelector('.booking-detail-container').style.background = 'white';
  });

  window.addEventListener('afterprint', () => {
      document.querySelector('.booking-detail-container').style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
  });

  // Add ripple effect to buttons
  document.querySelectorAll('.action-btn').forEach(button => {
      button.addEventListener('click', function(e) {
          const ripple = document.createElement('span');
          const rect = this.getBoundingClientRect();
          const size = Math.max(rect.width, rect.height);
          const x = e.clientX - rect.left - size / 2;
          const y = e.clientY - rect.top - size / 2;
          
          ripple.style.width = ripple.style.height = size + 'px';
          ripple.style.left = x + 'px';
          ripple.style.top = y + 'px';
          ripple.classList.add('ripple-effect');
          
          this.appendChild(ripple);
          
          setTimeout(() => ripple.remove(), 600);
      });
  });

  // Add CSS for ripple effect
  const style = document.createElement('style');
  style.textContent = `
      .ripple-effect {
          position: absolute;
          border-radius: 50%;
          background: rgba(255, 255, 255, 0.6);
          transform: scale(0);
          animation: ripple 0.6s ease-out;
          pointer-events: none;
      }
      
      @keyframes ripple {
          to {
              transform: scale(4);
              opacity: 0;
          }
      }
  `;
  document.head.appendChild(style);

  // Auto-hide flash messages
  setTimeout(() => {
      const alerts = document.querySelectorAll('.alert');
      alerts.forEach(alert => {
          if (alert.classList.contains('alert-success') || alert.classList.contains('alert-info')) {
              alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
              alert.style.opacity = '0';
              alert.style.transform = 'translateY(-20px)';
              setTimeout(() => alert.remove(), 500);
          }
      });
  }, 5000);

  // Add loading animation
  document.querySelectorAll('form').forEach(form => {
      form.addEventListener('submit', function() {
          const submitBtn = this.querySelector('button[type="submit"]');
          if (submitBtn) {
              submitBtn.disabled = true;
              submitBtn.innerHTML = '<span><i class="fas fa-spinner fa-spin me-2"></i>Đang xử lý...</span>';
          }
      });
  });

  // Add hover sound effect (optional - commented out by default)
  /*
  document.querySelectorAll('.action-btn').forEach(btn => {
      btn.addEventListener('mouseenter', () => {
          // Add subtle hover sound if needed
      });
  });
  */
  </script>

  <!-- SweetAlert2 for better notifications -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
  // Enhanced cancel confirmation with SweetAlert2
  function cancelBooking(bookingId) {
      Swal.fire({
          title: 'Xác nhận hủy đặt sân?',
          html: `
              <div class="text-center mb-3">
                  <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                  <p>Bạn có chắc chắn muốn hủy đặt sân này?</p>
              </div>
          `,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#f5576c',
          cancelButtonColor: '#6c757d',
          confirmButtonText: '<i class="fas fa-check me-2"></i>Xác nhận hủy',
          cancelButtonText: '<i class="fas fa-times me-2"></i>Đóng',
          customClass: {
              popup: 'animated fadeInDown'
          }
      }).then((result) => {
          if (result.isConfirmed) {
              const modal = new bootstrap.Modal(document.getElementById('cancelModal'));
              modal.show();
          }
      });
  }
  </script>

<?php  include 'views/layouts/customer_footer.php'; ?>