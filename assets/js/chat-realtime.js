/**
 * CHAT REALTIME HANDLER
 * Xử lý realtime chat với long polling
 */

class ChatRealtime {
    constructor(roomId, userId) {
        this.roomId = roomId;
        this.userId = userId;
        this.lastMessageId = 0;
        this.pollInterval = null;
        this.typingTimeout = null;
        this.isTyping = false;
        this.POLL_DELAY = 2000; // 2 seconds
    }
    
    /**
     * Khởi động polling
     */
    start() {
        this.loadInitialMessages();
        this.startPolling();
        this.setupEventListeners();
    }
    
    /**
     * Dừng polling
     */
    stop() {
        if (this.pollInterval) {
            clearInterval(this.pollInterval);
        }
        this.updateTypingStatus(false);
    }
    
    /**
     * Load tin nhắn ban đầu
     */
    loadInitialMessages() {
        $.get('index.php?page=chat&action=getMessages', {
            room_id: this.roomId,
            limit: 50
        }, (response) => {
            if (response.success && response.messages.length > 0) {
                response.messages.forEach(msg => {
                    this.displayMessage(msg);
                    if (msg.id > this.lastMessageId) {
                        this.lastMessageId = msg.id;
                    }
                });
                this.scrollToBottom();
            }
        }, 'json');
    }
    
    /**
     * Bắt đầu polling tin nhắn mới
     */
    startPolling() {
        this.pollInterval = setInterval(() => {
            this.pollNewMessages();
            this.updateTypingIndicator();
            this.updateOnlineUsers();
        }, this.POLL_DELAY);
    }
    
    /**
     * Poll tin nhắn mới
     */
    pollNewMessages() {
        $.get('index.php?page=chat&action=getNewMessages', {
            room_id: this.roomId,
            last_message_id: this.lastMessageId
        }, (response) => {
            if (response.success && response.messages.length > 0) {
                response.messages.forEach(msg => {
                    this.displayMessage(msg);
                    this.lastMessageId = msg.id;
                    
                    // Play notification sound
                    if (msg.user_id != this.userId) {
                        this.playNotificationSound();
                    }
                });
                this.scrollToBottom();
            }
        }, 'json');
    }
    
    /**
     * Hiển thị tin nhắn
     */
    displayMessage(msg) {
        // Implementation from previous code
        // ...
    }
    
    /**
     * Gửi tin nhắn
     */
    sendMessage(message, messageType = 'TEXT', fileData = null, replyToId = null) {
        const data = {
            room_id: this.roomId,
            message: message,
            message_type: messageType,
            reply_to_id: replyToId
        };
        
        if (fileData) {
            Object.assign(data, fileData);
        }
        
        $.post('index.php?page=chat&action=sendMessage', data, (response) => {
            if (response.success) {
                this.displayMessage(response.message);
                this.scrollToBottom();
            } else {
                alert(response.message || 'Không thể gửi tin nhắn');
            }
        }, 'json');
    }
    
    /**
     * Cập nhật typing status
     */
    updateTypingStatus(isTyping) {
        $.post('index.php?page=chat&action=updateTypingStatus', {
            room_id: this.roomId,
            is_typing: isTyping ? 1 : 0
        });
    }
    
    /**
     * Cập nhật typing indicator
     */
    updateTypingIndicator() {
        $.get('index.php?page=chat&action=getTypingUsers', {
            room_id: this.roomId
        }, (response) => {
            if (response.success && response.users.length > 0) {
                const names = response.users.map(u => u.name).join(', ');
                $('#typingIndicator').html(`
                    ${names} đang nhập
                    <span class="typing-dots">
                        <span></span><span></span><span></span>
                    </span>
                `).show();
            } else {
                $('#typingIndicator').hide();
            }
        }, 'json');
    }
    
    /**
     * Cập nhật danh sách online
     */
    updateOnlineUsers() {
        $.get('index.php?page=chat&action=getOnlineUsers', {
            room_id: this.roomId
        }, (response) => {
            if (response.success) {
                response.users.forEach(user => {
                    $(`.member-item[data-user-id="${user.id}"] .online-status`)
                        .removeClass('offline').addClass('online');
                });
            }
        }, 'json');
    }
    
    /**
     * Scroll to bottom
     */
    scrollToBottom(smooth = true) {
        const container = $('#chatMessages');
        if (smooth) {
            container.animate({
                scrollTop: container[0].scrollHeight
            }, 300);
        } else {
            container.scrollTop(container[0].scrollHeight);
        }
    }
    
    /**
     * Play notification sound
     */
    playNotificationSound() {
        const audio = new Audio('assets/sounds/notification.mp3');
        audio.volume = 0.5;
        audio.play().catch(() => {
            // Ignore if autoplay is blocked
        });
    }
    
    /**
     * Setup event listeners
     */
    setupEventListeners() {
        // Typing indicator
        $('#messageInput').on('input', () => {
            if (!this.isTyping) {
                this.isTyping = true;
                this.updateTypingStatus(true);
            }
            
            clearTimeout(this.typingTimeout);
            this.typingTimeout = setTimeout(() => {
                this.isTyping = false;
                this.updateTypingStatus(false);
            }, 1000);
        });
        
        // Page visibility
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                this.stop();
            } else {
                this.start();
            }
        });
    }
}

// Export for use
window.ChatRealtime = ChatRealtime;
