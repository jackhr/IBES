<?php

declare(strict_types=1);

use Core\Db;
use Core\Request;
use Core\Response;

/*
 * The dashboard: website visitors (from app/data/analytics.php), taxi requests and the booking requests left from
 * before HQ Rentals. Visits are stored in UTC; here they are counted by Antigua day (UTC-4, no daylight saving).
 * Bots (search engines, link previews) are left out of the counts unless a filter asks for them.
 *
 *   /admin/dashboard?range=7d|30d|90d     cards, chart and one row per day
 *   /admin/dashboard/day/{Y-m-d}          the sessions (visits) on one day, with filters
 *   /admin/dashboard/session/{id}         the pages one session looked at
 */

const DASHBOARD_RANGES = ['7d' => 7, '30d' => 30, '90d' => 90];
const DASHBOARD_OFFSET = '-04:00';   // Antigua; MySQL converts UTC times with CONVERT_TZ('+00:00', this)

/** SQL for the Antigua date of a UTC column. */
function dashboard_day_sql(string $column): string
{
    return "DATE(CONVERT_TZ($column, '+00:00', '" . DASHBOARD_OFFSET . "'))";
}

/** [start, end) in UTC for Antigua days $from..$to (Y-m-d, inclusive). @return array{0: string, 1: string} */
function dashboard_utc_window(string $from, string $to): array
{
    $tz = new DateTimeZone(DASHBOARD_OFFSET);
    $utc = new DateTimeZone('UTC');
    $start = (new DateTimeImmutable($from . ' 00:00:00', $tz))->setTimezone($utc);
    $end = (new DateTimeImmutable($to . ' 00:00:00', $tz))->modify('+1 day')->setTimezone($utc);
    return [$start->format('Y-m-d H:i:s'), $end->format('Y-m-d H:i:s')];
}

function dashboard_today(): string
{
    return (new DateTimeImmutable('now', new DateTimeZone(DASHBOARD_OFFSET)))->format('Y-m-d');
}

/** % change from $before to $now (null when there is nothing to compare with). */
function dashboard_change(float $now, float $before): ?float
{
    return $before > 0 ? round(($now - $before) / $before * 100, 1) : null;
}

/**
 * One row per Antigua day from $from to $to: unique visitors, mobile and desktop visitors, page views (bots left
 * out) and taxi requests.
 * @return array<string, array{date: string, visitors: int, mobile: int, desktop: int, views: int, taxi: int}>
 */
function dashboard_days(string $from, string $to): array
{
    $rows = [];
    for ($d = new DateTimeImmutable($from); $d->format('Y-m-d') <= $to; $d = $d->modify('+1 day')) {
        $date = $d->format('Y-m-d');
        $rows[$date] = ['date' => $date, 'visitors' => 0, 'mobile' => 0, 'desktop' => 0, 'views' => 0, 'taxi' => 0];
    }
    [$start, $end] = dashboard_utc_window($from, $to);
    $day = dashboard_day_sql('visited_at');
    foreach (Db::all(
        "SELECT $day AS d, COUNT(*) AS views, COUNT(DISTINCT visitor_id) AS visitors,
                COUNT(DISTINCT CASE WHEN device_type = 'mobile' THEN visitor_id END) AS mobile,
                COUNT(DISTINCT CASE WHEN device_type = 'desktop' THEN visitor_id END) AS desktop
           FROM visitor_page_views WHERE visited_at >= ? AND visited_at < ? AND is_bot = 0 GROUP BY d",
        [$start, $end]
    ) as $r) {
        if (isset($rows[$r['d']])) {
            $rows[$r['d']] = ['date' => $r['d'], 'visitors' => (int) $r['visitors'], 'mobile' => (int) $r['mobile'],
                'desktop' => (int) $r['desktop'], 'views' => (int) $r['views'], 'taxi' => 0];
        }
    }
    // Taxi requests are stored in the server's time (Antigua), as the old site did.
    foreach (Db::all(
        'SELECT DATE(created_at) AS d, COUNT(*) AS n FROM taxi_requests WHERE created_at >= ? AND created_at < ? GROUP BY d',
        [$from . ' 00:00:00', (new DateTimeImmutable($to))->modify('+1 day')->format('Y-m-d') . ' 00:00:00']
    ) as $r) {
        if (isset($rows[$r['d']])) {
            $rows[$r['d']]['taxi'] = (int) $r['n'];
        }
    }
    return $rows;
}

