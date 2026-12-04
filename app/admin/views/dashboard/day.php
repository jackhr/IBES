<?php
/**
 * @var string $date @var array{device:string,bots:string,referrer:string,min_pages:int,min_seconds:int} $filters
 * @var array{visitors:int,sessions:int,seconds:float,pages:float,bots:float} $summary @var list<array<string,mixed>> $sessions
 * @var int $page @var int $pages @var int $total @var int $from @var int $to @var string $query
 */
$title = (new DateTimeImmutable($date))->format('l, F j, Y');
$base = '/admin/dashboard/day/' . $date;
$options = static function (array $choices, string $current): string {
    $html = '';
    foreach ($choices as $value => $label) {
        $html .= '<option value="' . e($value) . '"' . ($value === $current ? ' selected' : '') . '>' . e($label) . '</option>';
    }
    return $html;
};
?>
<section class="card">
    <p><a href="/admin/dashboard">← Dashboard</a></p>
    <h1>Visits on <?= e($title) ?></h1>

    <form method="get" action="<?= e($base) ?>" class="filters">
        <label>Device
            <select name="device"><?= $options(['' => 'Any', 'mobile' => 'Phone', 'desktop' => 'Computer', 'tablet' => 'Tablet', 'other' => 'Other'], $filters['device']) ?></select>
        </label>
        <label>Bots
            <select name="bots"><?= $options(['exclude' => 'Leave out', 'include' => 'Include', 'only' => 'Only bots'], $filters['bots']) ?></select>
        </label>
        <label>Link or page has
            <input type="text" name="referrer" value="<?= e($filters['referrer']) ?>" placeholder="e.g. google">
        </label>
        <label>At least … pages
            <input type="number" name="min_pages" min="0" value="<?= e($filters['min_pages'] ?: '') ?>">
        </label>
        <label>At least … seconds
            <input type="number" name="min_seconds" min="0" value="<?= e($filters['min_seconds'] ?: '') ?>">
        </label>
        <div class="filter-buttons">
            <button type="submit">Filter</button>
            <a href="<?= e($base) ?>">Clear</a>
        </div>
    </form>

    <div class="stat-cards">
        <div class="stat-card"><span class="stat-label">Visitors</span><span class="stat-value"><?= e($summary['visitors']) ?></span></div>
        <div class="stat-card"><span class="stat-label">Visits</span><span class="stat-value"><?= e($summary['sessions']) ?></span></div>
        <div class="stat-card"><span class="stat-label">Average visit</span><span class="stat-value"><?= e(dashboard_duration($summary['seconds'])) ?></span></div>
        <div class="stat-card"><span class="stat-label">Pages per visit</span><span class="stat-value"><?= e($summary['pages']) ?></span></div>
        <div class="stat-card"><span class="stat-label">Bots</span><span class="stat-value"><?= e($summary['bots']) ?>%</span></div>
    </div>

    <table data-sort-table="dashboard-visits">
        <thead><tr>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="0">Started</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="1" data-first="desc">Length</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="2" data-first="desc">Pages</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="3">First page</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="4">Came from</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="5">Device</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="6">Browser</button></th>
            <th></th>
        </tr></thead>
        <tbody>
        <?php foreach ($sessions as $s): ?>
            <tr>
                <td data-sort-value="<?= e($s['first_seen_at']) ?>"><?= e(dashboard_time($s['first_seen_at'], 'g:i:s A')) ?></td>
                <td data-sort-value="<?= e($s['seconds']) ?>"><?= e(dashboard_duration((float) $s['seconds'])) ?></td>
                <td><?= e($s['pages']) ?></td>
                <td><?= e($s['entry_path'] ?? '—') ?></td>
                <td class="cut"><?= e($s['entry_referrer'] ?: '—') ?></td>
                <td><?= e(ucfirst((string) $s['device_type'])) ?><?= (int) $s['is_bot'] === 1 ? ' <span class="badge off">bot</span>' : '' ?></td>
                <td><?= e(trim(($s['browser_name'] ?? '') . ' · ' . ($s['os_name'] ?? ''), ' ·') ?: '—') ?></td>
                <td><a href="/admin/dashboard/session/<?= e($s['id']) ?>?date=<?= e($date) ?>">Pages →</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php if ($total === 0): ?>
        <p class="muted">No visits match.</p>
    <?php else: ?>
        <?php $pageUrl = $base . '?' . ($query !== '' ? $query . '&' : '') . 'page='; include __DIR__ . '/../_pager.php'; ?>
    <?php endif; ?>
</section>
