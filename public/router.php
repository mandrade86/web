<?php

declare(strict_types=1);

/**
 * Router para el servidor de desarrollo PHP:
 * php -S 127.0.0.1:8000 -t public public/router.php
 * Sirve archivos estáticos y el resto pasa a index.php (sitemap.xml, robots.txt, rutas limpias).
 */
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = __DIR__ . $uri;
if ($uri !== '/' && is_file($file)) {
    return false;
}
require __DIR__ . '/index.php';
