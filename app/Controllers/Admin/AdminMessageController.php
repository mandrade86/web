<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Models\ContactMessage;

final class AdminMessageController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $this->view('admin/messages/index', ['messages' => ContactMessage::recent(200)]);
    }

    public function destroy(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $c = app_config();
            Session::start($c['session_name']);
            $_SESSION['flash_error'] = 'Error';
            $this->redirect(url('/admin/messages'));
            return;
        }
        ContactMessage::delete((int) $id);
        $c = app_config();
        Session::start($c['session_name']);
        $_SESSION['flash_success'] = 'Mensaje eliminado';
        $this->redirect(url('/admin/messages'));
    }
}
