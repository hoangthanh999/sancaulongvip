<?php include 'views/layouts/customer_header.php'; ?>

<!-- ✅ THÊM CSS CHO SKELETON LOADING -->
<style>
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    /* ✅ Skeleton Loading cho ảnh */
    .product-image-wrapper {
        position: relative;
        width: 100%;
        padding-top: 100%;
        /* Tỷ lệ 1:1 */
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
        overflow: hidden;
    }

    @keyframes loading {
        0% {
            background-position: 200% 0;
        }

        100% {
            background-position: -200% 0;
        }
    }

    .product-image-wrapper img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .product-image-wrapper img.loaded {
        opacity: 1;
    }

    /* ✅ Placeholder cho ảnh chưa load */
    .product-image-wrapper::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 50px;
        height: 50px;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23ccc"><path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/></svg>') no-repeat center;
        background-size: contain;
        opacity: 0.3;
    }

    /* ✅ Badge position */
    .badge-container {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        padding: 0.5rem;
        z-index: 10;
        pointer-events: none;
    }

    .badge-hot {
        position: absolute;
        top: 0.5rem;
        left: 0.5rem;
    }

    .badge-stock {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
    }
</style>

<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="?page=products">Sản phẩm</a></li>
            <li class="breadcrumb-item active">
                <?= isset($currentCategory['name']) ? htmlspecialchars($currentCategory['name']) : 'Tất cả sản phẩm' ?>
            </li>
        </ol>
    </nav>

    <div class="row">
        <!-- Sidebar Categories -->
        <div class="col-md-3">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-list"></i> Danh mục</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="?page=products" class="list-group-item list-group-item-action <?= !$categoryId ? 'active' : '' ?>">
                        Tất cả sản phẩm
                    </a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="?page=products&category=<?= $cat['id'] ?>"
                            class="list-group-item list-group-item-action <?= $categoryId == $cat['id'] ? 'active' : '' ?>">
                            <?= htmlspecialchars($cat['name']) ?>
                            <span class="badge bg-secondary float-end"><?= $cat['product_count'] ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Best Sellers -->
            <?php if (!empty($bestSellers)): ?>
                <div class="card">
                    <div class="card-header bg-warning">
                        <h5 class="mb-0"><i class="fas fa-fire"></i> Bán chạy nhất</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($bestSellers as $product): ?>
                            <div class="d-flex mb-3">
                                <div style="width: 60px; height: 60px; flex-shrink: 0; position: relative; background: #f0f0f0; border-radius: 4px; overflow: hidden;">
                                    <img src="/uploads/products/<?= $product['slug'] ?>.jpg"
                                        alt="<?= htmlspecialchars($product['name']) ?>"
                                        class="lazy-img"
                                        style="width: 100%; height: 100%; object-fit: cover;"
                                        loading="lazy"
                                        onerror="this.src='/assets/images/no-image.jpg'">
                                </div>
                                <div class="ms-2 flex-grow-1">
                                    <a href="?page=products&id=<?= $product['id'] ?>" class="text-decoration-none">
                                        <small class="d-block text-dark"><?= htmlspecialchars($product['name']) ?></small>
                                    </a>
                                    <div class="text-danger fw-bold small">
                                        <?= number_format($product['price'], 0, ',', '.') ?>đ
                                    </div>
                                    <small class="text-muted">Đã bán: <?= $product['total_sold'] ?? 0 ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Products Grid -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><?= isset($currentCategory['name']) ? htmlspecialchars($currentCategory['name']) : 'Tất cả sản phẩm' ?></h2>
                <div>
                    <select class="form-select" id="sortBy">
                        <option value="newest">Mới nhất</option>
                        <option value="price_asc">Giá: Thấp → Cao</option>
                        <option value="price_desc">Giá: Cao → Thấp</option>
                        <option value="popular">Bán chạy</option>
                    </select>
                </div>
            </div>

            <div class="row g-4">
                <?php foreach ($products as $product): ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="card h-100 product-card">
                            <!-- ✅ Wrapper cho ảnh với skeleton loading -->
                            <div class="product-image-wrapper">
                                <img src="/uploads/products/<?= $product['slug'] ?>.jpg"
                                    alt="<?= htmlspecialchars($product['name']) ?>"
                                    class="lazy-product-img"
                                    loading="lazy"
                                    onerror="this.src='/assets/images/no-image.jpg'; this.classList.add('loaded');">

                                <!-- ✅ Badges -->
                                <div class="badge-container">
                                    <?php if (isset($product['total_sold']) && $product['total_sold'] > 50): ?>
                                        <span class="badge bg-warning badge-hot">
                                            <i class="fas fa-fire"></i> Hot
                                        </span>
                                    <?php endif; ?>

                                    <?php if ($product['stock'] < 5): ?>
                                        <span class="badge bg-danger badge-stock">
                                            Sắp hết
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="card-body">
                                <p class="text-muted small mb-1"><?= htmlspecialchars($product['category_name']) ?></p>
                                <h5 class="card-title">
                                    <a href="?page=products&action=detail&id=<?= $product['id'] ?>" class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($product['name']) ?>
                                    </a>
                                </h5>

                                <p class="card-text text-muted small">
                                    <?= mb_substr($product['description'], 0, 80) ?>...
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="text-danger fw-bold fs-5">
                                            <?= number_format($product['price'], 0, ',', '.') ?>đ
                                        </span>
                                    </div>
                                    <div>
                                        <small class="text-muted">
                                            <i class="fas fa-box"></i> Còn: <?= $product['stock'] ?>
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer bg-white border-top-0">
                                <div class="d-grid gap-2">
                                    <button class="btn btn-primary btn-add-to-cart"
                                        data-product-id="<?= $product['id'] ?>"
                                        data-product-name="<?= htmlspecialchars($product['name']) ?>"
                                        type="button">
                                        <i class="fas fa-shopping-cart"></i> Thêm vào giỏ
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (empty($products)): ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle"></i> Không tìm thấy sản phẩm nào
                </div>
            <?php endif; ?>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <nav class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=products<?= $categoryId ? '&category=' . $categoryId : '' ?>&p=<?= $page - 1 ?>">
                                    <i class="fas fa-chevron-left"></i> Trước
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                <a class="page-link" href="?page=products<?= $categoryId ? '&category=' . $categoryId : '' ?>&p=<?= $i ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=products<?= $categoryId ? '&category=' . $categoryId : '' ?>&p=<?= $page + 1 ?>">
                                    Sau <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ✅ JAVASCRIPT XỬ LÝ LAZY LOADING -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ✅ Xử lý lazy loading cho ảnh sản phẩm
        const productImages = document.querySelectorAll('.lazy-product-img');

        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;

                    // Thêm event listener khi ảnh load xong
                    img.addEventListener('load', function() {
                        this.classList.add('loaded');
                    });

                    // Nếu ảnh đã được cache, trigger load ngay
                    if (img.complete) {
                        img.classList.add('loaded');
                    }

                    observer.unobserve(img);
                }
            });
        }, {
            rootMargin: '50px' // Load trước 50px
        });

        productImages.forEach(img => imageObserver.observe(img));

        // ✅ Xử lý lazy loading cho ảnh sidebar
        const sidebarImages = document.querySelectorAll('.lazy-img');
        sidebarImages.forEach(img => {
            img.addEventListener('load', function() {
                this.style.opacity = '1';
            });

            if (img.complete) {
                img.style.opacity = '1';
            }
        });
    });
</script>

<?php include 'views/layouts/customer_footer.php'; ?>

<script src="/assets/js/products.js"></script>