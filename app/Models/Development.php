<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Development
{
    /** @return array<int, array<string,mixed>> */
    public static function published(): array
    {
        $pdo = Database::connection();
        return $pdo->query(
            'SELECT * FROM developments WHERE is_published = 1 ORDER BY sort_order ASC, id DESC'
        )->fetchAll();
    }

    /** @return array<int, array<string,mixed>> */
    public static function all(): array
    {
        $pdo = Database::connection();
        return $pdo->query('SELECT * FROM developments ORDER BY sort_order ASC, id DESC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('SELECT * FROM developments WHERE id = ?');
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public static function findBySlug(string $slug): ?array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('SELECT * FROM developments WHERE slug = ? LIMIT 1');
        $st->execute([$slug]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'INSERT INTO developments (title, slug, city, location, type, short_description, description, cover_image, status, sort_order, is_published, meta_title, meta_description)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)'
        );
        $st->execute([
            $data['title'],
            $data['slug'],
            $data['city'] ?? null,
            $data['location'] ?? null,
            $data['type'] ?? null,
            $data['short_description'] ?? null,
            $data['description'] ?? null,
            $data['cover_image'] ?? null,
            $data['status'] ?? null,
            (int) ($data['sort_order'] ?? 0),
            (int) ($data['is_published'] ?? 1),
            $data['meta_title'] ?? null,
            $data['meta_description'] ?? null,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'UPDATE developments SET title=?, slug=?, city=?, location=?, type=?, short_description=?, description=?, cover_image=?, status=?, sort_order=?, is_published=?, meta_title=?, meta_description=? WHERE id=?'
        );
        $st->execute([
            $data['title'],
            $data['slug'],
            $data['city'] ?? null,
            $data['location'] ?? null,
            $data['type'] ?? null,
            $data['short_description'] ?? null,
            $data['description'] ?? null,
            $data['cover_image'] ?? null,
            $data['status'] ?? null,
            (int) ($data['sort_order'] ?? 0),
            (int) ($data['is_published'] ?? 1),
            $data['meta_title'] ?? null,
            $data['meta_description'] ?? null,
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $pdo = Database::connection();
        $pdo->prepare('DELETE FROM developments WHERE id = ?')->execute([$id]);
    }

    /** @return array<int, array{slug: string, updated_at: string|null}> */
    public static function sitemapPublishedRows(): array
    {
        $pdo = Database::connection();
        return $pdo->query(
            'SELECT slug, updated_at FROM developments WHERE is_published = 1 ORDER BY id ASC'
        )->fetchAll();
    }
}
