<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Models\BlogCategory;

final class AdminBlogCategoryController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $this->view('admin/blog/categories', ['categories' => BlogCategory::all()]);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->flash('/admin/blog/categories', 'error');
            return;
        }
        $name = trim((string) ($_POST['name'] ?? ''));
        $slug = trim((string) ($_POST['slug'] ?? '')) ?: slugify($name);
        if ($name !== '') {
            BlogCategory::create($name, $slug);
        }
        $this->flash('/admin/blog/categories', 'ok');
    }

    public function update(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->flash('/admin/blog/categories', 'error');
            return;
        }
        $name = trim((string) ($_POST['name'] ?? ''));
        $slug = trim((string) ($_POST['slug'] ?? '')) ?: slugify($name);
        BlogCategory::update((int) $id, $name, $slug);
        $this->flash('/admin/blog/categories', 'ok');
    }

    public function destroy(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->flash('/admin/blog/categories', 'error');
            return;
        }
        BlogCategory::delete((int) $id);
        $this->flash('/admin/blog/categories', 'ok');
    }

    private function flash(string $path, string $type): never
    {
        $c = app_config();
        Session::start($c['session_name']);
        $_SESSION[$type === 'ok' ? 'flash_success' : 'flash_error'] = $type === 'ok' ? 'Actualizado' : 'Error';
        $this->redirect(url($path));
    }
}
