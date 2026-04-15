<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class HomeSection
{
    /** @return array<string, array<string,mixed>> */
    public static function allKeyed(): array
    {
        $pdo = Database::connection();
        $rows = $pdo->query('SELECT * FROM home_sections ORDER BY sort_order ASC')->fetchAll();
        $out = [];
        foreach ($rows as $r) {
            $out[$r['section_key']] = $r;
        }
        return $out;
    }

    public static function upsert(string $key, array $data): void
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('SELECT id FROM home_sections WHERE section_key = ?');
        $st->execute([$key]);
        $id = $st->fetchColumn();
        if ($id) {
            $u = $pdo->prepare(
                'UPDATE home_sections SET title=?, subtitle=?, body=?, image_path=?, cta_primary_label=?, cta_primary_url=?, cta_secondary_label=?, cta_secondary_url=?, commercial_cards_json=?, sort_order=?, is_active=? WHERE section_key=?'
            );
            $u->execute([
                $data['title'] ?? null,
                $data['subtitle'] ?? null,
                $data['body'] ?? null,
                $data['image_path'] ?? null,
                $data['cta_primary_label'] ?? null,
                $data['cta_primary_url'] ?? null,
                $data['cta_secondary_label'] ?? null,
                $data['cta_secondary_url'] ?? null,
                $data['commercial_cards_json'] ?? null,
                (int) ($data['sort_order'] ?? 0),
                (int) ($data['is_active'] ?? 1),
                $key,
            ]);
        } else {
            $i = $pdo->prepare(
                'INSERT INTO home_sections (section_key, title, subtitle, body, image_path, cta_primary_label, cta_primary_url, cta_secondary_label, cta_secondary_url, commercial_cards_json, sort_order, is_active)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?)'
            );
            $i->execute([
                $key,
                $data['title'] ?? null,
                $data['subtitle'] ?? null,
                $data['body'] ?? null,
                $data['image_path'] ?? null,
                $data['cta_primary_label'] ?? null,
                $data['cta_primary_url'] ?? null,
                $data['cta_secondary_label'] ?? null,
                $data['cta_secondary_url'] ?? null,
                $data['commercial_cards_json'] ?? null,
                (int) ($data['sort_order'] ?? 0),
                (int) ($data['is_active'] ?? 1),
            ]);
        }
    }
}
