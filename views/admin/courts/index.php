<?php include 'views/layouts/admin_header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-basketball-ball me-2"></i>Quản lý sân</h2>
        <a href="index.php?page=admin-courts-create" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Thêm sân mới
        </a>
    </div>

    <?php displayFlashMessage(); ?>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="searchInput"
                            placeholder="Tìm kiếm sân theo tên, vị trí..."
                            onkeyup="searchTable('searchInput', 'courtsTable')">
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <span class="text-muted">
                        Tổng số: <strong><?= count($courts) ?></strong> sân
                    </span>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="courtsTable">
                    <thead class="table-light">
                        <tr>
                            <th width="80">ID</th>
                            <th width="100">Ảnh</th>
                            <th>Tên sân</th>
                            <th>Vị trí</th>
                            <th width="120">Trạng thái</th>
                            <th width="150">Ngày tạo</th>
                            <th width="250" class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($courts)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                    <p class="mb-0">Chưa có sân nào</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($courts as $court): ?>
                                <tr>
                                    <td><strong>#<?= $court['id'] ?></strong></td>
                                    
                                    <!-- ✅ HIỂN THỊ ẢNH ĐẠI DIỆN -->
                                    <td>
                                        <?php 
                                        $primaryImage = $court['primary_image'] ?? 'https://via.placeholder.com/100x100?text=No+Image';
                                        ?>
                                        <img src="<?= htmlspecialchars($primaryImage) ?>" 
                                             alt="<?= htmlspecialchars($court['name']) ?>"
                                             class="img-thumbnail"
                                             style="width: 60px; height: 60px; object-fit: cover; cursor: pointer;"
                                             onclick="showImageModal('<?= htmlspecialchars($primaryImage) ?>', '<?= htmlspecialchars($court['name']) ?>')">
                                    </td>
                                    
                                    <td>
                                        <i class="fas fa-basketball-ball text-primary me-2"></i>
                                        <strong><?= htmlspecialchars($court['name']) ?></strong>
                                        
                                        <!-- ✅ Hiển thị số lượng ảnh -->
                                        <?php if (isset($court['image_count']) && $court['image_count'] > 0): ?>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-images me-1"></i>
                                                <?= $court['image_count'] ?> ảnh
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <td>
                                        <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                        <?= htmlspecialchars($court['location']) ?>
                                    </td>
                                    
                                    <td>
                                        <?php
                                        $statusClass = [
                                            'ACTIVE' => 'success',
                                            'INACTIVE' => 'secondary',
                                            'MAINTENANCE' => 'warning'
                                        ];
                                        $statusText = [
                                            'ACTIVE' => 'Hoạt động',
                                            'INACTIVE' => 'Không hoạt động',
                                            'MAINTENANCE' => 'Bảo trì'
                                        ];
                                        ?>
                                        <span class="badge bg-<?= $statusClass[$court['status']] ?>">
                                            <?= $statusText[$court['status']] ?>
                                        </span>
                                    </td>
                                    
                                    <td>
                                        <small class="text-muted">
                                            <i class="far fa-calendar me-1"></i>
                                            <?= date('d/m/Y', strtotime($court['created_at'])) ?>
                                        </small>
                                    </td>
                                    
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <!-- ✅ NÚT XEM CHI TIẾT -->
                                            <a href="index.php?page=admin-courts-detail&id=<?= $court['id'] ?>"
                                                class="btn btn-info" 
                                                title="Chi tiết"
                                                data-bs-toggle="tooltip">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <!-- ✅ NÚT QUẢN LÝ ẢNH (MỚI) -->
                                            <a href="index.php?page=admin-courts-images&id=<?= $court['id'] ?>"
                                                class="btn btn-primary" 
                                                title="Quản lý ảnh"
                                                data-bs-toggle="tooltip">
                                                <i class="fas fa-images"></i>
                                            </a>
                                            
                                            <!-- ✅ NÚT QUẢN LÝ GIÁ -->
                                            <a href="index.php?page=admin-courts-pricing&id=<?= $court['id'] ?>"
                                                class="btn btn-success" 
                                                title="Giá sân"
                                                data-bs-toggle="tooltip">
                                                <i class="fas fa-dollar-sign"></i>
                                            </a>
                                            
                                            <!-- ✅ NÚT SỬA -->
                                            <a href="index.php?page=admin-courts-edit&id=<?= $court['id'] ?>"
                                                class="btn btn-warning" 
                                                title="Sửa"
                                                data-bs-toggle="tooltip">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            <!-- ✅ NÚT XÓA -->
                                            <a href="index.php?page=admin-courts-delete&id=<?= $court['id'] ?>"
                                                class="btn btn-danger" 
                                                title="Xóa"
                                                data-bs-toggle="tooltip"
                                                onclick="return confirmDelete('Bạn có chắc chắn muốn xóa sân này? Tất cả ảnh và giá sẽ bị xóa!')">
                                                <i class="fas fa-trash"></i>
                                            </a>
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

<!-- ✅ MODAL XEM ẢNH NHANH -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalTitle">Ảnh sân</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="imageModalImg" src="" alt="" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<script>
// ✅ Hàm tìm kiếm
function searchTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const filter = input.value.toLowerCase();
    const table = document.getElementById(tableId);
    const rows = table.getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        let found = false;

        for (let j = 0; j < cells.length; j++) {
            if (cells[j].textContent.toLowerCase().indexOf(filter) > -1) {
                found = true;
                break;
            }
        }

        rows[i].style.display = found ? '' : 'none';
    }
}

// ✅ Hàm xác nhận xóa
function confirmDelete(message) {
    return confirm(message);
}

// ✅ Hàm hiển thị ảnh trong modal
function showImageModal(imageUrl, title) {
    document.getElementById('imageModalImg').src = imageUrl;
    document.getElementById('imageModalTitle').textContent = title;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}

// ✅ Khởi tạo tooltips
document.addEventListener('DOMContentLoaded', function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

<style>
/* ✅ Style cho ảnh thumbnail */
.img-thumbnail {
    transition: transform 0.2s;
}

.img-thumbnail:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

/* ✅ Style cho nút action */
.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

/* ✅ Style cho badge */
.badge {
    font-weight: 500;
    padding: 0.35em 0.65em;
}

/* ✅ Responsive table */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .btn-group-sm .btn {
        padding: 0.2rem 0.4rem;
        font-size: 0.75rem;
    }
}
</style>

<?php include 'views/layouts/admin_footer.php'; ?>
