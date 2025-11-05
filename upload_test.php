<?php
$cloudinary = require __DIR__ . '/config/cloudinary.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image']['tmp_name'];

    try {
        $upload = $cloudinary->uploadApi()->upload($file, [
            'folder' => 'test_uploads', // tên folder trên Cloudinary
        ]);

        echo "<h2>✅ Upload thành công!</h2>";
        echo "<img src='{$upload['secure_url']}' width='300'><br><br>";
        echo "URL ảnh: <a href='{$upload['secure_url']}' target='_blank'>{$upload['secure_url']}</a>";
    } catch (Exception $e) {
        echo "<h3>❌ Lỗi upload: " . $e->getMessage() . "</h3>";
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="image" required>
    <button type="submit">Upload Ảnh Lên Cloudinary</button>
</form>
