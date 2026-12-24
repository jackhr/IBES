<?php

declare(strict_types=1);

use Core\Config;
use Core\Db;
use Core\Mail;
use Core\Request;

/*
 * What the public forms (contact, taxi) share: the spam checks (hidden field, rate limit, hCaptcha) and who
 * gets the emails.
 */

const FORM_HONEYPOT = 'h826r2whj4fi_cjz8jxs2zuwahhhk6';

/** Addresses from config notify.<which> (comma-separated in .env). @return list<string> */
function notify_addresses(string $which): array
{
    $list = array_map('trim', explode(',', (string) Config::get('notify.' . $which, '')));
    return array_values(array_filter($list, [Mail::class, 'isEmail']));
}

/** A trimmed text field from a JSON body, cut to $max characters ('' when missing or not text). */
function form_field(array $data, string $key, int $max): string
{
    return is_scalar($data[$key] ?? null) ? mb_substr(trim((string) $data[$key]), 0, $max) : '';
}

/**
 * The spam checks every public form runs before anything else. Returns null when the submission may go on,
 * or [message, HTTP status] when it is refused.
 * @return array{0: string, 1: int}|null
 */
function form_guard(Request $request, array $data, string $scope): ?array
{
    if (($data[FORM_HONEYPOT] ?? null) !== '') {
        return ['error', 400];
    }
    if (!rate_limit_allow($scope, $request->ip(), (int) Config::get('forms.max_per_window', 15), (int) Config::get('forms.window_seconds', 900))) {
        return ['Too many requests. Please try again later.', 429];
    }
    if (captcha_enabled() && !captcha_verify(form_field($data, 'captchaToken', 4096), $request->ip())) {
        return ['Captcha verification failed. Please try again.', 403];
    }
    return null;
}

/**
 * Counts one attempt for this scope and IP in form_attempts; false when the IP has already made $max within
 * the last $windowSeconds. Old rows are cleared as it goes.
 */
function rate_limit_allow(string $scope, string $ip, int $max, int $windowSeconds): bool
{
    $since = date('Y-m-d H:i:s', time() - $windowSeconds);
    $count = (int) Db::value('SELECT COUNT(*) FROM form_attempts WHERE scope = ? AND ip = ? AND attempted_at > ?', [$scope, $ip, $since]);
    if ($count >= max(1, $max)) {
        return false;
    }
    Db::exec('INSERT INTO form_attempts (scope, ip, attempted_at) VALUES (?, ?, ?)', [$scope, $ip, date('Y-m-d H:i:s')]);
    if (random_int(1, 50) === 1) {
        Db::exec('DELETE FROM form_attempts WHERE attempted_at < ?', [date('Y-m-d H:i:s', time() - 86400)]);
    }
    return true;
}

// ---------------------------------------------------------------------------------------------------------
// hCaptcha (https://www.hcaptcha.com). On when HCAPTCHA_SITE_KEY and HCAPTCHA_SECRET_KEY are both set.

function captcha_enabled(): bool
{
    return Config::get('captcha.site_key', '') !== '' && Config::get('captcha.secret_key', '') !== '';
}

/** The hCaptcha script, for pages with a form (empty when the captcha is off). @return list<string> */
function captcha_script(): array
{
    return captcha_enabled() ? ['https://js.hcaptcha.com/1/api.js'] : [];
}

/** Asks hCaptcha whether the token from the widget is good. Fails closed when hCaptcha cannot be reached. */
function captcha_verify(string $token, string $ip): bool
{
    if ($token === '') {
        return false;
    }
    $body = http_build_query([
        'secret' => (string) Config::get('captcha.secret_key'),
        'response' => $token,
        'remoteip' => $ip,
        'sitekey' => (string) Config::get('captcha.site_key'),
    ]);
    // curl, not file_get_contents(): the server has allow_url_fopen off (the old site turned it on in its own
    // php.ini), and with it off every check failed closed, so no form could be sent.
    $curl = curl_init('https://api.hcaptcha.com/siteverify');
    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $body,
        CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 8,
    ]);
    $response = curl_exec($curl);
    $error = curl_error($curl);
    if (!is_string($response)) {
        error_log('hCaptcha: siteverify could not be reached (' . $error . ')');
        return false;
    }
    $result = json_decode($response, true);
    return is_array($result) && ($result['success'] ?? false) === true;
}
