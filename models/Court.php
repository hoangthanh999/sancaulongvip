<?php
// KHÔNG dùng namespace, KHÔNG dùng autoload
// Gọi file Database thủ công

require_once __DIR__ . '/../config/database.php';

/**
 * Class Court - Quản lý sân cầu lông (HỖ TRỢ CLOUDINARY)
 */
class Court
{
    private $conn;
    private $cloudinary;
    private $useCloudinary = true; // ✅ Bật/tắt Cloudinary

    public function __construct()
    {
        try {
            $database = new Database();
            $this->conn = $database->getConnection();

            // ✅ Load Cloudinary nếu có
            if ($this->useCloudinary && file_exists(__DIR__ . '/../config/cloudinary.php')) {
                $this->cloudinary = require __DIR__ . '/../config/cloudinary.php';
            }
        } catch (Exception $e) {
            error_log("Court constructor error: " . $e->getMessage());
            throw new Exception("Không thể kết nối database");
        }
    }

    /** ================================
     *  LẤY DANH SÁCH VỊ TRÍ
     *  ================================ */
    public function getAllLocations()
    {
        try {
            $query = "SELECT DISTINCT location FROM courts 
                      WHERE status = 'ACTIVE' AND location IS NOT NULL AND location != ''
                      ORDER BY location ASC LIMIT 100";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (Exception $e) {
            error_log("getAllLocations error: " . $e->getMessage());
            return [];
        }
    }

