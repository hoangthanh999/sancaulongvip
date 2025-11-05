<?php include 'views/layouts/customer_header.php'; ?>

<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="?page=home">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="?page=products">Sản phẩm</a></li>
            <li class="breadcrumb-item"><a href="?page=products&category=<?= $product['category_id'] ?>">
                    <?= $product['category_name'] ?>
                </a></li>
            <li class="breadcrumb-item active"><?= $product['name'] ?></li>
        </ol>
    </nav>

    <div class="row">
        <!-- Product Images -->
        <div class="col-md-5">
            <div class="card">
                <?php
                $mainImage = 'uploads/products/' . $product['slug'] . '.jpg';
                $hasImage = file_exists($mainImage);
                ?>

                <?php if ($hasImage): ?>
                    <img src="<?= $mainImage ?>"
                        class="card-img-top"
                        alt="<?= htmlspecialchars($product['name']) ?>"
                        id="mainImage">
                <?php else: ?>
                    <div class="card-img-top d-flex align-items-center justify-content-center bg-light"
                        style="height: 400px;" id="mainImage">
                        <div class="text-center text-muted">
                            <i class="fas fa-image fa-5x mb-3"></i>
                            <p class="mb-0">Không có ảnh</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Thumbnail Gallery -->
            <div class="row g-2 mt-2">
                <?php
                $thumbnails = [];
                for ($i = 1; $i <= 4; $i++) {
                    $thumbPath = 'uploads/products/' . $product['slug'] . ($i > 1 ? "-$i" : '') . '.jpg';
                    if (file_exists($thumbPath)) {
                        $thumbnails[] = $thumbPath;
                    }
                }
                ?>

                <?php if (!empty($thumbnails)): ?>
                    <?php foreach ($thumbnails as $thumb): ?>
                        <div class="col-3">
                            <img src="<?= $thumb ?>"
                                class="img-thumbnail cursor-pointer"
                                onclick="changeImage('<?= $thumb ?>', true)"
                                alt="Thumbnail">
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center text-muted py-3">
                        <small><i class="fas fa-images"></i> Không có ảnh phụ</small>
                    </div>
                <?php endif; ?>
            </div>
        </div>


        <!-- Product Info -->
        <div class="col-md-7">
            <h1 class="mb-3"><?= $product['name'] ?></h1>

            <div class="mb-3">
                <span class="badge bg-primary"><?= $product['category_name'] ?></span>
                <?php if (isset($product['total_sold']) && $product['total_sold'] > 50): ?>
                    <span class="badge bg-warning text-dark">
                        <i class="fas fa-fire"></i> Bán chạy
                    </span>
                <?php endif; ?>
                <?php if ($product['stock'] < 5): ?>
                    <span class="badge bg-danger">Sắp hết hàng</span>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <div class="d-flex align-items-center">
                    <h2 class="text-danger mb-0 me-3">
                        <?= number_format($product['price'], 0, ',', '.') ?>đ
                    </h2>
                    <div class="text-muted">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star-half-alt text-warning"></i>
                        <span class="ms-2">(<?= rand(50, 200) ?> đánh giá)</span>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h5>Mô tả sản phẩm:</h5>
                <p class="text-muted"><?= nl2br($product['description']) ?></p>
            </div>

            <div class="mb-4">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Tình trạng:</strong>
                            <?php if ($product['stock'] > 0): ?>
                                <span class="text-success">Còn hàng (<?= $product['stock'] ?>)</span>
                            <?php else: ?>
                                <span class="text-danger">Hết hàng</span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Đã bán:</strong> <?= isset($product['total_sold']) ? $product['total_sold'] : 0 ?> sản phẩm</p>
                    </div>
                </div>
            </div>

            <!-- Add to Cart Form -->
            <form id="addToCartForm">
                <div class="row mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Số lượng:</label>
                        <div class="input-group">
                            <button class="btn btn-outline-secondary" type="button" onclick="decreaseQty()">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" class="form-control text-center"
                                id="quantity" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>">
                            <button class="btn btn-outline-secondary" type="button" onclick="increaseQty()">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex">
                    <button type="button" class="btn btn-primary btn-lg flex-fill"
                        onclick="addToCart(<?= $product['id'] ?>)"
                        <?= $product['stock'] == 0 ? 'disabled' : '' ?>>
                        <i class="fas fa-shopping-cart"></i> Thêm vào giỏ hàng
                    </button>
                    <button type="button" class="btn btn-success btn-lg flex-fill"
                        <?= $product['stock'] == 0 ? 'disabled' : '' ?>>
                        <i class="fas fa-bolt"></i> Mua ngay
                    </button>
                </div>
            </form>

            <!-- Product Features -->
            <div class="card mt-4">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 col-6 mb-3">
                            <i class="fas fa-shield-alt text-primary fs-2"></i>
                            <p class="mb-0 mt-2"><small>Bảo hành chính hãng</small></p>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <i class="fas fa-shipping-fast text-success fs-2"></i>
                            <p class="mb-0 mt-2"><small>Giao hàng nhanh</small></p>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <i class="fas fa-undo text-warning fs-2"></i>
                            <p class="mb-0 mt-2"><small>Đổi trả 7 ngày</small></p>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <i class="fas fa-headset text-info fs-2"></i>
                            <p class="mb-0 mt-2"><small>Hỗ trợ 24/7</small></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Details Tabs -->
    <div class="row mt-5">
        <div class="col-12">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#description">
                        Mô tả chi tiết
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#specifications">
                        Thông số kỹ thuật
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#reviews">
                        Đánh giá (<?= rand(20, 100) ?>)
                    </a>
                </li>
            </ul>

            <div class="tab-content border border-top-0 p-4">
                <div id="description" class="tab-pane fade show active">
                    <h4>Mô tả chi tiết sản phẩm</h4>
                    <p><?= nl2br($product['description']) ?></p>

                    <h5 class="mt-4">Đặc điểm nổi bật:</h5>
                    <ul>
                        <li>Chất lượng cao, độ bền tốt</li>
                        <li>Thiết kế hiện đại, thời trang</li>
                        <li>Phù hợp cho cả người mới và chuyên nghiệp</li>
                        <li>Bảo hành chính hãng</li>
                    </ul>
                </div>

                <div id="specifications" class="tab-pane fade">
                    <h4>Thông số kỹ thuật</h4>
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <td width="30%"><strong>Thương hiệu</strong></td>
                                <td><?= explode(' ', $product['name'])[0] ?></td>
                            </tr>
                            <tr>
                                <td><strong>Xuất xứ</strong></td>
                                <td>Chính hãng</td>
                            </tr>
                            <tr>
                                <td><strong>Bảo hành</strong></td>
                                <td>6 tháng</td>
                            </tr>
                            <tr>
                                <td><strong>Tình trạng</strong></td>
                                <td>Mới 100%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div id="reviews" class="tab-pane fade">
                    <h4>Đánh giá từ khách hàng</h4>

                    <div class="row mb-4">
                        <div class="col-md-3 text-center">
                            <h1 class="display-4">4.5</h1>
                            <div class="text-warning mb-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <p class="text-muted"><?= rand(50, 200) ?> đánh giá</p>
                        </div>
                        <div class="col-md-9">
                            <div class="mb-2">
                                <span class="me-2">5 <i class="fas fa-star text-warning"></i></span>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-warning" style="width: 70%">70%</div>
                                </div>
                            </div>
                            <div class="mb-2">
                                <span class="me-2">4 <i class="fas fa-star text-warning"></i></span>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-warning" style="width: 20%">20%</div>
                                </div>
                            </div>
                            <div class="mb-2">
                                <span class="me-2">3 <i class="fas fa-star text-warning"></i></span>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-warning" style="width: 7%">7%</div>
                                </div>
                            </div>
                            <div class="mb-2">
                                <span class="me-2">2 <i class="fas fa-star text-warning"></i></span>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-warning" style="width: 2%">2%</div>
                                </div>
                            </div>
                            <div class="mb-2">
                                <span class="me-2">1 <i class="fas fa-star text-warning"></i></span>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-warning" style="width: 1%">1%</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sample Reviews -->
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>Nguyễn Văn A</strong>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                                <small class="text-muted">2 ngày trước</small>
                            </div>
                            <p class="mt-2 mb-0">Sản phẩm rất tốt, chất lượng như mô tả. Giao hàng nhanh, đóng gói cẩn thận. Rất hài lòng!</p>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>Trần Thị B</strong>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                    </div>
                                </div>
                                <small class="text-muted">1 tuần trước</small>
                            </div>
                            <p class="mt-2 mb-0">Sản phẩm tốt, giá hợp lý. Đã mua lần 2 rồi. Shop phục vụ nhiệt tình.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4">Sản phẩm liên quan</h3>
                <div class="row g-4">
                    <?php foreach ($relatedProducts as $related): ?>
                        <div class="col-md-3 col-sm-6">
                            <div class="card h-100">
                                <?php
                                $relatedImage = 'uploads/products/' . $related['slug'] . '.jpg';
                                $hasRelatedImage = file_exists($relatedImage);
                                ?>

                                <?php if ($hasRelatedImage): ?>
                                    <img src="<?= $relatedImage ?>"
                                        class="card-img-top"
                                        alt="<?= htmlspecialchars($related['name']) ?>"
                                        style="height: 200px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="card-img-top d-flex align-items-center justify-content-center bg-light"
                                        style="height: 200px;">
                                        <div class="text-center text-muted">
                                            <i class="fas fa-image fa-3x"></i>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div class="card-body">
                                    <h6 class="card-title">
                                        <a href="?page=products&action=detail&id=<?= $related['id'] ?>"
                                            class="text-decoration-none text-dark">
                                            <?= htmlspecialchars($related['name']) ?>
                                        </a>
                                    </h6>
                                    <p class="text-danger fw-bold mb-0">
                                        <?= number_format($related['price'], 0, ',', '.') ?>đ
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

