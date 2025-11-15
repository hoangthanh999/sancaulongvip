<?php include 'views/layouts/customer_header.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<style>
    /* ===== ANIMATED BACKGROUND ===== */
    .profile-wrapper {
        background: linear-gradient(-45deg, #667eea, #764ba2, #f093fb, #4facfe);
        background-size: 400% 400%;
        animation: gradientShift 15s ease infinite;
        min-height: 100vh;
        padding: 40px 0;
    }

    @keyframes gradientShift {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    /* ===== PAGE HEADER ===== */
    .page-title {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 25px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
        animation: slideDown 0.6s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .page-title h2 {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 800;
        font-size: 2.2rem;
        margin: 0;
    }

    .page-title i {
        animation: bounce 2s infinite;
    }

    @keyframes bounce {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }
    }

    /* ===== PROFILE CARD ===== */
    .profile-card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        border-radius: 25px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        animation: fadeInUp 0.6s ease;
        margin-bottom: 30px;
    }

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

    .profile-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 70px rgba(102, 126, 234, 0.3);
    }

    /* ===== AVATAR SECTION ===== */
    .avatar-wrapper {
        position: relative;
        display: inline-block;
        margin-bottom: 20px;
    }

    .avatar-circle {
        width: 140px;
        height: 140px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
        position: relative;
        overflow: hidden;
        animation: pulse 3s ease-in-out infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
        }

        50% {
            transform: scale(1.05);
            box-shadow: 0 20px 50px rgba(102, 126, 234, 0.6);
        }
    }

    .avatar-circle::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.2) 0%, transparent 70%);
        animation: rotate 10s linear infinite;
    }

    @keyframes rotate {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    .avatar-circle i {
        position: relative;
        z-index: 1;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-10px);
        }
    }

    /* ===== STATUS BADGE ===== */
    .status-badge-custom {
        display: inline-block;
        padding: 10px 25px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.95rem;
        animation: statusPulse 2s infinite;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    @keyframes statusPulse {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }
    }

    .badge-success-custom {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
    }

    .badge-warning-custom {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }

    .badge-danger-custom {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        color: white;
    }

    /* ===== CARD HEADER ===== */
    .card-header-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 25px;
        border-radius: 25px 25px 0 0;
        border: none;
    }

    .card-header-warning {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .card-header-info {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }

    .card-header-custom h5,
    .card-header-custom h6 {
        margin: 0;
        font-weight: 700;
    }

    /* ===== STATS SECTION ===== */
    .stat-item {
        padding: 15px;
        border-radius: 15px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }

    .stat-item:hover::before {
        left: 100%;
    }

    .stat-item:hover {
        transform: translateX(5px);
        background: rgba(102, 126, 234, 0.05);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-right: 15px;
        animation: iconBounce 2s infinite;
    }

    @keyframes iconBounce {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.1);
        }
    }

    .stat-icon-primary {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.2) 0%, rgba(118, 75, 162, 0.2) 100%);
        color: #667eea;
    }

    .stat-icon-success {
        background: linear-gradient(135deg, rgba(67, 233, 123, 0.2) 0%, rgba(56, 249, 215, 0.2) 100%);
        color: #43e97b;
    }

    .stat-icon-warning {
        background: linear-gradient(135deg, rgba(255, 193, 7, 0.2) 0%, rgba(255, 152, 0, 0.2) 100%);
        color: #ffc107;
    }

    /* ===== FORM ELEMENTS ===== */
    .form-label-custom {
        font-weight: 700;
        color: #667eea;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
    }

    .form-control-custom {
        border: 2px solid #e0e0e0;
        border-radius: 15px;
        padding: 12px 20px;
        transition: all 0.3s ease;
        background: white;
    }

    .form-control-custom:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        transform: translateY(-2px);
    }

    /* ===== BUTTONS ===== */
    .btn-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 15px;
        font-weight: 700;
        transition: all 0.4s ease;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .btn-gradient::before {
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

    .btn-gradient:hover::before {
        width: 300px;
        height: 300px;
    }

    .btn-gradient:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(102, 126, 234, 0.5);
        color: white;
    }

    .btn-warning-gradient {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        box-shadow: 0 8px 20px rgba(240, 147, 251, 0.3);
    }

    .btn-warning-gradient:hover {
        box-shadow: 0 12px 30px rgba(240, 147, 251, 0.5);
    }

    .btn-toggle {
        background: rgba(0, 0, 0, 0.8);
        border: none;
        padding: 8px 15px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .btn-toggle:hover {
        background: rgba(0, 0, 0, 1);
        transform: scale(1.1);
    }

    .btn-toggle i {
        transition: transform 0.3s ease;
    }

    .btn-toggle.active i {
        transform: rotate(180deg);
    }

    /* ===== ACTIVITY LIST ===== */
    .activity-item {
        border: none;
        border-radius: 15px;
        margin-bottom: 15px;
        padding: 20px;
        background: rgba(102, 126, 234, 0.05);
        transition: all 0.3s ease;
    }

    .activity-item:hover {
        transform: translateX(10px);
        background: rgba(102, 126, 234, 0.1);
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.2);
    }

    .activity-badge {
        padding: 6px 15px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.85rem;
        animation: badgePulse 2s infinite;
    }

    @keyframes badgePulse {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }
    }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        padding: 60px 20px;
        text-align: center;
    }

    .empty-state i {
        font-size: 80px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 20px;
        animation: bounce 2s infinite;
    }

    /* ===== MEMBER CARD ===== */
    .member-card {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        border-radius: 20px;
        padding: 30px;
        text-align: center;
        border: 2px dashed rgba(102, 126, 234, 0.3);
        transition: all 0.3s ease;
    }

    .member-card:hover {
        border-color: rgba(102, 126, 234, 0.6);
        transform: scale(1.05);
    }

    .member-card i {
        font-size: 60px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 15px;
    }

    /* ===== PASSWORD STRENGTH ===== */
    .password-strength {
        height: 5px;
        border-radius: 5px;
        margin-top: 10px;
        transition: all 0.3s ease;
    }

    .password-strength.weak {
        background: linear-gradient(90deg, #f5576c 0%, #f093fb 100%);
        width: 33%;
    }

    .password-strength.medium {
        background: linear-gradient(90deg, #ffc107 0%, #ff9800 100%);
        width: 66%;
    }

    .password-strength.strong {
        background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%);
        width: 100%;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .page-title h2 {
            font-size: 1.8rem;
        }

        .avatar-circle {
            width: 100px;
            height: 100px;
        }

        .avatar-circle i {
            font-size: 3rem;
        }
    }
</style>

<div class="profile-wrapper">
    <div class="container">
        <!-- Page Title -->
        <div class="page-title">
            <h2><i class="fas fa-user-circle me-2"></i>Thông tin cá nhân</h2>
        </div>

        <?php displayFlashMessage(); ?>

        <div class="row">
            <!-- Profile Info -->
            <div class="col-lg-4">
                <!-- Avatar Card -->
                <div class="profile-card">
                    <div class="card-body text-center">
                        <div class="avatar-wrapper">
                            <div class="avatar-circle">
                                <i class="fas fa-user fa-4x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-2" style="color: #2c3e50;">
                            <?= htmlspecialchars($user['name']) ?>
                        </h4>
                        <p class="text-muted mb-3">
                            <i class="fas fa-envelope me-2"></i>
                            <?= htmlspecialchars($user['email']) ?>
                        </p>
                        <?php
                        $statusConfig = [
                            'ACTIVE' => ['class' => 'badge-success-custom', 'text' => '✓ Đang hoạt động'],
                            'INACTIVE' => ['class' => 'badge-secondary', 'text' => '○ Không hoạt động'],
                            'BANNED' => ['class' => 'badge-danger-custom', 'text' => '✕ Bị khóa'],
                            'PENDING_VERIFICATION' => ['class' => 'badge-warning-custom', 'text' => '⏳ Chờ xác thực']
                        ];
                        $status = $statusConfig[$user['status']] ?? $statusConfig['INACTIVE'];
                        ?>
                        <span class="status-badge-custom <?= $status['class'] ?>">
                            <?= $status['text'] ?>
                        </span>
                    </div>
                </div>

                <!-- Stats Card -->
                <div class="profile-card">
                    <div class="card-header-custom">
                        <h6><i class="fas fa-chart-bar me-2"></i>Thống kê hoạt động</h6>
                    </div>
                    <div class="card-body">
                        <?php
                        $bookingModel = new Booking();
                        $userBookings = $bookingModel->getByUserId($user['id']);
                        $totalBookings = count($userBookings);
                        $completedBookings = count(array_filter($userBookings, fn($b) => $b['status'] === 'COMPLETED'));
                        $totalSpent = array_sum(array_column($userBookings, 'total_amount'));
                        ?>

                        <div class="stat-item mb-3">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon stat-icon-primary">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <small class="text-muted d-block">Tổng đặt sân</small>
                                    <h4 class="mb-0 fw-bold" style="color: #667eea;"><?= $totalBookings ?></h4>
                                </div>
                            </div>
                        </div>

                        <div class="stat-item mb-3">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon stat-icon-success">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <small class="text-muted d-block">Đã hoàn thành</small>
                                    <h4 class="mb-0 fw-bold" style="color: #43e97b;"><?= $completedBookings ?></h4>
                                </div>
                            </div>
                        </div>

                        <div class="stat-item">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon stat-icon-warning">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <small class="text-muted d-block">Tổng chi tiêu</small>
                                    <h4 class="mb-0 fw-bold" style="color: #ffc107;">
                                        <?= number_format($totalSpent) ?>đ
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Member Since Card -->
                <div class="profile-card">
                    <div class="card-body">
                        <div class="member-card">
                            <i class="fas fa-calendar-alt"></i>
                            <p class="text-muted mb-2 fw-bold">Thành viên từ</p>
                            <h5 class="fw-bold mb-0" style="color: #667eea;">
                                <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                            </h5>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Details -->
            <div class="col-lg-8">
                <!-- Personal Information -->
                <div class="profile-card">
                    <div class="card-header-custom">
                        <h5><i class="fas fa-user me-2"></i>Thông tin cá nhân</h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="index.php?page=user-profile-update">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label-custom">
                                        <i class="fas fa-user me-2"></i>
                                        Họ và tên <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="name" class="form-control form-control-custom"
                                        value="<?= htmlspecialchars($user['name']) ?>" required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label-custom">
                                        <i class="fas fa-envelope me-2"></i>
                                        Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" name="email" class="form-control form-control-custom"
                                        value="<?= htmlspecialchars($user['email']) ?>" required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label-custom">
                                        <i class="fas fa-phone me-2"></i>
                                        Số điện thoại
                                    </label>
                                    <input type="tel" name="phone" class="form-control form-control-custom"
                                        value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                                        placeholder="0123456789">
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label-custom">
                                        <i class="fas fa-calendar me-2"></i>
                                        Ngày tham gia
                                    </label>
                                    <input type="text" class="form-control form-control-custom"
                                        value="<?= date('d/m/Y', strtotime($user['created_at'])) ?>"
                                        readonly style="background: #f8f9fa;">
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-gradient">
                                    <i class="fas fa-save me-2"></i>Cập nhật thông tin
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Change Password -->
                <div class="profile-card">
                    <div class="card-header-custom card-header-warning d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-lock me-2"></i>Đổi mật khẩu
                        </h5>
                        <button class="btn btn-toggle" id="toggleChangePassword">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                    <div class="card-body p-4" id="changePasswordContainer" style="display: none;">
                        <form method="POST" action="index.php?page=update-password" id="changePasswordForm">
                            <div class="mb-4">
                                <label class="form-label-custom">
                                    <i class="fas fa-key me-2"></i>
                                    Mật khẩu hiện tại <span class="text-danger">*</span>
                                </label>
                                <input type="password" name="current_password" class="form-control form-control-custom" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label-custom">
                                    <i class="fas fa-lock me-2"></i>
                                    Mật khẩu mới <span class="text-danger">*</span>
                                </label>
                                <input type="password" name="new_password" class="form-control form-control-custom"
                                    id="newPassword" minlength="6" required>
                                <div class="password-strength" id="passwordStrength"></div>
                                <small class="text-muted">Tối thiểu 6 ký tự</small>
                            </div>
                            <div class="mb-4">
                                <label class="form-label-custom">
                                    <i class="fas fa-lock me-2"></i>
                                    Xác nhận mật khẩu mới <span class="text-danger">*</span>
                                </label>
                                <input type="password" name="confirm_password" class="form-control form-control-custom"
                                    id="confirmPassword" required>
                                <div id="passwordError" class="text-danger small mt-2" style="display: none;">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    Mật khẩu xác nhận không khớp
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-gradient btn-warning-gradient">
                                    <i class="fas fa-key me-2"></i>Đổi mật khẩu
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="profile-card">
                    <div class="card-header-custom card-header-info">
                        <h5><i class="fas fa-history me-2"></i>Hoạt động gần đây</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php
                        $recentBookings = array_slice($userBookings, 0, 5);
                        if (empty($recentBookings)):
                        ?>
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <h5 class="fw-bold mb-2" style="color: #2c3e50;">Chưa có hoạt động nào</h5>
                                <p class="text-muted">Hãy đặt sân đầu tiên của bạn ngay hôm nay!</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($recentBookings as $booking): ?>
                                <div class="activity-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-2 fw-bold" style="color: #2c3e50;">
                                                <i class="fas fa-volleyball-ball me-2" style="color: #667eea;"></i>
                                                <?= htmlspecialchars($booking['court_name']) ?>
                                            </h6>
                                            <div class="d-flex flex-wrap gap-3 text-muted small">
                                                <span>
                                                    <i class="far fa-calendar me-1"></i>
                                                    <?= date('d/m/Y', strtotime($booking['date'])) ?>
                                                </span>
                                                <span>
                                                    <i class="far fa-clock me-1"></i>
                                                    <?= date('H:i', strtotime($booking['time_start'])) ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <?php
                                            $statusClass = [
                                                'PENDING' => 'bg-warning',
                                                'CONFIRMED' => 'bg-info',
                                                'COMPLETED' => 'bg-success',
                                                'CANCELLED' => 'bg-danger',
                                                'NO_SHOW' => 'bg-dark'
                                            ];
                                            ?>
                                            <span class="activity-badge <?= $statusClass[$booking['status']] ?> text-white">
                                                <?= $booking['status'] ?>
                                            </span>
                                            <div class="mt-2">
                                                <strong style="color: #43e97b; font-size: 1.1rem;">
                                                    <?= number_format($booking['total_amount']) ?>đ
                                                </strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            <div class="text-center mt-4">
                                <a href="index.php?page=user-bookings" class="btn btn-gradient">
                                    Xem tất cả <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle Change Password Section
    document.getElementById('toggleChangePassword').addEventListener('click',
            document.getElementById('toggleChangePassword').addEventListener('click', function() {
                const container = document.getElementById('changePasswordContainer');
                const icon = this.querySelector('i');

                if (container.style.display === 'none') {
                    container.style.display = 'block';
                    icon.classList.remove('fa-chevron-down');
                    icon.classList.add('fa-chevron-up');
                    this.classList.add('active');
                } else {
                    container.style.display = 'none';
                    icon.classList.remove('fa-chevron-up');
                    icon.classList.add('fa-chevron-down');
                    this.classList.remove('active');
                }
            });

            // Password Strength Indicator
            document.getElementById('newPassword').addEventListener('input', function() {
                const password = this.value;
                const strengthBar = document.getElementById('passwordStrength');

                if (password.length === 0) {
                    strengthBar.className = 'password-strength';
                    return;
                }

                let strength = 0;

                // Check password length
                if (password.length >= 6) strength++;
                if (password.length >= 10) strength++;

                // Check for numbers
                if (/\d/.test(password)) strength++;

                // Check for special characters
                if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength++;

                // Check for uppercase and lowercase
                if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;

                if (strength <= 2) {
                    strengthBar.className = 'password-strength weak';
                } else if (strength <= 4) {
                    strengthBar.className = 'password-strength medium';
                } else {
                    strengthBar.className = 'password-strength strong';
                }
            });

            // Password Validation
            document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
                const newPassword = document.getElementById('newPassword').value;
                const confirmPassword = document.getElementById('confirmPassword').value;
                const errorDiv = document.getElementById('passwordError');
                const confirmInput = document.getElementById('confirmPassword');

                if (newPassword !== confirmPassword) {
                    e.preventDefault();
                    errorDiv.style.display = 'block';
                    confirmInput.classList.add('is-invalid');
                    confirmInput.style.borderColor = '#f5576c';

                    // Shake animation
                    confirmInput.style.animation = 'shake 0.5s';
                    setTimeout(() => {
                        confirmInput.style.animation = '';
                    }, 500);
                } else {
                    errorDiv.style.display = 'none';
                    confirmInput.classList.remove('is-invalid');
                    confirmInput.style.borderColor = '';
                }
            });

            // Real-time password match check
            document.getElementById('confirmPassword').addEventListener('input', function() {
                const newPassword = document.getElementById('newPassword').value;
                const confirmPassword = this.value;
                const errorDiv = document.getElementById('passwordError');

                if (confirmPassword.length > 0) {
                    if (newPassword !== confirmPassword) {
                        errorDiv.style.display = 'block';
                        this.style.borderColor = '#f5576c';
                    } else {
                        errorDiv.style.display = 'none';
                        this.style.borderColor = '#43e97b';
                    }
                }
            });

            // Add shake animation
            const style = document.createElement('style'); style.textContent = `
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-10px); }
        20%, 40%, 60%, 80% { transform: translateX(10px); }
    }
    
    .is-invalid {
        border-color: #f5576c !important;
    }
`; document.head.appendChild(style);

            // Form submission animation
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn && !this.querySelector('.is-invalid')) {
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang xử lý...';
                        submitBtn.disabled = true;
                    }
                });
            });

            // Smooth scroll to error messages
            window.addEventListener('load', function() {
                const alert = document.querySelector('.alert');
                if (alert) {
                    alert.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });

                    // Add entrance animation
                    alert.style.animation = 'slideDown 0.6s ease';
                }
            });

            // Auto-hide success messages
            setTimeout(function() {
                const successAlert = document.querySelector('.alert-success');
                if (successAlert) {
                    successAlert.style.transition = 'all 0.5s ease';
                    successAlert.style.opacity = '0';
                    successAlert.style.transform = 'translateY(-20px)';

                    setTimeout(() => {
                        successAlert.remove();
                    }, 500);
                }
            }, 5000);

            // Add hover effect to stat items
            document.querySelectorAll('.stat-item').forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(10px) scale(1.02)';
                });

                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0) scale(1)';
                });
            });

            // Add click effect to buttons
            document.querySelectorAll('.btn-gradient').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;

                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    ripple.style.position = 'absolute';
                    ripple.style.borderRadius = '50%';
                    ripple.style.background = 'rgba(255, 255, 255, 0.6)';
                    ripple.style.transform = 'scale(0)';
                    ripple.style.animation = 'ripple 0.6s ease-out';
                    ripple.style.pointerEvents = 'none';

                    this.appendChild(ripple);

                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });

            // Add ripple animation
            const rippleStyle = document.createElement('style'); rippleStyle.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`; document.head.appendChild(rippleStyle);

            // Animate activity items on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.activity-item').forEach(item => {
                item.style.opacity = '0';
                observer.observe(item);
            });

            // Add loading state for profile update
            document.querySelector('form[action*="user-profile-update"]')?.addEventListener('submit', function() {
                const btn = this.querySelector('button[type="submit"]');
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang cập nhật...';
                btn.disabled = true;
            });

            // Phone number formatting
            document.querySelector('input[name="phone"]')?.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 10) {
                    value = value.slice(0, 10);
                }
                e.target.value = value;
            });

            // Prevent form resubmission on page refresh
            if (window.history.replaceState) {
                window.history.replaceState(null, null, window.location.href);
            }

            // Add tooltip for readonly fields
            document.querySelectorAll('input[readonly]').forEach(input => {
                input.title = 'Trường này không thể chỉnh sửa';
                input.style.cursor = 'not-allowed';
            });

            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                // Ctrl/Cmd + S to save profile
                if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                    e.preventDefault();
                    const profileForm = document.querySelector('form[action*="user-profile-update"]');
                    if (profileForm) {
                        profileForm.submit();
                    }
                }

                // Escape to close password change section
                if (e.key === 'Escape') {
                    const container = document.getElementById('changePasswordContainer');
                    if (container.style.display !== 'none') {
                        document.getElementById('toggleChangePassword').click();
                    }
                }
            });

            // Add focus styles
            document.querySelectorAll('.form-control-custom').forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                    this.parentElement.style.transition = 'transform 0.3s ease';
                });

                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });

            // Validate email format
            document.querySelector('input[name="email"]')?.addEventListener('blur', function() {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (this.value && !emailRegex.test(this.value)) {
                    this.style.borderColor = '#f5576c';

                    let errorMsg = this.parentElement.querySelector('.email-error');
                    if (!errorMsg) {
                        errorMsg = document.createElement('small');
                        errorMsg.className = 'email-error text-danger d-block mt-1';
                        errorMsg.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i>Email không hợp lệ';
                        this.parentElement.appendChild(errorMsg);
                    }
                } else {
                    this.style.borderColor = '';
                    const errorMsg = this.parentElement.querySelector('.email-error');
                    if (errorMsg) errorMsg.remove();
                }
            });

            // Console welcome message
            console.log('%c🎉 Welcome to Your Profile! 🎉', 'color: #667eea; font-size: 20px; font-weight: bold;'); console.log('%cManage your account settings and view your activity here.', 'color: #764ba2; font-size: 14px;');

            // Performance monitoring
            window.addEventListener('load', function() {
                const loadTime = window.performance.timing.domContentLoadedEventEnd - window.performance.timing.navigationStart;
                console.log(`%cPage loaded in ${loadTime}ms`, 'color: #43e97b; font-weight: bold;');
            });
</script>

<?php include 'views/layouts/customer_footer.php'; ?>