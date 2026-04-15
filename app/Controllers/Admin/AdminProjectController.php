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
use App\Models\Project;
use App\Models\ProjectFeature;
use App\Models\ProjectGallery;

final class AdminProjectController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $this->view('admin/projects/index', ['projects' => Project::allPublished()]);
    }

    public function create(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $this->view('admin/projects/form', [
            'project' => null,
            'developments' => Development::all(),
            'featuresText' => '',
        ]);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->flashError(url('/admin/projects/create'));
            return;
        }
        $title = trim((string) ($_POST['title'] ?? ''));
        $slug = trim((string) ($_POST['slug'] ?? ''));
        if ($slug === '') {
            $slug = slugify($title);
        }
        $data = $this->collectProjectData($slug);
        $id = Project::create($data);

        $this->saveFeatures($id, (string) ($_POST['features_text'] ?? ''));
        $this->handleCoverUpload($id);
        $this->handleBrochureUpload($id);
        $this->handleGalleryUploads($id);

        $this->flashSuccess(url('/admin/projects/' . $id . '/edit'));
    }

    public function edit(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $p = Project::find((int) $id);
        if (!$p) {
            http_response_code(404);
            echo 'No encontrado';
            return;
        }
        $features = ProjectFeature::forProject((int) $p['id']);
        $featuresText = implode("\n", array_column($features, 'label'));
        $this->view('admin/projects/form', [
            'project' => $p,
            'developments' => Development::all(),
            'featuresText' => $featuresText,
            'gallery' => ProjectGallery::allForProjectAdmin((int) $p['id']),
        ]);
    }

    public function update(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->flashError(url('/admin/projects/' . $id . '/edit'));
            return;
        }
        $p = Project::find((int) $id);
        if (!$p) {
            http_response_code(404);
            return;
        }
        $title = trim((string) ($_POST['title'] ?? ''));
        $slug = trim((string) ($_POST['slug'] ?? ''));
        if ($slug === '') {
            $slug = slugify($title);
        }
        $data = $this->collectProjectData($slug);
        Project::update((int) $p['id'], $data);
        $this->saveFeatures((int) $p['id'], (string) ($_POST['features_text'] ?? ''));
        $this->handleCoverUpload((int) $p['id'], true);
        $this->handleBrochureUpload((int) $p['id'], true);
        $this->handleGalleryUploads((int) $p['id']);

        foreach (ProjectGallery::allForProjectAdmin((int) $p['id']) as $g) {
            $gid = (int) $g['id'];
            ProjectGallery::updateMeta($gid, [
                'caption' => $_POST['gallery_caption'][$gid] ?? null,
                'sort_order' => (int) ($_POST['gallery_sort'][$gid] ?? 0),
                'is_active' => isset($_POST['gallery_active'][$gid]) ? 1 : 0,
            ]);
        }

        $this->flashSuccess(url('/admin/projects/' . $id . '/edit'));
    }

    public function destroy(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->flashError(url('/admin/projects'));
            return;
        }
        Project::delete((int) $id);
        $this->flashSuccess(url('/admin/projects'));
    }

    /** @return array<string, mixed> */
    private function collectProjectData(string $slug): array
    {
        return [
            'title' => trim((string) ($_POST['title'] ?? '')),
            'slug' => $slug,
            'type' => trim((string) ($_POST['type'] ?? '')) ?: null,
            'city' => trim((string) ($_POST['city'] ?? '')) ?: null,
            'state_region' => trim((string) ($_POST['state_region'] ?? '')) ?: null,
            'location' => trim((string) ($_POST['location'] ?? '')) ?: null,
            'short_description' => $_POST['short_description'] ?? null,
            'description' => $_POST['description'] ?? null,
            'price_from' => $_POST['price_from'] !== '' && $_POST['price_from'] !== null ? (float) $_POST['price_from'] : null,
            'currency' => trim((string) ($_POST['currency'] ?? 'USD')),
            'status' => trim((string) ($_POST['status'] ?? '')) ?: null,
            'cover_image' => trim((string) ($_POST['cover_image_current'] ?? '')) ?: null,
            'brochure_pdf' => trim((string) ($_POST['brochure_pdf_current'] ?? '')) ?: null,
            'video_url' => trim((string) ($_POST['video_url'] ?? '')) ?: null,
            'map_embed' => $_POST['map_embed'] ?? null,
            'featured' => isset($_POST['featured']) ? 1 : 0,
            'whatsapp_message' => trim((string) ($_POST['whatsapp_message'] ?? '')) ?: null,
            'visit_cta_label' => trim((string) ($_POST['visit_cta_label'] ?? '')) ?: null,
            'meta_title' => trim((string) ($_POST['meta_title'] ?? '')) ?: null,
            'meta_description' => trim((string) ($_POST['meta_description'] ?? '')) ?: null,
            'development_id' => ($_POST['development_id'] ?? '') !== '' ? (int) $_POST['development_id'] : null,
        ];
    }

    private function saveFeatures(int $projectId, string $text): void
    {
        $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];
        $labels = array_values(array_filter(array_map('trim', $lines)));
        ProjectFeature::replaceForProject($projectId, $labels);
    }

    private function handleCoverUpload(int $projectId, bool $mergeExisting = false): void
    {
        if (empty($_FILES['cover_upload']['tmp_name'])) {
            return;
        }
        $up = Upload::image($_FILES['cover_upload'], 'projects');
        if ($up['ok'] && isset($up['path'])) {
            $p = Project::find($projectId);
            if ($p) {
                $data = array_merge($p, ['cover_image' => $up['path']]);
                Project::update($projectId, $data);
            }
        }
    }

    private function handleBrochureUpload(int $projectId, bool $mergeExisting = false): void
    {
        if (empty($_FILES['brochure_upload']['tmp_name'])) {
            return;
        }
        $up = Upload::documentPdf($_FILES['brochure_upload'], 'brochures');
        if ($up['ok'] && isset($up['path'])) {
            $p = Project::find($projectId);
            if ($p) {
                $data = array_merge($p, ['brochure_pdf' => $up['path']]);
                Project::update($projectId, $data);
            }
        }
    }

    private function handleGalleryUploads(int $projectId): void
    {
        if (empty($_FILES['gallery']['tmp_name']) || !is_array($_FILES['gallery']['tmp_name'])) {
            return;
        }
        $files = $_FILES['gallery'];
        $n = count($files['name']);
        for ($i = 0; $i < $n; $i++) {
            $file = [
                'name' => $files['name'][$i],
                'type' => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error' => $files['error'][$i],
                'size' => $files['size'][$i],
            ];
            if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $up = Upload::image($file, 'projects/gallery');
            if ($up['ok'] && isset($up['path'])) {
                ProjectGallery::create($projectId, $up['path'], null, 0);
            }
        }
    }

    private function flashError(string $to): never
    {
        $cfg = app_config();
        Session::start($cfg['session_name']);
        $_SESSION['flash_error'] = 'Token inválido o error';
        $this->redirect($to);
    }

    private function flashSuccess(string $to): never
    {
        $cfg = app_config();
        Session::start($cfg['session_name']);
        $_SESSION['flash_success'] = 'Guardado correctamente';
        $this->redirect($to);
    }
}
