<?php
$page = 'taxi';
$path = '/taxi';
$title = 'Taxi Reservation in Antigua | Ibes Car Rental Transfers';
$description = 'Request airport pickups, cruise transfers, and private taxi rides across Antigua with Ibes Car Rental.';
$styles = ['taxi'];
$scripts = captcha_script();
$cards = [
    'Cruise Ship Pickup' => ['Pickup from cruise', 'Quick and easy ride', 'US$100 per person / 4-hour island tour'],
    'Island Tour Package' => ['US$100 per person', '4-hour island tour', 'Comfortable ride'],
    'VIP Service' => ['Personalized requests', 'Tailored experience', 'Contact for details'],
    'Private Airport Transfer' => ['Transfer to/from airport', 'Additional US$10 regulation fee', 'Reliable taxi service'],
];
include __DIR__ . '/../partials/header.php';
?>
<section class="general-header">
    <h1>Taxi Reservation</h1>
</section>

<section id="taxi-info-section">
    <div class="inner">
        <h2>Transportation Tailored for You</h2>
        <div id="taxi-info-card-container">
<?php foreach ($cards as $cardTitle => $details) { ?>
            <div class="taxi-info-card">
                <h3><?= e($cardTitle) ?></h3>
                <div>
<?php foreach ($details as $detail) { ?>
                    <span><?= e($detail) ?></span>
<?php } ?>
                </div>
            </div>
<?php } ?>
        </div>
        <p class="taxi-reply-note">Send us your request details and we will reply within 24 hours</p>
    </div>
</section>

<section id="contact-form-section">
    <div class="inner">
        <h2>Reserve Your Taxi</h2>
        <form data-form="taxi" data-sending="SUBMITTING...">
            <div class="left">
                <div class="mutiple-input-container">
                    <div class="input-container">
                        <label for="contact-pick-up">Pick Up Location<sup>*</sup></label>
                        <input class="form-input" id="contact-pick-up" name="pickUp" type="text" placeholder="Pick up location" required>
                    </div>
                    <div class="input-container">
                        <label for="contact-drop-off">Drop Off Location<sup>*</sup></label>
                        <input class="form-input" id="contact-drop-off" name="dropOff" type="text" placeholder="Drop off location" required>
                    </div>
                </div>
                <div class="mutiple-input-container">
                    <div class="input-container">
                        <label for="contact-pick-up-time">Pick Up Time<sup>*</sup></label>
                        <input class="form-input" id="contact-pick-up-time" name="pickUpTime" type="text" placeholder="Pick up time" required data-datepicker>
                    </div>
                    <div class="input-container">
                        <label for="contact-passengers">Number of Passengers<sup>*</sup></label>
                        <input class="form-input" id="contact-passengers" name="passengers" type="number" min="1" placeholder="5 People" required>
                    </div>
                </div>
                <div class="mutiple-input-container">
                    <div class="input-container">
                        <label for="contact-phone">Phone <sup>*</sup></label>
                        <input class="form-input" id="contact-phone" name="phone" type="tel" placeholder="+1 (234) 565-4321" required>
                    </div>
                    <div class="input-container">
                        <label for="contact-email">Email <sup>*</sup></label>
                        <input class="form-input" id="contact-email" name="email" type="email" placeholder="my_name@email.com" required>
                    </div>
                </div>
                <div class="input-container name-container">
                    <label for="contact-name">Name <sup>*</sup></label>
                    <input class="form-input" id="contact-name" name="name" type="text" placeholder="Enter your name" required>
                </div>
                <div class="input-container taxi-message">
                    <label for="contact-message-mobile">Special Requirements</label>
                    <textarea id="contact-message-mobile" name="message" cols="30" rows="10" placeholder="Enter any extra details..." data-mirror="#contact-message-desktop"></textarea>
                </div>
            </div>
            <div class="right">
                <div class="input-container taxi-message">
                    <label for="contact-message-desktop">Special Requirements</label>
                    <textarea id="contact-message-desktop" name="message" cols="30" rows="10" placeholder="Enter any extra details..." data-mirror="#contact-message-mobile"></textarea>
                </div>
            </div>
            <div class="taxi-form-actions">
                <div class="taxi-captcha">
<?php include __DIR__ . '/../partials/captcha.php'; ?>
                </div>
                <input name="h826r2whj4fi_cjz8jxs2zuwahhhk6" type="text" autocomplete="off" tabindex="-1" class="hp-field">
                <button type="submit"<?= captcha_enabled() ? ' disabled' : '' ?>>SUBMIT RESERVATION</button>
            </div>
        </form>
    </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
