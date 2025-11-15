<?php include 'views/layouts/customer_header.php';
require_once __DIR__ . '/config/cloudinary.php';  ?>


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

  @keyframes slideInRight {
    from {
      opacity: 0;
      transform: translateX(-30px);
    }

    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  @keyframes pulse {

    0%,
    100% {
      transform: scale(1);
    }

    50% {
      transform: scale(1.05);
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

  .booking-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 2rem 0;
    position: relative;
    overflow: hidden;
  }

  .booking-container::before {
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

  .booking-card {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(20px);
    border-radius: 30px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    border: 1px solid rgba(255, 255, 255, 0.5);
    overflow: hidden;
    animation: fadeInUp 0.8s ease;
    position: relative;
  }

  .booking-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
  }

  .booking-card:hover::before {
    left: 100%;
  }

  .card-header-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 2rem;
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

  @keyframes rotate {
    0% {
      transform: rotate(0deg);
    }

    100% {
      transform: rotate(360deg);
    }
  }

  .card-header-gradient h4 {
    position: relative;
    z-index: 1;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
  }

  .court-info-box {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    padding: 1.5rem;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    animation: slideInRight 0.8s ease;
    transition: all 0.3s ease;
    border: 2px solid transparent;
  }

  .court-info-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    border-color: #667eea;
  }

  .icon-wrapper {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    width: 70px;
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
    animation: pulse 2s ease infinite;
    position: relative;
    overflow: hidden;
  }

  .icon-wrapper::before {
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

  .icon-wrapper:hover::before {
    width: 200px;
    height: 200px;
  }

  .icon-wrapper i {
    position: relative;
    z-index: 1;
  }

  .form-control-modern {
    border: 2px solid #e0e6ed;
    border-radius: 12px;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
    font-size: 1rem;
  }

  .form-control-modern:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    background: #fff;
    transform: translateY(-2px);
  }

  .form-label-modern {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
    letter-spacing: 0.3px;
  }

  .form-label-modern i {
    color: #667eea;
    margin-right: 0.5rem;
  }

  .summary-box {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 2rem;
    border-radius: 20px;
    color: white;
    box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
    position: relative;
    overflow: hidden;
    animation: fadeInUp 1s ease;
  }

  .summary-box::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    animation: rotate 15s linear infinite;
  }

  .summary-box>* {
    position: relative;
    z-index: 1;
  }

  .summary-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    animation: slideInRight 1s ease;
  }

  .summary-item:last-child {
    border-bottom: none;
    padding-top: 1rem;
    margin-top: 0.5rem;
    border-top: 2px solid rgba(255, 255, 255, 0.3);
  }

  .summary-item span {
    font-size: 1rem;
  }

  .summary-item strong {
    font-size: 1.1rem;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
  }

  .summary-total {
    font-size: 1.5rem !important;
    font-weight: 700;
    color: #ffd700;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    animation: pulse 2s ease infinite;
  }

  .btn-submit-modern {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 15px;
    padding: 1rem 2rem;
    font-size: 1.1rem;
    font-weight: 600;
    color: white;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    letter-spacing: 0.5px;
  }

  .btn-submit-modern::before {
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

  .btn-submit-modern:hover::before {
    width: 400px;
    height: 400px;
  }

  .btn-submit-modern:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(102, 126, 234, 0.6);
  }

  .btn-submit-modern:active {
    transform: translateY(-1px);
  }

  .btn-submit-modern span {
    position: relative;
    z-index: 1;
  }

  .alert-modern {
    border-radius: 15px;
    border: none;
    padding: 1.5rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    animation: fadeInUp 0.6s ease;
  }

  .alert-danger-modern {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
  }

  .divider-modern {
    height: 2px;
    background: linear-gradient(90deg, transparent, #667eea, transparent);
    margin: 2rem 0;
    border: none;
  }

  .input-group-modern {
    position: relative;
    margin-bottom: 1.5rem;
    animation: fadeInUp 0.8s ease;
    animation-fill-mode: both;
  }

  .input-group-modern:nth-child(1) {
    animation-delay: 0.1s;
  }

  .input-group-modern:nth-child(2) {
    animation-delay: 0.2s;
  }

  .input-group-modern:nth-child(3) {
    animation-delay: 0.3s;
  }

  .input-group-modern:nth-child(4) {
    animation-delay: 0.4s;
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
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    border-radius: 20%;
    bottom: 20%;
    left: 20%;
    animation-delay: 10s;
  }

  @keyframes float {

    0%,
    100% {
      transform: translateY(0) rotate(0deg);
    }

    25% {
      transform: translateY(-20px) rotate(90deg);
    }

    50% {
      transform: translateY(0) rotate(180deg);
    }

    75% {
      transform: translateY(20px) rotate(270deg);
    }
  }

  .time-badge {
    display: inline-block;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 10px;
    font-weight: 600;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    animation: pulse 2s ease infinite;
  }

  @media (max-width: 768px) {
    .booking-card {
      border-radius: 20px;
    }

    .card-header-gradient {
      padding: 1.5rem;
    }

    .summary-box {
      padding: 1.5rem;
    }

    .icon-wrapper {
      width: 60px;
      height: 60px;
    }
  }

  /* Loading animation */
  .loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(102, 126, 234, 0.95);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
  }

  .loading-overlay.active {
    display: flex;
  }

  .spinner {
    width: 60px;
    height: 60px;
    border: 5px solid rgba(255, 255, 255, 0.3);
    border-top-color: white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
  }

  @keyframes spin {
    to {
      transform: rotate(360deg);
    }
  }

  .payment-option-card {
    border: 2px solid #e0e6ed;
    border-radius: 15px;
    padding: 1.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    background: white;
    position: relative;
    overflow: hidden;
  }

  .payment-option-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.1), transparent);
    transition: left 0.5s ease;
  }

  .payment-option-card:hover::before {
    left: 100%;
  }

  .payment-option-card:hover {
    border-color: #667eea;
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
  }

  .payment-option-card.selected {
    border-color: #667eea;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
  }

  .payment-option-card .check-icon {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 30px;
    height: 30px;
    background: #667eea;
    border-radius: 50%;
    display: none;
    align-items: center;
    justify-content: center;
    color: white;
    animation: scaleIn 0.3s ease;
  }

  .payment-option-card.selected .check-icon {
    display: flex;
  }

  @keyframes scaleIn {
    from {
      transform: scale(0);
    }

    to {
      transform: scale(1);
    }
  }

  .payment-method-card {
    border: 2px solid #e0e6ed;
    border-radius: 15px;
    padding: 1.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    background: white;
    text-align: center;
  }

  .payment-method-card:hover {
    border-color: #667eea;
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
  }

  .payment-method-card.selected {
    border-color: #667eea;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
  }

  .payment-method-card .icon-circle {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    transition: all 0.3s ease;
  }

  .payment-method-card:hover .icon-circle {
    transform: scale(1.1) rotate(5deg);
  }

  .qr-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.8);
    z-index: 10000;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.3s ease;
  }

  .qr-modal.active {
    display: flex;
  }

  .qr-modal-content {
    background: white;
    border-radius: 30px;
    padding: 2rem;
    max-width: 500px;
    width: 90%;
    position: relative;
    animation: slideUp 0.4s ease;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  }

  @keyframes slideUp {
    from {
      opacity: 0;
      transform: translateY(50px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .qr-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.8);
    z-index: 10000;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.3s ease;
    overflow-y: auto;
    /* Cho phép scroll */
    padding: 20px;
    /* Thêm padding */
  }

  .qr-modal.active {
    display: flex;
  }

  .qr-modal-content {
    background: white;
    border-radius: 30px;
    padding: 2rem;
    max-width: 500px;
    width: 90%;
    position: relative;
    animation: slideUp 0.4s ease;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    margin: auto;
    /* Center vertically */
    max-height: 90vh;
    /* Giới hạn chiều cao */
    overflow-y: auto;
    /* Cho phép scroll bên trong */
  }

  /* Custom scrollbar cho modal */
  .qr-modal-content::-webkit-scrollbar {
    width: 8px;
  }

  .qr-modal-content::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
  }

  .qr-modal-content::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
  }

  .qr-modal-content::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
  }

  /* Ngăn body scroll khi modal mở */
  body.modal-open {
    overflow: hidden;
    position: fixed;
    width: 100%;
    height: 100%;
  }

  /* Đảm bảo QR code không quá lớn trên mobile */
  .qr-code-container img {
    max-width: 100%;
    height: auto;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    max-height: 300px;
    /* Giới hạn chiều cao */
    object-fit: contain;
  }

  /* Responsive cho mobile */
  @media (max-width: 576px) {
    .qr-modal {
      padding: 10px;
    }

    .qr-modal-content {
      padding: 1.5rem;
      border-radius: 20px;
      max-height: 95vh;
    }

    .qr-code-container img {
      max-height: 250px;
    }

    .bank-info {
      padding: 1rem;
    }

    .bank-info-item {
      flex-direction: column;
      align-items: flex-start;
      gap: 0.5rem;
    }
  }

  /* Cải thiện nút đóng */
  .qr-close {
    position: sticky;
    /* Thay vì absolute */
    top: 0;
    right: 0;
    float: right;
    width: 40px;
    height: 40px;
    background: #f5576c;
    border: none;
    border-radius: 50%;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10;
    margin-bottom: 1rem;
  }

  .qr-close:hover {
    transform: rotate(90deg) scale(1.1);
    background: #e74c3c;
  }

  /* Wrapper cho nội dung modal */
  .qr-modal-body {
    clear: both;
  }

  .bank-info {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem;
    border-radius: 15px;
    margin-top: 1rem;
  }

  .bank-info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
  }

  .bank-info-item:last-child {
    border-bottom: none;
  }

  .copy-btn {
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid white;
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.85rem;
  }

  .copy-btn:hover {
    background: white;
    color: #667eea;
  }

  .amount-display {
    font-size: 1.8rem;
    font-weight: 700;
    color: #ffd700;
    text-align: center;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    margin: 1rem 0;
  }

  /* ✅ Giúp SweetAlert luôn nổi lên trên QR modal */
  .swal2-container {
    z-index: 200014 !important;
  }
