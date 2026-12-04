<?php $company = (string) Core\Config::get('app.name'); ?>
</main>
<footer>
    <section id="contact-banner"></section>
    <div class="inner">
        <div>
            <div class="footer-nav">
                <h6>Navigation</h6>
                <ul>
                    <li><a href="/">Home</a></li>
                    <li><a href="/reservation">Book Now</a></li>
                    <li><a href="/taxi">Taxi</a></li>
                    <li class="confirmation-link"><a href="/confirmation">Your Reservation</a></li>
                    <li><a href="/about">About</a></li>
                    <li><a href="/faq">FAQ</a></li>
                    <li><a href="/contact">Contact</a></li>
                </ul>
            </div>
            <div class="footer-logo">
                <div>
                    <img src="<?= e(asset('img/logo.avif')) ?>" alt="Website logo" loading="lazy">
                </div>
            </div>
            <div class="footer-contact">
                <h6>Contact</h6>
                <div class="contact-link">
                    <span>Phone:</span>
                    <a href="tel:+12687732900">+1 (268) 773-2900</a>
                </div>
                <div class="contact-link">
                    <span>Email:</span>
                    <a href="mailto:irwinphilo390@gmail.com">irwinphilo390@gmail.com</a>
                </div>
            </div>
        </div>
        <div id="copyright">© <?= e(date('Y')) ?> <?= e($company) ?> | US$ to EC$ Exchange at 2.7 | For discounted rate, enter 3 days or more.</div>
    </div>
</footer>
</body>
</html>
