<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Media
{
    public static function create(array $data): int
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'INSERT INTO media (filename, path, mime, size_bytes, alt_text) VALUES (?,?,?,?,?)'
        );
        $st->execute([
            $data['filename'],
            $data['path'],
            $data['mime'] ?? null,
            $data['size_bytes'] ?? null,
            $data['alt_text'] ?? null,
        ]);
        return (int) $pdo->lastInsertId();
    }

    /** @return array<int, array<string,mixed>> */
    public static function recent(int $limit = 200): array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('SELECT * FROM media ORDER BY id DESC LIMIT ' . (int) $limit);
        $st->execute();
        return $st->fetchAll();
    }

    public static function delete(int $id): void
    {
        $pdo = Database::connection();
        $row = $pdo->prepare('SELECT path FROM media WHERE id = ?');
        $row->execute([$id]);
        $path = $row->fetchColumn();
        if ($path) {
            $full = dirname(__DIR__, 2) . '/public/uploads/' . ltrim((string) $path, '/');
            if (is_file($full)) {
                @unlink($full);
            }
        }
        $pdo->prepare('DELETE FROM media WHERE id = ?')->execute([$id]);
    }
}
