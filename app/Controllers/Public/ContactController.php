<?php

declare(strict_types=1);

namespace App\Controllers\Public;

use App\Core\Controller;
use App\Core\Csrf;
use App\Models\ContactMessage;
use App\Models\Page;

final class ContactController extends Controller
{
    public function index(): void
    {
        $page = Page::getBySlug('contacto');
        $this->view('public/pages/contact', [
            'pageTitle' => $page['meta_title'] ?? 'Contacto',
            'metaDescription' => $page['meta_description'] ?? '',
            'canonicalUrl' => url('/contacto'),
            'page' => $page,
        ]);
    }

    public function submit(): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            flash_set_old($_POST);
            $this->redirect(url('/contacto?err=csrf'));
            return;
        }
        if (!empty($_POST['website'])) {
            $this->redirect(url('/contacto'));
            return;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));

        if ($name === '' || $email === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash_set_old($_POST);
            $this->redirect(url('/contacto?err=validacion'));
            return;
        }

        ContactMessage::create([
            'project_id' => null,
            'name' => $name,
            'email' => $email,
            'phone' => $phone ?: null,
            'message' => $message,
            'source' => 'contact',
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        flash_clear_old();
        $this->redirect(url('/contacto?ok=1'));
    }
}
