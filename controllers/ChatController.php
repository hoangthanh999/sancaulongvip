<?php
require_once 'models/ChatRoom.php';
require_once 'models/ChatMessage.php';
require_once 'models/ChatRoomMember.php';

class ChatController {
    private $chatRoom;
    private $chatMessage;
    private $chatRoomMember;
    private $db;

    public function __construct() {
        $this->chatRoom = new ChatRoom();
        $this->chatMessage = new ChatMessage();
        $this->chatRoomMember = new ChatRoomMember();
           $database = new Database();
        $this->db = $database->getConnection();
    }

    /** ================================
     *  TRANG CHỦ CHAT - DANH SÁCH PHÒNG
     *  ================================ */
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $userId = $_SESSION['user_id'];
        
        // Lấy danh sách phòng của user với unread count
        $rooms = $this->chatRoom->getUserRoomsWithUnread($userId);
        
        // Lấy danh sách phòng công khai
        $publicRooms = $this->chatRoom->getPublicRooms(10);

        require_once 'views/chat/index.php';
    }

    /** ================================
     *  TRANG PHÒNG CHAT CỤ THỂ
     *  ================================ */
    public function room() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $roomId = $_GET['id'] ?? 0;
        $userId = $_SESSION['user_id'];

        // Kiểm tra quyền truy cập
        if (!$this->chatRoomMember->isMember($roomId, $userId)) {
            $_SESSION['error'] = 'Bạn không có quyền truy cập phòng này';
            header('Location: index.php?page=chat');
            exit;
        }

        // Lấy thông tin phòng
        $room = $this->chatRoom->getById($roomId);
        if (!$room) {
            $_SESSION['error'] = 'Phòng chat không tồn tại';
            header('Location: index.php?page=chat');
            exit;
        }

        // Lấy danh sách thành viên
        $members = $this->chatRoomMember->getMembers($roomId);

        // Cập nhật last_seen
        $this->chatRoomMember->updateLastSeen($roomId, $userId);

        require_once 'views/chat/room.php';
    }

    /** ================================
     *  API - LẤY DANH SÁCH TIN NHẮN
     *  ================================ */
    public function getMessages() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $roomId = $_GET['room_id'] ?? 0;
        $limit = $_GET['limit'] ?? 50;
        $userId = $_SESSION['user_id'];

        // Kiểm tra quyền
        if (!$this->chatRoomMember->isMember($roomId, $userId)) {
            echo json_encode(['success' => false, 'message' => 'Không có quyền truy cập']);
            exit;
        }

        $messages = $this->chatMessage->getByRoomId($roomId, $limit);

        echo json_encode([
            'success' => true,
            'messages' => $messages
        ]);
    }

    /** ================================
     *  API - LẤY TIN NHẮN MỚI (POLLING)
     *  ================================ */
    public function getNewMessages() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $roomId = $_GET['room_id'] ?? 0;
        $lastMessageId = $_GET['last_message_id'] ?? 0;
        $userId = $_SESSION['user_id'];

        // Kiểm tra quyền
        if (!$this->chatRoomMember->isMember($roomId, $userId)) {
            echo json_encode(['success' => false, 'message' => 'Không có quyền truy cập']);
            exit;
        }

        $messages = $this->chatMessage->getNewMessages($roomId, $lastMessageId);

        echo json_encode([
            'success' => true,
            'messages' => $messages
        ]);
    }

    /** ================================
     *  API - GỬI TIN NHẮN
     *  ================================ */
    public function sendMessage() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $userId = $_SESSION['user_id'];
        $roomId = $_POST['room_id'] ?? 0;
        $message = trim($_POST['message'] ?? '');
        $messageType = $_POST['message_type'] ?? 'TEXT';
        $replyToId = $_POST['reply_to_id'] ?? null;

        // Validate
        if (empty($roomId)) {
            echo json_encode(['success' => false, 'message' => 'Thiếu room_id']);
            exit;
        }

        if (empty($message) && $messageType === 'TEXT') {
            echo json_encode(['success' => false, 'message' => 'Tin nhắn không được để trống']);
            exit;
        }

        // Kiểm tra quyền
        if (!$this->chatRoomMember->isMember($roomId, $userId)) {
            echo json_encode(['success' => false, 'message' => 'Không có quyền gửi tin nhắn']);
            exit;
        }

        // Kiểm tra bị mute
        if ($this->chatRoomMember->isMuted($roomId, $userId)) {
            echo json_encode(['success' => false, 'message' => 'Bạn đã bị tắt tiếng trong phòng này']);
            exit;
        }

        // Chuẩn bị dữ liệu
        $data = [
            'room_id' => $roomId,
            'user_id' => $userId,
            'message' => $message,
            'message_type' => $messageType,
            'reply_to_id' => $replyToId
        ];

        // Nếu có file
        if ($messageType !== 'TEXT') {
            $data['file_url'] = $_POST['file_url'] ?? null;
            $data['file_name'] = $_POST['file_name'] ?? null;
            $data['file_size'] = $_POST['file_size'] ?? null;
        }

        $result = $this->chatMessage->send($data);

        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => $result
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Không thể gửi tin nhắn']);
        }
    }

    /** ================================
     *  API - SỬA TIN NHẮN
     *  ================================ */
    public function editMessage() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $userId = $_SESSION['user_id'];
        $messageId = $_POST['message_id'] ?? 0;
        $newMessage = trim($_POST['message'] ?? '');

        if (empty($messageId) || empty($newMessage)) {
            echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
            exit;
        }

        $result = $this->chatMessage->update($messageId, $userId, $newMessage);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Đã cập nhật tin nhắn' : 'Không thể cập nhật'
        ]);
    }

    /** ================================
     *  API - XÓA TIN NHẮN
     *  ================================ */
    public function deleteMessage() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $userId = $_SESSION['user_id'];
        $messageId = $_POST['message_id'] ?? 0;

        if (empty($messageId)) {
            echo json_encode(['success' => false, 'message' => 'Thiếu message_id']);
            exit;
        }

        $result = $this->chatMessage->delete($messageId, $userId);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Đã xóa tin nhắn' : 'Không thể xóa'
        ]);
    }

    /** ================================
     *  API - ĐÁNH DẤU TẤT CẢ ĐÃ ĐỌC
     *  ================================ */
    public function markAllAsRead() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false]);
            exit;
        }

        $roomId = $_POST['room_id'] ?? 0;
        $userId = $_SESSION['user_id'];

        if (empty($roomId)) {
            echo json_encode(['success' => false, 'message' => 'Thiếu room_id']);
            exit;
        }

        $result = $this->chatMessage->markAllAsRead($roomId, $userId);

        echo json_encode(['success' => $result]);
    }

    /** ================================
     *  API - THÊM REACTION
     *  ================================ */
    public function addReaction() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $userId = $_SESSION['user_id'];
        $messageId = $_POST['message_id'] ?? 0;
        $reactionType = $_POST['reaction_type'] ?? '';

        if (empty($messageId) || empty($reactionType)) {
            echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
            exit;
        }

        $result = $this->chatMessage->addReaction($messageId, $userId, $reactionType);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Đã thêm reaction' : 'Không thể thêm reaction'
        ]);
    }

    /** ================================
     *  API - XÓA REACTION
     *  ================================ */
    public function removeReaction() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $userId = $_SESSION['user_id'];
        $messageId = $_POST['message_id'] ?? 0;
        $reactionType = $_POST['reaction_type'] ?? '';

        if (empty($messageId) || empty($reactionType)) {
            echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
            exit;
        }

        $result = $this->chatMessage->removeReaction($messageId, $userId, $reactionType);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Đã xóa reaction' : 'Không thể xóa reaction'
        ]);
    }

    /** ================================
     *  API - LẤY REACTIONS CỦA TIN NHẮN
     *  ================================ */
    public function getReactions() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $messageIds = $_GET['message_ids'] ?? '';
        
        if (empty($messageIds)) {
            echo json_encode(['success' => false, 'message' => 'Thiếu message_ids']);
            exit;
        }

        // Hỗ trợ nhiều message IDs
        $ids = explode(',', $messageIds);
        $reactions = [];

        foreach ($ids as $id) {
            $reactions[$id] = $this->chatMessage->getReactions($id);
        }

        echo json_encode([
            'success' => true,
            'reactions' => $reactions
        ]);
    }

    /** ================================
     *  API - TÌM KIẾM TIN NHẮN
     *  ================================ */
    public function searchMessages() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $roomId = $_GET['room_id'] ?? 0;
        $keyword = trim($_GET['keyword'] ?? '');
        $userId = $_SESSION['user_id'];

        if (empty($roomId) || empty($keyword)) {
            echo json_encode(['success' => false, 'message' => 'Thiếu dữ liệu']);
            exit;
        }

        // Kiểm tra quyền
        if (!$this->chatRoomMember->isMember($roomId, $userId)) {
            echo json_encode(['success' => false, 'message' => 'Không có quyền truy cập']);
            exit;
        }

        $messages = $this->chatMessage->search($roomId, $keyword, 20);

        echo json_encode([
            'success' => true,
            'messages' => $messages
        ]);
    }

    /** ================================
     *  API - UPLOAD FILE
     *  ================================ */
    public function uploadFile() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        if (!isset($_FILES['file'])) {
            echo json_encode(['success' => false, 'message' => 'Không có file được upload']);
            exit;
        }

        $file = $_FILES['file'];
        $roomId = $_POST['room_id'] ?? 0;
        $userId = $_SESSION['user_id'];

        // Kiểm tra quyền
        if (!$this->chatRoomMember->isMember($roomId, $userId)) {
            echo json_encode(['success' => false, 'message' => 'Không có quyền upload']);
            exit;
        }

        // Validate file
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 
                         'application/pdf', 'application/msword', 
                         'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        $maxSize = 10 * 1024 * 1024; // 10MB

        if (!in_array($file['type'], $allowedTypes)) {
            echo json_encode(['success' => false, 'message' => 'Loại file không được hỗ trợ']);
            exit;
        }

        if ($file['size'] > $maxSize) {
            echo json_encode(['success' => false, 'message' => 'File quá lớn (tối đa 10MB)']);
            exit;
        }

        // Upload file
        $uploadDir = 'uploads/chat/' . date('Y/m/');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $filepath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            $fileType = strpos($file['type'], 'image') !== false ? 'IMAGE' : 'FILE';
            
            echo json_encode([
                'success' => true,
                'file_url' => '/' . $filepath,
                'file_name' => $file['name'],
                'file_size' => $file['size'],
                'file_type' => $fileType
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Không thể upload file']);
        }
    }

    /** ================================
     *  API - CẬP NHẬT TYPING STATUS
     *  ================================ */
    public function updateTypingStatus() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false]);
            exit;
        }

        $roomId = $_POST['room_id'] ?? 0;
        $userId = $_SESSION['user_id'];
        $isTyping = $_POST['is_typing'] ?? 0;

        if (empty($roomId)) {
            echo json_encode(['success' => false]);
            exit;
        }

        try {
            $database = new Database();
            $db = $database->getConnection();

            if ($isTyping) {
                // Insert hoặc update
                $stmt = $db->prepare("INSERT INTO chat_typing_status (room_id, user_id, is_typing, updated_at)
                                     VALUES (:room_id, :user_id, 1, NOW())
                                     ON DUPLICATE KEY UPDATE is_typing = 1, updated_at = NOW()");
            } else {
                // Xóa
                $stmt = $db->prepare("DELETE FROM chat_typing_status 
                                     WHERE room_id = :room_id AND user_id = :user_id");
            }

            $stmt->execute([':room_id' => $roomId, ':user_id' => $userId]);
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            error_log("updateTypingStatus error: " . $e->getMessage());
            echo json_encode(['success' => false]);
        }
    }

    /** ================================
     *  API - LẤY DANH SÁCH ĐANG NHẬP
     *  ================================ */
    public function getTypingUsers() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'users' => []]);
            exit;
        }

        $roomId = $_GET['room_id'] ?? 0;
        $userId = $_SESSION['user_id'];

        if (empty($roomId)) {
            echo json_encode(['success' => false, 'users' => []]);
            exit;
        }

        try {
            $database = new Database();
            $db = $database->getConnection();

            $stmt = $db->prepare("SELECT u.id, u.name
                                 FROM chat_typing_status t
                                 INNER JOIN users u ON t.user_id = u.id
                                 WHERE t.room_id = :room_id 
                                 AND t.user_id != :user_id
                                 AND t.is_typing = 1
                                 AND t.updated_at >= DATE_SUB(NOW(), INTERVAL 5 SECOND)");
            $stmt->execute([':room_id' => $roomId, ':user_id' => $userId]);
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode(['success' => true, 'users' => $users]);
        } catch (Exception $e) {
            error_log("getTypingUsers error: " . $e->getMessage());
            echo json_encode(['success' => false, 'users' => []]);
        }
    }

    /** ================================
     *  API - LẤY DANH SÁCH ONLINE
     *  ================================ */
    public function getOnlineUsers() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'users' => []]);
            exit;
        }

        $roomId = $_GET['room_id'] ?? 0;

        if (empty($roomId)) {
            echo json_encode(['success' => false, 'users' => []]);
            exit;
        }

        try {
            $database = new Database();
            $db = $database->getConnection();

            $stmt = $db->prepare("SELECT u.id, u.name, u.avatar
                                 FROM chat_room_members m
                                 INNER JOIN users u ON m.user_id = u.id
                                 WHERE m.room_id = :room_id
                                 AND u.last_login >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)");
            $stmt->execute([':room_id' => $roomId]);
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode(['success' => true, 'users' => $users]);
        } catch (Exception $e) {
            error_log("getOnlineUsers error: " . $e->getMessage());
            echo json_encode(['success' => false, 'users' => []]);
        }
    }

    /** ================================
     *  TẠO PHÒNG MỚI
     *  ================================ */
   /** ================================
 *  TẠO PHÒNG MỚI
 *  ================================ */
