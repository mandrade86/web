<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Page
{
    public static function getBySlug(string $slug): ?array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('SELECT * FROM pages WHERE slug = ? LIMIT 1');
        $st->execute([$slug]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public static function save(string $slug, array $data): void
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('SELECT id FROM pages WHERE slug = ?');
        $st->execute([$slug]);
        $id = $st->fetchColumn();
        if ($id) {
            $u = $pdo->prepare(
                'UPDATE pages SET title=?, hero_image=?, mission=?, vision=?, values_text=?, history=?, body=?, meta_title=?, meta_description=? WHERE slug=?'
            );
            $u->execute([
                $data['title'],
                $data['hero_image'] ?? null,
                $data['mission'] ?? null,
                $data['vision'] ?? null,
                $data['values_text'] ?? null,
                $data['history'] ?? null,
                $data['body'] ?? null,
                $data['meta_title'] ?? null,
                $data['meta_description'] ?? null,
                $slug,
            ]);
        } else {
            $i = $pdo->prepare(
                'INSERT INTO pages (slug, title, hero_image, mission, vision, values_text, history, body, meta_title, meta_description)
                 VALUES (?,?,?,?,?,?,?,?,?,?)'
            );
            $i->execute([
                $slug,
                $data['title'],
                $data['hero_image'] ?? null,
                $data['mission'] ?? null,
                $data['vision'] ?? null,
                $data['values_text'] ?? null,
                $data['history'] ?? null,
                $data['body'] ?? null,
                $data['meta_title'] ?? null,
                $data['meta_description'] ?? null,
            ]);
        }
    }
}
