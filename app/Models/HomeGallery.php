<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class HomeGallery
{
    /** @return array<int, array<string,mixed>> */
    public static function active(): array
    {
        $pdo = Database::connection();
        return $pdo->query(
            'SELECT * FROM home_gallery WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
        )->fetchAll();
    }

    /** @return array<int, array<string,mixed>> */
    public static function all(): array
    {
        $pdo = Database::connection();
        return $pdo->query('SELECT * FROM home_gallery ORDER BY sort_order ASC, id ASC')->fetchAll();
    }

    public static function create(string $path, ?string $caption, int $sort, bool $featured): int
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'INSERT INTO home_gallery (image_path, caption, sort_order, is_active, is_featured) VALUES (?,?,?,?,1)'
        );
        $st->execute([$path, $caption, $sort, $featured ? 1 : 0]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'UPDATE home_gallery SET caption=?, sort_order=?, is_active=?, is_featured=? WHERE id=?'
        );
        $st->execute([
            $data['caption'] ?? null,
            (int) ($data['sort_order'] ?? 0),
            (int) ($data['is_active'] ?? 1),
            (int) ($data['is_featured'] ?? 0),
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $pdo = Database::connection();
        $pdo->prepare('DELETE FROM home_gallery WHERE id = ?')->execute([$id]);
    }
}
