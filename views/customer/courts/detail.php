<?php include 'views/layouts/customer_header.php';?>

<style>
    .court-detail-wrapper {
        background: linear-gradient(-45deg, #667eea, #764ba2, #f093fb, #4facfe);
        background-size: 400% 400%;
        animation: gradientShift 15s ease infinite;
        min-height: 100vh;
        padding: 30px 0;
    }

    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .breadcrumb-modern {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 20px 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
    }

    .breadcrumb-modern .breadcrumb {
        margin: 0;
        background: transparent;
        padding: 0;
    }

    .breadcrumb-modern .breadcrumb-item a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .breadcrumb-modern .breadcrumb-item a:hover {
        color: #764ba2;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        border-radius: 25px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
        transition: all 0.4s ease;
        overflow: hidden;
    }

    .glass-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 70px rgba(0, 0, 0, 0.25);
    }

    .court-image-container {
        position: relative;
        height: 500px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .court-image-icon i {
        font-size: 120px;
        color: rgba(255, 255, 255, 0.3);
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }

    .court-title {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 800;
        font-size: 2.5rem;
        margin-bottom: 20px;
    }

    .info-item {
        padding: 15px 20px;
        border-radius: 15px;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }

    .info-item:hover {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        transform: translateX(10px);
    }

    .info-item i {
        font-size: 1.5rem;
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .status-badge-modern {
        padding: 12px 30px;
        border-radius: 25px;
        font-weight: 700;
        font-size: 1rem;
        display: inline-block;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .status-active {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
    }

    .status-maintenance {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }

    .status-inactive {
        background: linear-gradient(135deg, #a8a8a8 0%, #6c757d 100%);
        color: white;
    }

    .section-header {
        font-weight: 800;
        font-size: 1.5rem;
        margin-bottom: 20px;
        position: relative;
        padding-left: 20px;
    }

    .section-header::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 5px;
        height: 30px;
        background: linear-gradient(180deg, #667eea, #764ba2);
        border-radius: 5px;
    }

    .amenity-item {
        padding: 12px 0;
        transition: all 0.3s ease;
    }

    .amenity-item:hover {
        transform: translateX(10px);
        color: #667eea;
    }

    .pricing-header {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
        border-radius: 20px 20px 0 0;
        padding: 25px;
    }

    .pricing-table {
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    .pricing-table tbody tr {
        background: white;
        transition: all 0.3s ease;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .pricing-table tbody tr:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
    }

    .pricing-table td {
        padding: 20px;
        vertical-align: middle;
        border: none;
    }

    .price-amount {
        font-size: 1.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .time-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        display: inline-block;
    }

    .btn-booking-now {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 18px 40px;
        border-radius: 25px;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.4s ease;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
    }

    .btn-booking-now:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.6);
        color: white;
    }

    .contact-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 25px;
        padding: 30px;
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
    }

    .contact-item {
        padding: 12px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .contact-item:last-child {
        border-bottom: none;
    }

    .contact-item:hover {
        transform: translateX(10px);
    }

    .contact-item i {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.2);
        margin-right: 12px;
    }

    @media (max-width: 768px) {
        .court-title {
            font-size: 1.8rem;
        }
        .court-image-container {
            height: 300px;
        }
        .court-image-icon i {
            font-size: 80px;
        }
    }
</style>

<div class="court-detail-wrapper">
    <div class="container py-4">
        <div class="breadcrumb-modern">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php"><i class="fas fa-home me-2"></i>Trang chủ</a></li>
                    <li class="breadcrumb-item"><a href="index.php?page=user-courts"><i class="fas fa-list me-2"></i>Danh sách sân</a></li>
                    <li class="breadcrumb-item active"><?= htmlspecialchars($court['name']) ?></li>
                </ol>
            </nav>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="glass-card mb-4 p-0">
                    <div class="court-image-container">
                        <div class="court-image-icon">
                            <i class="fas fa-volleyball-ball"></i>
                        </div>
                    </div>
                </div>

                <div class="glass-card mb-4">
                    <div class="card-body p-4">
                        <h3 class="court-title"><?= htmlspecialchars($court['name']) ?></h3>
                        
                        <div class="info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <strong class="ms-3">Địa chỉ:</strong>
                            <span class="ms-2"><?= htmlspecialchars($court['location']) ?></span>
                        </div>

                        <div class="mb-4">
                            <?php
                            $statusClass = [
                                'ACTIVE' => 'status-active',
                                'MAINTENANCE' => 'status-maintenance',
                                'INACTIVE' => 'status-inactive'
                            ];
                            $statusText = [
                                'ACTIVE' => '✓ Đang hoạt động',
                                'MAINTENANCE' => '⚠ Đang bảo trì',
                                'INACTIVE' => '✕ Không hoạt động'
                            ];
                            ?>
                            <span class="status-badge-modern <?= $statusClass[$court['status']] ?>">
                                <?= $statusText[$court['status']] ?>
                            </span>
                        </div>

                        <hr style="border-top: 2px dashed #e0e0e0;">

                        <h5 class="section-header mt-4">Mô tả</h5>
                        <p style="line-height: 1.8; color: #555;">
                            Sân cầu lông <strong><?= htmlspecialchars($court['name']) ?></strong> được trang bị đầy đủ tiện nghi hiện đại,
                            đảm bảo chất lượng tốt nhất cho người chơi. Sân có mặt sàn đạt chuẩn thi đấu,
                            hệ thống chiếu sáng tốt, và không gian thoáng mát.
                        </p>

                        <h5 class="section-header mt-5">Tiện ích nổi bật</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="amenity-item">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        Sân đạt chuẩn thi đấu quốc tế
                                    </li>
                                    <li class="amenity-item">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        Hệ thống chiếu sáng LED hiện đại
                                    </li>
                                    <li class="amenity-item">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        Phòng thay đồ sạch sẽ, tiện nghi
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="amenity-item">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        Bãi đỗ xe rộng rãi, an toàn
                                    </li>
                                    <li class="amenity-item">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        Nước uống miễn phí
                                    </li>
                                    <li class="amenity-item">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        Wifi tốc độ cao miễn phí
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="glass-card">
                    <div class="pricing-header">
                        <h5 class="mb-0"><i class="fas fa-dollar-sign me-2"></i>Bảng giá chi tiết</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php
                        $courtModel = new Court();
                        $pricing = $courtModel->getCourtPricing($court['id']);
                        ?>
                        
                        <?php if (empty($pricing)): ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Chưa có thông tin giá cho sân này.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table pricing-table mb-0">
                                    <thead>
                                        <tr style="background: rgba(102, 126, 234, 0.1);">
                                            <th style="padding: 20px;">
                                                <i class="far fa-clock me-2" style="color: #667eea;"></i>Khung giờ
                                            </th>
                                            <th style="padding: 20px;">
                                                <i class="fas fa-money-bill-wave me-2" style="color: #43e97b;"></i>Giá tiền
                                            </th>
                                            <th style="padding: 20px; text-align: center;">
                                                <i class="fas fa-tag me-2" style="color: #f093fb;"></i>Ghi chú
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pricing as $price): ?>
                                            <tr>
                                                <td>
                                                    <i class="far fa-clock text-primary me-2"></i>
                                                    <strong style="font-size: 1.1rem;">
                                                        <?= date('H:i', strtotime($price['time_start'])) ?> - 
                                                        <?= date('H:i', strtotime($price['time_end'])) ?>
                                                    </strong>
                                                </td>
                                                <td>
                                                    <div class="price-amount">
                                                        <?= number_format($price['price']) ?>đ
                                                    </div>
                                                    <small class="text-muted">/ giờ chơi</small>
                                                </td>
                                                <td class="text-center">
                                                    <?php
                                                    $hour = (int)date('H', strtotime($price['time_start']));
                                                    if ($hour >= 6 && $hour < 12) {
                                                        echo '<span class="time-badge" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">☀️ Buổi sáng</span>';
                                                    } elseif ($hour >= 12 && $hour < 18) {
                                                        echo '<span class="time-badge" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">🌤️ Buổi chiều</span>';
                                                    } else {
                                                        echo '<span class="time-badge" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">🌙 Buổi tối</span>';
                                                    }
                                                    ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="glass-card mb-4">
                    <div class="card-body text-center p-4">
                        <?php if ($court['status'] === 'ACTIVE'): ?>
                            <a href="index.php?page=booking-create&court_id=<?= $court['id'] ?>" class="btn btn-booking-now w-100">
                                <i class="fas fa-calendar-plus me-2"></i>Đặt sân ngay
                            </a>
                            <p class="text-muted mt-3 mb-0">
                                <i class="fas fa-bolt me-2" style="color: #ffc107;"></i>
                                Đặt nhanh - Xác nhận tức thì
                            </p>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100" disabled style="border-radius: 25px; padding: 18px 40px; font-weight: 700;">
                                <i class="fas fa-ban me-2"></i>Sân tạm ngưng hoạt động
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="contact-card mb-4">
                    <h6 class="fw-bold mb-3"><i class="fas fa-headset me-2"></i>Thông tin liên hệ</h6>
                    <div class="contact-item">
                        <i class="fas fa-phone-alt"></i>
                        <span>Hotline: <strong>1900 1234</strong></span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>Email: <strong>support@badminton.vn</strong></span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <span>Giờ mở cửa: <strong>6:00 - 23:00</strong></span>
                    </div>
                    <div class="contact-item">
                        <i class="fab fa-facebook-messenger"></i>
                        <span>Chat hỗ trợ 24/7</span>
                    </div>
                </div>

                <div class="glass-card mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3" style="color: #667eea;">
                            <i class="fas fa-info-circle me-2"></i>Lưu ý quan trọng
                        </h6>
                        <ul class="list-unstyled mb-0" style="font-size: 0.95rem;">
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Vui lòng đến trước 10 phút
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Mang theo giày thể thao chuyên dụng
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Hủy đặt trước 2 giờ để hoàn tiền
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Xuất trình mã đặt sân khi check-in
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="glass-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                    <div class="card-body p-4 text-center">
                        <i class="fas fa-gift fa-3x mb-3"></i>
                        <h6 class="fw-bold mb-2">Ưu đãi đặc biệt!</h6>
                        <p class="mb-3">Giảm <strong>20%</strong> cho lần đặt đầu tiên</p>
                        <div style="background: rgba(255,255,255,0.2); padding: 10px; border-radius: 15px; font-weight: 700;">
                            CODE: FIRST20
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php  include 'views/layouts/customer_footer.php'; ?>
