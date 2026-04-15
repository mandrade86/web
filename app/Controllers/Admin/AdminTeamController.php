<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Helpers\Upload;
use App\Models\TeamMember;

final class AdminTeamController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $this->view('admin/team/index', ['members' => TeamMember::all()]);
    }

    public function create(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $this->view('admin/team/form', ['member' => null]);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->r('/admin/team/create', false);
            return;
        }
        $data = $this->collect();
        $id = TeamMember::create($data);
        $this->photo($id);
        $this->r('/admin/team/' . $id . '/edit', true);
    }

    public function edit(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $m = TeamMember::find((int) $id);
        if (!$m) {
            http_response_code(404);
            return;
        }
        $this->view('admin/team/form', ['member' => $m]);
    }

    public function update(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->r('/admin/team/' . $id . '/edit', false);
            return;
        }
        $m = TeamMember::find((int) $id);
        if (!$m) {
            http_response_code(404);
            return;
        }
        TeamMember::update((int) $m['id'], $this->collect());
        $this->photo((int) $m['id']);
        $this->r('/admin/team/' . $id . '/edit', true);
    }

    public function destroy(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->r('/admin/team', false);
            return;
        }
        TeamMember::delete((int) $id);
        $this->r('/admin/team', true);
    }

    /** @return array<string, mixed> */
    private function collect(): array
    {
        return [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'role_title' => trim((string) ($_POST['role_title'] ?? '')) ?: null,
            'photo' => trim((string) ($_POST['photo_current'] ?? '')) ?: null,
            'bio' => $_POST['bio'] ?? null,
            'linkedin_url' => trim((string) ($_POST['linkedin_url'] ?? '')) ?: null,
            'email' => trim((string) ($_POST['email'] ?? '')) ?: null,
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];
    }

    private function photo(int $id): void
    {
        if (empty($_FILES['photo_upload']['tmp_name'])) {
            return;
        }
        $up = Upload::image($_FILES['photo_upload'], 'team');
        if ($up['ok'] && isset($up['path'])) {
            $m = TeamMember::find($id);
            if ($m) {
                TeamMember::update($id, array_merge($this->collectFromRow($m), ['photo' => $up['path']]));
            }
        }
    }

    /** @return array<string, mixed> */
    private function collectFromRow(array $m): array
    {
        return [
            'name' => $m['name'],
            'role_title' => $m['role_title'],
            'photo' => $m['photo'],
            'bio' => $m['bio'],
            'linkedin_url' => $m['linkedin_url'],
            'email' => $m['email'],
            'sort_order' => (int) $m['sort_order'],
            'is_active' => (int) $m['is_active'],
        ];
    }

    private function r(string $path, bool $ok): never
    {
        $c = app_config();
        Session::start($c['session_name']);
        $_SESSION[$ok ? 'flash_success' : 'flash_error'] = $ok ? 'Guardado' : 'Error';
        $this->redirect(url($path));
    }
}
