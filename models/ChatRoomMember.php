<?php
require_once __DIR__ . '/../config/database.php';

class ChatRoomMember {
    private $db;

    public function __construct() {
        try {
            $database = new Database();
            $this->db = $database->getConnection();
        } catch (Exception $e) {
            error_log("ChatRoomMember constructor error: " . $e->getMessage());
            throw new Exception("Không thể kết nối database");
        }
    }

    /** ================================
     *  THÊM THÀNH VIÊN VÀO PHÒNG
     *  ================================ */
    public function addMember($roomId, $userId, $role = 'MEMBER') {
        try {
            // Kiểm tra đã là thành viên chưa
            if ($this->isMember($roomId, $userId)) {
                return true;
            }

            $stmt = $this->db->prepare("INSERT INTO chat_room_members 
                                        (room_id, user_id, role, joined_at, is_banned, is_muted)
                                        VALUES (:room_id, :user_id, :role, NOW(), 0, 0)");
            return $stmt->execute([
                ':room_id' => $roomId,
                ':user_id' => $userId,
                ':role' => $role
            ]);
        } catch (Exception $e) {
            error_log("addMember error: " . $e->getMessage());
            return false;
        }
    }

    /** ================================
     *  XÓA THÀNH VIÊN KHỎI PHÒNG
     *  =============================== */
    public function removeMember($roomId, $userId) {
        try {
            $stmt = $this->db->prepare("DELETE FROM chat_room_members 
                                        WHERE room_id = :room_id AND user_id = :user_id");
            return $stmt->execute([':room_id' => $roomId, ':user_id' => $userId]);
        } catch (Exception $e) {
            error_log("removeMember error: " . $e->getMessage());
            return false;
        }
    }

    /** ================================
     *  LẤY DANH SÁCH THÀNH VIÊN
     *  ================================ */
    public function getMembers($roomId) {
    try {
        $stmt = $this->db->prepare("SELECT 
                    m.*, 
                    u.name, 
                    u.email, 
                    u.avatar, 
                    u.status AS user_status,
                    u.last_login,
                    CASE 
                        WHEN u.last_login >= DATE_SUB(NOW(), INTERVAL 5 MINUTE) THEN 1 
                        ELSE 0 
                    END AS is_online
                FROM chat_room_members m
                INNER JOIN users u ON m.user_id = u.id
                WHERE m.room_id = :room_id AND m.is_banned = 0
                ORDER BY m.role DESC, m.joined_at ASC");
        $stmt->bindParam(':room_id', $roomId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("getMembers error: " . $e->getMessage());
        return [];
    }
}


    /** ================================
     *  KIỂM TRA LÀ THÀNH VIÊN
     *  ================================ */
    public function isMember($roomId, $userId) {
        try {
            $stmt = $this->db->prepare("SELECT id FROM chat_room_members 
                                        WHERE room_id = :room_id AND user_id = :user_id AND is_banned = 0");
            $stmt->execute([':room_id' => $roomId, ':user_id' => $userId]);
            return $stmt->fetch() !== false;
        } catch (Exception $e) {
            error_log("isMember error: " . $e->getMessage());
            return false;
        }
    }

    /** ================================
     *  KIỂM TRA LÀ ADMIN
     *  ================================ */
    public function isAdmin($roomId, $userId) {
        try {
            $stmt = $this->db->prepare("SELECT id FROM chat_room_members 
                                        WHERE room_id = :room_id AND user_id = :user_id AND role = 'ADMIN'");
            $stmt->execute([':room_id' => $roomId, ':user_id' => $userId]);
            return $stmt->fetch() !== false;
        } catch (Exception $e) {
            error_log("isAdmin error: " . $e->getMessage());
            return false;
        }
    }

    /** ================================
     *  KIỂM TRA BỊ TẮT TIẾNG
     *  ================================ */
    public function isMuted($roomId, $userId) {
        try {
            $sql = "SELECT is_muted FROM chat_room_members 
                    WHERE room_id = ? AND user_id = ? AND is_muted = 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$roomId, $userId]);
            return $stmt->fetch() !== false;
        } catch (PDOException $e) {
            error_log("Check muted error: " . $e->getMessage());
            return false;
        }
    }

    /** ================================
     *  CẬP NHẬT LAST_SEEN
     *  ================================ */
    public function updateLastSeen($roomId, $userId) {
        try {
            $stmt = $this->db->prepare("UPDATE chat_room_members 
                                        SET last_seen = NOW()
                                        WHERE room_id = :room_id AND user_id = :user_id");
            return $stmt->execute([':room_id' => $roomId, ':user_id' => $userId]);
        } catch (Exception $e) {
            error_log("updateLastSeen error: " . $e->getMessage());
            return false;
        }
    }

    /** ================================
     *  TẮT/BẬT TIẾNG THÀNH VIÊN
     *  ================================ */
    public function toggleMute($roomId, $userId, $isMuted) {
        try {
            $stmt = $this->db->prepare("UPDATE chat_room_members 
                                        SET is_muted = :muted
                                        WHERE room_id = :room_id AND user_id = :user_id");
            return $stmt->execute([
                ':muted' => $isMuted ? 1 : 0,
                ':room_id' => $roomId,
                ':user_id' => $userId
            ]);
        } catch (Exception $e) {
            error_log("toggleMute error: " . $e->getMessage());
            return false;
        }
    }
}
