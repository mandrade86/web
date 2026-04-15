<?php

declare(strict_types=1);

use App\Core\Session;

function app_config(): array
{
    static $c;
    return $c ??= require dirname(__DIR__, 2) . '/config/app.php';
}

function base_url(): string
{
    $cfg = app_config();
    if ($cfg['url'] !== '') {
        return rtrim($cfg['url'], '/');
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ((int) ($_SERVER['SERVER_PORT'] ?? 80) === 443);
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $base = rtrim(str_replace('\\', '/', dirname($script)), '/');
    return $scheme . '://' . $host . ($base === '' ? '' : $base);
}

function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return base_url() . ($path === '' ? '' : '/' . $path);
}

/** URL canónica de la página actual (sin query string). */
function seo_canonical_url(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if ($path === null || $path === false || $path === '') {
        $path = '/';
    }
    return rtrim(base_url(), '/') . $path;
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function upload_url(?string $path): string
{
    if ($path === null || $path === '') {
        return '';
    }
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }
    return url('uploads/' . ltrim($path, '/'));
}

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function old(string $key, mixed $default = ''): mixed
{
    $cfg = app_config();
    Session::start($cfg['session_name']);
    $old = $_SESSION['_old'] ?? [];
    return $old[$key] ?? $default;
}

function flash_set_old(array $data): void
{
    $cfg = app_config();
    Session::start($cfg['session_name']);
    $_SESSION['_old'] = $data;
}

function flash_clear_old(): void
{
    $cfg = app_config();
    Session::start($cfg['session_name']);
    unset($_SESSION['_old']);
}

function slugify(string $text): string
{
    $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
    $text = strtolower((string) preg_replace('/[^a-z0-9]+/i', '-', $text));
    return trim($text, '-') ?: 'item';
}

function whatsapp_link(?string $number, ?string $message = null): string
{
    if ($number === null || $number === '') {
        return '#';
    }
    $digits = preg_replace('/\D+/', '', $number) ?? '';
    if ($digits === '') {
        return '#';
    }
    $q = $message !== null && $message !== '' ? ('?text=' . rawurlencode($message)) : '';
    return 'https://wa.me/' . $digits . $q;
}

function google_fonts_href(string $primary, string $secondary): string
{
    $families = array_unique(array_filter([trim($primary), trim($secondary)]));
    if ($families === []) {
        return '';
    }
    $parts = [];
    foreach ($families as $f) {
        $parts[] = 'family=' . rawurlencode(str_replace(' ', '+', $f) . ':wght@300;400;500;600;700');
    }
    return 'https://fonts.googleapis.com/css2?' . implode('&', $parts) . '&display=swap';
}