/** Totals over a period: distinct visitors across the whole period (not the sum of the days). */
function dashboard_totals(string $from, string $to): array
{
    [$start, $end] = dashboard_utc_window($from, $to);
    $v = Db::one(
        "SELECT COUNT(*) AS views, COUNT(DISTINCT visitor_id) AS visitors,
                COUNT(DISTINCT CASE WHEN device_type = 'mobile' THEN visitor_id END) AS mobile
           FROM visitor_page_views WHERE visited_at >= ? AND visited_at < ? AND is_bot = 0",
        [$start, $end]
    ) ?? [];
    $taxi = (int) Db::value(
        'SELECT COUNT(*) FROM taxi_requests WHERE created_at >= ? AND created_at < ?',
        [$from . ' 00:00:00', (new DateTimeImmutable($to))->modify('+1 day')->format('Y-m-d') . ' 00:00:00']
    );
    return ['visitors' => (int) ($v['visitors'] ?? 0), 'views' => (int) ($v['views'] ?? 0),
        'mobile' => (int) ($v['mobile'] ?? 0), 'taxi' => $taxi];
}

function admin_dashboard(Request $request): Response
{
    $range = isset(DASHBOARD_RANGES[$request->query('range')]) ? $request->query('range') : '30d';
    $days = DASHBOARD_RANGES[$range];
    $to = dashboard_today();
    $from = (new DateTimeImmutable($to))->modify('-' . ($days - 1) . ' days')->format('Y-m-d');
    $prevTo = (new DateTimeImmutable($from))->modify('-1 day')->format('Y-m-d');
    $prevFrom = (new DateTimeImmutable($prevTo))->modify('-' . ($days - 1) . ' days')->format('Y-m-d');

    $now = dashboard_totals($from, $to);
    $before = dashboard_totals($prevFrom, $prevTo);
    $share = static fn (array $t): float => $t['visitors'] > 0 ? round($t['mobile'] / $t['visitors'] * 100, 1) : 0.0;
    $cards = [
        ['Unique visitors', number_format($now['visitors']), dashboard_change($now['visitors'], $before['visitors'])],
        ['Page views', number_format($now['views']), dashboard_change($now['views'], $before['views'])],
        ['On a phone', $share($now) . '%', null],
        ['Taxi requests', number_format($now['taxi']), dashboard_change($now['taxi'], $before['taxi'])],
    ];

    return admin_render('dashboard/index', [
        'range' => $range,
        'from' => $from,
        'to' => $to,
        'cards' => $cards,
        'days' => array_values(dashboard_days($from, $to)),
        'vehicles' => Db::one('SELECT COUNT(*) AS total, COALESCE(SUM(showing = 1), 0) AS showing FROM vehicles') ?? [],
        'taxiTotal' => (int) Db::value('SELECT COUNT(*) FROM taxi_requests'),
        'orders' => Db::one(
            'SELECT COUNT(*) AS total, COALESCE(SUM(confirmed = 0), 0) AS pending, COALESCE(SUM(sub_total), 0) AS value, MAX(created_at) AS latest FROM order_requests'
        ) ?? [],
    ], 'Dashboard');
}

/** The filters of the sessions list, cleaned. */
function dashboard_session_filters(Request $request): array
{
    $device = $request->query('device');
    $bots = $request->query('bots');
    return [
        'device' => in_array($device, ['desktop', 'mobile', 'tablet', 'other'], true) ? $device : '',
        'bots' => in_array($bots, ['include', 'only'], true) ? $bots : 'exclude',
        'referrer' => mb_substr(trim($request->query('referrer')), 0, 255),
        'min_pages' => max(0, min(10000, (int) $request->query('min_pages'))),
        'min_seconds' => max(0, min(86400, (int) $request->query('min_seconds'))),
    ];
}

