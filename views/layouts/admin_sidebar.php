<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-header" style="padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.1);">
        <div class="logo" style="display: flex; align-items: center; gap: 10px; font-size: 20px; font-weight: bold;">
            <i class="fas fa-volleyball-ball" style="color: #3498db;"></i>
            <span>Badminton</span>
        </div>
    </div>

    <nav class="sidebar-nav" style="padding: 15px 0;">
        <ul class="nav-list" style="list-style: none; padding: 0; margin: 0;">
            <!-- Dashboard -->
            <li class="nav-item" style="margin-bottom: 5px;">
                <a href="index.php?page=admin-dashboard"
                    class="nav-link <?= (isset($_GET['page']) && $_GET['page'] === 'admin-dashboard') ? 'active' : '' ?>"
                    style="display: flex; align-items: center; gap: 12px; padding: 12px 20px; color: white; text-decoration: none; transition: all 0.3s;">
                    <i class="fas fa-tachometer-alt" style="width: 20px;"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Quản lý đặt sân -->
            <li class="nav-item" style="margin-bottom: 5px;">
                <a href="#bookingsMenu"
                    class="nav-link"
                    data-bs-toggle="collapse"
                    style="display: flex; align-items: center; gap: 12px; padding: 12px 20px; color: white; text-decoration: none; transition: all 0.3s;">
                    <i class="fas fa-calendar-check" style="width: 20px;"></i>
                    <span>Đặt sân</span>
                    <i class="fas fa-chevron-down ms-auto"></i>
                </a>
                <ul class="collapse nav-submenu" id="bookingsMenu" style="list-style: none; padding-left: 0; background: rgba(0,0,0,0.2);">
                    <li><a href="index.php?page=admin-bookings" style="display: block; padding: 10px 20px 10px 52px; color: rgba(255,255,255,0.8); text-decoration: none;">Danh sách</a></li>
                    <li><a href="index.php?page=admin-bookings-calendar" style="display: block; padding: 10px 20px 10px 52px; color: rgba(255,255,255,0.8); text-decoration: none;">Lịch đặt sân</a></li>
                    <li><a href="index.php?page=admin-bookings-create" style="display: block; padding: 10px 20px 10px 52px; color: rgba(255,255,255,0.8); text-decoration: none;">Tạo mới</a></li>
                </ul>
            </li>

            <!-- Quản lý sân -->
            <li class="nav-item" style="margin-bottom: 5px;">
                <a href="#courtsMenu"
                    class="nav-link"
                    data-bs-toggle="collapse"
                    style="display: flex; align-items: center; gap: 12px; padding: 12px 20px; color: white; text-decoration: none; transition: all 0.3s;">
                    <i class="fas fa-building" style="width: 20px;"></i>
                    <span>Sân cầu lông</span>
                    <i class="fas fa-chevron-down ms-auto"></i>
                </a>
                <ul class="collapse nav-submenu" id="courtsMenu" style="list-style: none; padding-left: 0; background: rgba(0,0,0,0.2);">
                    <li><a href="index.php?page=admin-courts" style="display: block; padding: 10px 20px 10px 52px; color: rgba(255,255,255,0.8); text-decoration: none;">Danh sách sân</a></li>
                    <li><a href="index.php?page=admin-courts-create" style="display: block; padding: 10px 20px 10px 52px; color: rgba(255,255,255,0.8); text-decoration: none;">Thêm sân mới</a></li>
                </ul>
            </li>

            <!-- Quản lý người dùng -->
            <li class="nav-item" style="margin-bottom: 5px;">
                <a href="#usersMenu"
                    class="nav-link"
                    data-bs-toggle="collapse"
                    style="display: flex; align-items: center; gap: 12px; padding: 12px 20px; color: white; text-decoration: none; transition: all 0.3s;">
                    <i class="fas fa-users" style="width: 20px;"></i>
                    <span>Người dùng</span>
                    <i class="fas fa-chevron-down ms-auto"></i>
                </a>
                <ul class="collapse nav-submenu" id="usersMenu" style="list-style: none; padding-left: 0; background: rgba(0,0,0,0.2);">
                    <li><a href="index.php?page=admin-users" style="display: block; padding: 10px 20px 10px 52px; color: rgba(255,255,255,0.8); text-decoration: none;">Danh sách</a></li>
                    <li><a href="index.php?page=admin-users-create" style="display: block; padding: 10px 20px 10px 52px; color: rgba(255,255,255,0.8); text-decoration: none;">Thêm mới</a></li>
                </ul>
            </li>

            <!-- Báo cáo -->
            <li class="nav-item" style="margin-bottom: 5px;">
                <a href="index.php?page=admin-reports"
                    class="nav-link"
                    style="display: flex; align-items: center; gap: 12px; padding: 12px 20px; color: white; text-decoration: none; transition: all 0.3s;">
                    <i class="fas fa-chart-line" style="width: 20px;"></i>
                    <span>Báo cáo</span>
                </a>
            </li>

            <!-- Cài đặt -->
            <li class="nav-item" style="margin-bottom: 5px;">
                <a href="index.php?page=admin-settings"
                    class="nav-link"
                    style="display: flex; align-items: center; gap: 12px; padding: 12px 20px; color: white; text-decoration: none; transition: all 0.3s;">
                    <i class="fas fa-cog" style="width: 20px;"></i>
                    <span>Cài đặt</span>
                </a>
            </li>
        </ul>
    </nav>

    <style>
        .nav-link:hover {
            background: rgba(52, 152, 219, 0.2) !important;
        }

        .nav-link.active {
            background: #3498db !important;
        }

        .nav-submenu a:hover {
            background: rgba(52, 152, 219, 0.3) !important;
            color: white !important;
        }
    </style>
</aside>