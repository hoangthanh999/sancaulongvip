<?php
// views/admin/courts/images.php

// ✅ KIỂM TRA ADMIN
requireAdmin();

// ✅ VALIDATE COURT ID
$courtId = $_GET['id'] ?? null;
if (!$courtId || !is_numeric($courtId)) {
    setFlashMessage('danger', '❌ ID sân không hợp lệ!');
    redirect('index.php?page=admin-courts');
    exit;
}

// ✅ LẤY THÔNG TIN SÂN
$court = $this->courtModel->getById($courtId);
if (!$court) {
    setFlashMessage('danger', '❌ Không tìm thấy sân với ID: ' . $courtId);
    redirect('index.php?page=admin-courts');
    exit;
}

// ✅ LẤY DANH SÁCH ẢNH
$images = $this->courtModel->getCourtImages($courtId);

// ✅ PAGE TITLE
$pageTitle = 'Quản lý ảnh: ' . htmlspecialchars($court['name']);
?>

<?php include 'views/layouts/admin_header.php'; ?>

<div class="container-fluid">
    <!-- HEADER & BREADCRUMB -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item">
                        <a href="index.php?page=admin-courts">
                            <i class="fas fa-basketball-ball me-1"></i>Quản lý sân
                        </a>
                    </li>
                    <li class="breadcrumb-item active">Quản lý ảnh</li>
                </ol>
            </nav>
            <h2 class="mb-0">
                <i class="fas fa-images me-2 text-primary"></i>
                Quản lý ảnh: <span class="text-primary"><?= htmlspecialchars($court['name']) ?></span>
            </h2>
        </div>
        <div>
            <a href="index.php?page=admin-courts-detail&id=<?= $court['id'] ?>"
                class="btn btn-outline-secondary me-2">
                <i class="fas fa-info-circle me-1"></i>Chi tiết sân
            </a>
            <a href="index.php?page=admin-courts" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Quay lại
            </a>
        </div>
    </div>

    <?php displayFlashMessage(); ?>

    <div class="row">
        <!-- UPLOAD FORM -->
        <div class="col-lg-4 mb-4">
            <!-- ✅ THÊM ALERT HIỂN THỊ LỖI ĐỘNG Ở ĐÂY -->
            <div id="errorAlert" class="alert alert-danger alert-dismissible fade mb-3" role="alert" style="display: none;">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Lỗi!</strong>
                <div id="errorMessage"></div>
                <button type="button" class="btn-close" onclick="hideError()"></button>
            </div>

            <!-- ✅ THÊM ALERT HIỂN THỊ THÀNH CÔNG ĐỘNG Ở ĐÂY -->
            <div id="successAlert" class="alert alert-success alert-dismissible fade mb-3" role="alert" style="display: none;">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Thành công!</strong>
                <div id="successMessage"></div>
                <button type="button" class="btn-close" onclick="hideSuccess()"></button>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-cloud-upload-alt me-2"></i>Tải ảnh lên
                    </h5>
                </div>
                <div class="card-body">
                    <form action="index.php?page=admin-courts-images&id=<?= $court['id'] ?>"
                        method="POST"
                        enctype="multipart/form-data"
                        id="uploadForm">

                        <input type="hidden" name="action" value="upload">
                        <input type="hidden" name="court_id" value="<?= $court['id'] ?>">

                        <!-- DRAG & DROP ZONE -->
                        <div class="upload-zone mb-3" id="uploadZone">
                            <div class="upload-zone-content">
                                <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                <h5>Kéo thả ảnh vào đây</h5>
                                <p class="text-muted mb-3">hoặc</p>
                                <label for="imageInput" class="btn btn-primary">
                                    <i class="fas fa-folder-open me-2"></i>Chọn ảnh
                                </label>
                                <input type="file"
                                    name="images[]"
                                    id="imageInput"
                                    class="d-none"
                                    accept="image/*"
                                    multiple>
                                <p class="text-muted small mt-3 mb-0">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Chấp nhận: JPG, PNG, GIF, WEBP (Tối đa 5MB/ảnh)
                                </p>
                            </div>
                        </div>

                        <!-- PREVIEW IMAGES -->
                        <div id="previewContainer" class="mb-3" style="display: none;">
                            <label class="form-label fw-bold">
                                <i class="fas fa-eye me-1"></i>Xem trước:
                            </label>
                            <div id="previewImages" class="preview-grid"></div>
                        </div>

                        <!-- UPLOAD BUTTON -->
                        <button type="submit" class="btn btn-success w-100" id="uploadBtn" disabled>
                            <i class="fas fa-upload me-2"></i>Tải lên <span id="fileCount"></span>
                        </button>
                    </form>

                    <!-- UPLOAD PROGRESS -->
                    <div id="uploadProgress" class="mt-3" style="display: none;">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated"
                                role="progressbar"
                                style="width: 0%"
                                id="progressBar">0%</div>
                        </div>
                        <p class="text-center text-muted small mt-2 mb-0" id="uploadStatus">
                            Đang tải lên...
                        </p>
                    </div>

                    <!-- HƯỚNG DẪN -->
                    <div class="alert alert-info mt-3 mb-0">
                        <h6 class="alert-heading">
                            <i class="fas fa-lightbulb me-1"></i>Hướng dẫn:
                        </h6>
                        <ul class="mb-0 small">
                            <li>Có thể tải lên nhiều ảnh cùng lúc</li>
                            <li>Ảnh đầu tiên sẽ được đặt làm ảnh chính</li>
                            <li>Kéo thả để sắp xếp lại thứ tự ảnh</li>
                            <li>Click vào ảnh để xem phóng to</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- THỐNG KÊ ẢNH -->
            <div class="card shadow-sm mt-3">
                <div class="card-body">
                    <h6 class="card-title">
                        <i class="fas fa-chart-pie me-2 text-info"></i>Thống kê
                    </h6>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h3 class="text-primary mb-0"><?= count($images) ?></h3>
                                <small class="text-muted">Tổng ảnh</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h3 class="text-success mb-0">
                                <?= count(array_filter($images, fn($img) => $img['is_primary'])) ?>
                            </h3>
                            <small class="text-muted">Ảnh chính</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- GALLERY -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-images me-2 text-primary"></i>
                        Thư viện ảnh (<?= count($images) ?>)
                    </h5>
                    <?php if (!empty($images)): ?>
                        <button type="button" class="btn btn-sm btn-primary" id="saveOrderBtn" style="display: none;">
                            <i class="fas fa-save me-1"></i>Lưu thứ tự mới
                        </button>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <?php if (empty($images)): ?>
                        <!-- EMPTY STATE -->
                        <div class="text-center py-5">
                            <i class="fas fa-images fa-5x text-muted mb-4"></i>
                            <h4 class="text-muted">Chưa có ảnh nào</h4>
                            <p class="text-muted">Hãy tải lên ảnh đầu tiên cho sân này</p>
                            <button class="btn btn-primary" onclick="document.getElementById('imageInput').click()">
                                <i class="fas fa-plus me-2"></i>Thêm ảnh ngay
                            </button>
                        </div>
                    <?php else: ?>
                        <!-- GALLERY GRID -->
                        <div id="galleryContainer" class="gallery-grid">
                            <?php foreach ($images as $image): ?>
                                <div class="gallery-item" data-image-id="<?= $image['id'] ?>">
                                    <div class="gallery-image">
                                        <img src="<?= htmlspecialchars($image['image_url']) ?>"
                                            alt="Court Image"
                                            onclick="viewImage('<?= htmlspecialchars($image['image_url']) ?>')">

                                        <?php if ($image['is_primary']): ?>
                                            <span class="badge bg-success position-absolute top-0 start-0 m-2">
                                                <i class="fas fa-star me-1"></i>Ảnh chính
                                            </span>
                                        <?php endif; ?>

                                        <div class="gallery-overlay">
                                            <div class="gallery-actions">
                                                <button class="btn btn-sm btn-light"
                                                    onclick="viewImage('<?= htmlspecialchars($image['image_url']) ?>')"
                                                    title="Xem">
                                                    <i class="fas fa-eye"></i>
                                                </button>

                                                <?php if (!$image['is_primary']): ?>
                                                    <form method="POST"
                                                        action="index.php?page=admin-courts-images&id=<?= $court['id'] ?>"
                                                        class="d-inline"
                                                        onsubmit="return confirm('Đặt làm ảnh chính?')">
                                                        <input type="hidden" name="action" value="set_primary">
                                                        <input type="hidden" name="image_id" value="<?= $image['id'] ?>">
                                                        <button type="submit"
                                                            class="btn btn-sm btn-warning"
                                                            title="Đặt làm ảnh chính">
                                                            <i class="fas fa-star"></i>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>

                                                <form method="POST"
                                                    action="index.php?page=admin-courts-images&id=<?= $court['id'] ?>"
                                                    class="d-inline"
                                                    onsubmit="return confirm('Bạn có chắc chắn muốn xóa ảnh này?')">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="image_id" value="<?= $image['id'] ?>">
                                                    <button type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        title="Xóa">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="gallery-info">
                                        <small class="text-muted d-block">
                                            <i class="far fa-calendar me-1"></i>
                                            <?= date('d/m/Y H:i', strtotime($image['created_at'])) ?>
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-sort me-1"></i>
                                            Thứ tự: <?= $image['display_order'] ?>
                                        </small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL XEM ẢNH -->
