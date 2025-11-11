<?php
require 'config/cloudinary.php';

echo "=== CLOUDINARY TEST ===\n";
echo "Instance: " . (is_object($GLOBALS['cloudinary_instance'] ?? null) ? 'OK' : 'NULL') . "\n";

if (isset($GLOBALS['cloudinary_instance']) && is_object($GLOBALS['cloudinary_instance'])) {
    echo "✅ Cloudinary initialized successfully!\n";
    echo "Class: " . get_class($GLOBALS['cloudinary_instance']) . "\n";
} else {
    echo "❌ Cloudinary instance is NULL\n";
}
