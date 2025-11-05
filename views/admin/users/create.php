<?php include 'views/layouts/admin_header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-user-plus me-2"></i>Thêm người dùng mới</h2>
        <a href="index.php?page=admin-users" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Quay lại
        </a>
    </div>

    <?php displayFlashMessage(); ?>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="index.php?page=admin-users-create&action=store" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-user me-1"></i>
                                    Họ tên <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name" class="form-control"
                                    placeholder="Nhập họ tên" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-envelope me-1"></i>
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" name="email" class="form-control"
                                    placeholder="Nhập email" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-lock me-1"></i>
                                    Mật khẩu <span class="text-danger">*</span>
                                </label>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Nhập mật khẩu" required minlength="6">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-phone me-1"></i>
                                    Số điện thoại
                                </label>
                                <input type="tel" name="phone" class="form-control"
                                    placeholder="Nhập số điện thoại">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-user-tag me-1"></i>
                                    Vai trò <span class="text-danger">*</span>
                                </label>
                                <select name="role_id" class="form-select" required>
                                    <option value="">-- Chọn vai trò --</option>
                                    <option value="1">Admin</option>
                                    <option value="2">Nhân viên</option>
                                    <option value="3" selected>Khách hàng</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-toggle-on me-1"></i>
                                    Trạng thái
                                </label>
                                <select name="status" class="form-select">
                                    <option value="ACTIVE" selected>Hoạt động</option>
                                    <option value="INACTIVE">Khóa</option>
                                </select>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>

                            <strong>Lưu ý:</strong> Mật khẩu phải có ít nhất 6 ký tự.
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Lưu người dùng
                            </button>
                            <a href="index.php?page=admin-users" class="btn btn-secondary">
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