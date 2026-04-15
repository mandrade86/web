<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class SiteSettings
{
    public static function get(): array
    {
        $pdo = Database::connection();
        $row = $pdo->query('SELECT * FROM site_settings WHERE id = 1')->fetch();
        if (!$row) {
            return self::defaults();
        }
        return array_merge(self::defaults(), $row);
    }

    public static function defaults(): array
    {
        return [
            'id' => 1,
            'contact_email' => null,
            'contact_phone' => null,
            'whatsapp_number' => null,
            'whatsapp_default_message' => null,
            'whatsapp_float_enabled' => 1,
            'whatsapp_on_projects' => 1,
            'whatsapp_on_contact' => 1,
            'address' => null,
            'google_maps_embed' => null,
            'facebook_url' => null,
            'instagram_url' => null,
            'linkedin_url' => null,
            'youtube_url' => null,
            'site_description' => null,
            'contact_hours' => null,
            'maintenance_mode' => 0,
            'maintenance_message' => null,
        ];
    }

    public static function save(array $data): void
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'UPDATE site_settings SET
                contact_email = ?, contact_phone = ?, whatsapp_number = ?, whatsapp_default_message = ?,
                whatsapp_float_enabled = ?, whatsapp_on_projects = ?, whatsapp_on_contact = ?,
                address = ?, google_maps_embed = ?,
                facebook_url = ?, instagram_url = ?, linkedin_url = ?, youtube_url = ?,
                site_description = ?, contact_hours = ?,
                maintenance_mode = ?, maintenance_message = ?
             WHERE id = 1'
        );
        $st->execute([
            $data['contact_email'] ?? null,
            $data['contact_phone'] ?? null,
            $data['whatsapp_number'] ?? null,
            $data['whatsapp_default_message'] ?? null,
            (int) ($data['whatsapp_float_enabled'] ?? 0),
            (int) ($data['whatsapp_on_projects'] ?? 0),
            (int) ($data['whatsapp_on_contact'] ?? 0),
            $data['address'] ?? null,
            $data['google_maps_embed'] ?? null,
            $data['facebook_url'] ?? null,
            $data['instagram_url'] ?? null,
            $data['linkedin_url'] ?? null,
            $data['youtube_url'] ?? null,
            $data['site_description'] ?? null,
            $data['contact_hours'] ?? null,
            (int) ($data['maintenance_mode'] ?? 0),
            $data['maintenance_message'] ?? null,
        ]);
    }
}
