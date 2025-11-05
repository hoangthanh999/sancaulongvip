<section class="profile-preview py-5 bg-light">
  <div class="container text-center">
    <h2 class="fw-bold mb-4">👤 Hồ sơ của bạn</h2>
    <?php if (!isLoggedIn()): ?>
      <a href="index.php?page=login" class="btn btn-primary btn-lg">Đăng nhập để xem hồ sơ</a>
    <?php else:
      $user = getCurrentUser(); ?>
      <div class="card shadow-sm mx-auto" style="max-width:400px;">
        <div class="card-body text-center">
          <img src="<?= $user['avatar'] ?? 'public/images/avatar-default.png' ?>" 
               class="rounded-circle mb-3" width="100" height="100">
          <h4><?= htmlspecialchars($user['name']) ?></h4>
          <p class="text-muted"><i class="fas fa-envelope me-2"></i><?= htmlspecialchars($user['email']) ?></p>
          <p class="text-muted"><i class="fas fa-phone me-2"></i><?= htmlspecialchars($user['phone']) ?></p>
          <a href="index.php?page=profile" class="btn btn-outline-primary mt-3">
            <i class="fas fa-id-card me-1"></i> Xem chi tiết
          </a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
