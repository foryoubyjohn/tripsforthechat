<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/compare.php';

function tftc_session_start(): void
{
    if (session_status() !== PHP_SESSION_NONE) {
        return;
    }
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_samesite', 'Lax');
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function csrf_token(): string
{
    tftc_session_start();
    if (empty($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    tftc_session_start();
    $sent = (string) ($_POST['csrf'] ?? '');
    if ($sent === '' || !hash_equals((string) ($_SESSION['csrf'] ?? ''), $sent)) {
        http_response_code(400);
        exit('That form expired. Go back and try again.');
    }
}

function flash_set(string $type, string $message): void
{
    tftc_session_start();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function flash_take(): ?array
{
    tftc_session_start();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}

function current_user(): ?array
{
    tftc_session_start();
    $id = (int) ($_SESSION['user_id'] ?? 0);
    if ($id < 1) {
        return null;
    }
    if (isset($_SESSION['login_time']) && (time() - (int) $_SESSION['login_time']) > SESSION_LIFETIME) {
        logout_user();
        return null;
    }
    static $user = false;
    if ($user === false) {
        $user = db_one('SELECT id, name, email, role FROM users WHERE id = ?', [$id]);
    }
    return $user;
}

function require_login(): array
{
    $user = current_user();
    if ($user === null) {
        flash_set('err', 'Log in to get into the trip desk.');
        header('Location: /login');
        exit;
    }
    return $user;
}

function is_admin(?array $user = null): bool
{
    $user = $user ?? current_user();
    return $user !== null && $user['role'] === 'admin';
}

function login_user(string $email, string $password): bool
{
    $user = db_one('SELECT * FROM users WHERE email = ?', [strtolower(trim($email))]);
    if ($user === null || !password_verify($password, $user['password_hash'])) {
        return false;
    }
    tftc_session_start();
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['login_time'] = time();
    db_query('UPDATE users SET last_login = NOW() WHERE id = ?', [$user['id']]);
    return true;
}

function logout_user(): void
{
    tftc_session_start();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', (bool) $params['secure'], (bool) $params['httponly']);
    }
    session_destroy();
}

function register_user(string $name, string $email, string $password, string $invite): array
{
    $name = trim($name);
    $email = strtolower(trim($email));
    $invite = trim($invite);
    $expected = setting('invite_code', '');

    if (strlen($name) < 2 || strlen($name) > 80) {
        return ['ok' => false, 'message' => 'Please use your real first and last name.'];
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'message' => 'That email does not look right.'];
    }
    if (strlen($password) < 8) {
        return ['ok' => false, 'message' => 'Password needs at least 8 characters.'];
    }
    if ($expected === '' || !hash_equals($expected, $invite)) {
        return ['ok' => false, 'message' => 'That invite code is not right. Ask in the group chat.'];
    }
    if (db_one('SELECT id FROM users WHERE email = ?', [$email]) !== null) {
        return ['ok' => false, 'message' => 'That email already has an account. Log in instead.'];
    }

    $admins = (int) db_value('SELECT COUNT(*) FROM users WHERE role = ?', ['admin']);
    $role = $admins === 0 ? 'admin' : 'member';
    $id = db_insert(
        'INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)',
        [$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]
    );

    tftc_session_start();
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $id;
    $_SESSION['login_time'] = time();

    return ['ok' => true, 'message' => $role === 'admin' ? 'You are in — and you are the first admin.' : 'You are in.'];
}
