<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\Branding;
use App\Models\SiteSettings;

abstract class Controller
{
    protected function view(string $template, array $data = [], bool $useLayout = true): void
    {
        $data = array_merge([
            'branding' => Branding::get(),
            'settings' => SiteSettings::get(),
        ], $data);
        View::render($template, $data, $useLayout);
    }

    protected function redirect(string $url, int $code = 302): never
    {
        header('Location: ' . $url, true, $code);
        exit;
    }

    protected function json(array $data, int $code = 200): never
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
