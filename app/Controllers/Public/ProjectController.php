<?php

declare(strict_types=1);

namespace App\Controllers\Public;

use App\Core\Controller;
use App\Core\Csrf;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\ProjectFeature;
use App\Models\ProjectGallery;

final class ProjectController extends Controller
{
    public function index(): void
    {
        $city = $_GET['city'] ?? '';
        $state = $_GET['estado'] ?? '';
        $type = $_GET['tipo'] ?? '';
        $projects = Project::filtered([
            'city' => $city ?: null,
            'state_region' => $state ?: null,
            'type' => $type ?: null,
        ]);

        $this->view('public/projects/index', [
            'pageTitle' => 'Proyectos',
            'metaDescription' => 'Descubre desarrollos inmobiliarios emblemáticos en Honduras.',
            'canonicalUrl' => url('/proyectos'),
            'projects' => $projects,
            'filters' => [
                'city' => $city,
                'state_region' => $state,
                'type' => $type,
            ],
            'cities' => Project::distinctCities(),
            'states' => Project::distinctStates(),
            'types' => Project::distinctTypes(),
        ]);
    }

    public function show(string $slug): void
    {
        $project = Project::findBySlug($slug);
        if (!$project) {
            http_response_code(404);
            $this->view('public/errors/404', [
                'pageTitle' => 'No encontrado',
                'metaRobots' => 'noindex, follow',
            ]);
            return;
        }
        $gallery = ProjectGallery::forProject((int) $project['id']);
        $features = ProjectFeature::forProject((int) $project['id']);
        $related = Project::related((int) $project['id'], $project['city'] ?? null, 3);
        $canonical = url('/proyectos/' . rawurlencode((string) $project['slug']));

        $this->view('public/projects/show', [
            'pageTitle' => $project['meta_title'] ?: $project['title'],
            'metaDescription' => $project['meta_description'] ?: ($project['short_description'] ?? ''),
            'canonicalUrl' => $canonical,
            'breadcrumbs' => [
                ['name' => 'Inicio', 'url' => url('/')],
                ['name' => 'Proyectos', 'url' => url('/proyectos')],
                ['name' => (string) $project['title'], 'url' => $canonical],
            ],
            'project' => $project,
            'gallery' => $gallery,
            'features' => $features,
            'related' => $related,
            'ogImage' => $project['cover_image'] ?? null,
        ]);
    }

    public function contact(string $slug): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            flash_set_old($_POST);
            $this->redirect(url('/proyectos/' . rawurlencode($slug) . '?err=csrf'));
            return;
        }
        if (!empty($_POST['website'])) {
            $this->redirect(url('/proyectos/' . rawurlencode($slug)));
            return;
        }

        $project = Project::findBySlug($slug);
        if (!$project) {
            http_response_code(404);
            return;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));

        if ($name === '' || $email === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash_set_old($_POST);
            $this->redirect(url('/proyectos/' . rawurlencode($slug) . '?err=validacion'));
            return;
        }

        ContactMessage::create([
            'project_id' => (int) $project['id'],
            'name' => $name,
            'email' => $email,
            'phone' => $phone ?: null,
            'message' => $message,
            'source' => 'project',
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        flash_clear_old();
        $this->redirect(url('/proyectos/' . rawurlencode($slug) . '?ok=1'));
    }
}
