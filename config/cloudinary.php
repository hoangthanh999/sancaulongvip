<?php
require __DIR__ . '/../vendor/autoload.php';

use Cloudinary\Cloudinary;

$cloudinary = new Cloudinary([
    'cloud' => [
        'cloud_name' => getenv('CLOUDINARY_CLOUD_NAME') ?: 'daycqatf8',
        'api_key'    => getenv('CLOUDINARY_API_KEY') ?: '198866832243758',
        'api_secret' => getenv('CLOUDINARY_API_SECRET') ?: 'stz41U-hjahRF_N-x8gruYaomHk',
    ],
]);

return $cloudinary;
