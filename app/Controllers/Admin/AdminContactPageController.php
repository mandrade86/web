<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Models\Page;

final class AdminContactPageController extends Controller
{
    public function edit(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $page = Page::getBySlug('contacto');
        if (!$page) {
            $page = [
                'slug' => 'contacto',
                'title' => 'Contacto',
                'body' => '',
                'meta_title' => '',
                'meta_description' => '',
            ];
        }
        $this->view('admin/pages/contact', ['page' => $page]);
    }

    public function update(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $c = app_config();
            Session::start($c['session_name']);
            $_SESSION['flash_error'] = 'Error';
            $this->redirect(url('/admin/pages/contact'));
            return;
        }
        Page::save('contacto', [
            'title' => trim((string) ($_POST['title'] ?? 'Contacto')),
            'hero_image' => null,
            'mission' => null,
            'vision' => null,
            'values_text' => null,
            'history' => null,
            'body' => $_POST['body'] ?? null,
            'meta_title' => trim((string) ($_POST['meta_title'] ?? '')) ?: null,
            'meta_description' => trim((string) ($_POST['meta_description'] ?? '')) ?: null,
        ]);
        $c = app_config();
        Session::start($c['session_name']);
        $_SESSION['flash_success'] = 'Página de contacto actualizada';
        $this->redirect(url('/admin/pages/contact'));
    }
}
