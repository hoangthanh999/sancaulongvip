<?php include 'views/layouts/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section bg-primary text-white py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">
                    🏀 Hệ thống quản lý sân cầu lông
                </h1>
                <p class="lead mb-4">
                    Đặt sân nhanh chóng, dễ dàng. Trải nghiệm dịch vụ tốt nhất với giá cả hợp lý.
                </p>
                <div class="d-grid gap-2 d-md-flex">
                    <?php if (isLoggedIn()): ?>
                        <a href="index.php?page=user-courts" class="btn btn-light btn-lg px-4">
                            <i class="fas fa-calendar-plus me-2"></i>Đặt sân ngay
                        </a>
                        <a href="index.php?page=user-bookings" class="btn btn-outline-light btn-lg px-4">
                            <i class="fas fa-history me-2"></i>Lịch sử đặt sân
                        </a>
                    <?php else: ?>
                        <a href="index.php?page=login" class="btn btn-light btn-lg px-4">
                            <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập
                        </a>
                        <a href="index.php?page=register" class="btn btn-outline-light btn-lg px-4">
                            <i class="fas fa-user-plus me-2"></i>Đăng ký
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="public/images/badminton-hero.png" alt="Badminton" class="img-fluid" 
                     style="max-height: 400px;" onerror="this.src='https://via.placeholder.com/400x400?text=Badminton'">
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Tại sao chọn chúng tôi?</h2>
            <p class="text-muted">Những lý do bạn nên đặt sân tại đây</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-clock fa-3x text-primary"></i>
                    </div>
                    <h5 class="fw-bold">Đặt sân 24/7</h5>
                    <p class="text-muted mb-0">
                        Đặt sân bất cứ lúc nào, mọi nơi với hệ thống online
                    </p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-dollar-sign fa-3x text-success"></i>
                    </div>
                    <h5 class="fw-bold">Giá cả hợp lý</h5>
                    <p class="text-muted mb-0">
                        Mức giá cạnh tranh, nhiều ưu đãi hấp dẫn
                    </p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-basketball-ball fa-3x text-warning"></i>
                    </div>
                    <h5 class="fw-bold">Sân chất lượng</h5>
                    <p class="text-muted mb-0">
                        Sân đạt chuẩn thi đấu, thiết bị hiện đại
                    </p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-headset fa-3x text-info"></i>
                    </div>
                    <h5 class="fw-bold">Hỗ trợ 24/7</h5>
                    <p class="text-muted mb-0">
                        Đội ngũ hỗ trợ nhiệt tình, chuyên nghiệp
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Courts Section -->
<section class="courts-section py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Sân của chúng tôi</h2>
            <p class="text-muted">Khám phá các sân cầu lông chất lượng cao</p>
        </div>
        <div class="row g-4">
            <?php
            // Get active courts
            $courtModel = new Court();
            $courts = $courtModel->getActiveCourts();
            $displayCourts = array_slice($courts, 0, 6); // Show only 6 courts
            
            foreach ($displayCourts as $court):
            ?>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-img-top bg-gradient" style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <div class="d-flex align-items-center justify-content-center h-100">
                                <i class="fas fa-basketball-ball fa-5x text-white opacity-50"></i>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?= htmlspecialchars($court['name']) ?></h5>
                            <p class="card-text text-muted">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                <?= htmlspecialchars($court['location']) ?>
                            </p>
                            <?php
                            // Get pricing for this court
                            $pricing = $courtModel->getCourtPricing($court['id']);
                            if (!empty($pricing)):
                                $minPrice = min(array_column($pricing, 'price'));
                                $maxPrice = max(array_column($pricing, 'price'));
                            ?>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted">Giá từ</small>
                                        <h5 class="text-success mb-0">
                                            <?= number_format($minPrice) ?>đ
                                            <?php if ($minPrice != $maxPrice): ?>
                                                - <?= number_format($maxPrice) ?>đ
                                            <?php endif; ?>
                                        </h5>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer bg-white border-0">
                            <?php if (isLoggedIn()): ?>
                                <a href="index.php?page=user-courts-detail&id=<?= $court['id'] ?>" 
                                   class="btn btn-primary w-100">
                                    <i class="fas fa-calendar-plus me-2"></i>Đặt sân
                                </a>
                            <?php else: ?>
                                <a href="index.php?page=login" class="btn btn-primary w-100">
                                    <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập để đặt
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if (count($courts) > 6): ?>
            <div class="text-center mt-4">
                <a href="index.php?page=user-courts" class="btn btn-outline-primary btn-lg">
                    Xem tất cả sân <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Statistics Section -->
