<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
require dirname(__DIR__) . '/auth_guard.php';
$adminUser = require_login(true);
api_ensure_checkout_schema($pdo);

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
    api_respond([
        'user' => [
            'name' => $adminUser['full_name'],
            'role' => $adminUser['role'],
        ],
        'csrf_token' => auth_csrf_token(),
        'data' => admin_dashboard_data($pdo),
    ]);
}

api_require_method('POST');
$body = api_read_json();
$action = $body['action'] ?? null;

if (!auth_require_csrf(is_string($body['csrf_token'] ?? null) ? $body['csrf_token'] : null)) {
    api_respond(['error' => 'Your session has expired. Refresh the page and try again.'], 403);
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
