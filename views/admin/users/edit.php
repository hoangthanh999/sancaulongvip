<?php include 'views/layouts/admin_header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-user-edit me-2"></i>Sửa thông tin người dùng</h2>
        <a href="index.php?page=admin-users" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Quay lại
        </a>
    </div>

    <?php displayFlashMessage(); ?>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="index.php?page=admin-users-edit&action=update" method="POST">
                        <input type="hidden" name="id" value="<?= $user['id'] ?? '' ?>">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-user me-1"></i>
                                    Họ tên <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name" class="form-control"
                                    value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-envelope me-1"></i>
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" name="email" class="form-control"
                                    value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-phone me-1"></i>
                                    Số điện thoại
                                </label>
                                <input type="tel" name="phone" class="form-control"
                                    value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    Địa chỉ
                                </label>
                                <input type="text" name="address" class="form-control"
                                    value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                            </div>

                            <!-- ✅ ĐÃ SỬA: Thêm đầy đủ 4 vai trò -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-user-tag me-1"></i>
                                    Vai trò <span class="text-danger">*</span>
                                </label>
                                <select name="role_id" class="form-select" required>
                                    <option value="">-- Chọn vai trò --</option>
                                    <option value="1" <?= ($user['role_id'] ?? 0) == 1 ? 'selected' : '' ?>>
                                        👑 Quản trị viên (ADMIN)
                                    </option>
                                    <option value="2" <?= ($user['role_id'] ?? 0) == 2 ? 'selected' : '' ?>>
                                        📊 Quản lý sân (MANAGER)
                                    </option>
                                    <option value="3" <?= ($user['role_id'] ?? 0) == 3 ? 'selected' : '' ?>>
                                        👔 Nhân viên (STAFF)
                                    </option>
                                    <option value="4" <?= ($user['role_id'] ?? 0) == 4 ? 'selected' : '' ?>>
                                        👤 Người dùng (USER)
                                    </option>
                                </select>
                                <small class="text-muted mt-1 d-block">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Vai trò hiện tại:
                                    <?php
                                    $roleLabels = [
                                        1 => '<span class="badge bg-danger">👑 ADMIN</span>',
                                        2 => '<span class="badge bg-warning text-dark">📊 MANAGER</span>',
                                        3 => '<span class="badge bg-info">👔 STAFF</span>',
                                        4 => '<span class="badge bg-primary">👤 USER</span>'
                                    ];
                                    echo $roleLabels[$user['role_id'] ?? 4] ?? '<span class="badge bg-secondary">Không xác định</span>';
                                    ?>
                                </small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-toggle-on me-1"></i>
                                    Trạng thái
                                </label>
                                <select name="status" class="form-select">
                                    <option value="ACTIVE" <?= ($user['status'] ?? 'ACTIVE') === 'ACTIVE' ? 'selected' : '' ?>>
                                        ✅ Hoạt động
                                    </option>
                                    <option value="INACTIVE" <?= ($user['status'] ?? '') === 'INACTIVE' ? 'selected' : '' ?>>
                                        ⏸️ Tạm ngưng
                                    </option>
                                    <option value="BANNED" <?= ($user['status'] ?? '') === 'BANNED' ? 'selected' : '' ?>>
                                        🔒 Khóa
                                    </option>
                                    <option value="PENDING_VERIFICATION" <?= ($user['status'] ?? '') === 'PENDING_VERIFICATION' ? 'selected' : '' ?>>
                                        ⏳ Chờ xác minh
                                    </option>
                                </select>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3">
                            <i class="fas fa-key me-2"></i>Đổi mật khẩu (để trống nếu không đổi)
                        </h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-lock me-1"></i>
                                    Mật khẩu mới
                                </label>
                                <input type="password" name="new_password" class="form-control"
                                    placeholder="Nhập mật khẩu mới" minlength="6">
                                <small class="text-muted">Tối thiểu 6 ký tự</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-lock me-1"></i>
                                    Xác nhận mật khẩu
                                </label>
                                <input type="password" name="confirm_password" class="form-control"
                                    placeholder="Xác nhận mật khẩu mới">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <small class="text-muted">
                                            <i class="far fa-calendar me-1"></i>
                                            Ngày tạo
                                        </small>
                                        <p class="mb-0 fw-bold">
                                            <?= !empty($user['created_at']) ? date('d/m/Y H:i', strtotime($user['created_at'])) : 'N/A' ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <small class="text-muted">
                                            <i class="far fa-clock me-1"></i>
                                            Cập nhật lần cuối
                                        </small>
                                        <p class="mb-0 fw-bold">
                                            <?= !empty($user['updated_at']) ? date('d/m/Y H:i', strtotime($user['updated_at'])) : 'N/A' ?>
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

<!-- ✅ Script validation -->
<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        const newPassword = document.querySelector('input[name="new_password"]').value;
        const confirmPassword = document.querySelector('input[name="confirm_password"]').value;

        if (newPassword && newPassword !== confirmPassword) {
            e.preventDefault();
            alert('⚠️ Mật khẩu xác nhận không khớp!');
            return false;
        }

        if (newPassword && newPassword.length < 6) {
            e.preventDefault();
            alert('⚠️ Mật khẩu phải có ít nhất 6 ký tự!');
            return false;
        }
    });
</script>

<?php include 'views/layouts/admin_footer.php'; ?>