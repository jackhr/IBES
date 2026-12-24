<?php

declare(strict_types=1);

use Core\Config;
use Core\Db;
use Core\Mail;
use Core\View;

/*
 * Taxi requests: the form on /taxi (POST /api/taxi) saves one to taxi_requests and emails it to the office.
 * They are listed in the admin under Taxi requests. The spam checks are in forms.php.
 */

/** Returns null when saved and sent, or an error message for the customer. */
function taxi_request_send(array $data): ?string
{
    $name = form_field($data, 'name', 120);
    $phone = form_field($data, 'phone', 30);
    $email = form_field($data, 'email', 190);
    $pickUp = form_field($data, 'pickUp', 200);
    $dropOff = form_field($data, 'dropOff', 200);
    $message = form_field($data, 'message', 1500);
    $passengers = filter_var($data['passengers'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 30]]);
    $time = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', form_field($data, 'pickUpTime', 40)) ?: null;

    $problems = [];
    if (mb_strlen($name) < 2) {
        $problems[] = 'your name';
    }
    if (!preg_match('/^[0-9+\s().-]{7,30}$/', $phone)) {
        $problems[] = 'a valid phone number';
    }
    if (!Mail::isEmail($email)) {
        $problems[] = 'a valid email address';
    }
    if (mb_strlen($pickUp) < 2 || mb_strlen($dropOff) < 2) {
        $problems[] = 'the pick up and drop off locations';
    }
    if ($passengers === false) {
        $problems[] = 'the number of passengers (1 to 30)';
    }
    if ($time === null) {
        $problems[] = 'the pick up time';
    }
    if ($problems !== []) {
        $last = array_pop($problems);
        return 'Please fill in ' . ($problems === [] ? $last : implode(', ', $problems) . ' and ' . $last) . '.';
    }

    $to = notify_addresses('contact');
    if ($to === []) {
        error_log('Taxi form: CONTACT_EMAIL is not set');
        return 'Unable to send right now. Please try again.';
    }

    Db::exec(
        'INSERT INTO taxi_requests (customer_name, customer_phone, pickup_location, dropoff_location, pickup_time, number_of_passengers, special_requirements, created_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
        [$name, $phone, $pickUp, $dropOff, $time->format('Y-m-d H:i:s'), $passengers, $message === '' ? null : $message, date('Y-m-d H:i:s')]
    );
    $requestId = Db::insertId();

    $site = (string) Config::get('app.name');
    $html = View::render(BASE_PATH . '/app/partials/emails/taxi.php', [
        'site' => $site,
        'requestId' => $requestId,
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'pickUp' => $pickUp,
        'dropOff' => $dropOff,
        'when' => $time->format('F j, Y \a\t g:i A'),
        'passengers' => $passengers,
        'message' => $message,
    ]);
    if (!Mail::send($to, "$site Website Taxi Reservation", $html, replyTo: $email)) {
        // The request is saved and shows in the admin, so the office still sees it.
        error_log('Taxi form: the email for request #' . $requestId . ' could not be sent');
    }
    return null;
}