<div class="modal fade" id="imageViewerModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-image me-2"></i>Xem ảnh
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="modalImage" src="" alt="" class="img-fluid" style="max-height: 80vh;">
            </div>
            <div class="modal-footer">
                <a id="downloadImageBtn" href="" download class="btn btn-primary">
                    <i class="fas fa-download me-2"></i>Tải xuống
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Đóng
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* CSS giữ nguyên */
    .upload-zone {
        border: 3px dashed #dee2e6;
        border-radius: 10px;
        padding: 40px 20px;
        text-align: center;
        transition: all 0.3s;
        background: #f8f9fa;
        cursor: pointer;
    }

    .upload-zone:hover,
    .upload-zone.dragover {
        border-color: #0d6efd;
        background: #e7f1ff;
    }

    .upload-zone-content {
        pointer-events: none;
    }

    .preview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 10px;
    }

    .preview-item {
        position: relative;
        aspect-ratio: 1;
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid #dee2e6;
    }

    .preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .preview-remove {
        position: absolute;
        top: 5px;
        right: 5px;
        background: rgba(220, 53, 69, 0.9);
        color: white;
        border: none;
        border-radius: 50%;
        width: 25px;
        height: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        z-index: 10;
    }

    .preview-remove:hover {
        background: #dc3545;
        transform: scale(1.1);
    }

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
    }

    .gallery-item {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: all 0.3s;
        cursor: move;
        background: white;
    }

    .gallery-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .gallery-item.dragging {
        opacity: 0.5;
    }

    .gallery-image {
        position: relative;
        aspect-ratio: 4/3;
        overflow: hidden;
    }

    .gallery-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s;
        cursor: pointer;
    }

    .gallery-item:hover .gallery-image img {
        transform: scale(1.1);
    }

    .gallery-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .gallery-item:hover .gallery-overlay {
        opacity: 1;
    }

    .gallery-actions {
        display: flex;
        gap: 10px;
    }

    .gallery-actions .btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .gallery-info {
        padding: 10px;
        background: white;
    }

    .progress {
        height: 25px;
    }

    .progress-bar {
        font-weight: bold;
    }

    @media (max-width: 768px) {
        .gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 10px;
        }

        .upload-zone {
            padding: 30px 15px;
        }
    }
