<?php /** @var list<array<string,mixed>> $rows @var array $sort @var int $page @var int $pages @var int $total @var int $from @var int $to */
$when = static fn (?string $t, string $f): string => $t ? (new DateTimeImmutable($t))->format($f) : '—';
?>
<section class="card">
    <h1>Taxi requests</h1>
    <p class="muted">Sent from the Taxi page. Each one was also emailed to the office; the customer's email address is only in that email.</p>
    <table>
        <thead><tr>
            <th>#</th>
            <?= admin_sort_th('Received', 'received', $sort, '/admin/taxi-requests') ?>
            <?= admin_sort_th('Name', 'name', $sort, '/admin/taxi-requests') ?>
            <th>Phone</th>
            <?= admin_sort_th('Pick up time', 'pickup_time', $sort, '/admin/taxi-requests') ?>
            <?= admin_sort_th('From', 'from', $sort, '/admin/taxi-requests') ?>
            <?= admin_sort_th('To', 'to', $sort, '/admin/taxi-requests') ?>
            <?= admin_sort_th('Passengers', 'passengers', $sort, '/admin/taxi-requests') ?>
            <th>Special requirements</th>
        </tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e($r['request_id']) ?></td>
                <td><?= e($when($r['created_at'], 'M j, Y g:i A')) ?></td>
                <td><?= e($r['customer_name']) ?></td>
                <td><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string) $r['customer_phone'])) ?>"><?= e($r['customer_phone']) ?></a></td>
                <td><?= e($when($r['pickup_time'], 'M j, Y g:i A')) ?></td>
                <td><?= e($r['pickup_location']) ?></td>
                <td><?= e($r['dropoff_location']) ?></td>
                <td><?= e($r['number_of_passengers']) ?></td>
                <td><?= $r['special_requirements'] ? nl2br(e($r['special_requirements'])) : '<span class="muted">—</span>' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php if ($total === 0): ?>
        <p class="muted">No taxi requests yet.</p>
    <?php else: ?>
        <?php $pageUrl = admin_sorted_page_url('/admin/taxi-requests', $sort); include __DIR__ . '/../_pager.php'; ?>
    <?php endif; ?>
</section>
