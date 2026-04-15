<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Models\User;

final class AdminUserController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $this->view('admin/users/index', ['users' => User::all()]);
    }

    public function create(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $this->view('admin/users/form', ['user' => null]);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->r('/admin/users/create', false);
            return;
        }
        $email = trim((string) ($_POST['email'] ?? ''));
        $pass = (string) ($_POST['password'] ?? '');
        if ($email === '' || $pass === '' || strlen($pass) < 8) {
            $this->r('/admin/users/create', false);
            return;
        }
        User::create([
            'name' => trim((string) ($_POST['name'] ?? '')),
            'email' => $email,
            'password_hash' => password_hash($pass, PASSWORD_DEFAULT),
            'role' => ($_POST['role'] ?? 'admin') === 'editor' ? 'editor' : 'admin',
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ]);
        $this->r('/admin/users', true);
    }

    public function edit(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $u = User::find((int) $id);
        if (!$u) {
            http_response_code(404);
            return;
        }
        $this->view('admin/users/form', ['user' => $u]);
    }

    public function update(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->r('/admin/users/' . $id . '/edit', false);
            return;
        }
        $u = User::find((int) $id);
        if (!$u) {
            http_response_code(404);
            return;
        }
        $pass = (string) ($_POST['password'] ?? '');
        $data = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'role' => ($_POST['role'] ?? 'admin') === 'editor' ? 'editor' : 'admin',
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'password_hash' => $pass !== '' ? password_hash($pass, PASSWORD_DEFAULT) : '',
        ];
        User::update((int) $u['id'], $data);
        $this->r('/admin/users/' . $id . '/edit', true);
    }

    public function destroy(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->r('/admin/users', false);
            return;
        }
        $me = Auth::user();
        if ($me && (int) $me['id'] === (int) $id) {
            $this->r('/admin/users', false);
            return;
        }
        User::delete((int) $id);
        $this->r('/admin/users', true);
    }

    private function r(string $path, bool $ok): never
    {
        $c = app_config();
        Session::start($c['session_name']);
        $_SESSION[$ok ? 'flash_success' : 'flash_error'] = $ok ? 'Guardado' : 'Error';
        $this->redirect(url($path));
    }
}
