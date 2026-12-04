<?php

/**
 * FoodHub - Food Ordering System
 * Front controller: all HTTP requests are routed through here.
 */

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

// Allow `php -S localhost:8080 index.php` for quick local testing.
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file) && !preg_match('#\.php$#', $file)) {
        return false;
    }
}

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/app/helpers.php';

session_start();

use App\Core\Router;

/* ------------------------- Resolve the request path ------------------------ */
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$uri  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = trim(substr($uri, strlen($base)), '/');
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

/* ------------------------- Database availability --------------------------- */
try {
    \App\Core\Database::pdo();
} catch (PDOException $e) {
    http_response_code(500);
    echo '<!doctype html><html><head><meta charset="utf-8"><title>FoodHub - Setup required</title></head>
          <body style="font-family:sans-serif;max-width:640px;margin:80px auto;color:#333">
          <h1>🍳 FoodHub is not installed yet</h1>
          <p>The database connection failed: <code>' . htmlspecialchars($e->getMessage()) . '</code></p>
          <p>Make sure MySQL is running, then run this from the project folder:</p>
          <pre style="background:#f5f5f5;padding:12px;border-radius:8px">php setup.php</pre>
          </body></html>';
    exit;
}

/* ------------------------------- CSRF guard -------------------------------- */
if ($method === 'POST') {
    verify_csrf();
}

/* --------------------------------- Routes ---------------------------------- */
$router = new Router();

// Public
$router->get('', 'HomeController@index');
$router->get('/', 'HomeController@index');
$router->get('cart', 'CartController@index');
$router->post('cart/add', 'CartController@add');
$router->post('cart/update', 'CartController@update');
$router->post('cart/remove', 'CartController@remove');
$router->post('cart/clear', 'CartController@clear');
$router->get('checkout', 'CheckoutController@index');
$router->post('checkout', 'CheckoutController@store');
$router->get('order/confirm/{code}', 'OrderController@confirm');
$router->get('order/{code}', 'OrderController@details');
$router->get('track', 'OrderController@trackForm');
$router->post('track', 'OrderController@trackSubmit');

// Admin auth
$router->get('admin/login', 'Admin\AuthController@showLogin');
$router->post('admin/login', 'Admin\AuthController@login');
$router->get('admin/logout', 'Admin\AuthController@logout');

// Admin panel
$router->get('admin', 'Admin\DashboardController@index');
$router->get('admin/orders', 'Admin\DashboardController@orders');
$router->get('admin/orders/{id}', 'Admin\DashboardController@showOrder');
$router->post('admin/orders/{id}/status', 'Admin\DashboardController@updateStatus');
$router->get('admin/items', 'Admin\MenuController@items');
$router->get('admin/items/new', 'Admin\MenuController@create');
$router->post('admin/items', 'Admin\MenuController@store');
$router->get('admin/items/{id}/edit', 'Admin\MenuController@edit');
$router->post('admin/items/{id}', 'Admin\MenuController@update');
$router->post('admin/items/{id}/delete', 'Admin\MenuController@delete');
$router->get('admin/categories', 'Admin\MenuController@categories');
$router->post('admin/categories', 'Admin\MenuController@storeCategory');
$router->post('admin/categories/{id}/delete', 'Admin\MenuController@deleteCategory');

$router->dispatch($method, $path);