</style>

<div class="booking-container">
  <div class="floating-shapes">
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>
    <div class="shape shape-3"></div>
  </div>

  <div class="container py-4">
    <div class="row">
      <div class="col-lg-8 mx-auto">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4 breadcrumb-modern">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="index.php">
                <i class="fas fa-home me-1"></i>Trang chủ
              </a>
            </li>
            <li class="breadcrumb-item">
              <a href="index.php?page=courts">
                <i class="fas fa-list me-1"></i>Danh sách sân
              </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
              <i class="fas fa-calendar-check me-1"></i>Đặt sân
            </li>
          </ol>
        </nav>

        <!-- Main Card -->
        <div class="booking-card">
          <div class="card-header-gradient">
            <h4 class="mb-0 text-white">
              <i class="fas fa-calendar-check me-2"></i>
              Xác nhận thông tin đặt sân
            </h4>
          </div>

          <div class="card-body p-4 p-md-5">
            <?php if (!isset($court)): ?>
              <div class="alert alert-danger-modern alert-modern">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Lỗi!</strong> Không tìm thấy thông tin sân!
              </div>
            <?php else: ?>
              <!-- Thông tin sân -->
              <div class="court-info-box d-flex align-items-center mb-4">
                <div class="icon-wrapper me-3">
                  <i class="fas fa-basketball-ball fa-2x text-white"></i>
                </div>
                <div class="flex-grow-1">
                  <h5 class="fw-bold mb-1" style="color: #2d3748;">
                    <?= htmlspecialchars($court['name']) ?>
                  </h5>
                  <p class="mb-0 text-muted">
                    <i class="fas fa-map-marker-alt me-2" style="color: #667eea;"></i>
                    <?= htmlspecialchars($court['location']) ?>
                  </p>
                </div>
                <div class="ms-3">
                  <span class="badge bg-success" style="font-size: 0.9rem; padding: 0.5rem 1rem; border-radius: 10px;">
                    <i class="fas fa-check-circle me-1"></i>Còn trống
                  </span>
                </div>
              </div>

              <hr class="divider-modern">

              <!-- Form đặt sân -->
              <form action="index.php?page=booking-create&action=store" method="POST" id="confirmBookingForm">
                <input type="hidden" name="court_id" value="<?= $court['id'] ?>">
                <input type="hidden" name="total_amount" id="totalAmountInput">
                <input type="hidden" name="deposit_amount" id="depositAmountInput">
                <input type="hidden" name="payment_type" id="paymentTypeInput">
                <input type="hidden" name="payment_method" id="paymentMethodInput">
                <input type="hidden" name="amount_to_pay" id="amountToPayInput">

                <div class="row g-4">
                  <!-- Ngày đặt -->
                  <div class="col-md-6 input-group-modern">
                    <label class="form-label-modern">
                      <i class="far fa-calendar"></i>Ngày đặt
                      <span class="text-danger">*</span>
                    </label>
                    <input type="date" name="date" id="bookingDate" class="form-control form-control-modern"
                      min="<?= date('Y-m-d') ?>" required>
                  </div>

                  <!-- Giờ bắt đầu -->

                  <div class="col-md-3 input-group-modern">
                    <label class="form-label-modern">
                      <i class="far fa-clock"></i>Giờ bắt đầu
                      <span class="text-danger">*</span>
                    </label>
                    <select name="time_start" id="timeStart" class="form-control form-control-modern" required onchange="calculatePrice()">
                      <option value="">Chọn giờ</option>
                    </select>
                  </div>

                  <!-- Giờ kết thúc -->
                  <div class="col-md-3 input-group-modern">
                    <label class="form-label-modern">
                      <i class="far fa-clock"></i>Giờ kết thúc
                      <span class="text-danger">*</span>
                    </label>
                    <select name="time_end" id="timeEnd" class="form-control form-control-modern" required onchange="calculatePrice()">
                      <option value="">Chọn giờ</option>
                    </select>
                  </div>


                  <!-- Ghi chú -->
                  <div class="col-md-12 input-group-modern">
                    <label class="form-label-modern">
                      <i class="fas fa-sticky-note"></i>Ghi chú
                    </label>
                    <textarea name="notes" class="form-control form-control-modern"
                      rows="3" placeholder="Ví dụ: mang cầu riêng, đặt sớm..."></textarea>
                  </div>
                </div>

                <hr class="divider-modern">

                <!-- Tổng hợp -->
                <div class="summary-box mb-4">
                  <div class="summary-item">
                    <span>
                      <i class="far fa-clock me-2"></i>Thời gian chơi:
                    </span>
                    <strong>
                      <span id="hours" class="time-badge">0</span> giờ
                    </strong>
                  </div>
                  <div class="summary-item">
                    <span>
                      <i class="fas fa-tag me-2"></i>Đơn giá:
                    </span>
                    <strong id="priceInfo">Tính theo khung giờ</strong>
                  </div>
                  <div class="summary-item">
                    <span class="fs-5">
                      <i class="fas fa-money-bill-wave me-2"></i>Tổng tiền:
                    </span>
                    <strong id="totalAmount" class="summary-total">0đ</strong>
                  </div>
                </div>

                <!-- Lựa chọn thanh toán -->
                <div class="mb-4" id="paymentOptionsSection" style="display: none;">
                  <h5 class="fw-bold mb-3" style="color: #667eea;">
                    <i class="fas fa-credit-card me-2"></i>Chọn hình thức thanh toán
                  </h5>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <div class="payment-option-card" onclick="selectPaymentType('deposit')">
                        <div class="check-icon">
                          <i class="fas fa-check"></i>
                        </div>
                        <div class="text-center">
                          <i class="fas fa-hand-holding-usd fa-3x mb-3" style="color: #667eea;"></i>
                          <h6 class="fw-bold">Đặt cọc 20%</h6>
                          <p class="text-muted mb-0">Thanh toán <span id="depositDisplay">0đ</span></p>
                          <small class="text-muted">Còn lại thanh toán khi đến sân</small>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="payment-option-card" onclick="selectPaymentType('full')">
                        <div class="check-icon">
                          <i class="fas fa-check"></i>
                        </div>
                        <div class="text-center">
                          <i class="fas fa-money-check-alt fa-3x mb-3" style="color: #764ba2;"></i>
                          <h6 class="fw-bold">Thanh toán toàn bộ</h6>
                          <p class="text-muted mb-0">Thanh toán <span id="fullDisplay">0đ</span></p>
                          <small class="text-success">Giảm 5% khi thanh toán toàn bộ</small>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Phương thức thanh toán -->
                <div class="mb-4" id="paymentMethodSection" style="display: none;">
                  <h5 class="fw-bold mb-3" style="color: #667eea;">
                    <i class="fas fa-wallet me-2"></i>Chọn phương thức thanh toán
                  </h5>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <div class="payment-method-card" onclick="selectPaymentMethod('cash')">
                        <div class="icon-circle">
                          <i class="fas fa-money-bill-wave fa-2x text-white"></i>
                        </div>
                        <h6 class="fw-bold">Tiền mặt</h6>
                        <p class="text-muted mb-0 small">Thanh toán khi đến sân</p>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="payment-method-card" onclick="selectPaymentMethod('transfer')">
                        <div class="icon-circle">
                          <i class="fas fa-qrcode fa-2x text-white"></i>
                        </div>
                        <h6 class="fw-bold">Chuyển khoản</h6>
                        <p class="text-muted mb-0 small">Quét mã QR ngân hàng</p>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Submit Button -->
                <div class="text-center">
                  <button type="button" class="btn btn-submit-modern w-100" onclick="handleSubmit()">
                    <span>
                      <i class="fas fa-check-circle me-2"></i>
                      Xác nhận đặt sân ngay
                    </span>
                  </button>
                </div>
              </form>
            <?php endif; ?>
          </div>
        </div>

        <!-- Thông tin bổ sung -->
        <div class="mt-4" style="animation: fadeInUp 1.2s ease;">
          <div class="card border-0 shadow-lg" style="border-radius: 20px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
            <div class="card-body p-4">
              <h6 class="fw-bold mb-3" style="color: #667eea;">
                <i class="fas fa-info-circle me-2"></i>Lưu ý khi đặt sân
              </h6>
              <ul class="list-unstyled mb-0">
                <li class="mb-2">
                  <i class="fas fa-check text-success me-2"></i>
                  Vui lòng đến sớm 10 phút trước giờ đặt
                </li>
                <li class="mb-2">
                  <i class="fas fa-check text-success me-2"></i>
                  Cọc trước 20% tổng tiền để giữ sân
                </li>
                <li class="mb-2">
                  <i class="fas fa-check text-success me-2"></i>
                  Thanh toán toàn bộ được giảm 5%
                </li>
                <li class="mb-2">
                  <i class="fas fa-check text-success me-2"></i>
                  Liên hệ hotline để hủy/đổi lịch trước 24h
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- QR Code Modal -->
<div class="qr-modal" id="qrModal">
  <div class="qr-modal-content">
    <button class="qr-close" onclick="closeQRModal()">
      <i class="fas fa-times"></i>
    </button>

    <div class="qr-modal-body">
      <div class="text-center mb-3">
        <h4 class="fw-bold" style="color: #667eea;">
          <i class="fas fa-qrcode me-2"></i>Quét mã QR để thanh toán
        </h4>
        <p class="text-muted">Sử dụng app ngân hàng để quét mã</p>
      </div>

      <div class="qr-code-container">
        <img id="qrCodeImage" src="" alt="QR Code">
      </div>

      <div class="bank-info">
        <div class="bank-info-item">
          <span><i class="fas fa-university me-2"></i>Ngân hàng:</span>
          <strong>MB Bank</strong>
        </div>
        <div class="bank-info-item">
          <span><i class="fas fa-credit-card me-2"></i>Số tài khoản:</span>
          <div>
            <strong id="accountNumber">0566225776</strong>
            <button class="copy-btn ms-2" onclick="copyToClipboard('0566225776')">
              <i class="fas fa-copy"></i> Copy
            </button>
          </div>
        </div>
        <div class="bank-info-item">
          <span><i class="fas fa-user me-2"></i>Chủ tài khoản:</span>
          <strong>HOANG THANH HONG</strong>
        </div>
        <div class="bank-info-item">
          <span><i class="fas fa-money-bill-wave me-2"></i>Số tiền:</span>
          <div>
            <strong id="qrAmount">0đ</strong>
            <button class="copy-btn ms-2" onclick="copyToClipboard(document.getElementById('qrAmountValue').value)">
              <i class="fas fa-copy"></i> Copy
            </button>
          </div>
        </div>
        <div class="bank-info-item">
          <span><i class="fas fa-comment-alt me-2"></i>Nội dung:</span>
          <div>
            <strong id="qrContent" style="word-break: break-word;"></strong>
            <button class="copy-btn ms-2" onclick="copyToClipboard(document.getElementById('qrContent').textContent)">
              <i class="fas fa-copy"></i> Copy
            </button>
          </div>
        </div>
      </div>

      <input type="hidden" id="qrAmountValue">

      <div class="alert alert-info mt-3 mb-0" style="border-radius: 15px;">
        <i class="fas fa-info-circle me-2"></i>
        <small>Sau khi chuyển khoản, vui lòng chờ xác nhận từ hệ thống (1-5 phút)</small>
      </div>

      <button class="btn btn-submit-modern w-100 mt-3" onclick="confirmPayment()">
        <span>
          <i class="fas fa-check-circle me-2"></i>
          Tôi đã chuyển khoản
        </span>
      </button>
    </div>
  </div>
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
  <div class="text-center">
    <div class="spinner mb-3"></div>
    <p class="text-white fw-bold">Đang xử lý...</p>
  </div>