public function createRoom() {
    // ✅ KIỂM TRA ĐĂNG NHẬP
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?page=login');
        exit;
    }

    // ✅ PHÂN BIỆT GET VÀ POST
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // ✅ HIỂN THỊ FORM TẠO PHÒNG
        require_once 'views/chat/create.php';
        return;
    }

    // ✅ XỬ LÝ POST REQUEST (TẠO PHÒNG)
    header('Content-Type: application/json');

    // ✅ LOG REQUEST
    error_log("=== CREATE ROOM POST REQUEST ===");
    error_log("POST: " . print_r($_POST, true));
    error_log("FILES: " . print_r($_FILES, true));
    error_log("SESSION USER: " . ($_SESSION['user_id'] ?? 'NOT SET'));
    
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $type = $_POST['type'] ?? 'PUBLIC';
    $maxMembers = intval($_POST['max_members'] ?? 100);
    $userId = $_SESSION['user_id'];

    error_log("📝 Parsed data: name='$name' (" . mb_strlen($name) . " chars), type='$type', max='$maxMembers'");

    // ✅ VALIDATE NAME
    if (empty($name)) {
        error_log("❌ Name is empty");
        echo json_encode(['success' => false, 'message' => 'Tên phòng không được để trống']);
        exit;
    }

    if (mb_strlen($name) < 3) {
        error_log("❌ Name too short: " . mb_strlen($name) . " chars");
        echo json_encode(['success' => false, 'message' => 'Tên phòng phải có ít nhất 3 ký tự']);
        exit;
    }

    // ✅ XỬ LÝ UPLOAD AVATAR
    $avatarPath = null;
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/chat_rooms/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileExtension = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($fileExtension, $allowedExtensions)) {
            error_log("❌ Invalid file type: " . $fileExtension);
            echo json_encode(['success' => false, 'message' => 'Chỉ chấp nhận file ảnh (jpg, png, gif, webp)']);
            exit;
        }

        if ($_FILES['avatar']['size'] > 2 * 1024 * 1024) {
            error_log("❌ File too large: " . $_FILES['avatar']['size']);
            echo json_encode(['success' => false, 'message' => 'Kích thước file quá lớn (tối đa 2MB)']);
            exit;
        }

        $fileName = 'room_' . uniqid() . '_' . time() . '.' . $fileExtension;
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $targetPath)) {
            $avatarPath = $targetPath;
            error_log("✅ Avatar uploaded: " . $avatarPath);
        } else {
            error_log("❌ Failed to move uploaded file");
        }
    }

    // ✅ TẠO PHÒNG
    error_log("🏗️ Creating room...");
    $roomId = $this->chatRoom->create([
        'name' => $name,
        'description' => $description,
        'type' => $type,
        'avatar' => $avatarPath,
        'created_by' => $userId,
        'max_members' => $maxMembers
    ]);

    if ($roomId) {
        error_log("✅ Room created successfully: ID=" . $roomId);
        echo json_encode([
            'success' => true,
            'message' => 'Tạo phòng thành công',
            'room_id' => $roomId
        ]);
    } else {
        error_log("❌ Failed to create room");
        
        // Xóa avatar nếu tạo phòng thất bại
        if ($avatarPath && file_exists($avatarPath)) {
            unlink($avatarPath);
            error_log("🗑️ Deleted avatar: " . $avatarPath);
        }
        
        echo json_encode(['success' => false, 'message' => 'Không thể tạo phòng']);
    }
}


    
   
    /** ================================
     *  RỜI PHÒNG
     *  ================================ */
    public function leaveRoom() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $roomId = $_POST['room_id'] ?? 0;
        $userId = $_SESSION['user_id'];

        if (empty($roomId)) {
            echo json_encode(['success' => false, 'message' => 'Thiếu room_id']);
            exit;
        }

        // Không cho phép admin rời phòng nếu là người tạo
        if ($this->chatRoomMember->isAdmin($roomId, $userId)) {
            $room = $this->chatRoom->getById($roomId);
            if ($room && $room['created_by'] == $userId) {
                echo json_encode(['success' => false, 'message' => 'Admin không thể rời phòng. Vui lòng chuyển quyền admin trước.']);
                exit;
            }
        }

        $result = $this->chatRoomMember->removeMember($roomId, $userId);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Đã rời phòng' : 'Không thể rời phòng'
        ]);
    }

    /** ================================
     *  LẤY THÔNG TIN TIN NHẮN
     *  ================================ */
    public function getMessageById() {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        $messageId = $_GET['message_id'] ?? 0;
        
        if (empty($messageId)) {
            echo json_encode(['success' => false, 'message' => 'Thiếu message_id']);
            exit;
        }
        
        $message = $this->chatMessage->getMessageById($messageId);
        
        if ($message) {
            echo json_encode([
                'success' => true,
                'message' => $message
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Không tìm thấy tin nhắn'
            ]);
        }
    }
    // Thêm vào class ChatController

