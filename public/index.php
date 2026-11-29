<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Resolve the application base path for both local and cPanel deployments.
$basePath = is_dir(__DIR__.'/../vendor') && is_dir(__DIR__.'/../bootstrap')
    ? realpath(__DIR__.'/..')
    : '/home/indobatt/repositories/indoBattery';

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = $basePath.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require $basePath.'/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once $basePath.'/bootstrap/app.php';

$app->handleRequest(Request::capture());
