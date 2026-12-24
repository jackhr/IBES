<?php
/**
 * @var string $range @var string $from @var string $to @var list<array{0:string,1:string,2:float|null}> $cards
 * @var list<array{date:string,visitors:int,mobile:int,desktop:int,views:int,taxi:int}> $days
 * @var array $vehicles @var int $taxiTotal @var array $orders
 */
$rangeLabel = ['7d' => 'Last 7 days', '30d' => 'Last 30 days', '90d' => 'Last 90 days'];
$dayLabel = static fn (string $d): string => (new DateTimeImmutable($d))->format('D, M j');
?>
<section class="card">
    <div class="card-head">
        <h1>Dashboard</h1>
        <nav class="tabs" aria-label="Period">
            <?php foreach ($rangeLabel as $key => $label): ?>
                <a href="/admin/dashboard?range=<?= e($key) ?>" class="<?= $key === $range ? 'current' : '' ?>"<?= $key === $range ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
    <p class="muted">Website visits from <?= e($dayLabel($from)) ?> to <?= e($dayLabel($to)) ?> (Antigua time), without search-engine bots.
        The change is against the <?= e(strtolower($rangeLabel[$range])) ?> before that.</p>

    <div class="stat-cards">
        <?php foreach ($cards as [$label, $value, $change]): ?>
            <div class="stat-card">
                <span class="stat-label"><?= e($label) ?></span>
                <span class="stat-value"><?= e($value) ?></span>
                <?php if ($change !== null): ?>
                    <span class="stat-change <?= $change >= 0 ? 'up' : 'down' ?>"><?= $change >= 0 ? '▲' : '▼' ?> <?= e(abs($change)) ?>%</span>
                <?php else: ?>
                    <span class="stat-change muted">&nbsp;</span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <h2>Unique visitors per day</h2>
    <div class="chart-wrap"><?= dashboard_chart($days) /* built and escaped in app/admin/dashboard.php */ ?></div>
</section>

<section class="card">
    <h2>Day by day</h2>
    <table data-sort-table="dashboard-days">
        <thead><tr>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="0" data-first="desc">Day</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="1" data-first="desc">Visitors</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="2" data-first="desc">On a phone</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="3" data-first="desc">On a computer</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="4" data-first="desc">Page views</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="5" data-first="desc">Taxi requests</button></th>
            <th></th>
        </tr></thead>
        <tbody>
        <?php foreach (array_reverse($days) as $d): ?>
            <tr>
                <td data-sort-value="<?= e($d['date']) ?>"><?= e($dayLabel($d['date'])) ?></td>
                <td><?= e($d['visitors']) ?></td>
                <td><?= e($d['mobile']) ?></td>
                <td><?= e($d['desktop']) ?></td>
                <td><?= e($d['views']) ?></td>
                <td><?= e($d['taxi']) ?></td>
                <td><a href="/admin/dashboard/day/<?= e($d['date']) ?>">Visits →</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<section class="card">
    <h2>At a glance</h2>
    <dl class="glance">
        <dt>Vehicles</dt>
        <dd><a href="/admin/vehicles"><?= e((int) ($vehicles['showing'] ?? 0)) ?> showing</a> of <?= e((int) ($vehicles['total'] ?? 0)) ?></dd>
        <dt>Taxi requests</dt>
        <dd><a href="/admin/taxi-requests"><?= e(number_format($taxiTotal)) ?> in total</a></dd>
        <dt>Old booking requests</dt>
        <dd>
            <?= e(number_format((int) ($orders['total'] ?? 0))) ?> made on the website before bookings moved to HQ Rentals
            (<?= e(number_format((int) ($orders['pending'] ?? 0))) ?> never marked confirmed, worth US$<?= e(number_format((float) ($orders['value'] ?? 0), 2)) ?> together<?= !empty($orders['latest']) ? ', the latest on ' . e((new DateTimeImmutable((string) $orders['latest']))->format('M j, Y')) : '' ?>).
            <span class="muted">New bookings, and their revenue, are in HQ Rentals.</span>
        </dd>
    </dl>
</section>
