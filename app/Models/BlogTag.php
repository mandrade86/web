<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class BlogTag
{
    /** @return array<int, array<string,mixed>> */
    public static function all(): array
    {
        $pdo = Database::connection();
        return $pdo->query('SELECT * FROM blog_tags ORDER BY name ASC')->fetchAll();
    }

    public static function create(string $name, string $slug): int
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('INSERT INTO blog_tags (name, slug) VALUES (?,?)');
        $st->execute([$name, $slug]);
        return (int) $pdo->lastInsertId();
    }

    public static function delete(int $id): void
    {
        $pdo = Database::connection();
        $pdo->prepare('DELETE FROM blog_post_tags WHERE tag_id = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM blog_tags WHERE id = ?')->execute([$id]);
    }
}
