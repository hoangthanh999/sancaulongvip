<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Cloudinary\Cloudinary;

try {
    // ✅ Khởi tạo Cloudinary
    $cloudinary = new Cloudinary([
        'cloud' => [
            'cloud_name' => getenv('CLOUDINARY_CLOUD_NAME') ?: 'daycqatf8',
            'api_key'    => getenv('CLOUDINARY_API_KEY') ?: '198866832243758',
            'api_secret' => getenv('CLOUDINARY_API_SECRET') ?: 'stz41U-hjahRF_N-x8gruYaomHk',
        ],
    ]);

    /**
     * Upload ảnh lên Cloudinary
     */
    function uploadToCloudinary($filePath, $folder = 'courts', $options = [])
    {
        global $cloudinary;

        try {
            $defaultOptions = [
                'folder' => $folder,
                'resource_type' => 'image',
                'transformation' => [
                    'quality' => 'auto:good',
                    'fetch_format' => 'auto'
                ]
            ];

            $uploadOptions = array_merge($defaultOptions, $options);

            $result = $cloudinary->uploadApi()->upload($filePath, $uploadOptions);

            return [
                'success' => true,
                'url' => $result['secure_url'],
                'public_id' => $result['public_id'],
                'width' => $result['width'],
                'height' => $result['height'],
                'size' => $result['bytes'],
                'format' => $result['format']
            ];
        } catch (Exception $e) {
            error_log("❌ Cloudinary upload error: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Xóa ảnh trên Cloudinary
     */
    function deleteFromCloudinary($publicId)
    {
        global $cloudinary;

        try {
            $result = $cloudinary->uploadApi()->destroy($publicId);
            return $result['result'] === 'ok';
        } catch (Exception $e) {
            error_log("❌ Cloudinary delete error: " . $e->getMessage());
            return false;
        }
    }

    return $cloudinary;
} catch (Exception $e) {
    error_log("❌ Cloudinary init error: " . $e->getMessage());
    throw new Exception("Không thể khởi tạo Cloudinary: " . $e->getMessage());
}
