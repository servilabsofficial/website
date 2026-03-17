<footer class="site-footer">
    <div class="footer-top">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="<?= APP_URL ?>" class="footer-logo"><?= APP_NAME ?></a>
                <p class="footer-tagline"><?= APP_TAGLINE ?></p>
                <div class="footer-social">
                    <a href="#" class="social-icon" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="social-icon" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="social-icon" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div class="footer-section">
                <h4>Categories</h4>
                <ul>
                    <?php foreach ($navCategories as $cat): ?>
                    <li><a href="<?= APP_URL ?>/articles/category.php?slug=<?= urlencode($cat['slug']) ?>">
                        <?= htmlspecialchars($cat['name']) ?>
                    </a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Company</h4>
                <ul>
                    <li><a href="<?= APP_URL ?>/about.php">About Us</a></li>
                    <li><a href="<?= APP_URL ?>/contact.php">Contact</a></li>
                    <li><a href="#">Advertise</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Editorial Policy</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>

            <div class="footer-newsletter">
                <h4>Stay in the loop</h4>
                <p>Get the week's most important stories delivered to your inbox every Sunday.</p>
                <form class="newsletter-form" id="footerNewsletter">
                    <div class="newsletter-input-group">
                        <input type="email" name="email" placeholder="your@email.com" required>
                        <button type="submit">Subscribe</button>
                    </div>
                    <p class="newsletter-note">No spam, unsubscribe at any time.</p>
                    <div class="newsletter-success" id="footerNewsletterSuccess" style="display:none">
                        <i class="fas fa-check-circle"></i> You're subscribed!
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="footer-bottom-inner">
            <p>&copy; <?= date('Y') ?> <?= APP_NAME ?> Magazine. All rights reserved.</p>
            <div class="footer-links">
                <a href="#">Terms</a>
                <a href="#">Privacy</a>
                <a href="#">Cookies</a>
                <a href="<?= APP_URL ?>/admin/">Admin</a>
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="<?= APP_URL ?>/assets/js/main.js"></script>

<!-- Newsletter AJAX -->
<script>
document.querySelectorAll('.newsletter-form').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        var email = form.querySelector('input[type=email]').value;
        var successEl = form.querySelector('.newsletter-success');

        fetch('<?= APP_URL ?>/api/newsletter.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'email=' + encodeURIComponent(email)
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success) {
                form.querySelector('.newsletter-input-group').style.display = 'none';
                if (successEl) successEl.style.display = 'flex';
            }
        })
        .catch(function() {
            if (successEl) { successEl.style.display = 'flex'; }
        });
    });
});
</script>
</body>
</html>
