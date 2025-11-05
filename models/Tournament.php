<?php
// models/Tournament.php
require_once 'config/database.php';

class Tournament {
    private $conn;
    private $table_name = "tournaments";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Lấy danh sách các giải đấu sắp tới (có thông tin sân & địa điểm).
     * Chỉ lấy giải đấu với status 'UPCOMING' hoặc 'ONGOING' để khớp với schema.
     */
    public function getUpcoming($limit = 5) {
        try {
            $sql = "SELECT 
                        t.id, 
                        t.name, 
                        t.description, 
                        t.start_date, 
                        t.end_date, 
                        t.status,
                        c.id AS court_id,
                        c.name AS court_name,
                        c.location AS court_location
                    FROM {$this->table_name} t
                    LEFT JOIN courts c ON t.court_id = c.id
                    WHERE (t.start_date >= CURDATE() 
                           OR t.status IN ('UPCOMING', 'ONGOING'))
                    ORDER BY t.start_date ASC
                    LIMIT :limit";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Lỗi lấy danh sách giải đấu sắp tới: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Lấy chi tiết một giải đấu (kèm thông tin sân).
     * Kiểm tra ID hợp lệ để tránh lỗi.
     */
    public function getById($id) {
        if (!is_numeric($id) || $id <= 0) {
            return false; // ID không hợp lệ
        }
        
        try {
            $sql = "SELECT 
                        t.id, 
                        t.name, 
                        t.description, 
                        t.start_date, 
                        t.end_date, 
                        t.status,
                        c.id AS court_id,
                        c.name AS court_name,
                        c.location AS court_location
                    FROM {$this->table_name} t
                    LEFT JOIN courts c ON t.court_id = c.id
                    WHERE t.id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Lỗi lấy chi tiết giải đấu: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Lấy danh sách trận đấu thuộc giải.
     */
    public function getMatches($tournamentId) {
        if (!is_numeric($tournamentId) || $tournamentId <= 0) {
            return []; // ID không hợp lệ
        }
        
        try {
            $sql = "SELECT m.id, m.match_date, m.round, m.score, 
                           m.team1id, m.team2id, m.winner_id
                    FROM tournament_matches m
                    WHERE m.tournament_id = :tid
                    ORDER BY m.match_date ASC, m.round ASC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':tid', $tournamentId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Lỗi lấy danh sách trận đấu: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Lấy danh sách giải thưởng của giải đấu.
     */
    public function getPrizes($tournamentId) {
        if (!is_numeric($tournamentId) || $tournamentId <= 0) {
            return []; // ID không hợp lệ
        }
        
        try {
            $sql = "SELECT id, name, description, value
                    FROM tournament_prizes
                    WHERE tournament_id = :tid
                    ORDER BY value DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':tid', $tournamentId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Lỗi lấy danh sách giải thưởng: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Lấy kết quả thi đấu (bảng xếp hạng).
     */
    public function getResults($tournamentId) {
        if (!is_numeric($tournamentId) || $tournamentId <= 0) {
            return []; // ID không hợp lệ
        }
        
        try {
            $sql = "SELECT 
                        r.id, r.position, r.prize, 
                        u.name AS user_name, u.email, u.phone
                    FROM tournament_results r
                    LEFT JOIN users u ON r.user_id = u.id
                    WHERE r.tournament_id = :tid
                    ORDER BY r.position ASC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':tid', $tournamentId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Lỗi lấy kết quả thi đấu: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Đăng ký người dùng tham gia giải đấu (nếu chưa có).
     * Thêm kiểm tra: Giải đấu phải ở trạng thái 'UPCOMING', chưa vượt max_participants.
     */
    public function registerPlayer($userId, $tournamentId) {
        if (!is_numeric($userId) || $userId <= 0 || !is_numeric($tournamentId) || $tournamentId <= 0) {
            return ['success' => false, 'message' => 'ID người dùng hoặc giải đấu không hợp lệ.'];
        }
        
        try {
            // Kiểm tra trạng thái giải đấu và giới hạn tham gia
            $checkTournament = "SELECT status, max_participants FROM {$this->table_name} WHERE id = :tid";
            $stmt = $this->conn->prepare($checkTournament);
            $stmt->bindParam(':tid', $tournamentId, PDO::PARAM_INT);
            $stmt->execute();
            $tournament = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$tournament || $tournament['status'] !== 'UPCOMING') {
                return ['success' => false, 'message' => 'Giải đấu không cho phép đăng ký hoặc không tồn tại.'];
            }
            
            // Đếm số người đã đăng ký
            $countPlayers = "SELECT COUNT(*) FROM tournament_results WHERE tournament_id = :tid";
            $stmt = $this->conn->prepare($countPlayers);
            $stmt->bindParam(':tid', $tournamentId, PDO::PARAM_INT);
            $stmt->execute();
            $currentCount = $stmt->fetchColumn();
            
            if ($tournament['max_participants'] && $currentCount >= $tournament['max_participants']) {
                return ['success' => false, 'message' => 'Giải đấu đã đầy, không thể đăng ký thêm.'];
            }
            
            // Kiểm tra xem người dùng đã đăng ký chưa
            $check = "SELECT COUNT(*) FROM tournament_results WHERE user_id = :uid AND tournament_id = :tid";
            $stmt = $this->conn->prepare($check);
            $stmt->bindParam(':uid', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':tid', $tournamentId, PDO::PARAM_INT);
            $stmt->execute();
            
            if ($stmt->fetchColumn() > 0) {
                return ['success' => false, 'message' => 'Bạn đã đăng ký tham gia giải đấu này.'];
            }
            
            // Thêm mới
            $insert = "INSERT INTO tournament_results (tournament_id, user_id, position, prize)
                       VALUES (:tid, :uid, NULL, NULL)";
            $stmt = $this->conn->prepare($insert);
            $stmt->bindParam(':uid', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':tid', $tournamentId, PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Đăng ký tham gia giải đấu thành công.'];
            } else {
                return ['success' => false, 'message' => 'Lỗi khi đăng ký, vui lòng thử lại.'];
            }
        } catch (Exception $e) {
            error_log("Lỗi đăng ký người chơi: " . $e->getMessage());
            return ['success' => false, 'message' => 'Lỗi hệ thống, vui lòng thử lại sau.'];
        }
    }

    /**
     * Lấy danh sách người tham gia giải đấu.
     */
    public function getPlayers($tournamentId) {
        if (!is_numeric($tournamentId) || $tournamentId <= 0) {
            return []; // ID không hợp lệ
        }
        
        try {
            $sql = "SELECT u.id, u.name, u.email, u.phone
                    FROM tournament_results tr
                    JOIN users u ON tr.user_id = u.id
                    WHERE tr.tournament_id = :tid";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':tid', $tournamentId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Lỗi lấy danh sách người tham gia: " . $e->getMessage());
            return [];
        }
    }
}
?>
