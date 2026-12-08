<?php
class SchoolController
{
    public function index(): void
    {
        view('schools/index', ['schools' => School::all()]);
    }

    public function create(): void
    {
        require_role('admin');
        $school = ['school_id' => 0, 'name' => '', 'location' => '', 'contact_email' => ''];
        $errors = [];

        if (is_post()) {
            csrf_check();
            [$data, $errors] = $this->validate(0);
            if (!$errors) {
                School::create($data['name'], $data['location'], $data['contact_email']);
                flash('success', 'School created.');
                redirect('schools/index');
            }
            $school = array_merge($school, $_POST);
        }
        view('schools/form', ['school' => $school, 'errors' => $errors, 'mode' => 'create']);
    }

    public function edit(): void
    {
        require_role('admin', 'school');
        $ownedSchoolId = current_school_id();
        $id = (int)($_GET['id'] ?? 0);
        if ($ownedSchoolId !== null && $id !== $ownedSchoolId) {
            http_response_code(403); view('errors/403'); return;
        }
        $school = School::find($id);
        if (!$school) { http_response_code(404); view('errors/404'); return; }
        $errors = [];

        if (is_post()) {
            csrf_check();
            [$data, $errors] = $this->validate((int)$school['school_id']);
            if (!$errors) {
                School::update((int)$school['school_id'], $data['name'], $data['location'], $data['contact_email']);
                flash('success', 'School updated.');
                redirect('schools/index');
            }
            $school = array_merge($school, $_POST);
        }
        view('schools/form', ['school' => $school, 'errors' => $errors, 'mode' => 'edit']);
    }

    public function delete(): void
    {
        require_role('admin');
        if (!is_post()) redirect('schools/index');
        csrf_check();
        School::delete((int)($_POST['id'] ?? 0));
        flash('success', 'School deleted (its events were removed too).');
        redirect('schools/index');
    }

    private function validate(int $id): array
    {
        $errors = [];
        $data = [
            'name'          => trim($_POST['name'] ?? ''),
            'location'      => trim($_POST['location'] ?? ''),
            'contact_email' => trim($_POST['contact_email'] ?? ''),
        ];
        if (strlen($data['name']) < 3 || strlen($data['name']) > 120) $errors['name'] = 'Name must be 3-120 characters.';
        elseif (School::nameExists($data['name'], $id)) $errors['name'] = 'A school with this name already exists.';
        if ($data['location'] === '' || strlen($data['location']) > 120) $errors['location'] = 'Location is required.';
        if (!filter_var($data['contact_email'], FILTER_VALIDATE_EMAIL)) $errors['contact_email'] = 'Enter a valid email.';
        return [$data, $errors];
    }
}
