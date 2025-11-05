<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?page=login');
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo phòng chat mới</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
        }

        body {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .create-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .create-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .create-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 30px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .back-btn {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .back-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: scale(1.1);
        }

        .create-body {
            padding: 30px;
        }

        /* ✅ AVATAR PREVIEW */
        .room-avatar-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
            border: 5px solid white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        .room-avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .room-avatar-preview .avatar-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: none;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .room-avatar-preview:hover .avatar-overlay {
            display: flex;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 10px;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 12px 15px;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .room-type-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 10px;
        }

        .room-type-card {
            border: 2px solid #e0e0e0;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .room-type-card:hover {
            border-color: var(--primary-color);
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .room-type-card.active {
            border-color: var(--primary-color);
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        }

        .room-type-icon {
            font-size: 40px;
            margin-bottom: 10px;
            color: var(--primary-color);
        }

        .room-type-card h6 {
            margin: 10px 0 5px;
            font-weight: 600;
        }

        .room-type-card p {
            font-size: 12px;
            color: #666;
            margin: 0;
        }

        .create-footer {
            padding: 20px 30px;
            background: #f8f9fa;
            display: flex;
            justify-content: space-between;
            gap: 15px;
        }

        .btn {
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        /* ✅ LOADING OVERLAY */
.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.loading-overlay.active {
    display: flex;
}

.loading-content {
    background: white;
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
}

.loading-content i {
    font-size: 48px;
    color: var(--primary-color);
    margin-bottom: 15px;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

    </style>
</head>
<body>
    <div class="create-container">
        <div class="create-card">
            <!-- Header -->
            <div class="create-header">
                <button class="back-btn" onclick="location.href='index.php?page=chat'">
                    <i class="fas fa-arrow-left"></i>
                </button>
                <div>
                    <h2><i class="fas fa-plus-circle"></i> Tạo phòng chat mới</h2>
                    <p>Tạo không gian trò chuyện cho nhóm của bạn</p>
                </div>
            </div>

            <!-- Form -->
          <form id="createRoomForm" enctype="multipart/form-data">

                <div class="create-body">
                    <!-- ✅ Room Avatar -->
                    <div class="text-center mb-4">
                        <div class="room-avatar-preview" id="roomAvatarPreview" onclick="document.getElementById('roomAvatarInput').click()">
                            <i class="fas fa-hashtag" id="avatarIcon"></i>
                            <img id="avatarImage" style="display: none;">
                            <div class="avatar-overlay">
                                <i class="fas fa-camera fa-2x"></i>
                            </div>
                        </div>
                        <input type="file" id="roomAvatarInput" name="avatar" accept="image/*" style="display: none;" onchange="previewAvatar(event)">
                        <button type="button" class="btn btn-outline-primary btn-sm mt-3" onclick="document.getElementById('roomAvatarInput').click()">
                            <i class="fas fa-camera"></i> Chọn ảnh đại diện
                        </button>
                        <small class="d-block text-muted mt-2">Kích thước tối đa: 2MB</small>
                    </div>

                    <!-- Room Name -->
                    <div class="form-group mb-4">
                        <label class="form-label">
                            <i class="fas fa-signature text-primary"></i> Tên phòng <span class="text-danger">*</span>
                        </label>
                        <input 
                            type="text" 
                            class="form-control" 
                            name="name" 
                            id="roomName"
                            placeholder="VD: Nhóm cầu lông Hà Nội"
                            required
                            maxlength="100"
                            oninput="updateCharCount('roomName', 'nameCount', 100)"
                        >
                        <small class="form-text text-muted">
                            <span id="nameCount">0</span>/100 ký tự
                        </small>
                    </div>

                    <!-- Room Description -->
                    <div class="form-group mb-4">
                        <label class="form-label">
                            <i class="fas fa-align-left text-primary"></i> Mô tả
                        </label>
                        <textarea 
                            class="form-control" 
                            name="description" 
                            id="roomDescription"
                            rows="4"
                            placeholder="Mô tả ngắn về phòng chat..."
                            maxlength="500"
                            oninput="updateCharCount('roomDescription', 'descCount', 500)"
                        ></textarea>
                        <small class="form-text text-muted">
                            <span id="descCount">0</span>/500 ký tự
                        </small>
                    </div>

                    <!-- Room Type -->
                    <div class="form-group mb-4">
                        <label class="form-label">
                            <i class="fas fa-layer-group text-primary"></i> Loại phòng <span class="text-danger">*</span>
                        </label>
                        <div class="room-type-options">
                            <div class="room-type-card active" onclick="selectRoomType('PUBLIC', this)">
                                <input type="radio" name="type" value="PUBLIC" checked hidden>
                                <div class="room-type-icon">
                                    <i class="fas fa-globe"></i>
                                </div>
                                <h6>Công khai</h6>
                                <p>Mọi người có thể tìm thấy và tham gia</p>
                            </div>

                            <div class="room-type-card" onclick="selectRoomType('PRIVATE', this)">
                                <input type="radio" name="type" value="PRIVATE" hidden>
                                <div class="room-type-icon">
                                    <i class="fas fa-lock"></i>
                                </div>
                                <h6>Riêng tư</h6>
                                <p>Chỉ những người được mời mới tham gia</p>
                            </div>

                            <div class="room-type-card" onclick="selectRoomType('GROUP', this)">
                                <input type="radio" name="type" value="GROUP" hidden>
                                <div class="room-type-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h6>Nhóm</h6>
                                <p>Phòng chat cho nhóm bạn bè</p>
                            </div>

                            <div class="room-type-card" onclick="selectRoomType('TOURNAMENT', this)">
                                <input type="radio" name="type" value="TOURNAMENT" hidden>
                                <div class="room-type-icon">
                                    <i class="fas fa-trophy"></i>
                                </div>
                                <h6>Giải đấu</h6>
                                <p>Dành cho các giải đấu, sự kiện</p>
                            </div>
                        </div>
                    </div>

                    <!-- Max Members -->
                    <div class="form-group mb-4">
                        <label class="form-label">
                            <i class="fas fa-user-friends text-primary"></i> Số thành viên tối đa
                        </label>
                        <input 
                            type="number" 
                            class="form-control" 
                            name="max_members" 
                            value="100"
                            min="2"
                            max="1000"
                        >
                        <small class="form-text text-muted">
                            Giới hạn số lượng thành viên có thể tham gia phòng
                        </small>
                    </div>
                </div>

                <!-- Footer -->
                <div class="create-footer">
                    <button type="button" class="btn btn-secondary" onclick="location.href='index.php?page=chat'">
                        <i class="fas fa-times"></i> Hủy
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Tạo phòng
                    </button>
                </div>
            </form>
        </div>
    </div>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // ✅ PREVIEW AVATAR
    function previewAvatar(event) {
        const file = event.target.files[0];
        if (!file) return;

        if (file.size > 2 * 1024 * 1024) {
            alert('⚠️ Kích thước file quá lớn! Vui lòng chọn file nhỏ hơn 2MB');
            event.target.value = '';
            return;
        }

        if (!file.type.startsWith('image/')) {
            alert('⚠️ Vui lòng chọn file ảnh!');
            event.target.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarIcon').style.display = 'none';
            const img = document.getElementById('avatarImage');
            img.src = e.target.result;
            img.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }

    // ✅ SELECT ROOM TYPE
    function selectRoomType(type, element) {
        document.querySelectorAll('.room-type-card').forEach(card => {
            card.classList.remove('active');
        });
        element.classList.add('active');
        element.querySelector('input[type="radio"]').checked = true;
    }

    // ✅ UPDATE CHARACTER COUNT
    function updateCharCount(inputId, countId, maxLength) {
        const input = document.getElementById(inputId);
        const count = document.getElementById(countId);
        if (input && count) {
            count.textContent = input.value.length;
        }
    }

    // ✅ FORM SUBMIT - FIXED VERSION
    document.getElementById('createRoomForm').addEventListener('submit', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        console.log('🚀 Form submit started');
        
        // ✅ LẤY DỮ LIỆU TRỰC TIẾP TỪ FORM ELEMENTS
        const nameInput = document.getElementById('roomName');
        const descInput = document.getElementById('roomDescription');
        const typeRadio = document.querySelector('input[name="type"]:checked');
        const maxMembersInput = document.querySelector('input[name="max_members"]');
        const avatarInput = document.getElementById('roomAvatarInput');
        
        // ✅ VALIDATE ELEMENTS TỒN TẠI
        if (!nameInput || !descInput || !typeRadio || !maxMembersInput) {
            console.error('❌ Missing form elements!');
            alert('⚠️ Lỗi form! Vui lòng tải lại trang.');
            return false;
        }
        
        // ✅ LẤY GIÁ TRỊ
        const name = nameInput.value.trim();
        const description = descInput.value.trim();
        const type = typeRadio.value;
        const maxMembers = maxMembersInput.value;
        const avatarFile = avatarInput ? avatarInput.files[0] : null;
        
        console.log('📝 Form values:', { 
            name: `"${name}"`, 
            nameLength: name.length,
            description: `"${description}"`,
            type, 
            maxMembers, 
            hasAvatar: !!avatarFile 
        });
        
        // ✅ VALIDATE TÊN PHÒNG
        if (!name) {
            alert('⚠️ Tên phòng không được để trống!');
            nameInput.focus();
            return false;
        }
        
        if (name.length < 3) {
            alert('⚠️ Tên phòng phải có ít nhất 3 ký tự!');
            nameInput.focus();
            return false;
        }
        
        // ✅ HIỂN THỊ LOADING
        const loadingOverlay = document.getElementById('loadingOverlay');
        if (loadingOverlay) {
            loadingOverlay.classList.add('active');
        }
        
        // ✅ TẠO FORMDATA
        const formData = new FormData();
        formData.append('name', name);
        formData.append('description', description);
        formData.append('type', type);
        formData.append('max_members', maxMembers);
        
        if (avatarFile) {
            formData.append('avatar', avatarFile);
        }
        
        // ✅ DEBUG: HIỂN THỊ NỘI DUNG FORMDATA
        console.log('🔍 FormData contents:');
        for (let [key, value] of formData.entries()) {
            if (value instanceof File) {
                console.log(`  ${key}: [File] ${value.name} (${value.size} bytes)`);
            } else {
                console.log(`  ${key}: "${value}"`);
            }
        }
        
        // ✅ DISABLE SUBMIT BUTTON
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang tạo phòng...';
        
        console.log('📤 Sending request...');
        
        // ✅ GỬI AJAX
        fetch('index.php?page=chat&action=createRoom', {
            method: 'POST',
            body: formData
            // ⚠️ KHÔNG THÊM Content-Type header khi dùng FormData
        })
        .then(response => {
            console.log('📥 Response status:', response.status);
            console.log('📥 Response headers:', response.headers);
            return response.text(); // ✅ Đọc text trước để debug
        })
        .then(text => {
            console.log('📥 Raw response:', text);
            
            // ✅ Parse JSON
            let data;
            try {
                data = JSON.parse(text);
            } catch (e) {
                console.error('❌ JSON parse error:', e);
                throw new Error('Server trả về dữ liệu không hợp lệ: ' + text.substring(0, 100));
            }
            
            console.log('✅ Parsed data:', data);
            
            // ẨN LOADING
            if (loadingOverlay) {
                loadingOverlay.classList.remove('active');
            }
            
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            
            if (data.success) {
                // ✅ SUCCESS
                const successOverlay = document.createElement('div');
                successOverlay.className = 'loading-overlay active';
                successOverlay.innerHTML = `
                    <div class="loading-content">
                        <i class="fas fa-check-circle text-success" style="font-size: 64px; animation: none;"></i>
                        <h5 class="mt-3">✅ Tạo phòng thành công!</h5>
                        <p class="text-muted mb-0">Đang chuyển đến phòng...</p>
                    </div>
                `;
                document.body.appendChild(successOverlay);
                
                setTimeout(() => {
                    window.location.href = 'index.php?page=chat&action=room&id=' + data.room_id;
                }, 1500);
            } else {
                alert('❌ ' + (data.message || 'Không thể tạo phòng'));
            }
        })
        .catch(error => {
            console.error('❌ Fetch error:', error);
            
            if (loadingOverlay) {
                loadingOverlay.classList.remove('active');
            }
            
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            alert('❌ Có lỗi xảy ra: ' + error.message);
        });
        
        return false;
    });
    
    // ✅ NGĂN SUBMIT KHI NHẤN ENTER
    const roomNameInput = document.getElementById('roomName');
    if (roomNameInput) {
        roomNameInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.getElementById('createRoomForm').dispatchEvent(new Event('submit'));
            }
        });
    }
</script>

    <!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-content">
        <i class="fas fa-spinner"></i>
        <h5>Đang tạo phòng...</h5>
        <p class="text-muted mb-0">Vui lòng đợi</p>
    </div>
</div>
</body>
</html>
