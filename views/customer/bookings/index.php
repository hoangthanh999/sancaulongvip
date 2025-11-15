<?php include 'views/layouts/customer_header.php'; ?>

<style>
    /* Animated Background */
    .booking-history-wrapper {
        background: linear-gradient(-45deg, #667eea, #764ba2, #f093fb, #4facfe);
        background-size: 400% 400%;
        animation: gradientShift 15s ease infinite;
        min-height: 100vh;
        padding: 30px 0;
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

    /* Glass Header */
    .page-header-glass {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 25px;
        padding: 30px;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
        margin-bottom: 30px;
        border: 1px solid rgba(255, 255, 255, 0.3);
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

    .page-header-glass h2 {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 800;
        margin: 0;
    }

    /* Animated Button */
    .btn-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .btn-gradient-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }

    .btn-gradient-primary:hover::before {
        left: 100%;
    }

    .btn-gradient-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(102, 126, 234, 0.5);
        color: white;
    }

    /* Modern Tabs */
    .nav-tabs {
        border: none;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        gap: 10px;
        flex-wrap: nowrap;
        overflow-x: auto;
    }

    .nav-tabs .nav-link {
        border: none;
        border-radius: 15px;
        padding: 15px 25px;
        font-weight: 600;
        color: #666;
        transition: all 0.3s ease;
        white-space: nowrap;
        position: relative;
        overflow: hidden;
    }

    .nav-tabs .nav-link::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        width: 0;
        height: 3px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }

    .nav-tabs .nav-link:hover {
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        transform: translateY(-2px);
    }

    .nav-tabs .nav-link.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    }

    .nav-tabs .nav-link.active::before {
        width: 80%;
    }

    .nav-tabs .badge {
        padding: 5px 10px;
        border-radius: 10px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .nav-tabs .nav-link.active .badge {
        background: rgba(255, 255, 255, 0.3) !important;
        color: white;
    }

    /* Booking Card */
    .booking-card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        animation: fadeInUp 0.6s ease;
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

    .booking-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: linear-gradient(180deg, #667eea, #764ba2);
        transition: width 0.3s ease;
    }

    .booking-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
    }

    .booking-card:hover::before {
        width: 100%;
        opacity: 0.05;
    }

    /* Date Badge */
    .date-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .date-badge::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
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

    .date-badge h3 {
        font-size: 2.5rem;
        font-weight: 800;
        margin: 0;
        position: relative;
        z-index: 1;
    }

    .date-badge small {
        font-size: 0.85rem;
        opacity: 0.9;
        position: relative;
        z-index: 1;
    }

    /* Court Info */
    .court-info h5 {
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 15px;
    }

    .court-info p {
        color: #7f8c8d;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .court-info i {
        width: 20px;
        color: #667eea;
    }

    /* Price Badge */
    .price-badge {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
        padding: 15px 25px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 8px 20px rgba(67, 233, 123, 0.3);
        margin-bottom: 15px;
    }

    .price-badge h4 {
        font-size: 1.8rem;
        font-weight: 800;
        margin: 0;
    }

    /* Status Badges */
    .status-badge {
        padding: 10px 20px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.9rem;
        display: inline-block;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
            opacity: 1;
        }

        50% {
            transform: scale(1.05);
            opacity: 0.9;
        }
    }

    .status-pending {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        box-shadow: 0 5px 15px rgba(240, 147, 251, 0.4);
    }

    .status-confirmed {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        box-shadow: 0 5px 15px rgba(79, 172, 254, 0.4);
    }

    .status-completed {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
        box-shadow: 0 5px 15px rgba(67, 233, 123, 0.4);
    }

    .status-cancelled {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        color: white;
        box-shadow: 0 5px 15px rgba(250, 112, 154, 0.4);
    }

    /* Action Buttons - FIXED */
    .action-buttons {
        position: relative;
        z-index: 10;
    }

    .action-buttons .btn {
        border-radius: 12px;
        font-weight: 600;
        padding: 12px 24px;
        transition: all 0.3s ease;
        border: 2px solid;
        position: relative;
        z-index: 10;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        background: white;
        /* FIX: Đảm bảo nút luôn ở trên cùng */
        pointer-events: auto;
        will-change: transform;
    }

    .btn-outline-primary {
        border-color: #667eea;
        color: #667eea;
        background: white;
    }

    .btn-outline-primary:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
        color: white !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    }

    .btn-outline-danger {
        border-color: #f5576c;
        color: #f5576c;
        background: white;
    }

    .btn-outline-danger:hover {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border-color: #f5576c;
        color: white !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(245, 87, 108, 0.4);
    }

    /* FIX: Ngăn card hover ảnh hưởng đến buttons */
    .booking-card:hover .action-buttons .btn {
        pointer-events: auto;
    }

    /* Empty State */
    .empty-state {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 60px 30px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    .empty-state i {
        font-size: 100px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 20px;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-20px);
        }
    }

    .empty-state h5 {
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 10px;
    }

    /* Modal Styling */
    .modal-content {
        border-radius: 20px;
        border: none;
        overflow: hidden;
    }

    .modal-header {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border: none;
        padding: 25px;
    }

    .modal-header h5 {
        font-weight: 700;
    }

    .modal-body {
        padding: 30px;
    }

    .modal-footer {
        border: none;
        padding: 20px 30px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .booking-card .row>div {
            margin-bottom: 15px;
        }

        .date-badge h3 {
            font-size: 2rem;
        }

        .nav-tabs {
            padding: 10px;
        }

        .nav-tabs .nav-link {
            padding: 12px 20px;
            font-size: 0.9rem;
        }

        .action-buttons .btn {
            padding: 10px 20px;
            font-size: 0.9rem;
        }
    }

    /* Loading Animation */
    .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-top-color: white;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    /* Tooltip Enhancement */
    .tooltip-inner {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
        padding: 10px 15px;
    }

    /* FIX: Đảm bảo buttons không bị ẩn bởi overflow */
    .booking-card .card-body {
        position: relative;
        z-index: 1;
    }

    .booking-card .row {
        position: relative;
        z-index: 2;
    }
