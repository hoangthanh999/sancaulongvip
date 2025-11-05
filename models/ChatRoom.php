<?php
require_once __DIR__ . '/../config/database.php';

class ChatRoom {
    private $db;

    public function __construct() {
        try {
            $database = new Database();
            $this->db = $database->getConnection();
        } catch (Exception $e) {
            error_log("ChatRoom constructor error: " . $e->getMessage());
            throw new Exception("Không thể kết nối database");
        }
    }

    /** ================================
     *  LẤY DANH SÁCH PHÒNG CỦA USER (CÓ UNREAD COUNT)
     *  ================================ */
    public function getUserRoomsWithUnread($userId) {
        try {
            $sql = "SELECT 
                        r.id, r.name, r.description, r.type, r.avatar, r.status,
                        r.created_by, r.created_at, r.updated_at,
                        creator.name AS creator_name,
                        m.role AS user_role, m.joined_at, m.last_seen,
                        (SELECT COUNT(*) FROM chat_room_members WHERE room_id = r.id AND is_banned = 0) AS member_count,
                        (SELECT COUNT(*) FROM chat_messages WHERE room_id = r.id AND is_deleted = 0) AS message_count,
                        (SELECT message FROM chat_messages WHERE room_id = r.id AND is_deleted = 0 ORDER BY created_at DESC LIMIT 1) AS last_message,
                        (SELECT created_at FROM chat_messages WHERE room_id = r.id AND is_deleted = 0 ORDER BY created_at DESC LIMIT 1) AS last_message_time,
                        (SELECT COUNT(*) 
                         FROM chat_messages cm
                         LEFT JOIN chat_message_reads cmr ON cm.id = cmr.message_id AND cmr.user_id = :user_id
                         WHERE cm.room_id = r.id 
                         AND cm.user_id != :user_id2
                         AND cmr.id IS NULL 
                         AND cm.is_deleted = 0
                        ) AS unread_count
                    FROM chat_room_members m
                    INNER JOIN chat_rooms r ON m.room_id = r.id
                    LEFT JOIN users creator ON r.created_by = creator.id
                    WHERE m.user_id = :user_id3
                    AND m.is_banned = 0
                    AND r.status = 'ACTIVE'
                    ORDER BY last_message_time DESC, r.updated_at DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':user_id2', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':user_id3', $userId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getUserRoomsWithUnread error: " . $e->getMessage());
            return [];
        }
    }

    /** ================================
     *  LẤY THÔNG TIN PHÒNG THEO ID
     *  ================================ */
    public function getById($roomId) {
        try {
            $stmt = $this->db->prepare("SELECT 
                        r.*, creator.name AS creator_name, creator.email AS creator_email,
                        (SELECT COUNT(*) FROM chat_room_members WHERE room_id = r.id AND is_banned = 0) AS member_count
                    FROM chat_rooms r
                    LEFT JOIN users creator ON r.created_by = creator.id
                    WHERE r.id = :id AND r.status != 'DELETED'");
            $stmt->bindParam(':id', $roomId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getById error: " . $e->getMessage());
            return null;
        }
    }

    /** ================================
     *  LẤY DANH SÁCH PHÒNG CÔNG KHAI
     *  ================================ */
    public function getPublicRooms($limit = 20) {
        try {
            $limit = min(max((int)$limit, 1), 50);
            $stmt = $this->db->prepare("SELECT 
                        r.*, creator.name AS creator_name,
                        (SELECT COUNT(*) FROM chat_room_members WHERE room_id = r.id AND is_banned = 0) AS member_count
                    FROM chat_rooms r
                    LEFT JOIN users creator ON r.created_by = creator.id
                    WHERE r.type = 'PUBLIC' AND r.status = 'ACTIVE' AND r.is_locked = 0
                    ORDER BY r.updated_at DESC
                    LIMIT :limit");
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getPublicRooms error: " . $e->getMessage());
            return [];
        }
    }

    /** ================================
     *  TẠO PHÒNG CHAT MỚI (CÓ AVATAR)
     *  ================================ */
    public function create($data) {
        try {
            if (empty($data['name']) || empty($data['created_by'])) {
                throw new InvalidArgumentException("Thiếu tên phòng hoặc người tạo");
            }

            $this->db->beginTransaction();

            // ✅ THÊM AVATAR VÀO QUERY
            $sql = "INSERT INTO chat_rooms 
                    (name, description, type, avatar, created_by, status, max_members, created_at, updated_at)
                    VALUES (:name, :description, :type, :avatar, :created_by, 'ACTIVE', :max_members, NOW(), NOW())";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':name' => $data['name'],
                ':description' => $data['description'] ?? null,
                ':type' => $data['type'] ?? 'PUBLIC',
                ':avatar' => $data['avatar'] ?? null, // ✅ THÊM AVATAR
                ':created_by' => $data['created_by'],
                ':max_members' => $data['max_members'] ?? 100
            ]);

            $roomId = $this->db->lastInsertId();

            // Thêm người tạo vào phòng với role ADMIN
            $stmt = $this->db->prepare("INSERT INTO chat_room_members (room_id, user_id, role, joined_at, is_banned)
                                        VALUES (:room_id, :user_id, 'ADMIN', NOW(), 0)");
            $stmt->execute([':room_id' => $roomId, ':user_id' => $data['created_by']]);

            $this->db->commit();
            return $roomId;
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("create error: " . $e->getMessage());
            return false;
        }
    }

    /** ================================
     *  CẬP NHẬT THÔNG TIN PHÒNG (BAO GỒM AVATAR)
     *  ================================ */
    public function update($roomId, $data) {
        try {
            $updates = [];
            $params = [':id' => $roomId];

            if (isset($data['name'])) {
                $updates[] = "name = :name";
                $params[':name'] = $data['name'];
            }

            if (isset($data['description'])) {
                $updates[] = "description = :description";
                $params[':description'] = $data['description'];
            }

            if (isset($data['avatar'])) {
                $updates[] = "avatar = :avatar";
                $params[':avatar'] = $data['avatar'];
            }

            if (isset($data['max_members'])) {
                $updates[] = "max_members = :max_members";
                $params[':max_members'] = $data['max_members'];
            }

            if (empty($updates)) {
                return false;
            }

            $updates[] = "updated_at = NOW()";
            $sql = "UPDATE chat_rooms SET " . implode(', ', $updates) . " WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($params);
        } catch (Exception $e) {
            error_log("update error: " . $e->getMessage());
            return false;
        }
    }

    /** ================================
     *  XÓA AVATAR PHÒNG
     *  ================================ */
    public function deleteAvatar($roomId) {
        try {
            // Lấy đường dẫn avatar cũ
            $room = $this->getById($roomId);
            if ($room && !empty($room['avatar']) && file_exists($room['avatar'])) {
                unlink($room['avatar']); // Xóa file
            }

            // Cập nhật database
            $stmt = $this->db->prepare("UPDATE chat_rooms SET avatar = NULL, updated_at = NOW() WHERE id = :id");
            return $stmt->execute([':id' => $roomId]);
        } catch (Exception $e) {
            error_log("deleteAvatar error: " . $e->getMessage());
            return false;
        }
    }
}
