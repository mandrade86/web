<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Project
{
    /** @return array<int, array<string,mixed>> */
    public static function featured(int $limit = 6): array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'SELECT * FROM projects WHERE featured = 1 ORDER BY updated_at DESC, id DESC LIMIT ' . (int) $limit
        );
        $st->execute();
        return $st->fetchAll();
    }

    /** @return array<int, array<string,mixed>> */
    public static function allPublished(): array
    {
        $pdo = Database::connection();
        return $pdo->query('SELECT * FROM projects ORDER BY updated_at DESC, id DESC')->fetchAll();
    }

    /** @param array<string, scalar|null> $filters */
    public static function filtered(array $filters): array
    {
        $pdo = Database::connection();
        $where = ['1=1'];
        $params = [];
        if (!empty($filters['city'])) {
            $where[] = 'city = ?';
            $params[] = $filters['city'];
        }
        if (!empty($filters['state_region'])) {
            $where[] = 'state_region = ?';
            $params[] = $filters['state_region'];
        }
        if (!empty($filters['type'])) {
            $where[] = 'type = ?';
            $params[] = $filters['type'];
        }
        $sql = 'SELECT * FROM projects WHERE ' . implode(' AND ', $where) . ' ORDER BY updated_at DESC, id DESC';
        $st = $pdo->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public static function findBySlug(string $slug): ?array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('SELECT * FROM projects WHERE slug = ? LIMIT 1');
        $st->execute([$slug]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('SELECT * FROM projects WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    /** @return array<int, array{slug: string, updated_at: string|null}> */
    public static function sitemapRows(): array
    {
        $pdo = Database::connection();
        return $pdo->query('SELECT slug, updated_at FROM projects ORDER BY id ASC')->fetchAll();
    }

    /** @return array<int, array<string,mixed>> */
    public static function related(int $projectId, ?string $city, int $limit = 3): array
    {
        $pdo = Database::connection();
        $lim = (int) $limit;
        if ($city) {
            $st = $pdo->prepare(
                "SELECT * FROM projects WHERE id != ? AND city = ? ORDER BY featured DESC, updated_at DESC LIMIT {$lim}"
            );
            $st->execute([$projectId, $city]);
            $rows = $st->fetchAll();
            if (count($rows) >= $lim) {
                return $rows;
            }
        }
        $st = $pdo->prepare(
            "SELECT * FROM projects WHERE id != ? ORDER BY featured DESC, updated_at DESC LIMIT {$lim}"
        );
        $st->execute([$projectId]);
        return $st->fetchAll();
    }

    public static function create(array $data): int
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'INSERT INTO projects (title, slug, type, city, state_region, location, short_description, description,
                price_from, currency, status, cover_image, brochure_pdf, video_url, map_embed, featured,
                whatsapp_message, visit_cta_label, meta_title, meta_description, development_id)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
        );
        $st->execute([
            $data['title'],
            $data['slug'],
            $data['type'] ?? null,
            $data['city'] ?? null,
            $data['state_region'] ?? null,
            $data['location'] ?? null,
            $data['short_description'] ?? null,
            $data['description'] ?? null,
            $data['price_from'] ?? null,
            $data['currency'] ?? 'USD',
            $data['status'] ?? null,
            $data['cover_image'] ?? null,
            $data['brochure_pdf'] ?? null,
            $data['video_url'] ?? null,
            $data['map_embed'] ?? null,
            (int) ($data['featured'] ?? 0),
            $data['whatsapp_message'] ?? null,
            $data['visit_cta_label'] ?? null,
            $data['meta_title'] ?? null,
            $data['meta_description'] ?? null,
            $data['development_id'] ?? null,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'UPDATE projects SET title=?, slug=?, type=?, city=?, state_region=?, location=?, short_description=?, description=?,
                price_from=?, currency=?, status=?, cover_image=?, brochure_pdf=?, video_url=?, map_embed=?, featured=?,
                whatsapp_message=?, visit_cta_label=?, meta_title=?, meta_description=?, development_id=?
             WHERE id=?'
        );
        $st->execute([
            $data['title'],
            $data['slug'],
            $data['type'] ?? null,
            $data['city'] ?? null,
            $data['state_region'] ?? null,
            $data['location'] ?? null,
            $data['short_description'] ?? null,
            $data['description'] ?? null,
            $data['price_from'] ?? null,
            $data['currency'] ?? 'USD',
            $data['status'] ?? null,
            $data['cover_image'] ?? null,
            $data['brochure_pdf'] ?? null,
            $data['video_url'] ?? null,
            $data['map_embed'] ?? null,
            (int) ($data['featured'] ?? 0),
            $data['whatsapp_message'] ?? null,
            $data['visit_cta_label'] ?? null,
            $data['meta_title'] ?? null,
            $data['meta_description'] ?? null,
            $data['development_id'] ?? null,
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $pdo = Database::connection();
        $pdo->prepare('DELETE FROM projects WHERE id = ?')->execute([$id]);
    }

    /** @return array<string, string> */
    public static function distinctCities(): array
    {
        $pdo = Database::connection();
        $rows = $pdo->query('SELECT DISTINCT city FROM projects WHERE city IS NOT NULL AND city != "" ORDER BY city')->fetchAll(PDO::FETCH_COLUMN);
        $out = [];
        foreach ($rows as $c) {
            $out[(string) $c] = (string) $c;
        }
        return $out;
    }

    /** @return array<string, string> */
    public static function distinctStates(): array
    {
        $pdo = Database::connection();
        $rows = $pdo->query('SELECT DISTINCT state_region FROM projects WHERE state_region IS NOT NULL AND state_region != "" ORDER BY state_region')->fetchAll(PDO::FETCH_COLUMN);
        $out = [];
        foreach ($rows as $c) {
            $out[(string) $c] = (string) $c;
        }
        return $out;
    }

    /** @return array<string, string> */
    public static function distinctTypes(): array
    {
        $pdo = Database::connection();
        $rows = $pdo->query('SELECT DISTINCT type FROM projects WHERE type IS NOT NULL AND type != "" ORDER BY type')->fetchAll(PDO::FETCH_COLUMN);
        $out = [];
        foreach ($rows as $c) {
            $out[(string) $c] = (string) $c;
        }
        return $out;
    }
}