</div>

<script>
  let totalAmount = 0;
  let depositAmount = 0;
  let selectedPaymentType = '';
  let selectedPaymentMethod = '';

  function calculatePrice() {
    const startVal = document.getElementById('timeStart').value;
    const endVal = document.getElementById('timeEnd').value;
    const totalEl = document.getElementById('totalAmount');
    const hoursEl = document.getElementById('hours');
    const totalInput = document.getElementById('totalAmountInput');
    const depositInput = document.getElementById('depositAmountInput');

    if (!startVal || !endVal) return;

    const start = new Date(`2000-01-01T${startVal}:00`);
    const end = new Date(`2000-01-01T${endVal}:00`);

    if (end <= start) {
      Swal.fire({
        icon: 'warning',
        title: 'Lưu ý!',
        text: 'Giờ kết thúc phải sau giờ bắt đầu!',
        confirmButtonColor: '#667eea'
      });
      return;
    }

    const totalHours = (end - start) / (1000 * 60 * 60);
    hoursEl.textContent = totalHours.toFixed(1);

    // Bảng giá linh hoạt
    const pricing = [{
        start: "06:00",
        end: "17:00",
        price: 80000
      },
      {
        start: "17:00",
        end: "23:00",
        price: 120000
      }
    ];

    let total = 0;
    pricing.forEach(range => {
      const rangeStart = new Date(`2000-01-01T${range.start}:00`);
      const rangeEnd = new Date(`2000-01-01T${range.end}:00`);

      const overlapStart = start > rangeStart ? start : rangeStart;
      const overlapEnd = end < rangeEnd ? end : rangeEnd;
      if (overlapEnd > overlapStart) {
        const overlapHours = (overlapEnd - overlapStart) / (1000 * 60 * 60);
        total += overlapHours * range.price;
      }
    });

    totalAmount = Math.round(total);
    depositAmount = Math.round(total * 0.2);
    const fullAmountWithDiscount = Math.round(total * 0.95); // Giảm 5%

    totalEl.textContent = totalAmount.toLocaleString('vi-VN') + 'đ';
    totalInput.value = totalAmount;
    depositInput.value = depositAmount;

    // Cập nhật hiển thị
    document.getElementById('depositDisplay').textContent = depositAmount.toLocaleString('vi-VN') + 'đ';
    document.getElementById('fullDisplay').textContent = fullAmountWithDiscount.toLocaleString('vi-VN') + 'đ';

    // Hiệu ứng khi cập nhật giá
    totalEl.style.transform = 'scale(1.2)';
    setTimeout(() => {
      totalEl.style.transform = 'scale(1)';
    }, 300);

    // Hiển thị phần lựa chọn thanh toán
    document.getElementById('paymentOptionsSection').style.display = 'block';
  }

  function selectPaymentType(type) {
    selectedPaymentType = type;
    document.getElementById('paymentTypeInput').value = type;

    // Remove selected class from all
    document.querySelectorAll('.payment-option-card').forEach(card => {
      card.classList.remove('selected');
    });

    // Add selected class
    event.currentTarget.classList.add('selected');

    // Tính số tiền cần thanh toán
    let amountToPay = 0;
    if (type === 'deposit') {
      amountToPay = depositAmount;
    } else {
      amountToPay = Math.round(totalAmount * 0.95); // Giảm 5%
    }
    document.getElementById('amountToPayInput').value = amountToPay;

    // Hiển thị phần chọn phương thức thanh toán
    document.getElementById('paymentMethodSection').style.display = 'block';

    // Scroll to payment method
    document.getElementById('paymentMethodSection').scrollIntoView({
      behavior: 'smooth',
      block: 'nearest'
    });
  }

  function selectPaymentMethod(method) {
    selectedPaymentMethod = method;
    document.getElementById('paymentMethodInput').value = method;

    // Remove selected class from all
    document.querySelectorAll('.payment-method-card').forEach(card => {
      card.classList.remove('selected');
    });

    // Add selected class
    event.currentTarget.classList.add('selected');
  }

  function handleSubmit() {
    // Validate
    if (!document.getElementById('bookingDate').value) {
      Swal.fire({
        icon: 'warning',
        title: 'Thiếu thông tin!',
        text: 'Vui lòng chọn ngày đặt sân',
        confirmButtonColor: '#667eea'
      });
      return;
    }

    if (!document.getElementById('timeStart').value || !document.getElementById('timeEnd').value) {
      Swal.fire({
        icon: 'warning',
        title: 'Thiếu thông tin!',
        text: 'Vui lòng chọn giờ bắt đầu và kết thúc',
        confirmButtonColor: '#667eea'
      });
      return;
    }

    if (!selectedPaymentType) {
      Swal.fire({
        icon: 'warning',
        title: 'Thiếu thông tin!',
        text: 'Vui lòng chọn hình thức thanh toán',
        confirmButtonColor: '#667eea'
      });
      return;
    }

    if (!selectedPaymentMethod) {
      Swal.fire({
        icon: 'warning',
        title: 'Thiếu thông tin!',
        text: 'Vui lòng chọn phương thức thanh toán',
        confirmButtonColor: '#667eea'
      });
      return;
    }

    // Nếu chọn chuyển khoản, hiển thị QR code
    if (selectedPaymentMethod === 'transfer') {
      showQRCode();
    } else {
      // Nếu chọn tiền mặt, submit form luôn
      submitBookingForm();
    }
  }

  function showQRCode() {
    const amountToPay = document.getElementById('amountToPayInput').value;
    const courtName = '<?= htmlspecialchars($court['name']) ?>';
    const bookingDate = document.getElementById('bookingDate').value;
    const timeStart = document.getElementById('timeStart').value;
    const timeEnd = document.getElementById('timeEnd').value;

    // Tạo nội dung chuyển khoản
    const content = `${courtName} ${bookingDate} ${timeStart}-${timeEnd}`;

    // Cập nhật thông tin trong modal
    document.getElementById('qrAmount').textContent = parseInt(amountToPay).toLocaleString('vi-VN') + 'đ';
    document.getElementById('qrAmountValue').value = amountToPay;
    document.getElementById('qrContent').textContent = content;

    // Tạo QR code URL sử dụng API VietQR
    const bankId = 'MB'; // MB Bank
    const accountNo = '0566225776';
    const accountName = 'HOANG THANH HONG';
    const amount = amountToPay;
    const addInfo = encodeURIComponent(content);

    // URL API VietQR (miễn phí)
    const qrUrl = `https://img.vietqr.io/image/${bankId}-${accountNo}-compact2.png?amount=${amount}&addInfo=${addInfo}&accountName=${accountName}`;

    document.getElementById('qrCodeImage').src = qrUrl;

    // Hiển thị modal và chặn scroll body
    document.getElementById('qrModal').classList.add('active');
    document.body.classList.add('modal-open');

    // Scroll modal về đầu
    document.querySelector('.qr-modal-content').scrollTop = 0;
  }

  function closeQRModal() {
    document.getElementById('qrModal').classList.remove('active');
    document.body.classList.remove('modal-open');
  }

  function confirmPayment() {
    Swal.fire({
      title: 'Xác nhận thanh toán',
      text: 'Bạn đã chuyển khoản thành công?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#667eea',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Đã chuyển khoản',
      cancelButtonText: 'Chưa'
    }).then((result) => {
      if (result.isConfirmed) {
        closeQRModal();
        submitBookingForm();
      }
    });
  }

  function submitBookingForm() {
    // Hiển thị loading
    const loadingOverlay = document.getElementById('loadingOverlay');
    if (loadingOverlay) {
      loadingOverlay.classList.add('active');
    }

    // Log để debug
    console.log('Submitting form...');
    console.log('Payment Type:', selectedPaymentType);
    console.log('Payment Method:', selectedPaymentMethod);
    console.log('Amount to Pay:', document.getElementById('amountToPayInput').value);

    // Submit form
    const form = document.getElementById('confirmBookingForm');
    if (form) {
      console.log('Form found, submitting...');
      setTimeout(() => {
        form.submit();
      }, 500);
    } else {
      console.error('Form not found!');
      Swal.fire({
        icon: 'error',
        title: 'Lỗi!',
        text: 'Không tìm thấy form. Vui lòng thử lại!',
        confirmButtonColor: '#667eea'
      });
      if (loadingOverlay) {
        loadingOverlay.classList.remove('active');
      }
    }
  }

  function copyToClipboard(text) {
    // Tạo element tạm để copy
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();

    try {
      document.execCommand('copy');

      // Hiển thị thông báo
      Swal.fire({
        icon: 'success',
        title: 'Đã sao chép!',
        text: 'Nội dung đã được sao chép vào clipboard',
        timer: 1500,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
      });
    } catch (err) {
      Swal.fire({
        icon: 'error',
        title: 'Lỗi!',
        text: 'Không thể sao chép. Vui lòng copy thủ công',
        confirmButtonColor: '#667eea'
      });
    }

    document.body.removeChild(textarea);
  }

  // Đóng modal khi click vào overlay (không phải content)
  document.getElementById('qrModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeQRModal();
    }
  });

  // Ngăn chặn scroll propagation từ modal content
  document.querySelector('.qr-modal-content').addEventListener('wheel', function(e) {
    e.stopPropagation();
  });

  // Ngăn chặn scroll của modal overlay
  document.getElementById('qrModal').addEventListener('wheel', function(e) {
    const modalContent = this.querySelector('.qr-modal-content');
    const isScrollable = modalContent.scrollHeight > modalContent.clientHeight;

    if (!isScrollable) {
      e.preventDefault();
    }
  }, {
    passive: false
  });

  // Đóng modal khi nhấn ESC
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeQRModal();
    }
  });

  // Ngăn chặn touch move trên body khi modal mở (cho mobile)
  document.body.addEventListener('touchmove', function(e) {
    if (document.body.classList.contains('modal-open')) {
      const modalContent = document.querySelector('.qr-modal-content');
      if (!modalContent.contains(e.target)) {
        e.preventDefault();
      }
    }
  }, {
    passive: false
  });

  // Auto-hide loading after 10 seconds (fallback)
  setTimeout(() => {
    const loadingOverlay = document.getElementById('loadingOverlay');
    if (loadingOverlay) {
      loadingOverlay.classList.remove('active');
    }
  }, 10000);

  // Prevent form submission on Enter key
  document.getElementById('confirmBookingForm').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      return false;
    }
  });

  // Debug: Check if SweetAlert2 is loaded
  if (typeof Swal === 'undefined') {
    console.error('SweetAlert2 not loaded!');
    alert('Vui lòng kiểm tra kết nối internet. SweetAlert2 chưa được tải.');
  }
  // Tạo danh sách giờ với phút 00, 15, 30, 45
  function generateTimeOptions() {
    const timeStart = document.getElementById('timeStart');
    const timeEnd = document.getElementById('timeEnd');

    const hours = [];

    // Tạo danh sách giờ từ 06:00 đến 23:00
    for (let h = 6; h <= 23; h++) {
      const minutes = ['00', '15', '30', '45'];

      minutes.forEach(m => {
        // Không thêm 23:15, 23:30, 23:45 (chỉ đến 23:00)
        if (h === 23 && m !== '00') return;

        const hourStr = h.toString().padStart(2, '0');
        const timeValue = `${hourStr}:${m}`;
        const timeLabel = `${hourStr}:${m}`;

        hours.push({
          value: timeValue,
          label: timeLabel
        });
      });
    }

    // Thêm options vào select giờ bắt đầu
    hours.forEach(time => {
      const option = document.createElement('option');
      option.value = time.value;
      option.textContent = time.label;
      timeStart.appendChild(option);
    });

    // Thêm options vào select giờ kết thúc
    hours.forEach(time => {
      const option = document.createElement('option');
      option.value = time.value;
      option.textContent = time.label;
      timeEnd.appendChild(option);
    });
  }

  // Gọi hàm khi trang load
  document.addEventListener('DOMContentLoaded', function() {
    generateTimeOptions();
  });

  // Cập nhật lại hàm calculatePrice để làm việc với select
  function calculatePrice() {
    const startVal = document.getElementById('timeStart').value;
    const endVal = document.getElementById('timeEnd').value;
    const totalEl = document.getElementById('totalAmount');
    const hoursEl = document.getElementById('hours');
    const totalInput = document.getElementById('totalAmountInput');
    const depositInput = document.getElementById('depositAmountInput');

    if (!startVal || !endVal) return;

    const start = new Date(`2000-01-01T${startVal}:00`);
    const end = new Date(`2000-01-01T${endVal}:00`);

    if (end <= start) {
      Swal.fire({
        icon: 'warning',
        title: 'Lưu ý!',
        text: 'Giờ kết thúc phải sau giờ bắt đầu!',
        confirmButtonColor: '#667eea'
      });
      // Reset giờ kết thúc
      document.getElementById('timeEnd').value = '';
      return;
    }

    const totalHours = (end - start) / (1000 * 60 * 60);
    hoursEl.textContent = totalHours.toFixed(2);

    // Bảng giá linh hoạt
    const pricing = [{
        start: "06:00",
        end: "17:00",
        price: 80000
      },
      {
        start: "17:00",
        end: "23:00",
        price: 120000
      }
    ];

    let total = 0;
    pricing.forEach(range => {
      const rangeStart = new Date(`2000-01-01T${range.start}:00`);
      const rangeEnd = new Date(`2000-01-01T${range.end}:00`);

      const overlapStart = start > rangeStart ? start : rangeStart;
      const overlapEnd = end < rangeEnd ? end : rangeEnd;
      if (overlapEnd > overlapStart) {
        const overlapHours = (overlapEnd - overlapStart) / (1000 * 60 * 60);
        total += overlapHours * range.price;
      }
    });

    totalAmount = Math.round(total);
    depositAmount = Math.round(total * 0.2);
    const fullAmountWithDiscount = Math.round(total * 0.95); // Giảm 5%

    totalEl.textContent = totalAmount.toLocaleString('vi-VN') + 'đ';
    totalInput.value = totalAmount;
    depositInput.value = depositAmount;

    // Cập nhật hiển thị
    document.getElementById('depositDisplay').textContent = depositAmount.toLocaleString('vi-VN') + 'đ';
    document.getElementById('fullDisplay').textContent = fullAmountWithDiscount.toLocaleString('vi-VN') + 'đ';

    // Hiệu ứng khi cập nhật giá
    totalEl.style.transform = 'scale(1.2)';
    setTimeout(() => {
      totalEl.style.transform = 'scale(1)';
    }, 300);

    // Hiển thị phần lựa chọn thanh toán
    document.getElementById('paymentOptionsSection').style.display = 'block';

    // Scroll to payment options
    setTimeout(() => {
      document.getElementById('paymentOptionsSection').scrollIntoView({
        behavior: 'smooth',
        block: 'nearest'
      });
    }, 300);
  }
</script>

<!-- Đảm bảo SweetAlert2 được load -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php include 'views/layouts/customer_footer.php'; ?>