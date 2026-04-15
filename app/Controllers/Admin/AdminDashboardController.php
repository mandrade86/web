<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\View;

final class AdminDashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);

        $pdo = Database::connection();
        $stats = [
            'projects' => (int) $pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn(),
            'posts' => (int) $pdo->query('SELECT COUNT(*) FROM blog_posts')->fetchColumn(),
            'messages' => (int) $pdo->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn(),
            'media' => (int) $pdo->query('SELECT COUNT(*) FROM media')->fetchColumn(),
        ];

        $this->view('admin/dashboard', ['stats' => $stats]);
    }
}
