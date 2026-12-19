</main>

<!-- CONTACT SECTION -->
<section class="section contact-section">

    <div class="section-head reveal">
        <div class="eyebrow">Get in touch</div>
        <h2>We'd love to hear from you.</h2>
        <p class="muted">Have a question or planning a visit? Let's connect.</p>
    </div>

    <div class="contact-grid">

        <div class="contact-card reveal">
            <div class="contact-icon">⌖</div>
            <h3>Visit Us</h3>
            <p>Chennai, Tamil Nadu</p>
        </div>

        <div class="contact-card reveal">
            <div class="contact-icon">☎</div>
            <h3>Call Us</h3>
            <p>Contact details coming soon</p>
        </div>

        <div class="contact-card reveal">
            <div class="contact-icon">✉</div>
            <h3>Email Us</h3>
            <p>Contact details coming soon</p>
        </div>

    </div>

</section>

<!-- FOOTER -->
<footer class="footer">

    <div class="footer-main">

        <div class="footer-about">
            <a class="brand footer-brand" href="index.php">
                <span class="brand-mark">B</span>
                <span>BARATH'S <small>CAFE & KITCHEN</small></span>
            </a>

            <p>Good food. Great moments. Made with care.</p>
        </div>

        <div class="footer-links">
            <h3>Explore</h3>
            <a href="index.php">Home</a>
            <a href="menu.php">Our Menu</a>
            <a href="reserve.php">Reservations</a>
            <a href="../admin-portal/login.php">Admin Portal</a>
        </div>

        <div class="footer-links">
            <h3>Quick Links</h3>
            <a href="login.php">Customer Login</a>
            <a href="register.php">Create Account</a>
            <a href="reserve.php">Book a Table</a>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© <?= date('Y') ?> Barath's Cafe. All rights reserved.</p>
        <span>Made with care ♡</span>
    </div>

</footer>
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('input[type="password"]').forEach(function(input) {

        const wrapper = document.createElement('div');
        wrapper.className = 'password-wrapper';

        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'password-toggle';
        button.innerHTML = '👁';
        button.setAttribute('aria-label', 'Show password');

        wrapper.appendChild(button);

        button.addEventListener('click', function() {

            if (input.type === 'password') {
                input.type = 'text';
                button.innerHTML = '🙈';
                button.setAttribute('aria-label', 'Hide password');
            } else {
                input.type = 'password';
                button.innerHTML = '👁';
                button.setAttribute('aria-label', 'Show password');
            }

        });

    });

});
</script>
<script src="assets/js/app.js"></script>
</body>
</html>