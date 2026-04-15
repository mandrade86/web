<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Helpers\Upload;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;

final class AdminBlogController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $this->view('admin/blog/index', ['posts' => BlogPost::allAdmin()]);
    }

    public function create(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $this->view('admin/blog/form', [
            'post' => null,
            'categories' => BlogCategory::all(),
            'tags' => BlogTag::all(),
        ]);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->redirErr('/admin/blog/create');
            return;
        }
        $user = Auth::user();
        $slug = trim((string) ($_POST['slug'] ?? '')) ?: slugify((string) ($_POST['title'] ?? ''));
        $data = $this->collect($slug, $user ? (int) $user['id'] : null);
        $id = BlogPost::create($data);
        $this->syncTags($id);
        $this->uploadFeatured($id);
        $this->redirOk('/admin/blog/' . $id . '/edit');
    }

    public function edit(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $post = BlogPost::find((int) $id);
        if (!$post) {
            http_response_code(404);
            return;
        }
        $tagIds = array_column(BlogPost::tagsForPost((int) $post['id']), 'id');
        $this->view('admin/blog/form', [
            'post' => $post,
            'categories' => BlogCategory::all(),
            'tags' => BlogTag::all(),
            'selectedTags' => $tagIds,
        ]);
    }

    public function update(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->redirErr('/admin/blog/' . $id . '/edit');
            return;
        }
        $post = BlogPost::find((int) $id);
        if (!$post) {
            http_response_code(404);
            return;
        }
        $slug = trim((string) ($_POST['slug'] ?? '')) ?: slugify((string) ($_POST['title'] ?? ''));
        $authorId = (int) ($post['author_id'] ?? 0) ?: (Auth::user() ? (int) Auth::user()['id'] : null);
        $data = $this->collect($slug, $authorId);
        BlogPost::update((int) $post['id'], $data);
        $this->syncTags((int) $post['id']);
        $this->uploadFeatured((int) $post['id']);
        $this->redirOk('/admin/blog/' . $id . '/edit');
    }

    public function destroy(string $id): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $this->redirErr('/admin/blog');
            return;
        }
        BlogPost::delete((int) $id);
        $this->redirOk('/admin/blog');
    }

    /** @return array<string, mixed> */
    private function collect(string $slug, ?int $authorId): array
    {
        $status = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';
        $pub = trim((string) ($_POST['published_at'] ?? ''));
        if ($pub !== '') {
            $pub = str_replace('T', ' ', $pub);
            if (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $pub)) {
                $pub .= ':00';
            }
        }
        return [
            'category_id' => ($_POST['category_id'] ?? '') !== '' ? (int) $_POST['category_id'] : null,
            'author_id' => $authorId && $authorId > 0 ? $authorId : null,
            'title' => trim((string) ($_POST['title'] ?? '')),
            'slug' => $slug,
            'excerpt' => $_POST['excerpt'] ?? null,
            'body' => (string) ($_POST['body'] ?? ''),
            'featured_image' => trim((string) ($_POST['featured_image'] ?? '')) ?: null,
            'status' => $status,
            'published_at' => $pub !== '' ? $pub : null,
            'meta_title' => trim((string) ($_POST['meta_title'] ?? '')) ?: null,
            'meta_description' => trim((string) ($_POST['meta_description'] ?? '')) ?: null,
        ];
    }

    private function syncTags(int $postId): void
    {
        $ids = $_POST['tag_ids'] ?? [];
        if (!is_array($ids)) {
            $ids = [];
        }
        $ids = array_map('intval', $ids);
        BlogPost::syncTags($postId, $ids);
    }

    private function uploadFeatured(int $postId): void
    {
        if (empty($_FILES['featured_upload']['tmp_name'])) {
            return;
        }
        $up = Upload::image($_FILES['featured_upload'], 'blog');
        if ($up['ok'] && isset($up['path'])) {
            $post = BlogPost::find($postId);
            if ($post) {
                BlogPost::update($postId, array_merge($this->rowToInput($post), ['featured_image' => $up['path']]));
            }
        }
    }

    /** @return array<string, mixed> */
    private function rowToInput(array $post): array
    {
        return [
            'category_id' => $post['category_id'] ? (int) $post['category_id'] : null,
            'author_id' => $post['author_id'] ? (int) $post['author_id'] : null,
            'title' => $post['title'],
            'slug' => $post['slug'],
            'excerpt' => $post['excerpt'],
            'body' => $post['body'],
            'featured_image' => $post['featured_image'],
            'status' => $post['status'],
            'published_at' => $post['published_at'],
            'meta_title' => $post['meta_title'],
            'meta_description' => $post['meta_description'],
        ];
    }

    private function redirOk(string $path): never
    {
        $c = app_config();
        Session::start($c['session_name']);
        $_SESSION['flash_success'] = 'Guardado';
        $this->redirect(url($path));
    }

    private function redirErr(string $path): never
    {
        $c = app_config();
        Session::start($c['session_name']);
        $_SESSION['flash_error'] = 'Error';
        $this->redirect(url($path));
    }
}