</style>

<div class="booking-history-wrapper">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header-glass">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h2>
                        <i class="fas fa-history me-3"></i>Lịch sử đặt sân
                    </h2>
                    <p class="text-muted mb-0 mt-2">Quản lý và theo dõi tất cả các lượt đặt sân của bạn</p>
                </div>
                <a href="index.php?page=user-courts" class="btn-gradient-primary">
                    <i class="fas fa-plus-circle me-2"></i>Đặt sân mới
                </a>
            </div>
        </div>

        <?php displayFlashMessage(); ?>

        <!-- Filter Tabs -->
        <ul class="nav nav-tabs mb-4" id="bookingTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="all-tab" data-bs-toggle="tab"
                    data-bs-target="#all" type="button" role="tab">
                    <i class="fas fa-list me-2"></i>Tất cả
                    <span class="badge bg-secondary ms-2"><?= count($bookings) ?></span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pending-tab" data-bs-toggle="tab"
                    data-bs-target="#pending" type="button" role="tab">
                    <i class="fas fa-clock me-2"></i>Chờ xác nhận
                    <span class="badge bg-warning ms-2">
                        <?= count(array_filter($bookings, fn($b) => $b['status'] === 'PENDING')) ?>
                    </span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="confirmed-tab" data-bs-toggle="tab"
                    data-bs-target="#confirmed" type="button" role="tab">
                    <i class="fas fa-check-circle me-2"></i>Đã xác nhận
                    <span class="badge bg-info ms-2">
                        <?= count(array_filter($bookings, fn($b) => $b['status'] === 'CONFIRMED')) ?>
                    </span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="completed-tab" data-bs-toggle="tab"
                    data-bs-target="#completed" type="button" role="tab">
                    <i class="fas fa-check-double me-2"></i>Hoàn thành
                    <span class="badge bg-success ms-2">
                        <?= count(array_filter($bookings, fn($b) => $b['status'] === 'COMPLETED')) ?>
                    </span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="cancelled-tab" data-bs-toggle="tab"
                    data-bs-target="#cancelled" type="button" role="tab">
                    <i class="fas fa-times-circle me-2"></i>Đã hủy
                    <span class="badge bg-danger ms-2">
                        <?= count(array_filter($bookings, fn($b) => $b['status'] === 'CANCELLED')) ?>
                    </span>
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="bookingTabsContent">
            <!-- All Bookings -->
            <div class="tab-pane fade show active" id="all" role="tabpanel">
                <?php renderBookingList($bookings); ?>
            </div>

            <!-- Pending -->
            <div class="tab-pane fade" id="pending" role="tabpanel">
                <?php
                $pendingBookings = array_filter($bookings, fn($b) => $b['status'] === 'PENDING');
                renderBookingList($pendingBookings);
                ?>
            </div>

            <!-- Confirmed -->
            <div class="tab-pane fade" id="confirmed" role="tabpanel">
                <?php
                $confirmedBookings = array_filter($bookings, fn($b) => $b['status'] === 'CONFIRMED');
                renderBookingList($confirmedBookings);
                ?>
            </div>

            <!-- Completed -->
            <div class="tab-pane fade" id="completed" role="tabpanel">
                <?php
                $completedBookings = array_filter($bookings, fn($b) => $b['status'] === 'COMPLETED');
                renderBookingList($completedBookings);
                ?>
            </div>

            <!-- Cancelled -->
            <div class="tab-pane fade" id="cancelled" role="tabpanel">
                <?php
                $cancelledBookings = array_filter($bookings, fn($b) => $b['status'] === 'CANCELLED');
                renderBookingList($cancelledBookings);
                ?>
            </div>
        </div>
    </div>
