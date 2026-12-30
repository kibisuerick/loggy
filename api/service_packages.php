<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
api_require_method('GET');

$serviceType = $_GET['service_type'] ?? '';
$allowedServices = ['cctv', 'electric_fence', 'dstv'];
if (!is_string($serviceType) || !in_array($serviceType, $allowedServices, true)) {
    api_respond(['error' => 'Choose a valid installation service.'], 422);
}

$pdo->exec(
    "CREATE TABLE IF NOT EXISTS service_packages (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        service_type VARCHAR(32) NOT NULL,
        slug VARCHAR(100) NOT NULL,
        name VARCHAR(160) NOT NULL,
        description TEXT NOT NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_service_packages_type_slug (service_type, slug),
        KEY idx_service_packages_active_order (service_type, is_active, sort_order)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
);

$defaultPackages = [
    'cctv' => [
        ['residential-4-camera-kit', 'Residential 4-Camera Kit', 'Four HD/IP night-vision cameras, mobile viewing setup, and DVR/NVR recording for a home.', 1],
        ['commercial-8-camera-kit', 'Commercial 8-Camera Kit', 'Eight-camera coverage for a shop or workplace, with remote viewing and recording setup.', 2],
        ['cctv-maintenance-upgrade', 'Maintenance / Upgrade', 'CCTV fault diagnosis, camera replacements, recording upgrades, and maintenance.', 3],
    ],
    'electric_fence' => [
        ['wall-top-perimeter', 'Wall-Top Perimeter', 'Wall-top electric fencing with an appropriately sized energizer and alarm connection.', 1],
        ['high-security-razor-electric', 'High-Security Razor + Electric', 'Combined razor wire and electric perimeter protection with alarm integration.', 2],
        ['energizer-repair', 'Energizer Repair', 'Energizer, battery, siren, and perimeter fault inspection and repair.', 3],
    ],
    'dstv' => [
        ['new-dish-decoder-setup', 'New Dish + Decoder Setup', 'Dish mounting, LNB alignment, decoder setup, and signal verification.', 1],
        ['extraview-multi-room', 'ExtraView Multi-Room', 'ExtraView decoder connection and cabling for additional rooms or viewing points.', 2],
        ['signal-realignment', 'Signal Re-alignment', 'Signal diagnosis, dish realignment, LNB checks, and reception troubleshooting.', 3],
    ],
];

$countPackages = $pdo->prepare(
    'SELECT COUNT(*) FROM service_packages WHERE service_type = :service_type'
);
$insertPackage = $pdo->prepare(
    'INSERT IGNORE INTO service_packages (service_type, slug, name, description, sort_order)
     VALUES (:service_type, :slug, :name, :description, :sort_order)'
);

$countPackages->execute(['service_type' => $serviceType]);
if ((int) $countPackages->fetchColumn() === 0) {
    foreach ($defaultPackages[$serviceType] as [$slug, $name, $description, $sortOrder]) {
        $insertPackage->execute([
            'service_type' => $serviceType,
            'slug' => $slug,
            'name' => $name,
            'description' => $description,
            'sort_order' => $sortOrder,
        ]);
    }
}

$packages = $pdo->prepare(
    'SELECT id, service_type, slug, name, description
     FROM service_packages
     WHERE service_type = :service_type AND is_active = 1
     ORDER BY sort_order ASC, id ASC'
);
$packages->execute(['service_type' => $serviceType]);

api_respond(['packages' => $packages->fetchAll()]);
