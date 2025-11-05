<section class="services-section py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">🛍 Dịch vụ & Tiện ích</h2>
      <p class="text-muted">Trải nghiệm trọn vẹn tại sân</p>
    </div>
    <div class="row g-4">
      <?php
      $services = [
        ['icon'=>'fa-table-tennis-paddle-ball','title'=>'Cho thuê vợt','desc'=>'Vợt thi đấu cao cấp chỉ 20.000đ/giờ'],
        ['icon'=>'fa-link','title'=>'Căng cước','desc'=>'Cước chính hãng Yonex, Lining'],
        ['icon'=>'fa-bottle-water','title'=>'Nước & khăn','desc'=>'Phục vụ nhanh tại sân'],
        ['icon'=>'fa-tshirt','title'=>'Phụ kiện thể thao','desc'=>'Áo đấu, quấn cán, băng tay chính hãng']
      ];
      foreach($services as $s): ?>
        <div class="col-md-3">
          <div class="card border-0 shadow-sm text-center p-4 h-100">
            <i class="fas <?= $s['icon'] ?> fa-3x text-primary mb-3"></i>
            <h5 class="fw-bold"><?= $s['title'] ?></h5>
            <p class="text-muted"><?= $s['desc'] ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
        