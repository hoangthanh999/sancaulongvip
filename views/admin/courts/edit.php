<?php include 'views/layouts/admin_header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-edit me-2"></i>Sửa thông tin sân</h2>
        <a href="index.php?page=admin-courts" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Quay lại
        </a>
    </div>

    <?php displayFlashMessage(); ?>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="index.php?page=admin-courts-edit&action=update" method="POST">
                        <input type="hidden" name="id" value="<?= $court['id'] ?>">

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-basketball-ball me-1"></i>
                                Tên sân <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" class="form-control"
                                value="<?= htmlspecialchars($court['name']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                Vị trí
                            </label>
                            <input type="text" name="location" class="form-control"
                                value="<?= htmlspecialchars($court['location']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-toggle-on me-1"></i>
                                Trạng thái <span class="text-danger">*</span>
                            </label>
                            <select name="status" class="form-select" required>
                                <option value="ACTIVE" <?= $court['status'] === 'ACTIVE' ? 'selected' : '' ?>>
                                    Hoạt động
                                </option>
                                <option value="INACTIVE" <?= $court['status'] === 'INACTIVE' ? 'selected' : '' ?>>
                                    Không hoạt động
                                </option>
                                <option value="MAINTENANCE" <?= $court['status'] === 'MAINTENANCE' ? 'selected' : '' ?>>
                                    Bảo trì
                                </option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <small class="text-muted">Ngày tạo</small>
                                        <p class="mb-0">
                                            <i class="far fa-calendar me-1"></i>
                                            <?= date('d/m/Y H:i', strtotime($court['created_at'])) ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <small class="text-muted">Cập nhật lần cuối</small>
                                        <p class="mb-0">
                                            <i class="far fa-clock me-1"></i>
                                            <?= date('d/m/Y H:i', strtotime($court['updated_at'])) ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Cập nhật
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