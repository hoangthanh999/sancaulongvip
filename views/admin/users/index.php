<?php include 'views/layouts/admin_header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-users me-2"></i>Quản lý người dùng</h2>
        <a href="index.php?page=admin-users-create" class="btn btn-primary">
            <i class="fas fa-user-plus me-2"></i>Thêm người dùng
        </a>
    </div>

    <?php displayFlashMessage(); ?>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Tổng người dùng
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count($users) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-success shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Khách hàng
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count(array_filter($users, fn($u) => $u['role_name'] === 'USER')) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-info shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Nhân viên
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count(array_filter($users, fn($u) => $u['role_name'] === 'STAFF')) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-tie fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-warning shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Quản trị viên
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count(array_filter($users, fn($u) => $u['role_name'] === 'ADMIN')) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-shield fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="searchInput"
                            placeholder="Tìm kiếm người dùng..."
                            onkeyup="searchTable('searchInput', 'usersTable')">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="btn-group float-end">
                        <button class="btn btn-outline-secondary active" onclick="filterByRole('all')">
                            Tất cả
                        </button>
                        <button class="btn btn-outline-success" onclick="filterByRole('USER')">
                            Khách hàng
                        </button>
                        <button class="btn btn-outline-info" onclick="filterByRole('STAFF')">
                            Nhân viên
                        </button>
                        <button class="btn btn-outline-warning" onclick="filterByRole('ADMIN')">
                            Admin
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="usersTable">
                    <thead class="table-light">
                        <tr>
                            <th width="80">ID</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th width="120">Vai trò</th>
                            <th width="120">Trạng thái</th>
                            <th width="150">Ngày tạo</th>
                            <th width="200" class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                    Chưa có người dùng nào
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                                <tr data-role="<?= htmlspecialchars($user['role_name']) ?>">
                                    <td><strong>#<?= $user['id'] ?></strong></td>
                                    <td>
                                        <i class="fas fa-user-circle text-primary me-2"></i>
                                        <strong><?= htmlspecialchars($user['name']) ?></strong>
                                    </td>
                                    <td>
                                        <i class="fas fa-envelope text-secondary me-1"></i>
                                        <?= htmlspecialchars($user['email']) ?>
                                    </td>
                                    <td>
                                        <i class="fas fa-phone text-success me-1"></i>
                                        <?= htmlspecialchars($user['phone'] ?? 'N/A') ?>
                                    </td>
                                    <td>
                                        <?php
                                        $roleClass = [
                                            'ADMIN' => 'danger',
                                            'STAFF' => 'info',
                                            'USER' => 'success',
                                            'MANAGER' => 'warning'
                                        ];
                                        $class = $roleClass[$user['role_name']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?= $class ?>">
                                            <?= htmlspecialchars($user['role_name']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        $statusConfig = [
                                            'ACTIVE' => ['class' => 'success', 'text' => 'Hoạt động'],
                                            'BANNED' => ['class' => 'danger', 'text' => 'Bị cấm'],
                                            'INACTIVE' => ['class' => 'secondary', 'text' => 'Không hoạt động'],
                                            'PENDING_VERIFICATION' => ['class' => 'warning', 'text' => 'Chờ xác thực']
                                        ];
                                        $config = $statusConfig[$user['status']] ?? ['class' => 'secondary', 'text' => $user['status']];
                                        ?>
                                        <span class="badge bg-<?= $config['class'] ?>">
                                            <?= $config['text'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <i class="far fa-calendar me-1"></i>
                                            <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="index.php?page=admin-users-detail&id=<?= $user['id'] ?>"
                                                class="btn btn-info" title="Chi tiết">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="index.php?page=admin-users-edit&id=<?= $user['id'] ?>"
                                                class="btn btn-warning" title="Sửa">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if ($user['id'] != getUserId()): ?>
                                                <a href="index.php?page=admin-users-delete&id=<?= $user['id'] ?>"
                                                    class="btn btn-danger" title="Xóa"
                                                    onclick="return confirmDelete('Bạn có chắc chắn muốn xóa người dùng này?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function filterByRole(role) {
        const rows = document.querySelectorAll('#usersTable tbody tr[data-role]');
        const buttons = document.querySelectorAll('.btn-group button');

        // Remove active class from all buttons
        buttons.forEach(btn => btn.classList.remove('active'));

        // Add active class to clicked button
        event.target.classList.add('active');

        // Filter rows
        rows.forEach(row => {
            if (role === 'all' || row.dataset.role === role) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>

<style>
    .border-left-primary {
        border-left: 4px solid #4e73df !important;
    }

    .border-left-success {
        border-left: 4px solid #1cc88a !important;
    }

    .border-left-info {
        border-left: 4px solid #36b9cc !important;
    }

    .border-left-warning {
        border-left: 4px solid #f6c23e !important;
    }

    .btn-group button.active {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }
</style>

<?php include 'views/layouts/admin_footer.php'; ?>