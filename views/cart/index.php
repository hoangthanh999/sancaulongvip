<?php include 'views/layouts/customer_header.php'; ?>

<div class="container py-5">
    <h2 class="mb-4"><i class="fas fa-shopping-cart"></i> Giỏ hàng của bạn</h2>

    <?php if (empty($cart)): ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-5x text-muted mb-3"></i>
            <h4>Giỏ hàng trống</h4>
            <p class="text-muted">Bạn chưa có sản phẩm nào trong giỏ hàng</p>
            <a href="/products" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Tiếp tục mua sắm
            </a>
        </div>
    <?php else: ?>
        <div class="row">
            <!-- Cart Items -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th width="50%">Sản phẩm/Dịch vụ</th>
                                    <th width="15%" class="text-center">Đơn giá</th>
                                    <th width="15%" class="text-center">Số lượng</th>
                                    <th width="15%" class="text-center">Thành tiền</th>
                                    <th width="5%"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart as $key => $item): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="/uploads/<?= $item['type'] == 'PRODUCT' ? 'products' : 'services' ?>/default.jpg"
                                                    alt="<?= $item['name'] ?>"
                                                    class="img-thumbnail me-3"
                                                    style="width: 80px; height: 80px; object-fit: cover;"
                                                    onerror="this.src='/assets/images/no-image.jpg'">
                                                <div>
                                                    <h6 class="mb-1"><?= $item['name'] ?></h6>
                                                    <small class="text-muted">
                                                        <?= $item['type'] == 'PRODUCT' ? 'Sản phẩm' : 'Dịch vụ' ?>
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center align-middle">
                                            <span class="text-danger fw-bold">
                                                <?= number_format($item['price'], 0, ',', '.') ?>đ
                                            </span>
                                        </td>
                                        <td class="text-center align-middle">
                                            <div class="input-group input-group-sm" style="width: 120px; margin: 0 auto;">
                                                <button class="btn btn-outline-secondary"
                                                    type="button"
                                                    onclick="updateQuantity('<?= $key ?>', <?= $item['quantity'] - 1 ?>)">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="number"
                                                    class="form-control text-center"
                                                    value="<?= $item['quantity'] ?>"
                                                    min="1"
                                                    id="qty_<?= $key ?>"
                                                    onchange="updateQuantity('<?= $key ?>', this.value)">
                                                <button class="btn btn-outline-secondary"
                                                    type="button"
                                                    onclick="updateQuantity('<?= $key ?>', <?= $item['quantity'] + 1 ?>)">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td class="text-center align-middle">
                                            <span class="text-danger fw-bold">
                                                <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>đ
                                            </span>
                                        </td>
                                        <td class="text-center align-middle">
                                            <button class="btn btn-sm btn-outline-danger"
                                                onclick="removeFromCart('<?= $key ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Continue Shopping -->
                <div class="mt-3">
                    <a href="/products" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left"></i> Tiếp tục mua sắm
                    </a>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-md-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Thông tin đơn hàng</h5>
                    </div>
                    <div class="card-body">
                        <!-- Promotion Code -->
                        <div class="mb-3">
                            <label class="form-label">Mã khuyến mãi:</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="promotionCode" placeholder="Nhập mã">
                                <button class="btn btn-outline-secondary" type="button" onclick="applyPromotion()">
                                    Áp dụng
                                </button>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-tags"></i>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#promotionModal">
                                    Xem mã khuyến mãi
                                </a>
                            </small>
                        </div>

                        <hr>

                        <!-- Price Summary -->
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tạm tính:</span>
                            <span class="fw-bold"><?= number_format($total, 0, ',', '.') ?>đ</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2" id="discountRow" style="display: none !important;">
                            <span class="text-success">Giảm giá:</span>
                            <span class="text-success fw-bold" id="discountAmount">0đ</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Phí vận chuyển:</span>
                            <span class="text-muted">
                                <?= $total >= 1000000 ? '<span class="text-success">Miễn phí</span>' : '30,000đ' ?>
                            </span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="fs-5">Tổng cộng:</span>
                            <span class="text-danger fw-bold fs-4" id="totalAmount">
                                <?= number_format($total + ($total >= 1000000 ? 0 : 30000), 0, ',', '.') ?>đ
                            </span>
                        </div>

                        <!-- Checkout Button -->
                        <div class="d-grid">
                            <a href="/cart/checkout" class="btn btn-primary btn-lg">
                                <i class="fas fa-credit-card"></i> Thanh toán
                            </a>
                        </div>

                        <!-- Payment Methods -->
                        <div class="mt-3 text-center">
                            <small class="text-muted">Chúng tôi chấp nhận:</small>
                            <div class="mt-2">
                                <i class="fab fa-cc-visa fa-2x text-primary me-2"></i>
                                <i class="fab fa-cc-mastercard fa-2x text-warning me-2"></i>
                                <img src="/assets/images/momo.png" alt="MoMo" style="height: 30px;" class="me-2">
                                <img src="/assets/images/vnpay.png" alt="VNPay" style="height: 30px;">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Trust Badges -->
                <div class="card mt-3">
                    <div class="card-body">
                        <div class="row text-center g-3">
                            <div class="col-6">
                                <i class="fas fa-shield-alt text-success fa-2x"></i>
                                <p class="small mb-0 mt-2">Thanh toán an toàn</p>
                            </div>
                            <div class="col-6">
                                <i class="fas fa-shipping-fast text-primary fa-2x"></i>
                                <p class="small mb-0 mt-2">Giao hàng nhanh</p>
                            </div>
                            <div class="col-6">
                                <i class="fas fa-undo text-warning fa-2x"></i>
                                <p class="small mb-0 mt-2">Đổi trả dễ dàng</p>
                            </div>
                            <div class="col-6">
                                <i class="fas fa-headset text-info fa-2x"></i>
                                <p class="small mb-0 mt-2">Hỗ trợ 24/7</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Promotion Modal -->
