<?php

declare(strict_types=1);

$authPdo = require __DIR__ . '/db_connect.php';

function auth_ensure_admin_users(PDO $pdo): void
{
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS admin_users (
            id INT NOT NULL AUTO_INCREMENT,
            full_name VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL,
            phone VARCHAR(30) NULL,
            role ENUM('super_admin', 'sales_billing', 'technician') NOT NULL DEFAULT 'technician',
            assigned_zone VARCHAR(100) NULL,
            password_hash VARCHAR(255) NOT NULL,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            last_login_at DATETIME NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uq_admin_users_email (email),
            KEY idx_admin_users_active_role (is_active, role)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $hasSuperAdmin = $pdo->prepare(
        'SELECT EXISTS(
            SELECT 1 FROM admin_users WHERE email = :email
        )'
    );
    $hasSuperAdmin->execute(['email' => 'kibisuerick20@gmail.com']);
    if (!(bool) $hasSuperAdmin->fetchColumn()) {
        $seed = $pdo->prepare(
            'INSERT IGNORE INTO admin_users
                (full_name, email, role, assigned_zone, password_hash, is_active)
             SELECT :full_name, :email, :role, :assigned_zone, :password_hash, 1
             WHERE NOT EXISTS (SELECT 1 FROM admin_users LIMIT 1)'
        );
        $seed->execute([
            'full_name' => 'Erick Kibisu',
            'email' => 'kibisuerick20@gmail.com',
            'role' => 'super_admin',
            'assigned_zone' => 'All',
            'password_hash' => '$2y$10$k5b/t74v5uIjjIxx7obIa.Cs3WHf5OU0M5ZbnTqhkHmGgFjwB7Oq2',
        ]);
    }
}

auth_ensure_admin_users($authPdo);

if (session_status() !== PHP_SESSION_ACTIVE) {
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.use_strict_mode', '1');
        session_name('coregrazer_admin');
        session_set_cookie_params([
            'httponly' => true,
            'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'samesite' => 'Strict',
            'path' => '/',
        ]);
    }
    session_start();
}

function current_user(): ?array
{
    global $authPdo;
    static $checked = false;
    static $user = null;

    if ($checked) {
        return $user;
    }
    $checked = true;

    $userId = $_SESSION['user_id'] ?? null;
    if (!filter_var($userId, FILTER_VALIDATE_INT) || (int) $userId < 1) {
        return null;
    }

    $statement = $authPdo->prepare(
        'SELECT id, full_name, email, phone, role, assigned_zone, is_active
         FROM admin_users
         WHERE id = :id AND is_active = 1
         LIMIT 1'
    );
    $statement->execute(['id' => (int) $userId]);
    $user = $statement->fetch() ?: null;

    if ($user === null) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $parameters = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $parameters['path'],
                'domain' => $parameters['domain'],
                'secure' => $parameters['secure'],
                'httponly' => $parameters['httponly'],
                'samesite' => $parameters['samesite'] ?? 'Strict',
            ]);
        }
        session_destroy();
        return null;
    }

    return $user;
}

function require_login(bool $jsonResponse = false): array
{
    $user = current_user();
    if ($user !== null) {
        return $user;
    }

    if ($jsonResponse) {
        if (function_exists('api_respond')) {
            api_respond(['error' => 'Sign in to continue.'], 401);
        }
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Sign in to continue.']);
        exit;
    }

    header('Location: login.php', true, 302);
    exit;
}

function has_role(array $roles): bool
{
    $user = current_user();
    return $user !== null && in_array($user['role'], $roles, true);
}

function require_role(array $allowed_roles): array
{
    $user = current_user();
    if ($user !== null && in_array($user['role'], $allowed_roles, true)) {
        return $user;
    }

    http_response_code(403);
    $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $isApiRequest = strpos($scriptName, '/api/') !== false;
    if ($isApiRequest && function_exists('api_respond')) {
        api_respond(['error' => 'You do not have permission to perform this action.'], 403);
    }

    if ($isApiRequest) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'You do not have permission to perform this action.']);
        exit;
    }

    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Access Denied</title></head><body><main><h1>Access denied</h1><p>You do not have permission to view this page.</p><p><a href="admin.php">Return to the team workspace</a></p></main></body></html>';
    exit;
}

function can_access(string $permission): bool
{
    $permissions = [
        'manage_pricing' => ['super_admin'],
        'manage_plans' => ['super_admin'],
        'manage_products' => ['super_admin'],
        'manage_site_settings' => ['super_admin'],
        'delete_records' => ['super_admin'],
        'verify_payments' => ['super_admin', 'sales_billing'],
        'inquiry_triage' => ['super_admin', 'sales_billing'],
        'assign_technicians' => ['super_admin', 'sales_billing'],
        'update_field_jobs' => ['super_admin', 'sales_billing', 'technician'],
    ];
    $allowedRoles = $permissions[$permission] ?? [];

    return $allowedRoles !== [] && has_role($allowedRoles);
}

function auth_csrf_token(): string
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function auth_require_csrf(?string $providedToken): bool
{
    $sessionToken = $_SESSION['csrf_token'] ?? null;
    return is_string($providedToken)
        && is_string($sessionToken)
        && hash_equals($sessionToken, $providedToken);
}
