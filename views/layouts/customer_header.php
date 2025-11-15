<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <title>Dashboard - Khách hàng</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="icon" href="views/layouts/favicon.ico" type="image/x-icon">
  <link rel="shortcut icon" href="views/layouts/favicon.ico" type="image/x-icon">
  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
      --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
      --dark-bg: #0f0c29;
      --card-bg: rgba(255, 255, 255, 0.95);
      --text-dark: #2d3436;
      --text-light: #636e72;
      --border-radius: 15px;
      --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      background-attachment: fixed;
      min-height: 100vh;
    }

    /* ===== TOP BAR PRO ===== */
    .top-bar {
      background: rgba(15, 12, 41, 0.95);
      backdrop-filter: blur(10px);
      color: #fff;
      padding: 12px 0;
      font-size: 0.85rem;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      position: relative;
      overflow: hidden;
    }

    .top-bar::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
      animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
      100% {
        left: 100%;
      }
    }

    .top-bar-item {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 5px 15px;
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.05);
      transition: var(--transition);
    }

    .top-bar-item:hover {
      background: rgba(255, 255, 255, 0.15);
      transform: translateY(-2px);
    }

    .top-bar-item i {
      color: #f093fb;
      font-size: 1rem;
    }

    .top-bar a {
      color: #fff;
      text-decoration: none;
      transition: var(--transition);
    }

    .top-bar a:hover {
      color: #f093fb;
    }

    /* ===== MAIN NAVBAR PRO ===== */
    .main-navbar {
      background: var(--card-bg);
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
      padding: 0;
      position: sticky;
      top: 0;
      z-index: 1000;
      transition: var(--transition);
      border-bottom: 3px solid transparent;
      border-image: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
      border-image-slice: 1;
    }

    .main-navbar.scrolled {
      box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
      background: rgba(255, 255, 255, 0.98);
    }

    /* ===== BRAND PRO ===== */
    .navbar-brand {
      font-weight: 800;
      color: var(--text-dark) !important;
      font-size: 1.5rem;
      padding: 15px 0;
      display: flex;
      align-items: center;
      gap: 12px;
      position: relative;
    }

    .brand-icon {
      width: 45px;
      height: 45px;
      background: var(--primary-gradient);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 1.3rem;
      box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
      animation: float 3s ease-in-out infinite;
      position: relative;
      overflow: hidden;
      flex-shrink: 0;
    }

    .brand-icon::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transform: rotate(45deg);
      animation: shine 3s infinite;
    }

    @keyframes float {

      0%,
      100% {
        transform: translateY(0px);
      }

      50% {
        transform: translateY(-8px);
      }
    }

    @keyframes shine {
      0% {
        transform: translateX(-100%) rotate(45deg);
      }

      100% {
        transform: translateX(100%) rotate(45deg);
      }
    }

    .brand-text {
      display: flex;
      flex-direction: column;
      line-height: 1.2;
    }

    .brand-text .main-title {
      font-size: 1.3rem;
      font-weight: 800;
      background: var(--primary-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .brand-text .sub-title {
      font-size: 0.6rem;
      color: var(--text-light);
      font-weight: 600;
      letter-spacing: 1.5px;
      text-transform: uppercase;
    }

    /* ===== NAVIGATION LINKS PRO ===== */
    .navbar-nav {
      gap: 3px;
    }

    .nav-link {
      color: var(--text-dark) !important;
      padding: 22px 15px !important;
      font-weight: 600;
      font-size: 0.85rem;
      position: relative;
      transition: var(--transition);
      border-radius: 0;
      display: flex;
      align-items: center;
      gap: 6px;
      white-space: nowrap;
    }

    .nav-link i {
      font-size: 1rem;
      transition: var(--transition);
      flex-shrink: 0;
    }

    .nav-link span {
      display: inline-block;
    }

    .nav-link::before {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      width: 0;
      height: 3px;
      background: var(--primary-gradient);
      transition: var(--transition);
      transform: translateX(-50%);
      border-radius: 3px 3px 0 0;
    }

    .nav-link:hover,
    .nav-link.active {
      color: #667eea !important;
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
    }

    .nav-link:hover::before,
    .nav-link.active::before {
      width: 80%;
    }

    .nav-link:hover i {
      transform: scale(1.15) rotate(5deg);
    }

    /* ===== DROPDOWN MENU PRO ===== */
    .dropdown-menu {
      border: none;
      box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
      border-radius: var(--border-radius);
      margin-top: 0 !important;
      padding: 15px;
      background: var(--card-bg);
      backdrop-filter: blur(10px);
      animation: slideDown 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      min-width: 240px;
      overflow: hidden;
    }

    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .dropdown-item {
      padding: 12px 16px;
      transition: var(--transition);
      display: flex;
      align-items: center;
      gap: 12px;
      border-radius: 10px;
      font-weight: 500;
      color: var(--text-dark);
      margin-bottom: 5px;
      position: relative;
      overflow: hidden;
      font-size: 0.9rem;
    }

    .dropdown-item::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      width: 0;
      height: 100%;
      background: var(--primary-gradient);
      transition: var(--transition);
      z-index: -1;
    }

    .dropdown-item i {
      width: 24px;
      height: 24px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 8px;
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
      color: #667eea;
      transition: var(--transition);
      flex-shrink: 0;
    }

    .dropdown-item:hover {
      color: #fff;
      transform: translateX(5px);
    }

    .dropdown-item:hover::before {
      width: 100%;
    }

    .dropdown-item:hover i {
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
      transform: rotate(360deg);
    }

    .dropdown-divider {
      margin: 10px 0;
      border-top: 1px solid rgba(0, 0, 0, 0.05);
    }

    /* ===== MEGA MENU STYLES ===== */
    .mega-menu {
      min-width: 600px;
      padding: 25px;
      left: 50% !important;
      transform: translateX(-50%);
    }

    .mega-menu .row {
      margin: 0 -10px;
    }

    .mega-menu .col-md-6 {
      padding: 0 10px;
    }

    .mega-menu .dropdown-header {
      font-weight: 700;
      color: #667eea;
      margin-bottom: 15px;
      font-size: 1.05rem;
      padding: 0 16px 10px;
      border-bottom: 2px solid rgba(102, 126, 234, 0.2);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .mega-menu .dropdown-header i {
      font-size: 1.2rem;
      background: var(--primary-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .mega-menu .dropdown-item {
      font-size: 0.85rem;
      padding: 10px 16px;
    }

    /* ===== USER DROPDOWN PRO ===== */
    .user-dropdown {
      background: var(--primary-gradient);
      border-radius: 30px;
      padding: 8px 18px !important;
      margin: 12px 5px;
      color: #fff !important;
      box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
      transition: var(--transition);
      display: inline-flex !important;
      align-items: center;
      gap: 10px;
      white-space: nowrap;
      max-width: 180px;
    }

    .user-dropdown span:not(.user-avatar) {
      display: inline-block;
      max-width: 100px;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
      font-size: 0.85rem;
    }

    .user-dropdown:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
    }

    .user-avatar {
      width: 35px;
      height: 35px;
      border-radius: 50%;
      background: linear-gradient(135deg, #f093fb, #f5576c);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      color: #fff;
      font-size: 0.95rem;
      box-shadow: 0 4px 15px rgba(240, 147, 251, 0.4);
      border: 2px solid rgba(255, 255, 255, 0.3);
      flex-shrink: 0;
    }

    /* ===== NOTIFICATION BADGE PRO ===== */
    .notification-badge {
      position: absolute;
      top: 10px;
      right: 6px;
      background: var(--secondary-gradient);
      color: #fff;
      border-radius: 20px;
      padding: 2px 6px;
      font-size: 0.6rem;
      font-weight: 700;
      box-shadow: 0 4px 15px rgba(245, 87, 108, 0.4);
      animation: pulse 2s infinite;
      border: 2px solid #fff;
      min-width: 18px;
      text-align: center;
    }

    @keyframes pulse {

      0%,
      100% {
        transform: scale(1);
      }

      50% {
        transform: scale(1.1);
      }
    }

    /* ===== AUTH BUTTONS PRO ===== */
    .btn-auth {
      padding: 8px 20px;
      margin: 12px 3px;
      border-radius: 30px;
      font-weight: 600;
      transition: var(--transition);
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      position: relative;
      overflow: hidden;
      white-space: nowrap;
    }

    .btn-auth::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.3);
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }

    .btn-auth:hover::before {
      width: 300px;
      height: 300px;
    }

    .btn-auth i {
      font-size: 0.9rem;
    }

    .btn-login {
      background: transparent;
      border: 2px solid var(--text-dark);
      color: var(--text-dark);
    }

    .btn-login:hover {
      background: var(--text-dark);
      color: #fff;
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(45, 52, 54, 0.3);
    }

    .btn-register {
      background: var(--secondary-gradient);
      border: 2px solid transparent;
      color: #fff;
      box-shadow: 0 8px 20px rgba(245, 87, 108, 0.3);
    }

    .btn-register:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 30px rgba(245, 87, 108, 0.4);
    }

    /* ===== MOBILE MENU PRO ===== */
    .navbar-toggler {
      border: none;
      padding: 8px;
      background: var(--primary-gradient);
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
      transition: var(--transition);
    }

    .navbar-toggler:hover {
      transform: rotate(90deg);
    }

    .navbar-toggler:focus {
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.3);
    }

    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
      width: 22px;
      height: 22px;
    }

    /* ===== HOVER DROPDOWN FOR DESKTOP ===== */
    @media (min-width: 992px) {
      .nav-item.dropdown:hover>.dropdown-menu {
        display: block;
      }

      .dropdown-menu {
        margin-top: 0;
      }
    }

    /* ===== DARK MODE ===== */
    body.dark-mode {
      background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
    }

    body.dark-mode .main-navbar {
      background: rgba(15, 12, 41, 0.95);
    }

    body.dark-mode .nav-link {
      color: rgba(255, 255, 255, 0.9) !important;
    }

    body.dark-mode .nav-link:hover,
    body.dark-mode .nav-link.active {
      color: #f093fb !important;
      background: rgba(240, 147, 251, 0.1);
    }

    body.dark-mode .dropdown-menu,
    body.dark-mode .mega-menu {
      background: rgba(15, 12, 41, 0.98);
      color: #fff;
    }

    body.dark-mode .dropdown-item {
      color: rgba(255, 255, 255, 0.9);
    }

    body.dark-mode .dropdown-item:hover {
      background: var(--primary-gradient);
      color: #fff;
    }

    body.dark-mode .brand-text .main-title {
      color: #fff;
      -webkit-text-fill-color: #fff;
    }

    body.dark-mode .btn-login {
      border-color: #fff;
      color: #fff;
    }

    body.dark-mode .mega-menu .dropdown-header {
      color: #f093fb;
      border-bottom-color: rgba(240, 147, 251, 0.2);
    }

    /* ===== DARK MODE TOGGLE BUTTON ===== */
    .dark-mode-toggle {
      position: fixed;
      bottom: 25px;
      right: 25px;
      width: 55px;
      height: 55px;
      border-radius: 50%;
      background: var(--primary-gradient);
      border: none;
      color: #fff;
      font-size: 1.3rem;
      cursor: pointer;
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
      transition: var(--transition);
      z-index: 999;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .dark-mode-toggle:hover {
      transform: scale(1.1) rotate(180deg);
      box-shadow: 0 12px 35px rgba(102, 126, 234, 0.6);
    }

    body.dark-mode .dark-mode-toggle {
      background: var(--secondary-gradient);
    }

    /* ===== FIX NAVBAR OVERFLOW - COMPACT VERSION (GIẢI PHÁP 1) ===== */
    @media (min-width: 992px) and (max-width: 1399px) {

      /* Thu gọn khoảng cách */
      .navbar-nav {
        gap: 0;
      }

      .nav-link {
        padding: 20px 10px !important;
        font-size: 0.75rem;
        gap: 4px;
      }

      .nav-link i {
        font-size: 0.9rem;
      }

      /* Ẩn text, chỉ hiện icon */
      .nav-link span {
        display: none;
      }

      /* Hiện text khi hover */
      .nav-link:hover span {
        display: inline-block;
        animation: fadeInText 0.3s ease;
      }

      @keyframes fadeInText {
        from {
          opacity: 0;
          transform: translateX(-5px);
        }

        to {
          opacity: 1;
          transform: translateX(0);
        }
      }

      /* Thu gọn user dropdown */
      .user-dropdown {
        max-width: 45px;
        padding: 8px !important;
        justify-content: center;
      }

      .user-dropdown span:not(.user-avatar) {
        display: none;
      }

      .user-dropdown:hover {
        max-width: 180px;
      }

      .user-dropdown:hover span:not(.user-avatar) {
        display: inline-block;
      }

      /* Thu gọn auth buttons */
      .btn-auth {
        padding: 8px 12px;
        font-size: 0.75rem;
      }

      .btn-auth span {
        display: none;
      }

      .btn-auth:hover span {
        display: inline;
        margin-left: 5px;
      }

      /* Giảm kích thước brand */
      .brand-icon {
        width: 38px;
        height: 38px;
        font-size: 1rem;
      }

      .brand-text .main-title {
        font-size: 1.1rem;
      }

      .brand-text .sub-title {
        font-size: 0.5rem;
      }

      /* Mega menu responsive */
      .mega-menu {
        min-width: 500px;
      }
    }

    /* ===== TOOLTIP CHO ICON-ONLY MODE ===== */
    @media (min-width: 992px) and (max-width: 1399px) {
      .nav-link {
        position: relative;
      }

      .nav-link::after {
        content: attr(data-tooltip);
        position: absolute;
        bottom: -40px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0, 0, 0, 0.9);
        color: #fff;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 0.75rem;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s;
        z-index: 1000;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
      }

      .nav-link:hover::after {
        opacity: 1;
      }

      /* Arrow for tooltip */
      .nav-link::before {
        content: '';
        position: absolute;
        bottom: -32px;
        left: 50%;
        transform: translateX(-50%);
        border: 6px solid transparent;
        border-bottom-color: rgba(0, 0, 0, 0.9);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s;
        z-index: 1001;
      }

      .nav-link:hover::before {
        opacity: 1;
      }
    }

    /* ===== RESPONSIVE BREAKPOINTS ===== */

    /* Large Desktop (1400px+) */
    @media (min-width: 1400px) {
      .container {
        max-width: 1320px;
      }

      .nav-link {
        padding: 25px 18px !important;
        font-size: 0.9rem;
      }

      .brand-text .main-title {
        font-size: 1.5rem;
      }

      .mega-menu {
        min-width: 700px;
      }
    }

    /* Desktop (1200px - 1399px) */
    @media (min-width: 1200px) and (max-width: 1399px) {
      .nav-link {
        padding: 22px 14px !important;
        font-size: 0.85rem;
      }

      .user-dropdown {
        max-width: 160px;
      }

      .user-dropdown span:not(.user-avatar) {
        max-width: 85px;
      }

      .mega-menu {
        min-width: 600px;
      }
    }

    /* Tablet (768px - 991px) */
    @media (max-width: 991px) {
      .top-bar {
        text-align: center;
        font-size: 0.75rem;
        padding: 10px 0;
      }

      .top-bar-item {
        display: block;
        margin: 5px auto;
        max-width: 250px;
      }

      .navbar-brand {
        padding: 12px 0;
      }

      .brand-icon {
        width: 38px;
        height: 38px;
        font-size: 1rem;
      }

      .brand-text .main-title {
        font-size: 1.1rem;
      }

      .brand-text .sub-title {
        font-size: 0.5rem;
      }

      .nav-link {
        padding: 14px 18px !important;
        border-radius: 10px;
        margin: 4px 0;
        font-size: 0.9rem;
      }

      .nav-link::before {
        display: none;
      }

      .user-dropdown {
        max-width: 100%;
        width: 100%;
        justify-content: center;
        margin: 10px 0;
      }

      .user-dropdown span:not(.user-avatar) {
        max-width: none;
      }

      .btn-auth {
        margin: 8px 0;
        width: 100%;
        text-align: center;
      }

      .navbar-nav {
        padding: 12px 0;
      }

      .dropdown-menu,
      .mega-menu {
        box-shadow: none;
        background: rgba(102, 126, 234, 0.05);
        margin-top: 5px !important;
        min-width: 100%;
      }

      .mega-menu .row {
        flex-direction: column;
      }

      .mega-menu .col-md-6 {
        width: 100%;
        margin-bottom: 15px;
      }

      .notification-badge {
        top: 8px;
        right: 12px;
      }

      .dark-mode-toggle {
        width: 50px;
        height: 50px;
        bottom: 20px;
        right: 20px;
        font-size: 1.1rem;
      }
    }

    /* Mobile (576px - 767px) */
    @media (max-width: 767px) {
      .top-bar {
        font-size: 0.7rem;
        padding: 8px 0;
      }

      .top-bar-item {
        padding: 4px 12px;
        font-size: 0.7rem;
      }

      .brand-icon {
        width: 35px;
        height: 35px;
        font-size: 0.95rem;
      }

      .brand-text .main-title {
        font-size: 1rem;
      }

      .brand-text .sub-title {
        font-size: 0.45rem;
        letter-spacing: 1px;
      }

      .nav-link {
        padding: 12px 16px !important;
        font-size: 0.85rem;
      }

      .dropdown-item {
        padding: 10px 14px;
        font-size: 0.85rem;
      }

      .btn-auth {
        padding: 10px 18px;
        font-size: 0.8rem;
      }

      .dark-mode-toggle {
        width: 45px;
        height: 45px;
        bottom: 15px;
        right: 15px;
        font-size: 1rem;
      }
    }

    /* Small Mobile (< 576px) */
    @media (max-width: 575px) {
      .top-bar {
        font-size: 0.65rem;
        padding: 6px 0;
      }

      .top-bar-item {
        padding: 3px 10px;
        margin: 3px auto;
      }

      .navbar-brand {
        padding: 10px 0;
        gap: 8px;
      }

      .brand-icon {
        width: 32px;
        height: 32px;
        font-size: 0.85rem;
      }

      .brand-text .main-title {
        font-size: 0.9rem;
      }

      .brand-text .sub-title {
        font-size: 0.4rem;
        letter-spacing: 0.5px;
      }

      .nav-link {
        padding: 10px 14px !important;
        font-size: 0.8rem;
        gap: 8px;
      }

      .nav-link i {
        font-size: 0.9rem;
      }

      .user-avatar {
        width: 30px;
        height: 30px;
        font-size: 0.8rem;
      }

      .btn-auth {
        padding: 8px 16px;
        font-size: 0.75rem;
      }

      .dropdown-item {
        padding: 8px 12px;
        font-size: 0.8rem;
        gap: 10px;
      }

      .dropdown-item i {
        width: 20px;
        height: 20px;
      }

      .notification-badge {
        font-size: 0.55rem;
        padding: 1px 5px;
        min-width: 16px;
      }

      .dark-mode-toggle {
        width: 40px;
        height: 40px;
        bottom: 12px;
        right: 12px;
        font-size: 0.9rem;
      }

      .mega-menu .dropdown-header {
        font-size: 0.95rem;
        margin-bottom: 10px;
      }
    }

    /* Extra Small Mobile (< 400px) */
    @media (max-width: 399px) {
      .brand-text .sub-title {
        display: none;
      }

      .brand-text .main-title {
        font-size: 0.85rem;
      }

      .brand-icon {
        width: 30px;
        height: 30px;
        font-size: 0.75rem;
      }

      .nav-link span {
        font-size: 0.75rem;
      }

      .btn-auth {
        padding: 7px 14px;
        font-size: 0.7rem;
      }

      .user-dropdown {
        padding: 6px 14px !important;
      }

      .user-dropdown span:not(.user-avatar) {
        font-size: 0.75rem;
      }
    }

    /* ===== LOADING ANIMATION ===== */
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .navbar-nav>.nav-item {
      animation: fadeIn 0.6s ease-out backwards;
    }

    .navbar-nav>.nav-item:nth-child(1) {
      animation-delay: 0.1s;
    }

    .navbar-nav>.nav-item:nth-child(2) {
      animation-delay: 0.2s;
    }

    .navbar-nav>.nav-item:nth-child(3) {
      animation-delay: 0.3s;
    }

    .navbar-nav>.nav-item:nth-child(4) {
      animation-delay: 0.4s;
    }

    .navbar-nav>.nav-item:nth-child(5) {
      animation-delay: 0.5s;
    }

    .navbar-nav>.nav-item:nth-child(6) {
      animation-delay: 0.6s;
    }

    .navbar-nav>.nav-item:nth-child(7) {
      animation-delay: 0.7s;
    }

    .navbar-nav>.nav-item:nth-child(8) {
      animation-delay: 0.8s;
    }

    .navbar-nav>.nav-item:nth-child(9) {
      animation-delay: 0.9s;
    }

    /* ===== PRINT STYLES ===== */
    @media print {

      .top-bar,
      .navbar-toggler,
      .dark-mode-toggle {
        display: none !important;
      }

      .main-navbar {
        position: relative;
        box-shadow: none;
      }
    }

    /* ===== RIPPLE EFFECT ===== */
    .ripple-effect {
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.6);
      transform: scale(0);
      animation: ripple-animation 0.6s ease-out;
      pointer-events: none;
    }

    @keyframes ripple-animation {
      to {
        transform: scale(4);
        opacity: 0;
      }
    }

    .btn-auth,
    .dropdown-item {
      position: relative;
      overflow: hidden;
    }

    /* ===== SHAKE ANIMATION ===== */
    @keyframes shake {

      0%,
      100% {
        transform: translateX(0);
      }

      25% {
        transform: translateX(-10px);
      }

      75% {
        transform: translateX(10px);
      }
    }

    /* ===== BOUNCE ANIMATION ===== */
    @keyframes bounce {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-10px);
      }
    }

    .btn-outline-primary {
      color: black !important;
      /* Chữ đen */
      border-color: #0d6efd;
      /* Giữ viền xanh nếu muốn */
    }
  </style>
