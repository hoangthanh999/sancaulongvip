<?php include 'views/layouts/admin_header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fas fa-dollar-sign me-2"></i>
            Quản lý giá sân: <?= htmlspecialchars($court['name']) ?>
        </h2>
        <div>
            <a href="index.php?page=admin-courts-detail&id=<?= $court['id'] ?>" class="btn btn-info me-2">
                <i class="fas fa-info-circle me-2"></i>Chi tiết sân
            </a>
            <a href="index.php?page=admin-courts" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Quay lại
            </a>
        </div>
    </div>

    <?php displayFlashMessage(); ?>

    <div class="row">
        <!-- Add/Edit Pricing Form -->
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>
                        <?= isset($editPricing) ? 'Sửa giá' : 'Thêm giá mới' ?>
                    </h5>
                </div>
                <div class="card-body">
                    <form action="index.php?page=admin-courts-pricing&id=<?= $court['id'] ?>" method="POST">
                        <?php if (isset($editPricing)): ?>
                            <input type="hidden" name="pricing_id" value="<?= $editPricing['id'] ?>">
                            <input type="hidden" name="action" value="update">
                        <?php else: ?>
                            <input type="hidden" name="action" value="add">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="far fa-clock me-1"></i>
                                Giờ bắt đầu <span class="text-danger">*</span>
                            </label>
                            <input type="time" name="time_start" class="form-control"
                                value="<?= isset($editPricing) ? date('H:i', strtotime($editPricing['time_start'])) : '' ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="far fa-clock me-1"></i>
                                Giờ kết thúc <span class="text-danger">*</span>
                            </label>
                            <input type="time" name="time_end" class="form-control"
                                value="<?= isset($editPricing) ? date('H:i', strtotime($editPricing['time_end'])) : '' ?>"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-calendar-week me-1"></i>
                                Ngày áp dụng <span class="text-danger">*</span>
                            </label>

                            <div class="border rounded p-3 bg-light">
                                <!-- Chọn tất cả -->
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="select_all"
                                        onclick="toggleAllDays(this)">
                                    <label class="form-check-label fw-bold text-primary" for="select_all">
                                        <i class="fas fa-calendar me-1"></i> Chọn tất cả các ngày
                                    </label>
                                </div>

                                <hr class="my-2">

                                <!-- Các ngày trong tuần -->
                                <div class="row">
                                    <?php
                                    // ✅ Map ngày thành số (theo MySQL DAYOFWEEK)
                                    $days = [
                                        1 => ['label' => 'Chủ nhật', 'icon' => '📅', 'color' => 'danger'],
                                        2 => ['label' => 'Thứ 2', 'icon' => '📅', 'color' => 'secondary'],
                                        3 => ['label' => 'Thứ 3', 'icon' => '📅', 'color' => 'secondary'],
                                        4 => ['label' => 'Thứ 4', 'icon' => '📅', 'color' => 'secondary'],
                                        5 => ['label' => 'Thứ 5', 'icon' => '📅', 'color' => 'secondary'],
                                        6 => ['label' => 'Thứ 6', 'icon' => '📅', 'color' => 'secondary'],
                                        7 => ['label' => 'Thứ 7', 'icon' => '📅', 'color' => 'warning']
                                    ];

                                    // Lấy danh sách ngày đã chọn (nếu đang edit)
                                    $selectedDays = [];
                                    if (isset($editPricing)) {
                                        $selectedDays = [$editPricing['day_of_week']]; // Chỉ 1 ngày khi edit
                                    }

                                    foreach ($days as $value => $info):
                                        $checked = in_array($value, $selectedDays) ? 'checked' : '';
                                    ?>
                                        <div class="col-md-6 col-lg-4">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input day-checkbox"
                                                    type="checkbox"
                                                    name="days[]"
                                                    value="<?= $value ?>"
                                                    id="day_<?= $value ?>"
                                                    <?= $checked ?>>
                                                <label class="form-check-label" for="day_<?= $value ?>">
                                                    <span class="badge bg-<?= $info['color'] ?>">
                                                        <?= $info['icon'] ?> <?= $info['label'] ?>
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Chọn ít nhất 1 ngày. Giá sẽ áp dụng cho các ngày đã chọn.
                                </small>
                            </div>
                        </div>

                        <script>
                            // Toggle tất cả checkbox
                            function toggleAllDays(checkbox) {
                                const dayCheckboxes = document.querySelectorAll('.day-checkbox');
                                dayCheckboxes.forEach(cb => cb.checked = checkbox.checked);
                            }

                            // Bỏ "Chọn tất cả" nếu bỏ 1 ngày bất kỳ
                            document.querySelectorAll('.day-checkbox').forEach(checkbox => {
                                checkbox.addEventListener('change', function() {
                                    const allChecked = Array.from(document.querySelectorAll('.day-checkbox'))
                                        .every(cb => cb.checked);
                                    document.getElementById('select_all').checked = allChecked;
                                });
                            });

                            // Validation: Phải chọn ít nhất 1 ngày
                            document.querySelector('form').addEventListener('submit', function(e) {
                                const checkedDays = document.querySelectorAll('.day-checkbox:checked');
                                if (checkedDays.length === 0) {
                                    e.preventDefault();
                                    alert('⚠️ Vui lòng chọn ít nhất 1 ngày!');
                                    return false;
                                }
                            });
                        </script>


                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-dollar-sign me-1"></i>
                                Giá (VNĐ) <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="price" class="form-control"
                                value="<?= isset($editPricing) ? $editPricing['price'] : '' ?>"
                                min="0" step="1000" required
                                placeholder="Ví dụ: 100000">
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Lưu ý:</strong> Giá được tính theo giờ. Không được trùng khung giờ.
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-save me-2"></i>
                                <?= isset($editPricing) ? 'Cập nhật' : 'Thêm giá' ?>
                            </button>
                            <?php if (isset($editPricing)): ?>
                                <a href="index.php?page=admin-courts-pricing&id=<?= $court['id'] ?>"
                                    class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Hủy
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Quick Pricing Templates -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-magic me-2"></i>Mẫu giá nhanh
                    </h6>
                </div>
                <div class="alert alert-info">
                    <i class="fas fa-magic me-2"></i>
                    <strong>Thao tác nhanh:</strong>
                    <div class="btn-group btn-group-sm mt-2" role="group">
                        <button type="button" class="btn btn-outline-primary" onclick="selectWeekdays()">
                            📅 Chọn T2-T6
                        </button>
                        <button type="button" class="btn btn-outline-warning" onclick="selectWeekend()">
                            🎉 Chọn T7-CN
                        </button>
                        <button type="button" class="btn btn-outline-success" onclick="selectAllDays()">
                            ✅ Chọn tất cả
                        </button>
                    </div>
                </div>

                <script>
                    function selectWeekdays() {
                        document.querySelectorAll('.day-checkbox').forEach(cb => cb.checked = false);
                        [2, 3, 4, 5, 6].forEach(day => { // Thứ 2-6
                            document.getElementById('day_' + day).checked = true;
                        });
                    }

                    function selectWeekend() {
                        document.querySelectorAll('.day-checkbox').forEach(cb => cb.checked = false);
                        [1, 7].forEach(day => { // CN, T7
                            document.getElementById('day_' + day).checked = true;
                        });
                    }

                    function selectAllDays() {
                        document.querySelectorAll('.day-checkbox').forEach(cb => cb.checked = true);
                        document.getElementById('select_all').checked = true;
                    }
                </script>

                <div class="card-body">
                    <p class="small text-muted mb-2">Nhấp để áp dụng mẫu:</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-sm btn-outline-primary" onclick="applyTemplate('morning')">
                            🌅 Sáng (6h-12h): 80,000đ
                        </button>
                        <button class="btn btn-sm btn-outline-warning" onclick="applyTemplate('afternoon')">
                            ☀️ Chiều (12h-18h): 100,000đ
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="applyTemplate('evening')">
                            🌙 Tối (18h-23h): 120,000đ
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pricing List - GROUPED VERSION -->
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Danh sách giá hiện tại
                        <span class="badge bg-light text-dark ms-2"><?= count($pricing) ?> khung giờ</span>
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($pricing)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                            <p>Chưa có giá nào được thiết lập</p>
                            <small>Vui lòng thêm giá cho sân</small>
                        </div>
                    <?php else: ?>
                        <?php
                        // ✅ BƯỚC 1: Gộp giá theo khung giờ + giá
                        $groupedPricing = [];
                        foreach ($pricing as $price) {
                            $key = $price['time_start'] . '|' . $price['time_end'] . '|' . $price['price'];
                            if (!isset($groupedPricing[$key])) {
                                $groupedPricing[$key] = [
                                    'time_start' => $price['time_start'],
                                    'time_end' => $price['time_end'],
                                    'price' => $price['price'],
                                    'days' => [],
                                    'ids' => []
                                ];
                            }
                            $groupedPricing[$key]['days'][] = (int)$price['day_of_week'];
                            $groupedPricing[$key]['ids'][] = $price['id'];
                        }

                        // ✅ BƯỚC 2: Sắp xếp theo thời gian
                        usort($groupedPricing, function ($a, $b) {
                            return strtotime($a['time_start']) - strtotime($b['time_start']);
                        });

                        // ✅ BƯỚC 3: Map tên ngày
                        $dayNames = [
                            1 => 'CN',
                            2 => 'T2',
                            3 => 'T3',
                            4 => 'T4',
                            5 => 'T5',
                            6 => 'T6',
                            7 => 'T7'
                        ];

                        // ✅ BƯỚC 4: Hiển thị từng nhóm
                        foreach ($groupedPricing as $group):
                            // Xác định loại ngày
                            $days = $group['days'];
                            sort($days);

                            $isAllDays = count($days) === 7;
                            $isWeekdays = $days === [2, 3, 4, 5, 6];
                            $isWeekend = $days === [1, 7] || $days === [7, 1];

                            // Chọn màu và icon
                            if ($isAllDays) {
                                $badgeClass = 'bg-primary';
                                $icon = '📅';
                                $label = 'Tất cả các ngày';
                            } elseif ($isWeekdays) {
                                $badgeClass = 'bg-success';
                                $icon = '💼';
                                $label = 'Ngày thường (T2-T6)';
                            } elseif ($isWeekend) {
                                $badgeClass = 'bg-warning text-dark';
                                $icon = '🎉';
                                $label = 'Cuối tuần (T7-CN)';
                            } else {
                                $badgeClass = 'bg-secondary';
                                $icon = '📅';
                                $label = implode(', ', array_map(function ($d) use ($dayNames) {
                                    return $dayNames[$d];
                                }, $days));
                            }

                            // Xác định buổi
                            $hour = (int)date('H', strtotime($group['time_start']));
                            if ($hour >= 6 && $hour < 12) {
                                $sessionIcon = '🌅';
                                $sessionName = 'Buổi sáng';
                                $sessionClass = 'border-info';
                            } elseif ($hour >= 12 && $hour < 18) {
                                $sessionIcon = '☀️';
                                $sessionName = 'Buổi chiều';
                                $sessionClass = 'border-warning';
                            } else {
                                $sessionIcon = '🌙';
                                $sessionName = 'Buổi tối';
                                $sessionClass = 'border-danger';
                            }
                        ?>
                            <div class="card mb-3 border-start border-4 <?= $sessionClass ?> shadow-sm">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <!-- Khung giờ -->
                                        <div class="col-md-3">
                                            <div class="d-flex align-items-center">
                                                <div class="me-3">
                                                    <span style="font-size: 2rem;"><?= $sessionIcon ?></span>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block"><?= $sessionName ?></small>
                                                    <strong class="h5 mb-0">
                                                        <?= date('H:i', strtotime($group['time_start'])) ?>
                                                        <span class="text-muted">-</span>
                                                        <?= date('H:i', strtotime($group['time_end'])) ?>
                                                    </strong>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Ngày áp dụng -->
                                        <div class="col-md-4">
                                            <small class="text-muted d-block mb-1">Áp dụng cho:</small>
                                            <span class="badge <?= $badgeClass ?> px-3 py-2">
                                                <?= $icon ?> <?= $label ?>
                                            </span>
                                        </div>

                                        <!-- Giá -->
                                        <div class="col-md-3">
                                            <small class="text-muted d-block mb-1">Giá:</small>
                                            <div class="d-flex align-items-baseline">
                                                <h4 class="mb-0 text-success fw-bold">
                                                    <?= number_format($group['price']) ?>
                                                </h4>
                                                <small class="text-muted ms-2">đ/giờ</small>
                                            </div>
                                        </div>

                                        <!-- Actions -->
                                        <div class="col-md-2 text-end">
                                            <div class="btn-group-vertical btn-group-sm">
                                                <?php if (count($group['ids']) === 1): ?>
                                                    <!-- Chỉ 1 record → Có thể edit -->
                                                    <a href="index.php?page=admin-courts-pricing&id=<?= $court['id'] ?>&edit=<?= $group['ids'][0] ?>"
                                                        class="btn btn-warning btn-sm mb-1" title="Sửa">
                                                        <i class="fas fa-edit me-1"></i>Sửa
                                                    </a>
                                                <?php else: ?>
                                                    <!-- Nhiều records → Chỉ hiển thị số lượng -->
                                                    <button class="btn btn-outline-secondary btn-sm mb-1" disabled title="Nhóm <?= count($group['ids']) ?> ngày">
                                                        <i class="fas fa-layer-group me-1"></i><?= count($group['ids']) ?> ngày
                                                    </button>
                                                <?php endif; ?>

                                                <!-- Xóa nhóm -->
                                                <form method="POST"
                                                    action="index.php?page=admin-courts-pricing&id=<?= $court['id'] ?>"
                                                    onsubmit="return confirm('Xóa <?= count($group['ids']) ?> khung giờ này?')">
                                                    <input type="hidden" name="action" value="delete_group">
                                                    <?php foreach ($group['ids'] as $id): ?>
                                                        <input type="hidden" name="pricing_ids[]" value="<?= $id ?>">
                                                    <?php endforeach; ?>
                                                    <button type="submit" class="btn btn-danger btn-sm w-100" title="Xóa nhóm">
                                                        <i class="fas fa-trash me-1"></i>Xóa
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Chi tiết từng ngày (nếu cần) -->
                                    <?php if (count($group['days']) > 1 && count($group['days']) < 7): ?>
                                        <div class="mt-2 pt-2 border-top">
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Chi tiết:
                                                <?php foreach ($group['days'] as $day): ?>
                                                    <span class="badge bg-light text-dark border me-1">
                                                        <?= $dayNames[$day] ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            </small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <!-- Summary -->
                        <div class="card bg-light border-0 mt-4">
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-4">
                                        <div class="d-flex flex-column">
                                            <small class="text-muted mb-1">Tổng khung giờ</small>
                                            <h4 class="mb-0 text-primary">
                                                <i class="fas fa-clock me-2"></i><?= count($pricing) ?>
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex flex-column">
                                            <small class="text-muted mb-1">Giá thấp nhất</small>
                                            <h4 class="mb-0 text-success">
                                                <i class="fas fa-arrow-down me-2"></i><?= number_format(min(array_column($pricing, 'price'))) ?>đ
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex flex-column">
                                            <small class="text-muted mb-1">Giá cao nhất</small>
                                            <h4 class="mb-0 text-danger">
                                                <i class="fas fa-arrow-up me-2"></i><?= number_format(max(array_column($pricing, 'price'))) ?>đ
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pricing Chart Preview -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Biểu đồ giá theo khung giờ
                    </h6>
                </div>
                <div class="card-body">
                    <?php if (!empty($groupedPricing)): ?>
                        <canvas id="pricingChart" height="80"></canvas>
                    <?php else: ?>
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-chart-line fa-2x mb-2 d-block"></i>
                            <p class="mb-0">Chưa có dữ liệu để hiển thị biểu đồ</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>
