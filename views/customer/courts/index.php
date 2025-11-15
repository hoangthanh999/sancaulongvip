<?php include 'views/layouts/customer_header.php';

function buildPaginationUrl($page)
{
    $params = $_GET;
    $params['p'] = $page;
    return 'index.php?' . http_build_query($params);
}
?>

<style>
    /* ===== HIỂN THỊ ẢNH CLOUDINARY ===== */
    .court-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
        display: block;
    }

    .court-card:hover .court-image {
        transform: scale(1.1);
    }

    .court-image-wrapper {
        position: relative;
        height: 250px;
        overflow: hidden;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    /* ✅ LOADING EFFECT */
    .court-image[loading="lazy"] {
        animation: shimmer 1.5s infinite;
    }

    @keyframes shimmer {
        0% {
            opacity: 0.6;
        }

        50% {
            opacity: 1;
        }

        100% {
            opacity: 0.6;
        }
    }

    /* ✅ FALLBACK ICON (GIỮ NGUYÊN) */
    .court-image-bg {
        height: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        transition: transform 0.5s ease;
    }

    .court-card:hover .court-image-bg {
        transform: scale(1.1);
    }

    .court-image-bg::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        animation: rotate 15s linear infinite;
    }

    @keyframes rotate {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    .court-image-icon {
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
            transform: translateY(-20px);
        }
    }

    /* ✅ OVERLAY KHI HOVER */
    .court-image-wrapper::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.5) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: none;
    }

    .court-card:hover .court-image-wrapper::after {
        opacity: 1;
    }

    /* ✅ ICON XEM ẢNH KHI HOVER */
    .court-image-wrapper::before {
        content: '\f06e';
        /* FontAwesome eye icon */
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 40px;
        color: white;
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 10;
        pointer-events: none;
    }

    .court-card:hover .court-image-wrapper::before {
        opacity: 1;
    }

    .court-image-icon i {
        font-size: 80px;
        color: rgba(255, 255, 255, 0.3);
        filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.2));
    }

    .courts-wrapper {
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

    .page-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 25px;
        padding: 40px;
        margin-bottom: 30px;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
        animation: slideDown 0.6s ease;
        position: relative;
        overflow: hidden;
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

    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(102, 126, 234, 0.1) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    .page-header h2 {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 800;
        font-size: 2.5rem;
        margin-bottom: 10px;
        position: relative;
        z-index: 1;
    }

    .page-header p {
        color: #666;
        font-size: 1.1rem;
        position: relative;
        z-index: 1;
    }

    .page-header i {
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

    .filter-card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        border-radius: 25px;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
        padding: 30px;
        margin-bottom: 30px;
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

    .filter-card .form-label {
        font-weight: 700;
        color: #667eea;
        margin-bottom: 10px;
    }

    .filter-card .form-control,
    .filter-card .form-select {
        border: 2px solid #e0e0e0;
        border-radius: 15px;
        padding: 12px 20px;
        transition: all 0.3s ease;
    }

    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        transform: translateY(-2px);
    }

    .btn-filter {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 15px;
        font-weight: 700;
        transition: all 0.4s ease;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }

    .btn-filter:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(102, 126, 234, 0.5);
        color: white;
    }

    .court-card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        border-radius: 25px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        height: 100%;
        animation: cardAppear 0.6s ease;
    }

    @keyframes cardAppear {
        from {
            opacity: 0;
            transform: scale(0.9);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .court-card:hover {
        transform: translateY(-15px) scale(1.02);
        box-shadow: 0 25px 70px rgba(102, 126, 234, 0.3);
    }

    .court-image-wrapper {
        position: relative;
        height: 250px;
        overflow: hidden;
    }

    .court-image-bg {
        height: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        transition: transform 0.5s ease;
    }

    .court-card:hover .court-image-bg {
        transform: scale(1.1);
    }

    .court-image-bg::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        animation: rotate 15s linear infinite;
    }

    .court-image-icon {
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
            transform: translateY(-20px);
        }
    }

    .court-image-icon i {
        font-size: 80px;
        color: rgba(255, 255, 255, 0.3);
        filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.2));
    }

    .status-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 8px 20px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.85rem;
        z-index: 2;
        animation: pulse 2s infinite;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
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

    .badge-active {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
    }

    .badge-maintenance {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }

    .badge-inactive {
        background: linear-gradient(135deg, #a8a8a8 0%, #6c757d 100%);
        color: white;
    }

    .court-card .card-body {
        padding: 25px;
    }

    .court-title {
        font-weight: 800;
        font-size: 1.3rem;
        color: #2c3e50;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }

    .court-card:hover .court-title {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .court-location {
        color: #666;
        font-size: 0.95rem;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .court-card:hover .court-location {
        transform: translateX(5px);
        color: #667eea;
    }

    .pricing-section {
        background: linear-gradient(135deg, rgba(67, 233, 123, 0.1) 0%, rgba(56, 249, 215, 0.1) 100%);
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 20px;
        border: 2px dashed rgba(67, 233, 123, 0.3);
        transition: all 0.3s ease;
    }

    .court-card:hover .pricing-section {
        border-color: rgba(67, 233, 123, 0.6);
        transform: scale(1.02);
    }

    .price-label {
        color: #666;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .price-amount {
        font-size: 1.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        line-height: 1;
    }

    .price-unit {
        color: #999;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .features-list {
        margin-bottom: 20px;
    }

    .feature-item {
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 8px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
    }

    .court-card:hover .feature-item {
        transform: translateX(5px);
    }

    .btn-view-court {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 14px 30px;
        border-radius: 15px;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.4s ease;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        width: 100%;
    }

    .btn-view-court:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(102, 126, 234, 0.5);
        color: white;
    }

    .btn-disabled {
        background: linear-gradient(135deg, #a8a8a8 0%, #6c757d 100%);
        cursor: not-allowed;
        opacity: 0.6;
    }

    .empty-state {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 25px;
        padding: 60px 40px;
        text-align: center;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
    }

    .empty-state i {
        font-size: 80px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 20px;
    }

    .page-item.disabled .page-link {
        cursor: not-allowed;
        opacity: 0.5;
    }

    .pagination-wrapper {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 20px;
        margin-top: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .page-link {
        border: none;
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        font-weight: 600;
        margin: 0 5px;
        border-radius: 12px;
        padding: 10px 18px;
        transition: all 0.3s ease;
    }

    .page-link:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }

    .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    }

    @media (max-width: 768px) {
        .page-header h2 {
            font-size: 1.8rem;
        }

        .court-image-wrapper {
            height: 200px;
        }

        .court-image-icon i {
            font-size: 60px;
        }
    }
</style>

<div class="courts-wrapper">
    <div class="container">
        <div class="page-header">
            <h2><i class="fas fa-volleyball-ball me-2"></i>Danh sách sân cầu lông</h2>
            <p class="mb-0">Chọn sân phù hợp và đặt lịch ngay hôm nay</p>
        </div>

        <div class="filter-card">
            <form method="GET" action="index.php">
                <input type="hidden" name="page" value="user-courts">
                <div class="row g-4">
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="fas fa-search me-2"></i>Tìm kiếm
                        </label>
                        <input type="text" name="search" class="form-control"
                            placeholder="Tên sân, vị trí..."
                            value="<?= $_GET['search'] ?? '' ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">
                            <i class="fas fa-map-marker-alt me-2"></i>Vị trí
                        </label>
                        <select name="location" class="form-select">
                            <option value="">Tất cả</option>
                            <?php foreach ($locations as $loc): ?>
                                <option value="<?= htmlspecialchars($loc) ?>"
                                    <?= ($_GET['location'] ?? '') === $loc ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($loc) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                    </div>
                    <div class="col-md-3">
                        <label class="form-label">
                            <i class="fas fa-dollar-sign me-2"></i>Giá
                        </label>
                        <select name="price_range" class="form-select">
                            <option value="">Tất cả</option>
                            <option value="0-80000" <?= ($_GET['price_range'] ?? '') === '0-80000' ? 'selected' : '' ?>>
                                Dưới 80,000đ
                            </option>
                            <option value="80000-100000" <?= ($_GET['price_range'] ?? '') === '80000-100000' ? 'selected' : '' ?>>
                                80,000đ - 100,000đ
                            </option>
                            <option value="100000-150000" <?= ($_GET['price_range'] ?? '') === '100000-150000' ? 'selected' : '' ?>>
                                100,000đ - 150,000đ
                            </option>
                            <option value="150000-999999999" <?= ($_GET['price_range'] ?? '') === '150000-999999999' ? 'selected' : '' ?>>
                                Trên 150,000đ
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-filter w-100">
                            <i class="fas fa-filter me-2"></i>Lọc
                        </button>
                    </div>
                </div>
            </form>
        </div>



        <?php if (empty($courts)): ?>
            <div class="empty-state">
                <i class="fas fa-search-minus"></i>
                <h5>Không tìm thấy sân phù hợp</h5>
                <p class="mb-0">Vui lòng thử lại với các tiêu chí khác</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($courts as $court): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="court-card">
                            <div class="court-image-wrapper">
                                <?php
                                $primaryImage = $court['primary_image'] ?? 'https://via.placeholder.com/800x600?text=No+Image';
                                ?>

                                <?php if (!empty($court['primary_image'])): ?>
                                    <!-- ✅ HIỂN THỊ ẢNH TỪ CLOUDINARY -->
                                    <img src="<?= htmlspecialchars($primaryImage) ?>"
                                        alt="<?= htmlspecialchars($court['name']) ?>"
                                        class="court-image"
                                        loading="lazy"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                    <!-- ✅ FALLBACK NẾU ẢNH LỖI -->
                                    <div class="court-image-bg" style="display: none;">
                                        <div class="court-image-icon">
                                            <i class="fas fa-volleyball-ball"></i>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <!-- ✅ HIỂN THỊ ICON NẾU KHÔNG CÓ ẢNH -->
                                    <div class="court-image-bg">
                                        <div class="court-image-icon">
                                            <i class="fas fa-volleyball-ball"></i>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php
                                $statusConfig = [
                                    'ACTIVE' => ['class' => 'badge-active', 'text' => '✓ Hoạt động'],
                                    'MAINTENANCE' => ['class' => 'badge-maintenance', 'text' => '⚠ Bảo trì'],
                                    'INACTIVE' => ['class' => 'badge-inactive', 'text' => '✕ Ngưng hoạt động']
                                ];
                                $status = $statusConfig[$court['status']] ?? $statusConfig['INACTIVE'];
                                ?>
                                <span class="status-badge <?= $status['class'] ?>">
                                    <?= $status['text'] ?>
                                </span>
                            </div>


                            <div class="card-body">
                                <h5 class="court-title">
                                    <?= htmlspecialchars($court['name']) ?>
                                </h5>
                                <p class="court-location">
                                    <i class="fas fa-map-marker-alt me-2"></i>
                                    <?= htmlspecialchars($court['location']) ?>
                                </p>

                                <?php if (isset($court['min_price'])): ?>
                                    <div class="pricing-section">
                                        <div class="price-label">Giá từ</div>
                                        <div class="price-amount">
                                            <?= number_format($court['min_price']) ?>đ
                                            <?php if ($court['min_price'] != $court['max_price']): ?>
                                                <span style="font-size:1.2rem;color:#999;">- <?= number_format($court['max_price']) ?>đ</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="price-unit">/ giờ chơi</div>
                                    </div>
                                <?php endif; ?>


                                <div class="features-list">
                                    <div class="feature-item">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        Sân đạt chuẩn thi đấu
                                    </div>
                                    <div class="feature-item">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        Thiết bị hiện đại, chuyên nghiệp
                                    </div>
                                    <div class="feature-item">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        Hỗ trợ đặt sân 24/7
                                    </div>
                                </div>

                                <?php if ($court['status'] === 'ACTIVE'): ?>
                                    <a href="index.php?page=courts-detail&id=<?= $court['id'] ?>"
                                        class="btn btn-view-court">
                                        <i class="fas fa-eye me-2"></i>Xem chi tiết sân
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-view-court btn-disabled" disabled>
                                        <i class="fas fa-ban me-2"></i>Không khả dụng
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
                <div class="pagination-wrapper">
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center mb-0">
                            <!-- Nút Previous -->
                            <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= $currentPage > 1 ? buildPaginationUrl($currentPage - 1) : '#' ?>">
                                    <i class="fas fa-chevron-left me-1"></i>Trước
                                </a>
                            </li>

                            <?php
                            // Hiển thị các số trang
                            $startPage = max(1, $currentPage - 2);
                            $endPage = min($totalPages, $currentPage + 2);

                            // Trang đầu
                            if ($startPage > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?= buildPaginationUrl(1) ?>">1</a>
                                </li>
                                <?php if ($startPage > 2): ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                <?php endif; ?>
                            <?php endif; ?>

                            <!-- Các trang ở giữa -->
                            <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                                <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                                    <a class="page-link" href="<?= buildPaginationUrl($i) ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>

                            <!-- Trang cuối -->
                            <?php if ($endPage < $totalPages): ?>
                                <?php if ($endPage < $totalPages - 1): ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                <?php endif; ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?= buildPaginationUrl($totalPages) ?>"><?= $totalPages ?></a>
                                </li>
                            <?php endif; ?>

                            <!-- Nút Next -->
                            <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= $currentPage < $totalPages ? buildPaginationUrl($currentPage + 1) : '#' ?>">
                                    Sau<i class="fas fa-chevron-right ms-1"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>

                    <!-- Thông tin trang -->
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            Hiển thị <?= min($perPage * ($currentPage - 1) + 1, $totalCourts) ?>
                            - <?= min($perPage * $currentPage, $totalCourts) ?>
                            trong tổng số <?= $totalCourts ?> sân
                        </small>
                    </div>
                </div>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</div>


<?php include 'views/layouts/customer_footer.php'; ?>