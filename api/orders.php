<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
api_require_method('POST');
$body = api_read_json();

$customerName = api_text($body, 'customer_name', 150, true);
$phone = api_text($body, 'phone', 40, true);
$email = api_text($body, 'email', 190);
$location = api_text($body, 'delivery_location', 190);
$notes = api_text($body, 'notes', 2000);
$paymentMethod = api_text($body, 'payment_method', 30, true);
$mpesaReference = api_text($body, 'mpesa_reference', 32);

if ($email !== null && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    api_respond(['error' => 'Enter a valid email address.'], 422);
}

if (!in_array($paymentMethod, ['mpesa', 'pay_on_delivery'], true)) {
    api_respond(['error' => 'Choose M-PESA or Pay on Delivery / Installation.'], 422);
}

if ($paymentMethod === 'mpesa'
    && ($mpesaReference === null || !preg_match('/^[A-Za-z0-9]{5,32}$/D', $mpesaReference))) {
    api_respond(['error' => 'Enter a valid M-PESA transaction code.'], 422);
}

if ($paymentMethod === 'pay_on_delivery' && $mpesaReference !== null) {
    api_respond(['error' => 'Remove the M-PESA transaction code when choosing Pay on Delivery / Installation.'], 422);
}

$requestedItems = $body['items'] ?? null;
if (!is_array($requestedItems) || count($requestedItems) < 1 || count($requestedItems) > 20) {
    api_respond(['error' => 'Add between 1 and 20 products to your order.'], 422);
}

$quantities = [];
foreach ($requestedItems as $item) {
    if (!is_array($item)
        || !filter_var($item['product_id'] ?? null, FILTER_VALIDATE_INT)
        || !filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT)) {
        api_respond(['error' => 'One or more cart items are invalid.'], 422);
    }

    $productId = (int) $item['product_id'];
    $quantity = (int) $item['quantity'];
    if ($productId < 1 || $quantity < 1 || $quantity > 20) {
        api_respond(['error' => 'Product quantities must be between 1 and 20.'], 422);
    }

    $quantities[$productId] = ($quantities[$productId] ?? 0) + $quantity;
    if ($quantities[$productId] > 20) {
        api_respond(['error' => 'A product quantity cannot exceed 20.'], 422);
    }
}

$productIds = array_keys($quantities);
$placeholders = implode(',', array_fill(0, count($productIds), '?'));
$productStatement = $pdo->prepare(
    "SELECT id, name, sku, price_kes, stock_quantity
     FROM products
     WHERE is_active = 1 AND id IN ($placeholders)"
);
$productStatement->execute($productIds);
$products = [];
foreach ($productStatement->fetchAll() as $product) {
    $products[(int) $product['id']] = $product;
}

if (count($products) !== count($quantities)) {
    api_respond(['error' => 'One or more products are no longer available. Refresh the catalog and try again.'], 422);
}

foreach ($quantities as $productId => $quantity) {
    if ((int) $products[$productId]['stock_quantity'] < $quantity) {
        api_respond(['error' => sprintf('There is not enough stock for %s.', $products[$productId]['name'])], 422);
    }
}

$orderReference = 'CG-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

try {
    $pdo->beginTransaction();
    $orderStatement = $pdo->prepare(
        'INSERT INTO `orders`
            (order_reference, customer_name, email, phone, delivery_location, notes, payment_method, mpesa_reference)
         VALUES
            (:order_reference, :customer_name, :email, :phone, :delivery_location, :notes, :payment_method, :mpesa_reference)'
    );
    $orderStatement->execute([
        'order_reference' => $orderReference,
        'customer_name' => $customerName,
        'email' => $email,
        'phone' => $phone,
        'delivery_location' => $location,
        'notes' => $notes,
        'payment_method' => $paymentMethod,
        'mpesa_reference' => $mpesaReference,
    ]);

    $orderId = (int) $pdo->lastInsertId();
    $itemStatement = $pdo->prepare(
        'INSERT INTO product_order_items
            (product_order_id, product_id, product_name_snapshot, sku_snapshot, unit_price_kes, quantity)
         VALUES
            (:product_order_id, :product_id, :product_name_snapshot, :sku_snapshot, :unit_price_kes, :quantity)'
    );

    foreach ($quantities as $productId => $quantity) {
        $product = $products[$productId];
        $itemStatement->execute([
            'product_order_id' => $orderId,
            'product_id' => $productId,
            'product_name_snapshot' => $product['name'],
            'sku_snapshot' => $product['sku'],
            'unit_price_kes' => $product['price_kes'],
            'quantity' => $quantity,
        ]);
    }

    $pdo->commit();
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Coregrazer product order could not be saved: ' . $exception->getMessage());
    api_respond(['error' => 'We could not save your order right now. Please try again.'], 500);
}

api_respond([
    'message' => 'Your product order has been received.',
    'order_reference' => $orderReference,
], 201);
