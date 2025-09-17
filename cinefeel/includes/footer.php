<?php require_once 'config.php'; ?>
<style>
    footer {
        font-weight: bold;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        color: #212529;
    }
    footer h5 {
        position: relative;
        margin-bottom: 20px;
        font-size: 1.2rem;
    }
    footer h5::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -6px;
        width: 40px;
        height: 3px;
        background: #1877F2; /* Accent underline */
        border-radius: 2px;
    }
    footer p, footer a {
        font-size: 0.95rem;
    }
    footer a {
        text-decoration: none;
        transition: color 0.3s ease;
    }
    footer a:hover {
        color: #1877F2;
    }
    .footer-box {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    .social-icons a {
        font-size: 30px;
        transition: transform 0.3s ease, color 0.3s ease;
    }
    .social-icons a.facebook {
        color: #1877F2;
    }
    .social-icons a.facebook:hover {
        color: #3b82f6;
        transform: scale(1.2);
    }
    .social-icons a.instagram {
        color: #E1306C;
    }
    .social-icons a.instagram:hover {
        color: #f77ab5;
        transform: scale(1.2);
    }
    .footer-bottom {
        border-top: 1px solid #dee2e6;
        padding-top: 15px;
        margin-top: 10px;
        font-size: 0.9rem;
        color: #6c757d;
    }
</style>

</main>

<footer class="py-5 mt-4">
    <div class="container">
        <div class="row">
            <!-- About -->
            <div class="col-md-4">
                <div class="footer-box">
                    <h5>About CineFeel</h5>
                    <p>
                        Discover movies that match your current mood. 
                        Our recommendation system helps you find the perfect film 
                        for how you're feeling. 🎬✨
                    </p>
                </div>
            </div>
            <!-- Quick Links -->
            <div class="col-md-4">
                <div class="footer-box">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php">🏠 Home</a></li>
                        <li><a href="/cinefeel/index.php">🎭 User Panel</a></li>
                        <li><a href="/cinefeel/admin/">⚙️ Admin Panel</a></li>
                    </ul>
                </div>
            </div>
            <!-- Social -->
            <div class="col-md-4">
                <div class="footer-box">
                    <h5>Connect With Us</h5>
                    <div class="social-icons mt-3">
                        <a href="https://www.facebook.com/zyraughturn" class="me-3 facebook" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.instagram.com/m.yujini" class="me-3 instagram" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom text-center">
            <p>&copy; <?php echo date('Y'); ?> <strong>CineFeel</strong>. All rights reserved.</p>
        </div>
    </div>
</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Use absolute paths for JS files -->
        <script src="<?php echo BASE_URL; ?>/assets/js/script.js"></script>
        <?php if (isset($adminScript) && $adminScript): ?>
            <script src="<?php echo BASE_URL; ?>/assets/js/admin.js"></script>
        <?php endif; ?>
        
        <!-- Admin Panel Toggle Function -->
        <script>
        function toggleLoginButton() {
            const loginBtn = document.getElementById('loginBtn');
            const adminPanelBtn = document.getElementById('adminPanelBtn');
            
            // Toggle the login button visibility
            loginBtn.classList.toggle('d-none');
            
            // Change the admin panel button text and style when login is visible
            if (loginBtn.classList.contains('d-none')) {
                adminPanelBtn.innerHTML = '<i class="fas fa-cog me-1"></i> Admin Panel';
                adminPanelBtn.classList.remove('btn-success');
                adminPanelBtn.classList.add('btn-outline-light');
            } else {
                adminPanelBtn.innerHTML = '<i class="fas fa-times me-1"></i> Close';
                adminPanelBtn.classList.remove('btn-outline-light');
                adminPanelBtn.classList.add('btn-success');
            }
        }
        </script>
