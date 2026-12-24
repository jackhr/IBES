<?php

declare(strict_types=1);

// Loads core (autoloader, .env, config/config.php, error handling) and this site's data functions.
require dirname(__DIR__) . '/core/bootstrap.php';
require __DIR__ . '/data/icons.php';
require __DIR__ . '/data/vehicles.php';
require __DIR__ . '/data/forms.php';
require __DIR__ . '/data/contact.php';
require __DIR__ . '/data/taxi.php';
require __DIR__ . '/data/orders.php';
require __DIR__ . '/data/analytics.php';
require __DIR__ . '/data/requests.php';