<div class="modal fade" id="promotionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-tags"></i> Mã khuyến mãi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="list-group">
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">KHAIGIANG2025</h6>
                                <p class="mb-0 small text-muted">Giảm 20% cho khách hàng mới</p>
                            </div>
                            <button class="btn btn-sm btn-outline-primary" onclick="copyCode('KHAIGIANG2025')">
                                Sao chép
                            </button>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">FREESHIP100K</h6>
                                <p class="mb-0 small text-muted">Miễn phí ship đơn từ 1 triệu</p>
                            </div>
                            <button class="btn btn-sm btn-outline-primary" onclick="copyCode('FREESHIP100K')">
                                Sao chép
                            </button>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">MEMBER_DISCOUNT</h6>
                                <p class="mb-0 small text-muted">Giảm 10% cho thành viên Silver+</p>
                            </div>
                            <button class="btn btn-sm btn-outline-primary" onclick="copyCode('MEMBER_DISCOUNT')">
                                Sao chép
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateQuantity(itemKey, quantity) {
        if (quantity < 1) {

            if (confirm('Bạn có muốn xóa sản phẩm này khỏi giỏ hàng?')) {
                removeFromCart(itemKey);
            }
            return;
        }

        fetch('/cart/update', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `item_key=${itemKey}&quantity=${quantity}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message);
                }
            });
    }

    function removeFromCart(itemKey) {
        if (!confirm('Bạn có chắc muốn xóa sản phẩm này?')) return;

        fetch('/cart/remove', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `item_key=${itemKey}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message);
                }
            });
    }

    function applyPromotion() {
        let code = document.getElementById('promotionCode').value;
        if (!code) {
            alert('Vui lòng nhập mã khuyến mãi');
            return;
        }

        // Gọi API áp dụng mã
        alert('Tính năng đang phát triển');
    }

    function copyCode(code) {
        navigator.clipboard.writeText(code);
        document.getElementById('promotionCode').value = code;
        alert('Đã sao chép mã: ' + code);
    }
</script>
<?php include 'views/layouts/customer_footer.php'; ?>