<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
api_require_method('POST');
api_ensure_checkout_schema($pdo);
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
$installationOption = null;
if ($serviceType === 'internet') {
    $installationOption = $body['installation_option'] ?? 'standard';
    if (!is_string($installationOption)
        || !in_array($installationOption, ['standard', 'own_router'], true)) {
        api_respond(['error' => 'Choose a valid fiber installation option.'], 422);
    }
}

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
$planPrice = null;
if ($planId !== null && (!filter_var($planId, FILTER_VALIDATE_INT) || (int) $planId < 1)) {
    api_respond(['error' => 'Choose a valid internet plan.'], 422);
}

if ($planId !== null && $serviceType !== 'internet') {
    api_respond(['error' => 'An internet plan can only be selected for an internet request.'], 422);
}

if ($planId !== null) {
    $planStatement = $pdo->prepare(
        'SELECT id, price_kes FROM internet_plans WHERE id = :id AND is_active = 1'
    );
    $planStatement->execute(['id' => (int) $planId]);

    $selectedPlan = $planStatement->fetch();
    if ($selectedPlan === false) {
        api_respond(['error' => 'That internet plan is no longer available.'], 422);
    }
    $planPrice = (float) $selectedPlan['price_kes'];
}

if ($serviceType === 'internet') {
    $feeSettingKey = $installationOption === 'own_router'
        ? 'byor_installation_fee_kes'
        : 'standard_installation_fee_kes';
    $feeStatement = $pdo->prepare(
        'SELECT setting_value FROM site_settings WHERE setting_key = :setting_key'
    );
    $feeStatement->execute(['setting_key' => $feeSettingKey]);
    $installationFeeValue = $feeStatement->fetchColumn();
    if ($installationFeeValue === false || !preg_match('/^\d+$/D', (string) $installationFeeValue)) {
        throw new RuntimeException('The configured fiber installation fee is missing or invalid.');
    }

    $installationFee = (int) $installationFeeValue;
    $optionLabel = $installationOption === 'own_router'
        ? 'Bring Your Own Compatible Router (BYOR)'
        : 'Standard Installation (includes router & setup)';
    $message = preg_replace(
        '/^(Installation option:|First month total:).*$(\R?)/mi',
        '',
        $message ?? ''
    );
    $message = trim((string) $message);
    $breakdown = sprintf(
        'Installation option: %s — one-time fee KES %s.',
        $optionLabel,
        number_format($installationFee)
    );
    if ($planPrice !== null) {
        $breakdown .= sprintf(
            "\nFirst month total: KES %s (KES %s monthly package + KES %s one-time installation).",
            number_format((int) round($planPrice + $installationFee)),
            number_format((int) round($planPrice)),
            number_format($installationFee)
        );
    }
    $message = trim($message === '' ? $breakdown : $message . "\n" . $breakdown);
    if (mb_strlen($message) > 4000) {
        api_respond(['error' => 'A little more detail must be 4000 characters or fewer.'], 422);
    }
}

$mpesaReference = api_text($body, 'mpesa_reference', 32);
if ($mpesaReference !== null
    && ($serviceType !== 'internet' || !preg_match('/^[A-Za-z0-9]{5,32}$/D', $mpesaReference))) {
    api_respond(['error' => 'Enter a valid M-PESA transaction code for an internet request.'], 422);
}

$notificationToken = null;
try {
    $pdo->beginTransaction();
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
        'location' => $coverageArea,
        'coverage_area' => $coverageArea,
        'area' => $area,
        'service_type' => $serviceType,
        'internet_plan_id' => $planId === null ? null : (int) $planId,
        'mpesa_reference' => $mpesaReference,
        'message' => $message,
    ]);

    $inquiryId = (int) $pdo->lastInsertId();
    $pdo->commit();
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Coregrazer service inquiry could not be saved: ' . $exception->getMessage());
    api_respond(['error' => 'We could not save your request right now. Please try again.'], 500);
}

$message = 'Your request has been saved. Our team will be notified.';
try {
    $notificationToken = api_queue_notification($pdo, 'inquiry', $inquiryId);
} catch (Throwable $exception) {
    error_log('Coregrazer inquiry email notification could not be queued: ' . $exception->getMessage());
    $message = 'Your request was saved, but the team email notification could not be queued.';
}

api_respond([
    'message' => $message,
    'notification_token' => $notificationToken,
], 201);
