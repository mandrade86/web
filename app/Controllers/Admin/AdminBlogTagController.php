<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Models\BlogTag;

final class AdminBlogTagController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $this->view('admin/blog/tags', ['tags' => BlogTag::all()]);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->go('/admin/blog/tags', false);
            return;
        }
        $name = trim((string) ($_POST['name'] ?? ''));
        $slug = trim((string) ($_POST['slug'] ?? '')) ?: slugify($name);
        if ($name !== '') {
            BlogTag::create($name, $slug);
        }
        $this->go('/admin/blog/tags', true);
    }

    public function destroy(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->go('/admin/blog/tags', false);
            return;
        }
        BlogTag::delete((int) $id);
        $this->go('/admin/blog/tags', true);
    }

    private function go(string $path, bool $ok): never
    {
        $c = app_config();
        Session::start($c['session_name']);
        $_SESSION[$ok ? 'flash_success' : 'flash_error'] = $ok ? 'Listo' : 'Error';
        $this->redirect(url($path));
    }
}
