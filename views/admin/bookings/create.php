<?php include 'views/layouts/admin_header.php'; ?>

<style>
    :root {
        --primary: #4f46e5;
        --primary-dark: #4338ca;
        --success: #10b981;
        --danger: #ef4444;
        --warning: #f59e0b;
        --info: #3b82f6;
        --dark: #1f2937;
        --light: #f9fafb;
        --border: #e5e7eb;
    }

    .booking-create-container {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 2rem 0;
    }

    .booking-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        overflow: hidden;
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

    .card-header-custom {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 2rem;
        position: relative;
        overflow: hidden;
    }

    .card-header-custom::before {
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
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    .card-header-custom h2 {
        position: relative;
        z-index: 1;
        margin: 0;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .form-section {
        padding: 2rem;
        border-bottom: 1px solid var(--border);
        animation: fadeIn 0.8s ease;
    }

    .form-section:last-child {
        border-bottom: none;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .section-title i {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }

    .form-label-custom {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label-custom i {
        color: var(--primary);
    }

    .form-control-custom {
        border: 2px solid var(--border);
        border-radius: 12px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        font-size: 1rem;
    }

    .form-control-custom:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.15);
        transform: translateY(-2px);
    }

    .form-select-custom {
        border: 2px solid var(--border);
        border-radius: 12px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%234f46e5' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
    }

    .form-select-custom:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.15);
    }

    .info-box {
        background: linear-gradient(135deg, #e0e7ff 0%, #ddd6fe 100%);
        border-left: 4px solid var(--primary);
        border-radius: 12px;
        padding: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .info-box-title {
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid rgba(79, 70, 229, 0.1);
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #6b7280;
        font-weight: 500;
    }

    .info-value {
        font-weight: 700;
        color: var(--dark);
    }

    /* ✅ Thêm style cho price breakdown */
    .price-breakdown {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border-left: 4px solid var(--warning);
        border-radius: 12px;
        padding: 1rem;
        margin-top: 1rem;
        display: none;
    }

    .price-breakdown.active {
        display: block;
        animation: fadeIn 0.5s ease;
    }

    .price-breakdown-title {
        font-weight: 700;
        color: #92400e;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .price-breakdown-item {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem;
        background: white;
        border-radius: 8px;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .price-breakdown-item:last-child {
        margin-bottom: 0;
    }

    .price-breakdown-time {
        color: #6b7280;
        font-weight: 500;
    }

    .price-breakdown-calc {
        color: var(--dark);
        font-weight: 600;
    }

    .price-display {
        background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        text-align: center;
        font-size: 1.5rem;
        font-weight: 700;
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
        animation: pulse 2s ease infinite;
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

    .badge-custom {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .badge-hours {
        background: linear-gradient(135deg, var(--info), #2563eb);
        color: white;
    }

    .btn-submit-custom {
        background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
        border: none;
        border-radius: 12px;
        padding: 1rem 2rem;
        font-size: 1.1rem;
        font-weight: 600;
        color: white;
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .btn-submit-custom::before {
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

    .btn-submit-custom:hover::before {
        width: 300px;
        height: 300px;
    }

    .btn-submit-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(16, 185, 129, 0.4);
    }

    .btn-cancel-custom {
        background: white;
        border: 2px solid var(--border);
        border-radius: 12px;
        padding: 1rem 2rem;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--dark);
        transition: all 0.3s ease;
    }

    .btn-cancel-custom:hover {
        background: var(--light);
        border-color: var(--dark);
        transform: translateY(-2px);
    }

    .alert-custom {
        border-radius: 12px;
        border: none;
        padding: 1.25rem;
        margin-bottom: 1.5rem;
        animation: fadeIn 0.5s ease;
    }

    .alert-warning-custom {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
        border-left: 4px solid var(--warning);
    }

    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.8);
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

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @media (max-width: 768px) {
        .booking-create-container {
            padding: 1rem 0;
        }

        .form-section {
            padding: 1.5rem;
        }

        .card-header-custom {
            padding: 1.5rem;
        }
    }
</style>

<div class="booking-create-container">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb bg-white rounded-3 p-3 shadow-sm">
                        <li class="breadcrumb-item">
                            <a href="index.php?page=admin-dashboard" class="text-decoration-none">
                                <i class="fas fa-home me-1"></i>Dashboard
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="index.php?page=admin-bookings" class="text-decoration-none">
                                <i class="fas fa-calendar-alt me-1"></i>Đặt sân
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            <i class="fas fa-plus-circle me-1"></i>Tạo mới
                        </li>
                    </ol>
                </nav>

                <?php displayFlashMessage(); ?>

                <!-- Main Card -->
                <div class="booking-card">
                    <!-- Header -->
                    <div class="card-header-custom">
                        <h2>
                            <i class="fas fa-calendar-plus"></i>
                            Tạo đặt sân mới
                        </h2>
                        <p class="mb-0 mt-2 opacity-75">Điền đầy đủ thông tin để tạo booking cho khách hàng</p>
                    </div>

                    <!-- Form -->
                    <form action="index.php?page=admin-bookings-create&action=store" method="POST" id="bookingForm">
                        <input type="hidden" name="total_amount" id="totalAmountInput">
                        <input type="hidden" name="deposit_amount" id="depositAmountInput">
                        <input type="hidden" name="payment_type" id="paymentTypeInput" value="deposit">
                        <input type="hidden" name="payment_method" id="paymentMethodInput" value="cash">
                        <input type="hidden" name="amount_to_pay" id="amountToPayInput">

                        <!-- Section 1: Thông tin khách hàng -->
                        <div class="form-section">
                            <div class="section-title">
                                <i class="fas fa-user"></i>
                                Thông tin khách hàng
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label-custom">
                                        <i class="fas fa-user-circle"></i>
                                        Chọn khách hàng <span class="text-danger">*</span>
                                    </label>
                                    <select name="user_id" id="userSelect" class="form-select form-select-custom" required>
                                        <option value="">-- Chọn khách hàng --</option>
                                        <?php foreach ($users as $user): ?>
                                            <?php if ($user['role_name'] === 'USER'): ?>
                                                <option value="<?= $user['id'] ?>"
                                                    data-name="<?= htmlspecialchars($user['name']) ?>"
                                                    data-phone="<?= htmlspecialchars($user['phone']) ?>"
                                                    data-email="<?= htmlspecialchars($user['email']) ?>">
                                                    <?= htmlspecialchars($user['name']) ?> - <?= htmlspecialchars($user['phone']) ?>
                                                </option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Chọn khách hàng từ danh sách có sẵn
                                    </small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label-custom">
                                        <i class="fas fa-phone"></i>
                                        Số điện thoại
                                    </label>
                                    <input type="text" id="userPhone" class="form-control form-control-custom" readonly placeholder="Tự động hiển thị">
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label-custom">
                                        <i class="fas fa-envelope"></i>
                                        Email
                                    </label>
                                    <input type="email" id="userEmail" class="form-control form-control-custom" readonly placeholder="Tự động hiển thị">
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Thông tin sân -->
                        <div class="form-section">
                            <div class="section-title">
                                <i class="fas fa-basketball-ball"></i>
                                Thông tin sân
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label-custom">
                                        <i class="fas fa-map-marker-alt"></i>
                                        Chọn sân <span class="text-danger">*</span>
                                    </label>
                                    <select name="court_id" id="courtSelect" class="form-select form-select-custom" required>
                                        <option value="">-- Chọn sân --</option>
                                        <?php foreach ($courts as $court): ?>
                                            <?php if ($court['status'] === 'ACTIVE'): ?>
                                                <option value="<?= $court['id'] ?>">
                                                    <?= htmlspecialchars($court['name']) ?> - <?= htmlspecialchars($court['location']) ?>
                                                </option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label-custom">
                                        <i class="fas fa-calendar"></i>
                                        Ngày đặt <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" name="date" id="dateInput" class="form-control form-control-custom"
                                        min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required>
                                </div>
                            </div>

                            <!-- Pricing Info -->
                            <div class="alert alert-warning-custom">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-tag fa-2x me-3"></i>
                                    <div>
                                        <strong>Bảng giá:</strong>
                                        <span id="priceInfo">Vui lòng chọn sân để xem giá</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Thời gian -->
                        <div class="form-section">
                            <div class="section-title">
                                <i class="fas fa-clock"></i>
                                Chọn thời gian
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label-custom">
                                        <i class="far fa-clock"></i>
                                        Giờ bắt đầu <span class="text-danger">*</span>
                                    </label>
                                    <select name="time_start" id="timeStart" class="form-select form-select-custom" required>
                                        <option value="">-- Chọn giờ bắt đầu --</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label-custom">
                                        <i class="far fa-clock"></i>
                                        Giờ kết thúc <span class="text-danger">*</span>
                                    </label>
                                    <select name="time_end" id="timeEnd" class="form-select form-select-custom" required>
                                        <option value="">-- Chọn giờ kết thúc --</option>
                                    </select>
                                </div>
                            </div>

                            <!-- ✅ Price Breakdown (Chi tiết tính giá) -->
                            <div class="price-breakdown" id="priceBreakdown">
                                <div class="price-breakdown-title">
                                    <i class="fas fa-calculator"></i>
                                    Chi tiết tính giá
                                </div>
                                <div id="priceBreakdownContent"></div>
                            </div>
                        </div>

                        <!-- Section 4: Tổng kết & Thanh toán -->
                        <div class="form-section">
                            <div class="section-title">
                                <i class="fas fa-calculator"></i>
                                Tổng kết & Thanh toán
                            </div>

                            <div class="info-box">
                                <div class="info-box-title">
                                    <i class="fas fa-info-circle"></i>
                                    Thông tin booking
                                </div>

                                <div class="info-item">
                                    <span class="info-label">
                                        <i class="far fa-clock me-2"></i>Thời gian chơi:
                                    </span>
                                    <span class="info-value">
                                        <span id="hours" class="badge badge-custom badge-hours">0</span> giờ
                                    </span>
                                </div>

                                <div class="info-item">
                                    <span class="info-label">
                                        <i class="fas fa-money-bill-wave me-2"></i>Tổng tiền:
                                    </span>
                                    <span class="info-value" id="totalDisplay">0đ</span>
                                </div>

                                <div class="info-item">
                                    <span class="info-label">
                                        <i class="fas fa-money-bill-wave me-2"></i>Tiền cọc (20%):
                                    </span>
                                    <span class="info-value" id="depositDisplay">0đ</span>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label-custom">
                                        <i class="fas fa-credit-card"></i>
                                        Phương thức thanh toán
                                    </label>
                                    <select class="form-select form-select-custom" id="paymentMethodSelect" name="payment_method">
                                        <option value="cash" selected>Tiền mặt</option>
                                        <option value="transfer">Chuyển khoản</option>
                                    </select>
                                </div>
                            </div>

                            <div class="price-display">
                                <div class="small opacity-75 mb-1">TỔNG THANH TOÁN (CỌC 20%)</div>
                                <div id="totalPaymentDisplay">0đ</div>
                            </div>
                        </div>

                        <!-- Section 5: Ghi chú -->
                        <div class="form-section">
                            <div class="section-title">
                                <i class="fas fa-sticky-note"></i>
                                Ghi chú
                            </div>

                            <textarea name="notes" class="form-control form-control-custom" rows="4"
                                placeholder="Nhập ghi chú cho booking này (tùy chọn)..."></textarea>
                        </div>

                        <!-- Action Buttons -->
                        <div class="form-section">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-submit-custom w-100">
                                        <i class="fas fa-check-circle me-2"></i>
                                        Tạo đặt sân
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <a href="index.php?page=admin-bookings" class="btn btn-cancel-custom w-100">
                                        <i class="fas fa-times-circle me-2"></i>
                                        Hủy bỏ
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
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

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let courtPricing = [];
    let totalAmount = 0;
    let depositAmount = 0;

    // ✅ Generate time options (6:00 - 23:00, mỗi 15 phút)
    function generateTimeOptions() {
        const timeStart = document.getElementById('timeStart');
        const timeEnd = document.getElementById('timeEnd');

        const hours = [];
        for (let h = 6; h <= 23; h++) {
            const minutes = ['00', '15', '30', '45'];
            minutes.forEach(m => {
                if (h === 23 && m !== '00') return; // Dừng ở 23:00
                const hourStr = h.toString().padStart(2, '0');
                const timeValue = `${hourStr}:${m}:00`;
                const timeLabel = `${hourStr}:${m}`;
                hours.push({
                    value: timeValue,
                    label: timeLabel
                });
            });
        }

        hours.forEach(time => {
            const option1 = document.createElement('option');
            option1.value = time.value;
            option1.textContent = time.label;
            timeStart.appendChild(option1);

            const option2 = document.createElement('option');
            option2.value = time.value;
            option2.textContent = time.label;
            timeEnd.appendChild(option2);
        });
    }

    // ✅ Update user info when selecting
    document.getElementById('userSelect').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        document.getElementById('userPhone').value = selected.dataset.phone || '';
        document.getElementById('userEmail').value = selected.dataset.email || '';
    });

    // ✅ Load pricing from database when selecting court
    // ✅ Load pricing khi thay đổi sân HOẶC ngày
    // ✅ Load pricing khi thay đổi sân HOẶC ngày
    function loadPricing() {
        const courtId = document.getElementById('courtSelect').value;
        const date = document.getElementById('dateInput').value;

        if (!courtId) {
            courtPricing = [];
            document.getElementById('priceInfo').textContent = 'Vui lòng chọn sân để xem giá';
            document.getElementById('priceBreakdown').classList.remove('active');
            resetPriceDisplay(); // ✅ Reset UI
            return;
        }

        if (!date) {
            document.getElementById('priceInfo').textContent = 'Vui lòng chọn ngày để xem giá';
            resetPriceDisplay(); // ✅ Reset UI
            return;
        }

        document.getElementById('priceInfo').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang tải giá...';

        const url = `index.php?page=admin-bookings-get-pricing&court_id=${courtId}&date=${date}`;
        console.log('🔍 Fetching pricing from:', url);

        fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                console.log('📡 Response status:', response.status);
                const contentType = response.headers.get('content-type');

                if (!contentType || !contentType.includes('application/json')) {
                    return response.text().then(text => {
                        console.error('❌ Response is not JSON:', text.substring(0, 500));
                        throw new Error(`Server trả về ${contentType} thay vì JSON`);
                    });
                }

                return response.text();
            })
            .then(text => {
                console.log('📄 Raw response:', text.substring(0, 500));

                const data = JSON.parse(text);
                console.log('✅ Parsed JSON:', data);

                if (data.success && data.pricing && data.pricing.length > 0) {
                    courtPricing = data.pricing.map(p => ({
                        time_start: p.time_start,
                        time_end: p.time_end,
                        price_per_hour: parseFloat(p.price_per_hour)
                    }));

                    console.log('💰 Court pricing loaded:', courtPricing);

                    // ✅ Hiển thị bảng giá
                    const priceText = courtPricing.map(p =>
                        `<span class="badge bg-success me-2">${parseInt(p.price_per_hour).toLocaleString('vi-VN')}đ/giờ (${p.time_start.substring(0,5)}-${p.time_end.substring(0,5)})</span>`
                    ).join('');

                    document.getElementById('priceInfo').innerHTML = priceText;

                    // ✅ TỰ ĐỘNG TÍNH GIÁ SAU KHI LOAD XONG
                    console.log('🔄 Auto-calculating price after loading pricing...');
                    calculatePrice();
                } else {
                    throw new Error(data.message || 'Không tìm thấy giá cho sân này');
                }
            })
            .catch(error => {
                console.error('❌ Fetch error:', error);

                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi tải giá sân!',
                    html: `<p>${error.message}</p><small>Kiểm tra Console (F12) để xem chi tiết</small>`,
                    confirmButtonColor: '#4f46e5'
                });

                courtPricing = [];
                document.getElementById('priceInfo').innerHTML = '<span class="text-danger">❌ Lỗi tải giá</span>';
                resetPriceDisplay();
            });
    }

    // ✅ Hàm reset UI giá
    function resetPriceDisplay() {
        document.getElementById('hours').textContent = '0';
        document.getElementById('totalDisplay').textContent = '0đ';
        document.getElementById('depositDisplay').textContent = '0đ';
        document.getElementById('totalPaymentDisplay').textContent = '0đ';
        document.getElementById('totalAmountInput').value = '';
        document.getElementById('depositAmountInput').value = '';
        document.getElementById('amountToPayInput').value = '';
        document.getElementById('priceBreakdown').classList.remove('active');
    }


    // ✅ Trigger khi thay đổi sân
    document.getElementById('courtSelect').addEventListener('change', loadPricing);

    // ✅ Trigger khi thay đổi ngày
    document.getElementById('dateInput').addEventListener('change', loadPricing);


    // ✅ Calculate price với logic động theo database
    // ✅ Calculate price với logic động theo database
    function calculatePrice() {
        console.log('🧮 calculatePrice() called');
        const startVal = document.getElementById('timeStart').value;
        const endVal = document.getElementById('timeEnd').value;
        const hoursEl = document.getElementById('hours');
        const totalInput = document.getElementById('totalAmountInput');
        const depositInput = document.getElementById('depositAmountInput');
        const totalDisplay = document.getElementById('totalDisplay');
        const depositDisplay = document.getElementById('depositDisplay');
        const totalPaymentDisplay = document.getElementById('totalPaymentDisplay');
        const amountToPayInput = document.getElementById('amountToPayInput');
        const priceBreakdown = document.getElementById('priceBreakdown');
        const priceBreakdownContent = document.getElementById('priceBreakdownContent');

        // ✅ Reset nếu thiếu dữ liệu (KHÔNG HIỆN ALERT)
        if (!startVal || !endVal || courtPricing.length === 0) {
            console.warn('⚠️ Missing data:', {
                startVal,
                endVal,
                pricingLength: courtPricing.length
            });
            resetPriceDisplay();
            return;
        }

        // Chuẩn hóa thời gian
        const normalizeTime = (time) => time.split(':').length === 2 ? `${time}:00` : time;
        const startTime = normalizeTime(startVal);
        const endTime = normalizeTime(endVal);

        const start = new Date(`2000-01-01T${startTime}`);
        const end = new Date(`2000-01-01T${endTime}`);

        // Validate thời gian
        if (end <= start) {
            Swal.fire({
                icon: 'warning',
                title: 'Lưu ý!',
                text: 'Giờ kết thúc phải sau giờ bắt đầu!',
                confirmButtonColor: '#4f46e5'
            });
            document.getElementById('timeEnd').value = '';
            resetPriceDisplay();
            return;
        }

        // Tính tổng giờ
        const totalHours = (end - start) / (1000 * 60 * 60);
        hoursEl.textContent = totalHours.toFixed(2);

        // Tính tiền
        let total = 0;
        let breakdownHTML = '';

        courtPricing.forEach(range => {
            const timeStart = normalizeTime(range.time_start);
            const timeEnd = normalizeTime(range.time_end);
            const rangeStart = new Date(`2000-01-01T${timeStart}`);
            const rangeEnd = new Date(`2000-01-01T${timeEnd}`);

            const overlapStart = start > rangeStart ? start : rangeStart;
            const overlapEnd = end < rangeEnd ? end : rangeEnd;

            if (overlapEnd > overlapStart) {
                const overlapHours = (overlapEnd - overlapStart) / (1000 * 60 * 60);
                const rangeCost = overlapHours * range.price_per_hour;
                total += rangeCost;

                breakdownHTML += `
                <div class="price-breakdown-item">
                  <span class="price-breakdown-time">
                    ${overlapStart.toTimeString().substring(0,5)} - ${overlapEnd.toTimeString().substring(0,5)}
                  </span>
                  <span class="price-breakdown-calc">
                    ${overlapHours.toFixed(2)}h × ${parseInt(range.price_per_hour).toLocaleString('vi-VN')}đ = 
                    <strong>${Math.round(rangeCost).toLocaleString('vi-VN')}đ</strong>
                  </span>
                </div>
            `;
            }
        });

        // Kiểm tra nếu không có khung giờ khớp
        if (!breakdownHTML) {
            Swal.fire({
                icon: 'warning',
                title: 'Không tính được giá!',
                text: 'Thời gian chọn không nằm trong khung giờ có giá.',
                confirmButtonColor: '#4f46e5'
            });
            resetPriceDisplay();
            return;
        }

        // Hiển thị breakdown
        priceBreakdownContent.innerHTML = breakdownHTML;
        priceBreakdown.classList.add('active');

        // Tính tiền cọc (20%)
        totalAmount = Math.round(total);
        depositAmount = Math.round(total * 0.2);

        // Cập nhật UI
        totalInput.value = totalAmount;
        depositInput.value = depositAmount;
        amountToPayInput.value = depositAmount;
        totalDisplay.textContent = totalAmount.toLocaleString('vi-VN') + 'đ';
        depositDisplay.textContent = depositAmount.toLocaleString('vi-VN') + 'đ';
        totalPaymentDisplay.textContent = depositAmount.toLocaleString('vi-VN') + 'đ';

        console.log('✅ Price calculated:', {
            totalAmount,
            depositAmount
        });
    }

    // ✅ Trigger calculate khi thay đổi thời gian
    document.getElementById('timeStart').addEventListener('change', function() {
        console.log('⏰ Time start changed:', this.value);
        calculatePrice();
    });

    document.getElementById('timeEnd').addEventListener('change', function() {
        console.log('⏰ Time end changed:', this.value);
        calculatePrice();
    });


    // ✅ Hàm reset UI giá
    function resetPriceDisplay() {
        document.getElementById('hours').textContent = '0';
        document.getElementById('totalDisplay').textContent = '0đ';
        document.getElementById('depositDisplay').textContent = '0đ';
        document.getElementById('totalPaymentDisplay').textContent = '0đ';
        document.getElementById('totalAmountInput').value = '';
        document.getElementById('depositAmountInput').value = '';
        document.getElementById('amountToPayInput').value = '';
        document.getElementById('priceBreakdown').classList.remove('active');
    }


    // ✅ Trigger calculate khi thay đổi thời gian
    document.getElementById('timeStart').addEventListener('change', calculatePrice);
    document.getElementById('timeEnd').addEventListener('change', calculatePrice);

    // ✅ Update payment method
    document.getElementById('paymentMethodSelect').addEventListener('change', function() {
        document.getElementById('paymentMethodInput').value = this.value;
    });

    // ✅ Form validation and submission
    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const userId = document.getElementById('userSelect').value;
        const courtId = document.getElementById('courtSelect').value;
        const date = document.getElementById('dateInput').value;
        const timeStart = document.getElementById('timeStart').value;
        const timeEnd = document.getElementById('timeEnd').value;
        const totalAmount = document.getElementById('totalAmountInput').value;

        // ✅ Validation
        if (!userId) {
            Swal.fire({
                icon: 'warning',
                title: 'Thiếu thông tin!',
                text: 'Vui lòng chọn khách hàng',
                confirmButtonColor: '#4f46e5'
            });
            return;
        }

        if (!courtId) {
            Swal.fire({
                icon: 'warning',
                title: 'Thiếu thông tin!',
                text: 'Vui lòng chọn sân',
                confirmButtonColor: '#4f46e5'
            });
            return;
        }

        if (!date) {
            Swal.fire({
                icon: 'warning',
                title: 'Thiếu thông tin!',
                text: 'Vui lòng chọn ngày đặt sân',
                confirmButtonColor: '#4f46e5'
            });
            return;
        }

        if (!timeStart || !timeEnd) {
            Swal.fire({
                icon: 'warning',
                title: 'Thiếu thông tin!',
                text: 'Vui lòng chọn giờ bắt đầu và kết thúc',
                confirmButtonColor: '#4f46e5'
            });
            return;
        }

        if (!totalAmount || totalAmount <= 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Thiếu thông tin!',
                text: 'Vui lòng chọn thời gian để tính giá!',
                confirmButtonColor: '#4f46e5'
            });
            return;
        }

        // ✅ Show loading
        const loadingOverlay = document.getElementById('loadingOverlay');
        loadingOverlay.classList.add('active');

        // ✅ Submit form
        setTimeout(() => {
            this.submit();
        }, 500);
    });

    // ✅ Initialize
    document.addEventListener('DOMContentLoaded', function() {
        generateTimeOptions();
    });
</script>

<?php include 'views/layouts/admin_footer.php'; ?>