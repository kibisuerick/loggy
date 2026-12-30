<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
api_require_method('GET');

$feeSettings = $pdo->prepare(
    'INSERT IGNORE INTO site_settings (setting_key, setting_value)
     VALUES (:setting_key, :setting_value)'
);
$feeSettings->execute([
    'setting_key' => 'standard_installation_fee_kes',
    'setting_value' => '1500',
]);
$feeSettings->execute([
    'setting_key' => 'byor_installation_fee_kes',
    'setting_value' => '500',
]);

$plans = $pdo->query(
    'SELECT id, name, slug, speed_mbps, price_kes, description, is_popular
     FROM internet_plans
     WHERE is_active = 1
     ORDER BY sort_order ASC, id ASC'
)->fetchAll();

$products = $pdo->query(
    'SELECT id, name, slug, sku, category, description, price_kes, stock_quantity, is_featured
     FROM products
     WHERE is_active = 1 AND stock_quantity > 0
     ORDER BY is_featured DESC, category ASC, name ASC'
)->fetchAll();

$settingsRows = $pdo->query(
    'SELECT setting_key, setting_value FROM site_settings'
)->fetchAll();
$settings = [];
foreach ($settingsRows as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

if (isset($settings['coverage_areas'])) {
    $coverageAreas = json_decode($settings['coverage_areas'], true);
    if (!is_array($coverageAreas)) {
        throw new UnexpectedValueException('The configured coverage areas are invalid.');
    }
    $settings['coverage_areas'] = $coverageAreas;
}

api_respond([
    'plans' => $plans,
    'packages' => $plans,
    'products' => $products,
    'site_settings' => $settings,
]);
