<?php

declare(strict_types=1);

use Core\Admin\AdminRoutes;
use Core\Request;
use Core\Response;
use Core\Router;
use Core\View;

/*
 * URL => page. Page templates live in app/pages/. Bookings are made in the HQ Rentals widget on /reservation;
 * this site shows the fleet (from the database, managed in the admin), takes taxi requests and contact messages,
 * and counts page views for the admin dashboard.
 */

return static function (Router $router): void {
    $router->get('/', static fn (): Response => View::page('home', ['vehicles' => vehicles_for_landing()]));
    $router->get('/reservation', static fn (): Response => View::page('reservation'));
    $router->get('/taxi', static fn (): Response => View::page('taxi'));
    $router->get('/about', static fn (): Response => View::page('about'));
    $router->get('/faq', static fn (): Response => View::page('faq'));
    $router->get('/contact', static fn (): Response => View::page('contact'));
    $router->get('/confirmation', static function (Request $request): Response {
        $key = isset($request->query['key']) ? $request->query('key') : null;
        return View::page('confirmation', ['key' => $key, 'order' => $key !== null ? order_by_key($key) : null]);
    });

    // JSON endpoints used by public/assets/js/site.js. They only accept JSON, which a form on another site cannot
    // send, so they need no CSRF token. The answers never echo the submission or the office's addresses.
    $form = static function (Request $request, string $scope, callable $send): Response {
        $data = json_body($request);
        if ($data === null) {
            return Response::json(['success' => false, 'message' => 'error', 'status' => 400, 'data' => []], 400);
        }
        if (($refused = form_guard($request, $data, $scope)) !== null) {
            [$message, $status] = $refused;
            return Response::json(['success' => false, 'message' => $message, 'status' => $status, 'data' => []], $status);
        }
        $error = $send($data);
        return $error === null
            ? Response::json(['success' => true, 'message' => 'success', 'status' => 200, 'data' => []])
            : Response::json(['success' => false, 'message' => $error, 'status' => 422, 'data' => []], 422);
    };
    $router->post('/api/contact', static fn (Request $r): Response => $form($r, 'contact', 'contact_send'));
    $router->post('/api/taxi', static fn (Request $r): Response => $form($r, 'taxi', 'taxi_request_send'));

    // Page views for the admin dashboard (sent with navigator.sendBeacon, so the content type is not checked).
    $router->post('/api/visitor-events', static function (Request $request): Response {
        $data = json_decode((string) file_get_contents('php://input'), true);
        if (visitor_tracking_enabled() && is_array($data) && rate_limit_allow('visit', $request->ip(), 300, 900)) {
            visitor_track($request, $data);
        }
        return Response::json(['success' => true], 202);
    });

    // Old addresses (the fixed ones are in app/redirects.php). Old vehicle photos were /gallery/<file>; old
    // images /assets/images/<...>.
    $router->get('/gallery/{file}', static function (Request $r, array $p): Response {
        $vehicle = vehicle_by_old_image($p['file']);
        return $vehicle !== null ? Response::redirect(vehicle_image_url($vehicle), 301) : Response::notFound();
    });
    $router->get('/assets/images/{folder}/{sub}/{file}', static fn (Request $r, array $p): Response
        => Response::redirect(asset('img/' . $p['folder'] . '/' . $p['sub'] . '/' . $p['file']), 301));
    $router->get('/assets/images/{folder}/{file}', static fn (Request $r, array $p): Response
        => Response::redirect(asset('img/' . $p['folder'] . '/' . $p['file']), 301));
    $router->get('/assets/images/{file}', static fn (Request $r, array $p): Response => Response::redirect(asset('img/' . $p['file']), 301));

    // The admin portal at /admin, defined in app/admin/.
    (require __DIR__ . '/admin/routes.php')(new AdminRoutes($router));
};
