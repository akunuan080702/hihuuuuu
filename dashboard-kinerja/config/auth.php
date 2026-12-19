<?php
/**
 * Session & Role-Based Authentication Helpers
 */

declare(strict_types=1);

require_once __DIR__ . '/database.php';

/**
 * Start PHP session with secure cookie defaults.
 */
function startAppSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

/**
 * Return authenticated user payload from session, or null if not logged in.
 */
function currentUser(): ?array
{
    startAppSession();
    if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
        return null;
    }
    return $_SESSION['user'];
}

/**
 * Attempt login using username and password against MySQL `users` table.
 */
function attemptLogin(string $username, string $password): ?array
{
    $username = trim($username);
    if ($username === '' || $password === '') {
        return null;
    }

    $pdo = getDbConnection();
    $stmt = $pdo->prepare(
        'SELECT id, username, password_hash, nama_lengkap, role
         FROM users
         WHERE username = :username
         LIMIT 1'
    );
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, (string) $user['password_hash'])) {
        return null;
    }

    startAppSession();
    session_regenerate_id(true);

    $sessionUser = [
        'id'           => (int) $user['id'],
        'username'     => $user['username'],
        'nama_lengkap' => $user['nama_lengkap'],
        'role'         => $user['role'],
    ];
    $_SESSION['user'] = $sessionUser;

    return $sessionUser;
}

/**
 * Destroy active session and clear session cookie.
 */
function logoutUser(): void
{
    startAppSession();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'] ?? '',
            (bool) ($params['secure'] ?? false),
            (bool) ($params['httponly'] ?? true)
        );
    }
    session_destroy();
}

/**
 * Ensure request is authenticated.
 */
function requireAuth(bool $jsonMode = false): array
{
    $user = currentUser();
    if ($user !== null) {
        return $user;
    }

    if ($jsonMode) {
        jsonResponse([
            'status'  => 'error',
            'message' => 'Sesi login berakhir atau belum login. Silakan login kembali.',
        ], 401);
    }

    header('Location: login.php');
    exit;
}

/**
 * Ensure authenticated user has `admin` role.
 */
function requireAdmin(bool $jsonMode = false): array
{
    $user = requireAuth($jsonMode);
    if (($user['role'] ?? '') === 'admin') {
        return $user;
    }

    if ($jsonMode) {
        jsonResponse([
            'status'  => 'error',
            'message' => 'Akses ditolak. Hanya Administrator yang dapat mengubah atau mengimpor data.',
        ], 403);
    }

    header('Location: index.php?error=forbidden');
    exit;
}

/**
 * Generate or return the session CSRF token.
 */
function getCsrfToken(): string
{
    startAppSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token from X-CSRF-Token header or POST field.
 */
function verifyCsrfToken(bool $jsonMode = false): void
{
    $sessionToken = getCsrfToken();
    $headerToken  = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $postToken    = $_POST['csrf_token'] ?? '';
    $provided     = $headerToken !== '' ? (string) $headerToken : (string) $postToken;

    if (!hash_equals($sessionToken, $provided)) {
        if ($jsonMode) {
            jsonResponse([
                'status'  => 'error',
                'message' => 'Token keamanan (CSRF) tidak valid. Silakan muat ulang halaman.',
            ], 403);
        }
        http_response_code(403);
        exit('Token keamanan tidak valid. Silakan muat ulang halaman.');
    }
}

/**
 * Record an audit log entry safely without breaking primary action on failure.
 */
function recordAuditLog(PDO $pdo, array $user, string $action, string $section, string $satkerKode = '', ?int $tahun = null, string $detail = ''): void
{
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO audit_logs (user_id, username, action, section, satker_kode, tahun, detail)
             VALUES (:uid, :uname, :act, :sec, :kode, :tahun, :detail)'
        );
        $stmt->execute([
            ':uid'    => $user['id'] ?? null,
            ':uname'  => $user['username'] ?? 'system',
            ':act'    => $action,
            ':sec'    => $section,
            ':kode'   => $satkerKode,
            ':tahun'  => $tahun,
            ':detail' => mb_substr($detail, 0, 250),
        ]);
    } catch (Throwable $_e) {
        // Ignore audit table error so primary flow remains resilient
    }
}
