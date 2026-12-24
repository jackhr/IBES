<?php

/*
 * Old URL => new URL. Each is a permanent (301) redirect; any query string is kept.
 * /about/ → /about (trailing slashes) is handled by core; redirects that need a lookup are in app/routes.php.
 */

return [
    '/index.php' => '/',
    '/home' => '/',
    '/book-now' => '/reservation',
    '/reservation.php' => '/reservation',
    '/taxi.php' => '/taxi',
    '/about.php' => '/about',
    '/contact.php' => '/contact',
    '/confirmation.php' => '/confirmation',
    '/faq.php' => '/faq',
];
