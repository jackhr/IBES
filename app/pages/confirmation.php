<?php
/**
 * Order confirmation: /confirmation?key=<key> shows a booking request made before HQ Rentals; without a key,
 * a form to enter one. @var string|null $key @var array|null $order from order_by_key() (app/routes.php)
 */
$page = 'confirmation';
$path = '/confirmation';
$title = 'Reservation Confirmation | Ibes Car Rental';
$description = 'Review your request status and confirmation details from Ibes Car Rental.';
$styles = ['confirmation', 'reservation'];
include __DIR__ . '/../partials/header.php';
?>
<section class="general-header">
    <h1>Order Confirmation</h1>
</section>
<?php if ($key !== null && $key !== '') { ?>

<section id="confirmation-section">
    <div class="inner">
        <h2><?= $order === null ? 'Confirmation Key Not Found' : 'Thank you! Your order has been requested.' ?></h2>
        <div class="reservation-flow-container">
            <div class="left">
                <div id="reservation-summary">
                    <h5>Reservation Summary</h5>
                    <h6><?= $order === null ? 'We could not find a reservation for that confirmation key.' : 'Your confirmation details were received successfully.' ?></h6>
                    <div class="summary car">
                        <img src="<?= e(asset('img/logo.avif')) ?>" alt="Ibes logo">
                    </div>
                    <div class="summary rate">
                        <h6>Order Key</h6>
                        <div>
                            <span>Confirmation</span>
                            <span><?= e($key) ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="right">
                <div class="order-header">
                    <span>Order Key:</span>
                    <span><?= e($key) ?></span>
                </div>
                <h6>Summary</h6>
                <div id="order-summary">
<?php if ($order !== null) { ?>
                    <div class="order-summary-item">
                        <div>
                            <h6>Status</h6>
                            <p><?= $order['confirmed'] ? 'Confirmed' : 'Requested' ?></p>
                        </div>
                        <div>
                            <h6>Total</h6>
                            <p>USD$<?= e($order['sub_total']) ?></p>
                        </div>
                    </div>
                    <div class="order-summary-item">
                        <div>
                            <h6>Pickup</h6>
                            <p><?= e($order['pick_up_location'] . ' - ' . order_date((string) $order['pick_up'])) ?></p>
                        </div>
                        <div>
                            <h6>Dropoff</h6>
                            <p><?= e($order['drop_off_location'] . ' - ' . order_date((string) $order['drop_off'])) ?></p>
                        </div>
                    </div>
<?php } else { ?>
                    <div class="order-summary-item">
                        <div>
                            <h6>Status</h6>
                            <p>Not Found</p>
                        </div>
                        <div>
                            <h6>Next Step</h6>
                            <p>Check your confirmation key and try again.</p>
                        </div>
                    </div>
<?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php } else { ?>

<section id="key-submit-section">
    <div class="inner">
        <h2>Need to review your request? <span>Enter your confirmation key below.</span></h2>
        <form id="confirmation-key-form" method="get" action="/confirmation">
            <div class="input-container">
                <label for="confirmation-key">Confirmation Key</label>
                <input id="confirmation-key" name="key" type="text" placeholder="Enter your key" required>
            </div>
            <button type="submit">SUBMIT</button>
        </form>
    </div>
</section>
<?php } ?>

<?php include __DIR__ . '/../partials/footer.php'; ?>
