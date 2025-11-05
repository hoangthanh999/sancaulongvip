</main>

<!-- Footer hiện đại -->
<footer class="bg-dark text-light mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <!-- Thông tin công ty -->
            <div class="col-lg-4 col-md-6">
                <h5 class="text-warning mb-3">
                    <i class="fas fa-shuttle-van me-2"></i>Badminton Zone
                </h5>
                <p class="text-muted small">
                    Nền tảng đặt sân cầu lông hiện đại, giúp bạn dễ dàng tìm kiếm và đặt sân chỉ với vài thao tác đơn giản.
                </p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="text-light hover-warning"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="#" class="text-light hover-warning"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-light hover-warning"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="text-light hover-warning"><i class="fab fa-youtube fa-lg"></i></a>
                </div>
            </div>

            <!-- Liên kết nhanh -->
            <div class="col-lg-2 col-md-6">
                <h6 class="text-warning mb-3">Liên Kết</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="index.php" class="text-muted text-decoration-none hover-warning"><i class="fas fa-angle-right me-2"></i>Trang chủ</a></li>
                    <li class="mb-2"><a href="courts.php" class="text-muted text-decoration-none hover-warning"><i class="fas fa-angle-right me-2"></i>Danh sách sân</a></li>
                    <li class="mb-2"><a href="booking.php" class="text-muted text-decoration-none hover-warning"><i class="fas fa-angle-right me-2"></i>Đặt sân</a></li>
                    <li class="mb-2"><a href="about.php" class="text-muted text-decoration-none hover-warning"><i class="fas fa-angle-right me-2"></i>Về chúng tôi</a></li>
                </ul>
            </div>

            <!-- Hỗ trợ -->
            <div class="col-lg-3 col-md-6">
                <h6 class="text-warning mb-3">Hỗ Trợ</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none hover-warning"><i class="fas fa-angle-right me-2"></i>Hướng dẫn đặt sân</a></li>
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none hover-warning"><i class="fas fa-angle-right me-2"></i>Chính sách hoàn tiền</a></li>
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none hover-warning"><i class="fas fa-angle-right me-2"></i>Điều khoản dịch vụ</a></li>
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none hover-warning"><i class="fas fa-angle-right me-2"></i>Câu hỏi thường gặp</a></li>
                </ul>
            </div>

            <!-- Liên hệ -->
            <div class="col-lg-3 col-md-6">
                <h6 class="text-warning mb-3">Liên Hệ</h6>
                <ul class="list-unstyled text-muted small">
                    <li class="mb-2">
                        <i class="fas fa-map-marker-alt me-2 text-warning"></i>
                        123 Đường ABC, Quận XYZ, TP.HCM
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-phone me-2 text-warning"></i>
                        <a href="tel:0123456789" class="text-muted text-decoration-none hover-warning">0123 456 789</a>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-envelope me-2 text-warning"></i>
                        <a href="mailto:info@badmintonzone.com" class="text-muted text-decoration-none hover-warning">info@badmintonzone.com</a>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-clock me-2 text-warning"></i>
                        Thứ 2 - CN: 6:00 - 23:00
                    </li>
                </ul>
            </div>
        </div>

        <!-- Đường phân cách -->
        <hr class="my-4 border-secondary">

        <!-- Copyright -->
        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                <p class="text-muted small mb-0">
                    © <?= date('Y') ?> <span class="text-warning">Badminton Zone</span>. All rights reserved.
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="text-muted small mb-0">
                    Designed with <i class="fas fa-heart text-danger"></i> by Your Team
                </p>
            </div>
        </div>
    </div>
</footer>

<!-- CSS tùy chỉnh cho footer -->
<style>
footer {
    color: #ffffff !important;
    background-color: #111 !important;
}

/* Toàn bộ chữ, link, list, mô tả... trong footer là màu trắng */
footer p,
footer li,
footer a,
footer small,
footer span {
    color: #ffffff !important;
}

/* Giữ nguyên màu vàng cho tiêu đề & icon có class text-warning */
footer .text-warning,
footer i.text-warning {
    color: #ffc107 !important;
}

/* Khi hover, đổi màu sang vàng nhẹ */
footer a:hover {
    color: #ffc107 !important;
    text-decoration: none;
}

/* Xử lý text-muted để không bị chìm vào nền */
footer .text-muted {
    color: #ffffff !important;
}

/* Đường kẻ chia sáng hơn */
footer hr {
    border-color: rgba(255, 255, 255, 0.2);
}
</style>


<script>
// Ẩn/hiện form đổi mật khẩu
document.getElementById('toggleChangePassword')?.addEventListener('click', function() {
    const container = document.getElementById('changePasswordContainer');
    const icon = this.querySelector('i');
    if (container.style.display === 'none' || container.style.display === '') {
        container.style.display = 'block';
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
    } else {
        container.style.display = 'none';
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
    }
});

// Kiểm tra mật khẩu khớp
document.getElementById('changePasswordForm')?.addEventListener('submit', function(e) {
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const errorDiv = document.getElementById('passwordError');
    
    if (newPassword !== confirmPassword) {
        e.preventDefault();
        errorDiv.style.display = 'block';
        document.getElementById('confirmPassword').classList.add('is-invalid');
    } else {
        errorDiv.style.display = 'none';
        document.getElementById('confirmPassword').classList.remove('is-invalid');
    }
});

// Smooth scroll cho các liên kết trong footer
document.querySelectorAll('footer a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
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
</script>

</body>
</html>
