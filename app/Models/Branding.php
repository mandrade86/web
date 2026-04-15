<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Branding
{
    public static function get(): array
    {
        $pdo = Database::connection();
        $row = $pdo->query('SELECT * FROM branding_settings WHERE id = 1')->fetch();
        if (!$row) {
            return self::defaults();
        }
        return array_merge(self::defaults(), $row);
    }

    public static function defaults(): array
    {
        return [
            'id' => 1,
            'site_name' => 'Lares Inmobiliaria',
            'tagline' => 'Construimos espacios para tu próxima historia',
            'primary_logo' => null,
            'secondary_logo' => null,
            'favicon' => null,
            'primary_font' => 'Montserrat',
            'secondary_font' => 'Montserrat',
            'custom_font_css_url' => null,
            'primary_color' => '#0f2744',
            'secondary_color' => '#f5f3ef',
            'accent_color' => '#c9a962',
            'button_color' => '#0f2744',
            'link_color' => '#0f2744',
            'footer_color' => '#0a1a2e',
        ];
    }

    public static function save(array $data): void
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'UPDATE branding_settings SET
                site_name = ?, tagline = ?, primary_logo = ?, secondary_logo = ?, favicon = ?,
                primary_font = ?, secondary_font = ?, custom_font_css_url = ?,
                primary_color = ?, secondary_color = ?, accent_color = ?, button_color = ?,
                link_color = ?, footer_color = ?
             WHERE id = 1'
        );
        $st->execute([
            $data['site_name'],
            $data['tagline'] ?? null,
            $data['primary_logo'] ?? null,
            $data['secondary_logo'] ?? null,
            $data['favicon'] ?? null,
            $data['primary_font'],
            $data['secondary_font'],
            $data['custom_font_css_url'] ?? null,
            $data['primary_color'],
            $data['secondary_color'],
            $data['accent_color'],
            $data['button_color'],
            $data['link_color'],
            $data['footer_color'],
        ]);
    }
}
