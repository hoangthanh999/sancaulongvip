<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?page=login');
    exit;
}

$room_id = $_GET['room_id'] ?? 0;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý yêu cầu tham gia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .pending-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .pending-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
        }
        .pending-item {
            display: flex;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
            transition: all 0.3s;
        }
        .pending-item:hover {
            background: #f8f9fa;
        }
        .pending-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            margin-right: 15px;
        }
        .pending-info {
            flex: 1;
        }
        .pending-actions {
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>
    <div class="pending-container">
        <div class="pending-header">
            <button class="btn btn-light mb-3" onclick="history.back()">
                <i class="fas fa-arrow-left"></i> Quay lại
            </button>
            <h2><i class="fas fa-user-clock"></i> Yêu cầu tham gia</h2>
            <p class="mb-0">Phê duyệt hoặc từ chối các yêu cầu tham gia phòng</p>
        </div>

        <div class="pending-body" id="pendingList">
            <div class="text-center py-5">
                <i class="fas fa-spinner fa-spin fa-3x text-primary"></i>
                <p class="mt-3">Đang tải...</p>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const ROOM_ID = <?= $room_id ?>;

        $(document).ready(function() {
            loadPendingMembers();
            // Auto refresh every 10 seconds
            setInterval(loadPendingMembers, 10000);
        });

        function loadPendingMembers() {
            $.get('index.php?page=chat&action=getPendingMembers', {
                room_id: ROOM_ID
            }, function(response) {
                if (response.success) {
                    displayPendingMembers(response.pending_members);
                } else {
                    $('#pendingList').html(`
                        <div class="text-center py-5 text-danger">
                            <i class="fas fa-exclamation-circle fa-3x mb-3"></i>
                            <p>${response.message}</p>
                        </div>
                    `);
                }
            }, 'json');
        }

        function displayPendingMembers(members) {
            if (members.length === 0) {
                $('#pendingList').html(`
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-check-circle fa-3x mb-3"></i>
                        <p>Không có yêu cầu nào đang chờ phê duyệt</p>
                    </div>
                `);
                return;
            }

            let html = '';
            members.forEach(member => {
                const avatar = member.avatar || member.name.charAt(0).toUpperCase();
                const joinedDate = new Date(member.joined_at).toLocaleString('vi-VN');

                html += `
                    <div class="pending-item" id="pending-${member.user_id}">
                        <div class="pending-avatar">
                            ${avatar}
                        </div>
                        <div class="pending-info">
                            <h5 class="mb-1">${escapeHtml(member.name)}</h5>
                            <small class="text-muted">
                                <i class="fas fa-envelope"></i> ${escapeHtml(member.email)}<br>
                                <i class="fas fa-clock"></i> Yêu cầu lúc: ${joinedDate}
                            </small>
                        </div>
                        <div class="pending-actions">
                            <button class="btn btn-success" onclick="approveMember(${member.user_id})">
                                <i class="fas fa-check"></i> Chấp nhận
                            </button>
                            <button class="btn btn-danger" onclick="rejectMember(${member.user_id})">
                                <i class="fas fa-times"></i> Từ chối
                            </button>
                        </div>
                    </div>
                `;
            });

            $('#pendingList').html(html);
        }

        function approveMember(userId) {
            if (!confirm('Bạn có chắc muốn chấp nhận thành viên này?')) return;

            $.post('index.php?page=chat&action=approveMember', {
                room_id: ROOM_ID,
                user_id: userId
            }, function(response) {
                if (response.success) {
                    $(`#pending-${userId}`).fadeOut(300, function() {
                        $(this).remove();
                        loadPendingMembers();
                    });
                    alert(response.message);
                } else {
                    alert(response.message);
                }
            }, 'json');
        }

        function rejectMember(userId) {
            if (!confirm('Bạn có chắc muốn từ chối thành viên này?')) return;

            $.post('index.php?page=chat&action=rejectMember', {
                room_id: ROOM_ID,
                user_id: userId
            }, function(response) {
                if (response.success) {
                    $(`#pending-${userId}`).fadeOut(300, function() {
                        $(this).remove();
                        loadPendingMembers();
                    });
                    alert(response.message);
                } else {
                    alert(response.message);
                }
            }, 'json');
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
    </script>
</body>
</html>
