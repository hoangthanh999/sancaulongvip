<?php

/**
 * Cloudinary Configuration & Helper Functions
 * ✅ FIXED: Prevent function redeclaration
 */

// ✅ CHECK AUTOLOAD
$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    error_log("❌ FATAL: vendor/autoload.php not found at: {$autoloadPath}");

    // ✅ FALLBACK FUNCTIONS (only if not already defined)
    if (!function_exists('uploadToCloudinary')) {
        function uploadToCloudinary($filePath, $folder = 'courts', $options = [])
        {
            return ['success' => false, 'error' => 'Cloudinary SDK chưa được cài đặt'];
        }
    }

    if (!function_exists('deleteFromCloudinary')) {
        function deleteFromCloudinary($publicId)
        {
            return false;
        }
    }

    return null;
}

require_once $autoloadPath;

use Cloudinary\Cloudinary;

// ✅ KHỞI TẠO CLOUDINARY (CHỈ 1 LẦN)
if (!isset($GLOBALS['cloudinary_instance'])) {
    $GLOBALS['cloudinary_instance'] = null;

    try {
        // ✅ LẤY CREDENTIALS
        $cloudName = getenv('CLOUDINARY_CLOUD_NAME') ?: 'daycqatf8';
        $apiKey = getenv('CLOUDINARY_API_KEY') ?: '198866832243758';
        $apiSecret = getenv('CLOUDINARY_API_SECRET') ?: 'stz41U-hjahRF_N-x8gruYaomHk';

        // ✅ VALIDATE
        if (empty($cloudName) || empty($apiKey) || empty($apiSecret)) {
            throw new Exception("Missing Cloudinary credentials");
        }

        // ✅ KHỞI TẠO
        $GLOBALS['cloudinary_instance'] = new Cloudinary([
            'cloud' => [
                'cloud_name' => $cloudName,
                'api_key'    => $apiKey,
                'api_secret' => $apiSecret,
            ],
        ]);

        error_log("✅ Cloudinary initialized: {$cloudName}");
    } catch (Exception $e) {
        error_log("❌ Cloudinary init failed: " . $e->getMessage());
        $GLOBALS['cloudinary_instance'] = null;
    }
}

/**
 * ✅ UPLOAD TO CLOUDINARY
 */
if (!function_exists('uploadToCloudinary')) {
    function uploadToCloudinary($filePath, $folder = 'courts', $options = [])
    {
        $cloudinary = $GLOBALS['cloudinary_instance'] ?? null;

        if (!$cloudinary) {
            error_log("❌ uploadToCloudinary: Cloudinary instance is NULL");
            return [
                'success' => false,
                'error' => 'Cloudinary chưa được khởi tạo'
            ];
        }

        try {
            // ✅ VALIDATE FILE
            if (!file_exists($filePath)) {
                throw new Exception("File không tồn tại: {$filePath}");
            }

            $fileSize = filesize($filePath);
            if ($fileSize === false || $fileSize === 0) {
                throw new Exception("File rỗng hoặc không đọc được");
            }

            error_log("📤 Uploading: {$filePath} ({$fileSize} bytes)");

            // ✅ MERGE OPTIONS
            $defaultOptions = [
                'folder' => $folder,
                'resource_type' => 'image',
                'transformation' => [
                    'quality' => 'auto:good',
                    'fetch_format' => 'auto'
                ]
            ];

            $uploadOptions = array_merge($defaultOptions, $options);

            // ✅ UPLOAD
            $result = $cloudinary->uploadApi()->upload($filePath, $uploadOptions);

            error_log("✅ Upload success: {$result['secure_url']}");

            return [
                'success' => true,
                'url' => $result['secure_url'],
                'public_id' => $result['public_id'],
                'width' => $result['width'] ?? null,
                'height' => $result['height'] ?? null,
                'size' => $result['bytes'] ?? $fileSize,
                'format' => $result['format'] ?? 'unknown'
            ];
        } catch (Exception $e) {
            error_log("❌ Upload error: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}

/**
 * ✅ DELETE FROM CLOUDINARY
 */
if (!function_exists('deleteFromCloudinary')) {
    function deleteFromCloudinary($publicId)
    {
        $cloudinary = $GLOBALS['cloudinary_instance'] ?? null;

        if (!$cloudinary) {
            error_log("❌ deleteFromCloudinary: Cloudinary instance is NULL");
            return false;
        }

        try {
            error_log("🗑️ Deleting: {$publicId}");

            $result = $cloudinary->uploadApi()->destroy($publicId);
            $success = ($result['result'] ?? '') === 'ok';

            if ($success) {
                error_log("✅ Delete success: {$publicId}");
            } else {
                error_log("⚠️ Delete failed: " . json_encode($result));
            }

            return $success;
        } catch (Exception $e) {
            error_log("❌ Delete error: " . $e->getMessage());
            return false;
        }
    }
}

// ✅ RETURN INSTANCE (FOR COMPATIBILITY)
return $GLOBALS['cloudinary_instance'] ?? null;
