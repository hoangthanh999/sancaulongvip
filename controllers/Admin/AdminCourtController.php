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
    public function uploadImage()
    {
        // ✅ BẮT ĐẦU OUTPUT BUFFERING
        ob_start();

        try {
            // ✅ VALIDATE REQUEST
            if (!isset($_POST['court_id']) || !isset($_FILES['images'])) {
                ob_end_clean();
                return $this->jsonResponse(['success' => false, 'message' => '❌ Thiếu thông tin']);
            }

            $courtId = (int)$_POST['court_id'];

            // ✅ VALIDATE COURT EXISTS
            $court = $this->courtModel->getById($courtId);
            if (!$court) {
                ob_end_clean();
                return $this->jsonResponse(['success' => false, 'message' => '❌ Sân không tồn tại']);
            }

            // ✅ LOAD CLOUDINARY FUNCTIONS
            if (!function_exists('uploadToCloudinary')) {
                require_once __DIR__ . '/../../config/cloudinary.php';
            }

            // ✅ CHECK EXISTING IMAGES
            $existingImages = $this->courtModel->getCourtImages($courtId);
            $hasExistingImages = !empty($existingImages);

            $files = $_FILES['images'];
            $uploadedCount = 0;
            $errors = [];
            $uploadedImages = [];

            // ✅ VALIDATE FILES
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $maxFileSize = 5 * 1024 * 1024; // 5MB

            // ✅ PROCESS EACH FILE
            $fileCount = is_array($files['name']) ? count($files['name']) : 1;

            for ($i = 0; $i < $fileCount; $i++) {
                $fileName = is_array($files['name']) ? $files['name'][$i] : $files['name'];
                $fileTmpName = is_array($files['tmp_name']) ? $files['tmp_name'][$i] : $files['tmp_name'];
                $fileSize = is_array($files['size']) ? $files['size'][$i] : $files['size'];
                $fileError = is_array($files['error']) ? $files['error'][$i] : $files['error'];
                $fileType = is_array($files['type']) ? $files['type'][$i] : $files['type'];

                // ✅ CHECK UPLOAD ERROR
                if ($fileError !== UPLOAD_ERR_OK) {
                    $errors[] = "❌ {$fileName}: Lỗi upload (code: {$fileError})";
                    continue;
                }

                // ✅ CHECK FILE TYPE
                if (!in_array($fileType, $allowedTypes)) {
                    $errors[] = "❌ {$fileName}: Định dạng không hợp lệ";
                    continue;
                }

                // ✅ CHECK FILE SIZE
                if ($fileSize > $maxFileSize) {
                    $errors[] = "❌ {$fileName}: Kích thước quá lớn (max 5MB)";
                    continue;
                }

                // ✅ VALIDATE IMAGE
                $imageInfo = @getimagesize($fileTmpName);
                if ($imageInfo === false) {
                    $errors[] = "❌ {$fileName}: Không phải file ảnh hợp lệ";
                    continue;
                }

                // ✅ UPLOAD TO CLOUDINARY
                $cloudinaryResult = uploadToCloudinary($fileTmpName, 'courts', [
                    'public_id' => 'court_' . $courtId . '_' . time() . '_' . uniqid(),
                    'transformation' => [
                        'width' => 1200,
                        'height' => 800,
                        'crop' => 'limit',
                        'quality' => 'auto:good'
                    ]
                ]);

                if (!$cloudinaryResult['success']) {
                    $errors[] = "❌ {$fileName}: " . $cloudinaryResult['error'];
                    continue;
                }

                // ✅ SAVE TO DATABASE
                $displayOrder = $this->courtModel->getMaxImageOrder($courtId) + 1;
                $isPrimary = ($uploadedCount === 0 && !$hasExistingImages) ? 1 : 0;

                $saved = $this->courtModel->addCourtImage([
                    'court_id' => $courtId,
                    'image_url' => $cloudinaryResult['url'],
                    'cloudinary_public_id' => $cloudinaryResult['public_id'],
                    'image_type' => 'GALLERY',
                    'display_order' => $displayOrder,
                    'is_primary' => $isPrimary,
                    'caption' => null,
                    'file_size' => $cloudinaryResult['size'],
                    'width' => $cloudinaryResult['width'],
                    'height' => $cloudinaryResult['height']
                ]);

                if ($saved) {
                    $uploadedCount++;
                    $uploadedImages[] = [
                        'id' => $saved,
                        'url' => $cloudinaryResult['url'],
                        'is_primary' => $isPrimary
                    ];
                } else {
                    // ✅ ROLLBACK: XÓA ẢNH TRÊN CLOUDINARY
                    deleteFromCloudinary($cloudinaryResult['public_id']);
                    $errors[] = "❌ {$fileName}: Không thể lưu vào database";
                }
            }

            // ✅ XÓA OUTPUT BUFFER
            ob_end_clean();

            // ✅ RESPONSE
            if ($uploadedCount > 0) {
                return $this->jsonResponse([
                    'success' => true,
                    'message' => "✅ Đã tải lên {$uploadedCount} ảnh thành công" .
                        (!empty($errors) ? "\n⚠️ " . implode("\n", $errors) : ''),
                    'uploaded_count' => $uploadedCount,
                    'images' => $uploadedImages,
                    'errors' => $errors
                ]);
            } else {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => "❌ Không có ảnh nào được tải lên thành công\n" . implode("\n", $errors),
                    'errors' => $errors
                ]);
            }
        } catch (Exception $e) {
            ob_end_clean();
            error_log("Upload error: " . $e->getMessage());
            return $this->jsonResponse([
                'success' => false,
                'message' => '❌ Lỗi hệ thống: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Helper: JSON Response
     */
    private function jsonResponse($data)
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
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


    public function deleteImage()
    {
        try {
            if (!isset($_POST['image_id'])) {
                return $this->jsonResponse(['success' => false, 'message' => '❌ Thiếu ID ảnh']);
            }

            $imageId = (int)$_POST['image_id'];

            // ✅ GET IMAGE INFO
            $image = $this->courtModel->getCourtImageById($imageId);
            if (!$image) {
                return $this->jsonResponse(['success' => false, 'message' => '❌ Ảnh không tồn tại']);
            }

            // ✅ DELETE FROM CLOUDINARY
            if (!empty($image['cloudinary_public_id'])) {
                $deleted = deleteFromCloudinary($image['cloudinary_public_id']);
                if (!$deleted) {
                    error_log("⚠️ Failed to delete from Cloudinary: {$image['cloudinary_public_id']}");
                }
            }

            // ✅ DELETE FROM DATABASE
            $result = $this->courtModel->deleteCourtImage($imageId);

            if ($result) {
                return $this->jsonResponse([
                    'success' => true,
                    'message' => '✅ Đã xóa ảnh thành công'
                ]);
            } else {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => '❌ Không thể xóa ảnh'
                ]);
            }
        } catch (Exception $e) {
            error_log("Delete image error: " . $e->getMessage());
            return $this->jsonResponse([
                'success' => false,
                'message' => '❌ Lỗi hệ thống: ' . $e->getMessage()
            ]);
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
