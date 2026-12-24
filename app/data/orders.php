<?php

declare(strict_types=1);

use Core\Db;

/*
 * Booking requests from before HQ Rentals (order_requests). New bookings are made in HQ; the confirmation page
 * still looks up the old ones by their private key, and the admin dashboard counts them.
 */

/** The order request with this key (its status, total, dates and places), or null. */
function order_by_key(string $key): ?array
{
    if ($key === '' || strlen($key) > 100) {
        return null;
    }
    return Db::one(
        'SELECT `key`, pick_up, drop_off, pick_up_location, drop_off_location, confirmed, sub_total FROM order_requests WHERE `key` = ?',
        [$key]
    );
}

/** "12/5/2026, 10:30:00 AM", as the old page showed a date. */
function order_date(string $dateTime): string
{
    $time = strtotime($dateTime);
    return $time === false ? $dateTime : date('n/j/Y, g:i:s A', $time);
}
