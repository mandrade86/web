<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Helpers\Upload;
use App\Models\Media;

final class AdminMediaController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $this->view('admin/media/index', ['items' => Media::recent(300)]);
    }

    public function upload(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->back(false);
            return;
        }
        if (!empty($_FILES['file']['tmp_name'])) {
            Upload::image($_FILES['file'], 'media');
        }
        $this->back(true);
    }

    public function destroy(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->back(false);
            return;
        }
        Media::delete((int) $id);
        $this->back(true);
    }

    private function back(bool $ok): never
    {
        $c = app_config();
        Session::start($c['session_name']);
        $_SESSION[$ok ? 'flash_success' : 'flash_error'] = $ok ? 'Listo' : 'Error';
        $this->redirect(url('/admin/media'));
    }
}
