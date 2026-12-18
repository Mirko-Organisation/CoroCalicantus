<?php
/* Coro Calicantus - login session for the reserved area (table "utenti").
   - session cookie: HttpOnly, SameSite=Lax, Secure on HTTPS
   - new session id after login (session_regenerate_id)
   - CSRF token for the login and logout forms */

if (!defined('CORO')) { exit; }

function session_begin(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) { return; }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
          || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('calicantus_sess');
    session_set_cookie_params([
        'lifetime' => 0,          // until the browser is closed
        'path'     => '/',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/** Pages of the reserved area must never be stored by browsers or proxies. */
function no_cache_headers(): void
{
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}

function csrf_token(): string
{
    session_begin();
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_ok(): bool
{
    session_begin();
    $sent = $_POST['csrf'] ?? '';
    return is_string($sent) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $sent);
}

/** The logged-in user (['id','username','ruolo']) or null. */
function current_user(): ?array
{
    session_begin();
    return isset($_SESSION['user']['id']) ? $_SESSION['user'] : null;
}

/** Sends visitors who are not logged in to the login page. */
function require_login(): array
{
    $user = current_user();
    if (!$user) {
        header('Location: area-riservata.php', true, 303);
        exit;
    }
    return $user;
}

/** Checks username + password against the table utenti.
    Returns the user row on success, null otherwise. */
function check_login(string $username, string $password): ?array
{
    $pdo = db();
    if (!$pdo) { return null; }
    try {
        $st = $pdo->prepare('SELECT id, username, password_hash, ruolo FROM utenti WHERE username = ? LIMIT 1');
        $st->execute([$username]);
        $row = $st->fetch();
    } catch (PDOException $e) {
        error_log('Coro Calicantus: login query failed: ' . $e->getMessage());
        return null;
    }
    // Same work whether the user exists or not (no hint about valid usernames).
    $hash = $row['password_hash'] ?? '$2y$10$o6CpzCuGg96j9e3uLm12M.MDQQn/Dss8tnWYJrL1h5ICcrU0BaskW';
    $ok = password_verify($password, $hash);
    if (!$row || !$ok) { return null; }

    // If PHP's default algorithm got stronger, store an updated hash.
    if (password_needs_rehash($row['password_hash'], PASSWORD_DEFAULT)) {
        try {
            $pdo->prepare('UPDATE utenti SET password_hash = ? WHERE id = ?')
                ->execute([password_hash($password, PASSWORD_DEFAULT), $row['id']]);
        } catch (PDOException $e) { /* not important */ }
    }
    return ['id' => (int) $row['id'], 'username' => $row['username'], 'ruolo' => $row['ruolo']];
}

function login_user(array $user): void
{
    session_begin();
    session_regenerate_id(true);
    $_SESSION['user'] = $user;
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function logout_user(): void
{
    session_begin();
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600, 'path' => $p['path'], 'secure' => $p['secure'],
        'httponly' => true, 'samesite' => 'Lax',
    ]);
    session_destroy();
}