<section class="stats-section py-5 bg-primary text-white">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3">
                <div class="mb-3">
                    <i class="fas fa-basketball-ball fa-3x"></i>
                </div>
                <h2 class="fw-bold"><?= count($courts) ?>+</h2>
                <p class="mb-0">Sân cầu lông</p>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <i class="fas fa-users fa-3x"></i>
                </div>
                <?php
                $userModel = new User();
                $totalUsers = $userModel->getTotalCustomers();
                ?>
                <h2 class="fw-bold"><?= $totalUsers ?>+</h2>
                <p class="mb-0">Khách hàng</p>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <i class="fas fa-calendar-check fa-3x"></i>
                </div>
                <?php
                $bookingModel = new Booking();
                $totalBookings = $bookingModel->getTotalBookings();
                ?>
                <h2 class="fw-bold"><?= $totalBookings ?>+</h2>
                <p class="mb-0">Lượt đặt sân</p>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <i class="fas fa-star fa-3x"></i>
                </div>
                <h2 class="fw-bold">4.8/5</h2>
                <p class="mb-0">Đánh giá</p>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section class="pricing-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Bảng giá</h2>
            <p class="text-muted">Giá cả minh bạch, phù hợp với mọi nhu cầu</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <i class="fas fa-sun fa-3x text-warning"></i>
                        </div>
                        <h4 class="fw-bold">Giờ sáng</h4>
                        <p class="text-muted">6:00 - 12:00</p>
                        <h2 class="text-primary fw-bold">80,000đ</h2>
                        <p class="text-muted small">/ giờ</p>
                        <ul class="list-unstyled mt-4">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Không khí mát mẻ</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Ít người</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Giá ưu đãi</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-primary shadow h-100 position-relative">
                    <div class="position-absolute top-0 start-50 translate-middle">
                        <span class="badge bg-primary">Phổ biến</span>
                    </div>
                    <div class="card-body p-4 text-center">
                        <div class="mb-3">
                            <i class="fas fa-cloud-sun fa-3x text-info"></i>
                        </div>
                        <h4 class="fw-bold">Giờ chiều</h4>
                        <p class="text-muted">12:00 - 18:00</p>
                        <h2 class="text-primary fw-bold">100,000đ</h2>
                        <p class="text-muted small">/ giờ</p>
                        <ul class="list-unstyled mt-4">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Thời gian linh hoạt</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Phù hợp mọi lứa tuổi</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Giá hợp lý</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <i class="fas fa-moon fa-3x text-dark"></i>
                        </div>
                        <h4 class="fw-bold">Giờ tối</h4>
                        <p class="text-muted">18:00 - 23:00</p>
                        <h2 class="text-primary fw-bold">120,000đ</h2>
                        <p class="text-muted small">/ giờ</p>
                        <ul class="list-unstyled mt-4">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Sau giờ làm việc</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Đông khách</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Không khí sôi động</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="how-it-works-section py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Cách thức hoạt động</h2>
            <p class="text-muted">Đặt sân chỉ với 3 bước đơn giản</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <div class="position-relative">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <h2 class="mb-0">1</h2>
                    </div>
                </div>
                <h5 class="fw-bold">Chọn sân & thời gian</h5>
                <p class="text-muted">
                    Chọn sân phù hợp và thời gian bạn muốn chơi
                </p>
            </div>
            <div class="col-md-4 text-center">
                <div class="position-relative">
                    <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <h2 class="mb-0">2</h2>
                    </div>
                </div>
                <h5 class="fw-bold">Xác nhận đặt sân</h5>
                <p class="text-muted">
                    Điền thông tin và xác nhận đặt sân của bạn
                </p>
            </div>
            <div class="col-md-4 text-center">
                <div class="position-relative">
                    <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <h2 class="mb-0">3</h2>
                    </div>
                </div>
                <h5 class="fw-bold">Đến sân & chơi</h5>
                <p class="text-muted">
                    Đến sân đúng giờ và tận hưởng trận đấu
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5 bg-gradient text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container text-center">
        <h2 class="fw-bold mb-4 text-black">Sẵn sàng đặt sân?</h2>
        <p class="lead mb-4 text-black">
            Tham gia cùng hàng ngàn khách hàng đã tin tưởng sử dụng dịch vụ của chúng tôi
        </p>
        <?php if (isLoggedIn()): ?>
            <a href="index.php?page=user-courts" class="btn btn-light btn-lg px-5">
                <i class="fas fa-calendar-plus me-2"></i>Đặt sân ngay
            </a>
        <?php else: ?>
            <a href="index.php?page=register" class="btn btn-light btn-lg px-5">
                <i class="fas fa-user-plus me-2"></i>Đăng ký ngay
            </a>
        <?php endif; ?>
    </div>
</section>
<?php
include 'views/sections/tournaments.php';

include 'views/sections/services.php';

?>


<?php include 'views/layouts/customer_footer.php'; ?>