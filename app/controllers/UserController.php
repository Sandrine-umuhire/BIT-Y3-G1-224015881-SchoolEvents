<?php
/** Admin-only user management: READ, UPDATE (role), DELETE. */
class UserController
{
    private const ROLES = ['admin', 'school', 'student'];

    public function index(): void
    {
        require_role('admin');
        view('users/index', ['users' => User::all()]);
    }

    public function edit(): void
    {
        require_role('admin');
        $user = User::find((int)($_GET['id'] ?? 0));
        if (!$user) { http_response_code(404); view('errors/404'); return; }
        $errors = [];

        if (is_post()) {
            csrf_check();
            $username = trim($_POST['username'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $role     = $_POST['role'] ?? '';
            $schoolId = (int)($_POST['school_id'] ?? 0);

            if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) $errors['username'] = 'Username: 3-50 letters, numbers or underscore.';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email.';
            if (!in_array($role, self::ROLES, true)) $errors['role'] = 'Invalid role.';
            if ($role === 'school' && (!School::find($schoolId))) $errors['school_id'] = 'Choose a valid school.';
            if ($role !== 'school') $schoolId = 0;
            $o = User::findByUsername($username);
            if (!isset($errors['username']) && $o && (int)$o['user_id'] !== (int)$user['user_id']) $errors['username'] = 'Username already taken.';
            $o = User::findByEmail($email);
            if (!isset($errors['email']) && $o && (int)$o['user_id'] !== (int)$user['user_id']) $errors['email'] = 'Email already registered.';
            if ((int)$user['user_id'] === current_user()['user_id'] && $role !== 'admin') $errors['role'] = 'You cannot remove your own admin role.';

            if (!$errors) {
                User::update((int)$user['user_id'], $username, $email, $role, null, $schoolId);
                flash('success', 'User updated.');
                redirect('users/index');
            }
            $user['username'] = $username;
            $user['email'] = $email;
            $user['role'] = $role;
            $user['school_id'] = $schoolId;
        }
        view('users/edit', ['user' => $user, 'errors' => $errors, 'schools' => School::all()]);
    }

    public function delete(): void
    {
        require_role('admin');
        if (!is_post()) redirect('users/index');
        csrf_check();
        $id = (int)($_POST['id'] ?? 0);
        if (!$id) redirect('users/index');

        $isSelf = $id === (int)current_user()['user_id'];
        User::delete($id);

        if ($isSelf) {
            $_SESSION = [];
            session_destroy();
            session_start();
            flash('success', 'Your account has been deleted.');
            redirect('auth/login');
        }

        flash('success', 'User deleted.');
        redirect('users/index');
    }
}
