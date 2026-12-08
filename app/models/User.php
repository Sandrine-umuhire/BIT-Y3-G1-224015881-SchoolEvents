<?php
class User
{
    public static function all(): array
    {
        return Database::run('SELECT u.user_id, u.username, u.email, u.role, u.school_id, u.created_at, s.name AS school_name
             FROM users u LEFT JOIN schools s ON s.school_id = u.school_id
             ORDER BY u.created_at DESC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        return Database::run('SELECT * FROM users WHERE user_id = ?', [$id])->fetch() ?: null;
    }

    public static function findByUsername(string $username): ?array
    {
        return Database::run('SELECT * FROM users WHERE username = ?', [$username])->fetch() ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        return Database::run('SELECT * FROM users WHERE email = ?', [$email])->fetch() ?: null;
    }

    public static function create(string $username, string $email, string $password, string $role = 'student', ?int $schoolId = null): int
    {
        Database::run(
            'INSERT INTO users (username, email, password_hash, role, school_id) VALUES (?, ?, ?, ?, ?)',
            [$username, $email, password_hash($password, PASSWORD_DEFAULT), $role, $schoolId]
        );
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, string $username, string $email, ?string $role = null, ?string $password = null, ?int $schoolId = null): void
    {
        $sql = 'UPDATE users SET username = ?, email = ?';
        $params = [$username, $email];
        if ($role !== null) {
            $sql .= ', role = ?';
            $params[] = $role;
            $sql .= ', school_id = ?';
            $params[] = $role === 'school' ? $schoolId : null;
        }
        if ($password !== null && $password !== '') {
            $sql .= ', password_hash = ?';
            $params[] = password_hash($password, PASSWORD_DEFAULT);
        }
        $sql .= ' WHERE user_id = ?';
        $params[] = $id;
        Database::run($sql, $params);
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM users WHERE user_id = ?', [$id]);
    }
}
