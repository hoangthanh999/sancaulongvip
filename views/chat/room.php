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
    <title><?= htmlspecialchars($room['name']) ?> - Chat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/emoji-picker-element@^1/picker.css">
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
            --my-message-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --other-message-bg: #e9ecef;
        }
.message-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--primary-color);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    flex-shrink: 0;
    overflow: hidden;
    border: 2px solid white;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.message-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Avatar trong sidebar members */
.member-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--primary-color);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    position: relative;
    overflow: hidden;
    border: 2px solid white;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.member-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        .chat-container {
            max-width: 100%;
            height: 100vh;
            background: white;
            display: flex;
            flex-direction: column;
        }

        /* Header */
        .chat-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 100;
        }

       .chat-header-left {
    display: flex;
    align-items: center;
    gap: 12px; 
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

        .room-info {
    flex: 1;
    min-width: 0; /* ✅ Cho phép text truncate */
}

.room-info h5 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis; /* ✅ Cắt text dài */
}

.room-info small {
    opacity: 0.9;
    font-size: 12px;
    display: block;
}


        .chat-header-right {
            display: flex;
            gap: 10px;
        }

        .header-btn {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
        }

        .header-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        /* Main Layout */
        .chat-main {
            display: flex;
            flex: 1;
            overflow: hidden;
        }

        /* Messages Area */
        .messages-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #f5f7fb;
        }

        .messages-area {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            scroll-behavior: smooth;
        }

        .message-date-divider {
            text-align: center;
            margin: 20px 0;
            position: relative;
        }

        .message-date-divider span {
            background: white;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 12px;
            color: #6c757d;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .message-group {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }

        .message-group.my-message {
            flex-direction: row-reverse;
        }

        .message-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            flex-shrink: 0;
        }

        .message-content {
            max-width: 60%;
            display: flex;
            flex-direction: column;
        }

        .message-group.my-message .message-content {
            align-items: flex-end;
        }

        .message-sender {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .message-bubble {
            background: var(--other-message-bg);
            padding: 10px 15px;
            border-radius: 18px;
            position: relative;
            word-wrap: break-word;
            max-width: 100%;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }

        .message-group.my-message .message-bubble {
            background: var(--my-message-bg);
            color: white;
        }

        .message-text {
            margin: 0;
            line-height: 1.5;
            font-size: 14px;
        }

        .message-image {
            max-width: 300px;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 5px;
        }

        .message-file {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            margin-top: 5px;
        }

        .message-file i {
            font-size: 24px;
        }

        .message-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 5px;
            font-size: 11px;
            color: #6c757d;
        }

        .message-group.my-message .message-meta {
            justify-content: flex-end;
        }

        .message-time {
            opacity: 0.7;
        }

        .message-status {
            display: flex;
            gap: 5px;
        }

        .message-edited {
            font-style: italic;
            opacity: 0.7;
        }

        .message-reactions {
            display: flex;
            gap: 5px;
            margin-top: 5px;
            flex-wrap: wrap;
        }

        .reaction-item {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 2px 8px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .reaction-item:hover {
            transform: scale(1.1);
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .reaction-item.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .message-actions {
            position: absolute;
            top: -30px;
            right: 0;
            background: white;
            border-radius: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: none;
            padding: 5px;
            gap: 5px;
        }

        .message-bubble:hover .message-actions {
            display: flex;
        }

        .action-btn {
            background: none;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 15px;
            transition: all 0.2s;
            color: #6c757d;
        }

        .action-btn:hover {
            background: var(--light-bg);
            color: var(--primary-color);
        }

        .reply-preview {
            background: rgba(0,0,0,0.1);
            padding: 8px 12px;
            border-radius: 10px;
            margin-bottom: 5px;
            font-size: 12px;
            border-left: 3px solid var(--primary-color);
        }

        .typing-indicator {
            display: none;
            padding: 10px 20px;
            color: #6c757d;
            font-size: 13px;
            font-style: italic;
        }

        .typing-indicator.active {
            display: block;
        }

        /* Input Area */
        .input-area {
            background: white;
            border-top: 1px solid var(--border-color);
            padding: 15px 20px;
        }

        .reply-bar {
            display: none;
            background: var(--light-bg);
            padding: 10px 15px;
            border-radius: 10px;
            margin-bottom: 10px;
            position: relative;
        }

        .reply-bar.active {
            display: block;
        }

        .reply-bar-content {
            font-size: 13px;
            color: #6c757d;
        }

        .reply-bar-close {
            position: absolute;
            top: 10px;
            right: 10px;
            background: none;
            border: none;
            cursor: pointer;
            color: #6c757d;
        }

        .input-wrapper {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }

        .input-actions {
            display: flex;
            gap: 5px;
        }

        .input-btn {
            background: var(--light-bg);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            color: #6c757d;
        }

        .input-btn:hover {
            background: var(--primary-color);
            color: white;
            transform: scale(1.1);
        }

        .message-input-wrapper {
            flex: 1;
            position: relative;
        }

        #messageInput {
            width: 100%;
            min-height: 40px;
            max-height: 120px;
            padding: 10px 15px;
            border: 2px solid var(--border-color);
            border-radius: 20px;
            resize: none;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s;
        }

        #messageInput:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        #sendBtn {
            background: var(--primary-color);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        #sendBtn:hover:not(:disabled) {
            background: var(--secondary-color);
            transform: scale(1.1);
        }

        #sendBtn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        /* Sidebar Members */
        .members-sidebar {
            width: 300px;
            background: white;
            border-left: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .members-sidebar.hidden {
            display: none;
        }

        .members-header {
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-color);
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .members-list {
            flex: 1;
            overflow-y: auto;
            padding: 10px;
        }

        .member-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 5px;
            transition: all 0.2s;
        }

        .member-item:hover {
            background: var(--light-bg);
        }

        .member-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            position: relative;
        }

        .online-indicator {
            width: 12px;
            height: 12px;
            background: var(--success-color);
            border: 2px solid white;
            border-radius: 50%;
            position: absolute;
            bottom: 0;
            right: 0;
        }

        .member-info {
            flex: 1;
        }

        .member-name {
            font-weight: 600;
            font-size: 14px;
            margin: 0;
        }

        .member-role {
            font-size: 11px;
            color: #6c757d;
        }

        .member-badge {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 600;
        }

        .member-badge.admin {
            background: #dc3545;
            color: white;
        }

        .member-badge.moderator {
            background: #ffc107;
            color: #000;
        }

        /* Emoji Picker */
        .emoji-picker-container {
            position: absolute;
            bottom: 60px;
            left: 20px;
            display: none;
            z-index: 1000;
        }

        .emoji-picker-container.active {
            display: block;
        }

        /* Loading */
        .loading-messages {
            text-align: center;
            padding: 20px;
            color: #6c757d;
        }

        .loading-messages i {
            font-size: 24px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Scrollbar */
        .messages-area::-webkit-scrollbar,
        .members-list::-webkit-scrollbar {
            width: 6px;
        }

        .messages-area::-webkit-scrollbar-track,
        .members-list::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .messages-area::-webkit-scrollbar-thumb,
        .members-list::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        .messages-area::-webkit-scrollbar-thumb:hover,
        .members-list::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        /* Responsive */
   @media (max-width: 768px) {
    /* Avatar nhỏ hơn trên mobile */
    .room-avatar-header {
        width: 40px;
        height: 40px;
        font-size: 20px;
        border-width: 2px;
    }
    
    .room-info h5 {
        font-size: 16px;
    }
    
    .room-info small {
        font-size: 11px;
    }
    
    .back-btn {
        width: 35px;
        height: 35px;
    }
    
    .chat-header-left {
        gap: 10px;
    }
    
    /* Ẩn một số thông tin trên mobile */
    #onlineCount {
        display: none;
    }
    
    .members-sidebar {
        position: fixed;
        right: -300px;
        top: 0;
        height: 100vh;
        z-index: 1000;
        transition: right 0.3s;
    }

    .members-sidebar.show {
        right: 0;
    }

    .message-content {
        max-width: 80%;
    }
}
/* ✅ HIỆU ỨNG HOVER */
.room-avatar-header {
    transition: all 0.3s ease;
    cursor: pointer;
}

