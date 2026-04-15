<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class ProjectGallery
{
    /** @return array<int, array<string,mixed>> */
    public static function forProject(int $projectId): array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'SELECT * FROM project_gallery WHERE project_id = ? AND is_active = 1 ORDER BY sort_order ASC, id ASC'
        );
        $st->execute([$projectId]);
        return $st->fetchAll();
    }

    /** @return array<int, array<string,mixed>> */
    public static function allForProjectAdmin(int $projectId): array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('SELECT * FROM project_gallery WHERE project_id = ? ORDER BY sort_order ASC, id ASC');
        $st->execute([$projectId]);
        return $st->fetchAll();
    }

    public static function create(int $projectId, string $path, ?string $caption, int $sort): int
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'INSERT INTO project_gallery (project_id, image_path, caption, sort_order, is_active) VALUES (?,?,?,?,1)'
        );
        $st->execute([$projectId, $path, $caption, $sort]);
        return (int) $pdo->lastInsertId();
    }

    public static function delete(int $id): void
    {
        $pdo = Database::connection();
        $pdo->prepare('DELETE FROM project_gallery WHERE id = ?')->execute([$id]);
    }

    public static function updateMeta(int $id, array $data): void
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('UPDATE project_gallery SET caption = ?, sort_order = ?, is_active = ? WHERE id = ?');
        $st->execute([
            $data['caption'] ?? null,
            (int) ($data['sort_order'] ?? 0),
            (int) ($data['is_active'] ?? 1),
            $id,
        ]);
    }
}
