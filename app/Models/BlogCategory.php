<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class BlogCategory
{
    /** @return array<int, array<string,mixed>> */
    public static function all(): array
    {
        $pdo = Database::connection();
        return $pdo->query('SELECT * FROM blog_categories ORDER BY name ASC')->fetchAll();
    }

    public static function create(string $name, string $slug): int
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('INSERT INTO blog_categories (name, slug) VALUES (?,?)');
        $st->execute([$name, $slug]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, string $name, string $slug): void
    {
        $pdo = Database::connection();
        $pdo->prepare('UPDATE blog_categories SET name=?, slug=? WHERE id=?')->execute([$name, $slug, $id]);
    }

    public static function delete(int $id): void
    {
        $pdo = Database::connection();
        $pdo->prepare('UPDATE blog_posts SET category_id = NULL WHERE category_id = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM blog_categories WHERE id = ?')->execute([$id]);
    }
}