.room-avatar-header:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message-group {
            animation: fadeInUp 0.3s ease-out;
        }

        /* System message */
        .system-message {
            text-align: center;
            color: #6c757d;
            font-size: 12px;
            margin: 10px 0;
            font-style: italic;
        }
        /* ✅ AVATAR PHÒNG TRONG HEADER */
.room-avatar-header {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    overflow: hidden;
    border: 3px solid rgba(255,255,255,0.3);
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    flex-shrink: 0;
}

.room-avatar-header img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.room-avatar-header i {
    font-size: 24px;
}

    </style>
</head>
<body>
    <div class="chat-container">
        <!-- Header -->
        <div class="chat-header">
          <div class="chat-header-left">
    <button class="back-btn" onclick="location.href='index.php?page=chat'">
        <i class="fas fa-arrow-left"></i>
    </button>
    
 
<!-- ✅ AVATAR PHÒNG (CÓ CLICK) -->
<div class="room-avatar-header" onclick="showRoomInfo()" title="Xem thông tin phòng">
    <?php if (!empty($room['avatar']) && file_exists($room['avatar'])): ?>
        <img src="<?= htmlspecialchars($room['avatar']) ?>" alt="<?= htmlspecialchars($room['name']) ?>">
    <?php else: ?>
        <i class="fas fa-hashtag"></i>
    <?php endif; ?>
