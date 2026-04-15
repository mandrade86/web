<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Helpers\Upload;
use App\Models\Page;

final class AdminAboutPageController extends Controller
{
    public function edit(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $page = Page::getBySlug('nosotros');
        if (!$page) {
            $page = [
                'slug' => 'nosotros',
                'title' => 'Nosotros',
                'hero_image' => null,
                'mission' => '',
                'vision' => '',
                'values_text' => '',
                'history' => '',
                'body' => '',
                'meta_title' => '',
                'meta_description' => '',
            ];
        }
        $this->view('admin/pages/about', ['page' => $page]);
    }

    public function update(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->flash(false);
            return;
        }
        $hero = $_POST['hero_current'] ?? null;
        if (!empty($_FILES['hero_upload']['tmp_name'])) {
            $up = Upload::image($_FILES['hero_upload'], 'pages');
            if ($up['ok'] && isset($up['path'])) {
                $hero = $up['path'];
            }
        }
        Page::save('nosotros', [
            'title' => trim((string) ($_POST['title'] ?? 'Nosotros')),
            'hero_image' => $hero,
            'mission' => $_POST['mission'] ?? null,
            'vision' => $_POST['vision'] ?? null,
            'values_text' => $_POST['values_text'] ?? null,
            'history' => $_POST['history'] ?? null,
            'body' => $_POST['body'] ?? null,
            'meta_title' => trim((string) ($_POST['meta_title'] ?? '')) ?: null,
            'meta_description' => trim((string) ($_POST['meta_description'] ?? '')) ?: null,
        ]);
        $this->flash(true);
    }

    private function flash(bool $ok): never
    {
        $c = app_config();
        Session::start($c['session_name']);
        $_SESSION[$ok ? 'flash_success' : 'flash_error'] = $ok ? 'Página actualizada' : 'Error';
        $this->redirect(url('/admin/pages/about'));
    }
}
