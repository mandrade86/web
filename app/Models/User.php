<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class User
{
    public static function find(int $id): ?array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('SELECT id, name, email, role, is_active FROM users WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $st->execute([$email]);
        $row = $st->fetch();
        return $row ?: null;
    }

    /** @return array<int, array<string,mixed>> */
    public static function all(): array
    {
        $pdo = Database::connection();
        return $pdo->query('SELECT id, name, email, role, is_active, created_at FROM users ORDER BY id ASC')->fetchAll();
    }

    public static function create(array $data): int
    {
        $pdo = Database::connection();
        $st = $pdo->prepare(
            'INSERT INTO users (name, email, password_hash, role, is_active) VALUES (?,?,?,?,?)'
        );
        $st->execute([
            $data['name'],
            $data['email'],
            $data['password_hash'],
            $data['role'] ?? 'admin',
            $data['is_active'] ?? 1,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $pdo = Database::connection();
        $fields = ['name = ?', 'email = ?', 'role = ?', 'is_active = ?'];
        $params = [$data['name'], $data['email'], $data['role'], $data['is_active']];
        if (!empty($data['password_hash'])) {
            $fields[] = 'password_hash = ?';
            $params[] = $data['password_hash'];
        }
        $params[] = $id;
        $sql = 'UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = ?';
        $st = $pdo->prepare($sql);
        $st->execute($params);
    }

    public static function delete(int $id): void
    {
        $pdo = Database::connection();
        $st = $pdo->prepare('DELETE FROM users WHERE id = ?');
        $st->execute([$id]);
    }
}