</div>

    
    <div class="room-info">
        <h5><?= htmlspecialchars($room['name']) ?></h5>
        <small>
            <i class="fas fa-users"></i> <?= $room['member_count'] ?> thành viên
            <span id="onlineCount"></span>
        </small>
    </div>
</div>

            <div class="chat-header-right">
                <button class="header-btn" onclick="toggleMembersSidebar()">
                    <i class="fas fa-users"></i> Thành viên
                </button>
                <button class="header-btn" onclick="searchMessages()">
                    <i class="fas fa-search"></i>
                </button>
                <div class="dropdown d-inline">
                    <button class="header-btn dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#" onclick="showRoomInfo()">
                            <i class="fas fa-info-circle"></i> Thông tin phòng
                        </a></li>
                        <li><a class="dropdown-item" href="#" onclick="muteRoom()">
                            <i class="fas fa-bell-slash"></i> Tắt thông báo
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="#" onclick="leaveRoom()">
                            <i class="fas fa-sign-out-alt"></i> Rời phòng
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Main -->
        <div class="chat-main">
            <!-- Messages Container -->
            <div class="messages-container">
                <!-- Messages Area -->
                <div class="messages-area" id="messagesArea">
                    <div class="loading-messages">
                        <i class="fas fa-spinner"></i>
                        <p>Đang tải tin nhắn...</p>
                    </div>
                </div>

                <!-- Typing Indicator -->
                <div class="typing-indicator" id="typingIndicator">
                    <i class="fas fa-ellipsis-h"></i> <span id="typingUsers"></span> đang nhập...
                </div>

                <!-- Input Area -->
                <div class="input-area">
                    <!-- Reply Bar -->
                    <div class="reply-bar" id="replyBar">
                        <button class="reply-bar-close" onclick="cancelReply()">
                            <i class="fas fa-times"></i>
                        </button>
                        <div class="reply-bar-content">
                            <strong>Trả lời:</strong>
                            <p id="replyContent" class="mb-0"></p>
                        </div>
                    </div>

                    <!-- Input Wrapper -->
                    <div class="input-wrapper">
                        <div class="input-actions">
                            <button class="input-btn" onclick="toggleEmojiPicker()" title="Emoji">
                                <i class="fas fa-smile"></i>
                            </button>
                            <button class="input-btn" onclick="document.getElementById('fileInput').click()" title="Đính kèm file">
                                <i class="fas fa-paperclip"></i>
                            </button>
                            <input type="file" id="fileInput" style="display: none;" accept="image/*,.pdf,.doc,.docx" onchange="handleFileSelect(event)">
                        </div>

                        <div class="message-input-wrapper">
                            <textarea 
                                id="messageInput" 
                                placeholder="Nhập tin nhắn..." 
                                rows="1"
                                onkeydown="handleKeyPress(event)"
                                oninput="handleTyping()"
                            ></textarea>
                        </div>

                        <button id="sendBtn" onclick="sendMessage()" disabled>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>

                    <!-- Emoji Picker Container -->
                    <div class="emoji-picker-container" id="emojiPickerContainer"></div>
                </div>
            </div>

            <!-- Members Sidebar -->
            <div class="members-sidebar" id="membersSidebar">
                <div class="members-header">
                    <span><i class="fas fa-users"></i> Thành viên (<?= count($members) ?>)</span>
                    <button class="btn-close" onclick="toggleMembersSidebar()"></button>
                </div>
                <div class="members-list">
                    <?php foreach ($members as $member): ?>
                        <div class="member-item">
                            <div class="member-avatar">
                                <?php if (!empty($member['avatar'])): ?>
                                    <img src="<?= htmlspecialchars($member['avatar']) ?>" alt="" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                                <?php else: ?>
                                    <?= strtoupper(substr($member['name'], 0, 1)) ?>
                                <?php endif; ?>
                                <?php if ($member['is_online']): ?>
                                    <span class="online-indicator"></span>
                                <?php endif; ?>
                            </div>
                            <div class="member-info">
                                <p class="member-name"><?= htmlspecialchars($member['name']) ?></p>
                                <p class="member-role"><?= htmlspecialchars($member['email']) ?></p>
                            </div>
                            <?php if ($member['role'] === 'ADMIN'): ?>
                                <span class="member-badge admin">ADMIN</span>
                            <?php elseif ($member['role'] === 'MODERATOR'): ?>
                                <span class="member-badge moderator">MOD</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Xem ảnh</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" style="max-width: 100%; max-height: 70vh;">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Global variables
        const ROOM_ID = <?= $room['id'] ?>;
        const USER_ID = <?= $_SESSION['user_id'] ?>;
        const USER_NAME = '<?= htmlspecialchars($_SESSION['name'] ?? 'User') ?>';
        let lastMessageId = 0;
        let isLoadingMessages = false;
        let replyToMessageId = null;
        let typingTimeout = null;
        let isTyping = false;

        // Initialize
        $(document).ready(function() {
            loadMessages();
            startPolling();
            autoResizeTextarea();
            markAllAsRead();
        });

        // Load messages
        function loadMessages() {
            if (isLoadingMessages) return;
            isLoadingMessages = true;

            $.get('index.php?page=chat&action=getMessages', {
                room_id: ROOM_ID,
                limit: 50
            }, function(response) {
                if (response.success) {
                    displayMessages(response.messages);
                    if (response.messages.length > 0) {
                        lastMessageId = response.messages[response.messages.length - 1].id;
                    }
                }
                isLoadingMessages = false;
            }, 'json').fail(function() {
                $('.loading-messages').html('<p class="text-danger">Không thể tải tin nhắn</p>');
                isLoadingMessages = false;
            });
        }

        // Display messages
        function displayMessages(messages) {
            const messagesArea = $('#messagesArea');
            messagesArea.empty();

            if (messages.length === 0) {
                messagesArea.html('<div class="text-center text-muted py-5"><i class="fas fa-comments fa-3x mb-3"></i><p>Chưa có tin nhắn nào. Hãy bắt đầu cuộc trò chuyện!</p></div>');
                return;
            }

            let currentDate = '';
            messages.forEach(message => {
                const messageDate = new Date(message.created_at).toLocaleDateString('vi-VN');
                
                // Add date divider
                if (messageDate !== currentDate) {
                    currentDate = messageDate;
                    messagesArea.append(`
                        <div class="message-date-divider">
                            <span>${messageDate}</span>
                        </div>
                    `);
                }

                messagesArea.append(createMessageHTML(message));
            });

            scrollToBottom();
        }

        // Create message HTML
    // Create message HTML
