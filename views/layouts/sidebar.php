<div class="sidebar bg-dark text-white" id="sidebar">
    <div class="sidebar-header p-4">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-primary rounded me-3">
                <i class="fas fa-shuttlecock fa-2x"></i>
            </div>
            <h4 class="mb-0">BadmintonPro</h4>
        </div>
    </div>

    <nav class="sidebar-nav p-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="?page=dashboard" class="nav-link <?= ($page == 'dashboard') ? 'active' : '' ?>">
                    <i class="fas fa-home me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="?page=courts" class="nav-link <?= ($page == 'courts') ? 'active' : '' ?>">
                    <i class="fas fa-table-tennis me-2"></i> Quản lý sân
                </a>
            </li>
            <li class="nav-item">
                <a href="?page=bookings" class="nav-link <?= ($page == 'bookings') ? 'active' : '' ?>">
                    <i class="fas fa-calendar-alt me-2"></i> Đặt sân
                </a>
            </li>
            <li class="nav-item">
                <a href="?page=users" class="nav-link <?= ($page == 'users') ? 'active' : '' ?>">
                    <i class="fas fa-users me-2"></i> Người dùng
                </a>
            </li>
            <li class="nav-item">
                <a href="?page=products" class="nav-link <?= ($page == 'products') ? 'active' : '' ?>">
                    <i class="fas fa-shopping-bag me-2"></i> Sản phẩm & DV
                </a>
            </li>
            <li class="nav-item">
                <a href="?page=payments" class="nav-link <?= ($page == 'payments') ? 'active' : '' ?>">
                    <i class="fas fa-credit-card me-2"></i> Thanh toán
                </a>
            </li>
            <li class="nav-item">
                <a href="?page=promotions" class="nav-link <?= ($page == 'promotions') ? 'active' : '' ?>">
                    <i class="fas fa-tags me-2"></i> Khuyến mãi
                </a>
            </li>
            <li class="nav-item">
                <a href="?page=tournaments" class="nav-link <?= ($page == 'tournaments') ? 'active' : '' ?>">
                    <i class="fas fa-trophy me-2"></i> Giải đấu
                </a>
            </li>
            <li class="nav-item mt-4">
                <a href="?page=settings" class="nav-link <?= ($page == 'settings') ? 'active' : '' ?>">
                    <i class="fas fa-cog me-2"></i> Cài đặt
                </a>
            </li>
        </ul>
    </nav>
</div>
