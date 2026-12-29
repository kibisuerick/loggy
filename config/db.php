<?php

declare(strict_types=1);

$requiredEnvironmentVariables = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'];
$databaseConfig = [];

foreach ($requiredEnvironmentVariables as $variable) {
    $value = getenv($variable);

    if ($value === false) {
        throw new RuntimeException(
            sprintf('The %s environment variable must be configured.', $variable)
        );
    }

    $databaseConfig[$variable] = $value;
}

$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=utf8mb4',
    $databaseConfig['DB_HOST'],
    $databaseConfig['DB_NAME']
);

$pdo = new PDO($dsn, $databaseConfig['DB_USER'], $databaseConfig['DB_PASS'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);

return $pdo;
