<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
require dirname(__DIR__) . '/auth_guard.php';
$adminUser = require_login(true);
api_ensure_checkout_schema($pdo);

function admin_ensure_job_schema(PDO $pdo): void
{
    $requestHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $requestHost = preg_replace('/:\d+$/', '', $requestHost);
    $requestHost = trim((string) $requestHost, '[]');
    $isLocalRequest = in_array($requestHost, ['localhost', '127.0.0.1', '::1'], true)
        && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1', '::ffff:127.0.0.1'], true);
    if (!$isLocalRequest) {
        return;
    }

    $columns = [
        'service_inquiries' => [
            'assigned_technician_id' => 'INT NULL',
            'job_status' => "VARCHAR(40) NOT NULL DEFAULT 'Pending'",
            'technician_notes' => 'TEXT NULL',
        ],
        'orders' => [
            'assigned_technician_id' => 'INT NULL',
            'job_status' => "VARCHAR(40) NOT NULL DEFAULT 'Pending'",
            'technician_notes' => 'TEXT NULL',
            'payment_status' => "VARCHAR(40) NOT NULL DEFAULT 'Pending Verification'",
        ],
    ];
    $columnExists = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table_name AND COLUMN_NAME = :column_name'
    );

    foreach ($columns as $table => $tableColumns) {
        foreach ($tableColumns as $column => $definition) {
            $columnExists->execute(['table_name' => $table, 'column_name' => $column]);
            if ((int) $columnExists->fetchColumn() === 0) {
                $pdo->exec(sprintf('ALTER TABLE `%s` ADD COLUMN `%s` %s', $table, $column, $definition));
            }
        }
    }

    foreach (['service_inquiries', 'orders'] as $table) {
        $foreignKey = $table === 'orders' ? 'fk_orders_technician' : 'fk_service_inquiries_technician';
        $constraintExists = $pdo->prepare(
            'SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
             WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = :table_name
               AND CONSTRAINT_NAME = :constraint_name'
        );
        $constraintExists->execute(['table_name' => $table, 'constraint_name' => $foreignKey]);
        if ((int) $constraintExists->fetchColumn() === 0) {
            $pdo->exec(sprintf(
                'ALTER TABLE `%s` ADD CONSTRAINT `%s`
                 FOREIGN KEY (assigned_technician_id) REFERENCES admin_users (id) ON DELETE SET NULL',
                $table,
                $foreignKey
            ));
        }
    }

    $pdo->exec(
        "UPDATE `orders`
         SET payment_status = 'Unpaid / Pay on Delivery'
         WHERE payment_method = 'pay_on_delivery'
           AND payment_status = 'Pending Verification'"
    );
}

admin_ensure_job_schema($pdo);

