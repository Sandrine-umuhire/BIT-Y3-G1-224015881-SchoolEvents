<?php
class School
{
    public static function all(): array
    {
        return Database::run(
            'SELECT s.*, (SELECT COUNT(*) FROM events e WHERE e.school_id = s.school_id) AS event_count
             FROM schools s ORDER BY s.name'
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        return Database::run('SELECT * FROM schools WHERE school_id = ?', [$id])->fetch() ?: null;
    }

    public static function create(string $name, string $location, string $email): int
    {
        Database::run('INSERT INTO schools (name, location, contact_email) VALUES (?, ?, ?)', [$name, $location, $email]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, string $name, string $location, string $email): void
    {
        Database::run('UPDATE schools SET name = ?, location = ?, contact_email = ? WHERE school_id = ?', [$name, $location, $email, $id]);
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM schools WHERE school_id = ?', [$id]);
    }

    public static function nameExists(string $name, int $exceptId = 0): bool
    {
        return (bool)Database::run('SELECT 1 FROM schools WHERE name = ? AND school_id <> ?', [$name, $exceptId])->fetch();
    }
}
