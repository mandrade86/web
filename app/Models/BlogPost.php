<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class BlogPost
{
    /** @return array<int, array<string,mixed>> */
    public static function published(int $limit = 50, int $offset = 0): array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM blog_posts p
             LEFT JOIN blog_categories c ON c.id = p.category_id
             WHERE p.status = \'published\' AND (p.published_at IS NULL OR p.published_at <= NOW())
             ORDER BY COALESCE(p.published_at, p.created_at) DESC
             LIMIT ' . (int) $limit . ' OFFSET ' . (int) $offset
        );
        $st->execute();
        return $st->fetchAll();
    }

    public static function findBySlug(string $slug): ?array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'SELECT p.*, c.name AS category_name FROM blog_posts p
             LEFT JOIN blog_categories c ON c.id = p.category_id
             WHERE p.slug = ? AND p.status = \'published\' LIMIT 1'
        );
        $st->execute([$slug]);
        $r = $st->fetch();
        return $r ?: null;
    }

    /** @return array<int, array<string,mixed>> */
    public static function allAdmin(): array
    {
        $pdo = Database::connection();
        return $pdo->query(
            'SELECT p.*, c.name AS category_name FROM blog_posts p
             LEFT JOIN blog_categories c ON c.id = p.category_id
             ORDER BY p.created_at DESC'
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('SELECT * FROM blog_posts WHERE id = ?');
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'INSERT INTO blog_posts (category_id, author_id, title, slug, excerpt, body, featured_image, status, published_at, meta_title, meta_description)
             VALUES (?,?,?,?,?,?,?,?,?,?,?)'
        );
        $st->execute([
            $data['category_id'] ?: null,
            $data['author_id'] ?: null,
            $data['title'],
            $data['slug'],
            $data['excerpt'] ?? null,
            $data['body'],
            $data['featured_image'] ?? null,
            $data['status'] ?? 'draft',
            $data['published_at'] ?? null,
            $data['meta_title'] ?? null,
            $data['meta_description'] ?? null,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'UPDATE blog_posts SET category_id=?, author_id=?, title=?, slug=?, excerpt=?, body=?, featured_image=?, status=?, published_at=?, meta_title=?, meta_description=? WHERE id=?'
        );
        $st->execute([
            $data['category_id'] ?: null,
            $data['author_id'] ?: null,
            $data['title'],
            $data['slug'],
            $data['excerpt'] ?? null,
            $data['body'],
            $data['featured_image'] ?? null,
            $data['status'] ?? 'draft',
            $data['published_at'] ?? null,
            $data['meta_title'] ?? null,
            $data['meta_description'] ?? null,
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $pdo = Database::connection();
        $pdo->prepare('DELETE FROM blog_posts WHERE id = ?')->execute([$id]);
    }

    /** @return array<int, array<string,mixed>> */
    public static function tagsForPost(int $postId): array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'SELECT t.* FROM blog_tags t
             INNER JOIN blog_post_tags pt ON pt.tag_id = t.id
             WHERE pt.post_id = ?'
        );
        $st->execute([$postId]);
        return $st->fetchAll();
    }

    public static function syncTags(int $postId, array $tagIds): void
    {
        $pdo = Database::connection();
        $pdo->prepare('DELETE FROM blog_post_tags WHERE post_id = ?')->execute([$postId]);
        foreach ($tagIds as $tid) {
            $tid = (int) $tid;
            if ($tid > 0) {
                $pdo->prepare('INSERT IGNORE INTO blog_post_tags (post_id, tag_id) VALUES (?,?)')->execute([$postId, $tid]);
            }
        }
    }

    /** @return array<int, array{slug: string, m: string|null}> */
    public static function sitemapRows(): array
    {
        $pdo = Database::connection();
        return $pdo->query(
            "SELECT slug, COALESCE(updated_at, published_at, created_at) AS m
             FROM blog_posts
             WHERE status = 'published' AND (published_at IS NULL OR published_at <= NOW())
             ORDER BY id ASC"
        )->fetchAll();
    }
}
