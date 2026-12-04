<?php

/**
 * FoodHub — shared-hosting style entry point.
 *
 * Lets the app run at http://localhost/food-or/ (Laragon subfolder) while
 * keeping the canonical Laravel structure: static assets are mapped into
 * public/ by .htaccess, everything else is handled by this front controller.
 */

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/bootstrap/app.php')
    ->handleRequest(Request::capture());
