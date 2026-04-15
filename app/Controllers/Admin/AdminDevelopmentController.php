<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Helpers\Upload;
use App\Models\Development;

final class AdminDevelopmentController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $this->view('admin/developments/index', ['items' => Development::all()]);
    }

    public function create(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $this->view('admin/developments/form', ['item' => null]);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->flashErr('/admin/developments/create');
            return;
        }
        $title = trim((string) ($_POST['title'] ?? ''));
        $slug = trim((string) ($_POST['slug'] ?? '')) ?: slugify($title);
        $data = $this->data($slug);
        $id = Development::create($data);
        $this->uploadCover((int) $id);
        $this->flashOk('/admin/developments/' . $id . '/edit');
    }

    public function edit(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $item = Development::find((int) $id);
        if (!$item) {
            http_response_code(404);
            echo 'No encontrado';
            return;
        }
        $this->view('admin/developments/form', ['item' => $item]);
    }

    public function update(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->flashErr('/admin/developments/' . $id . '/edit');
            return;
        }
        $item = Development::find((int) $id);
        if (!$item) {
            http_response_code(404);
            return;
        }
        $title = trim((string) ($_POST['title'] ?? ''));
        $slug = trim((string) ($_POST['slug'] ?? '')) ?: slugify($title);
        $data = $this->data($slug);
        Development::update((int) $item['id'], $data);
        $this->uploadCover((int) $item['id']);
        $this->flashOk('/admin/developments/' . $id . '/edit');
    }

    public function destroy(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->flashErr('/admin/developments');
            return;
        }
        Development::delete((int) $id);
        $this->flashOk('/admin/developments');
    }

    /** @return array<string, mixed> */
    private function data(string $slug): array
    {
        return [
            'title' => trim((string) ($_POST['title'] ?? '')),
            'slug' => $slug,
            'city' => trim((string) ($_POST['city'] ?? '')) ?: null,
            'location' => trim((string) ($_POST['location'] ?? '')) ?: null,
            'type' => trim((string) ($_POST['type'] ?? '')) ?: null,
            'short_description' => $_POST['short_description'] ?? null,
            'description' => $_POST['description'] ?? null,
            'cover_image' => trim((string) ($_POST['cover_image_current'] ?? '')) ?: null,
            'status' => trim((string) ($_POST['status'] ?? '')) ?: null,
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
            'is_published' => isset($_POST['is_published']) ? 1 : 0,
            'meta_title' => trim((string) ($_POST['meta_title'] ?? '')) ?: null,
            'meta_description' => trim((string) ($_POST['meta_description'] ?? '')) ?: null,
        ];
    }

    private function uploadCover(int $id): void
    {
        if (empty($_FILES['cover_upload']['tmp_name'])) {
            return;
        }
        $up = Upload::image($_FILES['cover_upload'], 'developments');
        if ($up['ok'] && isset($up['path'])) {
            $row = Development::find($id);
            if ($row) {
                Development::update($id, array_merge($row, ['cover_image' => $up['path']]));
            }
        }
    }

    private function flashOk(string $url): never
    {
        $c = app_config();
        Session::start($c['session_name']);
        $_SESSION['flash_success'] = 'Guardado';
        $this->redirect(url($url));
    }

    private function flashErr(string $path): never
    {
        $c = app_config();
        Session::start($c['session_name']);
        $_SESSION['flash_error'] = 'Error de validación';
        $this->redirect(url($path));
    }
}