</div>

<?php
function renderBookingList($bookings)
{
    if (empty($bookings)):
?>
        <div class="empty-state">
            <i class="fas fa-calendar-times"></i>
            <h5>Chưa có đặt sân nào</h5>
            <p class="text-muted mb-4">Bạn chưa có lịch sử đặt sân trong danh mục này</p>
            <a href="index.php?page=user-courts" class="btn-gradient-primary">
                <i class="fas fa-plus me-2"></i>Đặt sân ngay
            </a>
        </div>
        <?php
    else:
        foreach ($bookings as $index => $booking):
            $statusClass = [
                'PENDING' => 'status-pending',
                'CONFIRMED' => 'status-confirmed',
                'COMPLETED' => 'status-completed',
                'CANCELLED' => 'status-cancelled',
                'NO_SHOW'    => 'status-no-show'
            ];
            $statusText = [
                'PENDING' => 'Chờ xác nhận',
                'CONFIRMED' => 'Đã xác nhận',
                'COMPLETED' => 'Hoàn thành',
                'CANCELLED' => 'Đã hủy',
                'NO_SHOW'    => 'Không đến'
            ];
        ?>
            <div class="booking-card card" style="animation-delay: <?= $index * 0.1 ?>s">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <!-- Date Badge -->
                        <div class="col-lg-2 col-md-3 mb-3 mb-md-0">
                            <div class="date-badge">
                                <h3><?= date('d', strtotime($booking['date'])) ?></h3>
                                <small>Tháng <?= date('m/Y', strtotime($booking['date'])) ?></small>
                            </div>
                        </div>

                        <!-- Court Info -->
                        <div class="col-lg-5 col-md-5 mb-3 mb-md-0">
                            <div class="court-info">
                                <h5>
                                    <i class="fas fa-volleyball-ball me-2" style="color: #667eea;"></i>
                                    <?= htmlspecialchars($booking['court_name']) ?>
                                </h5>
                                <p>
                                    <i class="far fa-clock"></i>
                                    <span>
                                        <?= date('H:i', strtotime($booking['time_start'])) ?> -
                                        <?= date('H:i', strtotime($booking['time_end'])) ?>
                                    </span>
                                </p>
                                <p>
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span><?= htmlspecialchars($booking['court_location'] ?? 'Chưa có địa chỉ') ?></span>
                                </p>
                                <?php if (!empty($booking['notes'])): ?>
                                    <p>
                                        <i class="fas fa-sticky-note"></i>
                                        <small class="text-muted"><?= htmlspecialchars($booking['notes']) ?></small>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Price & Status -->
                        <div class="col-lg-2 col-md-4 mb-3 mb-md-0 text-center">
                            <div class="price-badge">
                                <h4><?= number_format($booking['total_amount']) ?>đ</h4>
                            </div>
                            <span class="status-badge <?= $statusClass[$booking['status']] ?>">
                                <?= $statusText[$booking['status']] ?>
                            </span>
                        </div>

                        <!-- Actions -->
                        <div class="col-lg-3 col-md-12">
                            <div class="action-buttons d-grid gap-2">
                                <a href="index.php?page=booking-detail&id=<?= $booking['id'] ?>"
                                    class="btn btn-outline-primary"
                                    role="button">
                                    <i class="fas fa-eye"></i>
                                    <span>Chi tiết</span>
                                </a>
                                <?php if ($booking['status'] === 'PENDING'): ?>
                                    <button type="button"
                                        class="btn btn-outline-danger"
                                        onclick="cancelBooking(<?= $booking['id'] ?>)">
                                        <i class="fas fa-times"></i>
                                        <span>Hủy đặt sân</span>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<?php
        endforeach;
    endif;
}
?>

