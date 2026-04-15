<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

use App\Core\Auth;
use App\Core\Router;
use App\Core\Session;
use App\Core\View;

$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($basePath !== '' && str_starts_with($requestPath, $basePath)) {
    $requestPath = substr($requestPath, strlen($basePath)) ?: '/';
}
$requestPath = '/' . trim($requestPath, '/');
if ($requestPath !== '/') {
    $requestPath = rtrim($requestPath, '/') ?: '/';
}

$cfg = app_config();
Session::start($cfg['session_name']);

$isAdminPath = str_starts_with($requestPath, '/admin');
$isSeoUtility = $requestPath === '/sitemap.xml' || $requestPath === '/robots.txt';
if (!$isAdminPath && !$isSeoUtility) {
    $siteSettings = \App\Models\SiteSettings::get();
    if (!empty($siteSettings['maintenance_mode']) && !Auth::check()) {
        http_response_code(503);
        header('Retry-After: 86400');
        View::setAdminLayout(false);
        View::render('public/maintenance', [
            'branding' => \App\Models\Branding::get(),
            'settings' => $siteSettings,
            'message' => $siteSettings['maintenance_message'] ?? null,
        ], false);
        exit;
    }
}

/** @var Router $router */
$router = require dirname(__DIR__) . '/routes/web.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$result = $router->dispatch($method, $requestPath);

if ($result === null) {
    http_response_code(404);
    View::render('public/errors/404', [
        'branding' => \App\Models\Branding::get(),
        'settings' => \App\Models\SiteSettings::get(),
        'pageTitle' => 'No encontrado',
        'metaRobots' => 'noindex, follow',
    ], true);
}
