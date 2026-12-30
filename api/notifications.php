<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
api_require_method('POST');
api_ensure_checkout_schema($pdo);
$body = api_read_json();
$token = api_text($body, 'token', 64, true);

if (!preg_match('/^[a-f0-9]{64}$/D', $token)) {
    api_respond(['error' => 'The notification token is invalid.'], 422);
}

$lookup = $pdo->prepare(
    'SELECT id, record_type, record_id, status
     FROM notification_outbox
     WHERE token_hash = :token_hash
     LIMIT 1'
);
$lookup->execute(['token_hash' => hash('sha256', $token)]);
$notification = $lookup->fetch();
if ($notification === false) {
    api_respond(['error' => 'The notification request could not be found.'], 404);
}
if ($notification['status'] === 'sent') {
    api_respond(['message' => 'The team has been notified by email.']);
}
if ($notification['status'] === 'sending') {
    $staleSending = $pdo->prepare(
        "SELECT id FROM notification_outbox
         WHERE id = :id AND status = 'sending'
           AND updated_at >= DATE_SUB(CURRENT_TIMESTAMP, INTERVAL 15 MINUTE)"
    );
    $staleSending->execute(['id' => $notification['id']]);
    if ($staleSending->fetchColumn() !== false) {
        api_respond(['error' => 'The email notification is already being sent.'], 409);
    }
    $pdo->prepare(
        "UPDATE notification_outbox SET status = 'failed', error_message = 'Sending timed out.'
         WHERE id = :id"
    )->execute(['id' => $notification['id']]);
    $notification['status'] = 'failed';
}

$claim = $pdo->prepare(
    "UPDATE notification_outbox
     SET status = 'sending', attempt_count = attempt_count + 1, error_message = NULL
     WHERE id = :id AND status IN ('pending', 'failed')"
);
$claim->execute(['id' => $notification['id']]);
if ($claim->rowCount() !== 1) {
    api_respond(['error' => 'The email notification is already being processed.'], 409);
}

try {
    $recipient = (string) $pdo->query(
        "SELECT setting_value FROM site_settings WHERE setting_key = 'support_email'"
    )->fetchColumn();
    $sender = getenv('COREGRAZER_MAIL_FROM');
    if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('The team notification recipient is not configured.');
    }
    if (!is_string($sender) || !filter_var($sender, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('Set COREGRAZER_MAIL_FROM and configure PHP mail transport before sending email.');
    }
    if (!is_callable('mail')) {
        throw new RuntimeException('PHP mail() is not available on this server.');
    }

    $recordId = (int) $notification['record_id'];
    if ($notification['record_type'] === 'order') {
        $recordStatement = $pdo->prepare(
            'SELECT order_reference, customer_name, email, phone, coverage_area, delivery_address,
                    payment_method, mpesa_reference, notes
             FROM `orders` WHERE id = :id'
        );
        $recordStatement->execute(['id' => $recordId]);
        $record = $recordStatement->fetch();
        if ($record === false) {
            throw new RuntimeException('The saved product order could not be found.');
        }

        $itemsStatement = $pdo->prepare(
            'SELECT product_name_snapshot, unit_price_kes, quantity
             FROM product_order_items WHERE product_order_id = :id ORDER BY id ASC'
        );
        $itemsStatement->execute(['id' => $recordId]);
        $lines = [];
        $total = 0.0;
        foreach ($itemsStatement->fetchAll() as $item) {
            $lineTotal = (float) $item['unit_price_kes'] * (int) $item['quantity'];
            $total += $lineTotal;
            $lines[] = sprintf(
                '%d x %s — KES %s',
                (int) $item['quantity'],
                $item['product_name_snapshot'],
                number_format($lineTotal, 2)
            );
        }

        $subject = 'New Coregrazer shop order ' . $record['order_reference'];
        $message = implode("\n", [
            'A product order was saved on the Coregrazer website.',
            'Order reference: ' . $record['order_reference'],
            'Customer: ' . $record['customer_name'],
            'Phone: ' . $record['phone'],
            'Email: ' . ($record['email'] ?: 'Not provided'),
            'Delivery zone: ' . $record['coverage_area'],
            'Delivery address: ' . $record['delivery_address'],
            'Payment: ' . ($record['payment_method'] === 'mpesa' ? 'M-PESA Send Money' : 'Pay on Delivery / Installation'),
            'M-PESA code: ' . ($record['mpesa_reference'] ?: 'Not provided'),
            'Items:',
            ...$lines,
            'Order total: KES ' . number_format($total, 2),
            'Notes: ' . ($record['notes'] ?: 'None'),
        ]);
    } else {
        $recordStatement = $pdo->prepare(
            'SELECT i.customer_name, i.email, i.phone, i.coverage_area, i.area, i.service_type,
                    i.mpesa_reference, i.message, p.name AS plan_name, p.price_kes
             FROM service_inquiries i
             LEFT JOIN internet_plans p ON p.id = i.internet_plan_id
             WHERE i.id = :id'
        );
        $recordStatement->execute(['id' => $recordId]);
        $record = $recordStatement->fetch();
        if ($record === false) {
            throw new RuntimeException('The saved service inquiry could not be found.');
        }

        $serviceNames = [
            'internet' => 'Fiber internet / coverage',
            'cctv' => 'CCTV installation',
            'electric_fence' => 'Electric fencing',
            'dstv' => 'DStv installation',
            'general' => 'General inquiry',
        ];
        $subject = 'New Coregrazer website inquiry';
        $message = implode("\n", [
            'A service inquiry was saved on the Coregrazer website.',
            'Customer: ' . $record['customer_name'],
            'Phone: ' . $record['phone'],
            'Email: ' . ($record['email'] ?: 'Not provided'),
            'Service: ' . ($serviceNames[$record['service_type']] ?? $record['service_type']),
            'Fiber plan: ' . ($record['plan_name'] ?: 'Not selected'),
            'Coverage zone: ' . $record['coverage_area'],
            'Neighborhood: ' . $record['area'],
            'M-PESA code: ' . ($record['mpesa_reference'] ?: 'Not provided'),
            'Details: ' . ($record['message'] ?: 'None'),
        ]);
    }

    $headers = implode("\r\n", [
        'From: Coregrazer Technologies <' . $sender . '>',
        'Reply-To: ' . $sender,
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: PHP/' . PHP_VERSION,
    ]);
    if (!mail($recipient, $subject, $message, $headers)) {
        throw new RuntimeException('PHP could not hand the email to the configured mail transport.');
    }

    $complete = $pdo->prepare(
        "UPDATE notification_outbox
         SET status = 'sent', sent_at = CURRENT_TIMESTAMP, error_message = NULL
         WHERE id = :id"
    );
    $complete->execute(['id' => $notification['id']]);
} catch (Throwable $exception) {
    $fail = $pdo->prepare(
        "UPDATE notification_outbox
         SET status = 'failed', error_message = :error_message
         WHERE id = :id"
    );
    $fail->execute([
        'id' => $notification['id'],
        'error_message' => substr($exception->getMessage(), 0, 500),
    ]);
    error_log('Coregrazer email notification failed: ' . $exception->getMessage());
    api_respond(['error' => 'Your request was saved, but the team email could not be sent.'], 503);
}

api_respond(['message' => 'Your request was saved and the team was notified by email.']);