    /** ================================
     *  TÌM KIẾM SÂN (CÓ ẢNH PRIMARY)
     *  ================================ */
    public function searchCourts($search = '', $location = '', $priceRange = '')
    {
        try {
            $query = "SELECT DISTINCT c.*, 
                      (SELECT ci.image_url FROM court_images ci 
                       WHERE ci.court_id = c.id AND ci.is_primary = 1 
                       LIMIT 1) as primary_image
                      FROM courts c";
            $params = [];

            if (!empty($priceRange)) {
                $query .= " LEFT JOIN court_pricing cp ON c.id = cp.court_id";
            }

            $query .= " WHERE c.status = 'ACTIVE'";

            if (!empty($search)) {
                $query .= " AND (c.name LIKE :search OR c.location LIKE :search)";
                $params[':search'] = "%{$search}%";
            }

            if (!empty($location)) {
                $query .= " AND c.location = :location";
                $params[':location'] = $location;
            }

            if (!empty($priceRange)) {
                $range = explode('-', $priceRange);
                if (count($range) == 2 && is_numeric($range[0]) && is_numeric($range[1])) {
                    $query .= " AND cp.price BETWEEN :min_price AND :max_price";
                    $params[':min_price'] = (int)$range[0];
                    $params[':max_price'] = (int)$range[1];
                }
            }

            $query .= " ORDER BY c.name ASC LIMIT 50";
            $stmt = $this->conn->prepare($query);

            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }

            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("searchCourts error: " . $e->getMessage());
            return [];
        }
    }

    /** ================================
     *  LẤY GIÁ SÂN THEO ID
     *  ================================ */
    public function getCourtPricing($courtId)
    {
        try {
            if (!is_numeric($courtId) || $courtId <= 0) return [];

            $query = "SELECT * FROM court_pricing 
                      WHERE court_id = :court_id 
                      ORDER BY day_of_week ASC, time_start ASC LIMIT 100";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':court_id', $courtId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getCourtPricing error: " . $e->getMessage());
            return [];
        }
    }

    /** ================================
     *  LẤY DANH SÁCH SÂN ĐANG ACTIVE (CÓ ẢNH)
     *  ================================ */
    public function getAvailable()
    {
        try {
            $query = "SELECT c.*, 
                      (SELECT ci.image_url FROM court_images ci 
                       WHERE ci.court_id = c.id AND ci.is_primary = 1 
                       LIMIT 1) as primary_image
                      FROM courts c 
                      WHERE c.status = 'ACTIVE' 
                      ORDER BY c.name ASC LIMIT 100";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getAvailable error: " . $e->getMessage());
            return [];
        }
    }

    /** ================================
     *  LẤY SÂN THEO ID (CÓ TẤT CẢ ẢNH)
     *  ================================ */
    public function getById($id)
    {
        try {
            if (!is_numeric($id) || $id <= 0) return null;

            // Lấy thông tin sân
            $stmt = $this->conn->prepare("SELECT * FROM courts WHERE id = :id LIMIT 1");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $court = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($court) {
                // Lấy tất cả ảnh của sân
                $court['images'] = $this->getCourtImages($id);
                // Lấy ảnh primary
                $court['primary_image'] = $this->getPrimaryImage($id);
            }

            return $court;
        } catch (Exception $e) {
            error_log("getById error: " . $e->getMessage());
            return null;
        }
    }

    /** ================================
     *  QUẢN LÝ ẢNH SÂN (HỖ TRỢ CLOUDINARY)
     *  ================================ */

    // Lấy tất cả ảnh của sân
    public function getCourtImages($courtId)
    {
        try {
            $query = "SELECT * FROM court_images 
                      WHERE court_id = :court_id 
                      ORDER BY is_primary DESC, display_order ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':court_id', $courtId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getCourtImages error: " . $e->getMessage());
            return [];
        }
    }

    // Lấy ảnh primary của sân
    public function getPrimaryImage($courtId)
    {
        try {
            $query = "SELECT image_url FROM court_images 
                      WHERE court_id = :court_id AND is_primary = 1 
                      LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':court_id', $courtId, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? $result['image_url'] : 'https://via.placeholder.com/800x600?text=No+Image';
        } catch (Exception $e) {
            error_log("getPrimaryImage error: " . $e->getMessage());
            return 'https://via.placeholder.com/800x600?text=No+Image';
        }
    }

    // Thêm ảnh mới (chỉ lưu URL)
    public function addImage($courtId, $imageUrl, $imageType = 'GALLERY', $isPrimary = 0, $caption = null, $fileSize = null, $width = null, $height = null)
    {
        try {
            // Lấy display_order tiếp theo
            $query = "SELECT COALESCE(MAX(display_order), 0) + 1 as next_order 
                      FROM court_images WHERE court_id = :court_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':court_id', $courtId, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $displayOrder = $result['next_order'];

            $query = "INSERT INTO court_images 
                      (court_id, image_url, image_type, is_primary, caption, file_size, width, height, display_order) 
                      VALUES (:court_id, :image_url, :image_type, :is_primary, :caption, :file_size, :width, :height, :display_order)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':court_id', $courtId, PDO::PARAM_INT);
            $stmt->bindParam(':image_url', $imageUrl);
            $stmt->bindParam(':image_type', $imageType);
            $stmt->bindParam(':is_primary', $isPrimary, PDO::PARAM_INT);
            $stmt->bindParam(':caption', $caption);
            $stmt->bindParam(':file_size', $fileSize, PDO::PARAM_INT);
            $stmt->bindParam(':width', $width, PDO::PARAM_INT);
            $stmt->bindParam(':height', $height, PDO::PARAM_INT);
            $stmt->bindParam(':display_order', $displayOrder, PDO::PARAM_INT);
            $stmt->execute();
            return $this->conn->lastInsertId();
        } catch (Exception $e) {
            error_log("addImage error: " . $e->getMessage());
            return false;
        }
    }

    // Set ảnh làm primary
    public function setPrimaryImage($imageId)
    {
        try {
            // Lấy court_id của ảnh
            $query = "SELECT court_id FROM court_images WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $imageId, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$result) return false;

            $courtId = $result['court_id'];

            // Bỏ primary của các ảnh khác
            $query = "UPDATE court_images SET is_primary = 0 WHERE court_id = :court_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':court_id', $courtId, PDO::PARAM_INT);
            $stmt->execute();

            // Set ảnh mới làm primary
            $query = "UPDATE court_images SET is_primary = 1 WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $imageId, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (Exception $e) {
            error_log("setPrimaryImage error: " . $e->getMessage());
            return false;
        }
    }

    // ✅ XÓA ẢNH (HỖ TRỢ CLOUDINARY)
    public function deleteImage($imageId)
    {
        try {
            // Lấy thông tin ảnh
            $query = "SELECT image_url, is_primary, court_id FROM court_images WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $imageId, PDO::PARAM_INT);
            $stmt->execute();
            $image = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$image) return false;

            // ✅ Xóa từ Cloudinary nếu đang dùng
            if ($this->useCloudinary && $this->cloudinary && strpos($image['image_url'], 'cloudinary.com') !== false) {
                try {
                    // Lấy public_id từ URL
                    preg_match('/\/v\d+\/(.+)\.\w+$/', $image['image_url'], $matches);
                    if (isset($matches[1])) {
                        $publicId = $matches[1];
                        $this->cloudinary->uploadApi()->destroy($publicId);
                    }
                } catch (Exception $e) {
                    error_log("Cloudinary delete error: " . $e->getMessage());
                }
            }
            // ✅ Xóa file local nếu không dùng Cloudinary
            else if (file_exists($image['image_url'])) {
                unlink($image['image_url']);
            }

            // Xóa record trong DB
            $query = "DELETE FROM court_images WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $imageId, PDO::PARAM_INT);
            $result = $stmt->execute();

            // Nếu xóa ảnh primary, set ảnh khác làm primary
            if ($result && $image['is_primary']) {
                $query = "UPDATE court_images 
                          SET is_primary = 1 
                          WHERE court_id = :court_id 
                          ORDER BY display_order ASC 
                          LIMIT 1";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':court_id', $image['court_id'], PDO::PARAM_INT);
                $stmt->execute();
            }

            return $result;
        } catch (Exception $e) {
            error_log("deleteImage error: " . $e->getMessage());
            return false;
        }
    }

    // ✅ UPLOAD ẢNH (TỰ ĐỘNG CHỌN CLOUDINARY HOẶC LOCAL)
    public function uploadImage($courtId, $file, $imageType = 'GALLERY', $isPrimary = 0, $caption = null)
    {
        try {
            // Validate file
            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            if (!in_array($file['type'], $allowedTypes)) {
                return ['success' => false, 'message' => 'Chỉ chấp nhận file ảnh JPG, PNG, WEBP'];
            }

            // Giới hạn kích thước (5MB)
            if ($file['size'] > 5 * 1024 * 1024) {
                return ['success' => false, 'message' => 'File ảnh không được vượt quá 5MB'];
            }

            $fileSize = $file['size'];
            $width = null;
            $height = null;
            $imageUrl = '';

            // ✅ UPLOAD LÊN CLOUDINARY
            if ($this->useCloudinary && $this->cloudinary) {
                try {
                    $uploadResult = $this->cloudinary->uploadApi()->upload(
                        $file['tmp_name'],
                        [
                            'folder' => 'courts',
                            'resource_type' => 'image',
                            'transformation' => [
                                'quality' => 'auto',
                                'fetch_format' => 'auto'
                            ]
                        ]
                    );

                    $imageUrl = $uploadResult['secure_url'];
                    $width = $uploadResult['width'];
                    $height = $uploadResult['height'];
                    $fileSize = $uploadResult['bytes'];
                } catch (Exception $e) {
                    error_log("Cloudinary upload error: " . $e->getMessage());
                    return ['success' => false, 'message' => 'Upload lên Cloudinary thất bại: ' . $e->getMessage()];
                }
            }
            // ✅ UPLOAD LOCAL (FALLBACK)
            else {
                $uploadDir = 'uploads/courts/';

                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $fileName = 'court_' . $courtId . '_' . uniqid() . '.' . $extension;
                $targetPath = $uploadDir . $fileName;

                if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
                    return ['success' => false, 'message' => 'Upload file thất bại'];
                }

                list($width, $height) = getimagesize($targetPath);
                $imageUrl = $targetPath;
            }

            // ✅ Lưu vào database
            $imageId = $this->addImage($courtId, $imageUrl, $imageType, $isPrimary, $caption, $fileSize, $width, $height);

            if ($imageId) {
                return [
                    'success' => true,
                    'message' => 'Upload ảnh thành công',
                    'image_id' => $imageId,
                    'image_url' => $imageUrl
                ];
            }

            return ['success' => false, 'message' => 'Lưu database thất bại'];
        } catch (Exception $e) {
            error_log("uploadImage error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()];
        }
    }

    // Sắp xếp lại thứ tự ảnh
    public function reorderImages($courtId, $imageIds)
    {
        try {
            $order = 1;
            foreach ($imageIds as $imageId) {
                $query = "UPDATE court_images 
                          SET display_order = :order 
                          WHERE id = :id AND court_id = :court_id";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':order', $order, PDO::PARAM_INT);
                $stmt->bindParam(':id', $imageId, PDO::PARAM_INT);
                $stmt->bindParam(':court_id', $courtId, PDO::PARAM_INT);
                $stmt->execute();
                $order++;
            }
            return true;
        } catch (Exception $e) {
            error_log("reorderImages error: " . $e->getMessage());
            return false;
        }
    }

    /** ================================
     *  ALIAS
     *  ================================ */
    public function getPricing($courtId)
    {
        return $this->getCourtPricing($courtId);
    }

    /** ================================
     *  TÌM KIẾM NHANH
     *  ================================ */
    public function search($keyword)
    {
        try {
            if (empty($keyword)) return [];
            $query = "SELECT c.*, 
                      (SELECT ci.image_url FROM court_images ci 
                       WHERE ci.court_id = c.id AND ci.is_primary = 1 
                       LIMIT 1) as primary_image
                      FROM courts c
                      WHERE c.status = 'ACTIVE' 
                      AND (c.name LIKE :kw OR c.location LIKE :kw OR c.description LIKE :kw)
                      ORDER BY c.name ASC LIMIT 50";
            $stmt = $this->conn->prepare($query);
            $kw = "%{$keyword}%";
            $stmt->bindParam(':kw', $kw);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("search error: " . $e->getMessage());
            return [];
        }
    }

    /** ================================
     *  LẤY TẤT CẢ SÂN (CÓ ẢNH)
     *  ================================ */
    public function getAll()
    {
        try {
            $query = "SELECT c.*, 
                      (SELECT ci.image_url FROM court_images ci 
                       WHERE ci.court_id = c.id AND ci.is_primary = 1 
                       LIMIT 1) as primary_image
                      FROM courts c 
                      ORDER BY c.name ASC LIMIT 200";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getAll error: " . $e->getMessage());
            return [];
        }
    }

    /** ================================
     *  THÊM / SỬA / XÓA SÂN
     *  ================================ */
    public function create($data)
    {
        try {
            $query = "INSERT INTO courts (name, location, description, status)
                      VALUES (:name, :location, :description, :status)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':name', $data['name']);
            $stmt->bindParam(':location', $data['location']);
            $stmt->bindParam(':description', $data['description']);
            $stmt->bindParam(':status', $data['status']);
            $stmt->execute();
            return $this->conn->lastInsertId();
        } catch (Exception $e) {
            error_log("create error: " . $e->getMessage());
            return false;
        }
    }

    public function update($id, $data)
    {
        try {
            $query = "UPDATE courts 
                      SET name = :name, location = :location, description = :description, status = :status, 
                          updated_at = CURRENT_TIMESTAMP 
                      WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':name', $data['name']);
            $stmt->bindParam(':location', $data['location']);
            $stmt->bindParam(':description', $data['description']);
            $stmt->bindParam(':status', $data['status']);
            return $stmt->execute();
        } catch (Exception $e) {
            error_log("update error: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id)
    {
        try {
            // Xóa tất cả ảnh của sân trước
            $images = $this->getCourtImages($id);
            foreach ($images as $image) {
                $this->deleteImage($image['id']);
            }

            // Xóa sân
            $stmt = $this->conn->prepare("DELETE FROM courts WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (Exception $e) {
            error_log("delete error: " . $e->getMessage());
            return false;
        }
    }

    /** ================================
     *  CÁC HÀM PHỤ
     *  ================================ */
    public function getActiveCourts()
    {
        try {
            $query = "SELECT c.*, 
                      (SELECT ci.image_url FROM court_images ci 
                       WHERE ci.court_id = c.id AND ci.is_primary = 1 
                       LIMIT 1) as primary_image
                      FROM courts c 
                      WHERE c.status = 'ACTIVE' 
                      ORDER BY c.id ASC LIMIT 100";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getActiveCourts error: " . $e->getMessage());
            return [];
        }
    }

    public function isAvailable($id)
    {
        try {
            $stmt = $this->conn->prepare("SELECT status FROM courts WHERE id = :id LIMIT 1");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $r = $stmt->fetch(PDO::FETCH_ASSOC);
            return $r && $r['status'] === 'ACTIVE';
        } catch (Exception $e) {
            error_log("isAvailable error: " . $e->getMessage());
            return false;
        }
    }

    public function getStatsByStatus()
    {
        try {
            $stmt = $this->conn->prepare("SELECT status, COUNT(*) as count FROM courts GROUP BY status");
            $stmt->execute();
            $stats = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
                $stats[$r['status']] = $r['count'];
            }
            return $stats;
        } catch (Exception $e) {
            error_log("getStatsByStatus error: " . $e->getMessage());
            return [];
        }
    }

    public function getTotalCourts()
    {
        try {
            $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM courts");
            $stmt->execute();
            $r = $stmt->fetch(PDO::FETCH_ASSOC);
            return $r ? (int)$r['total'] : 0;
        } catch (Exception $e) {
            error_log("getTotalCourts error: " . $e->getMessage());
            return 0;
        }
    }

    public function searchCourtsWithPagination($search = '', $location = '', $priceRange = '', $page = 1, $perPage = 6)
    {
        try {
            $offset = ($page - 1) * $perPage;
            $params = [];

            $sql = "SELECT c.*, 
                       COALESCE(MIN(cp.price), 0) AS min_price, 
                       COALESCE(MAX(cp.price), 0) AS max_price,
                       (SELECT ci.image_url FROM court_images ci 
                        WHERE ci.court_id = c.id AND ci.is_primary = 1 
                        LIMIT 1) as primary_image
                FROM courts c
                LEFT JOIN court_pricing cp ON c.id = cp.court_id
                WHERE c.status = 'ACTIVE'";

            if (!empty($search)) {
                $sql .= " AND (c.name LIKE ? OR c.location LIKE ?)";
                $params[] = "%$search%";
                $params[] = "%$search%";
            }

            if (!empty($location)) {
                $sql .= " AND c.location = ?";
                $params[] = $location;
            }

            if (!empty($priceRange)) {
                $range = explode('-', $priceRange);
                if (count($range) == 2 && is_numeric($range[0]) && is_numeric($range[1])) {
                    $min = (float)$range[0];
                    $max = (float)$range[1];

                    if ($min == 0) {
                        $sql .= " AND c.id IN (SELECT court_id FROM court_pricing WHERE price < ?)";
                        $params[] = $max;
                    } elseif ($max >= 999999999) {
                        $sql .= " AND c.id IN (SELECT court_id FROM court_pricing WHERE price > ?)";
                        $params[] = $min;
                    } else {
                        $sql .= " AND c.id IN (SELECT court_id FROM court_pricing WHERE price BETWEEN ? AND ?)";
                        $params[] = $min;
                        $params[] = $max;
                    }
                }
            }

            $sql .= " GROUP BY c.id ORDER BY c.name ASC LIMIT $perPage OFFSET $offset";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("searchCourtsWithPagination error: " . $e->getMessage());
            return [];
        }
    }

    public function countSearchResults($search = '', $location = '', $priceRange = '')
    {
        try {
            $params = [];
            $sql = "SELECT COUNT(DISTINCT c.id) AS total
                FROM courts c
                LEFT JOIN court_pricing cp ON c.id = cp.court_id
                WHERE c.status = 'ACTIVE'";

            if (!empty($search)) {
                $sql .= " AND (c.name LIKE ? OR c.location LIKE ?)";
                $params[] = "%$search%";
                $params[] = "%$search%";
            }

            if (!empty($location)) {
                $sql .= " AND c.location = ?";
                $params[] = $location;
            }

            if (!empty($priceRange)) {
                $range = explode('-', $priceRange);
                if (count($range) == 2 && is_numeric($range[0]) && is_numeric($range[1])) {
                    $sql .= " AND c.id IN (
                    SELECT DISTINCT court_id FROM court_pricing 
                    WHERE price BETWEEN ? AND ?
                )";
                    $params[] = (float)$range[0];
                    $params[] = (float)$range[1];
                }
            }

            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)($row['total'] ?? 0);
        } catch (Exception $e) {
            error_log("countSearchResults error: " . $e->getMessage());
            return 0;
        }
    }

    /** ================================
     *  QUẢN LÝ PRICING
     *  ================================ */
    public function getPricingById($id)
    {
        $sql = "SELECT * FROM court_pricing WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addPricing($data)
    {
        $sql = "INSERT INTO court_pricing (court_id, day_of_week, time_start, time_end, price, type) 
            VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $data['court_id'],
            (int)$data['day_of_week'],
            $data['time_start'],
            $data['time_end'],
            $data['price'],
            $data['type'] ?? 'NORMAL'
        ]);
    }

    public function updatePricing($id, $data)
    {
        $sql = "UPDATE court_pricing 
            SET day_of_week = ?, time_start = ?, time_end = ?, price = ?, type = ?
            WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            (int)$data['day_of_week'],
            $data['time_start'],
            $data['time_end'],
            $data['price'],
            $data['type'] ?? 'NORMAL',
            $id
        ]);
    }

    public function deletePricing($id)
    {
        $sql = "DELETE FROM court_pricing WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function checkTimeOverlap($courtId, $timeStart, $timeEnd, $dayOfWeek, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) as count 
            FROM court_pricing 
            WHERE court_id = ? 
            AND day_of_week = ?
            AND (
                (time_start < ? AND time_end > ?) OR
                (time_start < ? AND time_end > ?) OR
                (time_start >= ? AND time_end <= ?)
            )";

        $params = [
            $courtId,
            (int)$dayOfWeek,
            $timeEnd,
            $timeStart,
            $timeEnd,
            $timeStart,
            $timeStart,
            $timeEnd
        ];

        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['count'] > 0;
    }
    /**
     * Get max display order for court images
     */
    public function getMaxImageOrder($courtId)
    {
        try {
            $stmt = $this->conn->prepare("
            SELECT COALESCE(MAX(display_order), 0) as max_order 
            FROM court_images 
            WHERE court_id = ?
        ");
            $stmt->execute([$courtId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)$result['max_order'];
        } catch (PDOException $e) {
            error_log("Get max image order error: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Check if court has primary image
     */
    public function hasPrimaryImage($courtId)
    {
        try {
            $stmt = $this->conn->prepare("
            SELECT COUNT(*) as count 
            FROM court_images 
            WHERE court_id = ? AND is_primary = 1
        ");
            $stmt->execute([$courtId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] > 0;
        } catch (PDOException $e) {
            error_log("Check primary image error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Add court image
     */
    public function addCourtImage($data)
    {
        try {
            $stmt = $this->conn->prepare("
            INSERT INTO court_images (
                court_id, 
                image_url,
                cloudinary_public_id,
                image_type,
                display_order, 
                is_primary,
                caption,
                file_size,
                width,
                height,
                created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");

            $result = $stmt->execute([
                $data['court_id'],
                $data['image_url'],
                $data['cloudinary_public_id'] ?? null,
                $data['image_type'] ?? 'GALLERY',
                $data['display_order'],
                $data['is_primary'],
                $data['caption'] ?? null,
                $data['file_size'] ?? null,
                $data['width'] ?? null,
                $data['height'] ?? null
            ]);

            if ($result) {
                error_log("✅ Image saved: court_id={$data['court_id']}, cloudinary_id={$data['cloudinary_public_id']}");
                return $this->conn->lastInsertId();
            }

            return false;
        } catch (PDOException $e) {
            error_log("❌ Add court image error: " . $e->getMessage());
            return false;
        }
    }

    public function getCourtImageById($imageId)
    {
        try {
            $stmt = $this->conn->prepare("
            SELECT * FROM court_images WHERE id = ?
        ");
            $stmt->execute([$imageId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Get court image error: " . $e->getMessage());
            return null;
        }
    }
}
