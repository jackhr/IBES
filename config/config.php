<?php

declare(strict_types=1);

use Core\Env;

/*
 * Site settings. Values that differ per server (or are secret) come from .env; see .env.example.
 * This file is committed: never put a password or key here.
 */

$env = Env::get('APP_ENV', 'production');
if (!in_array($env, ['production', 'staging', 'local'], true)) {
    throw new RuntimeException('APP_ENV must be production, staging or local');
}

return [
    'app' => [
        'name' => 'Ibes Car Rental',                 // shown in the admin, emails and page text
        'env' => $env,
        'url' => rtrim((string) Env::get('APP_URL', ''), '/'),
        'timezone' => 'America/Antigua',
    ],

    'db' => [
        'host' => Env::get('DB_HOST', 'localhost'),
        'port' => (int) Env::get('DB_PORT', '3306'),
        'name' => Env::get('DB_NAME', ''),
        'user' => Env::get('DB_USER', ''),
        'password' => Env::get('DB_PASSWORD', ''),
    ],

    // Outgoing email (Core\Mail). Outside production every message goes to MAIL_REDIRECT_TO, or only to the log.
    'mail' => [
        'driver' => Env::get('MAIL_DRIVER', 'log'),  // brevo, mail or log
        'from' => Env::get('MAIL_FROM', ''),
        'from_name' => Env::get('MAIL_FROM_NAME', ''),
        'redirect_to' => Env::get('MAIL_REDIRECT_TO', ''),
        'brevo_key' => Env::get('BREVO_API_KEY', ''),
    ],

    'session' => [
        'name' => 'ibes_session',                    // the admin's login
        'idle_seconds' => 8 * 3600,
    ],

    // Who gets contact-form messages and taxi requests (comma-separated addresses). Bookings go through HQ Rentals.
    'notify' => [
        'contact' => Env::get('CONTACT_EMAIL', ''),
    ],

    // Spam protection on the contact and taxi forms (app/data/forms.php): hCaptcha is on when both keys are set,
    // and each visitor (IP) may send at most max_per_window forms in window_seconds.
    'captcha' => [
        'site_key' => Env::get('HCAPTCHA_SITE_KEY', ''),
        'secret_key' => Env::get('HCAPTCHA_SECRET_KEY', ''),
    ],
    'forms' => [
        'max_per_window' => (int) Env::get('FORM_RATE_LIMIT_MAX', '15'),
        'window_seconds' => (int) Env::get('FORM_RATE_LIMIT_WINDOW', '900'),
    ],

    // Visitor tracking for the admin dashboard (app/data/analytics.php).
    'analytics' => [
        'track_visitors' => filter_var(Env::get('VISITOR_TRACKING_ENABLED', 'true'), FILTER_VALIDATE_BOOL),
    ],

    // Outside hosts the browser may use (Core\Response): the HQ Rentals booking widget on /reservation (its
    // script, and the booking steps in a frame) and hCaptcha on the contact and taxi forms.
    'csp' => [
        'script-src' => ['https://ibes-car-rental-and-taxi-service.hqrentals.app', 'https://d352gpv2ubbopv.cloudfront.net',
            'https://hcaptcha.com', 'https://*.hcaptcha.com'],
        'style-src' => ['https://hcaptcha.com', 'https://*.hcaptcha.com'],
        'connect-src' => ['https://ibes-car-rental-and-taxi-service.hqrentals.app', 'https://hcaptcha.com', 'https://*.hcaptcha.com'],
        'frame-src' => ['https://ibes-car-rental-and-taxi-service.hqrentals.app', 'https://hcaptcha.com', 'https://*.hcaptcha.com'],
    ],

    // Vehicle photos uploaded in the admin: public/uploads/vehicles/<width>/<file>.
    // Saved as AVIF (falls back to WebP/JPEG if the server cannot write it); the original is kept as JPEG.
    'vehicle_photos' => ['widths' => [700], 'max_bytes' => 15 * 1024 * 1024, 'format' => 'avif'],
];