<?php
// Chuẩn bị dữ liệu PHP
$labels = [];
$data = [];
$backgroundColor = [];
$borderColor = [];

foreach ($groupedPricing as $g) {
    $labels[] = date('H:i', strtotime($g['time_start'])) . ' - ' . date('H:i', strtotime($g['time_end']));
    $data[] = (float)$g['price'];

    $hour = (int)date('H', strtotime($g['time_start']));
    if ($hour >= 6 && $hour < 12) {
        $backgroundColor[] = 'rgba(13, 202, 240, 0.7)'; // sáng
        $borderColor[] = 'rgba(13, 202, 240, 1)';
    } elseif ($hour >= 12 && $hour < 18) {
        $backgroundColor[] = 'rgba(255, 193, 7, 0.7)'; // chiều
        $borderColor[] = 'rgba(255, 193, 7, 1)';
    } else {
        $backgroundColor[] = 'rgba(220, 53, 69, 0.7)'; // tối
        $borderColor[] = 'rgba(220, 53, 69, 1)';
    }
}
?>

<script>
    // Truyền dữ liệu PHP sang JS
    const chartData = {
        labels: <?= json_encode($labels) ?>,
        prices: <?= json_encode($data) ?>,
        backgroundColor: <?= json_encode($backgroundColor) ?>,
        borderColor: <?= json_encode($borderColor) ?>
    };
