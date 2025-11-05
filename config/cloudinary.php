<?php
require __DIR__ . '/../vendor/autoload.php';

use Cloudinary\Cloudinary;

$cloudinary = new Cloudinary([
    'cloud' => [
        'cloud_name' => 'daycqatf8', // ✅ cloud_name thật
        'api_key'    => '198866832243758', // ✅ API Key
        'api_secret' => 'stz41U-hjahRF_N-x8gruYaomHk', // ✅ API Secret
    ],
]);

return $cloudinary;