</style>

<script>
    // ===== GLOBAL VARIABLES =====
    let selectedFiles = [];
    const uploadZone = document.getElementById('uploadZone');
    const imageInput = document.getElementById('imageInput');
    const previewContainer = document.getElementById('previewContainer');
    const previewImages = document.getElementById('previewImages');
    const uploadBtn = document.getElementById('uploadBtn');
    const fileCount = document.getElementById('fileCount');
    const uploadForm = document.getElementById('uploadForm');
    const uploadProgress = document.getElementById('uploadProgress');
    const progressBar = document.getElementById('progressBar');
    const uploadStatus = document.getElementById('uploadStatus');

    // ===== ✅ HIỂN THỊ LỖI (SỬA LẠI) =====
    function showError(message) {
        const errorAlert = document.getElementById('errorAlert');
        const errorMessage = document.getElementById('errorMessage');

        if (!errorAlert || !errorMessage) {
            console.error('Error alert elements not found!');
            alert(message); // Fallback
            return;
        }

        errorMessage.innerHTML = message;
        errorAlert.style.display = 'block';
        errorAlert.classList.add('show');

        // Scroll to error
        errorAlert.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });

        // Auto hide after 10 seconds
        setTimeout(() => {
            hideError();
        }, 10000);
    }

    function hideError() {
        const errorAlert = document.getElementById('errorAlert');
        if (!errorAlert) return;

        errorAlert.classList.remove('show');
        setTimeout(() => {
            errorAlert.style.display = 'none';
        }, 150);
    }

    // ===== ✅ HIỂN THỊ THÀNH CÔNG (SỬA LẠI) =====
    function showSuccess(message) {
        const successAlert = document.getElementById('successAlert');
        const successMessage = document.getElementById('successMessage');

        if (!successAlert || !successMessage) {
            console.error('Success alert elements not found!');
            return;
        }

        successMessage.innerHTML = message;
        successAlert.style.display = 'block';
        successAlert.classList.add('show');

        // Auto hide after 5 seconds
        setTimeout(() => {
            hideSuccess();
        }, 5000);
    }

    function hideSuccess() {
        const successAlert = document.getElementById('successAlert');
        if (!successAlert) return;

        successAlert.classList.remove('show');
        setTimeout(() => {
            successAlert.style.display = 'none';
        }, 150);
    }

    // ===== CLICK TO UPLOAD =====
    uploadZone.addEventListener('click', function() {
        imageInput.click();
    });

    // ===== DRAG & DROP =====
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        uploadZone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        uploadZone.addEventListener(eventName, () => {
            uploadZone.classList.add('dragover');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        uploadZone.addEventListener(eventName, () => {
            uploadZone.classList.remove('dragover');
        });
    });

    uploadZone.addEventListener('drop', handleDrop);

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        handleFiles(files);
    }

    // ===== FILE INPUT CHANGE =====
    imageInput.addEventListener('change', function(e) {
        handleFiles(this.files);
    });

    // ===== HANDLE FILES =====
    function handleFiles(files) {
        const errors = [];
        selectedFiles = [];

        Array.from(files).forEach((file, index) => {
            if (!file.type.startsWith('image/')) {
                errors.push(`❌ "${file.name}" không phải là file ảnh hợp lệ`);
                return;
            }

            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if (!allowedTypes.includes(file.type.toLowerCase())) {
                errors.push(`❌ "${file.name}" - Chỉ chấp nhận JPG, PNG, GIF, WEBP`);
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
                errors.push(`❌ "${file.name}" (${sizeMB}MB) vượt quá 5MB`);
                return;
            }

            if (file.size < 1024) {
                errors.push(`❌ "${file.name}" quá nhỏ (< 1KB)`);
                return;
            }

            selectedFiles.push(file);
        });

        if (errors.length > 0) {
            showError(errors.join('<br>'));
        }

        if (selectedFiles.length > 0) {
            previewFiles();
            uploadBtn.disabled = false;
            fileCount.textContent = `(${selectedFiles.length} ảnh)`;

            if (errors.length === 0) {
                showSuccess(`✅ Đã chọn ${selectedFiles.length} ảnh hợp lệ`);
            }
        } else {
            previewContainer.style.display = 'none';
            uploadBtn.disabled = true;
            fileCount.textContent = '';
        }
    }

    // ===== PREVIEW FILES =====
    function previewFiles() {
        previewImages.innerHTML = '';
        previewContainer.style.display = 'block';

        selectedFiles.forEach((file, index) => {
            const reader = new FileReader();

            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'preview-item';
                div.innerHTML = `
                    <img src="${e.target.result}" alt="Preview">
                    <button type="button" class="preview-remove" onclick="removeFile(${index})" title="Xóa">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                previewImages.appendChild(div);
            };

            reader.onerror = function() {
                showError(`❌ Không thể đọc file "${file.name}"`);
            };

            reader.readAsDataURL(file);
        });
    }

    // ===== REMOVE FILE =====
    function removeFile(index) {
        const removedFile = selectedFiles[index];
        selectedFiles.splice(index, 1);

        const dt = new DataTransfer();
        selectedFiles.forEach(file => dt.items.add(file));
        imageInput.files = dt.files;

        if (selectedFiles.length > 0) {
            previewFiles();
            fileCount.textContent = `(${selectedFiles.length} ảnh)`;
            showSuccess(`✅ Đã xóa "${removedFile.name}"`);
        } else {
            previewContainer.style.display = 'none';
            uploadBtn.disabled = true;
            fileCount.textContent = '';
        }
    }

    // ===== FORM SUBMIT =====
    uploadForm.addEventListener('submit', function(e) {
        e.preventDefault();

        if (selectedFiles.length === 0) {
            showError('❌ Vui lòng chọn ít nhất 1 ảnh để tải lên');
            return;
        }

        const formData = new FormData(this);

        uploadBtn.disabled = true;
        uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang tải lên...';
        uploadProgress.style.display = 'block';
        progressBar.classList.add('progress-bar-animated');
        progressBar.classList.remove('bg-success', 'bg-danger');

        const xhr = new XMLHttpRequest();

        xhr.upload.addEventListener('progress', function(e) {
            if (e.lengthComputable) {
                const percentComplete = Math.round((e.loaded / e.total) * 100);
                progressBar.style.width = percentComplete + '%';
                progressBar.textContent = percentComplete + '%';
                uploadStatus.textContent = `Đang tải lên... ${percentComplete}%`;
            }
        });

        xhr.addEventListener('load', function() {
            progressBar.classList.remove('progress-bar-animated');

            console.log('=== UPLOAD RESPONSE DEBUG ===');
            console.log('Status:', xhr.status);
            console.log('Response Text:', xhr.responseText);
            console.log('Content-Type:', xhr.getResponseHeader('Content-Type'));

            try {
                const contentType = xhr.getResponseHeader('Content-Type');
                if (!contentType || !contentType.includes('application/json')) {
                    throw new Error(`Response không phải JSON. Content-Type: ${contentType}`);
                }

                const response = JSON.parse(xhr.responseText);
                console.log('Parsed Response:', response);

                if (xhr.status === 200 && response.success) {
                    uploadStatus.textContent = '✅ Tải lên thành công!';
                    progressBar.classList.add('bg-success');
                    progressBar.style.width = '100%';
                    progressBar.textContent = '100%';

                    let message = `✅ Đã tải lên thành công ${response.uploaded_count} ảnh`;
                    if (response.errors && response.errors.length > 0) {
                        message += `<br><br>⚠️ Có ${response.errors.length} lỗi:<br>` + response.errors.join('<br>');
                        showError(message);
                    } else {
                        showSuccess(message);
                    }

                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    uploadStatus.textContent = '❌ Tải lên thất bại!';
                    progressBar.classList.add('bg-danger');
                    uploadBtn.disabled = false;
                    uploadBtn.innerHTML = '<i class="fas fa-upload me-2"></i>Tải lên';

                    let errorMsg = response.message || 'Lỗi không xác định';
                    if (response.errors && response.errors.length > 0) {
                        errorMsg += '<br><br>' + response.errors.join('<br>');
                    }
                    showError(errorMsg);
                }
            } catch (e) {
                console.error('Parse Error:', e);

                uploadStatus.textContent = '❌ Lỗi xử lý phản hồi!';
                progressBar.classList.add('bg-danger');
                uploadBtn.disabled = false;
                uploadBtn.innerHTML = '<i class="fas fa-upload me-2"></i>Tải lên';

                let errorHtml = `
                    <strong>❌ Lỗi parse JSON:</strong><br>
                    ${e.message}<br><br>
                    <strong>HTTP Status:</strong> ${xhr.status}<br>
                    <strong>Content-Type:</strong> ${xhr.getResponseHeader('Content-Type')}<br><br>
                    <strong>Response (500 ký tự đầu):</strong><br>
                    <pre style="background: #f8f9fa; padding: 10px; border-radius: 5px; max-height: 200px; overflow: auto; font-size: 12px;">${xhr.responseText.substring(0, 500)}</pre>
                `;

                if (xhr.responseText.includes('<!DOCTYPE') || xhr.responseText.includes('<html')) {
                    errorHtml += '<br><strong>⚠️ Server trả về HTML thay vì JSON. Có thể có lỗi PHP.</strong>';
                }

                showError(errorHtml);
            }
        });

        xhr.addEventListener('error', function() {
            console.error('XHR Error Event');
            uploadStatus.textContent = '❌ Lỗi kết nối!';
            progressBar.classList.remove('progress-bar-animated');
            progressBar.classList.add('bg-danger');
            uploadBtn.disabled = false;
            uploadBtn.innerHTML = '<i class="fas fa-upload me-2"></i>Tải lên';
            showError('❌ Không thể kết nối đến server. Vui lòng kiểm tra kết nối mạng.');
        });

        xhr.addEventListener('timeout', function() {
            console.error('XHR Timeout');
            uploadStatus.textContent = '❌ Timeout!';
            progressBar.classList.remove('progress-bar-animated');
            progressBar.classList.add('bg-danger');
            uploadBtn.disabled = false;
            uploadBtn.innerHTML = '<i class="fas fa-upload me-2"></i>Tải lên';
            showError('❌ Quá thời gian chờ (60s). File có thể quá lớn hoặc mạng chậm.');
        });

        xhr.timeout = 60000;
        xhr.open('POST', this.action);
        xhr.send(formData);
    });

    // ===== VIEW IMAGE =====
    function viewImage(imageUrl) {
        document.getElementById('modalImage').src = imageUrl;
        document.getElementById('downloadImageBtn').href = imageUrl;
        new bootstrap.Modal(document.getElementById('imageViewerModal')).show();
    }

    // ===== SORTABLE GALLERY =====
    <?php if (!empty($images)): ?>
        const galleryContainer = document.getElementById('galleryContainer');
        const saveOrderBtn = document.getElementById('saveOrderBtn');
        let draggedItem = null;

        document.querySelectorAll('.gallery-item').forEach(item => {
            item.setAttribute('draggable', true);

            item.addEventListener('dragstart', function(e) {
                draggedItem = this;
                this.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
            });

            item.addEventListener('dragend', function() {
                this.classList.remove('dragging');
                saveOrderBtn.style.display = 'inline-block';
            });

            item.addEventListener('dragover', function(e) {
                e.preventDefault();
                const afterElement = getDragAfterElement(galleryContainer, e.clientX, e.clientY);
                if (afterElement == null) {
                    galleryContainer.appendChild(draggedItem);
                } else {
                    galleryContainer.insertBefore(draggedItem, afterElement);
                }
            });
        });

        function getDragAfterElement(container, x, y) {
            const draggableElements = [...container.querySelectorAll('.gallery-item:not(.dragging)')];

            return draggableElements.reduce((closest, child) => {
                const box = child.getBoundingClientRect();
                const offset = y - box.top - box.height / 2;

                if (offset < 0 && offset > closest.offset) {
                    return {
                        offset: offset,
                        element: child
                    };
                } else {
                    return closest;
                }
            }, {
                offset: Number.NEGATIVE_INFINITY
            }).element;
        }

        saveOrderBtn.addEventListener('click', function() {
            const order = [];
            document.querySelectorAll('.gallery-item').forEach((item, index) => {
                order.push({
                    id: item.dataset.imageId,
                    order: index + 1
                });
            });

            const formData = new FormData();
            formData.append('action', 'reorder');
            formData.append('court_id', '<?= $court['id'] ?>');
            formData.append('image_order', JSON.stringify(order));

            fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showSuccess('✅ Đã lưu thứ tự mới!');
                        saveOrderBtn.style.display = 'none';
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        showError('❌ ' + (data.message || 'Lỗi khi lưu thứ tự'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showError('❌ Lỗi kết nối khi lưu thứ tự: ' + error.message);
                });
        });
    <?php endif; ?>
</script>

<?php include 'views/layouts/admin_footer.php'; ?>