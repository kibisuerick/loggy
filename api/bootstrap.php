<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function api_respond(array $body, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function api_require_method(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        header('Allow: ' . $method);
        api_respond(['error' => 'Method not allowed.'], 405);
    }
}

function api_read_json(): array
{
    $rawBody = file_get_contents('php://input');
    $body = json_decode($rawBody === false ? '' : $rawBody, true);

    if (!is_array($body)) {
        api_respond(['error' => 'Send a valid JSON request.'], 400);
    }

    return $body;
}

function api_text(array $body, string $key, int $maxLength, bool $required = false): ?string
{
    $value = $body[$key] ?? null;

    if ($value === null || $value === '') {
        if ($required) {
            api_respond(['error' => sprintf('%s is required.', ucfirst(str_replace('_', ' ', $key)))], 422);
        }

        return null;
    }

    if (!is_string($value)) {
        api_respond(['error' => sprintf('%s must be text.', ucfirst(str_replace('_', ' ', $key)))], 422);
    }

    $value = trim($value);

    if ($required && $value === '') {
        api_respond(['error' => sprintf('%s is required.', ucfirst(str_replace('_', ' ', $key)))], 422);
    }

    if (mb_strlen($value) > $maxLength) {
        api_respond(['error' => sprintf('%s must be %d characters or fewer.', ucfirst(str_replace('_', ' ', $key)), $maxLength)], 422);
    }

    return $value === '' ? null : $value;
}

function api_queue_notification(PDO $pdo, string $recordType, int $recordId): string
{
    if (!in_array($recordType, ['order', 'inquiry'], true) || $recordId < 1) {
        throw new InvalidArgumentException('A valid notification record is required.');
    }

    $token = bin2hex(random_bytes(32));
    $statement = $pdo->prepare(
        'INSERT INTO notification_outbox (token_hash, record_type, record_id)
         VALUES (:token_hash, :record_type, :record_id)'
    );
    $statement->execute([
        'token_hash' => hash('sha256', $token),
        'record_type' => $recordType,
        'record_id' => $recordId,
    ]);

    return $token;
}

function api_ensure_checkout_schema(PDO $pdo): void
{
    $requestHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $requestHost = preg_replace('/:\d+$/', '', $requestHost);
    $requestHost = trim((string) $requestHost, '[]');
    $isLocalRequest = in_array($requestHost, ['localhost', '127.0.0.1', '::1'], true)
        && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1', '::ffff:127.0.0.1'], true);
    if (!$isLocalRequest) {
        return;
    }

    $lock = $pdo->query("SELECT GET_LOCK('coregrazer_checkout_schema', 10)")->fetchColumn();
    if ((int) $lock !== 1) {
        throw new RuntimeException('The local checkout schema migration could not acquire its database lock.');
    }

    try {
        $columnMigrations = [
            'coverage_area' => 'ALTER TABLE `orders` ADD COLUMN coverage_area VARCHAR(80) NULL AFTER delivery_location',
            'delivery_address' => 'ALTER TABLE `orders` ADD COLUMN delivery_address VARCHAR(500) NULL AFTER coverage_area',
        ];
        $columnExists = $pdo->prepare(
            'SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table_name AND COLUMN_NAME = :column_name'
        );

        foreach ($columnMigrations as $columnName => $migration) {
            $columnExists->execute(['table_name' => 'orders', 'column_name' => $columnName]);
            if ((int) $columnExists->fetchColumn() === 0) {
                $pdo->exec($migration);
            }
        }

        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS notification_outbox (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                token_hash CHAR(64) NOT NULL,
                record_type ENUM('order', 'inquiry') NOT NULL,
                record_id BIGINT UNSIGNED NOT NULL,
                status ENUM('pending', 'sending', 'sent', 'failed') NOT NULL DEFAULT 'pending',
                attempt_count TINYINT UNSIGNED NOT NULL DEFAULT 0,
                error_message VARCHAR(500) NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                sent_at TIMESTAMP NULL,
                PRIMARY KEY (id),
                UNIQUE KEY uq_notification_outbox_token_hash (token_hash),
                KEY idx_notification_outbox_record (record_type, record_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
    } finally {
        $pdo->query("SELECT RELEASE_LOCK('coregrazer_checkout_schema')");
    }
}

try {
    $pdo = require dirname(__DIR__) . '/db_connect.php';
} catch (Throwable $exception) {
    error_log('Coregrazer API database connection failed: ' . $exception->getMessage());
    api_respond(['error' => 'The service is temporarily unavailable. Please try again later.'], 503);
}

set_exception_handler(static function (Throwable $exception): void {
    error_log('Coregrazer API request failed: ' . $exception->getMessage());
    api_respond(['error' => 'We could not complete your request right now. Please try again.'], 500);
});
