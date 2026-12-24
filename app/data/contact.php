<?php

declare(strict_types=1);

use Core\Config;
use Core\Mail;
use Core\View;

/*
 * The contact form (POST /api/contact, sent by public/assets/js/site.js). The spam checks are in forms.php.
 */

/** Returns null when sent, or an error message. */
function contact_send(array $data): ?string
{
    $name = form_field($data, 'name', 120);
    $email = form_field($data, 'email', 190);
    $message = form_field($data, 'message', 4000);
    if (mb_strlen($name) < 2 || mb_strlen($message) < 10 || !Mail::isEmail($email)) {
        return 'Please fill in your name, a valid email address and your message (at least 10 characters).';
    }
    $to = notify_addresses('contact');
    if ($to === []) {
        error_log('Contact form: CONTACT_EMAIL is not set');
        return 'Unable to send right now. Please try again.';
    }
    $site = (string) Config::get('app.name');
    $html = View::render(BASE_PATH . '/app/partials/emails/contact.php', compact('site', 'name', 'email', 'message'));
    return Mail::send($to, "Someone Has Contacted You From $site Website", $html, replyTo: $email)
        ? null
        : 'Unable to send right now. Please try again.';
}
