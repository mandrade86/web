<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class TeamMember
{
    /** @return array<int, array<string,mixed>> */
    public static function active(): array
    {
        $pdo = Database::connection();
        return $pdo->query(
            'SELECT * FROM team_members WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
        )->fetchAll();
    }

    /** @return array<int, array<string,mixed>> */
    public static function all(): array
    {
        $pdo = Database::connection();
        return $pdo->query('SELECT * FROM team_members ORDER BY sort_order ASC, id ASC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('SELECT * FROM team_members WHERE id = ?');
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'INSERT INTO team_members (name, role_title, photo, bio, linkedin_url, email, sort_order, is_active)
             VALUES (?,?,?,?,?,?,?,?)'
        );
        $st->execute([
            $data['name'],
            $data['role_title'] ?? null,
            $data['photo'] ?? null,
            $data['bio'] ?? null,
            $data['linkedin_url'] ?? null,
            $data['email'] ?? null,
            (int) ($data['sort_order'] ?? 0),
            (int) ($data['is_active'] ?? 1),
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'UPDATE team_members SET name=?, role_title=?, photo=?, bio=?, linkedin_url=?, email=?, sort_order=?, is_active=? WHERE id=?'
        );
        $st->execute([
            $data['name'],
            $data['role_title'] ?? null,
            $data['photo'] ?? null,
            $data['bio'] ?? null,
            $data['linkedin_url'] ?? null,
            $data['email'] ?? null,
            (int) ($data['sort_order'] ?? 0),
            (int) ($data['is_active'] ?? 1),
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $pdo = Database::connection();
        $pdo->prepare('DELETE FROM team_members WHERE id = ?')->execute([$id]);
    }
}
