<?php

declare(strict_types=1);

namespace App\Controllers\Public;

use App\Core\Controller;
use App\Models\HomeGallery;
use App\Models\HomeSection;
use App\Models\Project;

final class HomeController extends Controller
{
    public function index(): void
    {
        $sections = HomeSection::allKeyed();
        $gallery = HomeGallery::active();
        $featured = Project::featured(8);

        $this->view('public/home', [
            'pageTitle' => null,
            'metaDescription' => null,
            'canonicalUrl' => url('/'),
            'sections' => $sections,
            'homeGallery' => $gallery,
            'featuredProjects' => $featured,
        ]);
    }
}
