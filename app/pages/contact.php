<?php
$page = 'contact';
$path = '/contact';
$title = 'Contact Ibes Car Rental | Antigua Booking and Support';
$description = 'Contact Ibes Car Rental for reservations, taxi requests, and rental support in Antigua. We respond quickly to inquiries.';
$styles = ['contact'];
$scripts = captcha_script();
include __DIR__ . '/../partials/header.php';
?>
<section class="general-header">
    <h1>Contact Ibes</h1>
</section>

<section id="contact-card-section">
    <div class="inner">
        <h2><?= e($company) ?></h2>

        <div class="contact-brief-info">
            <span>Ibes Car Rental</span>
            <span>Coolidge</span>
            <span>St. George, Antigua</span>
        </div>

        <div>
            <div class="contact-link">
                <span>Phone:</span><a href="tel:+12687732900">+1 (268) 773-2900</a>
            </div>
            <div class="contact-link">
                <span>Email:</span><a href="mailto:irwinphilo390@gmail.com">irwinphilo390@gmail.com</a>
            </div>
        </div>

        <div class="contact-brief-info">
            <span>Service Hours</span>
            <span>Monday to Sunday</span>
            <span>8:00 am to 8:00 pm</span>
        </div>
    </div>
</section>

<section id="contact-form-section">
    <div class="inner">
        <h2>SEND US AN EMAIL</h2>
        <form data-form="contact" data-sending="SENDING...">
            <div class="left">
                <div class="input-container">
                    <label for="contact-message">Your Message</label>
                    <textarea id="contact-message" name="message" cols="30" rows="10" placeholder="Enter your message..." required></textarea>
                </div>
            </div>
            <div class="right">
                <div class="input-container">
                    <label for="contact-name">Name *</label>
                    <input id="contact-name" name="name" type="text" placeholder="Enter your name" required>
                </div>
                <div class="input-container">
                    <label for="contact-email">Email *</label>
                    <input id="contact-email" name="email" type="email" placeholder="email@domain.com" required>
                </div>
<?php include __DIR__ . '/../partials/captcha.php'; ?>
                <input name="h826r2whj4fi_cjz8jxs2zuwahhhk6" type="text" autocomplete="off" tabindex="-1" class="hp-field">
                <button type="submit"<?= captcha_enabled() ? ' disabled' : '' ?>>SUBMIT</button>
            </div>
        </form>
    </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