function admin_dashboard_data(PDO $pdo, array $adminUser): array
{
    $isTechnician = $adminUser['role'] === 'technician';
    $inquiryColumns = $isTechnician
        ? 'i.id, i.customer_name, i.phone, i.coverage_area, i.area,
           i.service_type, i.job_status, i.technician_notes, i.assigned_technician_id,
           i.created_at, p.name AS package_name, technician.full_name AS technician_name,
           i.message'
        : 'i.id, i.customer_name, i.email, i.phone, i.location, i.coverage_area, i.area,
           i.service_type, i.message, i.mpesa_reference, i.status, i.job_status,
           i.technician_notes, i.assigned_technician_id, i.created_at,
           p.name AS package_name, technician.full_name AS technician_name';
    $inquiryFilter = '';
    $inquiryParameters = [];
    $orderFilter = '';
    $orderParameters = [];

    if ($isTechnician) {
        $zone = trim((string) ($adminUser['assigned_zone'] ?? ''));
        if (strcasecmp($zone, 'All') !== 0) {
            $inquiryFilter = 'WHERE i.assigned_technician_id = :inquiry_technician_id';
            $orderFilter = 'WHERE o.assigned_technician_id = :order_technician_id';
            $inquiryParameters['inquiry_technician_id'] = (int) $adminUser['id'];
            $orderParameters['order_technician_id'] = (int) $adminUser['id'];
        }
        if ($zone !== '' && strcasecmp($zone, 'All') !== 0) {
            $inquiryFilter = 'WHERE (i.assigned_technician_id = :inquiry_technician_id OR i.coverage_area = :inquiry_zone)';
            $orderFilter = 'WHERE (o.assigned_technician_id = :order_technician_id OR o.coverage_area = :order_zone)';
            $inquiryParameters['inquiry_zone'] = $zone;
            $orderParameters['order_zone'] = $zone;
        }
    }

    $inquiriesStatement = $pdo->prepare(
        "SELECT $inquiryColumns
         FROM service_inquiries i
         LEFT JOIN internet_plans p ON p.id = i.internet_plan_id
         LEFT JOIN admin_users technician ON technician.id = i.assigned_technician_id
         $inquiryFilter
         ORDER BY i.created_at DESC
         LIMIT 200"
    );
    $inquiriesStatement->execute($inquiryParameters);
    $inquiries = $inquiriesStatement->fetchAll();

    if ($isTechnician) {
        foreach ($inquiries as &$inquiry) {
            $inquiry['installation_option'] = 'N/A';
            if ($inquiry['service_type'] === 'internet') {
                $inquiry['installation_option'] = 'Needs Router';
                if (is_string($inquiry['message'])
                    && preg_match('/^Installation option:\s*([^\r\n]+)/mi', $inquiry['message'], $match) === 1
                    && (stripos($match[1], 'bring your own') !== false || stripos($match[1], 'BYOR') !== false)) {
                    $inquiry['installation_option'] = 'Own Router';
                }
            }
            unset($inquiry['message']);
        }
        unset($inquiry);
    }

    $orderColumns = $isTechnician
        ? 'o.id, o.order_reference, o.customer_name, o.phone, o.delivery_location,
           o.coverage_area, o.delivery_address, o.job_status, o.technician_notes,
           o.assigned_technician_id, o.created_at'
        : 'o.id, o.order_reference, o.customer_name, o.email, o.phone, o.delivery_location,
           o.coverage_area, o.delivery_address, o.notes, o.payment_method,
           o.mpesa_reference, o.payment_status, o.status, o.job_status,
           o.technician_notes, o.assigned_technician_id, o.created_at,
           technician.full_name AS technician_name';
    $ordersStatement = $pdo->prepare(
        "SELECT $orderColumns
         FROM `orders` o
         LEFT JOIN admin_users technician ON technician.id = o.assigned_technician_id
         $orderFilter
         ORDER BY o.created_at DESC
         LIMIT 200"
    );
    $ordersStatement->execute($orderParameters);
    $orders = $ordersStatement->fetchAll();

    $itemsFilter = str_replace('o.', 'po.', $orderFilter);
    $itemsStatement = $pdo->prepare(
        "SELECT oi.product_order_id, oi.product_name_snapshot, oi.quantity
         FROM product_order_items oi
         INNER JOIN `orders` po ON po.id = oi.product_order_id
         $itemsFilter
         ORDER BY po.created_at DESC, oi.id ASC
         LIMIT 1000"
    );
    $itemsStatement->execute($orderParameters);
    $items = $itemsStatement->fetchAll();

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

    $technicians = [];
    if (!$isTechnician) {
        $technicians = $pdo->query(
            "SELECT id, full_name, assigned_zone
             FROM admin_users
             WHERE role = 'technician' AND is_active = 1
             ORDER BY full_name ASC"
        )->fetchAll();
    }

    return [
        'inquiries' => $inquiries,
        'orders' => $orders,
        'technicians' => $technicians,
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    api_respond([
        'user' => [
            'name' => $adminUser['full_name'],
            'role' => $adminUser['role'],
            'assigned_zone' => $adminUser['assigned_zone'],
        ],
        'csrf_token' => auth_csrf_token(),
        'data' => admin_dashboard_data($pdo, $adminUser),
    ]);
}

api_require_method('POST');
$body = api_read_json();
$action = $body['action'] ?? null;
if (!is_string($action)) {
    api_respond(['error' => 'Choose a valid admin action.'], 422);
}

$actionRoles = [
    'update_inquiry' => ['super_admin', 'sales_billing'],
    'update_order' => ['super_admin', 'sales_billing'],
    'assign_technician' => ['super_admin', 'sales_billing'],
    'update_payment_status' => ['super_admin', 'sales_billing'],
    'update_job' => ['super_admin', 'sales_billing', 'technician'],
    'create_plan' => ['super_admin'],
    'update_plan' => ['super_admin'],
    'delete_plan' => ['super_admin'],
    'create_product' => ['super_admin'],
    'update_product' => ['super_admin'],
    'delete_product' => ['super_admin'],
    'update_site_settings' => ['super_admin'],
    'create_site_settings' => ['super_admin'],
    'delete_site_settings' => ['super_admin'],
    'create_site_setting' => ['super_admin'],
    'update_site_setting' => ['super_admin'],
    'delete_site_setting' => ['super_admin'],
    'create_coverage_neighborhood' => ['super_admin'],
    'update_coverage_neighborhood' => ['super_admin'],
    'delete_coverage_neighborhood' => ['super_admin'],
    'delete_inquiry' => ['super_admin'],
    'delete_order' => ['super_admin'],
];
if (!array_key_exists($action, $actionRoles)) {
    api_respond(['error' => 'Choose a valid admin action.'], 422);
}
require_role($actionRoles[$action]);

if (!auth_require_csrf(is_string($body['csrf_token'] ?? null) ? $body['csrf_token'] : null)) {
    api_respond(['error' => 'Your session has expired. Refresh the page and try again.'], 403);
}

if ($action === 'assign_technician') {
    $recordType = $body['record_type'] ?? 'inquiry';
    $recordId = $body['id'] ?? null;
    $technicianId = $body['assigned_technician_id'] ?? null;
    $tables = ['inquiry' => 'service_inquiries', 'order' => '`orders`'];
    if (!is_string($recordType) || !isset($tables[$recordType])
        || !filter_var($recordId, FILTER_VALIDATE_INT) || (int) $recordId < 1) {
        api_respond(['error' => 'Choose a valid record to assign.'], 422);
    }
    if ($technicianId !== null && $technicianId !== ''
        && (!filter_var($technicianId, FILTER_VALIDATE_INT) || (int) $technicianId < 1)) {
        api_respond(['error' => 'Choose a valid technician.'], 422);
    }
    $technicianId = $technicianId === null || $technicianId === '' ? null : (int) $technicianId;
    if ($technicianId !== null) {
        $technician = $pdo->prepare(
            "SELECT id FROM admin_users
             WHERE id = :id AND role = 'technician' AND is_active = 1"
        );
        $technician->execute(['id' => $technicianId]);
        if ($technician->fetchColumn() === false) {
            api_respond(['error' => 'Choose an active technician account.'], 422);
        }
    }

    $table = $tables[$recordType];
    $assignment = $pdo->prepare("UPDATE $table SET assigned_technician_id = :technician_id WHERE id = :id");
    $assignment->execute(['technician_id' => $technicianId, 'id' => (int) $recordId]);
    if ($assignment->rowCount() === 0) {
        $exists = $pdo->prepare("SELECT id FROM $table WHERE id = :id");
        $exists->execute(['id' => (int) $recordId]);
        if ($exists->fetchColumn() === false) {
            api_respond(['error' => 'That record could not be found. Refresh the dashboard and try again.'], 404);
        }
    }
    api_respond(['message' => 'Technician assignment updated.']);
}

if ($action === 'update_job') {
    $recordType = $body['record_type'] ?? 'inquiry';
    $recordId = $body['id'] ?? null;
    $jobStatus = $body['job_status'] ?? null;
    $technicianNotes = $body['technician_notes'] ?? null;
    $tables = ['inquiry' => ['service_inquiries', 'coverage_area'], 'order' => ['`orders`', 'coverage_area']];
    $jobStatuses = ['Pending', 'Scheduled', 'In Progress', 'Installed / Completed', 'Cancelled'];
    if (!is_string($recordType) || !isset($tables[$recordType])
        || !filter_var($recordId, FILTER_VALIDATE_INT) || (int) $recordId < 1
        || !is_string($jobStatus) || !in_array($jobStatus, $jobStatuses, true)) {
        api_respond(['error' => 'Choose a valid field job and status.'], 422);
    }
    if ($adminUser['role'] === 'technician'
        && !in_array($jobStatus, ['Scheduled', 'In Progress', 'Installed / Completed'], true)) {
        api_respond(['error' => 'Choose a valid field job status.'], 422);
    }
    if ($technicianNotes !== null && !is_string($technicianNotes)) {
        api_respond(['error' => 'Technician notes must be text.'], 422);
    }
    $technicianNotes = $technicianNotes === null ? null : trim($technicianNotes);
    if ($technicianNotes !== null && mb_strlen($technicianNotes) > 5000) {
        api_respond(['error' => 'Technician notes must be 5000 characters or fewer.'], 422);
    }

    [$table, $zoneColumn] = $tables[$recordType];
    if ($adminUser['role'] === 'technician') {
        $zone = trim((string) ($adminUser['assigned_zone'] ?? ''));
        if (strcasecmp($zone, 'All') !== 0) {
            $accessSql = 'assigned_technician_id = :assigned_id';
            $accessParameters = ['assigned_id' => (int) $adminUser['id'], 'id' => (int) $recordId];
            if ($zone !== '') {
                $accessSql = '(' . $accessSql . " OR $zoneColumn = :assigned_zone)";
                $accessParameters['assigned_zone'] = $zone;
            }
            $access = $pdo->prepare("SELECT id FROM $table WHERE id = :id AND $accessSql");
            $access->execute($accessParameters);
            if ($access->fetchColumn() === false) {
                api_respond(['error' => 'That field job is not assigned to your account or zone.'], 403);
            }
        }
    }

    $update = $pdo->prepare(
        "UPDATE $table SET job_status = :job_status, technician_notes = :technician_notes WHERE id = :id"
    );
    $update->execute([
        'job_status' => $jobStatus,
        'technician_notes' => $technicianNotes,
        'id' => (int) $recordId,
    ]);
    if ($update->rowCount() === 0) {
        $exists = $pdo->prepare("SELECT id FROM $table WHERE id = :id");
        $exists->execute(['id' => (int) $recordId]);
        if ($exists->fetchColumn() === false) {
            api_respond(['error' => 'That field job could not be found. Refresh the dashboard and try again.'], 404);
        }
    }
    api_respond(['message' => 'Field job updated.']);
}

if ($action === 'update_payment_status') {
    $recordId = $body['id'] ?? null;
    $paymentStatus = $body['payment_status'] ?? null;
    $paymentStatuses = ['Verified Paid', 'Invalid Code', 'Unpaid / Pay on Delivery'];
    if (!filter_var($recordId, FILTER_VALIDATE_INT) || (int) $recordId < 1
        || !is_string($paymentStatus) || !in_array($paymentStatus, $paymentStatuses, true)) {
        api_respond(['error' => 'Choose a valid order and payment status.'], 422);
    }
    $paymentUpdate = $pdo->prepare('UPDATE `orders` SET payment_status = :payment_status WHERE id = :id');
    $paymentUpdate->execute(['payment_status' => $paymentStatus, 'id' => (int) $recordId]);
    if ($paymentUpdate->rowCount() === 0) {
        $exists = $pdo->prepare('SELECT id FROM `orders` WHERE id = :id');
        $exists->execute(['id' => (int) $recordId]);
        if ($exists->fetchColumn() === false) {
            api_respond(['error' => 'That order could not be found. Refresh the dashboard and try again.'], 404);
        }
    }
    api_respond(['message' => 'Payment status updated.']);
}

if ($action === 'update_inquiry' || $action === 'update_order') {
    $status = $body['status'] ?? null;
    $recordId = $body['id'] ?? null;
    if (!filter_var($recordId, FILTER_VALIDATE_INT) || (int) $recordId < 1 || !is_string($status)) {
        api_respond(['error' => 'Choose a valid record and status.'], 422);
    }

    $allowedStatuses = ['pending', 'contacted', 'completed'];
    if (!in_array($status, $allowedStatuses, true)) {
        api_respond(['error' => 'Choose a valid status.'], 422);
    }

    $table = $action === 'update_inquiry' ? 'service_inquiries' : '`orders`';
    $update = $pdo->prepare("UPDATE $table SET status = :status WHERE id = :id");
    $update->execute(['status' => $status, 'id' => (int) $recordId]);

    if ($update->rowCount() === 0) {
        $exists = $pdo->prepare("SELECT id FROM $table WHERE id = :id");
        $exists->execute(['id' => (int) $recordId]);
        if ($exists->fetchColumn() === false) {
            api_respond(['error' => 'That record could not be found. Refresh the dashboard and try again.'], 404);
        }
    }

    api_respond(['message' => 'Status updated.']);
}

api_respond(['error' => 'That admin action is not available yet.'], 422);
