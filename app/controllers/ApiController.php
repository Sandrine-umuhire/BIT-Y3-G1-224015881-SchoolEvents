<?php
/** JSON API used by the Fetch/AJAX code in public/assets/js/app.js */
class ApiController
{
    /** GET index.php?r=api/events&q=science&school=1  (live search) */
    public function events(): void
    {
        $events = Event::search(trim($_GET['q'] ?? ''), (int)($_GET['school'] ?? 0));
        json_response(array_map(fn($e) => [
            'event_id'    => (int)$e['event_id'],
            'title'       => $e['title'],
            'school_name' => $e['school_name'],
            'venue'       => $e['venue'],
            'date'        => format_date($e['event_date']),
            'description' => mb_strimwidth($e['description'], 0, 120, '...'),
            'going_count' => (int)$e['going_count'],
        ], $events));
    }

    /** POST index.php?r=api/rsvp  (event_id, status, csrf) */
    public function rsvp(): void
    {
        if (!is_post()) json_response(['error' => 'POST required'], 405);
        if (!current_user()) json_response(['error' => 'Please log in first.'], 401);
        if (!can_rsvp()) json_response(['error' => 'Only student accounts can RSVP.'], 403);

        $token = $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!hash_equals(csrf_token(), (string)$token)) json_response(['error' => 'Invalid CSRF token'], 419);

        $eventId = (int)($_POST['event_id'] ?? 0);
        $status  = $_POST['status'] ?? '';
        if (!Event::find($eventId) || !in_array($status, Rsvp::STATUSES, true)) {
            json_response(['error' => 'Invalid event or status.'], 422);
        }
        Rsvp::save($eventId, current_user()['user_id'], $status);
        json_response(['ok' => true, 'status' => $status, 'counts' => Rsvp::counts($eventId)]);
    }
}
