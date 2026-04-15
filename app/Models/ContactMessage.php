<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class ContactMessage
{
    public static function create(array $data): int
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'INSERT INTO contact_messages (project_id, name, email, phone, message, source, ip_address)
             VALUES (?,?,?,?,?,?,?)'
        );
        $st->execute([
            $data['project_id'] ?? null,
            $data['name'],
            $data['email'],
            $data['phone'] ?? null,
            $data['message'],
            $data['source'] ?? 'contact',
            $data['ip_address'] ?? null,
        ]);
        return (int) $pdo->lastInsertId();
    }

    /** @return array<int, array<string,mixed>> */
    public static function recent(int $limit = 100): array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'SELECT m.*, p.title AS project_title FROM contact_messages m
             LEFT JOIN projects p ON p.id = m.project_id
             ORDER BY m.created_at DESC LIMIT ' . (int) $limit
        );
        $st->execute();
        return $st->fetchAll();
    }

    public static function countAll(): int
    {
        $pdo = Database::connection();
        return (int) $pdo->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn();
    }

    public static function delete(int $id): void
    {
        $pdo = Database::connection();
        $pdo->prepare('DELETE FROM contact_messages WHERE id = ?')->execute([$id]);
    }
}
