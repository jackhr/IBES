<?php

declare(strict_types=1);

use Core\Admin\AdminRoutes;

/*
 * Every URL of the Ibes Car Rental admin portal at /admin. Each route registered on $admin requires a logged-in admin
 * and a valid CSRF token on POST (core enforces both); only routes marked public: true skip the login check.
 * Handlers: app/admin/<topic>.php. Views: app/admin/views/. Menu: views/layout.php.
 */

require __DIR__ . '/admin.php';
require __DIR__ . '/account.php';
require __DIR__ . '/vehicles.php';
require __DIR__ . '/dashboard.php';
require __DIR__ . '/taxi.php';

return static function (AdminRoutes $admin): void {
    // Account screens (keep these on every site).
    $admin->get('/login', 'admin_login_form', public: true);
    $admin->post('/login', 'admin_login', public: true);
    $admin->post('/logout', 'admin_logout');
    $admin->get('', 'admin_home');
    $admin->get('/password', 'admin_password_form');
    $admin->post('/password', 'admin_password');
    $admin->get('/users', 'admin_users');
    $admin->post('/users', 'admin_user_add');
    $admin->post('/users/{id}/delete', 'admin_user_delete');
    $admin->get('/audit', 'admin_audit');

    // Dashboard: website visits (app/data/analytics.php), taxi requests and the old booking requests.
    $admin->get('/dashboard', 'admin_dashboard');
    $admin->get('/dashboard/day/{date}', 'admin_dashboard_day');
    $admin->get('/dashboard/session/{id}', 'admin_dashboard_session');
    $admin->get('/taxi-requests', 'admin_taxi_requests');

    // Vehicles, their photos and the home page lineup (bookings are in HQ Rentals).
    $admin->get('/vehicles', 'admin_vehicles');
    $admin->post('/home-page/order', 'admin_home_page_order');
    $admin->post('/home-page/sort', 'admin_home_page_sort');
    $admin->post('/home-page/add', 'admin_home_page_add');
    $admin->post('/home-page/{id}/remove', 'admin_home_page_remove');
    $admin->get('/vehicles/new', 'admin_vehicle_new');
    $admin->post('/vehicles', 'admin_vehicle_create');
    $admin->get('/vehicles/{id}', 'admin_vehicle_edit');
    $admin->post('/vehicles/{id}', 'admin_vehicle_update');
};
