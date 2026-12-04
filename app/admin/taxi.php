<?php

declare(strict_types=1);

use Core\Db;
use Core\Request;
use Core\Response;

/*
 * Taxi requests sent from the /taxi page (app/data/taxi.php), newest first. Read-only: the office follows up
 * by phone or email.
 */

function admin_taxi_requests(Request $request): Response
{
    $perPage = 50;
    $total = (int) Db::value('SELECT COUNT(*) FROM taxi_requests');
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min($pages, max(1, (int) $request->query('page')));
    $sort = admin_sort($request, [
        'received' => [['created_at'], 'desc'],
        'name' => [['customer_name'], 'asc'],
        'pickup_time' => [['pickup_time'], 'desc'],
        'from' => [['pickup_location'], 'asc'],
        'to' => [['dropoff_location'], 'asc'],
        'passengers' => [['number_of_passengers'], 'desc'],
    ], 'received', 'request_id DESC');
    $rows = Db::all(
        "SELECT * FROM taxi_requests ORDER BY {$sort['sql']} LIMIT ? OFFSET ?",
        [$perPage, ($page - 1) * $perPage]
    );
    return admin_render('taxi/index', [
        'rows' => $rows,
        'sort' => $sort,
        'page' => $page,
        'pages' => $pages,
        'total' => $total,
        'from' => $total === 0 ? 0 : ($page - 1) * $perPage + 1,
        'to' => min($total, $page * $perPage),
    ], 'Taxi requests');
}
