<?php

declare(strict_types=1);

namespace App\Core;

final class View
{
    private static bool $adminLayout = false;

    public static function setAdminLayout(bool $v): void
    {
        self::$adminLayout = $v;
    }

    public static function render(string $template, array $data = [], bool $useLayout = true): void
    {
        $base = dirname(__DIR__, 2) . '/app/Views/';
        $file = $base . $template . '.php';
        if (!is_file($file)) {
            http_response_code(500);
            echo 'Vista no encontrada.';
            return;
        }

        extract($data, EXTR_SKIP);
        ob_start();
        include $file;
        $slotContent = ob_get_clean();

        if (!$useLayout) {
            echo $slotContent;
            return;
        }

        $layout = self::$adminLayout
            ? $base . 'layouts/admin.php'
            : $base . 'layouts/public.php';
        if (!is_file($layout)) {
            echo $slotContent;
            return;
        }
        $content = $slotContent;
        include $layout;
    }
}
