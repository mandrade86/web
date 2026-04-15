<?php

declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    private static function cfg(): array
    {
        static $c;
        return $c ??= require dirname(__DIR__, 2) . '/config/app.php';
    }

    public static function token(): string
    {
        Session::start(self::cfg()['session_name']);
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function validate(?string $token): bool
    {
        Session::start(self::cfg()['session_name']);
        return is_string($token) && isset($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $token);
    }

    public static function field(): string
    {
        $t = self::token();
        return '<input type="hidden" name="_csrf" value="' . htmlspecialchars($t, ENT_QUOTES, 'UTF-8') . '">';
    }
}