public function joinRoom() {
    header('Content-Type: application/json');
    
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
        return;
    }

    $room_id = $_POST['room_id'] ?? 0;
    $user_id = $_SESSION['user_id'];

    try {
        // ✅ Kiểm tra phòng có tồn tại không (KHÔNG CẦN chat_room_settings)
        $stmt = $this->db->prepare("
            SELECT * FROM chat_rooms 
            WHERE id = ? AND status = 'ACTIVE'
        ");
        $stmt->execute([$room_id]);
        $room = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$room) {
            echo json_encode(['success' => false, 'message' => 'Phòng không tồn tại']);
            return;
        }

        // ✅ Kiểm tra đã là thành viên chưa
        $stmt = $this->db->prepare("
            SELECT * FROM chat_room_members 
            WHERE room_id = ? AND user_id = ?
        ");
        $stmt->execute([$room_id, $user_id]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            if ($existing['is_banned']) {
                echo json_encode(['success' => false, 'message' => 'Bạn đã bị cấm khỏi phòng này']);
                return;
            }
            echo json_encode(['success' => true, 'message' => 'Bạn đã là thành viên của phòng']);
            return;
        }

        // ✅ Kiểm tra số lượng thành viên
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count 
            FROM chat_room_members 
            WHERE room_id = ? AND is_banned = 0
        ");
        $stmt->execute([$room_id]);
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        if ($count >= $room['max_members']) {
            echo json_encode(['success' => false, 'message' => 'Phòng đã đầy']);
            return;
        }

        // ✅ Phòng PUBLIC luôn tự động join
        $status = 'ACTIVE';
        $message = 'Tham gia phòng thành công';

        // ✅ Thêm thành viên
        $stmt = $this->db->prepare("
            INSERT INTO chat_room_members (room_id, user_id, role, joined_at, is_banned, is_muted)
            VALUES (?, ?, 'MEMBER', NOW(), 0, 0)
        ");
        $stmt->execute([$room_id, $user_id]);

        // ✅ Tạo system message
        $name = $_SESSION['name'] ?? 'User';
        $stmt = $this->db->prepare("
            INSERT INTO chat_messages (room_id, user_id, message, message_type, created_at)
            VALUES (?, ?, ?, 'SYSTEM', NOW())
        ");
        $stmt->execute([
            $room_id, 
            $user_id, 
            $name . ' đã tham gia phòng'
        ]);

        echo json_encode([
            'success' => true, 
            'message' => $message
        ]);

    } catch (PDOException $e) {
        error_log("joinRoom error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()]);
    }
}
// Thông báo cho admin về yêu cầu tham gia
/** ================================
 *  API - LẤY DANH SÁCH PHÒNG CỦA TÔI (CHO WIDGET)
 *  ================================ */
public function getMyRooms() {
    header('Content-Type: application/json');

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $userId = $_SESSION['user_id'];
    
    try {
        // Lấy danh sách phòng với unread count
        $rooms = $this->chatRoom->getUserRoomsWithUnread($userId);
        
        // Tính tổng unread
        $totalUnread = array_sum(array_column($rooms, 'unread_count'));
        
        echo json_encode([
            'success' => true,
            'rooms' => $rooms,
            'total_unread' => $totalUnread
        ]);
    } catch (Exception $e) {
        error_log("getMyRooms error: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'Không thể tải danh sách phòng'
        ]);
    }
}

// Lấy danh sách thành viên chờ phê duyệt
public function getPendingMembers() {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
            return;
        }

        $room_id = $_GET['room_id'] ?? 0;
        $user_id = $_SESSION['user_id'];

        try {
            // Kiểm tra quyền admin
            $stmt = $this->db->prepare("
                SELECT role FROM chat_room_members 
                WHERE room_id = ? AND user_id = ?
            ");
            $stmt->execute([$room_id, $user_id]);
            $member = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$member || !in_array($member['role'], ['OWNER', 'ADMIN'])) {
                echo json_encode(['success' => false, 'message' => 'Bạn không có quyền']);
                return;
            }

            // Lấy danh sách pending
            $stmt = $this->db->prepare("
                SELECT cm.*, u.name, u.email, u.avatar
                FROM chat_room_members cm
                JOIN users u ON cm.user_id = u.id
                WHERE cm.room_id = ? AND cm.status = 'PENDING'
                ORDER BY cm.joined_at DESC
            ");
            $stmt->execute([$room_id]);
            $pending = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode([
                'success' => true,
                'pending_members' => $pending
            ]);

        } catch (PDOException $e) {
            error_log("getPendingMembers error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()]);
        }
    }
// Phê duyệt thành viên
    public function approveMember() {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
            return;
        }

        $room_id = $_POST['room_id'] ?? 0;
        $member_user_id = $_POST['user_id'] ?? 0;
        $user_id = $_SESSION['user_id'];

        try {
            // Kiểm tra quyền admin
            $stmt = $this->db->prepare("
                SELECT role FROM chat_room_members 
                WHERE room_id = ? AND user_id = ?
            ");
            $stmt->execute([$room_id, $user_id]);
            $member = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$member || !in_array($member['role'], ['OWNER', 'ADMIN'])) {
                echo json_encode(['success' => false, 'message' => 'Bạn không có quyền']);
                return;
            }

            // Cập nhật status
            $stmt = $this->db->prepare("
                UPDATE chat_room_members 
                SET status = 'ACTIVE', joined_at = NOW()
                WHERE room_id = ? AND user_id = ? AND status = 'PENDING'
            ");
            $stmt->execute([$room_id, $member_user_id]);

            if ($stmt->rowCount() > 0) {
                // Tạo system message
                $stmt = $this->db->prepare("
                    SELECT name FROM users WHERE id = ?
                ");
                $stmt->execute([$member_user_id]);
                $new_member = $stmt->fetch(PDO::FETCH_ASSOC);

                $stmt = $this->db->prepare("
                    INSERT INTO chat_messages (room_id, user_id, message, message_type, created_at)
                    VALUES (?, ?, ?, 'SYSTEM', NOW())
                ");
                $stmt->execute([
                    $room_id,
                    $member_user_id,
                    $new_member['name'] . ' đã được chấp nhận vào phòng'
                ]);

                echo json_encode(['success' => true, 'message' => 'Đã phê duyệt thành viên']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Không tìm thấy yêu cầu']);
            }

        } catch (PDOException $e) {
            error_log("approveMember error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()]);
        }
    }

// Từ chối thành viên
 public function rejectMember() {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
            return;
        }

        $room_id = $_POST['room_id'] ?? 0;
        $member_user_id = $_POST['user_id'] ?? 0;
        $user_id = $_SESSION['user_id'];

        try {
            // Kiểm tra quyền admin
            $stmt = $this->db->prepare("
                SELECT role FROM chat_room_members 
                WHERE room_id = ? AND user_id = ?
            ");
            $stmt->execute([$room_id, $user_id]);
            $member = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$member || !in_array($member['role'], ['OWNER', 'ADMIN'])) {
                echo json_encode(['success' => false, 'message' => 'Bạn không có quyền']);
                return;
            }

            // Xóa yêu cầu
            $stmt = $this->db->prepare("
                DELETE FROM chat_room_members 
                WHERE room_id = ? AND user_id = ? AND status = 'PENDING'
            ");
            $stmt->execute([$room_id, $member_user_id]);

            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Đã từ chối yêu cầu']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Không tìm thấy yêu cầu']);
            }

        } catch (PDOException $e) {
            error_log("rejectMember error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()]);
        }
    }

    // Phương thức notifyAdminsAboutJoinRequest
    private function notifyAdminsAboutJoinRequest($room_id, $user_id) {
        try {
            // Lấy danh sách admin
            $stmt = $this->db->prepare("
                SELECT cm.user_id, u.name
                FROM chat_room_members cm
                JOIN users u ON cm.user_id = u.id
                WHERE cm.room_id = ? AND cm.role IN ('OWNER', 'ADMIN')
            ");
            $stmt->execute([$room_id]);
            $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Lấy thông tin người yêu cầu
            $stmt = $this->db->prepare("SELECT name FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $requester = $stmt->fetch(PDO::FETCH_ASSOC);

            // Tạo thông báo cho mỗi admin (nếu có bảng notifications)
            // Bỏ qua nếu chưa có bảng này
            
        } catch (PDOException $e) {
            error_log("Error notifying admins: " . $e->getMessage());
        }
    }

    // View quản lý thành viên chờ duyệt
    public function managePendingMembers() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $room_id = $_GET['room_id'] ?? 0;
        
        require_once 'views/chat/pending-members.php';
    }
}

