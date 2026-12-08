<?php
// ---------- Output escaping (XSS) ----------
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// ---------- Routing helpers ----------
function url(string $route, array $params = []): string
{
    return 'index.php?' . http_build_query(['r' => $route] + $params);
}

function redirect(string $route, array $params = [])
{
    header('Location: ' . url($route, $params));
    exit;
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

// ---------- CSRF ----------
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $token = $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals(csrf_token(), (string)$token)) {
        http_response_code(419);
        view('errors/419');
        exit;
    }
}

// ---------- Flash messages ----------
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $message];
}

function pull_flash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

// ---------- Auth ----------
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): void
{
    if (!current_user()) {
        flash('error', 'Please log in first.');
        redirect('auth/login');
    }
}

function require_role(string ...$roles): void
{
    require_login();
    if (!in_array(current_user()['role'], $roles, true)) {
        http_response_code(403);
        view('errors/403');
        exit;
    }
}

function can_manage(): bool
{
    $u = current_user();
    return $u && in_array($u['role'], ['admin', 'school'], true);
}

function can_rsvp(): bool
{
    $u = current_user();
    return $u && $u['role'] === 'student';
}

function current_school_id(): ?int
{
    $u = current_user();
    return $u && $u['role'] === 'school' ? (int)$u['school_id'] : null;
}

function can_manage_event(array $event): bool
{
    $u = current_user();
    if (!$u) return false;
    if ($u['role'] === 'admin') return true;
    return $u['role'] === 'school'
        && (int)($u['school_id'] ?? 0) === (int)$event['school_id'];
}

// ---------- Views / JSON ----------
function view(string $name, array $data = []): void
{
    extract($data);
    require __DIR__ . '/../views/layout/header.php';
    require __DIR__ . "/../views/$name.php";
    require __DIR__ . '/../views/layout/footer.php';
}

function json_response($data, int $code = 200)
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

function old(string $key, $default = ''): string
{
    return e($_POST[$key] ?? $default);
}

function format_date(string $dt): string
{
    return date('D, d M Y \a\t H:i', strtotime($dt));
}
