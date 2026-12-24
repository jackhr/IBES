<?php

declare(strict_types=1);

use Core\Config;
use Core\Db;
use Core\Request;

/*
 * Visitor tracking, as the old site did it: each page view is sent by public/assets/js/site.js (when the <body>
 * has data-track-visit) to POST /api/visitor-events and saved in visitor_sessions / visitor_page_views. The
 * admin dashboard (app/admin/dashboard.php) reads them. Times are stored in UTC, as before.
 * No cookies: the browser keeps a random visitor id in localStorage and a session id in sessionStorage.
 * Off when VISITOR_TRACKING_ENABLED=false in .env.
 */

function visitor_track(Request $request, array $data): void
{
    $text = static function (string $key, int $max) use ($data): string {
        return is_scalar($data[$key] ?? null) ? substr(trim((string) $data[$key]), 0, $max) : '';
    };
    $int = static function (string $key, int $max) use ($data): ?int {
        $value = filter_var($data[$key] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => $max]]);
        return $value === false ? null : $value;
    };
    $uuid = static fn (string $v): string => preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i', $v)
        ? strtolower($v) : uuid4();

    $visitorId = $uuid($text('visitorId', 64));
    $sessionId = $uuid($text('sessionId', 64));
    $path = parse_url($text('path', 255), PHP_URL_PATH);
    $path = substr('/' . ltrim(is_string($path) && $path !== '' ? $path : '/', '/'), 0, 191);
    $fullUrl = $text('fullUrl', 2000);
    $queryString = $text('queryString', 2000);
    $referrer = $text('referrer', 1024);
    $language = substr(str_replace('_', '-', strtolower($text('language', 32))), 0, 16) ?: null;
    $timezone = $text('timezone', 64) ?: null;
    $userAgent = substr(trim((string) ($request->server['HTTP_USER_AGENT'] ?? '')), 0, 4000);
    $ua = user_agent_inspect($userAgent);
    $ip = $request->ip();
    $now = gmdate('Y-m-d H:i:s');

    Db::exec(
        'INSERT INTO visitor_sessions (visitor_id, session_id, first_seen_at, last_seen_at, entry_path, entry_referrer, ip_address,
             user_agent, device_type, is_bot, os_name, browser_name, language, timezone, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE last_seen_at = GREATEST(last_seen_at, VALUES(last_seen_at)), updated_at = VALUES(updated_at)',
        [$visitorId, $sessionId, $now, $now, $path, $referrer ?: null, $ip, $userAgent ?: null, $ua['device'], $ua['bot'] ? 1 : 0,
            $ua['os'], $ua['browser'], $language, $timezone, $now, $now]
    );
    $sessionRow = (int) Db::value('SELECT id FROM visitor_sessions WHERE session_id = ?', [$sessionId]);

    Db::exec(
        'INSERT INTO visitor_page_views (visitor_session_id, visitor_id, visited_at, route_path, full_url, query_string, referrer,
             user_agent, device_type, is_bot, os_name, browser_name, language, timezone, ip_address, viewport_width,
             viewport_height, screen_width, screen_height, event_type, metadata, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
        [$sessionRow ?: null, $visitorId, $now, $path, $fullUrl ?: null, $queryString ?: null, $referrer ?: null, $userAgent ?: null,
            $ua['device'], $ua['bot'] ? 1 : 0, $ua['os'], $ua['browser'], $language, $timezone, $ip,
            $int('viewportWidth', 10000), $int('viewportHeight', 10000), $int('screenWidth', 20000), $int('screenHeight', 20000),
            'page_view', json_encode(['source' => 'client_web', 'query_length' => strlen($queryString)]), $now, $now]
    );
}

/** Device type, bot flag, OS and browser from a User-Agent string (the old site's rules). */
function user_agent_inspect(string $userAgent): array
{
    if ($userAgent === '') {
        return ['device' => 'other', 'bot' => false, 'os' => null, 'browser' => null];
    }
    $bot = preg_match('/bot|crawl|spider|slurp|bingpreview|headless|phantom|crawler|facebookexternalhit|preview/i', $userAgent) === 1;
    $device = match (true) {
        $bot => 'bot',
        preg_match('/ipad|tablet|playbook|silk|kindle|nexus 7|nexus 9|nexus 10|sm-t/i', $userAgent) === 1 => 'tablet',
        preg_match('/mobi|iphone|ipod|android.+mobile|windows phone|blackberry|phone/i', $userAgent) === 1 => 'mobile',
        preg_match('/macintosh|windows nt|linux x86_64|x11/i', $userAgent) === 1 => 'desktop',
        default => 'other',
    };
    $first = static function (array $map) use ($userAgent): ?string {
        foreach ($map as $pattern => $name) {
            if (preg_match($pattern, $userAgent) === 1) {
                return $name;
            }
        }
        return null;
    };
    return [
        'device' => $device,
        'bot' => $bot,
        'os' => $first(['/windows nt/i' => 'Windows', '/iphone|ipad|ipod/i' => 'iOS', '/android/i' => 'Android',
            '/mac os x|macintosh/i' => 'macOS', '/linux/i' => 'Linux', '/cros/i' => 'Chrome OS']),
        'browser' => $first(['/edg\//i' => 'Edge', '/opr\//i' => 'Opera', '/chrome\//i' => 'Chrome', '/safari\//i' => 'Safari',
            '/firefox\//i' => 'Firefox', '/msie|trident/i' => 'Internet Explorer']),
    ];
}

function uuid4(): string
{
    $bytes = random_bytes(16);
    $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
    $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
}

function visitor_tracking_enabled(): bool
{
    return (bool) Config::get('analytics.track_visitors', true);
}
