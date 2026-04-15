<?php

declare(strict_types=1);

namespace App\Controllers\Public;

use App\Core\Controller;
use App\Models\Page;
use App\Models\TeamMember;

final class PageController extends Controller
{
    public function about(): void
    {
        $page = Page::getBySlug('nosotros');
        $canonical = url('/nosotros');
        $this->view('public/pages/about', [
            'pageTitle' => $page['meta_title'] ?? ($page['title'] ?? 'Nosotros'),
            'metaDescription' => $page['meta_description'] ?? '',
            'canonicalUrl' => $canonical,
            'breadcrumbs' => [
                ['name' => 'Inicio', 'url' => url('/')],
                ['name' => $page['title'] ?? 'Nosotros', 'url' => $canonical],
            ],
            'page' => $page,
            'ogImage' => $page['hero_image'] ?? null,
        ]);
    }

    public function team(): void
    {
        $members = TeamMember::active();
        $this->view('public/pages/team', [
            'pageTitle' => 'Conocer al equipo',
            'metaDescription' => 'Profesionales detrás de cada desarrollo Lares.',
            'canonicalUrl' => url('/equipo'),
            'members' => $members,
        ]);
    }
}
