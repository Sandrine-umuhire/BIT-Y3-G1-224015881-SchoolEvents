<?php
class Event
{
    private const BASE = "SELECT e.*, s.name AS school_name,
        (SELECT COUNT(*) FROM rsvps r WHERE r.event_id = e.event_id AND r.status = 'going') AS going_count
        FROM events e JOIN schools s ON s.school_id = e.school_id";

    public static function search(string $q = '', int $schoolId = 0): array
    {
        $sql = self::BASE . ' WHERE 1 = 1';
        $params = [];
        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $sql .= ' AND (e.title LIKE ? OR e.venue LIKE ? OR e.description LIKE ?)';
            array_push($params, $like, $like, $like);
        }
        if ($schoolId > 0) {
            $sql .= ' AND e.school_id = ?';
            $params[] = $schoolId;
        }
        $sql .= ' ORDER BY e.event_date ASC';
        return Database::run($sql, $params)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        return Database::run(self::BASE . ' WHERE e.event_id = ?', [$id])->fetch() ?: null;
    }

    public static function create(int $schoolId, string $title, string $date, string $venue, string $desc): int
    {
        Database::run(
            'INSERT INTO events (school_id, title, event_date, venue, description) VALUES (?, ?, ?, ?, ?)',
            [$schoolId, $title, $date, $venue, $desc]
        );
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, int $schoolId, string $title, string $date, string $venue, string $desc): void
    {
        Database::run(
            'UPDATE events SET school_id = ?, title = ?, event_date = ?, venue = ?, description = ? WHERE event_id = ?',
            [$schoolId, $title, $date, $venue, $desc, $id]
        );
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM events WHERE event_id = ?', [$id]);
    }
}
