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
$coverageArea = api_text($body, 'coverage_area', 190, true);
$area = api_text($body, 'area', 190, true);
$message = api_text($body, 'message', 4000);

if ($email !== null && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    api_respond(['error' => 'Enter a valid email address.'], 422);
}

$coverageSettingsStatement = $pdo->prepare(
    'SELECT setting_value FROM site_settings WHERE setting_key = :setting_key'
);
$coverageSettingsStatement->execute(['setting_key' => 'coverage_areas']);
$coverageSettings = json_decode((string) $coverageSettingsStatement->fetchColumn(), true);

if (!is_array($coverageSettings)
    || (!in_array($coverageArea, $coverageSettings, true) && $coverageArea !== 'Other Area (Inquire)')) {
    api_respond(['error' => 'Choose a valid coverage area.'], 422);
}

$planId = $body['internet_plan_id'] ?? null;
if ($planId !== null && (!filter_var($planId, FILTER_VALIDATE_INT) || (int) $planId < 1)) {
    api_respond(['error' => 'Choose a valid internet plan.'], 422);
}

if ($planId !== null && $serviceType !== 'internet') {
    api_respond(['error' => 'An internet plan can only be selected for an internet request.'], 422);
}

if ($planId !== null) {
    $planStatement = $pdo->prepare(
        'SELECT id FROM internet_plans WHERE id = :id AND is_active = 1'
    );
    $planStatement->execute(['id' => (int) $planId]);

    if ($planStatement->fetchColumn() === false) {
        api_respond(['error' => 'That internet plan is no longer available.'], 422);
    }
}

$mpesaReference = api_text($body, 'mpesa_reference', 32);
if ($mpesaReference !== null
    && ($serviceType !== 'internet' || !preg_match('/^[A-Za-z0-9]{5,32}$/D', $mpesaReference))) {
    api_respond(['error' => 'Enter a valid M-PESA transaction code for an internet request.'], 422);
}

$statement = $pdo->prepare(
    'INSERT INTO service_inquiries
        (customer_name, email, phone, location, coverage_area, area, service_type,
         internet_plan_id, mpesa_reference, message)
     VALUES
        (:customer_name, :email, :phone, :location, :coverage_area, :area, :service_type,
         :internet_plan_id, :mpesa_reference, :message)'
);
$statement->execute([
    'customer_name' => $customerName,
    'email' => $email,
    'phone' => $phone,
    'location' => $coverageArea . ' — ' . $area,
    'coverage_area' => $coverageArea,
    'area' => $area,
    'service_type' => $serviceType,
    'internet_plan_id' => $planId === null ? null : (int) $planId,
    'mpesa_reference' => $mpesaReference,
    'message' => $message,
]);

api_respond(['message' => 'Your request has been received. Our team will be in touch.'], 201);
