<?php
/**
 * Authentication API Endpoint (/api/auth.php)
 * Handles owner login, session validation, logout, and password updates.
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

// Configure secure session
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.use_only_cookies', '1');
    session_name(SESSION_NAME);
    session_start();
}

send_cors_headers();

define('AUTH_DATA_FILE', DATA_DIR . DIRECTORY_SEPARATOR . 'auth.json');

/**
 * Get current admin credentials (from file or config default)
 */
function get_admin_credentials(): array {
    $customAuth = load_json_file(AUTH_DATA_FILE, []);
    $username = $customAuth['username'] ?? ADMIN_USERNAME;
    $passwordHash = $customAuth['password_hash'] ?? ADMIN_PASSWORD_HASH;
    return ['username' => $username, 'password_hash' => $passwordHash];
}

/**
 * Check if current user is authenticated as admin
 */
function is_admin_authenticated(): bool {
    return !empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Enforce admin authentication
 */
function require_admin_auth(): void {
    if (!is_admin_authenticated()) {
        json_response(['error' => 'Unauthorized. Please login.'], 401);
    }
}

// Only execute routing if auth.php is the direct target endpoint
$scriptName = basename($_SERVER['SCRIPT_FILENAME'] ?? '');
if ($scriptName !== 'auth.php') {
    return;
}

$action = $_GET['action'] ?? (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' ? 'check' : 'login');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

switch ($action) {
    case 'login':
        if ($method !== 'POST') {
            json_response(['error' => 'Method not allowed'], 405);
        }

        // Support both JSON body and standard POST form data
        $input = json_decode(file_get_contents('php://input'), true);
        if (!is_array($input)) {
            $input = $_POST;
        }

        $username = trim((string)($input['username'] ?? ''));
        $password = (string)($input['password'] ?? '');

        if ($username === '' || $password === '') {
            json_response(['error' => 'Username and password are required'], 400);
        }

        $creds = get_admin_credentials();

        // Verify username and password
        if ($username === $creds['username'] && password_verify($password, $creds['password_hash'])) {
            // Regenerate session ID for security
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $username;
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['login_time'] = time();

            json_response([
                'success'    => true,
                'message'    => 'Login successful',
                'username'   => $username,
                'csrf_token' => $_SESSION['csrf_token'],
            ], 200);
        } else {
            // Simulated delay to prevent timing attacks / brute force
            usleep(200000);
            json_response(['error' => 'Invalid username or password'], 401);
        }
        break;

    case 'check':
        if (is_admin_authenticated()) {
            json_response([
                'authenticated' => true,
                'username'      => $_SESSION['admin_username'] ?? 'admin',
                'csrf_token'    => $_SESSION['csrf_token'] ?? '',
            ], 200);
        } else {
            json_response(['authenticated' => false], 200);
        }
        break;

    case 'logout':
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        json_response(['success' => true, 'message' => 'Logged out successfully'], 200);
        break;

    case 'change_password':
        require_admin_auth();
        if ($method !== 'POST') {
            json_response(['error' => 'Method not allowed'], 405);
        }

        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $currentPassword = (string)($input['current_password'] ?? '');
        $newPassword = (string)($input['new_password'] ?? '');

        if (strlen($newPassword) < 8) {
            json_response(['error' => 'New password must be at least 8 characters long'], 400);
        }

        $creds = get_admin_credentials();
        if (!password_verify($currentPassword, $creds['password_hash'])) {
            json_response(['error' => 'Current password is incorrect'], 400);
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        save_json_file(AUTH_DATA_FILE, [
            'username'      => $creds['username'],
            'password_hash' => $newHash,
            'updated_at'    => date('c'),
        ]);

        json_response(['success' => true, 'message' => 'Password updated successfully'], 200);
        break;

    default:
        json_response(['error' => 'Invalid action'], 400);
}