function admin_dashboard_day(Request $request, array $params): Response
{
    $date = (string) $params['date'];
    $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    if ($parsed === false || $parsed->format('Y-m-d') !== $date) {
        return admin_back('/admin/dashboard', 'That is not a date.', 'error');
    }
    $f = dashboard_session_filters($request);
    [$start, $end] = dashboard_utc_window($date, $date);

    $where = ['s.first_seen_at < ?', 's.last_seen_at >= ?'];
    $args = [$end, $start];
    if ($f['device'] !== '') {
        $where[] = 's.device_type = ?';
        $args[] = $f['device'];
    }
    if ($f['bots'] !== 'include') {
        $where[] = 's.is_bot = ' . ($f['bots'] === 'only' ? '1' : '0');
    }
    if ($f['referrer'] !== '') {
        $like = '%' . addcslashes($f['referrer'], '\\%_') . '%';
        $where[] = '(s.entry_referrer LIKE ? OR EXISTS (SELECT 1 FROM visitor_page_views p WHERE p.visitor_session_id = s.id
            AND p.visited_at >= ? AND p.visited_at < ? AND (p.referrer LIKE ? OR p.full_url LIKE ? OR p.route_path LIKE ?)))';
        array_push($args, $like, $start, $end, $like, $like, $like);
    }
    $sessions = Db::all(
        'SELECT s.*, TIMESTAMPDIFF(SECOND, s.first_seen_at, s.last_seen_at) AS seconds,
                (SELECT COUNT(*) FROM visitor_page_views p WHERE p.visitor_session_id = s.id AND p.visited_at >= ? AND p.visited_at < ?) AS pages
           FROM visitor_sessions s WHERE ' . implode(' AND ', $where) . ' ORDER BY s.last_seen_at DESC, s.id DESC',
        [$start, $end, ...$args]
    );
    $sessions = array_values(array_filter($sessions, static fn (array $s): bool
        => (int) $s['pages'] >= $f['min_pages'] && (int) $s['seconds'] >= $f['min_seconds']));

    $total = count($sessions);
    $perPage = 50;
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min($pages, max(1, (int) $request->query('page')));
    $avg = static fn (string $k): float => $total > 0 ? round(array_sum(array_column($sessions, $k)) / $total, 1) : 0.0;
    $bots = count(array_filter($sessions, static fn (array $s): bool => (int) $s['is_bot'] === 1));

    return admin_render('dashboard/day', [
        'date' => $date,
        'filters' => $f,
        'summary' => [
            'visitors' => count(array_unique(array_column($sessions, 'visitor_id'))),
            'sessions' => $total,
            'seconds' => $avg('seconds'),
            'pages' => $avg('pages'),
            'bots' => $total > 0 ? round($bots / $total * 100, 1) : 0.0,
        ],
        'sessions' => array_slice($sessions, ($page - 1) * $perPage, $perPage),
        'page' => $page,
        'pages' => $pages,
        'total' => $total,
        'from' => $total === 0 ? 0 : ($page - 1) * $perPage + 1,
        'to' => min($total, $page * $perPage),
        'query' => http_build_query(array_filter($f + [], static fn ($v): bool => $v !== '' && $v !== 0 && $v !== 'exclude')),
    ], 'Visits on ' . $date);
}

function admin_dashboard_session(Request $request, array $params): Response
{
    $session = Db::one('SELECT * FROM visitor_sessions WHERE id = ?', [(int) $params['id']]);
    if ($session === null) {
        return admin_back('/admin/dashboard', 'That visit was not found.', 'error');
    }
    $date = $request->query('date');
    $window = DateTimeImmutable::createFromFormat('!Y-m-d', $date) !== false ? dashboard_utc_window($date, $date) : null;
    $where = 'visitor_session_id = ?' . ($window !== null ? ' AND visited_at >= ? AND visited_at < ?' : '');
    $args = [(int) $session['id'], ...($window ?? [])];

    $total = (int) Db::value("SELECT COUNT(*) FROM visitor_page_views WHERE $where", $args);
    $perPage = 200;
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min($pages, max(1, (int) $request->query('page')));
    return admin_render('dashboard/session', [
        'session' => $session,
        'date' => $window !== null ? $date : '',
        'views' => Db::all("SELECT * FROM visitor_page_views WHERE $where ORDER BY visited_at DESC, id DESC LIMIT ? OFFSET ?",
            [...$args, $perPage, ($page - 1) * $perPage]),
        'page' => $page,
        'pages' => $pages,
        'total' => $total,
        'from' => $total === 0 ? 0 : ($page - 1) * $perPage + 1,
        'to' => min($total, $page * $perPage),
    ], 'Visit');
}

