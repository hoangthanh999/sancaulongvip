<?php

/**
 * RSS Auto Post Script
 * Tự động lấy tin từ RSS feeds và đăng bài
 */

// ============================================
// LOAD DEPENDENCIES
// ============================================
require_once __DIR__ . '/../helpers/functions.php'; // ✅ Load polyfill

// ============================================
// CONFIGURATION
// ============================================
$API_URL = 'https://sancaulongvip-23088db47546.herokuapp.com/index.php?page=api&endpoint=posts-create';
$LOG_FILE = __DIR__ . '/posted_titles.log';
$MAX_POSTS_PER_FEED = 3;
$DELAY_BETWEEN_POSTS = 3;

$RSS_FEEDS = [
    [
        'url' => 'https://vnexpress.net/rss/the-thao.rss',
        'category_id' => 1,
        'name' => 'VnExpress Thể thao'
    ],
    [
        'url' => 'https://thanhnien.vn/rss/the-thao.rss',
        'category_id' => 1,
        'name' => 'Thanh Niên Thể thao'
    ]
];

// ============================================
// RSS-SPECIFIC FUNCTIONS ONLY
// ============================================

function loadPostedTitles($logFile)
{
    if (!file_exists($logFile)) {
        return [];
    }
    $content = file_get_contents($logFile);
    return array_filter(array_map('trim', explode("\n", $content)));
}

function savePostedTitle($logFile, $title)
{
    file_put_contents($logFile, $title . "\n", FILE_APPEND);
}

function fetchRSSFeed($url)
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200 || !$response) {
        return false;
    }

    return simplexml_load_string($response);
}

function extractImageFromDescription($description)
{
    if (preg_match('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $description, $matches)) {
        return $matches[1];
    }
    return null;
}

function cleanDescription($description)
{
    $text = strip_tags($description);
    $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
    $text = preg_replace('/\s+/', ' ', $text);
    return trim($text);
}

function createExcerpt($description, $length = 200)
{
    $clean = cleanDescription($description);

    // ✅ Dùng mb_substr từ helpers/functions.php
    if (mb_strlen($clean, 'UTF-8') <= $length) {
        return $clean;
    }

    $excerpt = mb_substr($clean, 0, $length, 'UTF-8');

    // Cắt ở khoảng trắng cuối cùng
    $lastSpace = mb_strrpos($excerpt, ' ', 0, 'UTF-8');
    if ($lastSpace !== false && $lastSpace > $length - 50) {
        $excerpt = mb_substr($excerpt, 0, $lastSpace, 'UTF-8');
    }

    return rtrim($excerpt, '.,;:!?') . '...';
}

function postToAPI($apiUrl, $data)
{
    $ch = curl_init($apiUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Accept: application/json'
        ],
        CURLOPT_TIMEOUT => 30
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200 && $httpCode !== 201) {
        return ['success' => false, 'message' => "HTTP $httpCode"];
    }

    $result = json_decode($response, true);
    return $result ?: ['success' => false, 'message' => 'Invalid JSON response'];
}

// ============================================
// MAIN SCRIPT
// ============================================

echo "\n";
echo "╔════════════════════════════════════════════════════════╗\n";
echo "║       🤖 TỰ ĐỘNG ĐĂNG BÀI TỪ RSS FEED                 ║\n";
echo "╚════════════════════════════════════════════════════════╝\n";
echo "\n";

echo "⏰ Thời gian: " . date('Y-m-d H:i:s') . "\n";
echo "🌐 API URL: $API_URL\n";
echo "📡 Số nguồn RSS: " . count($RSS_FEEDS) . "\n";
echo "📊 Giới hạn: $MAX_POSTS_PER_FEED bài/nguồn\n";
echo "\n";

$postedTitles = loadPostedTitles($LOG_FILE);
echo "📋 Đã có " . count($postedTitles) . " bài trong log\n";
echo "\n";

$totalPosted = 0;
$totalSkipped = 0;
$totalFailed = 0;

foreach ($RSS_FEEDS as $feed) {
    echo "────────────────────────────────────────────────────────────\n";
    echo "\n";
    echo "📡 Nguồn: {$feed['name']}\n";
    echo "URL: {$feed['url']}\n";

    $xml = fetchRSSFeed($feed['url']);

    if (!$xml) {
        echo "❌ Không thể tải RSS feed\n";
        continue;
    }

    $items = $xml->channel->item;
    echo "✅ Đã tải: " . count($items) . " bài\n";
    echo "\n";

    $posted = 0;

    foreach ($items as $item) {
        if ($posted >= $MAX_POSTS_PER_FEED) {
            echo "✅ Đã đăng đủ $MAX_POSTS_PER_FEED bài từ nguồn này\n";
            break;
        }

        $title = (string)$item->title;

        if (in_array($title, $postedTitles)) {
            echo "📝 {$title}\n";
            echo "   ⏭️  Bỏ qua (đã đăng)\n";
            echo "\n";
            $totalSkipped++;
            continue;
        }

        $description = (string)$item->description;
        $link = (string)$item->link;
        $pubDate = (string)$item->pubDate;

        $imageUrl = extractImageFromDescription($description);
        $excerpt = createExcerpt($description);

        $postData = [
            'title' => $title,
            'content' => $description,
            'excerpt' => $excerpt,
            'category_id' => $feed['category_id'],
            'featured_image' => $imageUrl,
            'source_url' => $link,
            'published_at' => date('Y-m-d H:i:s', strtotime($pubDate))
        ];

        echo "📝 {$title}\n";
        echo "   🔄 Đang đăng...\n";

        $result = postToAPI($API_URL, $postData);

        if ($result['success'] ?? false) {
            echo "   ✅ Thành công! ID: " . ($result['data']['id'] ?? 'N/A') . "\n";
            savePostedTitle($LOG_FILE, $title);
            $postedTitles[] = $title;
            $posted++;
            $totalPosted++;

            if ($posted < $MAX_POSTS_PER_FEED) {
                echo "\n";
                echo "⏱️  Chờ $DELAY_BETWEEN_POSTS giây...\n";
                echo "\n";
                sleep($DELAY_BETWEEN_POSTS);
            }
        } else {
            echo "   ❌ Thất bại: " . ($result['message'] ?? 'Unknown error') . "\n";
            $totalFailed++;
        }

        echo "\n";
    }
}

echo "────────────────────────────────────────────────────────────\n";
echo "\n";
echo "╔════════════════════════════════════════════════════════╗\n";
echo "║                    📊 TỔNG KẾT                         ║\n";
echo "╚════════════════════════════════════════════════════════╝\n";
echo "\n";
echo "✅ Đã đăng:    $totalPosted bài\n";
echo "⏭️  Bỏ qua:    $totalSkipped bài\n";
echo "❌ Thất bại:   $totalFailed bài\n";
echo "\n";
echo "🎉 Hoàn thành!\n";
echo "\n";
