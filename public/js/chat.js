/**
 * Chat Module - Advanced Features
 */

class ChatApp {
    constructor(roomId, userId) {
        this.roomId = roomId;
        this.userId = userId;
        this.lastMessageId = 0;
        this.isTyping = false;
        this.typingTimeout = null;
        this.pollingInterval = null;
        this.replyToId = null;
        
        this.init();
    }

    init() {
        this.bindEvents();
        this.startPolling();
        this.loadLastMessages();
    }

    bindEvents() {
        // Gửi tin nhắn
        $('#messageForm').on('submit', (e) => this.sendMessage(e));
        
        // Typing indicator
        $('#messageInput').on('input', () => this.handleTyping());
        
        // Reply message
        $(document).on('click', '.reply-btn', (e) => this.replyMessage(e));
        $('#cancelReplyBtn').on('click', () => this.cancelReply());
        
        // Delete message
        $(document).on('click', '.delete-btn', (e) => this.deleteMessage(e));
        
        // Edit message
        $(document).on('click', '.edit-btn', (e) => this.editMessage(e));
        
        // Reaction
        $(document).on('click', '.reaction-btn', (e) => this.addReaction(e));
        
        // File upload
        $('#attachBtn').on('click', () => $('#fileInput').click());
        $('#fileInput').on('change', (e) => this.handleFileUpload(e));
        
        // Context menu
        $(document).on('contextmenu', '.message', (e) => this.showContextMenu(e));
        $(document).on('click', () => this.hideContextMenu());
        
        // Auto-resize textarea
        $('#messageInput').on('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
        
        // Scroll to bottom on load
        this.scrollToBottom();
    }

    async sendMessage(e) {
        e.preventDefault();
        
        const message = $('#messageInput').val().trim();
        if (!message) return;
        
        const formData = new FormData();
        formData.append('room_id', this.roomId);
        formData.append('message', message);
        
        if (this.replyToId) {
            formData.append('reply_to_id', this.replyToId);
        }
        
        try {
            const response = await $.ajax({
                url: 'index.php?page=chat&action=sendMessage',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json'
            });
            
            if (response.success) {
                $('#messageInput').val('').css('height', 'auto');
                this.cancelReply();
                this.appendMessage(response.message);
                this.scrollToBottom();
                this.lastMessageId = response.message.id;
            } else {
                this.showError(response.message);
            }
        } catch (error) {
            this.showError('Có lỗi xảy ra khi gửi tin nhắn');
        }
    }

    startPolling() {
        this.pollingInterval = setInterval(() => {
            this.fetchNewMessages();
        }, 2000);
    }

    stopPolling() {
        if (this.pollingInterval) {
            clearInterval(this.pollingInterval);
        }
    }

    async fetchNewMessages() {
        try {
            const response = await $.ajax({
                url: 'index.php?page=chat&action=getNewMessages',
                method: 'GET',
                data: {
                    room_id: this.roomId,
                    last_message_id: this.lastMessageId
                },
                dataType: 'json'
            });
            
            if (response.success && response.messages.length > 0) {
                response.messages.forEach(msg => {
                    this.appendMessage(msg);
                    this.lastMessageId = msg.id;
                });
                this.scrollToBottom();
            }
        } catch (error) {
            console.error('Polling error:', error);
        }
    }

    appendMessage(msg) {
        const isOwn = msg.user_id == this.userId;
        const messageHtml = this.buildMessageHtml(msg, isOwn);
        $('#chatMessages').append(messageHtml);
    }

    buildMessageHtml(msg, isOwn) {
        let html = `<div class="message ${isOwn ? 'own' : ''}" data-message-id="${msg.id}">`;
        
        if (!isOwn) {
            html += `<img src="${msg.user_avatar || 'assets/images/default-avatar.png'}" class="message-avatar">`;
        }
        
        html += '<div class="message-content">';
        
        if (!isOwn) {
            html += `<div class="message-sender">${this.escapeHtml(msg.username)}</div>`;
        }
        
        // Reply preview
        if (msg.reply_to_id) {
            html += `<div class="quote-message">Trả lời tin nhắn...</div>`;
        }
        
        html += `<div class="message-bubble">`;
        html += this.formatMessageContent(msg);
        html += `</div>`;
        
        // Reactions
        if (msg.reactions && msg.reactions.length > 0) {
            html += '<div class="message-reactions">';
            msg.reactions.forEach(r => {
                html += `<span class="reaction-item">${r.reaction_type} ${r.count}</span>`;
            });
            html += '</div>';
        }
        
        html += `<div class="message-time">${this.formatTime(msg.created_at)}`;
        if (msg.is_edited) {
            html += ` <span class="text-muted">(đã chỉnh sửa)</span>`;
        }
        html += `</div>`;
        
        // Message actions
        if (isOwn) {
            html += `
                <div class="message-actions">
                    <button class="edit-btn" data-id="${msg.id}"><i class="fas fa-edit"></i></button>
                    <button class="delete-btn" data-id="${msg.id}"><i class="fas fa-trash"></i></button>
                </div>
            `;
        } else {
            html += `
                <div class="message-actions">
                                      <button class="reply-btn" data-id="${msg.id}"><i class="fas fa-reply"></i></button>
                    <button class="reaction-btn" data-id="${msg.id}"><i class="fas fa-smile"></i></button>
                </div>
            `;
        }
        
        html += '</div></div>';
        return html;
    }

    formatMessageContent(msg) {
        if (msg.message_type === 'TEXT') {
            return this.escapeHtml(msg.message).replace(/\n/g, '<br>');
        } else if (msg.message_type === 'IMAGE') {
            let html = `<img src="${this.escapeHtml(msg.file_url)}" class="message-image" onclick="window.open(this.src)">`;
            if (msg.message) {
                html += `<p class="mt-2 mb-0">${this.escapeHtml(msg.message)}</p>`;
            }
            return html;
        } else if (msg.message_type === 'FILE') {
            return `
                <div>
                    <i class="fas fa-file"></i>
                    <a href="${this.escapeHtml(msg.file_url)}" download class="text-white">
                        ${this.escapeHtml(msg.file_name)}
                    </a>
                    <small>(${this.formatFileSize(msg.file_size)})</small>
                </div>
            `;
        }
        return '';
    }

    handleTyping() {
        if (!this.isTyping) {
            this.isTyping = true;
            this.sendTypingStatus(true);
        }
        
        clearTimeout(this.typingTimeout);
        this.typingTimeout = setTimeout(() => {
            this.isTyping = false;
            this.sendTypingStatus(false);
        }, 2000);
    }

    async sendTypingStatus(isTyping) {
        try {
            await $.ajax({
                url: 'index.php?page=chat&action=typingStatus',
                method: 'POST',
                data: {
                    room_id: this.roomId,
                    is_typing: isTyping ? 1 : 0
                }
            });
        } catch (error) {
            console.error('Typing status error:', error);
        }
    }

    replyMessage(e) {
        const messageId = $(e.currentTarget).data('id');
        const messageElement = $(`.message[data-message-id="${messageId}"]`);
        const messageText = messageElement.find('.message-bubble').text().trim();
        
        this.replyToId = messageId;
        $('#replyToId').val(messageId);
        $('#replyContent').text(messageText.substring(0, 50) + '...');
        $('#replyPreview').show();
        $('#messageInput').focus();
    }

    cancelReply() {
        this.replyToId = null;
        $('#replyToId').val('');
        $('#replyPreview').hide();
    }

    async deleteMessage(e) {
        const messageId = $(e.currentTarget).data('id');
        
        if (!confirm('Bạn có chắc muốn xóa tin nhắn này?')) return;
        
        try {
            const response = await $.ajax({
                url: 'index.php?page=chat&action=deleteMessage',
                method: 'POST',
                data: { message_id: messageId },
                dataType: 'json'
            });
            
            if (response.success) {
                $(`.message[data-message-id="${messageId}"]`).fadeOut(300, function() {
                    $(this).remove();
                });
                this.showSuccess('Đã xóa tin nhắn');
            } else {
                this.showError(response.message);
            }
        } catch (error) {
            this.showError('Có lỗi xảy ra khi xóa tin nhắn');
        }
    }

    async editMessage(e) {
        const messageId = $(e.currentTarget).data('id');
        const messageElement = $(`.message[data-message-id="${messageId}"]`);
        const messageBubble = messageElement.find('.message-bubble');
        const currentText = messageBubble.text().trim();
        
        const newText = prompt('Chỉnh sửa tin nhắn:', currentText);
        if (!newText || newText === currentText) return;
        
        try {
            const response = await $.ajax({
                url: 'index.php?page=chat&action=editMessage',
                method: 'POST',
                data: {
                    message_id: messageId,
                    message: newText
                },
                dataType: 'json'
            });
            
            if (response.success) {
                messageBubble.html(this.escapeHtml(newText).replace(/\n/g, '<br>'));
                messageElement.find('.message-time').append(' <span class="text-muted">(đã chỉnh sửa)</span>');
                this.showSuccess('Đã cập nhật tin nhắn');
            } else {
                this.showError(response.message);
            }
        } catch (error) {
            this.showError('Có lỗi xảy ra khi chỉnh sửa tin nhắn');
        }
    }

    async addReaction(e) {
        const messageId = $(e.currentTarget).data('id');
        const reactions = ['👍', '❤️', '😂', '😮', '😢', '🎉'];
        
        // Show reaction picker
        const reactionHtml = reactions.map(r => 
            `<span class="emoji-item" data-reaction="${r}">${r}</span>`
        ).join('');
        
        const picker = $(`<div class="emoji-picker show">${reactionHtml}</div>`);
        $('body').append(picker);
        
        picker.css({
            top: $(e.currentTarget).offset().top - 50,
            left: $(e.currentTarget).offset().left
        });
        
        picker.find('.emoji-item').on('click', async function() {
            const reaction = $(this).data('reaction');
            picker.remove();
            
            try {
                const response = await $.ajax({
                    url: 'index.php?page=chat&action=addReaction',
                    method: 'POST',
                    data: {
                        message_id: messageId,
                        reaction_type: reaction
                    },
                    dataType: 'json'
                });
                
                if (response.success) {
                    // Update reaction display
                    const messageElement = $(`.message[data-message-id="${messageId}"]`);
                    let reactionsDiv = messageElement.find('.message-reactions');
                    
                    if (reactionsDiv.length === 0) {
                        reactionsDiv = $('<div class="message-reactions"></div>');
                        messageElement.find('.message-bubble').after(reactionsDiv);
                    }
                    
                    // Add or update reaction
                    const existingReaction = reactionsDiv.find(`[data-reaction="${reaction}"]`);
                    if (existingReaction.length > 0) {
                        const count = parseInt(existingReaction.text().match(/\d+/)[0]) + 1;
                        existingReaction.text(`${reaction} ${count}`);
                    } else {
                        reactionsDiv.append(`<span class="reaction-item" data-reaction="${reaction}">${reaction} 1</span>`);
                    }
                }
            } catch (error) {
                console.error('Reaction error:', error);
            }
        });
        
        // Close picker when clicking outside
        setTimeout(() => {
            $(document).one('click', () => picker.remove());
        }, 100);
    }

    async handleFileUpload(e) {
        const file = e.target.files[0];
        if (!file) return;
        
        // Validate file size (max 10MB)
        if (file.size > 10 * 1024 * 1024) {
            this.showError('File không được vượt quá 10MB');
            return;
        }
        
        // Show preview
        const preview = $(`
            <div class="file-preview">
                <div class="file-preview-info">
                    <strong>${this.escapeHtml(file.name)}</strong>
                    <div class="text-muted">${this.formatFileSize(file.size)}</div>
                </div>
                <span class="file-preview-remove"><i class="fas fa-times"></i></span>
            </div>
        `);
        
        $('#replyPreview').before(preview);
        
        preview.find('.file-preview-remove').on('click', () => {
            preview.remove();
            $('#fileInput').val('');
        });
        
        // Upload file
        const formData = new FormData();
        formData.append('file', file);
        formData.append('room_id', this.roomId);
        
        try {
            this.showLoading();
            
            const response = await $.ajax({
                url: 'index.php?page=chat&action=uploadFile',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json'
            });
            
            this.hideLoading();
            
            if (response.success) {
                // Send message with file
                const fileMessage = {
                    room_id: this.roomId,
                    message: '',
                    message_type: file.type.startsWith('image/') ? 'IMAGE' : 'FILE',
                    file_url: response.file_url,
                    file_name: file.name,
                    file_size: file.size
                };
                
                const msgResponse = await $.ajax({
                    url: 'index.php?page=chat&action=sendMessage',
                    method: 'POST',
                    data: fileMessage,
                    dataType: 'json'
                });
                
                if (msgResponse.success) {
                    this.appendMessage(msgResponse.message);
                    this.scrollToBottom();
                    preview.remove();
                    $('#fileInput').val('');
                }
            } else {
                this.showError(response.message);
            }
        } catch (error) {
            this.hideLoading();
            this.showError('Có lỗi xảy ra khi tải file lên');
        }
    }

    showContextMenu(e) {
        e.preventDefault();
        
        const messageId = $(e.currentTarget).data('message-id');
        const isOwn = $(e.currentTarget).hasClass('own');
        
        const menu = $(`
            <div class="context-menu show" style="left: ${e.pageX}px; top: ${e.pageY}px;">
                <div class="context-menu-item reply-btn" data-id="${messageId}">
                    <i class="fas fa-reply"></i> Trả lời
                </div>
                <div class="context-menu-item copy-btn" data-id="${messageId}">
                    <i class="fas fa-copy"></i> Sao chép
                </div>
                ${isOwn ? `
                    <div class="context-menu-item edit-btn" data-id="${messageId}">
                        <i class="fas fa-edit"></i> Chỉnh sửa
                    </div>
                    <div class="context-menu-item delete-btn" data-id="${messageId}">
                        <i class="fas fa-trash"></i> Xóa
                    </div>
                ` : ''}
                <div class="context-menu-item report-btn" data-id="${messageId}">
                    <i class="fas fa-flag"></i> Báo cáo
                </div>
            </div>
        `);
        
        $('.context-menu').remove();
        $('body').append(menu);
        
        menu.find('.copy-btn').on('click', () => {
            const text = $(`.message[data-message-id="${messageId}"]`).find('.message-bubble').text();
            navigator.clipboard.writeText(text);
            this.showSuccess('Đã sao chép');
            menu.remove();
        });
    }

    hideContextMenu() {
        $('.context-menu').remove();
    }

    async loadLastMessages() {
        try {
            const response = await $.ajax({
                url: 'index.php?page=chat&action=getMessages',
                method: 'GET',
                data: { room_id: this.roomId, limit: 50 },
                dataType: 'json'
            });
            
            if (response.success && response.messages.length > 0) {
                response.messages.forEach(msg => {
                    this.lastMessageId = Math.max(this.lastMessageId, msg.id);
                });
            }
        } catch (error) {
            console.error('Load messages error:', error);
        }
    }

    scrollToBottom(smooth = false) {
        const chatMessages = $('#chatMessages');
        if (smooth) {
            chatMessages.animate({ scrollTop: chatMessages[0].scrollHeight }, 300);
        } else {
            chatMessages.scrollTop(chatMessages[0].scrollHeight);
        }
    }

    escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }

    formatTime(datetime) {
        const date = new Date(datetime);
        const now = new Date();
        const diff = now - date;
        
        if (diff < 60000) { // < 1 minute
            return 'Vừa xong';
        } else if (diff < 3600000) { // < 1 hour
            return Math.floor(diff / 60000) + ' phút trước';
        } else if (diff < 86400000) { // < 1 day
            return date.getHours().toString().padStart(2, '0') + ':' + 
                   date.getMinutes().toString().padStart(2, '0');
        } else {
            return date.getDate() + '/' + (date.getMonth() + 1) + ' ' +
                   date.getHours().toString().padStart(2, '0') + ':' + 
                   date.getMinutes().toString().padStart(2, '0');
        }
    }

    formatFileSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1048576) return (bytes / 1024).toFixed(2) + ' KB';
        return (bytes / 1048576).toFixed(2) + ' MB';
    }

    showSuccess(message) {
        this.showToast(message, 'success');
    }

    showError(message) {
        this.showToast(message, 'danger');
    }

    showToast(message, type) {
        const toast = $(`
            <div class="toast-notification ${type}">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                ${message}
            </div>
        `);
        
        $('body').append(toast);
        
        setTimeout(() => {
            toast.addClass('show');
        }, 100);
        
        setTimeout(() => {
            toast.removeClass('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    showLoading() {
        const loader = $(`
            <div class="loading-overlay">
                <div class="loading-spinner"></div>
            </div>
        `);
        $('body').append(loader);
    }

    hideLoading() {
        $('.loading-overlay').remove();
    }

    destroy() {
        this.stopPolling();
        $(document).off('click contextmenu');
    }
}

// Toast notification styles
const toastStyles = `
<style>
.toast-notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px 20px;
    border-radius: 8px;
    color: white;
    font-weight: 500;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    z-index: 9999;
    opacity: 0;
    transform: translateX(400px);
    transition: all 0.3s ease;
}

.toast-notification.show {
    opacity: 1;
    transform: translateX(0);
}

.toast-notification.success {
    background: #28a745;
}

.toast-notification.danger {
    background: #dc3545;
}

.toast-notification i {
    margin-right: 8px;
}

.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}
</style>
`;

$('head').append(toastStyles);

// Export
window.ChatApp = ChatApp;
