<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class ProjectFeature
{
    /** @return array<int, array<string,mixed>> */
    public static function forProject(int $projectId): array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('SELECT * FROM project_features WHERE project_id = ? ORDER BY sort_order ASC, id ASC');
        $st->execute([$projectId]);
        return $st->fetchAll();
    }

    public static function replaceForProject(int $projectId, array $labels): void
    {
        $pdo = Database::connection();
        $pdo->prepare('DELETE FROM project_features WHERE project_id = ?')->execute([$projectId]);
        $sort = 0;
        foreach ($labels as $label) {
            $label = trim((string) $label);
            if ($label === '') {
                continue;
            }
            $st = $pdo->prepare('INSERT INTO project_features (project_id, label, icon, sort_order) VALUES (?,?,?,?)');
            $st->execute([$projectId, $label, null, $sort++]);
        }
    }
}
