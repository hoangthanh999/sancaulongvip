<?php
require_once 'models/Court.php';
require_once 'helpers/session.php';
require_once 'helpers/middleware.php';

class AdminCourtController
{
    private $courtModel;

    public function __construct()
    {
        $this->courtModel = new Court();
    }

    // ==========================================
    // QUẢN LÝ SÂN CƠ BẢN
    // ==========================================

    // Hiển thị danh sách sân
    public function index()
    {
        requireAdmin();

        try {
            $courts = $this->courtModel->getAll() ?? [];

            $pageTitle = 'Quản lý sân';
            $page = 'admin-courts';

            include 'views/admin/courts/index.php';
        } catch (Exception $e) {
            error_log("AdminCourtController index error: " . $e->getMessage());
            setFlashMessage('danger', 'Lỗi tải danh sách sân: ' . $e->getMessage());
            redirect('index.php?page=admin-dashboard');
        }
    }

    // Hiển thị form thêm sân
    public function create()
    {
        requireAdmin();

        $pageTitle = 'Thêm sân mới';
        $page = 'admin-courts';

        include 'views/admin/courts/create.php';
    }

    // Xử lý thêm sân
    public function store()
    {
        requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => sanitize($_POST['name'] ?? ''),
                'location' => sanitize($_POST['location'] ?? ''),
                'status' => sanitize($_POST['status'] ?? 'ACTIVE'),
                'description' => sanitize($_POST['description'] ?? '')
            ];

            // Validation
            if (empty($data['name'])) {
                setFlashMessage('danger', 'Tên sân không được để trống!');
                redirect('index.php?page=admin-courts-create');
            }

            $validStatuses = ['ACTIVE', 'INACTIVE', 'MAINTENANCE'];
            if (!in_array($data['status'], $validStatuses)) {
                setFlashMessage('danger', 'Trạng thái không hợp lệ!');
                redirect('index.php?page=admin-courts-create');
            }

