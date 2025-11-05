
<?php include 'views/layouts/customer_header.php'; ?>
    
    <div class="container py-5">
        <!-- Header -->
        <div class="text-center mb-5">
            <h1 class="display-4">Dịch vụ của chúng tôi</h1>
            <p class="lead text-muted">Đa dạng dịch vụ chuyên nghiệp cho người chơi cầu lông</p>
        </div>
        
        <!-- Service Categories -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="btn-group" role="group">
                    <a href="/services" class="btn btn-outline-primary <?= !$type ? 'active' : '' ?>">
                        Tất cả dịch vụ
                    </a>
                    <a href="/services?type=cang-vot" class="btn btn-outline-primary <?= $type == 'cang-vot' ? 'active' : '' ?>">
                        <i class="fas fa-tools"></i> Căng vợt & Bảo dưỡng
                    </a>
                    <a href="/services?type=huan-luyen" class="btn btn-outline-primary <?= $type == 'huan-luyen' ? 'active' : '' ?>">
                        <i class="fas fa-chalkboard-teacher"></i> Huấn luyện
                    </a>
                    <a href="/services?type=cho-thue" class="btn btn-outline-primary <?= $type == 'cho-thue' ? 'active' : '' ?>">
                        <i class="fas fa-hand-holding"></i> Cho thuê
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Services Grid -->
        <div class="row g-4">
            <?php foreach ($services as $service): ?>
                <div class="col-md-4 col-sm-6">
                    <div class="card h-100 shadow-sm service-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="service-icon">
                                    <?php if (strpos($service['name'], 'Căng') !== false): ?>
                                        <i class="fas fa-tools fa-3x text-primary"></i>
                                    <?php elseif (strpos($service['name'], 'Huấn luyện') !== false): ?>
                                        <i class="fas fa-chalkboard-teacher fa-3x text-success"></i>
                                    <?php elseif (strpos($service['name'], 'Cho thuê') !== false): ?>
                                        <i class="fas fa-hand-holding fa-3x text-warning"></i>
                                    <?php else: ?>
                                        <i class="fas fa-concierge-bell fa-3x text-info"></i>
                                    <?php endif; ?>
                                </div>
                                <?php if ($service['price'] == 0): ?>
                                    <span class="badge bg-success">Miễn phí</span>
                                <?php endif; ?>
                            </div>
                            
                            <h5 class="card-title"><?= $service['name'] ?></h5>
                            <p class="card-text text-muted"><?= $service['description'] ?></p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    <?php if ($service['price'] > 0): ?>
                                        <span class="text-primary fw-bold fs-4">
                                            <?= number_format($service['price'], 0, ',', '.') ?>đ
                                        </span>
                                    <?php else: ?>
                                        <span class="text-success fw-bold fs-5">Miễn phí</span>
                                    <?php endif; ?>
                                </div>
                                <button class="btn btn-primary btn-sm btn-add-service" 
                                        data-service-id="<?= $service['id'] ?>"
                                        data-service-name="<?= $service['name'] ?>">
                                    <i class="fas fa-plus"></i> Đặt dịch vụ
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Popular Services -->
        <?php if (!empty($popularServices)): ?>
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4"><i class="fas fa-fire text-warning"></i> Dịch vụ phổ biến</h3>
                <div class="row g-3">
                    <?php foreach ($popularServices as $popular): ?>
                        <div class="col-md-2 col-sm-4 col-6">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h6 class="card-title small"><?= $popular['name'] ?></h6>
                                    <p class="text-primary fw-bold mb-0">
                                        <?= number_format($popular['price'], 0, ',', '.') ?>đ
                                    </p>
                                    <small class="text-muted">
                                        <?= $popular['order_count'] ?? 0 ?> lượt đặt
                                    </small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Service Benefits -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card bg-light">
                    <div class="card-body">
                        <h4 class="text-center mb-4">Tại sao chọn dịch vụ của chúng tôi?</h4>
                        <div class="row text-center">
                            <div class="col-md-3 col-6 mb-3">
                                <i class="fas fa-user-tie text-primary fs-1"></i>
                                <h6 class="mt-2">Chuyên nghiệp</h6>
                                <p class="small text-muted">Đội ngũ kỹ thuật viên giàu kinh nghiệm</p>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <i class="fas fa-clock text-success fs-1"></i>
                                <h6 class="mt-2">Nhanh chóng</h6>
                                <p class="small text-muted">Thời gian phục vụ nhanh, đúng hẹn</p>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <i class="fas fa-dollar-sign text-warning fs-1"></i>
                                <h6 class="mt-2">Giá cả hợp lý</h6>
                                <p class="small text-muted">Giá cả cạnh tranh, nhiều ưu đãi</p>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <i class="fas fa-shield-alt text-info fs-1"></i>
                                <h6 class="mt-2">Bảo hành</h6>
                                <p class="small text-muted">Bảo hành dịch vụ, cam kết chất lượng</p>
                            </div>
                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
<?php include 'views/layouts/customer_footer.php'; ?>
    
    <script src="/assets/js/services.js"></script>
