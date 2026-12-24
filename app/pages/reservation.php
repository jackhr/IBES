<?php
$page = 'reservation';
$path = '/reservation';
$title = 'Book Car Rental in Antigua | Ibes Car Rental Reservation';
$description = 'Reserve your Antigua rental vehicle with Ibes Car Rental and get clear rates, add-ons, and dependable service.';
$styles = ['reservation'];
include __DIR__ . '/../partials/header.php';
?>
<section class="general-header">
    <h1>Reservation</h1>
</section>

<section id="reservation-steps">
    <div class="inner">
        <!-- The HQ Rentals booking widget. Its hosts are allowed in config/config.php (csp). -->
        <div
            class="hq-rental-software-integration"
            data-integrator_link="https://ibes-car-rental-and-taxi-service.hqrentals.app/public/car-rental/integrations"
            data-brand="l8ivujtj-69ui-2yks-znlo-jubptz7rrmul"
            data-snippet="reservations"
            data-skip_language=""
            data-rate_type_uuid=""
            data-referral=""
            data-enable_auto_language_update=""
        ></div>
        <script src="https://ibes-car-rental-and-taxi-service.hqrentals.app/public/car-rental/integrations/assets/integrator"></script>
    </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
