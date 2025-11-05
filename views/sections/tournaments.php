<section class="tournament-section py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">🏆 Giải đấu cầu lông sắp tới</h2>
      <p class="text-muted">Tham gia tranh tài và kết nối cùng cộng đồng</p>
    </div>

    <?php
    $tournamentModel = new Tournament();
    $tournaments = $tournamentModel->getUpcoming(3);
    if (empty($tournaments)):
    ?>
      <div class="text-center py-5">
        <i class="fas fa-trophy fa-3x text-muted mb-3"></i>
        <p class="text-muted">Hiện chưa có giải đấu nào được mở đăng ký.</p>
      </div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($tournaments as $t): ?>
          <div class="col-md-4">
            <div class="card shadow-sm h-100">
              <img src="<?= htmlspecialchars($t['banner'] ?? 'public/images/tournament-default.jpg') ?>" 
                   class="card-img-top" style="height:180px;object-fit:cover">

              <div class="card-body">
                <h5 class="fw-bold"><?= htmlspecialchars($t['name']) ?></h5>

                <p class="small text-muted mb-2">
                  <i class="fas fa-calendar me-2"></i>
                  <?= formatDate($t['start_date']) ?> – <?= formatDate($t['end_date']) ?>
                </p>

                <p class="small text-muted mb-2">
                  <i class="fas fa-map-marker-alt me-2"></i>
                  <?= htmlspecialchars($t['court_name'] ?? 'Chưa có sân') ?>
                  <?= isset($t['court_location']) ? ' – ' . htmlspecialchars($t['court_location']) : '' ?>
                </p>

                <p class="small">
                  <?= htmlspecialchars(substr($t['description'] ?? '', 0, 100)) ?>...
                </p>
              </div>

              <div class="card-footer bg-white text-center border-0">
                <?php if (isLoggedIn()): ?>
                  <a href="index.php?page=tournament-detail&id=<?= $t['id'] ?>" 
                     class="btn btn-outline-primary w-100">
                    <i class="fas fa-clipboard-check me-1"></i>Đăng ký thi đấu
                  </a>
                <?php else: ?>
                  <a href="index.php?page=login" class="btn btn-primary w-100">
                    <i class="fas fa-user-lock me-1"></i>Đăng nhập để đăng ký
                  </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
