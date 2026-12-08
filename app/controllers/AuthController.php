<?php
class AuthController
{
    /** Public registration creates either a student account or a new school account. */
    public function register(): void
    {
        if (current_user()) redirect('events/index');
        $errors = [];

        if (is_post()) {
            csrf_check();
            $accountType = $_POST['account_type'] ?? 'student';
            $username = trim($_POST['username'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm'] ?? '';
            $schoolName = trim($_POST['school_name'] ?? '');
            $schoolLocation = trim($_POST['school_location'] ?? '');
            $schoolEmail = trim($_POST['school_email'] ?? '');

            if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) $errors['username'] = 'Username: 3-50 letters, numbers or underscore.';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) $errors['email'] = 'Enter a valid email address.';
            if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password))
                $errors['password'] = 'Password: at least 8 characters with a letter and a number.';
            if ($password !== $confirm) $errors['confirm'] = 'Passwords do not match.';
            if (!isset($errors['username']) && User::findByUsername($username)) $errors['username'] = 'Username already taken.';
            if (!isset($errors['email']) && User::findByEmail($email)) $errors['email'] = 'Email already registered.';
            if (!in_array($accountType, ['student', 'school'], true)) $errors['account_type'] = 'Choose a valid account type.';
            if ($accountType === 'school') {
                if (strlen($schoolName) < 3 || strlen($schoolName) > 120) $errors['school_name'] = 'School name must be 3-120 characters.';
                elseif (School::nameExists($schoolName)) $errors['school_name'] = 'A school with this name already exists.';
                if ($schoolLocation === '' || strlen($schoolLocation) > 120) $errors['school_location'] = 'School location is required.';
                if (!filter_var($schoolEmail, FILTER_VALIDATE_EMAIL)) $errors['school_email'] = 'Enter a valid school email.';
            }

            if (!$errors) {
                if ($accountType === 'school') {
                    $pdo = Database::pdo();
                    $pdo->beginTransaction();
                    try {
                        $schoolId = School::create($schoolName, $schoolLocation, $schoolEmail);
                        User::create($username, $email, $password, 'school', $schoolId);
                        $pdo->commit();
                        flash('success', 'School registered. You can log in now.');
                    } catch (Throwable $e) {
                        $pdo->rollBack();
                        throw $e;
                    }
                } else {
                    User::create($username, $email, $password, 'student');
                    flash('success', 'Account created. You can log in now.');
                }
                redirect('auth/login');
            }
        }
        view('auth/register', compact('errors'));
    }

    public function login(): void
    {
        if (current_user()) redirect('events/index');
        $errors = [];

        if (is_post()) {
            csrf_check();
            $username = trim($_POST['username'] ?? '');
            $user = User::findByUsername($username);

            if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'user_id'  => (int)$user['user_id'],
                    'username' => $user['username'],
                    'role'     => $user['role'],
                    'school_id' => isset($user['school_id']) ? (int)$user['school_id'] : null,
                ];
                flash('success', 'Welcome back, ' . $user['username'] . '!');
                redirect('events/index');
            }
            $errors['login'] = 'Wrong username or password.';
        }
        view('auth/login', compact('errors'));
    }

    public function logout(): void
    {
        if (is_post()) {
            csrf_check();
            $_SESSION = [];
            session_destroy();
            session_start();
            flash('success', 'You have been logged out.');
        }
        redirect('auth/login');
    }

    /** Own profile: READ + UPDATE (username, email, optional new password). */
    public function profile(): void
    {
        require_login();
        $me = User::find(current_user()['user_id']);
        $errors = [];

        if (is_post()) {
            csrf_check();
            $username = trim($_POST['username'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) $errors['username'] = 'Username: 3-50 letters, numbers or underscore.';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
            if ($password !== '' && (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)))
                $errors['password'] = 'New password: at least 8 characters with a letter and a number.';

            $other = User::findByUsername($username);
            if (!isset($errors['username']) && $other && (int)$other['user_id'] !== (int)$me['user_id']) $errors['username'] = 'Username already taken.';
            $other = User::findByEmail($email);
            if (!isset($errors['email']) && $other && (int)$other['user_id'] !== (int)$me['user_id']) $errors['email'] = 'Email already registered.';

            if (!$errors) {
                User::update((int)$me['user_id'], $username, $email, null, $password);
                $_SESSION['user']['username'] = $username;
                flash('success', 'Profile updated.');
                redirect('auth/profile');
            }
        }
        view('auth/profile', compact('me', 'errors'));
    }

    /** Logged-in users can delete their own account. */
    public function delete(): void
    {
        require_login();
        if (!is_post()) redirect('auth/profile');
        csrf_check();

        $userId = (int)current_user()['user_id'];
        User::delete($userId);

        $_SESSION = [];
        session_destroy();
        session_start();
        flash('success', 'Your account has been deleted.');
        redirect('auth/login');
    }
}