/** A UTC time from the visitor tables, shown in Antigua time. */
function dashboard_time(?string $utc, string $format = 'M j, g:i:s A'): string
{
    if ($utc === null || $utc === '') {
        return '—';
    }
    return (new DateTimeImmutable($utc, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone(DASHBOARD_OFFSET))->format($format);
}

/** "3 min 05 s", "42 s". */
function dashboard_duration(float $seconds): string
{
    $s = (int) round($seconds);
    return $s >= 60 ? intdiv($s, 60) . ' min ' . sprintf('%02d', $s % 60) . ' s' : $s . ' s';
}

/**
 * The visitors chart: an SVG area chart of unique visitors per day, drawn here so the page needs no chart script.
 * @param list<array{date: string, visitors: int}> $days
 */
function dashboard_chart(array $days): string
{
    $w = 900;
    $h = 220;
    $padL = 40;
    $padB = 24;
    $padT = 10;
    $max = max(1, ...array_column($days, 'visitors'));
    $step = 10 ** max(0, (int) floor(log10($max)));
    $top = (int) (ceil($max / $step) * $step);
    $n = count($days);
    $x = static fn (int $i): float => $padL + ($n > 1 ? $i * ($w - $padL - 8) / ($n - 1) : ($w - $padL) / 2);
    $y = static fn (int $v): float => $padT + ($h - $padT - $padB) * (1 - $v / $top);

    $points = [];
    foreach ($days as $i => $d) {
        $points[] = round($x($i), 1) . ',' . round($y($d['visitors']), 1);
    }
    $base = round($y(0), 1);
    $svg = '<svg class="chart" viewBox="0 0 ' . $w . ' ' . $h . '" role="img" aria-label="Unique visitors per day">';
    foreach ([0, $top / 2, $top] as $tick) {
        $ty = round($y((int) $tick), 1);
        $svg .= '<line x1="' . $padL . '" x2="' . $w . '" y1="' . $ty . '" y2="' . $ty . '" stroke="#e3e5e7" stroke-width="1"/>'
            . '<text x="' . ($padL - 6) . '" y="' . ($ty + 4) . '" text-anchor="end" font-size="11" fill="#676767">' . e((string) (int) $tick) . '</text>';
    }
    $svg .= '<polygon points="' . round($x(0), 1) . ',' . $base . ' ' . implode(' ', $points) . ' ' . round($x($n - 1), 1) . ',' . $base
        . '" fill="#586771" fill-opacity="0.18"/>';
    $svg .= '<polyline points="' . implode(' ', $points) . '" fill="none" stroke="#586771" stroke-width="2" stroke-linejoin="round"/>';
    $every = max(1, (int) ceil($n / 8));
    foreach ($days as $i => $d) {
        $label = (new DateTimeImmutable($d['date']))->format('M j');
        $svg .= '<circle cx="' . round($x($i), 1) . '" cy="' . round($y($d['visitors']), 1) . '" r="' . ($n > 31 ? 0 : 3) . '" fill="#586771">'
            . '<title>' . e($label . ': ' . $d['visitors'] . ' visitor' . ($d['visitors'] === 1 ? '' : 's')) . '</title></circle>';
        if ($i === $n - 1 || ($i % $every === 0 && $n - 1 - $i >= $every / 2)) {
            $svg .= '<text x="' . round($x($i), 1) . '" y="' . ($h - 6) . '" text-anchor="middle" font-size="11" fill="#676767">' . e($label) . '</text>';
        }
    }
    return $svg . '</svg>';
}