</div>


<script>
    function changeImage(src, isRealImage = false) {
        const mainImageContainer = document.getElementById('mainImage');

        if (isRealImage) {
            // Nếu là ảnh thật, thay thế bằng <img>
            mainImageContainer.outerHTML = `
            <img src="${src}" 
                 class="card-img-top" 
                 alt="Product Image"
                 id="mainImage">
        `;
        } else {
            // Nếu không có ảnh, giữ nguyên placeholder
            console.log('No image available');
        }
    }

    function increaseQty() {
        let qty = document.getElementById('quantity');
        let max = parseInt(qty.max);
        if (parseInt(qty.value) < max) {
            qty.value = parseInt(qty.value) + 1;
        }
    }

    function decreaseQty() {
        let qty = document.getElementById('quantity');
        if (parseInt(qty.value) > 1) {
            qty.value = parseInt(qty.value) - 1;
        }
    }

    function addToCart(productId) {
        let quantity = document.getElementById('quantity').value;

        const btn = event.target;
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang thêm...';

        fetch('index.php?page=products&action=add-to-cart', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${productId}&quantity=${quantity}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('success', data.message);

                    const cartCount = document.getElementById('cartCount');
                    if (cartCount) {
                        cartCount.textContent = data.cart_count;
                        cartCount.classList.add('animate-bounce');
                        setTimeout(() => cartCount.classList.remove('animate-bounce'), 1000);
                    }

                    btn.innerHTML = '<i class="fas fa-check"></i> Đã thêm';
                    btn.classList.remove('btn-primary');
                    btn.classList.add('btn-success');

                    setTimeout(() => {
                        btn.innerHTML = originalText;
                        btn.classList.remove('btn-success');
                        btn.classList.add('btn-primary');
                        btn.disabled = false;
                    }, 2000);
                } else {
                    showToast('error', data.message);
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('error', 'Có lỗi xảy ra, vui lòng thử lại');
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
    }

    function showToast(type, message) {
        const toast = document.createElement('div');
        toast.className = `toast-notification toast-${type}`;
        toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#28a745' : '#dc3545'};
        color: white;
        padding: 15px 25px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideInRight 0.3s ease;
    `;

        toast.innerHTML = `
        <div class="toast-icon">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        </div>
        <div class="toast-message">${message}</div>
    `;

        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
</script>


<style>
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }

        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }

    .animate-bounce {
        animation: bounce 0.5s ease;
    }

    @keyframes bounce {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.2);
        }
    }

    .cursor-pointer {
        cursor: pointer;
    }

    .img-thumbnail:hover {
        transform: scale(1.05);
        transition: transform 0.3s ease;
    }

    /* ✅ Placeholder cho ảnh không tồn tại */
    .card-img-top.bg-light {
        border: 2px dashed #dee2e6;
    }

    .card-img-top.bg-light i {
        color: #adb5bd;
    }

    /* ✅ Đảm bảo ảnh không bị méo */
    .card-img-top {
        object-fit: cover;
        height: 400px;
    }

    /* ✅ Thumbnail hover effect */
    .img-thumbnail {
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .img-thumbnail:hover {
        border-color: #0d6efd;
        transform: scale(1.05);
    }

    .img-thumbnail.active {
        border-color: #0d6efd;
    }
</style>


<?php include 'views/layouts/customer_footer.php'; ?>