            try {
                $courtId = $this->courtModel->create($data);

                if ($courtId) {
                    // ✅ Upload ảnh nếu có
                    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                        $result = $this->courtModel->uploadImage($courtId, $_FILES['image'], 'GALLERY', 1, 'Ảnh chính');

                        if (!$result['success']) {
                            setFlashMessage('warning', 'Thêm sân thành công nhưng upload ảnh thất bại: ' . $result['message']);
                            redirect('index.php?page=admin-courts-images&id=' . $courtId);
                        }
                    }

                    setFlashMessage('success', 'Thêm sân thành công!');
                    redirect('index.php?page=admin-courts');
                } else {
                    setFlashMessage('danger', 'Thêm sân thất bại!');
                    redirect('index.php?page=admin-courts-create');
                }
            } catch (Exception $e) {
                error_log("AdminCourtController store error: " . $e->getMessage());
                setFlashMessage('danger', 'Lỗi thêm sân: ' . $e->getMessage());
                redirect('index.php?page=admin-courts-create');
            }
        }
    }

    // Hiển thị form sửa sân
    public function edit()
    {
        requireAdmin();

        $id = sanitize($_GET['id'] ?? '');

        if (!$id || !is_numeric($id)) {
            setFlashMessage('danger', 'Không tìm thấy sân!');
            redirect('index.php?page=admin-courts');
        }

        try {
            $court = $this->courtModel->getById($id);

            if (!$court) {
                setFlashMessage('danger', 'Không tìm thấy sân!');
                redirect('index.php?page=admin-courts');
            }

            $pageTitle = 'Sửa thông tin sân';
            $page = 'admin-courts';

            include 'views/admin/courts/edit.php';
        } catch (Exception $e) {
            error_log("AdminCourtController edit error: " . $e->getMessage());
            setFlashMessage('danger', 'Lỗi tải form sửa sân: ' . $e->getMessage());
            redirect('index.php?page=admin-courts');
        }
    }

    // Xử lý cập nhật sân
    public function update()
    {
        requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = sanitize($_POST['id'] ?? '');

            if (!$id || !is_numeric($id)) {
                setFlashMessage('danger', 'Không tìm thấy sân!');
                redirect('index.php?page=admin-courts');
            }

            $data = [
                'name' => sanitize($_POST['name'] ?? ''),
                'location' => sanitize($_POST['location'] ?? ''),
                'status' => sanitize($_POST['status'] ?? 'ACTIVE'),
                'description' => sanitize($_POST['description'] ?? '')
            ];

            // Validation
            if (empty($data['name'])) {
                setFlashMessage('danger', 'Tên sân không được để trống!');
                redirect('index.php?page=admin-courts-edit&id=' . $id);
            }

            $validStatuses = ['ACTIVE', 'INACTIVE', 'MAINTENANCE'];
            if (!in_array($data['status'], $validStatuses)) {
                setFlashMessage('danger', 'Trạng thái không hợp lệ!');
                redirect('index.php?page=admin-courts-edit&id=' . $id);
            }

            try {
                if ($this->courtModel->update($id, $data)) {
                    setFlashMessage('success', 'Cập nhật sân thành công!');
                    redirect('index.php?page=admin-courts');
                } else {
                    setFlashMessage('danger', 'Cập nhật sân thất bại!');
                    redirect('index.php?page=admin-courts-edit&id=' . $id);
                }
            } catch (Exception $e) {
                error_log("AdminCourtController update error: " . $e->getMessage());
                setFlashMessage('danger', 'Lỗi cập nhật sân: ' . $e->getMessage());
                redirect('index.php?page=admin-courts-edit&id=' . $id);
            }
        }
    }

    // Xóa sân
    public function delete()
    {
        requireAdmin();

        $id = sanitize($_GET['id'] ?? '');

        if (!$id || !is_numeric($id)) {
            setFlashMessage('danger', 'Không tìm thấy sân!');
            redirect('index.php?page=admin-courts');
        }

        try {
            if ($this->courtModel->delete($id)) {
                setFlashMessage('success', 'Xóa sân thành công!');
            } else {
                setFlashMessage('danger', 'Xóa sân thất bại! Có thể sân đang có lịch đặt.');
            }

            redirect('index.php?page=admin-courts');
        } catch (Exception $e) {
            error_log("AdminCourtController delete error: " . $e->getMessage());
            setFlashMessage('danger', 'Lỗi xóa sân: ' . $e->getMessage());
            redirect('index.php?page=admin-courts');
        }
    }

    // ==========================================
    // QUẢN LÝ ẢNH SÂN (MỚI)
    // ==========================================

    // Hiển thị trang quản lý ảnh
    public function images()
    {
        requireAdmin();

        $id = sanitize($_GET['id'] ?? '');

        if (!$id || !is_numeric($id)) {
            setFlashMessage('danger', 'Không tìm thấy sân!');
            redirect('index.php?page=admin-courts');
        }

        try {
            $court = $this->courtModel->getById($id);

            if (!$court) {
                setFlashMessage('danger', 'Không tìm thấy sân!');
                redirect('index.php?page=admin-courts');
            }

            // ✅ Xử lý POST actions
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $action = $_POST['action'] ?? '';

                switch ($action) {
                    case 'upload':
                        $this->uploadImage($id);
                        break;
                    case 'set_primary':
                        $this->setPrimaryImage($id);
                        break;
                    case 'delete':
                        $this->deleteImage($id);
                        break;
                    case 'reorder':
                        $this->reorderImages($id);
                        break;
                    default:
                        setFlashMessage('danger', 'Hành động không hợp lệ!');
                }

                redirect('index.php?page=admin-courts-images&id=' . $id);
                return;
            }

            $images = $this->courtModel->getCourtImages($id) ?? [];

            $pageTitle = 'Quản lý ảnh sân: ' . htmlspecialchars($court['name']);
            $page = 'admin-courts';

            include 'views/admin/courts/images.php';
        } catch (Exception $e) {
            error_log("AdminCourtController images error: " . $e->getMessage());
            setFlashMessage('danger', 'Lỗi tải quản lý ảnh: ' . $e->getMessage());
            redirect('index.php?page=admin-courts');
        }
    }

    // Upload ảnh mới
    // controllers/Admin/AdminCourtController.php

    public function uploadImage()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            // ✅ DEBUG: Log toàn bộ request
            error_log('=== UPLOAD IMAGE DEBUG ===');
            error_log('POST data: ' . print_r($_POST, true));
            error_log('FILES data: ' . print_r($_FILES, true));
            error_log('Content-Type: ' . ($_SERVER['CONTENT_TYPE'] ?? 'not set'));
            error_log('Content-Length: ' . ($_SERVER['CONTENT_LENGTH'] ?? 'not set'));

            // ✅ VALIDATE
            if (!isset($_POST['court_id']) || !is_numeric($_POST['court_id'])) {
                echo json_encode([
                    'success' => false,
                    'message' => '❌ Court ID không hợp lệ',
                    'debug' => [
                        'post' => $_POST,
                        'files' => $_FILES
                    ]
                ]);
                return;
            }

            $courtId = (int)$_POST['court_id'];

            // ✅ KIỂM TRA FILES
            if (!isset($_FILES['images']) || empty($_FILES['images']['name'][0])) {
                echo json_encode([
                    'success' => false,
                    'message' => '❌ Không có file nào được upload',
                    'debug' => [
                        'files_isset' => isset($_FILES['images']),
                        'files_empty' => empty($_FILES['images']['name'][0] ?? null),
                        'files_data' => $_FILES,
                        'post_max_size' => ini_get('post_max_size'),
                        'upload_max_filesize' => ini_get('upload_max_filesize'),
                        'max_file_uploads' => ini_get('max_file_uploads')
                    ]
                ]);
                return;
            }

            // ✅ KIỂM TRA SÂN TỒN TẠI
            $court = $this->courtModel->getById($courtId);
            if (!$court) {
                echo json_encode([
                    'success' => false,
                    'message' => '❌ Không tìm thấy sân với ID: ' . $courtId
                ]);
                return;
            }

            // ✅ XỬ LÝ UPLOAD
            $uploadDir = 'uploads/courts/';
            if (!is_dir($uploadDir)) {
                if (!mkdir($uploadDir, 0755, true)) {
                    echo json_encode([
                        'success' => false,
                        'message' => '❌ Không thể tạo thư mục upload',
                        'debug' => [
                            'upload_dir' => $uploadDir,
                            'is_writable' => is_writable(dirname($uploadDir))
                        ]
                    ]);
                    return;
                }
            }

            $uploadedCount = 0;
            $errors = [];
            $files = $_FILES['images'];
            $fileCount = count($files['name']);

            error_log("Processing {$fileCount} files");

            for ($i = 0; $i < $fileCount; $i++) {
                // ✅ KIỂM TRA LỖI UPLOAD
                if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                    $errorMessages = [
                        UPLOAD_ERR_INI_SIZE => 'File vượt quá upload_max_filesize trong php.ini',
                        UPLOAD_ERR_FORM_SIZE => 'File vượt quá MAX_FILE_SIZE trong form',
                        UPLOAD_ERR_PARTIAL => 'File chỉ được upload một phần',
                        UPLOAD_ERR_NO_FILE => 'Không có file nào được upload',
                        UPLOAD_ERR_NO_TMP_DIR => 'Thiếu thư mục tạm',
                        UPLOAD_ERR_CANT_WRITE => 'Không thể ghi file vào disk',
                        UPLOAD_ERR_EXTENSION => 'PHP extension dừng upload'
                    ];

                    $errorMsg = $errorMessages[$files['error'][$i]] ?? 'Lỗi không xác định: ' . $files['error'][$i];
                    $errors[] = "❌ File #{$i} ({$files['name'][$i]}): {$errorMsg}";
                    error_log("Upload error for file {$i}: {$errorMsg}");
                    continue;
                }

                $fileName = $files['name'][$i];
                $fileTmpName = $files['tmp_name'][$i];
                $fileSize = $files['size'][$i];
                $fileType = $files['type'][$i];

                error_log("Processing file {$i}: {$fileName}, size: {$fileSize}, type: {$fileType}");

                // ✅ VALIDATE FILE TYPE
                $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                if (!in_array(strtolower($fileType), $allowedTypes)) {
                    $errors[] = "❌ {$fileName}: Định dạng không hợp lệ ({$fileType})";
                    continue;
                }

                // ✅ VALIDATE FILE SIZE (5MB)
                if ($fileSize > 5 * 1024 * 1024) {
                    $sizeMB = round($fileSize / (1024 * 1024), 2);
                    $errors[] = "❌ {$fileName}: Kích thước {$sizeMB}MB vượt quá 5MB";
                    continue;
                }

                // ✅ VALIDATE IMAGE
                $imageInfo = @getimagesize($fileTmpName);
                if ($imageInfo === false) {
                    $errors[] = "❌ {$fileName}: Không phải file ảnh hợp lệ";
                    continue;
                }

                // ✅ GENERATE UNIQUE FILENAME
                $extension = pathinfo($fileName, PATHINFO_EXTENSION);
                $newFileName = 'court_' . $courtId . '_' . time() . '_' . uniqid() . '.' . $extension;
                $destination = $uploadDir . $newFileName;

                // ✅ MOVE FILE
                if (!move_uploaded_file($fileTmpName, $destination)) {
                    $errors[] = "❌ {$fileName}: Không thể di chuyển file";
                    error_log("Failed to move file from {$fileTmpName} to {$destination}");
                    continue;
                }

                error_log("File moved successfully to {$destination}");

                // ✅ SAVE TO DATABASE
                // ✅ SAVE TO DATABASE
                $imageUrl = $destination;
                $displayOrder = $this->courtModel->getMaxImageOrder($courtId) + 1;

                // ✅ Chỉ ảnh đầu tiên trong batch VÀ sân chưa có ảnh nào mới là primary
                $existingImages = $this->courtModel->getCourtImages($courtId);
                $isPrimary = ($uploadedCount === 0 && empty($existingImages)) ? 1 : 0;

                $saved = $this->courtModel->addCourtImage([
                    'court_id' => $courtId,
                    'image_url' => $imageUrl,
                    'cloudinary_public_id' => null,
                    'display_order' => $displayOrder,
                    'is_primary' => $isPrimary
                ]);


                if ($saved) {
                    $uploadedCount++;
                    error_log("Image saved to DB: {$imageUrl}");
                } else {
                    @unlink($destination);
                    $errors[] = "❌ {$fileName}: Không thể lưu vào database";
                    error_log("Failed to save image to DB: {$imageUrl}");
                }
            }

            // ✅ RESPONSE
            if ($uploadedCount > 0) {
                echo json_encode([
                    'success' => true,
                    'message' => "✅ Đã tải lên thành công {$uploadedCount}/{$fileCount} ảnh",
                    'uploaded_count' => $uploadedCount,
                    'total_count' => $fileCount,
                    'errors' => $errors
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => '❌ Không có ảnh nào được tải lên thành công',
                    'uploaded_count' => 0,
                    'total_count' => $fileCount,
                    'errors' => $errors
                ]);
            }
        } catch (Exception $e) {
            error_log('Upload Exception: ' . $e->getMessage());
            error_log('Stack trace: ' . $e->getTraceAsString());

            echo json_encode([
                'success' => false,
                'message' => '❌ Lỗi server: ' . $e->getMessage(),
                'debug' => [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString()
                ]
            ]);
        }
    }


    /**
     * Get upload error message
     */
    private function getUploadErrorMessage($errorCode)
    {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'File vượt quá upload_max_filesize trong php.ini',
            UPLOAD_ERR_FORM_SIZE => 'File vượt quá MAX_FILE_SIZE trong form HTML',
            UPLOAD_ERR_PARTIAL => 'File chỉ được tải lên một phần',
            UPLOAD_ERR_NO_FILE => 'Không có file nào được tải lên',
            UPLOAD_ERR_NO_TMP_DIR => 'Thiếu thư mục tạm (tmp)',
            UPLOAD_ERR_CANT_WRITE => 'Không thể ghi file vào đĩa',
            UPLOAD_ERR_EXTENSION => 'Extension PHP đã chặn việc upload'
        ];

        return $errors[$errorCode] ?? "Lỗi không xác định (code: {$errorCode})";
    }


    // Set ảnh làm primary
    private function setPrimaryImage($courtId)
    {
        $imageId = sanitize($_POST['image_id'] ?? '');

        if (!$imageId || !is_numeric($imageId)) {
            setFlashMessage('danger', 'Không tìm thấy ảnh!');
            return;
        }

        try {
            if ($this->courtModel->setPrimaryImage($imageId)) {
                setFlashMessage('success', 'Đã đặt làm ảnh chính!');
            } else {
                setFlashMessage('danger', 'Không thể đặt làm ảnh chính!');
            }
        } catch (Exception $e) {
            error_log("setPrimaryImage error: " . $e->getMessage());
            setFlashMessage('danger', 'Lỗi: ' . $e->getMessage());
        }
    }

    // Xóa ảnh


    private function deleteImage($courtId)
    {
        $imageId = sanitize($_POST['image_id'] ?? '');

        if (!$imageId || !is_numeric($imageId)) {
            setFlashMessage('danger', 'Không tìm thấy ảnh!');
            return;
        }

        try {
            if ($this->courtModel->deleteImage($imageId)) {
                setFlashMessage('success', 'Xóa ảnh thành công!');
            } else {
                setFlashMessage('danger', 'Xóa ảnh thất bại!');
            }
        } catch (Exception $e) {
            error_log("deleteImage error: " . $e->getMessage());
            setFlashMessage('danger', 'Lỗi: ' . $e->getMessage());
        }
    }

    // Sắp xếp lại thứ tự ảnh
    private function reorderImages($courtId)
    {
        $imageIds = $_POST['image_ids'] ?? [];

        if (empty($imageIds) || !is_array($imageIds)) {
            setFlashMessage('danger', 'Dữ liệu không hợp lệ!');
            return;
        }

        try {
            if ($this->courtModel->reorderImages($courtId, $imageIds)) {
                setFlashMessage('success', 'Cập nhật thứ tự ảnh thành công!');
            } else {
                setFlashMessage('danger', 'Cập nhật thứ tự ảnh thất bại!');
            }
        } catch (Exception $e) {
            error_log("reorderImages error: " . $e->getMessage());
            setFlashMessage('danger', 'Lỗi: ' . $e->getMessage());
        }
    }

    // ==========================================
    // QUẢN LÝ GIÁ SÂN
    // ==========================================

    public function pricing()
    {
        requireAdmin();

        $id = sanitize($_GET['id'] ?? '');

        if (!$id || !is_numeric($id)) {
            setFlashMessage('danger', 'Không tìm thấy sân!');
            redirect('index.php?page=admin-courts');
        }

        try {
            $court = $this->courtModel->getById($id);

            if (!$court) {
                setFlashMessage('danger', 'Không tìm thấy sân!');
                redirect('index.php?page=admin-courts');
            }

            // ✅ Xử lý POST
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $action = $_POST['action'] ?? '';

                switch ($action) {
                    case 'add':
                        $this->addPricing($id);
                        break;
                    case 'update':
                        $this->updatePricing($id);
                        break;
                    case 'delete':
                        $this->deletePricing($id);
                        break;
                    case 'delete_group':
                        $this->deleteGroupPricing($id);
                        break;
                    default:
                        setFlashMessage('danger', 'Hành động không hợp lệ!');
                }

                redirect('index.php?page=admin-courts-pricing&id=' . $id);
                return;
            }

            // ✅ Xử lý EDIT
            $editPricing = null;
            if (isset($_GET['edit'])) {
                $editId = sanitize($_GET['edit']);
                $editPricing = $this->courtModel->getPricingById($editId);
            }

            $pricing = $this->courtModel->getPricing($id) ?? [];

            $pageTitle = 'Quản lý giá sân: ' . htmlspecialchars($court['name']);
            $page = 'admin-courts';

            include 'views/admin/courts/pricing.php';
        } catch (Exception $e) {
            error_log("AdminCourtController pricing error: " . $e->getMessage());
            setFlashMessage('danger', 'Lỗi tải quản lý giá sân: ' . $e->getMessage());
            redirect('index.php?page=admin-courts');
        }
    }

    private function addPricing($courtId)
    {
        $selectedDays = $_POST['days'] ?? [];

        if (empty($selectedDays)) {
            setFlashMessage('danger', 'Vui lòng chọn ít nhất 1 ngày!');
            redirect('index.php?page=admin-courts-pricing&id=' . $courtId);
        }

        $timeStart = sanitize($_POST['time_start'] ?? '');
        $timeEnd = sanitize($_POST['time_end'] ?? '');
        $price = sanitize($_POST['price'] ?? 0);
        $type = sanitize($_POST['type'] ?? 'NORMAL');

        if (empty($timeStart) || empty($timeEnd)) {
            setFlashMessage('danger', 'Vui lòng nhập đầy đủ thời gian!');
            redirect('index.php?page=admin-courts-pricing&id=' . $courtId);
        }

        if ($price <= 0) {
            setFlashMessage('danger', 'Giá phải lớn hơn 0!');
            redirect('index.php?page=admin-courts-pricing&id=' . $courtId);
        }

        try {
            $successCount = 0;
            $errorDays = [];

            $dayNames = [
                0 => 'Chủ nhật',
                1 => 'Thứ 2',
                2 => 'Thứ 3',
                3 => 'Thứ 4',
                4 => 'Thứ 5',
                5 => 'Thứ 6',
                6 => 'Thứ 7'
            ];

            foreach ($selectedDays as $day) {
                $dayInt = (int)$day;

                if ($this->courtModel->checkTimeOverlap($courtId, $timeStart, $timeEnd, $dayInt)) {
                    $errorDays[] = $dayNames[$dayInt] ?? $dayInt;
                    continue;
                }

                $data = [
                    'court_id' => $courtId,
                    'day_of_week' => $dayInt,
                    'time_start' => $timeStart,
                    'time_end' => $timeEnd,
                    'price' => $price,
                    'type' => $type
                ];

                if ($this->courtModel->addPricing($data)) {
                    $successCount++;
                }
            }

            if ($successCount > 0) {
                setFlashMessage('success', "✅ Thêm giá thành công cho {$successCount} ngày!");
            }

            if (!empty($errorDays)) {
                setFlashMessage('warning', '⚠️ Khung giờ đã tồn tại cho: ' . implode(', ', $errorDays));
            }
        } catch (Exception $e) {
            error_log("addPricing error: " . $e->getMessage());
            setFlashMessage('danger', 'Lỗi: ' . $e->getMessage());
        }

        redirect('index.php?page=admin-courts-pricing&id=' . $courtId);
    }

    private function updatePricing($courtId)
    {
        $pricingId = sanitize($_POST['pricing_id'] ?? '');

        if (!$pricingId || !is_numeric($pricingId)) {
            setFlashMessage('danger', 'Không tìm thấy giá!');
            redirect('index.php?page=admin-courts-pricing&id=' . $courtId);
        }

        $selectedDays = $_POST['days'] ?? [];

        if (count($selectedDays) !== 1) {
            setFlashMessage('danger', 'Vui lòng chọn đúng 1 ngày khi sửa!');
            redirect('index.php?page=admin-courts-pricing&id=' . $courtId);
        }

        $data = [
            'day_of_week' => (int)$selectedDays[0],
            'time_start' => sanitize($_POST['time_start'] ?? ''),
            'time_end' => sanitize($_POST['time_end'] ?? ''),
            'price' => sanitize($_POST['price'] ?? 0),
            'type' => sanitize($_POST['type'] ?? 'NORMAL')
        ];

        if (empty($data['time_start']) || empty($data['time_end'])) {
            setFlashMessage('danger', 'Vui lòng nhập đầy đủ thời gian!');
            redirect('index.php?page=admin-courts-pricing&id=' . $courtId);
        }

        if ($data['price'] <= 0) {
            setFlashMessage('danger', 'Giá phải lớn hơn 0!');
            redirect('index.php?page=admin-courts-pricing&id=' . $courtId);
        }

        if ($this->courtModel->checkTimeOverlap($courtId, $data['time_start'], $data['time_end'], $data['day_of_week'], $pricingId)) {
            setFlashMessage('danger', 'Khung giờ này đã tồn tại cho ngày đã chọn!');
            redirect('index.php?page=admin-courts-pricing&id=' . $courtId);
        }

        try {
            if ($this->courtModel->updatePricing($pricingId, $data)) {
                setFlashMessage('success', 'Cập nhật giá thành công!');
            } else {
                setFlashMessage('danger', 'Cập nhật giá thất bại!');
            }
        } catch (Exception $e) {
            error_log("updatePricing error: " . $e->getMessage());
            setFlashMessage('danger', 'Lỗi: ' . $e->getMessage());
        }

        redirect('index.php?page=admin-courts-pricing&id=' . $courtId);
    }

    private function deletePricing($courtId)
    {
        $pricingId = sanitize($_POST['pricing_id'] ?? '');

        if (!$pricingId || !is_numeric($pricingId)) {
            setFlashMessage('danger', 'Không tìm thấy giá!');
            redirect('index.php?page=admin-courts-pricing&id=' . $courtId);
        }

        try {
            if ($this->courtModel->deletePricing($pricingId)) {
                setFlashMessage('success', 'Xóa giá thành công!');
            } else {
                setFlashMessage('danger', 'Xóa giá thất bại!');
            }
        } catch (Exception $e) {
            error_log("deletePricing error: " . $e->getMessage());
            setFlashMessage('danger', 'Lỗi: ' . $e->getMessage());
        }

        redirect('index.php?page=admin-courts-pricing&id=' . $courtId);
    }

    private function deleteGroupPricing($courtId)
    {
        $pricingIds = $_POST['pricing_ids'] ?? [];

        if (empty($pricingIds)) {
            setFlashMessage('danger', 'Không tìm thấy giá cần xóa!');
            redirect('index.php?page=admin-courts-pricing&id=' . $courtId);
        }

        try {
            $deletedCount = 0;
            foreach ($pricingIds as $id) {
                if ($this->courtModel->deletePricing($id)) {
                    $deletedCount++;
                }
            }

            if ($deletedCount > 0) {
                setFlashMessage('success', "✅ Đã xóa {$deletedCount} khung giờ!");
            } else {
                setFlashMessage('danger', 'Không thể xóa giá!');
            }
        } catch (Exception $e) {
            error_log("deleteGroupPricing error: " . $e->getMessage());
            setFlashMessage('danger', 'Lỗi: ' . $e->getMessage());
        }

        redirect('index.php?page=admin-courts-pricing&id=' . $courtId);
    }

    // ==========================================
    // XEM CHI TIẾT SÂN
    // ==========================================

    public function detail()
    {
        requireAdmin();

        $id = sanitize($_GET['id'] ?? '');

        if (!$id || !is_numeric($id)) {
            setFlashMessage('danger', 'Không tìm thấy sân!');
            redirect('index.php?page=admin-courts');
        }

        try {
            $court = $this->courtModel->getById($id);

            if (!$court) {
                setFlashMessage('danger', 'Không tìm thấy sân!');
                redirect('index.php?page=admin-courts');
            }

            $pricing = $this->courtModel->getPricing($id) ?? [];

            require_once 'models/Booking.php';
            $bookingModel = new Booking();
            $allBookings = $bookingModel->getAll() ?? [];

            $bookings = array_filter($allBookings, function ($booking) use ($id) {
                return isset($booking['court_id']) && $booking['court_id'] == $id;
            });

            usort($bookings, function ($a, $b) {
                $dateA = $a['booking_date'] ?? $a['date'] ?? '1970-01-01';
                $dateB = $b['booking_date'] ?? $b['date'] ?? '1970-01-01';
                return strtotime($dateB) - strtotime($dateA);
            });

            $pageTitle = 'Chi tiết sân: ' . htmlspecialchars($court['name']);
            $page = 'admin-courts';

            include 'views/admin/courts/detail.php';
        } catch (Exception $e) {
            error_log("AdminCourtController detail error: " . $e->getMessage());
            setFlashMessage('danger', 'Lỗi tải chi tiết sân: ' . $e->getMessage());
            redirect('index.php?page=admin-courts');
        }
    }
}