function createMessageHTML(message) {
    const isMyMessage = message.user_id == USER_ID;
    const messageClass = isMyMessage ? 'my-message' : '';
    
    // ✅ XỬ LÝ AVATAR
    let avatarHTML = '';
    if (message.user_avatar && message.user_avatar !== '' && message.user_avatar !== null) {
        // Có avatar -> hiển thị ảnh
        avatarHTML = `<img src="${message.user_avatar}" alt="${escapeHtml(message.name)}" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">`;
    } else {
        // Không có avatar -> hiển thị chữ cái đầu
        avatarHTML = message.name.charAt(0).toUpperCase();
    }
    
    const time = new Date(message.created_at).toLocaleTimeString('vi-VN', { hour: '2-digit', minute: '2-digit' });

    let contentHTML = '';
    
    // Reply preview
    if (message.reply_to_id && message.reply_message) {
        contentHTML += `
            <div class="reply-preview">
                <strong>${escapeHtml(message.reply_user_name || 'User')}:</strong>
                <p class="mb-0">${escapeHtml(message.reply_message.substring(0, 50))}${message.reply_message.length > 50 ? '...' : ''}</p>
            </div>
        `;
    }

    // Message content
    if (message.message_type === 'IMAGE') {
        contentHTML += `<img src="${message.file_url}" class="message-image" onclick="showImageModal('${message.file_url}')">`;
    } else if (message.message_type === 'FILE') {
        contentHTML += `
            <div class="message-file">
                <i class="fas fa-file"></i>
                <div>
                    <strong>${escapeHtml(message.file_name)}</strong>
                    <small>${formatFileSize(message.file_size)}</small>
                </div>
                <a href="${message.file_url}" download class="btn btn-sm btn-primary">
                    <i class="fas fa-download"></i>
                </a>
            </div>
        `;
    }
    
    if (message.message) {
        contentHTML += `<p class="message-text">${escapeHtml(message.message)}</p>`;
    }

    return `
        <div class="message-group ${messageClass}" data-message-id="${message.id}">
            <div class="message-avatar">
                ${avatarHTML}
            </div>
            <div class="message-content">
                ${!isMyMessage ? `<div class="message-sender">${escapeHtml(message.name)}</div>` : ''}
                <div class="message-bubble">
                    ${contentHTML}
                    ${isMyMessage ? `
                        <div class="message-actions">
                            <button class="action-btn" onclick="replyToMessage(${message.id}, \`${escapeHtml(message.message || '')}\`)" title="Trả lời">
                                <i class="fas fa-reply"></i>
                            </button>
                            <button class="action-btn" onclick="editMessage(${message.id}, \`${escapeHtml(message.message || '')}\`)" title="Sửa">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="action-btn" onclick="deleteMessage(${message.id})" title="Xóa">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    ` : `
                        <div class="message-actions">
                            <button class="action-btn" onclick="replyToMessage(${message.id}, \`${escapeHtml(message.message || '')}\`)" title="Trả lời">
                                <i class="fas fa-reply"></i>
                            </button>
                        </div>
                    `}
                </div>
                <div class="message-meta">
                    <span class="message-time">${time}</span>
                    ${message.is_edited ? '<span class="message-edited">(đã chỉnh sửa)</span>' : ''}
                    ${isMyMessage ? '<span class="message-status"><i class="fas fa-check-double"></i></span>' : ''}
                </div>
                <div class="message-reactions" id="reactions-${message.id}"></div>
            </div>
        </div>
    `;
}


        // Polling for new messages
        function startPolling() {
        
            setInterval(function() {
                if (lastMessageId > 0) {
                    $.get('index.php?page=chat&action=getNewMessages', {
                        room_id: ROOM_ID,
                        last_message_id: lastMessageId
                    }, function(response) {
                        if (response.success && response.messages.length > 0) {
                            response.messages.forEach(message => {
                                $('#messagesArea').append(createMessageHTML(message));
                                lastMessageId = message.id;
                            });
                            scrollToBottom();
                            markAllAsRead();
                        }
                    }, 'json');
                }

                // Check typing status
                checkTypingStatus();

                // Update online users
                updateOnlineUsers();
            }, 2000); // Poll every 2 seconds
        }

        // Send message
        function sendMessage() {
            const message = $('#messageInput').val().trim();
            if (!message) return;

            const data = {
                room_id: ROOM_ID,
                message: message,
                message_type: 'TEXT'
            };

            if (replyToMessageId) {
                data.reply_to_id = replyToMessageId;
            }

            $('#sendBtn').prop('disabled', true);

            $.post('index.php?page=chat&action=sendMessage', data, function(response) {
                if (response.success) {
                    $('#messageInput').val('');
                    $('#sendBtn').prop('disabled', true);
                    cancelReply();
                    autoResizeTextarea();
                    
                    // Add message to UI immediately
                    $('#messagesArea').append(createMessageHTML(response.message));
                    lastMessageId = response.message.id;
                    scrollToBottom();
                    
                    // Stop typing indicator
                    updateTypingStatus(false);
                } else {
                    alert(response.message || 'Không thể gửi tin nhắn');
                    $('#sendBtn').prop('disabled', false);
                }
            }, 'json').fail(function() {
                alert('Có lỗi xảy ra khi gửi tin nhắn');
                $('#sendBtn').prop('disabled', false);
            });
        }

        // Handle key press
        function handleKeyPress(event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                sendMessage();
            }
        }

        // Handle typing
        function handleTyping() {
            const message = $('#messageInput').val().trim();
            $('#sendBtn').prop('disabled', message.length === 0);

            // Update typing status
            if (message.length > 0 && !isTyping) {
                isTyping = true;
                updateTypingStatus(true);
            }

            // Clear previous timeout
            if (typingTimeout) {
                clearTimeout(typingTimeout);
            }

            // Set new timeout
            typingTimeout = setTimeout(function() {
                if (isTyping) {
                    isTyping = false;
                    updateTypingStatus(false);
                }
            }, 3000);
        }

        // Update typing status
        function updateTypingStatus(typing) {
            $.post('index.php?page=chat&action=updateTypingStatus', {
                room_id: ROOM_ID,
                is_typing: typing ? 1 : 0
            });
        }

        // Check typing status
        function checkTypingStatus() {
            $.get('index.php?page=chat&action=getTypingUsers', {
                room_id: ROOM_ID
            }, function(response) {
                if (response.success && response.users.length > 0) {
                    const names = response.users.map(u => u.name).join(', ');
                    $('#typingUsers').text(names);
                    $('#typingIndicator').addClass('active');
                } else {
                    $('#typingIndicator').removeClass('active');
                }
            }, 'json');
        }

        // Update online users
        function updateOnlineUsers() {
            $.get('index.php?page=chat&action=getOnlineUsers', {
                room_id: ROOM_ID
            }, function(response) {
                if (response.success) {
                    const count = response.users.length;
                    if (count > 0) {
                        $('#onlineCount').html(` • <i class="fas fa-circle text-success" style="font-size: 8px;"></i> ${count} online`);
                    }
                }
            }, 'json');
        }

        // Reply to message
        function replyToMessage(messageId, messageText) {
            replyToMessageId = messageId;
            $('#replyContent').text(messageText.substring(0, 100) + (messageText.length > 100 ? '...' : ''));
            $('#replyBar').addClass('active');
            $('#messageInput').focus();
        }

        // Cancel reply
        function cancelReply() {
            replyToMessageId = null;
            $('#replyBar').removeClass('active');
        }

        // Edit message
        function editMessage(messageId, currentMessage) {
            const newMessage = prompt('Chỉnh sửa tin nhắn:', currentMessage);
            if (newMessage && newMessage.trim() !== '' && newMessage !== currentMessage) {
                $.post('index.php?page=chat&action=editMessage', {
                    message_id: messageId,
                    message: newMessage.trim()
                }, function(response) {
                    if (response.success) {
                        // Reload messages
                        loadMessages();
                    } else {
                        alert(response.message || 'Không thể chỉnh sửa tin nhắn');
                    }
                }, 'json');
            }
        }

        // Delete message
        function deleteMessage(messageId) {
            if (confirm('Bạn có chắc muốn xóa tin nhắn này?')) {
                $.post('index.php?page=chat&action=deleteMessage', {
                    message_id: messageId
                }, function(response) {
                    if (response.success) {
                        // Remove message from UI
                        $(`.message-group[data-message-id="${messageId}"]`).fadeOut(300, function() {
                            $(this).remove();
                        });
                    } else {
                        alert(response.message || 'Không thể xóa tin nhắn');
                    }
                }, 'json');
            }
        }

        // Mark all as read
        function markAllAsRead() {
            $.post('index.php?page=chat&action=markAllAsRead', {
                room_id: ROOM_ID
            });
        }

        // Handle file select
        function handleFileSelect(event) {
            const file = event.target.files[0];
            if (!file) return;

            // Validate file size (10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert('File quá lớn! Kích thước tối đa là 10MB');
                return;
            }

            // Show loading
            const loadingMsg = $('<div class="message-group my-message"><div class="message-content"><div class="message-bubble"><i class="fas fa-spinner fa-spin"></i> Đang upload...</div></div></div>');
            $('#messagesArea').append(loadingMsg);
            scrollToBottom();

            // Upload file
            const formData = new FormData();
            formData.append('file', file);
            formData.append('room_id', ROOM_ID);

            $.ajax({
                url: 'index.php?page=chat&action=uploadFile',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    loadingMsg.remove();
                    
                    if (response.success) {
                        // Send message with file
                        $.post('index.php?page=chat&action=sendMessage', {
                            room_id: ROOM_ID,
                            message: file.name,
                            message_type: response.file_type,
                            file_url: response.file_url,
                            file_name: response.file_name,
                            file_size: response.file_size
                        }, function(msgResponse) {
                            if (msgResponse.success) {
                                $('#messagesArea').append(createMessageHTML(msgResponse.message));
                                lastMessageId = msgResponse.message.id;
                                scrollToBottom();
                            }
                        }, 'json');
                    } else {
                        alert(response.message || 'Không thể upload file');
                    }
                },
                error: function() {
                    loadingMsg.remove();
                    alert('Có lỗi xảy ra khi upload file');
                }
            });

            // Reset input
            event.target.value = '';
        }

        // Show image modal
        function showImageModal(imageUrl) {
            $('#modalImage').attr('src', imageUrl);
            new bootstrap.Modal($('#imageModal')).show();
        }

        // Toggle emoji picker
        function toggleEmojiPicker() {
            const container = $('#emojiPickerContainer');
            
            if (container.hasClass('active')) {
                container.removeClass('active');
            } else {
                // Load emoji picker if not loaded
                if (container.is(':empty')) {
                    const emojis = ['😀', '😃', '😄', '😁', '😆', '😅', '🤣', '😂', '🙂', '🙃', '😉', '😊', '😇', '🥰', '😍', '🤩', '😘', '😗', '😚', '😙', '😋', '😛', '😜', '🤪', '😝', '🤑', '🤗', '🤭', '🤫', '🤔', '🤐', '🤨', '😐', '😑', '😶', '😏', '😒', '🙄', '😬', '🤥', '😌', '😔', '😪', '🤤', '😴', '👍', '👎', '👌', '✌️', '🤞', '🤟', '🤘', '🤙', '👈', '👉', '👆', '👇', '☝️', '✋', '🤚', '🖐', '🖖', '👋', '🤝', '💪', '🙏', '✍️', '💅', '🤳', '💃', '🕺', '❤️', '🧡', '💛', '💚', '💙', '💜', '🖤', '💔', '❣️', '💕', '💞', '💓', '💗', '💖', '💘', '💝', '🔥', '✨', '💫', '⭐', '🌟', '💯', '✅', '❌'];
                    
                    const emojiHTML = emojis.map(emoji => 
                        `<button class="btn btn-sm" onclick="insertEmoji('${emoji}')" style="font-size: 20px; padding: 5px;">${emoji}</button>`
                    ).join('');
                    
                    container.html(`
                        <div style="background: white; border-radius: 10px; padding: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.2); max-width: 300px; max-height: 200px; overflow-y: auto;">
                            ${emojiHTML}
                        </div>
                    `);
                }
                container.addClass('active');
            }
        }

        // Insert emoji
        function insertEmoji(emoji) {
            const input = $('#messageInput');
            const cursorPos = input[0].selectionStart;
            const text = input.val();
            const newText = text.substring(0, cursorPos) + emoji + text.substring(cursorPos);
            input.val(newText);
            input.focus();
            
            // Set cursor position after emoji
            const newPos = cursorPos + emoji.length;
            input[0].setSelectionRange(newPos, newPos);
            
            handleTyping();
            $('#emojiPickerContainer').removeClass('active');
        }

        // Close emoji picker when clicking outside
        $(document).on('click', function(event) {
            if (!$(event.target).closest('.input-btn, .emoji-picker-container').length) {
                $('#emojiPickerContainer').removeClass('active');
            }
        });

        // Auto resize textarea
        function autoResizeTextarea() {
            const textarea = $('#messageInput');
            textarea.css('height', 'auto');
            textarea.css('height', Math.min(textarea[0].scrollHeight, 120) + 'px');
        }

        $('#messageInput').on('input', autoResizeTextarea);

        // Scroll to bottom
        function scrollToBottom(smooth = true) {
            const messagesArea = $('#messagesArea')[0];
            if (smooth) {
                messagesArea.scrollTo({
                    top: messagesArea.scrollHeight,
                    behavior: 'smooth'
                });
            } else {
                messagesArea.scrollTop = messagesArea.scrollHeight;
            }
        }

        // Toggle members sidebar
        function toggleMembersSidebar() {
            $('#membersSidebar').toggleClass('show');
        }

        // Search messages
        function searchMessages() {
            const keyword = prompt('Nhập từ khóa tìm kiếm:');
            if (keyword && keyword.trim()) {
                $.get('index.php?page=chat&action=searchMessages', {
                    room_id: ROOM_ID,
                    keyword: keyword.trim()
                }, function(response) {
                    if (response.success) {
                        if (response.messages.length > 0) {
                            displayMessages(response.messages);
                        } else {
                            alert('Không tìm thấy kết quả nào');
                        }
                    } else {
                        alert(response.message || 'Không thể tìm kiếm');
                    }
                }, 'json');
            }
        }

        // Show room info
   // Show room info
