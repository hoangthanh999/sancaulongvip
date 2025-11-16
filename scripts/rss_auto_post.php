<?php
require_once __DIR__ . '/../helpers/functions.php';
/**
 * ========================================
 * 🤖 TỰ ĐỘNG ĐĂNG BÀI TỪ RSS FEED
 * ========================================
 * Chạy: php scripts/rss_auto_post.php
 */

// ============ CẤU HÌNH ============
define('API_URL', 'https://sancaulongvip-23088db47546.herokuapp.com/index.php?page=api&endpoint=posts-create');
define('API_KEY', 'my-secret-2025');

// Danh sách RSS feeds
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
    ],
    // Thêm nhiều nguồn khác...
];

define('MAX_POSTS_PER_FEED', 3); // Số bài tối đa mỗi nguồn
define('DELAY_BETWEEN_POSTS', 3); // Delay giữa các post (giây)

// ============ HÀM XỬ LÝ ============

/**
 * Lấy dữ liệu RSS
 */
function fetchRSS($url)
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => false
    ]);

    $xmlData = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode != 200 || !$xmlData) {
        throw new Exception("Không thể tải RSS feed (HTTP $httpCode)");
    }

    $xml = @simplexml_load_string($xmlData);
    if ($xml === false) {
        throw new Exception("Không thể parse XML");
    }

    return $xml;
}

/**
 * Làm sạch HTML
 */
function cleanHTML($html)
{
    // Loại bỏ các thẻ nguy hiểm
    $html = strip_tags($html, '<p><br><strong><b><em><i><a><ul><ol><li><h2><h3><h4><img>');

    // Loại bỏ inline styles
    $html = preg_replace('/style="[^"]*"/', '', $html);

    // Loại bỏ khoảng trắng thừa
    $html = preg_replace('/\s+/', ' ', $html);

    return trim($html);
}

/**
 * Trích xuất ảnh từ content
 */
function extractImage($description)
{
    // Thử tìm thẻ img
    if (preg_match('/<img[^>]+src="([^">]+)"/', $description, $matches)) {
        return $matches[1];
    }

    // Thử tìm URL ảnh trực tiếp
    if (preg_match('/(https?:\/\/[^\s]+\.(jpg|jpeg|png|gif|webp))/i', $description, $matches)) {
        return $matches[1];
    }

    return null;
}

/**
 * Chuyển đổi RSS item thành post data
 */
function transformRSSItem($item, $categoryId, $sourceName)
{
    $title = (string)$item->title;
    $description = (string)$item->description;
    $link = (string)$item->link;

    // Lấy ảnh
    $thumbnail = null;

    // 1. Từ enclosure
    if (isset($item->enclosure['url'])) {
        $thumbnail = (string)$item->enclosure['url'];
    }

    // 2. Từ media:thumbnail (namespace)
    if (!$thumbnail && isset($item->children('media', true)->thumbnail)) {
        $thumbnail = (string)$item->children('media', true)->thumbnail->attributes()->url;
    }

    // 3. Từ description
    if (!$thumbnail) {
        $thumbnail = extractImage($description);
    }

    // 4. Ảnh mặc định
    if (!$thumbnail) {
        $thumbnail = 'https://picsum.photos/800/600?random=' . rand(1000, 9999);
    }

    // Làm sạch content
    $content = cleanHTML($description);

    // Thêm link nguồn
    $content .= "\n\n<p><em>📰 Nguồn: <a href='$link' target='_blank' rel='nofollow'>$sourceName</a></em></p>";

    // Tạo excerpt (150 ký tự đầu)
    $excerpt = mb_substr(strip_tags($description), 0, 150) . '...';

    return [
        'title' => $title,
        'content' => $content,
        'excerpt' => $excerpt,
        'category_id' => $categoryId,
        'status' => 'PUBLISHED',
        'author_id' => 1,
        'thumbnail_url' => $thumbnail,
        'meta_data' => json_encode([
            'source_url' => $link,
            'source_name' => $sourceName,
            'published_date' => isset($item->pubDate) ? (string)$item->pubDate : null
        ])
    ];
}

/**
 * Đăng bài lên API
 */
function createPost($postData)
{
    $ch = curl_init(API_URL);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($postData),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'X-API-KEY: ' . API_KEY
        ],
        CURLOPT_TIMEOUT => 30
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        throw new Exception("cURL Error: $error");
    }

    $result = json_decode($response, true);

    return [
        'http_code' => $httpCode,
        'response' => $result
    ];
}

/**
 * Kiểm tra bài viết đã tồn tại chưa
 */
function isPostExists($title)
{
    $logFile = __DIR__ . '/posted_titles.log';

    if (!file_exists($logFile)) {
        return false;
    }

    $titleHash = md5(trim(strtolower($title)));
    $postedHashes = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    return in_array($titleHash, $postedHashes);
}

