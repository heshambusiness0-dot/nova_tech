</main>

<footer class="nova-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand">NovaTech</div>
                <p class="footer-desc">
                    Your trusted destination for premium electronics and cutting-edge gadgets. 
                    Quality meets innovation at every price point.
                </p>
                <div class="social-links mt-3">
                    <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6>Quick Links</h6>
                <ul class="footer-links">
                    <li><a href="<?= baseUrl() ?>">Home</a></li>
                    <li><a href="<?= baseUrl('products.php') ?>">Shop</a></li>
                    <li><a href="<?= baseUrl('about.php') ?>">About Us</a></li>
                    <li><a href="<?= baseUrl('contact.php') ?>">Contact</a></li>
                    <?php if (!isLoggedIn()): ?>
                    <li><a href="<?= baseUrl('login.php') ?>">Login</a></li>
                    <li><a href="<?= baseUrl('register.php') ?>">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6>Categories</h6>
                <ul class="footer-links">
                    <li><a href="<?= baseUrl('products.php?category=laptops') ?>">Laptops</a></li>
                    <li><a href="<?= baseUrl('products.php?category=headphones') ?>">Headphones</a></li>
                    <li><a href="<?= baseUrl('products.php?category=smartphones') ?>">Smartphones</a></li>
                    <li><a href="<?= baseUrl('products.php?category=accessories') ?>">Accessories</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h6>Stay Updated</h6>
                <div class="footer-contact-info">
                    <div class="footer-contact-item">
                        <i class="bi bi-envelope-at-fill"></i>
                        <span>Admin: <a href="mailto:<?= getAdminEmail() ?>"><?= getAdminEmail() ?></a></span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="bi bi-telephone-fill"></i>
                        <span>+1 (555) 123-4567</span>
                    </div>
                </div>
                <div class="newsletter-box" style="padding: 0; background: none; border: none; margin-top: 1rem;">
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Enter your email" style="background: var(--bg-card); border: 1px solid var(--border-color); color: var(--text-primary);">
                        <button class="btn btn-nova btn-primary-nova" type="button" style="border-radius: 0 var(--radius-sm) var(--radius-sm) 0;">
                            <i class="bi bi-send"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> NovaTech. All rights reserved. Built with  for innovation.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= baseUrl('js/cart.js') ?>"></script>
<script src="<?= baseUrl('js/main.js') ?>"></script>
</body>
</html>
