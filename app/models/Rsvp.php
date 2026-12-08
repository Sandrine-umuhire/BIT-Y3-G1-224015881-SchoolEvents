<?php
class Rsvp
{
    public const STATUSES = ['going', 'maybe', 'not_going'];

    /** Create the RSVP, or update it if the student already responded. */
    public static function save(int $eventId, int $userId, string $status): void
    {
        Database::run(
            'INSERT INTO rsvps (event_id, user_id, status) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE status = VALUES(status)',
            [$eventId, $userId, $status]
        );
    }

    public static function find(int $id): ?array
    {
        return Database::run('SELECT * FROM rsvps WHERE rsvp_id = ?', [$id])->fetch() ?: null;
    }

    public static function forUserEvent(int $userId, int $eventId): ?array
    {
        return Database::run('SELECT * FROM rsvps WHERE user_id = ? AND event_id = ?', [$userId, $eventId])->fetch() ?: null;
    }

    public static function forUser(int $userId): array
    {
        return Database::run(
            'SELECT r.*, e.title, e.event_date, e.venue, s.name AS school_name
             FROM rsvps r
             JOIN events e ON e.event_id = r.event_id
             JOIN schools s ON s.school_id = e.school_id
             WHERE r.user_id = ? ORDER BY e.event_date ASC',
            [$userId]
        )->fetchAll();
    }

    public static function forEvent(int $eventId): array
    {
        return Database::run(
            'SELECT r.*, u.username, u.email FROM rsvps r
             JOIN users u ON u.user_id = r.user_id
             WHERE r.event_id = ? ORDER BY r.responded_at DESC',
            [$eventId]
        )->fetchAll();
    }

    public static function forManagement(?int $schoolId = null): array
    {
        $sql = 'SELECT r.*, u.username, u.email, e.title AS event_title, e.event_date, e.event_id,
                       s.name AS school_name
                FROM rsvps r
                JOIN users u ON u.user_id = r.user_id
                JOIN events e ON e.event_id = r.event_id
                JOIN schools s ON s.school_id = e.school_id';
        $params = [];
        if ($schoolId !== null) {
            $sql .= ' WHERE e.school_id = ?';
            $params[] = $schoolId;
        }
        $sql .= ' ORDER BY e.event_date ASC, r.responded_at DESC';
        return Database::run($sql, $params)->fetchAll();
    }

    public static function counts(int $eventId): array
    {
        $rows = Database::run('SELECT status, COUNT(*) AS n FROM rsvps WHERE event_id = ? GROUP BY status', [$eventId])->fetchAll();
        $out = ['going' => 0, 'maybe' => 0, 'not_going' => 0];
        foreach ($rows as $r) {
            $out[$r['status']] = (int)$r['n'];
        }
        return $out;
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM rsvps WHERE rsvp_id = ?', [$id]);
    }
}
