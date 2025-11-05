<?php
require_once __DIR__ . '/../config/database.php';

class ChatMessage {
    private $db;

    public function __construct() {
        try {
            $database = new Database();
            $this->db = $database->getConnection();
        } catch (Exception $e) {
            error_log("ChatMessage constructor error: " . $e->getMessage());
            throw new Exception("Không thể kết nối database");
        }
    }

    /** ===============================
     *  LẤY TIN NHẮN THEO PHÒNG
     *  =============================== */
    public function getByRoomId($roomId, $limit = 50) {
        try {
            $limit = min(max((int)$limit, 1), 100);
            $sql = "SELECT 
                        m.*, 
                        u.name AS name, 
                        u.email AS user_email, 
                        u.avatar AS user_avatar,
                        reply_msg.message AS reply_message,
                        reply_user.name AS reply_user_name
                    FROM chat_messages m
                    LEFT JOIN users u ON m.user_id = u.id
                    LEFT JOIN chat_messages reply_msg ON m.reply_to_id = reply_msg.id
                    LEFT JOIN users reply_user ON reply_msg.user_id = reply_user.id
                    WHERE m.room_id = :room_id AND m.is_deleted = 0
                    ORDER BY m.created_at ASC
                    LIMIT :limit";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':room_id', $roomId, PDO::PARAM_INT);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getByRoomId error: " . $e->getMessage());
            return [];
        }
    }

    /** ===============================
     *  LẤY TIN NHẮN MỚI SAU ID
     *  =============================== */
    public function getNewMessages($roomId, $lastMessageId) {
        try {
            $sql = "SELECT 
                        m.*, 
                        u.name AS name, 
                        u.email AS user_email, 
                        u.avatar AS user_avatar,
                        reply_msg.message AS reply_message,
                        reply_user.name AS reply_user_name
                    FROM chat_messages m
                    LEFT JOIN users u ON m.user_id = u.id
                    LEFT JOIN chat_messages reply_msg ON m.reply_to_id = reply_msg.id
                    LEFT JOIN users reply_user ON reply_msg.user_id = reply_user.id
                    WHERE m.room_id = :room_id 
                    AND m.id > :last_message_id 
                    AND m.is_deleted = 0
                    ORDER BY m.created_at ASC";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':room_id', $roomId, PDO::PARAM_INT);
            $stmt->bindParam(':last_message_id', $lastMessageId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getNewMessages error: " . $e->getMessage());
            return [];
        }
    }

    /** ===============================
     *  GỬI TIN NHẮN
     *  =============================== */
    public function send($data) {
        try {
            if (empty($data['room_id']) || empty($data['user_id']) || empty($data['message'])) {
                throw new InvalidArgumentException("Thiếu dữ liệu cần thiết");
            }

            $sql = "INSERT INTO chat_messages 
                    (room_id, user_id, message, message_type, file_url, file_name, file_size, reply_to_id, created_at)
                    VALUES (:room_id, :user_id, :message, :message_type, :file_url, :file_name, :file_size, :reply_to_id, NOW())";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':room_id' => $data['room_id'],
                ':user_id' => $data['user_id'],
                ':message' => $data['message'],
                ':message_type' => $data['message_type'] ?? 'TEXT',
                ':file_url' => $data['file_url'] ?? null,
                ':file_name' => $data['file_name'] ?? null,
                ':file_size' => $data['file_size'] ?? null,
                ':reply_to_id' => $data['reply_to_id'] ?? null
            ]);

            $id = $this->db->lastInsertId();
            
            // Lấy thông tin tin nhắn vừa gửi
            $stmt = $this->db->prepare("SELECT m.*, u.name AS name, u.email AS user_email, u.avatar AS user_avatar
                                        FROM chat_messages m
                                        LEFT JOIN users u ON m.user_id = u.id
                                        WHERE m.id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("send error: " . $e->getMessage());
            return false;
        }
    }

    /** ===============================
     *  ĐÁNH DẤU ĐÃ ĐỌC (1 TIN NHẮN)
     *  =============================== */
    public function markAsRead($messageId, $userId) {
        try {
            $stmt = $this->db->prepare("INSERT IGNORE INTO chat_message_reads (message_id, user_id, read_at)
                                        VALUES (:mid, :uid, NOW())");
            return $stmt->execute([':mid' => $messageId, ':uid' => $userId]);
        } catch (Exception $e) {
            error_log("markAsRead error: " . $e->getMessage());
            return false;
        }
    }

    /** ===============================
     *  ĐÁNH DẤU TẤT CẢ ĐÃ ĐỌC
     *  =============================== */
    public function markAllAsRead($roomId, $userId) {
        try {
            // Lấy tất cả message chưa đọc
            $sql = "SELECT m.id 
                    FROM chat_messages m
                    LEFT JOIN chat_message_reads r ON m.id = r.message_id AND r.user_id = :user_id
                    WHERE m.room_id = :room_id 
                    AND m.user_id != :user_id2
                    AND m.is_deleted = 0
                    AND r.id IS NULL";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':room_id' => $roomId,
                ':user_id' => $userId,
                ':user_id2' => $userId
            ]);
            $unreadIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

            if (empty($unreadIds)) {
                return true;
            }

            // Insert batch vào chat_message_reads
            $placeholders = implode(',', array_fill(0, count($unreadIds), '(?, ?, NOW())'));
            $insertSql = "INSERT IGNORE INTO chat_message_reads (message_id, user_id, read_at) VALUES $placeholders";
            $stmt = $this->db->prepare($insertSql);
            
            $params = [];
            foreach ($unreadIds as $msgId) {
                $params[] = $msgId;
                $params[] = $userId;
            }
            
            return $stmt->execute($params);
        } catch (Exception $e) {
            error_log("markAllAsRead error: " . $e->getMessage());
            return false;
        }
    }

    /** ===============================
     *  ĐẾM TIN NHẮN CHƯA ĐỌC
     *  =============================== */
    public function getUnreadCount($roomId, $userId) {
        try {
            $sql = "SELECT COUNT(*) AS unread_count
                    FROM chat_messages m
                    LEFT JOIN chat_message_reads r ON m.id = r.message_id AND r.user_id = :uid
                    WHERE m.room_id = :rid 
                    AND m.user_id != :uid2 
                    AND r.id IS NULL 
                    AND m.is_deleted = 0";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':uid' => $userId, ':uid2' => $userId, ':rid' => $roomId]);
            $r = $stmt->fetch(PDO::FETCH_ASSOC);
            return $r['unread_count'] ?? 0;
        } catch (Exception $e) {
            error_log("getUnreadCount error: " . $e->getMessage());
            return 0;
        }
    }

    /** ===============================
     *  THÊM REACTION
     *  =============================== */
    public function addReaction($messageId, $userId, $reactionType) {
        try {
            // Kiểm tra đã react chưa
            $check = $this->db->prepare("SELECT id FROM chat_reactions 
                                         WHERE message_id = :mid AND user_id = :uid AND reaction_type = :r");
            $check->execute([':mid' => $messageId, ':uid' => $userId, ':r' => $reactionType]);
            if ($check->fetch()) return true;

            $stmt = $this->db->prepare("INSERT INTO chat_reactions (message_id, user_id, reaction_type, created_at)
                                        VALUES (:mid, :uid, :r, NOW())");
            return $stmt->execute([':mid' => $messageId, ':uid' => $userId, ':r' => $reactionType]);
        } catch (Exception $e) {
            error_log("addReaction error: " . $e->getMessage());
            return false;
        }
    }

    /** ===============================
     *  XÓA REACTION
     *  =============================== */
    public function removeReaction($messageId, $userId, $reactionType) {
        try {
            $stmt = $this->db->prepare("DELETE FROM chat_reactions 
                                        WHERE message_id = :mid AND user_id = :uid AND reaction_type = :r");
            return $stmt->execute([':mid' => $messageId, ':uid' => $userId, ':r' => $reactionType]);
        } catch (Exception $e) {
            error_log("removeReaction error: " . $e->getMessage());
            return false;
        }
    }

    /** ===============================
     *  LẤY REACTIONS CỦA TIN NHẮN
     *  =============================== */
    public function getReactions($messageId) {
        try {
            $stmt = $this->db->prepare("SELECT r.reaction_type, COUNT(*) AS count,
                                               GROUP_CONCAT(u.name SEPARATOR ', ') AS user_names
                                        FROM chat_reactions r
                                        LEFT JOIN users u ON r.user_id = u.id
                                        WHERE r.message_id = :mid
                                        GROUP BY r.reaction_type");
            $stmt->bindParam(':mid', $messageId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getReactions error: " . $e->getMessage());
            return [];
        }
    }

    /** ===============================
     *  SỬA TIN NHẮN
     *  =============================== */
    public function update($messageId, $userId, $newMessage) {
        try {
            $stmt = $this->db->prepare("UPDATE chat_messages 
                                        SET message = :m, is_edited = 1, updated_at = NOW()
                                        WHERE id = :id AND user_id = :uid AND is_deleted = 0");
            return $stmt->execute([':m' => $newMessage, ':id' => $messageId, ':uid' => $userId]);
        } catch (Exception $e) {
            error_log("update error: " . $e->getMessage());
            return false;
        }
    }

    /** ===============================
     *  XÓA MỀM TIN NHẮN
     *  =============================== */
    public function delete($messageId, $userId) {
        try {
            $stmt = $this->db->prepare("UPDATE chat_messages 
                                        SET is_deleted = 1, updated_at = NOW()
                                        WHERE id = :id AND user_id = :uid");
            return $stmt->execute([':id' => $messageId, ':uid' => $userId]);
        } catch (Exception $e) {
            error_log("delete error: " . $e->getMessage());
            return false;
        }
    }

    /** ===============================
     *  TÌM KIẾM TIN NHẮN
     *  =============================== */
    public function search($roomId, $keyword, $limit = 20) {
        try {
            $limit = min(max((int)$limit, 1), 50);
            $stmt = $this->db->prepare("SELECT m.*, u.name AS name, u.email AS user_email, u.avatar AS user_avatar
                                        FROM chat_messages m
                                        LEFT JOIN users u ON m.user_id = u.id
                                        WHERE m.room_id = :rid AND m.message LIKE :kw AND m.is_deleted = 0
                                        ORDER BY m.created_at DESC LIMIT :limit");
            $kw = '%' . $keyword . '%';
            $stmt->bindParam(':rid', $roomId, PDO::PARAM_INT);
            $stmt->bindParam(':kw', $kw, PDO::PARAM_STR);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("search error: " . $e->getMessage());
            return [];
        }
    }

    /** ===============================
     *  LẤY TIN NHẮN THEO ID
     *  =============================== */
    public function getMessageById($messageId) {
        try {
            $stmt = $this->db->prepare("SELECT 
                        m.*,
                        u.name AS sender_name,
                        u.avatar AS sender_avatar,
                        reply.message AS reply_message,
                        reply_user.name AS reply_user_name
                    FROM chat_messages m
                    INNER JOIN users u ON m.user_id = u.id
                    LEFT JOIN chat_messages reply ON m.reply_to_id = reply.id
                    LEFT JOIN users reply_user ON reply.user_id = reply_user.id
                    WHERE m.id = :message_id");
            
            $stmt->bindParam(':message_id', $messageId, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getMessageById error: " . $e->getMessage());
            return null;
        }
    }
}
