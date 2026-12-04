<?php
/** Home page. @var list<array<string, mixed>> $vehicles (from app/routes.php) */
$page = 'index';
$path = '/';
$title = 'Ibes Car Rental | Affordable Antigua Car Rental and Taxi Services';
$description = 'Book reliable car rentals and private taxi transfers in Antigua with responsive local support from Ibes Car Rental.';
$styles = ['home'];

$features = [
    ['medal', 'Quality Vehicles', "Each day, we prioritize our clients' well-being above all else. Ensuring safety, cleanliness, and reliability remains our foremost commitment. Our fleet undergoes rigorous maintenance, meeting the highest safety benchmarks for your peace of mind."],
    ['car-side', 'Driving In Antigua', 'Welcome to our enchanting island nation! Our aim is to enrich your journey as you explore and uncover the beauty of Antigua. As a unique characteristic, we drive on the left, adhering to international driving norms and regulations to ensure a seamless and safe experience for all travelers.'],
    ['thumbs-up', 'Outstanding Service', "At Ibes Car Rental, we're dedicated to delivering a service experience that surpasses expectations. Our approach is rooted in honesty, professionalism, and a warm, friendly demeanor towards all our clients. We prioritize your user experience, understanding that the most powerful endorsement comes from satisfied customers sharing their positive experiences through word-of-mouth."],
    ['compass', 'Add-On Options', "We strive to enhance your journey by offering complimentary child safety seats and GPS turn-by-turn navigation whenever possible. If you're interested, simply inform us during the booking process. Additionally, maps of Antigua are readily available in every vehicle for your convenience. It's worth noting that according to the law, child seats are recommended for children under the age of four."],
    ['headset', '24 Hour Support', 'In our ongoing commitment to exceptional service, we offer round-the-clock support to assist you whenever necessary. While roads and signage might not always be the most straightforward, our intimate knowledge of Antigua ensures that we can promptly reach all our customers in times of need.'],
    ['credit-card', 'Payment', "We gladly accept major credit cards, including Visa, MasterCard, and American Express.\n\nFor discounted rates, simply book for two or more days."],
];
$locations = ['Airport', 'Your Hotel'];

// "sedan" → "Sedan", "compact_suv" → "Compact Suv" (as the old site showed the type).
$typeLabel = static fn (string $type): string => ucwords(trim(str_replace(['_', '-'], ' ', $type)));

include __DIR__ . '/../partials/header.php';
?>
<section id="intro-section">
    <div class="inner">
        <img src="<?= e(asset('img/logo.avif')) ?>" alt="Website logo">

        <form>
            <h2>PICK UP</h2>
            <div class="custom-select pick-up form-input ">
                <?= icon('location-pin') ?><span>Choose Location</span><?= icon('chevron-down') ?>
                <div class="custom-select-options">
                    <span class="selected">Choose Location</span>
<?php foreach ($locations as $location) { ?>
                    <span><?= e($location) ?></span>
<?php } ?>
                </div>
            </div>

            <div class="checkbox-container">
                <input id="return-to-same-location" type="checkbox" class="hidden-checkbox" hidden readonly checked>
                <div class="custom-checkbox"></div>
                <label class="custom-checkbox-label" for="return-to-same-location">Return to the same location</label>
            </div>

            <div>
                <input type="text" id="pick-up-flatpickr" class="flatpickr-input" placeholder="Pickup Date">
            </div>

            <h2>RETURN</h2>
            <div class="custom-select return form-input is-hidden">
                <?= icon('location-pin') ?><span>Choose Location</span><?= icon('chevron-down') ?>
                <div class="custom-select-options">
                    <span class="selected">Choose Location</span>
<?php foreach ($locations as $location) { ?>
                    <span><?= e($location) ?></span>
<?php } ?>
                </div>
            </div>
            <div>
                <input type="text" id="return-flatpickr" class="flatpickr-input" placeholder="Return Date">
            </div>

            <button type="submit">
                <span>Find a Vehicle</span><?= icon('arrow-right-long') ?>
            </button>
        </form>
    </div>
</section>

<section id="feature-section">
    <div class="inner">
        <h1>Antigua Car Rental Services</h1>
        <div id="features">
<?php foreach ($features as [$featureIcon, $featureTitle, $copy]) { ?>
            <div class="feature-container">
                <div class="feature-icon"><?= icon($featureIcon, 'feature-icon-fa') ?></div>
                <div class="feature-info">
                    <h2><?= e($featureTitle) ?></h2>
                    <p><?= e($copy) ?></p>
                </div>
            </div>
<?php } ?>
        </div>
    </div>
</section>

<section id="landing-cars-section">
    <div class="mobile-paralax"></div>
    <div class="inner">
        <div id="cars">
<?php foreach ($vehicles as $vehicle) { ?>
            <a class="car-container" href="/reservation">
                <div class="overlay">
                    <div></div>
                </div>
                <div class="top">
                    <div class="left">
                        <h2><?= e($vehicle['name']) ?></h2>
                        <h3><?= e($typeLabel((string) $vehicle['type']) . ' - USD$' . $vehicle['insurance'] . '/day Insurance') ?></h3>
                        <div>
                            <span>FROM</span>
                            <span>USD$<?= e($vehicle['base_price_USD']) ?><span class="price-slash">/</span></span>
                            <span>DAY</span>
                        </div>
                    </div>
                    <div class="right">
                        <div><?= icon('user-group') ?><span><?= e($vehicle['people']) ?> Seats</span></div>
                        <div><?= icon('suitcase-rolling') ?><span><?= e($vehicle['bags'] ?? 0) ?> Bags</span></div>
                        <div><?= icon('door-open') ?><span><?= e($vehicle['doors']) ?> Doors</span></div>
<?php if ($vehicle['4wd']) { ?>
                        <div><?= icon('mountain') ?><span>4WD</span></div>
<?php } ?>
<?php if ($vehicle['ac']) { ?>
                        <div><?= icon('snowflake') ?><span>A/C</span></div>
<?php } ?>
                    </div>
                </div>
                <div class="bottom">
                    <img loading="lazy" src="<?= e(vehicle_image_url($vehicle)) ?>" alt="<?= e($vehicle['name']) ?> thumbnail">
                </div>
            </a>
<?php } ?>
        </div>
        <a href="/reservation">BOOK NOW</a>
    </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
