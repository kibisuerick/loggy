<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

if ($argc < 3) {
    fwrite(STDERR, "Usage: php scripts/create_admin.php \"Admin name\" admin@example.com\n");
    exit(1);
}

$name = trim($argv[1]);
$email = trim($argv[2]);
$password = getenv('ADMIN_INITIAL_PASSWORD');

if ($name === '' || strlen($name) > 100 || filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 150) {
    fwrite(STDERR, "Provide a name (up to 100 characters) and a valid email address (up to 150 characters).\n");
    exit(1);
}

if ($password === false || strlen($password) < 12 || strlen($password) > 255) {
    fwrite(STDERR, "Set ADMIN_INITIAL_PASSWORD to a password between 12 and 255 characters.\n");
    exit(1);
}

$pdo = require dirname(__DIR__) . '/db_connect.php';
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
$statement = $pdo->prepare(
    'INSERT INTO admin_users (full_name, email, password_hash, role, is_active)
     VALUES (:name, :email, :password_hash, :role, 1)
     ON DUPLICATE KEY UPDATE
       full_name = VALUES(full_name),
       password_hash = VALUES(password_hash),
       role = VALUES(role),
       is_active = 1'
);
$statement->execute([
    'name' => $name,
    'email' => $email,
    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    'role' => 'super_admin',
]);

fwrite(STDOUT, "Super admin account created or updated for $email.\n");