</script>

<!-- Gọi file JS -->
<script src="assets/js/pricing-chart.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Apply pricing template
    function applyTemplate(type) {
        const templates = {
            morning: {
                start: '06:00',
                end: '12:00',
                price: 80000
            },
            afternoon: {
                start: '12:00',
                end: '18:00',
                price: 100000
            },
            evening: {
                start: '18:00',
                end: '23:00',
                price: 120000
            }
        };

        const template = templates[type];
        document.querySelector('input[name="time_start"]').value = template.start;
        document.querySelector('input[name="time_end"]').value = template.end;
        document.querySelector('input[name="price"]').value = template.price;
    }

    // Pricing Chart
    <?php if (!empty($pricing)): ?>
        const ctx = document.getElementById('pricingChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: [
                        <?php foreach ($pricing as $p): ?> '<?= date('H:i', strtotime($p['time_start'])) ?>',
                        <?php endforeach; ?>
                    ],
                    datasets: [{
                        label: 'Giá (VNĐ)',
                        data: [
                            <?php foreach ($pricing as $p): ?>
                                <?= $p['price'] ?>,
                            <?php endforeach; ?>
                        ],
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        tension: 0.1,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Giá: ' + context.parsed.y.toLocaleString('vi-VN') + 'đ';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString('vi-VN') + 'đ';
                                }
                            }
                        }
                    }
                }
            });
        }
    <?php endif; ?>
</script>

<?php include 'views/layouts/admin_footer.php'; ?>