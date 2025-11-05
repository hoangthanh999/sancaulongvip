<?php
require_once 'models/Tournament.php';

class TournamentController {

    private $tournamentModel;

    public function __construct() {
        $this->tournamentModel = new Tournament();
    }

    /**
     * Trang danh sách các giải đấu sắp tới
     */
    public function index() {
        try {
            $limit = 10; // Có thể lấy từ config hoặc GET
            $tournaments = $this->tournamentModel->getUpcoming($limit);
            
            include 'views/tournaments/index.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải danh sách giải đấu: ' . $e->getMessage());
            include 'views/errors/500.php'; // Giả sử view lỗi tồn tại
        }
    }

    /**
     * Trang chi tiết một giải đấu
     */
    public function detail() {
        try {
            $id = filter_var($_GET['id'] ?? '', FILTER_SANITIZE_NUMBER_INT);
            if (!$id) {
                setFlashMessage('danger', 'ID giải đấu không hợp lệ!');
                header("Location: index.php?page=tournaments");
                exit;
            }

            $tournament = $this->tournamentModel->getById($id);
            if (!$tournament) {
                setFlashMessage('danger', 'Giải đấu không tồn tại!');
                header("Location: index.php?page=tournaments");
                exit;
            }

            $matches = $this->tournamentModel->getMatches($id);
            $prizes = $this->tournamentModel->getPrizes($id);
            $players = $this->tournamentModel->getPlayers($id); // Giả sử query từ tournament_results với position IS NULL
            $results = $this->tournamentModel->getResults($id);

            include 'views/tournaments/detail.php';
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi tải chi tiết giải đấu: ' . $e->getMessage());
            header("Location: index.php?page=tournaments");
            exit;
        }
    }

    /**
     * Xử lý đăng ký tham gia giải đấu
     */
    public function register() {
        try {
            if (!isLoggedIn()) {
                setFlashMessage('danger', 'Vui lòng đăng nhập để đăng ký!');
                header("Location: index.php?page=login");
                exit;
            }

            $user = getCurrentUser();
            // Kiểm tra role USER
            if ($user['role_name'] !== 'USER') {
                setFlashMessage('danger', 'Bạn không có quyền đăng ký giải đấu!');
                header("Location: index.php?page=tournaments");
                exit;
            }

            $id = filter_var($_GET['id'] ?? '', FILTER_SANITIZE_NUMBER_INT);
            if (!$id) {
                setFlashMessage('danger', 'ID giải đấu không hợp lệ!');
                header("Location: index.php?page=tournaments");
                exit;
            }

            $tournament = $this->tournamentModel->getById($id);
            if (!$tournament) {
                setFlashMessage('danger', 'Giải đấu không tồn tại!');
                header("Location: index.php?page=tournaments");
                exit;
            }

            // Kiểm tra status: Chỉ đăng ký nếu UPCOMING
            if ($tournament['status'] !== 'UPCOMING') {
                setFlashMessage('danger', 'Giải đấu không còn nhận đăng ký!');
                header("Location: index.php?page=tournament-detail&id=$id");
                exit;
            }

            // Kiểm tra max_participants
            $currentPlayers = count($this->tournamentModel->getPlayers($id));
            if ($tournament['max_participants'] && $currentPlayers >= $tournament['max_participants']) {
                setFlashMessage('danger', 'Giải đấu đã đầy!');
                header("Location: index.php?page=tournament-detail&id=$id");
                exit;
            }

            if ($this->tournamentModel->registerPlayer($user['id'], $id)) {
                setFlashMessage('success', 'Đăng ký thành công!');
            } else {
                setFlashMessage('warning', 'Bạn đã đăng ký giải đấu này rồi.');
            }

            header("Location: index.php?page=tournament-detail&id=$id");
            exit;
        } catch (Exception $e) {
            setFlashMessage('danger', 'Lỗi đăng ký giải đấu: ' . $e->getMessage());
            header("Location: index.php?page=tournaments");
            exit;
        }
    }
}
?>
