<?php

declare(strict_types=1);

namespace App\Controllers\Public;

use App\Models\BlogPost;
use App\Models\Development;
use App\Models\Project;

final class SeoController
{
    public function robots(): never
    {
        header('Content-Type: text/plain; charset=utf-8');
        $map = url('/sitemap.xml');
        echo "User-agent: *\nAllow: /\n\nDisallow: /admin/\n\nSitemap: {$map}\n";
        exit;
    }

    public function sitemap(): never
    {
        header('Content-Type: application/xml; charset=utf-8');

        $base = rtrim(url('/'), '/');
        $lines = [];
        $lines[] = '<?xml version="1.0" encoding="UTF-8"?>';
        $lines[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        $add = static function (string $loc, string $changefreq, string $priority, ?string $lastmod) use (&$lines): void {
            $locEsc = htmlspecialchars($loc, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $row = '  <url><loc>' . $locEsc . '</loc>';
            if ($lastmod !== null && $lastmod !== '') {
                $row .= '<lastmod>' . htmlspecialchars($lastmod, ENT_XML1, 'UTF-8') . '</lastmod>';
            }
            $row .= '<changefreq>' . $changefreq . '</changefreq><priority>' . $priority . '</priority></url>';
            $lines[] = $row;
        };

        $mod = static function (?string $dt): ?string {
            if ($dt === null || $dt === '') {
                return null;
            }
            $t = strtotime($dt);
            return $t ? date('c', $t) : null;
        };

        $add($base . '/', 'weekly', '1.0', null);
        foreach (
            [
                ['/proyectos', 'weekly', '0.9'],
                ['/desarrollos', 'weekly', '0.85'],
                ['/blog', 'weekly', '0.85'],
                ['/nosotros', 'monthly', '0.7'],
                ['/equipo', 'monthly', '0.65'],
                ['/contacto', 'monthly', '0.75'],
            ] as $row
        ) {
            $add($base . $row[0], $row[1], $row[2], null);
        }

        foreach (Project::sitemapRows() as $r) {
            $slug = (string) ($r['slug'] ?? '');
            if ($slug === '') {
                continue;
            }
            $add($base . '/proyectos/' . rawurlencode($slug), 'weekly', '0.8', $mod($r['updated_at'] ?? null));
        }

        foreach (Development::sitemapPublishedRows() as $r) {
            $slug = (string) ($r['slug'] ?? '');
            if ($slug === '') {
                continue;
            }
            $add($base . '/desarrollos/' . rawurlencode($slug), 'weekly', '0.75', $mod($r['updated_at'] ?? null));
        }

        foreach (BlogPost::sitemapRows() as $r) {
            $slug = (string) ($r['slug'] ?? '');
            if ($slug === '') {
                continue;
            }
            $add($base . '/blog/' . rawurlencode($slug), 'monthly', '0.7', $mod($r['m'] ?? null));
        }

        $lines[] = '</urlset>';
        echo implode("\n", $lines);
        exit;
    }
}
