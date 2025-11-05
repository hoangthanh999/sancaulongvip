<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tin tức - Hệ thống quản lý sân cầu lông</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            padding: 30px 0;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .page-header h1 {
            color: var(--primary-color);
            font-weight: 700;
            margin: 0;
        }

        .page-header .breadcrumb {
            background: transparent;
            margin: 0;
            padding: 0;
        }

        /* ===== SEARCH & FILTER ===== */
        .search-filter-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding: 12px 45px 12px 20px;
            border: 2px solid var(--border-color);
            border-radius: 25px;
            width: 100%;
            transition: all 0.3s;
        }

        .search-box input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .search-box button {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--primary-color);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s;
        }

        .search-box button:hover {
            background: var(--secondary-color);
            transform: translateY(-50%) scale(1.1);
        }

        .category-filter {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 15px;
        }

        .category-badge {
            padding: 8px 20px;
            border-radius: 20px;
            border: 2px solid var(--border-color);
            background: white;
            color: var(--dark-text);
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 500;
        }

        .category-badge:hover,
        .category-badge.active {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border-color: transparent;
            transform: translateY(-2px);
        }

        /* ===== POST CARD ===== */
        .post-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .post-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .post-thumbnail {
            position: relative;
            width: 100%;
            height: 220px;
            overflow: hidden;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        }

        .post-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .post-card:hover .post-thumbnail img {
            transform: scale(1.1);
        }

        .post-category-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(255,255,255,0.95);
            color: var(--primary-color);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .post-content {
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .post-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark-text);
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.4;
        }

        .post-title a {
            color: inherit;
            text-decoration: none;
            transition: color 0.3s;
        }

        .post-title a:hover {
            color: var(--primary-color);
        }

        .post-excerpt {
            color: #6c757d;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex: 1;
        }

        .post-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid var(--border-color);
            font-size: 13px;
            color: #6c757d;
        }

        .post-author {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .post-author img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
        }

        .post-stats {
            display: flex;
            gap: 15px;
        }

        .post-stats span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .post-stats i {
            color: var(--primary-color);
        }

        /* ===== SIDEBAR ===== */
        .sidebar-widget {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }

        .widget-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--dark-text);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid var(--primary-color);
        }

        .popular-post-item {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid var(--border-color);
            transition: all 0.3s;
        }

        .popular-post-item:last-child {
            border-bottom: none;
        }

        .popular-post-item:hover {
            background: var(--light-bg);
            padding-left: 10px;
            border-radius: 10px;
        }

        .popular-post-thumb {
            width: 80px;
            height: 80px;
            border-radius: 10px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .popular-post-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .popular-post-info h6 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 5px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .popular-post-info h6 a {
            color: var(--dark-text);
            text-decoration: none;
        }

        .popular-post-info h6 a:hover {
            color: var(--primary-color);
        }

        .popular-post-info small {
            color: #6c757d;
            font-size: 12px;
        }

        /* ===== PAGINATION ===== */
        .custom-pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 40px;
        }

        .custom-pagination a,
        .custom-pagination span {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            color: var(--dark-text);
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .custom-pagination a:hover {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            transform: translateY(-3px);
        }

        .custom-pagination .active {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .empty-state i {
            font-size: 80px;
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: var(--dark-text);
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #6c757d;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .post-thumbnail {
                height: 180px;
            }

            .category-filter {
                justify-content: center;
            }

            .sidebar-widget {
                margin-top: 30px;
            }
        }

        /* ===== ANIMATION ===== */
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

        .post-card {
            animation: fadeInUp 0.5s ease-out;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1><i class="fas fa-newspaper"></i> Tin tức</h1>
                </div>
                <div class="col-md-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-md-end">
                            <li class="breadcrumb-item"><a href="index.php?page=home">Trang chủ</a></li>
                            <li class="breadcrumb-item active">Tin tức</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Search & Filter -->
        <div class="search-filter-section">
            <form method="GET" action="index.php">
                <input type="hidden" name="page" value="posts">
                <div class="search-box">
                    <input type="text" name="search" placeholder="Tìm kiếm tin tức..." 
                           value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    <button type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>

            <div class="category-filter">
                <a href="index.php?page=posts" class="category-badge <?= empty($_GET['category']) ? 'active' : '' ?>">
                    <i class="fas fa-th"></i> Tất cả
                </a>
                <?php foreach ($categories as $category): ?>
                    <a href="index.php?page=posts&category=<?= $category['id'] ?>" 
                       class="category-badge <?= ($_GET['category'] ?? '') == $category['id'] ? 'active' : '' ?>">
                        <?= htmlspecialchars($category['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <?php if (empty($posts)): ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h3>Không tìm thấy bài viết nào</h3>
                        <p>Vui lòng thử tìm kiếm với từ khóa khác</p>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($posts as $post): ?>
                            <div class="col-md-6 mb-4">
                                <div class="post-card">
                                    <div class="post-thumbnail">
                                        <?php if ($post['thumbnail']): ?>
                                            <img src="<?= htmlspecialchars($post['thumbnail']) ?>" 
                                                 alt="<?= htmlspecialchars($post['title']) ?>">
                                        <?php else: ?>
                                            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:white;font-size:60px;">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        <?php endif; ?>
                                        <span class="post-category-badge">
                                            <?= htmlspecialchars($post['category_name']) ?>
                                        </span>
                                    </div>
                                    <div class="post-content">
                                        <h3 class="post-title">
                                            <a href="index.php?page=posts&action=detail&slug=<?= htmlspecialchars($post['slug']) ?>">
                                                <?= htmlspecialchars($post['title']) ?>
                                            </a>
                                        </h3>
                                        <div class="post-excerpt">
                                            <?= htmlspecialchars(mb_substr(strip_tags($post['content']), 0, 150)) ?>...
                                        </div>
                                        <div class="post-meta">
                                            <div class="post-author">
                                                <?php if ($post['author_avatar']): ?>
                                                    <img src="<?= htmlspecialchars($post['author_avatar']) ?>" 
                                                         alt="<?= htmlspecialchars($post['author_name']) ?>">
                                                <?php else: ?>
                                                    <div style="width:30px;height:30px;border-radius:50%;background:var(--primary-color);color:white;display:flex;align-items:center;justify-content:center;font-weight:bold;">
                                                        <?= strtoupper(substr($post['author_name'], 0, 1)) ?>
                                                    </div>
                                                <?php endif; ?>
                                                <span><?= htmlspecialchars($post['author_name']) ?></span>
                                            </div>
                                            <div class="post-stats">
                                                <span>
                                                    <i class="fas fa-eye"></i>
                                                    <?= number_format($post['view_count']) ?>
                                                </span>
                                                <span>
                                                    <i class="fas fa-heart"></i>
                                                    <?= number_format($post['like_count']) ?>
                                                </span>
                                                <span>
                                                    <i class="fas fa-comment"></i>
                                                    <?= number_format($post['comment_count']) ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <div class="custom-pagination">
                        <?php if ($page > 1): ?>
                            <a href="index.php?page=posts&p=<?= $page - 1 ?><?= !empty($_GET['category']) ? '&category=' . $_GET['category'] : '' ?>">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $page - 2); $i <= min($page + 2, ceil(count($posts) / $limit)); $i++): ?>
                            <?php if ($i == $page): ?>
                                <span class="active"><?= $i ?></span>
                            <?php else: ?>
                                <a href="index.php?page=posts&p=<?= $i ?><?= !empty($_GET['category']) ? '&category=' . $_GET['category'] : '' ?>">
                                    <?= $i ?>
                                </a>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($page < ceil(count($posts) / $limit)): ?>
                            <a href="index.php?page=posts&p=<?= $page + 1 ?><?= !empty($_GET['category']) ? '&category=' . $_GET['category'] : '' ?>">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Popular Posts -->
                <div class="sidebar-widget">
                    <h4 class="widget-title">
                        <i class="fas fa-fire"></i> Bài viết phổ biến
                    </h4>
                    <?php foreach ($popularPosts as $popularPost): ?>
                        <div class="popular-post-item">
                            <div class="popular-post-thumb">
                                <?php if ($popularPost['thumbnail']): ?>
                                    <img src="<?= htmlspecialchars($popularPost['thumbnail']) ?>" 
                                         alt="<?= htmlspecialchars($popularPost['title']) ?>">
                                <?php else: ?>
                                    <div style="width:100%;height:100%;background:linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);display:flex;align-items:center;justify-content:center;color:white;">
                                        <i class="fas fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="popular-post-info">
                                <h6>
                                    <a href="index.php?page=posts&action=detail&slug=<?= htmlspecialchars($popularPost['slug']) ?>">
                                        <?= htmlspecialchars($popularPost['title']) ?>
                                    </a>
                                </h6>
                                <small>
                                    <i class="fas fa-eye"></i> <?= number_format($popularPost['view_count']) ?> lượt xem
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Categories -->
                <div class="sidebar-widget">
                    <h4 class="widget-title">
                        <i class="fas fa-folder"></i> Danh mục
                    </h4>
                    <div class="list-group">
                        <?php foreach ($categories as $category): ?>
                            <a href="index.php?page=posts&category=<?= $category['id'] ?>" 
                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <?= htmlspecialchars($category['name']) ?>
                                <span class="badge bg-primary rounded-pill">
                                    <?php
                                    $count = 0;
                                    foreach ($posts as $p) {
                                        if ($p['category_id'] == $category['id']) $count++;
                                    }
                                    echo $count;
                                    ?>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php  include 'views/layouts/customer_footer.php'; ?>
