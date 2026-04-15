<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\User;

final class Auth
{
    public static function user(): ?array
    {
        $cfg = require dirname(__DIR__, 2) . '/config/app.php';
        Session::start($cfg['session_name']);
        $id = $_SESSION['user_id'] ?? null;
        if (!$id) {
            return null;
        }
        $u = User::find((int) $id);
        return $u ?: null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function login(int $userId): void
    {
        $cfg = require dirname(__DIR__, 2) . '/config/app.php';
        Session::start($cfg['session_name']);
        Session::regenerate();
        $_SESSION['user_id'] = $userId;
    }

    public static function logout(): void
    {
        $cfg = require dirname(__DIR__, 2) . '/config/app.php';
        Session::start($cfg['session_name']);
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function requireAdmin(): void
    {
        if (!self::check()) {
            header('Location: ' . \url('/admin/login'));
            exit;
        }
    }
}
