<?php
/**
 * @var array<string,mixed> $session @var string $date @var list<array<string,mixed>> $views
 * @var int $page @var int $pages @var int $total @var int $from @var int $to
 */
$size = static fn (?string $w, ?string $h): string => $w !== null && $h !== null ? $w . ' × ' . $h : '—';
?>
<section class="card">
    <p><a href="<?= e($date !== '' ? '/admin/dashboard/day/' . $date : '/admin/dashboard') ?>">← <?= $date !== '' ? 'Visits on ' . e((new DateTimeImmutable($date))->format('M j')) : 'Dashboard' ?></a></p>
    <h1>One visit</h1>
    <dl class="glance">
        <dt>Started</dt><dd><?= e(dashboard_time($session['first_seen_at'], 'M j, Y g:i:s A')) ?></dd>
        <dt>Last page</dt><dd><?= e(dashboard_time($session['last_seen_at'], 'M j, Y g:i:s A')) ?></dd>
        <dt>First page</dt><dd><?= e($session['entry_path'] ?? '—') ?></dd>
        <dt>Came from</dt><dd><?= e($session['entry_referrer'] ?: '—') ?></dd>
        <dt>Device</dt><dd><?= e(ucfirst((string) $session['device_type'])) ?><?= (int) $session['is_bot'] === 1 ? ' (bot)' : '' ?>,
            <?= e(trim(($session['browser_name'] ?? '') . ' on ' . ($session['os_name'] ?? 'unknown'))) ?></dd>
        <dt>Language, time zone</dt><dd><?= e(($session['language'] ?? '—') . ', ' . ($session['timezone'] ?? '—')) ?></dd>
        <dt>Visitor</dt><dd><code><?= e($session['visitor_id']) ?></code> <span class="muted">(the same id on every visit from this browser)</span></dd>
        <dt>IP address</dt><dd><?= e($session['ip_address'] ?? '—') ?></dd>
    </dl>

    <h2>Pages<?= $date !== '' ? ' on ' . e((new DateTimeImmutable($date))->format('M j')) : '' ?></h2>
    <table data-sort-table="dashboard-pages">
        <thead><tr>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="0" data-first="desc">When</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="1">Page</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="2">Came from</button></th>
            <th>Window</th>
            <th>Screen</th>
        </tr></thead>
        <tbody>
        <?php foreach ($views as $v): ?>
            <tr>
                <td data-sort-value="<?= e($v['visited_at']) ?>"><?= e(dashboard_time($v['visited_at'], 'M j, g:i:s A')) ?></td>
                <td><?= e($v['route_path']) ?><?= ($v['query_string'] ?? '') !== '' ? '<br><span class="muted cut">' . e($v['query_string']) . '</span>' : '' ?></td>
                <td class="cut"><?= e($v['referrer'] ?: '—') ?></td>
                <td><?= e($size($v['viewport_width'], $v['viewport_height'])) ?></td>
                <td><?= e($size($v['screen_width'], $v['screen_height'])) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php if ($total === 0): ?>
        <p class="muted">No pages recorded.</p>
    <?php else: ?>
        <?php $pageUrl = '/admin/dashboard/session/' . $session['id'] . '?' . ($date !== '' ? 'date=' . $date . '&' : '') . 'page='; include __DIR__ . '/../_pager.php'; ?>
    <?php endif; ?>
</section>
