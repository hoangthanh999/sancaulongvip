<?php
// views/chat/widget.php
// Widget chat nhỏ gọn để nhúng vào dashboard
?>

<style>
.chat-widget {
    position: fixed;
    bottom: 0;
    right: 30px;
    width: 350px;
    max-height: 500px;
    background: white;
    border-radius: 15px 15px 0 0;
    box-shadow: 0 -5px 30px rgba(0,0,0,0.2);
    z-index: 1000;
    display: none;
    flex-direction: column;
}

.chat-widget.active {
    display: flex;
}

.chat-widget-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px 20px;
    border-radius: 15px 15px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
}

.chat-widget-body {
    flex: 1;
    overflow-y: auto;
    padding: 15px;
    max-height: 400px;
}

.chat-room-item {
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 8px;
    cursor: pointer;
    transition: all 0.3s;
    background: #f8f9fa;
}

.chat-room-item:hover {
    background: #e9ecef;
    transform: translateX(5px);
}

.chat-room-name {
    font-weight: 600;
    margin-bottom: 5px;
}

.chat-room-preview {
    font-size: 12px;
    color: #6c757d;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.chat-unread-badge {
    background: #dc3545;
    color: white;
    border-radius: 10px;
    padding: 2px 8px;
    font-size: 11px;
    font-weight: bold;
}

.chat-empty {
    text-align: center;
    padding: 40px 20px;
    color: #6c757d;
}

.chat-empty i {
    font-size: 48px;
    margin-bottom: 15px;
    opacity: 0.5;
}
</style>

<div class="chat-widget" id="chatWidget">
    <div class="chat-widget-header" onclick="toggleChatWidget()">
        <div>
            <strong><i class="fas fa-comments me-2"></i>Chat</strong>
        </div>
        <div>
            <span id="totalUnread" class="chat-unread-badge" style="display:none;">0</span>
            <button class="btn btn-sm btn-light ms-2" onclick="event.stopPropagation(); closeChatWidget()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    
    <div class="chat-widget-body" id="chatWidgetBody">
        <div class="chat-empty">
            <i class="fas fa-spinner fa-spin"></i>
            <p>Đang tải...</p>
        </div>
    </div>
    
    <div class="p-3 border-top">
        <a href="index.php?page=chat" class="btn btn-primary w-100">
            <i class="fas fa-plus me-2"></i>Xem tất cả
        </a>
    </div>
</div>

<script>
let chatWidgetOpen = false;

function toggleChatWidget() {
    chatWidgetOpen = !chatWidgetOpen;
    const widget = document.getElementById('chatWidget');
    
    if (chatWidgetOpen) {
        widget.classList.add('active');
        loadChatRooms();
    } else {
        widget.classList.remove('active');
    }
}

function closeChatWidget() {
    chatWidgetOpen = false;
    document.getElementById('chatWidget').classList.remove('active');
}

function loadChatRooms() {
    fetch('index.php?page=chat&action=getMyRooms', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayChatRooms(data.rooms);
            updateUnreadCount(data.total_unread);
        } else {
            document.getElementById('chatWidgetBody').innerHTML = `
                <div class="chat-empty">
                    <i class="fas fa-exclamation-circle"></i>
                    <p>${data.message || 'Không thể tải danh sách phòng'}</p>
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('chatWidgetBody').innerHTML = `
            <div class="chat-empty">
                <i class="fas fa-exclamation-triangle"></i>
                <p>Có lỗi xảy ra</p>
            </div>
        `;
    });
}

function displayChatRooms(rooms) {
    const body = document.getElementById('chatWidgetBody');
    
    if (rooms.length === 0) {
        body.innerHTML = `
            <div class="chat-empty">
                <i class="fas fa-inbox"></i>
                <p>Bạn chưa tham gia phòng nào</p>
                <a href="index.php?page=chat" class="btn btn-sm btn-primary mt-2">
                    <i class="fas fa-plus me-1"></i>Tạo phòng
                </a>
            </div>
        `;
        return;
    }
    
    let html = '';
    rooms.forEach(room => {
        html += `
            <div class="chat-room-item" onclick="window.location.href='index.php?page=chat&action=room&id=${room.id}'">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <div class="chat-room-name">
                            <i class="fas fa-hashtag"></i> ${escapeHtml(room.name)}
                        </div>
                        ${room.last_message ? `
                            <div class="chat-room-preview">
                                ${escapeHtml(room.last_message)}
                            </div>
                        ` : ''}
                    </div>
                    ${room.unread_count > 0 ? `
                        <span class="chat-unread-badge">${room.unread_count}</span>
                    ` : ''}
                </div>
            </div>
        `;
    });
    
    body.innerHTML = html;
}

function updateUnreadCount(count) {
    const badge = document.getElementById('totalUnread');
    if (count > 0) {
        badge.textContent = count;
        badge.style.display = 'inline-block';
    } else {
        badge.style.display = 'none';
    }
}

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

// Auto refresh every 30 seconds
setInterval(() => {
    if (chatWidgetOpen) {
        loadChatRooms();
    }
}, 30000);
</script>
