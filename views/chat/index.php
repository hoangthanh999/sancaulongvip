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
    <title>Chat - Hệ thống quản lý sân cầu lông</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --light-bg: #f8f9fa;
            --dark-text: #212529;
            --border-color: #dee2e6;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .chat-container {
            max-width: 1400px;
            margin: 20px auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .chat-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chat-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }

        .chat-header .btn {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            transition: all 0.3s;
        }

        .chat-header .btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }

        .chat-body {
            display: flex;
            height: calc(100vh - 200px);
        }

        .chat-sidebar {
            width: 350px;
            border-right: 1px solid var(--border-color);
            background: var(--light-bg);
            display: flex;
            flex-direction: column;
        }

        .chat-search {
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            background: white;
        }

        .chat-search input {
            width: 100%;
            padding: 12px 20px 12px 45px;
            border: 1px solid var(--border-color);
            border-radius: 25px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .chat-search input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .chat-search .search-icon {
            position: absolute;
            left: 35px;
            top: 33px;
            color: #6c757d;
        }

        .room-tabs {
            display: flex;
            background: white;
            border-bottom: 2px solid var(--border-color);
        }

        .room-tab {
            flex: 1;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            border: none;
            background: transparent;
            color: #6c757d;
            font-weight: 600;
            transition: all 0.3s;
            position: relative;
        }

        .room-tab:hover {
            background: rgba(102, 126, 234, 0.05);
            color: var(--primary-color);
        }

        .room-tab.active {
            color: var(--primary-color);
        }

        .room-tab.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--primary-color);
        }

        .room-tab .badge {
            margin-left: 5px;
        }

        .tab-content-wrapper {
            flex: 1;
            overflow: hidden;
            position: relative;
        }

        .tab-pane {
            display: none;
            height: 100%;
            overflow-y: auto;
            padding: 10px;
        }

        .tab-pane.active {
            display: block;
        }

        .room-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        /* ✅ ROOM ITEM WITH AVATAR */
        .room-item {
            background: white;
            padding: 15px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
            position: relative;
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .room-item:hover {
            transform: translateX(5px);
            border-color: var(--primary-color);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
        }

        .room-item.active {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
        }

        /* ✅ ROOM AVATAR */
        .room-avatar {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            flex-shrink: 0;
            overflow: hidden;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
            border: 2px solid rgba(255,255,255,0.3);
        }

        .room-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .room-item.active .room-avatar {
            border-color: rgba(255,255,255,0.6);
        }

        /* ✅ ROOM CONTENT */
        .room-content {
            flex: 1;
            min-width: 0;
        }

        .room-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .room-name {
            font-weight: 600;
            font-size: 16px;
            margin: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .room-badge {
            display: flex;
            gap: 5px;
            flex-shrink: 0;
        }

        .badge {
            font-size: 11px;
            padding: 4px 8px;
            border-radius: 10px;
        }

        .room-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: #6c757d;
        }

        .room-item.active .room-info {
            color: rgba(255,255,255,0.8);
        }

        .room-meta {
            display: flex;
            gap: 15px;
        }

        .room-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .last-message {
            margin-top: 8px;
            font-size: 13px;
            color: #6c757d;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .room-item.active .last-message {
            color: rgba(255,255,255,0.9);
        }

        .unread-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--danger-color);
            color: white;
            border-radius: 12px;
            padding: 2px 8px;
            font-size: 11px;
            font-weight: bold;
        }

        .chat-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
        }

        .empty-state {
            text-align: center;
            padding: 40px;
        }

        .empty-state i {
            font-size: 80px;
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: var(--dark-text);
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #6c757d;
            margin-bottom: 20px;
        }

        .room-type-badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .room-type-badge.public {
            background: #d4edda;
            color: #155724;
        }

        .room-type-badge.private {
            background: #fff3cd;
            color: #856404;
        }

        .room-type-badge.group {
            background: #d1ecf1;
            color: #0c5460;
        }

        .room-type-badge.tournament {
            background: #f8d7da;
            color: #721c24;
        }

        .empty-tab {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }

        .empty-tab i {
            font-size: 60px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .tab-pane::-webkit-scrollbar {
            width: 6px;
        }

        .tab-pane::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .tab-pane::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        .tab-pane::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        @media (max-width: 768px) {
            .chat-body {
                flex-direction: column;
            }

            .chat-sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid var(--border-color);
                height: 50vh;
            }

            .chat-header {
                flex-direction: column;
                gap: 15px;
            }

            .chat-header > div {
                width: 100%;
                text-align: center;
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .room-item {
            animation: fadeIn 0.3s ease-out;
        }
    </style>
</head>
<body>
    <div class="chat-container">
        <!-- Header -->
        <div class="chat-header">
            <div>
                <h1><i class="fas fa-comments"></i> Chat</h1>
                <small>Kết nối và trò chuyện với mọi người</small>
            </div>
            <div>
                <button class="btn" onclick="location.href='index.php?page=chat&action=createRoom'">
                    <i class="fas fa-plus"></i> Tạo phòng mới
                </button>
                <button class="btn" onclick="location.href='index.php?page=home'">
                    <i class="fas fa-home"></i> Trang chủ
                </button>
            </div>
        </div>

        <!-- Body -->
        <div class="chat-body">
            <!-- Sidebar -->
            <div class="chat-sidebar">
                <!-- Search -->
                <div class="chat-search position-relative">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchRooms" placeholder="Tìm kiếm phòng chat...">
                </div>

                <!-- Tabs -->
                <div class="room-tabs">
                    <button class="room-tab active" data-tab="myRooms">
                        <i class="fas fa-user-friends"></i> Phòng của tôi
                        <span class="badge bg-primary"><?= count($rooms) ?></span>
                    </button>
                    <button class="room-tab" data-tab="publicRooms">
                        <i class="fas fa-globe"></i> Phòng công khai
                        <span class="badge bg-success"><?= count($publicRooms) ?></span>
                    </button>
                </div>

                <!-- Tab Content -->
                <div class="tab-content-wrapper">
                    <!-- ✅ MY ROOMS TAB WITH AVATAR -->
                    <div class="tab-pane active" id="myRooms">
                        <?php if (empty($rooms)): ?>
                            <div class="empty-tab">
                                <i class="fas fa-inbox"></i>
                                <p>Bạn chưa tham gia phòng nào</p>
                                <button class="btn btn-primary btn-sm" onclick="document.querySelector('[data-tab=publicRooms]').click()">
                                    <i class="fas fa-search"></i> Tìm phòng công khai
                                </button>
                            </div>
                        <?php else: ?>
                            <div class="room-list">
                                <?php foreach ($rooms as $room): ?>
                                    <div class="room-item" onclick="location.href='index.php?page=chat&action=room&id=<?= $room['id'] ?>'">
                                        <!-- ✅ ROOM AVATAR -->
                                        <div class="room-avatar">
                                            <?php if (!empty($room['avatar']) && file_exists($room['avatar'])): ?>
                                                <img src="<?= htmlspecialchars($room['avatar']) ?>" alt="<?= htmlspecialchars($room['name']) ?>">
                                            <?php else: ?>
                                                <?= strtoupper(mb_substr($room['name'], 0, 1)) ?>
                                            <?php endif; ?>
                                        </div>

                                        <!-- ✅ ROOM CONTENT -->
                                        <div class="room-content">
                                            <div class="room-header">
                                                <h6 class="room-name">
                                                    <?= htmlspecialchars($room['name']) ?>
                                                </h6>
                                                <div class="room-badge">
                                                    <span class="room-type-badge <?= strtolower($room['type']) ?>">
                                                        <?= $room['type'] ?>
                                                    </span>
                                                    <?php if ($room['user_role'] === 'ADMIN'): ?>
                                                        <span class="badge bg-danger">ADMIN</span>
                                                    <?php elseif ($room['user_role'] === 'MODERATOR'): ?>
                                                        <span class="badge bg-warning">MOD</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            
                                            <div class="room-info">
                                                <div class="room-meta">
                                                    <span>
                                                        <i class="fas fa-users"></i> <?= $room['member_count'] ?>
                                                    </span>
                                                    <span>
                                                        <i class="fas fa-comments"></i> <?= $room['message_count'] ?>
                                                    </span>
                                                </div>
                                                <?php if (!empty($room['last_message_time'])): ?>
                                                    <small><?= date('H:i d/m', strtotime($room['last_message_time'])) ?></small>
                                                <?php endif; ?>
                                            </div>

                                            <?php if (!empty($room['last_message'])): ?>
                                                <div class="last-message">
                                                    <i class="fas fa-comment-dots"></i> 
                                                    <?= htmlspecialchars(mb_substr($room['last_message'], 0, 50)) ?>
                                                    <?= mb_strlen($room['last_message']) > 50 ? '...' : '' ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <?php if ($room['unread_count'] > 0): ?>
                                            <span class="unread-badge"><?= $room['unread_count'] ?></span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- ✅ PUBLIC ROOMS TAB WITH AVATAR -->
                    <div class="tab-pane" id="publicRooms">
                        <?php if (empty($publicRooms)): ?>
                            <div class="empty-tab">
                                <i class="fas fa-globe"></i>
                                <p>Chưa có phòng công khai nào</p>
                            </div>
                        <?php else: ?>
                            <div class="room-list">
                                <?php foreach ($publicRooms as $room): ?>
                                    <div class="room-item">
                                        <!-- ✅ ROOM AVATAR -->
                                        <div class="room-avatar">
                                            <?php if (!empty($room['avatar']) && file_exists($room['avatar'])): ?>
                                                <img src="<?= htmlspecialchars($room['avatar']) ?>" alt="<?= htmlspecialchars($room['name']) ?>">
                                            <?php else: ?>
                                                <?= strtoupper(mb_substr($room['name'], 0, 1)) ?>
                                            <?php endif; ?>
                                        </div>

                                        <!-- ✅ ROOM CONTENT -->
                                        <div class="room-content">
                                            <div class="room-header">
                                                <h6 class="room-name">
                                                    <?= htmlspecialchars($room['name']) ?>
                                                </h6>
                                                <span class="room-type-badge public">PUBLIC</span>
                                            </div>
                                            
                                            <?php if (!empty($room['description'])): ?>
                                                <p class="mb-2" style="font-size: 13px; color: #6c757d;">
                                                    <?= htmlspecialchars(mb_substr($room['description'], 0, 60)) ?>
                                                    <?= mb_strlen($room['description']) > 60 ? '...' : '' ?>
                                                </p>
                                            <?php endif; ?>

                                            <div class="room-info">
                                                <div class="room-meta">
                                                    <span>
                                                        <i class="fas fa-users"></i> <?= $room['member_count'] ?>
                                                    </span>
                                                    <span>
                                                        <i class="fas fa-user"></i> <?= htmlspecialchars($room['creator_name']) ?>
                                                    </span>
                                                </div>
                                                <button class="btn btn-sm btn-primary" onclick="event.stopPropagation(); joinPublicRoom(<?= $room['id'] ?>)">
                                                    <i class="fas fa-sign-in-alt"></i> Tham gia
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="chat-main">
                <div class="empty-state">
                    <i class="fas fa-comments"></i>
                    <h3>Chào mừng đến với Chat</h3>
                    <p>Chọn một phòng chat để bắt đầu trò chuyện<br>hoặc tạo phòng mới của riêng bạn</p>
                    <button class="btn btn-primary btn-lg" onclick="location.href='index.php?page=chat&action=createRoom'">
                        <i class="fas fa-plus"></i> Tạo phòng mới
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast notification -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <i class="fas fa-bell me-2"></i>
                <strong class="me-auto">Thông báo</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toastMessage"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Tab switching
        document.querySelectorAll('.room-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                document.querySelectorAll('.room-tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
                
                this.classList.add('active');
                const targetTab = this.getAttribute('data-tab');
                document.getElementById(targetTab).classList.add('active');
                
                document.getElementById('searchRooms').value = '';
                document.querySelectorAll('.room-item').forEach(item => item.style.display = 'flex');
            });
        });

        // Search rooms
        $('#searchRooms').on('input', function() {
            const keyword = $(this).val().toLowerCase();
            const activeTab = document.querySelector('.tab-pane.active');
            
            $(activeTab).find('.room-item').each(function() {
                const roomName = $(this).find('.room-name').text().toLowerCase();
                const roomDesc = $(this).find('.last-message, p').text().toLowerCase();
                
                if (roomName.includes(keyword) || roomDesc.includes(keyword)) {
                    $(this).css('display', 'flex');
                } else {
                    $(this).hide();
                }
            });
        });

        // Join public room
        function joinPublicRoom(roomId) {
            if (confirm('Bạn có muốn tham gia phòng này?')) {
                $.post('index.php?page=chat&action=joinRoom', {
                    room_id: roomId
                }, function(response) {
                    if (response.success) {
                        showToast('Tham gia phòng thành công!');
                        setTimeout(() => {
                            location.href = 'index.php?page=chat&action=room&id=' + roomId;
                        }, 1000);
                    } else {
                        showToast(response.message || 'Không thể tham gia phòng', 'error');
                    }
                }, 'json').fail(function(xhr) {
                    console.error('Error:', xhr.responseText);
                    showToast('Có lỗi xảy ra', 'error');
                });
            }
        }

        // Show toast
        function showToast(message, type = 'success') {
            $('#toastMessage').text(message);
            const toast = new bootstrap.Toast($('#liveToast'));
            
            if (type === 'error') {
                $('#liveToast').addClass('bg-danger text-white');
            } else {
                $('#liveToast').removeClass('bg-danger text-white');
            }
            
            toast.show();
        }

        // Show PHP messages
        <?php if (isset($_SESSION['success'])): ?>
            showToast('<?= $_SESSION['success'] ?>');
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            showToast('<?= $_SESSION['error'] ?>', 'error');
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
    </script>
</body>
</html>
