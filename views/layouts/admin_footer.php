            </div> <!-- End admin-body -->

            <footer class="admin-footer">
                <p class="mb-0">&copy; <?= date('Y') ?> Badminton Management System. All rights reserved.</p>
            </footer>
            </div> <!-- End admin-content -->
            </div> <!-- End admin-wrapper -->

            <!-- Bootstrap JS -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

            <!-- Custom JS -->
            <script src="/assets/js/admin.js"></script>

            <script>
                // Toggle Sidebar
                document.getElementById('toggleSidebar')?.addEventListener('click', function() {
                    const sidebar = document.getElementById('adminSidebar');
                    if (sidebar) {
                        sidebar.classList.toggle('collapsed');
                    }
                });

                // Auto dismiss alerts after 5 seconds
                setTimeout(() => {
                    const alerts = document.querySelectorAll('.alert');
                    alerts.forEach(alert => {
                        const bsAlert = bootstrap.Alert.getInstance(alert) || new bootstrap.Alert(alert);
                        bsAlert.close();
                    });
                }, 5000);

                // Active menu highlight
                const currentPage = new URLSearchParams(window.location.search).get('page');
                if (currentPage) {
                    document.querySelectorAll('.nav-link').forEach(link => {
                        if (link.href.includes(currentPage)) {
                            link.classList.add('active');
                        }
                    });
                }
            </script>
            </body>

            </html>