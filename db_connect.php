<?php

declare(strict_types=1);

$localHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
$localHost = preg_replace('/:\d+$/', '', $localHost);
$localHost = trim((string) $localHost, '[]');
$localClient = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1', '::ffff:127.0.0.1'], true);
$useLocalDefaults = PHP_SAPI === 'cli'
    || (in_array($localHost, ['localhost', '127.0.0.1', '::1'], true) && $localClient);

$defaults = [
    'DB_HOST' => '127.0.0.1',
    'DB_NAME' => 'coregrazer_db',
    'DB_USER' => 'root',
    'DB_PASS' => '',
];
$databaseConfig = [];

foreach ($defaults as $variable => $default) {
    $value = getenv($variable);
    if ($value === false) {
        if (!$useLocalDefaults) {
            throw new RuntimeException(
                sprintf('The %s environment variable must be configured outside local XAMPP.', $variable)
            );
        }

        $value = $default;
    }

    $databaseConfig[$variable] = $value;
}

if (!preg_match('/^[A-Za-z0-9_]+$/D', $databaseConfig['DB_NAME'])) {
    throw new RuntimeException('DB_NAME may contain only letters, numbers, and underscores.');
}

$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=utf8mb4;connect_timeout=5',
    $databaseConfig['DB_HOST'],
    $databaseConfig['DB_NAME']
);

try {
    $pdo = new PDO($dsn, $databaseConfig['DB_USER'], $databaseConfig['DB_PASS'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $exception) {
    $mysqlErrorCode = $exception->errorInfo[1] ?? null;
    if ($mysqlErrorCode !== 1049) {
        throw $exception;
    }

    $serverPdo = new PDO(
        sprintf('mysql:host=%s;charset=utf8mb4;connect_timeout=5', $databaseConfig['DB_HOST']),
        $databaseConfig['DB_USER'],
        $databaseConfig['DB_PASS'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $serverPdo->exec(
        sprintf(
            'CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci',
            $databaseConfig['DB_NAME']
        )
    );

    $pdo = new PDO($dsn, $databaseConfig['DB_USER'], $databaseConfig['DB_PASS'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

return $pdo;
