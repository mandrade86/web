<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\View;
use App\Models\User;

final class AdminLoginController extends Controller
{
    public function form(): void
    {
        if (Auth::check()) {
            $this->redirect(url('/admin'));
            return;
        }
        View::setAdminLayout(false);
        $this->view('admin/auth/login', [], false);
    }

    public function login(): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            View::setAdminLayout(false);
            $this->view('admin/auth/login', ['error' => 'Sesión expirada. Intente de nuevo.'], false);
            return;
        }
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $user = User::findByEmail($email);
        if (!$user || !(int) $user['is_active'] || !password_verify($password, $user['password_hash'])) {
            View::setAdminLayout(false);
            $this->view('admin/auth/login', ['error' => 'Credenciales inválidas'], false);
            return;
        }
        Auth::login((int) $user['id']);
        $this->redirect(url('/admin'));
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect(url('/admin/login'));
    }
}
