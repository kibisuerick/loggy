<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
api_ensure_checkout_schema($pdo);

session_name('coregrazer_admin');
session_set_cookie_params([
    'httponly' => true,
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Strict',
]);
session_start();

function admin_is_authenticated(): bool
{
    return isset($_SESSION['admin_user_id']);
}

function admin_require_csrf(array $body): void
{
    $providedToken = $body['csrf_token'] ?? null;
    $sessionToken = $_SESSION['csrf_token'] ?? null;

    if (!is_string($providedToken) || !is_string($sessionToken) || !hash_equals($sessionToken, $providedToken)) {
        api_respond(['error' => 'Your session has expired. Refresh the page and try again.'], 403);
    }
}

function admin_dashboard_data(PDO $pdo): array
{
    $inquiries = $pdo->query(
        'SELECT i.id, i.customer_name, i.email, i.phone, i.location, i.coverage_area, i.area,
                i.service_type, i.message, i.mpesa_reference, i.status, i.created_at,
                p.name AS package_name
         FROM service_inquiries i
         LEFT JOIN internet_plans p ON p.id = i.internet_plan_id
         ORDER BY i.created_at DESC
         LIMIT 200'
    )->fetchAll();

    $orders = $pdo->query(
        'SELECT id, order_reference, customer_name, email, phone, delivery_location,
                coverage_area, delivery_address, notes, payment_method, mpesa_reference, status, created_at
         FROM `orders`
         ORDER BY created_at DESC
         LIMIT 200'
    )->fetchAll();

    $items = $pdo->query(
        'SELECT oi.product_order_id, oi.product_name_snapshot, oi.quantity
         FROM product_order_items oi
         INNER JOIN `orders` po ON po.id = oi.product_order_id
         ORDER BY po.created_at DESC, oi.id ASC
         LIMIT 1000'
    )->fetchAll();

    $orderItems = [];
    foreach ($items as $item) {
        $orderItems[(int) $item['product_order_id']][] = [
            'name' => $item['product_name_snapshot'],
            'quantity' => (int) $item['quantity'],
        ];
    }

    foreach ($orders as &$order) {
        $order['items'] = $orderItems[(int) $order['id']] ?? [];
    }
    unset($order);

    return [
        'inquiries' => $inquiries,
        'orders' => $orders,
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!admin_is_authenticated()) {
        api_respond(['error' => 'Sign in to view the admin dashboard.'], 401);
    }

    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    api_respond([
        'user' => [
            'name' => $_SESSION['admin_name'],
            'role' => $_SESSION['admin_role'],
        ],
        'csrf_token' => $_SESSION['csrf_token'],
        'data' => admin_dashboard_data($pdo),
    ]);
}

api_require_method('POST');
$body = api_read_json();
$action = $body['action'] ?? null;

if ($action === 'login') {
    $email = api_text($body, 'email', 190, true);
    $password = $body['password'] ?? null;

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)
        || !is_string($password)
        || $password === ''
        || strlen($password) > 255) {
        api_respond(['error' => 'Enter a valid email address and password.'], 422);
    }

    $now = time();
    $attempts = isset($_SESSION['login_attempts']) && is_array($_SESSION['login_attempts'])
        ? $_SESSION['login_attempts']
        : [];
    $attempts = array_values(array_filter($attempts, static function ($timestamp) use ($now): bool {
        return is_int($timestamp) && $timestamp >= $now - 900;
    }));
    if (count($attempts) >= 5) {
        $_SESSION['login_attempts'] = $attempts;
        api_respond(['error' => 'Too many sign-in attempts. Wait 15 minutes and try again.'], 429);
    }

    $statement = $pdo->prepare(
        'SELECT id, name, email, password_hash, role
         FROM users
         WHERE email = :email AND is_active = 1
         LIMIT 1'
    );
    $statement->execute(['email' => $email]);
    $user = $statement->fetch();

    if ($user === false || !password_verify($password, $user['password_hash'])) {
        $attempts[] = $now;
        $_SESSION['login_attempts'] = $attempts;
        api_respond(['error' => 'The email or password is incorrect.'], 401);
    }

    session_regenerate_id(true);
    $_SESSION['login_attempts'] = [];
    $_SESSION['admin_user_id'] = (int) $user['id'];
    $_SESSION['admin_name'] = $user['name'];
    $_SESSION['admin_role'] = $user['role'];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    api_respond([
        'message' => 'Signed in successfully.',
        'csrf_token' => $_SESSION['csrf_token'],
        'user' => [
            'name' => $user['name'],
            'role' => $user['role'],
        ],
    ]);
}

if (!admin_is_authenticated()) {
    api_respond(['error' => 'Sign in to continue.'], 401);
}

admin_require_csrf($body);

if ($action === 'logout') {
    $_SESSION = [];
    session_destroy();
    api_respond(['message' => 'Signed out.']);
}

$status = $body['status'] ?? null;
$id = $body['id'] ?? null;
if (!filter_var($id, FILTER_VALIDATE_INT) || (int) $id < 1 || !is_string($status)) {
    api_respond(['error' => 'Choose a valid record and status.'], 422);
}

$allowedStatuses = ['pending', 'contacted', 'completed'];
if (!in_array($status, $allowedStatuses, true)) {
    api_respond(['error' => 'Choose a valid status.'], 422);
}

if ($action === 'update_inquiry') {
    $table = 'service_inquiries';
} elseif ($action === 'update_order') {
    $table = '`orders`';
} else {
    api_respond(['error' => 'Choose a valid admin action.'], 422);
}

$update = $pdo->prepare("UPDATE $table SET status = :status WHERE id = :id");
$update->execute(['status' => $status, 'id' => (int) $id]);

if ($update->rowCount() === 0) {
    $exists = $pdo->prepare("SELECT id FROM $table WHERE id = :id");
    $exists->execute(['id' => (int) $id]);

    if ($exists->fetchColumn() === false) {
        api_respond(['error' => 'That record could not be found. Refresh the dashboard and try again.'], 404);
    }
}

api_respond(['message' => 'Status updated.']);
