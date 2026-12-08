<?php
class EventController
{
    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        $school = (int)($_GET['school'] ?? 0);
        $events = Event::search($q, $school);
        $schools = School::all();
        view('events/index', compact('events', 'schools', 'q', 'school'));
    }

    public function show(): void
    {
        $event = Event::find((int)($_GET['id'] ?? 0));
        if (!$event) { http_response_code(404); view('errors/404'); return; }

        $counts = Rsvp::counts((int)$event['event_id']);
        $myRsvp = null;
        $attendees = [];
        if ($u = current_user()) {
            $myRsvp = Rsvp::forUserEvent($u['user_id'], (int)$event['event_id']);
            if (can_manage_event($event)) $attendees = Rsvp::forEvent((int)$event['event_id']);
        }
        view('events/show', compact('event', 'counts', 'myRsvp', 'attendees'));
    }

    public function create(): void
    {
        require_role('admin', 'school');
        $ownedSchoolId = current_school_id();
        $event = ['event_id' => 0, 'school_id' => $ownedSchoolId ?: '', 'title' => '', 'event_date' => '', 'venue' => '', 'description' => ''];
        $errors = [];

        if (is_post()) {
            csrf_check();
            [$data, $errors] = $this->validate();
            if (!$errors) {
                $id = Event::create($data['school_id'], $data['title'], $data['event_date'], $data['venue'], $data['description']);
                flash('success', 'Event created.');
                redirect('events/show', ['id' => $id]);
            }
            $event = array_merge($event, $_POST);
        }
        $schools = $ownedSchoolId ? [School::find($ownedSchoolId)] : School::all();
        view('events/form', ['event' => $event, 'errors' => $errors, 'schools' => $schools, 'mode' => 'create']);
    }

    public function edit(): void
    {
        require_role('admin', 'school');
        $existing = Event::find((int)($_GET['id'] ?? 0));
        if (!$existing) { http_response_code(404); view('errors/404'); return; }
        $ownedSchoolId = current_school_id();
        if ($ownedSchoolId !== null && (int)$existing['school_id'] !== $ownedSchoolId) {
            http_response_code(403); view('errors/403'); return;
        }
        $event = $existing;
        $event['event_date'] = date('Y-m-d\TH:i', strtotime($existing['event_date']));
        $errors = [];

        if (is_post()) {
            csrf_check();
            [$data, $errors] = $this->validate();
            if (!$errors) {
                Event::update((int)$existing['event_id'], $data['school_id'], $data['title'], $data['event_date'], $data['venue'], $data['description']);
                flash('success', 'Event updated.');
                redirect('events/show', ['id' => $existing['event_id']]);
            }
            $event = array_merge($event, $_POST);
        }
        $schools = $ownedSchoolId ? [School::find($ownedSchoolId)] : School::all();
        view('events/form', ['event' => $event, 'errors' => $errors, 'schools' => $schools, 'mode' => 'edit']);
    }

    public function delete(): void
    {
        require_role('admin', 'school');
        if (!is_post()) redirect('events/index');
        csrf_check();
        $id = (int)($_POST['id'] ?? 0);
        $existing = Event::find($id);
        $ownedSchoolId = current_school_id();
        if (!$existing || ($ownedSchoolId !== null && (int)$existing['school_id'] !== $ownedSchoolId)) {
            http_response_code(403); view('errors/403'); return;
        }
        Event::delete($id);
        flash('success', 'Event deleted.');
        redirect('events/index');
    }

    private function validate(): array
    {
        $errors = [];
        $data = [
            'school_id'   => (int)($_POST['school_id'] ?? 0),
            'title'       => trim($_POST['title'] ?? ''),
            'event_date'  => trim($_POST['event_date'] ?? ''),
            'venue'       => trim($_POST['venue'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];
        if (!School::find($data['school_id'])) $errors['school_id'] = 'Choose a valid school.';
        $ownedSchoolId = current_school_id();
        if ($ownedSchoolId !== null && $data['school_id'] !== $ownedSchoolId) {
            $errors['school_id'] = 'You can only manage events for your own school.';
        }
        if (strlen($data['title']) < 3 || strlen($data['title']) > 150) $errors['title'] = 'Title must be 3-150 characters.';
        $dt = DateTime::createFromFormat('Y-m-d\TH:i', $data['event_date']);
        if (!$dt || $dt->format('Y-m-d\TH:i') !== $data['event_date']) $errors['event_date'] = 'Enter a valid date and time.';
        else $data['event_date'] = $dt->format('Y-m-d H:i:00');
        if ($data['venue'] === '' || strlen($data['venue']) > 120) $errors['venue'] = 'Venue is required (max 120 characters).';
        if (strlen($data['description']) < 10) $errors['description'] = 'Description must be at least 10 characters.';
        return [$data, $errors];
    }
}
