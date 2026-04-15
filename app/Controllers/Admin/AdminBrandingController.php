<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Helpers\Upload;
use App\Models\Branding;

final class AdminBrandingController extends Controller
{
    public function edit(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $this->view('admin/branding/edit', ['branding' => Branding::get()]);
    }

    public function update(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $cfg = app_config();
            Session::start($cfg['session_name']);
            $_SESSION['flash_error'] = 'Token inválido';
            $this->redirect(url('/admin/branding'));
            return;
        }

        $current = Branding::get();

        $primaryLogo = $current['primary_logo'];
        $secondaryLogo = $current['secondary_logo'];
        $favicon = $current['favicon'];

        if (!empty($_FILES['primary_logo']['tmp_name'])) {
            $up = Upload::image($_FILES['primary_logo'], 'branding');
            if ($up['ok'] && isset($up['path'])) {
                $primaryLogo = $up['path'];
            }
        }
        if (!empty($_FILES['secondary_logo']['tmp_name'])) {
            $up = Upload::image($_FILES['secondary_logo'], 'branding');
            if ($up['ok'] && isset($up['path'])) {
                $secondaryLogo = $up['path'];
            }
        }
        if (!empty($_FILES['favicon']['tmp_name'])) {
            $up = Upload::image($_FILES['favicon'], 'branding');
            if ($up['ok'] && isset($up['path'])) {
                $favicon = $up['path'];
            }
        }

        Branding::save([
            'site_name' => trim((string) ($_POST['site_name'] ?? '')),
            'tagline' => trim((string) ($_POST['tagline'] ?? '')),
            'primary_logo' => $primaryLogo,
            'secondary_logo' => $secondaryLogo,
            'favicon' => $favicon,
            'primary_font' => trim((string) ($_POST['primary_font'] ?? 'Montserrat')),
            'secondary_font' => trim((string) ($_POST['secondary_font'] ?? 'Montserrat')),
            'custom_font_css_url' => trim((string) ($_POST['custom_font_css_url'] ?? '')) ?: null,
            'primary_color' => trim((string) ($_POST['primary_color'] ?? '#0f2744')),
            'secondary_color' => trim((string) ($_POST['secondary_color'] ?? '#f5f3ef')),
            'accent_color' => trim((string) ($_POST['accent_color'] ?? '#c9a962')),
            'button_color' => trim((string) ($_POST['button_color'] ?? '#0f2744')),
            'link_color' => trim((string) ($_POST['link_color'] ?? '#0f2744')),
            'footer_color' => trim((string) ($_POST['footer_color'] ?? '#0a1a2e')),
        ]);

        $cfg = app_config();
        Session::start($cfg['session_name']);
        $_SESSION['flash_success'] = 'Branding actualizado';
        $this->redirect(url('/admin/branding'));
    }
}