/**
 * Lưu log bài viết đã đăng
 */
function logPostedTitle($title)
{
    $logFile = __DIR__ . '/posted_titles.log';
    $titleHash = md5(trim(strtolower($title)));
    file_put_contents($logFile, $titleHash . "\n", FILE_APPEND);
}

/**
 * Format thời gian
 */
function formatDuration($seconds)
{
    if ($seconds < 60) return $seconds . 's';
    if ($seconds < 3600) return floor($seconds / 60) . 'm ' . ($seconds % 60) . 's';
    return floor($seconds / 3600) . 'h ' . floor(($seconds % 3600) / 60) . 'm';
}

// ============ MAIN PROCESS ============

$startTime = time();

echo "\n";
echo "╔════════════════════════════════════════════════════════╗\n";
echo "║       🤖 TỰ ĐỘNG ĐĂNG BÀI TỪ RSS FEED                 ║\n";
echo "╚════════════════════════════════════════════════════════╝\n";
echo "\n";
echo "⏰ Thời gian: " . date('Y-m-d H:i:s') . "\n";
echo "🌐 API URL: " . API_URL . "\n";
echo "📡 Số nguồn RSS: " . count($RSS_FEEDS) . "\n";
echo "📊 Giới hạn: " . MAX_POSTS_PER_FEED . " bài/nguồn\n";
echo "\n";
echo str_repeat("─", 60) . "\n\n";

$totalPosted = 0;
$totalSkipped = 0;
$totalFailed = 0;

foreach ($RSS_FEEDS as $feed) {
    echo "📡 Nguồn: {$feed['name']}\n";
    echo "   URL: {$feed['url']}\n";

    try {
        // Lấy RSS feed
        $rss = fetchRSS($feed['url']);
        $totalItems = count($rss->channel->item);
        echo "   ✅ Đã tải: $totalItems bài\n\n";

        $posted = 0;
        $skipped = 0;
        $failed = 0;

        foreach ($rss->channel->item as $item) {
            if ($posted >= MAX_POSTS_PER_FEED) {
                echo "   ⚠️ Đã đạt giới hạn " . MAX_POSTS_PER_FEED . " bài\n";
                break;
            }

            $title = (string)$item->title;
            $shortTitle = mb_substr($title, 0, 50) . (mb_strlen($title) > 50 ? '...' : '');

            echo "   📝 $shortTitle\n";

            // Kiểm tra trùng lặp
            if (isPostExists($title)) {
                echo "      ⏭️  Bỏ qua (đã đăng)\n\n";
                $skipped++;
                continue;
            }

            try {
                // Transform data
                $postData = transformRSSItem($item, $feed['category_id'], $feed['name']);

                // Đăng bài
                $result = createPost($postData);

                if ($result['http_code'] == 201 && isset($result['response']['success']) && $result['response']['success']) {
                    echo "      ✅ Thành công!\n";
                    echo "      🆔 ID: " . $result['response']['data']['id'] . "\n";
                    echo "      🔗 " . $result['response']['data']['url'] . "\n";

                    logPostedTitle($title);
                    $posted++;
                    $totalPosted++;
                } else {
                    $errorMsg = $result['response']['message'] ?? 'Unknown error';
                    echo "      ❌ Thất bại: $errorMsg\n";
                    $failed++;
                    $totalFailed++;
                }
            } catch (Exception $e) {
                echo "      ❌ Lỗi: " . $e->getMessage() . "\n";
                $failed++;
                $totalFailed++;
            }

            echo "\n";

            // Delay giữa các post
            if ($posted < MAX_POSTS_PER_FEED) {
                sleep(DELAY_BETWEEN_POSTS);
            }
        }

        echo "   📊 Kết quả nguồn này: ✅ $posted | ⏭️ $skipped | ❌ $failed\n";
        $totalSkipped += $skipped;
    } catch (Exception $e) {
        echo "   ❌ Lỗi tải RSS: " . $e->getMessage() . "\n";
    }

    echo "\n" . str_repeat("─", 60) . "\n\n";
}

$endTime = time();
$duration = $endTime - $startTime;

echo "╔════════════════════════════════════════════════════════╗\n";
echo "║                    📊 TỔNG KẾT                         ║\n";
echo "╚════════════════════════════════════════════════════════╝\n";
echo "\n";
echo "✅ Đã đăng:    $totalPosted bài\n";
echo "⏭️  Bỏ qua:    $totalSkipped bài\n";
echo "❌ Thất bại:   $totalFailed bài\n";
echo "⏱️  Thời gian:  " . formatDuration($duration) . "\n";
echo "\n";

if ($totalPosted > 0) {
    echo "🎉 Hoàn thành! Đã đăng $totalPosted bài viết mới.\n";
} else {
    echo "ℹ️  Không có bài viết mới để đăng.\n";
}

echo "\n";
