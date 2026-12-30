<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
api_require_method('GET');
api_ensure_checkout_schema($pdo);

$defaultContactSettings = [
    'official_phone' => '0759506718',
    'official_phone_e164' => '+254759506718',
    'whatsapp_url' => 'https://wa.me/254759506718',
    'mpesa_send_money_number' => '0759506718',
    'support_email' => 'kibisuerick20@gmail.com',
];
$contactSettings = $pdo->prepare(
    'INSERT IGNORE INTO site_settings (setting_key, setting_value)
     VALUES (:setting_key, :setting_value)'
);
foreach ($defaultContactSettings as $key => $value) {
    $contactSettings->execute([
        'setting_key' => $key,
        'setting_value' => $value,
    ]);
}
$oldContactSettings = [
    'official_phone' => '0725012894',
    'official_phone_e164' => '+254725012894',
    'whatsapp_url' => 'https://wa.me/254725012894',
    'mpesa_send_money_number' => '0725012894',
    'support_email' => 'support@coregrazer.co.ke',
];
$migrateContactSetting = $pdo->prepare(
    'UPDATE site_settings
     SET setting_value = :new_value
     WHERE setting_key = :setting_key AND setting_value = :old_value'
);
foreach ($oldContactSettings as $key => $oldValue) {
    $migrateContactSetting->execute([
        'new_value' => $defaultContactSettings[$key],
        'setting_key' => $key,
        'old_value' => $oldValue,
    ]);
}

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

$defaultProducts = [
    ['Outdoor Drop Fiber Cable – 1km (1-Core, G.657A1)', 'outdoor-drop-fiber-1km-1core-g657a1', 'CG-FIB-OD-1C-1K', 'Fiber Cables', '1,000m UV-resistant outdoor FTTH drop cable drum; 1-core G.657A1 bend-insensitive fiber with steel messenger / FRP reinforcement.', 16500, 20],
    ['Outdoor Drop Fiber Cable – 2km (1-Core, G.657A1)', 'outdoor-drop-fiber-2km-1core-g657a1', 'CG-FIB-OD-1C-2K', 'Fiber Cables', '2,000m heavy-duty aerial / duct FTTH drop cable drum; 1-core G.657A1 fiber with outdoor reinforcement.', 31000, 12],
    ['Outdoor Drop Fiber Cable – 1km (2-Core, G.657A1)', 'outdoor-drop-fiber-1km-2core-g657a1', 'CG-FIB-OD-2C-1K', 'Fiber Cables', '1,000m outdoor reinforced FTTH drop cable drum; 2-core G.657A1 for primary and backup line routing.', 26000, 14],
    ['Outdoor Drop Fiber Cable – 2km (2-Core, G.657A1)', 'outdoor-drop-fiber-2km-2core-g657a1', 'CG-FIB-OD-2C-2K', 'Fiber Cables', '2,000m heavy-duty outdoor FTTH drop cable drum; 2-core G.657A1 for primary and backup line routing.', 49000, 8],
    ['Indoor FTTH Fiber Cable – 1km (1-Core, LSZH)', 'indoor-ftth-fiber-1km-1core-lszh', 'CG-FIB-IN-1C-1K', 'Fiber Cables', '1,000m white LSZH low-smoke indoor fiber cable drum; 1-core for neat interior FTTH routing.', 7500, 20],
    ['Indoor FTTH Fiber Cable – 1km (2-Core, LSZH)', 'indoor-ftth-fiber-1km-2core-lszh', 'CG-FIB-IN-2C-1K', 'Fiber Cables', '1,000m white LSZH low-smoke indoor fiber cable drum; 2-core for interior routing and spare fiber.', 11500, 18],
    ['Gigabit Fiber Media Converter Pair (Single-Mode, SC/UPC)', 'gigabit-sm-sc-upc-media-converter-pair', 'CG-NET-MC-GE-SM', 'OLT & Media Converters', 'A/B transceiver pair; 10/100/1000Mbps RJ45 to single-mode SC/UPC fiber, up to 20km, includes power adapters.', 6500, 16],
    ['GPON / EPON OLT – 4-Port Chassis', 'gpon-epon-olt-4-port', 'CG-NET-OLT-4P', 'OLT & Media Converters', 'Rack-mountable 4-PON-port ISP Optical Line Terminal with SFP uplinks for FTTH distribution; confirm optics and compatibility before purchase.', 48000, 5],
    ['GPON / EPON OLT – 8-Port Chassis', 'gpon-epon-olt-8-port', 'CG-NET-OLT-8P', 'OLT & Media Converters', 'Rack-mountable 8-PON-port ISP Optical Line Terminal with SFP uplinks for FTTH distribution; confirm optics and compatibility before purchase.', 86000, 3],
    ['SC/UPC Fast Field Connectors (10-Pack)', 'sc-upc-fast-field-connectors-10-pack', 'CG-FIB-ACC-SCUPC-10', 'Fiber Accessories', 'Pack of 10 SC/UPC fast field-installable connectors for compatible single-mode FTTH drop cable.', 3500, 30],
    ['Single-Mode Optical Patch Cord (SC/UPC, 3m)', 'single-mode-optical-patch-cord-sc-upc-3m', 'CG-FIB-PC-SCUPC-3M', 'Fiber Accessories', '3m single-mode OS2 patch cord with SC/UPC connectors for compatible optical equipment.', 650, 40],
    ['PLC Fiber Splitter (1x8, SC/UPC)', 'plc-fiber-splitter-1x8-sc-upc', 'CG-FIB-SPL-1X8', 'Fiber Accessories', '1x8 single-mode PLC splitter with SC/UPC connectors for passive FTTH distribution.', 900, 25],
    ['PLC Fiber Splitter (1x16, SC/UPC)', 'plc-fiber-splitter-1x16-sc-upc', 'CG-FIB-SPL-1X16', 'Fiber Accessories', '1x16 single-mode PLC splitter with SC/UPC connectors for passive FTTH distribution.', 1500, 20],
];
$seedProduct = $pdo->prepare(
    'INSERT IGNORE INTO products
        (name, slug, sku, category, description, price_kes, stock_quantity, is_active)
     VALUES
        (:name, :slug, :sku, :category, :description, :price_kes, :stock_quantity, 1)'
);
foreach ($defaultProducts as [$name, $slug, $sku, $category, $description, $price, $stock]) {
    $seedProduct->execute([
        'name' => $name,
        'slug' => $slug,
        'sku' => $sku,
        'category' => $category,
        'description' => $description,
        'price_kes' => $price,
        'stock_quantity' => $stock,
    ]);
}

