<?php include 'views/layouts/admin_header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-plus-circle me-2"></i>Thêm sân mới</h2>
        <a href="index.php?page=admin-courts" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Quay lại
        </a>
    </div>

    <?php displayFlashMessage(); ?>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="index.php?page=admin-courts-create&action=store" method="POST">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-basketball-ball me-1"></i>
                                Tên sân <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" class="form-control"
                                placeholder="Ví dụ: Sân 1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                Vị trí
                            </label>
                            <input type="text" name="location" class="form-control"
                                placeholder="Ví dụ: Tầng 1, khu A">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-toggle-on me-1"></i>
                                Trạng thái <span class="text-danger">*</span>
                            </label>
                            <select name="status" class="form-select" required>
                                <option value="ACTIVE">Hoạt động</option>
                                <option value="INACTIVE">Không hoạt động</option>
                                <option value="MAINTENANCE">Bảo trì</option>
                            </select>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Lưu ý:</strong> Sau khi tạo sân, bạn cần thiết lập giá cho sân.
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Lưu sân
                            </button>
                            <a href="index.php?page=admin-courts" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Hủy
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layouts/admin_footer.php'; ?>