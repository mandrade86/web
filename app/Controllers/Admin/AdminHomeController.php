<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Helpers\Upload;
use App\Models\HomeGallery;
use App\Models\HomeSection;

final class AdminHomeController extends Controller
{
    public function edit(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);

        $sections = HomeSection::allKeyed();
        $gallery = HomeGallery::all();

        $defaults = [
            'hero' => ['sort_order' => 10, 'title' => '', 'subtitle' => '', 'body' => '', 'image_path' => '', 'cta_primary_label' => '', 'cta_primary_url' => '', 'cta_secondary_label' => '', 'cta_secondary_url' => '', 'is_active' => 1],
            'featured_intro' => ['sort_order' => 20],
            'commercial' => ['sort_order' => 40],
            'institutional' => ['sort_order' => 50],
            'contact_cta' => ['sort_order' => 60],
        ];
        foreach ($defaults as $k => $def) {
            if (!isset($sections[$k])) {
                $sections[$k] = array_merge([
                    'section_key' => $k,
                    'title' => null,
                    'subtitle' => null,
                    'body' => null,
                    'image_path' => null,
                    'cta_primary_label' => null,
                    'cta_primary_url' => null,
                    'cta_secondary_label' => null,
                    'cta_secondary_url' => null,
                    'commercial_cards_json' => null,
                    'sort_order' => $def['sort_order'],
                    'is_active' => 1,
                ], $def);
            }
        }

        $this->view('admin/home/edit', [
            'sections' => $sections,
            'gallery' => $gallery,
        ]);
    }

    public function update(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $cfg = app_config();
            Session::start($cfg['session_name']);
            $_SESSION['flash_error'] = 'Token inválido';
            $this->redirect(url('/admin/home'));
            return;
        }

        $keys = ['hero', 'featured_intro', 'commercial', 'institutional', 'contact_cta'];
        foreach ($keys as $key) {
            $prefix = 'section_' . $key . '_';
            $data = [
                'title' => $_POST[$prefix . 'title'] ?? null,
                'subtitle' => $_POST[$prefix . 'subtitle'] ?? null,
                'body' => $_POST[$prefix . 'body'] ?? null,
                'image_path' => $_POST[$prefix . 'image_path'] ?? null,
                'cta_primary_label' => $_POST[$prefix . 'cta_primary_label'] ?? null,
                'cta_primary_url' => $_POST[$prefix . 'cta_primary_url'] ?? null,
                'cta_secondary_label' => $_POST[$prefix . 'cta_secondary_label'] ?? null,
                'cta_secondary_url' => $_POST[$prefix . 'cta_secondary_url'] ?? null,
                'commercial_cards_json' => $_POST[$prefix . 'commercial_cards_json'] ?? null,
                'sort_order' => (int) ($_POST[$prefix . 'sort_order'] ?? 0),
                'is_active' => isset($_POST[$prefix . 'is_active']) ? 1 : 0,
            ];

            if (!empty($_FILES[$key . '_image']['tmp_name'])) {
                $up = Upload::image($_FILES[$key . '_image'], 'home');
                if ($up['ok'] && isset($up['path'])) {
                    $data['image_path'] = $up['path'];
                }
            }

            HomeSection::upsert($key, $data);
        }

        if (!empty($_FILES['gallery_new']['tmp_name']) && is_array($_FILES['gallery_new']['tmp_name'])) {
            $files = $_FILES['gallery_new'];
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
                $up = Upload::image($file, 'home_gallery');
                if ($up['ok'] && isset($up['path'])) {
                    HomeGallery::create($up['path'], null, 0, false);
                }
            }
        }

        foreach (HomeGallery::all() as $g) {
            $id = (int) $g['id'];
            HomeGallery::update($id, [
                'caption' => $_POST['gallery_caption'][$id] ?? $g['caption'],
                'sort_order' => (int) ($_POST['gallery_sort'][$id] ?? $g['sort_order']),
                'is_active' => isset($_POST['gallery_active'][$id]) ? 1 : 0,
                'is_featured' => isset($_POST['gallery_featured'][$id]) ? 1 : 0,
            ]);
        }

        $cfg = app_config();
        Session::start($cfg['session_name']);
        $_SESSION['flash_success'] = 'Página de inicio actualizada';
        $this->redirect(url('/admin/home'));
    }
}
