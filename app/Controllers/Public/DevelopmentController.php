<?php

declare(strict_types=1);

namespace App\Controllers\Public;

use App\Core\Controller;
use App\Models\Development;

final class DevelopmentController extends Controller
{
    public function index(): void
    {
        $items = Development::published();
        $this->view('public/developments/index', [
            'pageTitle' => 'Desarrollos',
            'metaDescription' => 'Torres, residenciales y complejos desarrollados por nuestro equipo.',
            'canonicalUrl' => url('/desarrollos'),
            'developments' => $items,
        ]);
    }

    public function show(string $slug): void
    {
        $d = Development::findBySlug($slug);
        if (!$d || !(int) $d['is_published']) {
            http_response_code(404);
            $this->view('public/errors/404', [
                'pageTitle' => 'No encontrado',
                'metaRobots' => 'noindex, follow',
            ]);
            return;
        }
        $canonical = url('/desarrollos/' . rawurlencode((string) $d['slug']));
        $this->view('public/developments/show', [
            'pageTitle' => $d['meta_title'] ?: $d['title'],
            'metaDescription' => $d['meta_description'] ?: ($d['short_description'] ?? ''),
            'canonicalUrl' => $canonical,
            'breadcrumbs' => [
                ['name' => 'Inicio', 'url' => url('/')],
                ['name' => 'Desarrollos', 'url' => url('/desarrollos')],
                ['name' => (string) $d['title'], 'url' => $canonical],
            ],
            'development' => $d,
            'ogImage' => $d['cover_image'] ?? null,
        ]);
    }
}
