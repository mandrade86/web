<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Models\SiteSettings;

final class AdminSettingsController extends Controller
{
    public function edit(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        $this->view('admin/settings/edit', ['settings' => SiteSettings::get()]);
    }

    public function update(): void
    {
        Auth::requireAdmin();
        View::setAdminLayout(true);
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            $cfg = app_config();
            Session::start($cfg['session_name']);
            $_SESSION['flash_error'] = 'Token inválido';
            $this->redirect(url('/admin/settings'));
            return;
        }

        SiteSettings::save([
            'contact_email' => $_POST['contact_email'] ?? null,
            'contact_phone' => $_POST['contact_phone'] ?? null,
            'whatsapp_number' => $_POST['whatsapp_number'] ?? null,
            'whatsapp_default_message' => $_POST['whatsapp_default_message'] ?? null,
            'whatsapp_float_enabled' => isset($_POST['whatsapp_float_enabled']) ? 1 : 0,
            'whatsapp_on_projects' => isset($_POST['whatsapp_on_projects']) ? 1 : 0,
            'whatsapp_on_contact' => isset($_POST['whatsapp_on_contact']) ? 1 : 0,
            'address' => $_POST['address'] ?? null,
            'google_maps_embed' => $_POST['google_maps_embed'] ?? null,
            'facebook_url' => $_POST['facebook_url'] ?? null,
            'instagram_url' => $_POST['instagram_url'] ?? null,
            'linkedin_url' => $_POST['linkedin_url'] ?? null,
            'youtube_url' => $_POST['youtube_url'] ?? null,
            'site_description' => $_POST['site_description'] ?? null,
            'contact_hours' => $_POST['contact_hours'] ?? null,
            'maintenance_mode' => isset($_POST['maintenance_mode']) ? 1 : 0,
            'maintenance_message' => $_POST['maintenance_message'] ?? null,
        ]);

        $cfg = app_config();
        Session::start($cfg['session_name']);
        $_SESSION['flash_success'] = 'Configuración guardada';
        $this->redirect(url('/admin/settings'));
    }
}
