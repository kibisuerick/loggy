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