$defaultProductImages = [
    'dual-band-wifi-router' => 'assets/images/products/wireless-router.jpg',
    '8-port-gigabit-switch' => 'assets/images/products/optical-network-rack.jpg',
    'cat6-ethernet-cable-305m' => 'assets/images/products/fiber-cable-reels.jpg',
    'fiber-patch-cord-scapc' => 'assets/images/products/optical-network-rack.jpg',
    'rj45-crimping-tool' => 'assets/images/image-fallback.svg',
    'outdoor-drop-fiber-1km-1core-g657a1' => 'assets/images/products/fiber-cable-reels.jpg',
    'outdoor-drop-fiber-2km-1core-g657a1' => 'assets/images/products/fiber-cable-reels.jpg',
    'outdoor-drop-fiber-1km-2core-g657a1' => 'assets/images/products/fiber-cable-reels.jpg',
    'outdoor-drop-fiber-2km-2core-g657a1' => 'assets/images/products/fiber-cable-reels.jpg',
    'indoor-ftth-fiber-1km-1core-lszh' => 'assets/images/products/fiber-cable-reels.jpg',
    'indoor-ftth-fiber-1km-2core-lszh' => 'assets/images/products/fiber-cable-reels.jpg',
    'gigabit-sm-sc-upc-media-converter-pair' => 'assets/images/products/optical-network-rack.jpg',
    'gpon-epon-olt-4-port' => 'assets/images/products/server-rack.jpg',
    'gpon-epon-olt-8-port' => 'assets/images/products/server-rack.jpg',
    'sc-upc-fast-field-connectors-10-pack' => 'assets/images/products/optical-network-rack.jpg',
    'single-mode-optical-patch-cord-sc-upc-3m' => 'assets/images/products/optical-network-rack.jpg',
    'plc-fiber-splitter-1x8-sc-upc' => 'assets/images/products/optical-network-rack.jpg',
    'plc-fiber-splitter-1x16-sc-upc' => 'assets/images/products/optical-network-rack.jpg',
];
$fillProductImage = $pdo->prepare(
    "UPDATE products
     SET image_path = :image_path
     WHERE slug = :slug AND (image_path IS NULL OR image_path = '')"
);
foreach ($defaultProductImages as $slug => $imagePath) {
    $fillProductImage->execute([
        'image_path' => $imagePath,
        'slug' => $slug,
    ]);
}

$plans = $pdo->query(
    'SELECT id, name, slug, speed_mbps, price_kes, description, is_popular
     FROM internet_plans
     WHERE is_active = 1
     ORDER BY sort_order ASC, id ASC'
)->fetchAll();

$products = $pdo->query(
    'SELECT id, name, slug, sku, category, description, price_kes, stock_quantity, image_path, is_featured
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
