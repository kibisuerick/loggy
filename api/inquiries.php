<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
api_require_method('POST');
$body = api_read_json();

$allowedServiceTypes = ['internet', 'cctv', 'electric_fence', 'dstv', 'general'];
$serviceType = api_text($body, 'service_type', 30, true);

if (!in_array($serviceType, $allowedServiceTypes, true)) {
    api_respond(['error' => 'Choose a valid service.'], 422);
}

$customerName = api_text($body, 'customer_name', 150, true);
$phone = api_text($body, 'phone', 40, true);
$email = api_text($body, 'email', 190);
$location = api_text($body, 'location', 190);
$message = api_text($body, 'message', 4000);

if ($email !== null && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    api_respond(['error' => 'Enter a valid email address.'], 422);
}

$packageId = $body['internet_package_id'] ?? null;
if ($packageId !== null && (!filter_var($packageId, FILTER_VALIDATE_INT) || (int) $packageId < 1)) {
    api_respond(['error' => 'Choose a valid internet package.'], 422);
}

if ($packageId !== null && $serviceType !== 'internet') {
    api_respond(['error' => 'An internet package can only be selected for an internet request.'], 422);
}

if ($packageId !== null) {
    $packageStatement = $pdo->prepare(
        'SELECT id FROM internet_packages WHERE id = :id AND is_active = 1'
    );
    $packageStatement->execute(['id' => (int) $packageId]);

    if ($packageStatement->fetchColumn() === false) {
        api_respond(['error' => 'That internet package is no longer available.'], 422);
    }
}

$statement = $pdo->prepare(
    'INSERT INTO service_inquiries
        (customer_name, email, phone, location, service_type, internet_package_id, message)
     VALUES
        (:customer_name, :email, :phone, :location, :service_type, :internet_package_id, :message)'
);
$statement->execute([
    'customer_name' => $customerName,
    'email' => $email,
    'phone' => $phone,
    'location' => $location,
    'service_type' => $serviceType,
    'internet_package_id' => $packageId === null ? null : (int) $packageId,
    'message' => $message,
]);

api_respond(['message' => 'Your request has been received. Our team will be in touch.'], 201);