<!-- Cancel Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-white">
                    <i class="fas fa-exclamation-triangle me-2"></i>Xác nhận hủy đặt sân
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="index.php?page=user-bookings-cancel">
                <div class="modal-body">
                    <input type="hidden" name="booking_id" id="cancelBookingId">

                    <div class="alert alert-warning border-0" style="background: rgba(255, 193, 7, 0.1); border-left: 4px solid #ffc107 !important;">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Lưu ý:</strong> Việc hủy đặt sân có thể ảnh hưởng đến lịch trình của bạn.
                    </div>

                    <p class="mb-3 fw-bold">Bạn có chắc chắn muốn hủy đặt sân này?</p>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-comment-dots me-2"></i>Lý do hủy (tùy chọn)
                        </label>
                        <textarea name="cancel_reason" class="form-control" rows="4"
                            placeholder="Vui lòng cho chúng tôi biết lý do bạn hủy đặt sân..."
                            style="border-radius: 12px; border: 2px solid #e0e0e0;"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 12px;">
                        <i class="fas fa-arrow-left me-2"></i>Quay lại
                    </button>
                    <button type="submit" class="btn btn-danger" style="border-radius: 12px;">
                        <i class="fas fa-check me-2"></i>Xác nhận hủy
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function cancelBooking(bookingId) {
        document.getElementById('cancelBookingId').value = bookingId;
        const modal = new bootstrap.Modal(document.getElementById('cancelModal'));
        modal.show();
    }

    // Add smooth scroll animation
    document.addEventListener('DOMContentLoaded', function() {
        // Animate cards on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.booking-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });

        // Tab switching animation
        document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tab => {
            tab.addEventListener('shown.bs.tab', function() {
                const cards = document.querySelectorAll('.tab-pane.active .booking-card');
                cards.forEach((card, index) => {
                    setTimeout(() => {
                        card.style.animation = `fadeInUp 0.6s ease ${index * 0.1}s forwards`;
                    }, 0);
                });
            });
        });

        // Fix button click issue - Ensure buttons are always clickable
        document.querySelectorAll('.action-buttons .btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation(); // Prevent event bubbling
            });
        });

        // Prevent card hover from interfering with buttons
        document.querySelectorAll('.booking-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                const buttons = this.querySelectorAll('.action-buttons .btn');
                buttons.forEach(btn => {
                    btn.style.pointerEvents = 'auto';
                    btn.style.zIndex = '1000';
                });
            });
        });
    });

    // Add loading effect when submitting form
    document.querySelector('#cancelModal form')?.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.innerHTML = '<span class="loading-spinner me-2"></span>Đang xử lý...';
            submitBtn.disabled = true;
        }
    });

    // Add ripple effect to buttons
    document.querySelectorAll('.btn').forEach(button => {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;

            ripple.style.cssText = `
            position: absolute;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            transform: scale(0);
            animation: ripple 0.6s ease-out;
            pointer-events: none;
        `;

            this.appendChild(ripple);

            setTimeout(() => ripple.remove(), 600);
        });
    });

    // Add ripple animation
    const style = document.createElement('style');
    style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    .btn {
        position: relative;
        overflow: hidden;
    }
`;
    document.head.appendChild(style);

    // Auto-hide success messages
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert-success, .alert-info');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);

    // Smooth scroll to top when changing tabs
    document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tab => {
        tab.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    });

    // Add loading state for navigation
    document.querySelectorAll('a.btn-outline-primary').forEach(link => {
        link.addEventListener('click', function(e) {
            if (!this.classList.contains('loading')) {
                this.classList.add('loading');
                const originalHTML = this.innerHTML;
                this.innerHTML = '<span class="loading-spinner me-2"></span>Đang tải...';

                // Reset after 3 seconds if page doesn't load
                setTimeout(() => {
                    this.classList.remove('loading');
                    this.innerHTML = originalHTML;
                }, 3000);
            }
        });
    });

    // Keyboard navigation support
    document.addEventListener('keydown', function(e) {
        // ESC to close modal
        if (e.key === 'Escape') {
            const modal = bootstrap.Modal.getInstance(document.getElementById('cancelModal'));
            if (modal) {
                modal.hide();
            }
        }
    });

    // Add focus trap in modal
    const cancelModal = document.getElementById('cancelModal');
    if (cancelModal) {
        cancelModal.addEventListener('shown.bs.modal', function() {
            const focusableElements = this.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
            const firstElement = focusableElements[0];
            const lastElement = focusableElements[focusableElements.length - 1];

            firstElement.focus();

            this.addEventListener('keydown', function(e) {
                if (e.key === 'Tab') {
                    if (e.shiftKey) {
                        if (document.activeElement === firstElement) {
                            e.preventDefault();
                            lastElement.focus();
                        }
                    } else {
                        if (document.activeElement === lastElement) {
                            e.preventDefault();
                            firstElement.focus();
                        }
                    }
                }
            });
        });
    }

    // Performance optimization - Lazy load images if any
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        document.querySelectorAll('img.lazy').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // Add print functionality
    window.addEventListener('beforeprint', () => {
        document.querySelectorAll('.btn, .nav-tabs').forEach(el => {
            el.style.display = 'none';
        });
    });

    window.addEventListener('afterprint', () => {
        document.querySelectorAll('.btn, .nav-tabs').forEach(el => {
            el.style.display = '';
        });
    });

    console.log('✅ Booking History page loaded successfully!');
</script>


<?php include 'views/layouts/customer_footer.php'; ?>