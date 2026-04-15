<?php

declare(strict_types=1);

namespace App\Controllers\Public;

use App\Core\Controller;
use App\Models\BlogPost;
use App\Models\Branding;

final class BlogController extends Controller
{
    public function index(): void
    {
        $posts = BlogPost::published(24, 0);
        $this->view('public/blog/index', [
            'pageTitle' => 'Blog',
            'metaDescription' => 'Noticias, tendencias e inversión inmobiliaria en Honduras.',
            'canonicalUrl' => url('/blog'),
            'posts' => $posts,
        ]);
    }

    public function show(string $slug): void
    {
        $post = BlogPost::findBySlug($slug);
        if (!$post) {
            http_response_code(404);
            $this->view('public/errors/404', [
                'pageTitle' => 'No encontrado',
                'metaRobots' => 'noindex, follow',
            ]);
            return;
        }
        $tags = BlogPost::tagsForPost((int) $post['id']);
        $brand = Branding::get();
        $canonical = url('/blog/' . rawurlencode((string) $post['slug']));
        $pub = $post['published_at'] ?? $post['created_at'];
        $mod = $post['updated_at'] ?? $pub;
        $pubIso = $pub ? date('c', strtotime((string) $pub)) : null;
        $modIso = $mod ? date('c', strtotime((string) $mod)) : null;
        $desc = trim((string) ($post['meta_description'] ?: ($post['excerpt'] ?? '')));
        $schemaArticle = [
            '@type' => 'Article',
            'headline' => (string) $post['title'],
            'description' => $desc,
            'datePublished' => $pubIso,
            'dateModified' => $modIso,
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $canonical . '#webpage',
            ],
            'author' => [
                '@type' => 'Organization',
                'name' => (string) ($brand['site_name'] ?? 'Lares Inmobiliaria'),
            ],
        ];
        if (!empty($post['featured_image'])) {
            $schemaArticle['image'] = [upload_url((string) $post['featured_image'])];
        }

        $this->view('public/blog/show', [
            'pageTitle' => $post['meta_title'] ?: $post['title'],
            'metaDescription' => $post['meta_description'] ?: ($post['excerpt'] ?? ''),
            'canonicalUrl' => $canonical,
            'ogType' => 'article',
            'articlePublishedAt' => $pubIso,
            'articleModifiedAt' => $modIso,
            'breadcrumbs' => [
                ['name' => 'Inicio', 'url' => url('/')],
                ['name' => 'Blog', 'url' => url('/blog')],
                ['name' => (string) $post['title'], 'url' => $canonical],
            ],
            'schemaArticle' => $schemaArticle,
            'post' => $post,
            'tags' => $tags,
            'ogImage' => $post['featured_image'] ?? null,
        ]);
    }
}
