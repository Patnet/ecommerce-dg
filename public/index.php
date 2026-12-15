<?php

use App\Core\Request;
use App\Core\Response;
use App\Core\Router;

require __DIR__ . '/../vendor/autoload.php';

error_reporting(0);
ini_set('display_errors', '0');
ini_set('expose_php', '0');
header_remove('X-Powered-By');

if (config('app.env') === 'staging') {
    header('X-Robots-Tag: noindex, nofollow');
}

if (config('app.env') !== 'testing') {
    App\Core\Session::start();
}

$router = new Router();
require __DIR__ . '/../app/routes.php';

try {
    $request = Request::fromGlobals();
    $response = App\Services\StorefrontMaintenance::response($request) ?? $router->dispatch($request);
} catch (\Throwable $e) {
    error_log($e->getMessage());
    $response = Response::html('<h1>500 - Something went wrong</h1>', 500);
}

$response->send();