function showRoomInfo() {
    const roomInfo = `
        <div class="text-center mb-3">
            <div class="room-avatar-header mx-auto mb-3" style="width: 100px; height: 100px; font-size: 48px; cursor: default;">
                <?php if (!empty($room['avatar']) && file_exists($room['avatar'])): ?>
                    <img src="<?= htmlspecialchars($room['avatar']) ?>" alt="<?= htmlspecialchars($room['name']) ?>">
                <?php else: ?>
                    <i class="fas fa-hashtag"></i>
                <?php endif; ?>
            </div>
            <h4><?= htmlspecialchars($room['name']) ?></h4>
        </div>
        <table class="table table-sm">
            <tr>
                <th width="40%">Mô tả:</th>
                <td><?= htmlspecialchars($room['description'] ?? 'Không có') ?></td>
            </tr>
            <tr>
                <th>Loại phòng:</th>
                <td><span class="badge bg-primary"><?= $room['type'] ?></span></td>
            </tr>
            <tr>
                <th>Thành viên:</th>
                <td><?= $room['member_count'] ?> người</td>
            </tr>
            <tr>
                <th>Người tạo:</th>
                <td><?= htmlspecialchars($room['creator_name'] ?? 'Unknown') ?></td>
            </tr>
            <tr>
                <th>Ngày tạo:</th>
                <td><?= date('d/m/Y H:i', strtotime($room['created_at'])) ?></td>
            </tr>
        </table>
    `;
    
    // Tạo modal
    const modal = `
        <div class="modal fade" id="roomInfoModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-info-circle"></i> Thông tin phòng</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        ${roomInfo}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Xóa modal cũ nếu có
    $('#roomInfoModal').remove();
    
    // Thêm modal mới
    $('body').append(modal);
    
    // Hiển thị modal
    new bootstrap.Modal($('#roomInfoModal')).show();
}


        // Mute room
        function muteRoom() {
            if (confirm('Tắt thông báo cho phòng này?')) {
                alert('Chức năng đang phát triển');
            }
        }

        // Leave room
        function leaveRoom() {
            if (confirm('Bạn có chắc muốn rời khỏi phòng này?')) {
                $.post('index.php?page=chat&action=leaveRoom', {
                    room_id: ROOM_ID
                }, function(response) {
                    if (response.success) {
                        alert('Đã rời phòng');
                        location.href = 'index.php?page=chat';
                    } else {
                        alert(response.message || 'Không thể rời phòng');
                    }
                }, 'json');
            }
        }

        // Utility functions
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, m => map[m]);
        }
function checkPendingMembers() {
    $.get('index.php?page=chat&action=getPendingMembers', {
        room_id: ROOM_ID
    }, function(response) {
        if (response.success && response.pending_members.length > 0) {
            $('#pendingCount').text(response.pending_members.length).show();
        } else {
            $('#pendingCount').hide();
        }
    }, 'json');
}
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }

        // Update last seen when leaving page
        $(window).on('beforeunload', function() {
            updateTypingStatus(false);
            $.post('index.php?page=chat&action=markAllAsRead', {
                room_id: ROOM_ID
            });
        });

        // Handle visibility change
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                updateTypingStatus(false);
            } else {
                markAllAsRead();
            }
        });
    </script>
</body>
</html>