</head>

<body>

  <!-- Top Bar Pro -->
  <div class="top-bar">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
          <span class="top-bar-item me-3">
            <i class="fas fa-phone-alt"></i>
            <a href="tel:0123456789">0123 456 789</a>
          </span>
          <span class="top-bar-item">
            <i class="fas fa-envelope"></i>
            <a href="mailto:info@badmintonzone.com">info@badmintonzone.com</a>
          </span>
        </div>
        <div class="col-md-6 text-center text-md-end">
          <span class="top-bar-item">
            <i class="fas fa-clock"></i>
            <span>6:00 - 23:00 (Thứ 2 - CN)</span>
          </span>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Navbar Pro -->
  <nav class="navbar navbar-expand-lg main-navbar">
    <div class="container">
      <a class="navbar-brand" href="index.php?page=customer-dashboard">
        <div class="brand-icon">
          <i class="fas fa-shuttle-van"></i>
        </div>
        <div class="brand-text">
          <span class="main-title">Badminton Zone</span>
          <span class="sub-title">Đặt Sân Nhanh Chóng</span>
        </div>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto align-items-lg-center">

          <li class="nav-item">
            <a class="nav-link active" href="index.php?page=customer-dashboard" data-tooltip="Trang chủ">
              <i class="fas fa-home"></i>
              <span>Trang chủ</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="index.php?page=booking-create" data-tooltip="Đặt sân">
              <i class="fas fa-calendar-plus"></i>
              <span>Đặt sân</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="index.php?page=posts" data-tooltip="Tin Tức">
              <i class="fas fa-newspaper"></i>
              <span>Tin Tức</span>
            </a>
          </li>

          <!-- MEGA MENU - Danh mục (Sản phẩm + Dịch vụ + Giỏ hàng) -->
          <li class="nav-item dropdown mega-menu-item">
            <a class="nav-link dropdown-toggle" href="#" id="megaMenuDropdown"
              data-bs-toggle="dropdown" aria-expanded="false" data-tooltip="Danh mục">
              <i class="fas fa-th"></i>
              <span>Danh mục</span>
            </a>

            <div class="dropdown-menu mega-menu" aria-labelledby="megaMenuDropdown">
              <div class="row">
                <!-- Cột Sản phẩm -->
                <div class="col-md-4">
                  <h6 class="dropdown-header">
                    <i class="fas fa-shopping-bag"></i> Sản phẩm
                  </h6>
                  <a class="dropdown-item" href="index.php?page=products">
                    <i class="fas fa-list"></i> Tất cả sản phẩm
                  </a>
                  <hr class="dropdown-divider">
                  <a class="dropdown-item" href="index.php?page=products&category=1">
                    <i class="fas fa-table-tennis"></i> Vợt cầu lông
                  </a>
                  <a class="dropdown-item" href="index.php?page=products&category=2">
                    <i class="fas fa-shoe-prints"></i> Giày cầu lông
                  </a>
                  <a class="dropdown-item" href="index.php?page=products&category=3">
                    <i class="fas fa-tshirt"></i> Quần áo
                  </a>
                  <a class="dropdown-item" href="index.php?page=products&category=4">
                    <i class="fas fa-toolbox"></i> Phụ kiện
                  </a>
                </div>

                <!-- Cột Dịch vụ -->
                <div class="col-md-4">
                  <h6 class="dropdown-header">
                    <i class="fas fa-concierge-bell"></i> Dịch vụ
                  </h6>
                  <a class="dropdown-item" href="index.php?page=services">
                    <i class="fas fa-list"></i> Tất cả dịch vụ
                  </a>
                  <hr class="dropdown-divider">
                  <a class="dropdown-item" href="index.php?page=services&type=cang-vot">
                    <i class="fas fa-tools"></i> Căng vợt
                  </a>
                  <a class="dropdown-item" href="index.php?page=services&type=huan-luyen">
                    <i class="fas fa-chalkboard-teacher"></i> Huấn luyện
                  </a>
                  <a class="dropdown-item" href="index.php?page=services&type=cho-thue">
                    <i class="fas fa-key"></i> Cho thuê sân
                  </a>
                  <a class="dropdown-item" href="index.php?page=services&type=sua-chua">
                    <i class="fas fa-wrench"></i> Sửa chữa
                  </a>
                </div>

                <!-- Cột Giỏ hàng -->
                <div class="col-md-4">
                  <h6 class="dropdown-header">
                    <i class="fas fa-shopping-cart"></i> Giỏ hàng
                  </h6>
                  <a class="dropdown-item position-relative" href="index.php?page=cart">
                    <i class="fas fa-shopping-cart"></i>
                    <span> Xem giỏ hàng</span>
                    <?php
                    $cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
                    if ($cartCount > 0):
                    ?>
                      <span class="notification-badge"><?= $cartCount ?></span>
                    <?php endif; ?>
                  </a>
                </div>
              </div>
            </div>
          </li>



          <li class="nav-item">
            <a class="nav-link position-relative" href="index.php?page=booking-history" data-tooltip="Lịch sử">
              <i class="fas fa-history"></i>
              <span>Lịch sử</span>
              <?php
              require_once 'models/Booking.php';
              $currentUser = getCurrentUser();
              $currentUserId = $currentUser['id'] ?? 0;
              $bookingCount = 0;
              if ($currentUserId) {
                $bookingModel = new Booking();
                $bookings = $bookingModel->getByUserId($currentUserId);
                $bookingCount = count($bookings);
              }
              if ($bookingCount > 0):
              ?>
                <span class="notification-badge"><?= $bookingCount ?></span>
              <?php endif; ?>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="index.php?page=promotions" data-tooltip="Ưu đãi">
              <i class="fas fa-gift"></i>
              <span>Ưu đãi</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="index.php?page=chat" data-tooltip="Cộng đồng">
              <i class="fas fa-comments"></i>
              <span>Cộng đồng</span>
            </a>
          </li>

          <?php if (isLoggedIn()): ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle user-dropdown" href="#" id="userDropdown"
                data-bs-toggle="dropdown" aria-expanded="false" data-tooltip="Tài khoản">
                <span class="user-avatar">
                  <?= strtoupper(substr(getCurrentUser()['name'], 0, 1)) ?>
                </span>
                <span><?= htmlspecialchars(getCurrentUser()['name']) ?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li>
                  <a class="dropdown-item" href="index.php?page=profile">
                    <i class="fas fa-user-circle"></i>
                    <span>Hồ sơ cá nhân</span>
                  </a>
                </li>
                <li>
                  <a class="dropdown-item" href="index.php?page=bookings">
                    <i class="fas fa-calendar-check"></i>
                    <span>Đặt sân của tôi</span>
                  </a>
                </li>
                <li>
                  <a class="dropdown-item" href="index.php?page=wallet">
                    <i class="fas fa-wallet"></i>
                    <span>Ví của tôi</span>
                  </a>
                </li>
                <li>
                  <a class="dropdown-item" href="index.php?page=settings">
                    <i class="fas fa-cog"></i>
                    <span>Cài đặt</span>
                  </a>
                </li>
                <li>
                  <hr class="dropdown-divider">
                </li>
                <li>
                  <a class="dropdown-item text-danger" href="index.php?page=logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Đăng xuất</span>
                  </a>
                </li>
              </ul>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a class="btn btn-auth btn-login" href="index.php?page=login" data-tooltip="Đăng nhập">
                <i class="fas fa-sign-in-alt"></i>
                <span>Đăng nhập</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="btn btn-auth btn-register" href="index.php?page=register" data-tooltip="Đăng ký">
                <i class="fas fa-user-plus"></i>
                <span>Đăng ký</span>
              </a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Dark Mode Toggle Button -->
  <button class="dark-mode-toggle" onclick="toggleDarkMode()" title="Toggle Dark Mode">
    <i class="fas fa-moon"></i>
  </button>



  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Sticky navbar effect
    window.addEventListener('scroll', function() {
      const navbar = document.querySelector('.main-navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });


    // Active link highlight - FIXED VERSION
    document.addEventListener('DOMContentLoaded', function() {
      const currentPage = window.location.search;
      const currentPath = window.location.pathname + window.location.search;

      // XÓA TẤT CẢ ACTIVE TRƯỚC
      document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
      });

      // THÊM ACTIVE CHO LINK HIỆN TẠI
      document.querySelectorAll('.nav-link').forEach(link => {
        const href = link.getAttribute('href');

        if (!href) return;

        // Lấy phần query string từ href
        const linkPage = href.includes('?') ? href.split('?')[1] : '';
        const currentQuery = currentPage.substring(1); // Bỏ dấu ? ở đầu

        // So sánh chính xác
        if (linkPage === currentQuery) {
          link.classList.add('active');
        }

        // Trường hợp đặc biệt: Trang chủ
        if (currentPage === '' && href.includes('customer-dashboard')) {
          link.classList.add('active');
        }
      });
    });

    // Initialize dropdowns
    document.addEventListener('DOMContentLoaded', function() {
      const dropdownElementList = document.querySelectorAll('.dropdown-toggle');
      const dropdownList = [...dropdownElementList].map(dropdownToggleEl =>
        new bootstrap.Dropdown(dropdownToggleEl, {
          boundary: 'viewport'
        })
      );

      // Close mobile menu when clicking outside
      document.addEventListener('click', function(e) {
        const navbar = document.querySelector('.navbar-collapse');
        const toggler = document.querySelector('.navbar-toggler');

        if (!navbar.contains(e.target) && !toggler.contains(e.target)) {
          const bsCollapse = new bootstrap.Collapse(navbar, {
            toggle: false
          });
          bsCollapse.hide();
        }
      });

      // Smooth scroll for anchor links
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
          e.preventDefault();
          const target = document.querySelector(this.getAttribute('href'));
          if (target) {
            target.scrollIntoView({
              behavior: 'smooth',
              block: 'start'
            });
          }
        });
      });

      // Add ripple effect to buttons
      document.querySelectorAll('.btn-auth, .dropdown-item').forEach(button => {
        button.addEventListener('click', function(e) {
          const ripple = document.createElement('span');
          const rect = this.getBoundingClientRect();
          const size = Math.max(rect.width, rect.height);
          const x = e.clientX - rect.left - size / 2;
          const y = e.clientY - rect.top - size / 2;

          ripple.style.width = ripple.style.height = size + 'px';
          ripple.style.left = x + 'px';
          ripple.style.top = y + 'px';
          ripple.classList.add('ripple-effect');

          this.appendChild(ripple);

          setTimeout(() => ripple.remove(), 600);
        });
      });

      // Notification badge animation
      const badges = document.querySelectorAll('.notification-badge');
      badges.forEach(badge => {
        setInterval(() => {
          badge.style.animation = 'none';
          setTimeout(() => {
            badge.style.animation = 'pulse 2s infinite';
          }, 10);
        }, 3000);
      });

      // Parallax effect for top bar
      window.addEventListener('scroll', function() {
        const topBar = document.querySelector('.top-bar');
        const scrolled = window.pageYOffset;
        if (topBar) {
          topBar.style.transform = `translateY(${scrolled * 0.5}px)`;
          topBar.style.opacity = 1 - (scrolled / 200);
        }
      });

      // Loading animation for nav items
      const navItems = document.querySelectorAll('.navbar-nav > .nav-item');
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
          }
        });
      }, {
        threshold: 0.1
      });

      navItems.forEach(item => {
        observer.observe(item);
      });
    });

    // Cart notification
    function updateCartBadge(count) {
      const badge = document.querySelector('.nav-link[href*="cart"] .notification-badge');
      if (badge) {
        badge.textContent = count;
        badge.style.animation = 'none';
        setTimeout(() => {
          badge.style.animation = 'pulse 2s infinite';
        }, 10);
      }
    }

    // Add to cart animation
    function addToCartAnimation(button) {
      const cart = document.querySelector('.nav-link[href*="cart"] i');
      if (!cart) return;

      const buttonRect = button.getBoundingClientRect();
      const cartRect = cart.getBoundingClientRect();

      const flyingItem = document.createElement('div');
      flyingItem.innerHTML = '<i class="fas fa-shopping-cart"></i>';
      flyingItem.style.cssText = `
    position: fixed;
    left: ${buttonRect.left}px;
    top: ${buttonRect.top}px;
    font-size: 24px;
    color: #667eea;
    z-index: 9999;
    pointer-events: none;
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
  `;

      document.body.appendChild(flyingItem);

      setTimeout(() => {
        flyingItem.style.left = cartRect.left + 'px';
        flyingItem.style.top = cartRect.top + 'px';
        flyingItem.style.transform = 'scale(0)';
        flyingItem.style.opacity = '0';
      }, 10);

      setTimeout(() => {
        flyingItem.remove();
        cart.style.animation = 'bounce 0.5s';
        setTimeout(() => {
          cart.style.animation = '';
        }, 500);
      }, 800);
    }

    // Dark mode toggle
    function toggleDarkMode() {
      document.body.classList.toggle('dark-mode');
      const isDark = document.body.classList.contains('dark-mode');
      localStorage.setItem('darkMode', isDark);

      const icon = document.querySelector('.dark-mode-toggle i');
      if (icon) {
        icon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
      }
    }

    // Load dark mode preference
    if (localStorage.getItem('darkMode') === 'true') {
      document.body.classList.add('dark-mode');
      const icon = document.querySelector('.dark-mode-toggle i');
      if (icon) {
        icon.className = 'fas fa-sun';
      }
    }

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
      // ESC to close dropdowns
      if (e.key === 'Escape') {
        const openDropdowns = document.querySelectorAll('.dropdown-menu.show');
        openDropdowns.forEach(dropdown => {
          const bsDropdown = bootstrap.Dropdown.getInstance(dropdown.previousElementSibling);
          if (bsDropdown) bsDropdown.hide();
        });
      }

      // Ctrl/Cmd + K for search
      if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        const searchInput = document.querySelector('input[type="search"]');
        if (searchInput) searchInput.focus();
      }
    });

    // Performance optimization
    let ticking = false;
    window.addEventListener('scroll', function() {
      if (!ticking) {
        window.requestAnimationFrame(function() {
          // Scroll-based animations here
          ticking = false;
        });
        ticking = true;
      }
    });

    // Lazy load images
    if ('IntersectionObserver' in window) {
      const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const img = entry.target;
            if (img.dataset.src) {
              img.src = img.dataset.src;
              img.classList.remove('lazy');
              imageObserver.unobserve(img);
            }
          }
        });
      });

      document.querySelectorAll('img.lazy').forEach(img => {
        imageObserver.observe(img);
      });
    }

    // Console message
  </script>