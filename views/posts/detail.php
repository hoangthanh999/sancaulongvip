
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($post['title']) ?> - Hệ thống quản lý sân cầu lông</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?= htmlspecialchars(mb_substr(strip_tags($post['content']), 0, 160)) ?>">
    <meta name="keywords" content="cầu lông, <?= htmlspecialchars($post['category_name']) ?>">
    <meta name="author" content="<?= htmlspecialchars($post['author_name']) ?>">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?= htmlspecialchars($post['title']) ?>">
    <meta property="og:description" content="<?= htmlspecialchars(mb_substr(strip_tags($post['content']), 0, 160)) ?>">
    <meta property="og:image" content="<?= $post['thumbnail'] ? htmlspecialchars($post['thumbnail']) : 'assets/images/default-post.jpg' ?>">
    <meta property="og:type" content="article">
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --light-bg: #f8f9fa;
            --dark-text: #212529;
            --border-color: #dee2e6;
            --shadow: 0 4px 15px rgba(0,0,0,0.1);
            --shadow-hover: 0 8px 25px rgba(0,0,0,0.15);
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-bottom: 50px;
        }

        /* ===== HEADER ===== */
        .page-header {
            background: white;
            padding: 20px 0;
            margin-bottom: 30px;
            box-shadow: var(--shadow);
        }

        .breadcrumb {
            background: transparent;
            margin: 0;
            padding: 0;
        }

        .breadcrumb-item a {
            color: var(--primary-color);
            text-decoration: none;
            transition: all 0.3s;
        }

        .breadcrumb-item a:hover {
            color: var(--secondary-color);
        }

        /* ===== ARTICLE CONTAINER ===== */
        .article-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        /* ===== ARTICLE HEADER ===== */
        .article-header {
            position: relative;
            height: 500px;
            overflow: hidden;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        }

        .article-header img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.9;
        }

        .article-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, transparent 100%);
            padding: 60px 40px 40px;
            color: white;
        }

        .article-category {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 15px;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .article-title {
            font-size: 42px;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .article-meta {
            display: flex;
            align-items: center;
            gap: 30px;
            flex-wrap: wrap;
            font-size: 15px;
        }

        .author-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 3px solid white;
            object-fit: cover;
        }

        .author-details h6 {
            margin: 0;
            font-weight: 600;
            font-size: 16px;
        }

        .author-details small {
            opacity: 0.9;
            font-size: 13px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .meta-item i {
            font-size: 18px;
        }

        /* ===== ARTICLE CONTENT ===== */
        .article-content {
            padding: 50px 40px;
        }

        .article-body {
            font-size: 18px;
            line-height: 1.8;
            color: #333;
            margin-bottom: 40px;
        }

        .article-body h2 {
            font-size: 32px;
            font-weight: 700;
            color: var(--dark-text);
            margin-top: 40px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid var(--primary-color);
        }

        .article-body h3 {
            font-size: 26px;
            font-weight: 600;
            color: var(--dark-text);
            margin-top: 30px;
            margin-bottom: 15px;
        }

        .article-body p {
            margin-bottom: 20px;
        }

        .article-body img {
            max-width: 100%;
            height: auto;
            border-radius: 15px;
            margin: 30px 0;
            box-shadow: var(--shadow);
        }

        .article-body blockquote {
            background: var(--light-bg);
            border-left: 5px solid var(--primary-color);
            padding: 20px 30px;
            margin: 30px 0;
            border-radius: 10px;
            font-style: italic;
            font-size: 20px;
            color: #555;
        }

        .article-body ul, .article-body ol {
            margin: 20px 0;
            padding-left: 30px;
        }

        .article-body li {
            margin-bottom: 10px;
        }

        /* ===== ARTICLE ACTIONS ===== */
        .article-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px 40px;
            border-top: 2px solid var(--border-color);
            border-bottom: 2px solid var(--border-color);
            background: var(--light-bg);
        }

        .action-buttons {
            display: flex;
            gap: 15px;
        }

        .action-btn {
            padding: 12px 30px;
            border-radius: 25px;
            border: 2px solid var(--border-color);
            background: white;
            color: var(--dark-text);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .action-btn:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .action-btn.liked {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            border-color: transparent;
        }

        .action-btn i {
            font-size: 18px;
        }

        .share-buttons {
            display: flex;
            gap: 10px;
        }

        .share-btn {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
        }

        .share-btn:hover {
            transform: translateY(-3px) scale(1.1);
        }

        .share-btn.facebook { background: #3b5998; }
        .share-btn.twitter { background: #1da1f2; }
        .share-btn.linkedin { background: #0077b5; }
        .share-btn.copy { background: #6c757d; }

        /* ===== AUTHOR BOX ===== */
        .author-box {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            padding: 40px;
            border-radius: 20px;
            margin: 40px 40px 0;
            color: white;
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .author-box-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 5px solid white;
            object-fit: cover;
            flex-shrink: 0;
        }

        .author-box-info h4 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .author-box-info p {
            opacity: 0.95;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .author-stats {
            display: flex;
            gap: 20px;
            margin-top: 15px;
        }

        .author-stats span {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
        }

        /* ===== COMMENTS SECTION ===== */
        .comments-section {
            padding: 40px;
        }

        .section-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark-text);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--primary-color);
        }

        .comment-form {
            background: var(--light-bg);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 40px;
        }

        .comment-form textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            resize: vertical;
            min-height: 120px;
            font-size: 16px;
            transition: all 0.3s;
        }

        .comment-form textarea:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .comment-submit {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border: none;
            padding: 12px 40px;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 15px;
        }

        .comment-submit:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .comment-item {
            display: flex;
            gap: 20px;
            padding: 25px;
            background: white;
            border-radius: 15px;
            margin-bottom: 20px;
            border: 2px solid var(--border-color);
            transition: all 0.3s;
        }

        .comment-item:hover {
            border-color: var(--primary-color);
            box-shadow: var(--shadow);
        }

        .comment-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }

        .comment-content {
            flex: 1;
        }

        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .comment-author {
            font-weight: 700;
            font-size: 16px;
            color: var(--dark-text);
        }

        .comment-date {
            font-size: 14px;
            color: #6c757d;
        }

        .comment-text {
            color: #555;
            line-height: 1.6;
        }

        /* ===== RELATED POSTS ===== */
        .related-posts {
            padding: 40px;
            background: var(--light-bg);
        }

        .related-post-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.3s;
            height: 100%;
        }

        .related-post-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .related-post-thumb {
            width: 100%;
            height: 200px;
            overflow: hidden;
        }

        .related-post-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .related-post-card:hover .related-post-thumb img {
            transform: scale(1.1);
        }

        .related-post-content {
            padding: 20px;
        }

        .related-post-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .related-post-title a {
            color: var(--dark-text);
            text-decoration: none;
            transition: color 0.3s;
        }

        .related-post-title a:hover {
            color: var(--primary-color);
        }

        .related-post-meta {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            color: #6c757d;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .article-header {
                height: 300px;
            }

            .article-overlay {
                padding: 30px 20px 20px;
            }

            .article-title {
                font-size: 28px;
            }

            .article-content {
                padding: 30px 20px;
            }

            .article-body {
                font-size: 16px;
            }

            .article-actions {
                flex-direction: column;
                gap: 20px;
                padding: 20px;
            }

            .action-buttons {
                width: 100%;
                justify-content: center;
            }

            .author-box {
                flex-direction: column;
                text-align: center;
                margin: 30px 20px 0;
                padding: 30px 20px;
            }

            .comments-section, .related-posts {
                padding: 30px 20px;
            }
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .article-container {
            animation: fadeInUp 0.6s ease-out;
        }

        /* ===== LOADING SKELETON ===== */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php?page=home"><i class="fas fa-home"></i> Trang chủ</a></li>
                    <li class="breadcrumb-item"><a href="index.php?page=posts">Tin tức</a></li>
                    <li class="breadcrumb-item"><a href="index.php?page=posts&category=<?= $post['category_id'] ?>"><?= htmlspecialchars($post['category_name']) ?></a></li>
                    <li class="breadcrumb-item active"><?= htmlspecialchars($post['title']) ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container">
        <!-- Article Container -->
        <div class="article-container">
            <!-- Article Header -->
            <div class="article-header">
                <?php if ($post['thumbnail']): ?>
                    <img src="<?= htmlspecialchars($post['thumbnail']) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
                <?php endif; ?>
                
                <div class="article-overlay">
                    <span class="article-category">
                        <i class="fas fa-folder"></i> <?= htmlspecialchars($post['category_name']) ?>
                    </span>
                    
                    <h1 class="article-title"><?= htmlspecialchars($post['title']) ?></h1>
                    
                    <div class="article-meta">
                        <div class="author-info">
                            <?php if ($post['author_avatar']): ?>
                                <img src="<?= htmlspecialchars($post['author_avatar']) ?>" alt="<?= htmlspecialchars($post['author_name']) ?>" class="author-avatar">
                            <?php else: ?>
                                <div class="author-avatar" style="background: white; color: var(--primary-color); display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 20px;">
                                    <?= strtoupper(substr($post['author_name'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="author-details">
                                <h6><?= htmlspecialchars($post['author_name']) ?></h6>
                                <small><i class="far fa-clock"></i> <?= date('d/m/Y H:i', strtotime($post['created_at'])) ?></small>
                            </div>
                        </div>
                        
                        <div class="meta-item">
                            <i class="fas fa-eye"></i>
                            <span><?= number_format($post['view_count']) ?> lượt xem</span>
                        </div>
                        
                        <div class="meta-item">
                            <i class="fas fa-heart"></i>
                            <span id="like-count"><?= number_format($post['like_count']) ?></span>
                        </div>
                        
                        <div class="meta-item">
                            <i class="fas fa-comment"></i>
                            <span id="comment-count"><?= number_format($post['comment_count']) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Article Content -->
            <div class="article-content">
                <div class="article-body">
                    <?= $post['content'] ?>
                </div>
            </div>

            <!-- Article Actions -->
            <div class="article-actions">
                <div class="action-buttons">
                    <button class="action-btn" id="like-btn" onclick="toggleLike(<?= $post['id'] ?>)">
                        <i class="fas fa-heart"></i>
                        <span id="like-text">Thích</span>
                    </button>
                    
                    <button class="action-btn" onclick="scrollToComments()">
                        <i class="fas fa-comment"></i>
                        <span>Bình luận</span>
                    </button>
                </div>
                
                <div class="share-buttons">
                    <button class="share-btn facebook" onclick="shareOnFacebook()" title="Chia sẻ lên Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </button>
                    <button class="share-btn twitter" onclick="shareOnTwitter()" title="Chia sẻ lên Twitter">
                        <i class="fab fa-twitter"></i>
                    </button>
                    <button class="share-btn linkedin" onclick="shareOnLinkedIn()" title="Chia sẻ lên LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </button>
                    <button class="share-btn copy" onclick="copyLink()" title="Sao chép liên kết">
                        <i class="fas fa-link"></i>
                    </button>
                </div>
            </div>

            <!-- Author Box -->
            <div class="author-box">
                <?php if ($post['author_avatar']): ?>
                    <img src="<?= htmlspecialchars($post['author_avatar']) ?>" alt="<?= htmlspecialchars($post['author_name']) ?>" class="author-box-avatar">
                <?php else: ?>
                    <div class="author-box-avatar" style="background: white; color: var(--primary-color); display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 40px;">
                        <?= strtoupper(substr($post['author_name'], 0, 1)) ?>
                    </div>
                <?php endif; ?>
                
                <div class="author-box-info">
                    <h4><?= htmlspecialchars($post['author_name']) ?></h4>
                    <p><?= htmlspecialchars($post['author_email']) ?></p>
                    <div class="author-stats">
                        <span><i class="fas fa-newspaper"></i> 25 bài viết</span>
                        <span><i class="fas fa-users"></i> 1.2K người theo dõi</span>
                    </div>
                </div>
            </div>

            <!-- Comments Section -->
            <div class="comments-section" id="comments-section">
                <h3 class="section-title">
                    <i class="fas fa-comments"></i>
                    Bình luận (<?= count($comments) ?>)
                </h3>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="comment-form">
                        <form id="comment-form" onsubmit="submitComment(event)">
                            <textarea name="comment" placeholder="Viết bình luận của bạn..." required></textarea>
                            <button type="submit" class="comment-submit">
                                <i class="fas fa-paper-plane"></i> Gửi bình luận
                            </button>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        Vui lòng <a href="index.php?page=login">đăng nhập</a> để bình luận
                    </div>
                <?php endif; ?>

                <div id="comments-list">
                    <?php if (empty($comments)): ?>
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-comments" style="font-size: 60px; opacity: 0.3;"></i>
                            <p class="mt-3">Chưa có bình luận nào. Hãy là người đầu tiên!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($comments as $comment): ?>
                            <div class="comment-item">
                                <?php if ($comment['user_avatar']): ?>
                                    <img src="<?= htmlspecialchars($comment['user_avatar']) ?>" alt="<?= htmlspecialchars($comment['user_name']) ?>" class="comment-avatar">
                                <?php else: ?>
                                    <div class="comment-avatar" style="background: var(--primary-color); color: white; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                        <?= strtoupper(substr($comment['user_name'], 0, 1)) ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="comment-content">
                                    <div class="comment-header">
                                        <span class="comment-author"><?= htmlspecialchars($comment['user_name']) ?></span>
                                        <span class="comment-date">
                                            <i class="far fa-clock"></i>
                                            <?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?>
                                        </span>
                                    </div>
                                    <p class="comment-text"><?= nl2br(htmlspecialchars($comment['comment'])) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Related Posts -->
        <?php if (!empty($relatedPosts)): ?>
            <div class="article-container">
                <div class="related-posts">
                    <h3 class="section-title">
                        <i class="fas fa-newspaper"></i>
                        Bài viết liên quan
                    </h3>
                    
                    <div class="row">
                        <?php foreach ($relatedPosts as $relatedPost): ?>
                            <div class="col-md-3 mb-4">
                                <div class="related-post-card">
                                    <div class="related-post-thumb">
                                        <?php if ($relatedPost['thumbnail']): ?>
                                            <img src="<?= htmlspecialchars($relatedPost['thumbnail']) ?>" alt="<?= htmlspecialchars($relatedPost['title']) ?>">
                                        <?php else: ?>
                                            <div style="width:100%;height:100%;background:linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);display:flex;align-items:center;justify-content:center;color:white;font-size:40px;">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="related-post-content">
                                        <h4 class="related-post-title">
                                            <a href="index.php?page=posts&action=detail&slug=<?= htmlspecialchars($relatedPost['slug']) ?>">
                                                <?= htmlspecialchars($relatedPost['title']) ?>
                                            </a>
                                        </h4>
                                        <div class="related-post-meta">
                                            <span><i class="fas fa-eye"></i> <?= number_format($relatedPost['view_count']) ?></span>
                                            <span><i class="fas fa-heart"></i> <?= number_format($relatedPost['like_count']) ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Toggle Like
        function toggleLike(postId) {
        <?php if (!isset($_SESSION['user_id'])): ?>
            Swal.fire({
                icon: 'warning',
                title: 'Vui lòng đăng nhập',
                text: 'Bạn cần đăng nhập để thích bài viết này',
                showCancelButton: true,
                confirmButtonText: 'Đăng nhập',
                cancelButtonText: 'Hủy',
                confirmButtonColor: '#667eea'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'index.php?page=login';
                }
            });
            return;
        <?php endif; ?>

        const likeBtn = document.getElementById('like-btn');
        const likeCount = document.getElementById('like-count');
        
        // Disable button
        likeBtn.disabled = true;
        
        // ✅ SỬA: Gửi đến đúng endpoint
        fetch('index.php?page=posts&action=like', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'post_id=' + postId
        })
        .then(response => response.json())
        .then(data => {
            console.log('Like response:', data); // Debug
            
            if (data.success) {
                // ✅ CẬP NHẬT UI
                if (data.liked) {
                    likeBtn.classList.add('liked');
                    likeBtn.innerHTML = '<i class="fas fa-heart"></i><span id="like-text">Đã thích</span>';
                } else {
                    likeBtn.classList.remove('liked');
                    likeBtn.innerHTML = '<i class="fas fa-heart"></i><span id="like-text">Thích</span>';
                }
                
                // ✅ CẬP NHẬT SỐ LƯỢNG
                document.getElementById('like-count').textContent = new Intl.NumberFormat('vi-VN').format(data.like_count);
                
                // Animation
                likeBtn.classList.add('animate__animated', 'animate__heartBeat');
                setTimeout(() => {
                    likeBtn.classList.remove('animate__animated', 'animate__heartBeat');
                }, 1000);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi',
                    text: data.message || 'Có lỗi xảy ra',
                    confirmButtonColor: '#667eea'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Lỗi',
                text: 'Không thể kết nối đến máy chủ',
                confirmButtonColor: '#667eea'
            });
        })
        .finally(() => {
            likeBtn.disabled = false;
        });
    }

        // Submit Comment
       function submitComment(event) {
        event.preventDefault();
        
        const form = document.getElementById('comment-form');
        const formData = new FormData(form);
        formData.append('post_id', <?= $post['id'] ?>);
        
        const submitBtn = form.querySelector('.comment-submit');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang gửi...';
        
        // ✅ SỬA: Gửi đến đúng endpoint
        fetch('index.php?page=posts&action=comment', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            console.log('Comment response:', data); // Debug
            
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công',
                    text: 'Bình luận của bạn đã được gửi',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi',
                    text: data.message || 'Có lỗi xảy ra',
                    confirmButtonColor: '#667eea'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Lỗi',
                text: 'Không thể kết nối đến máy chủ',
                confirmButtonColor: '#667eea'
            });
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Gửi bình luận';
        });
    }

        // Scroll to Comments
        function scrollToComments() {
            document.getElementById('comments-section').scrollIntoView({ 
                behavior: 'smooth',
                block: 'start'
            });
        }

        // Share on Facebook
        function shareOnFacebook() {
            const url = encodeURIComponent(window.location.href);
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'width=600,height=400');
        }

        // Share on Twitter
        function shareOnTwitter() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent('<?= addslashes($post['title']) ?>');
            window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank', 'width=600,height=400');
        }

        // Share on LinkedIn
        function shareOnLinkedIn() {
            const url = encodeURIComponent(window.location.href);
            window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${url}`, '_blank', 'width=600,height=400');
        }

        // Copy Link
        function copyLink() {
            const url = window.location.href;
            
            if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Đã sao chép',
                        text: 'Liên kết đã được sao chép vào clipboard',
                        timer: 2000,
                        showConfirmButton: false
                    });
                });
            } else {
                // Fallback for older browsers
                const input = document.createElement('input');
                input.value = url;
                document.body.appendChild(input);
                input.select();
                document.execCommand('copy');
                document.body.removeChild(input);
                
                Swal.fire({
                    icon: 'success',
                    title: 'Đã sao chép',
                    text: 'Liên kết đã được sao chép vào clipboard',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        }

        // Check if user already liked this post
       <?php if (isset($_SESSION['user_id'])): ?>
    fetch('index.php?page=posts&action=check_like&post_id=<?= $post['id'] ?>')
        .then(response => response.json())
        .then(data => {
            console.log('Check like response:', data); // Debug
            if (data.liked) {
                const likeBtn = document.getElementById('like-btn');
                likeBtn.classList.add('liked');
                likeBtn.innerHTML = '<i class="fas fa-heart"></i><span id="like-text">Đã thích</span>';
            }
        })
        .catch(error => {
            console.error('Error checking like status:', error);
        });
    <?php endif; ?>

        // Reading Progress Bar
        window.addEventListener('scroll', () => {
            const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            
            // Create progress bar if not exists
            if (!document.getElementById('reading-progress')) {
                const progressBar = document.createElement('div');
                progressBar.id = 'reading-progress';
                progressBar.style.cssText = `
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 0%;
                    height: 4px;
                    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
                    z-index: 9999;
                    transition: width 0.1s;
                `;
                document.body.appendChild(progressBar);
            }
            
            document.getElementById('reading-progress').style.width = scrolled + '%';
        });

        // Image Zoom on Click
        document.querySelectorAll('.article-body img').forEach(img => {
            img.style.cursor = 'pointer';
            img.addEventListener('click', function() {
                Swal.fire({
                    imageUrl: this.src,
                    imageAlt: this.alt,
                    showConfirmButton: false,
                    showCloseButton: true,
                    background: 'rgba(0,0,0,0.9)',
                    customClass: {
                        image: 'img-fluid'
                    }
                });
            });
        });

        // Lazy Loading Images
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('skeleton');
                        observer.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }
    </script>
<?php  include 'views/layouts/customer_footer.php'; ?>
