<?php
class RsvpController
{
    /** READ: the logged-in user's RSVPs / schedule. */
    public function mine(): void
    {
        require_role('student');
        view('rsvps/mine', ['rsvps' => Rsvp::forUser(current_user()['user_id'])]);
    }

    /** READ: RSVPs for events managed by the logged-in school or administrator. */
    public function index(): void
    {
        require_role('admin', 'school');
        view('rsvps/index', ['rsvps' => Rsvp::forManagement(current_school_id())]);
    }

    /** CREATE or UPDATE an RSVP (non-JS fallback; the JS version uses api/rsvp). */
    public function save(): void
    {
        require_role('student');
        if (!is_post()) redirect('events/index');
        csrf_check();

        $eventId = (int)($_POST['event_id'] ?? 0);
        $status  = $_POST['status'] ?? '';
        if (!Event::find($eventId) || !in_array($status, Rsvp::STATUSES, true)) {
            flash('error', 'Invalid RSVP request.');
            redirect('events/index');
        }
        Rsvp::save($eventId, current_user()['user_id'], $status);
        flash('success', 'Your RSVP was saved.');
        if (($_POST['back'] ?? '') === 'mine') redirect('rsvps/mine');
        redirect('events/show', ['id' => $eventId]);
    }

    /** DELETE: cancel own RSVP (management roles may remove an attendee RSVP). */
    public function delete(): void
    {
        require_login();
        if (!is_post()) redirect('rsvps/mine');
        csrf_check();

        $rsvp = Rsvp::find((int)($_POST['id'] ?? 0));
        $u = current_user();
        $event = $rsvp ? Event::find((int)$rsvp['event_id']) : null;
        $canManageRsvp = $event && can_manage_event($event);
        if (!$rsvp || ((int)$rsvp['user_id'] !== $u['user_id'] && !$canManageRsvp)) {
            http_response_code(403);
            view('errors/403');
            return;
        }
        Rsvp::delete((int)$rsvp['rsvp_id']);
        flash('success', 'RSVP removed.');
        if ($canManageRsvp) redirect('rsvps/index');
        redirect('rsvps/mine');
    }
}
