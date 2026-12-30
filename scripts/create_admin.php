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

if ($name === '' || strlen($name) > 120 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    fwrite(STDERR, "Provide a name (up to 120 characters) and a valid email address.\n");
    exit(1);
}

if ($password === false || strlen($password) < 12 || strlen($password) > 255) {
    fwrite(STDERR, "Set ADMIN_INITIAL_PASSWORD to a password between 12 and 255 characters.\n");
    exit(1);
}

$pdo = require dirname(__DIR__) . '/db_connect.php';
$statement = $pdo->prepare(
    'INSERT INTO users (name, email, password_hash, role, is_active)
     VALUES (:name, :email, :password_hash, :role, 1)
     ON DUPLICATE KEY UPDATE
       name = VALUES(name),
       password_hash = VALUES(password_hash),
       role = VALUES(role),
       is_active = 1'
);
$statement->execute([
    'name' => $name,
    'email' => $email,
    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    'role' => 'admin',
]);

fwrite(STDOUT, "Admin account created or updated for $email.\n");
