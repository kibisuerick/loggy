<?php

declare(strict_types=1);

require __DIR__ . '/api/bootstrap.php';
api_require_method('GET');

$tableCheck = $pdo->prepare(
    'SELECT COUNT(*)
     FROM information_schema.TABLES
     WHERE TABLE_SCHEMA = DATABASE()
       AND TABLE_NAME = :table_name'
);
$tableCheck->execute(['table_name' => 'coverage_neighborhoods']);
if ((int) $tableCheck->fetchColumn() === 0) {
    $pdo->exec(
        'CREATE TABLE coverage_neighborhoods (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            coverage_area VARCHAR(190) NOT NULL,
            neighborhood_name VARCHAR(190) NOT NULL,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uq_coverage_neighborhood (coverage_area, neighborhood_name),
            KEY idx_coverage_neighborhoods_active (coverage_area, is_active, neighborhood_name)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
}

$neighborhoods = [
    'Ongata Rongai' => [
        'Magadi Road', 'Maasai Lodge', 'Rimpa', 'Nkoroi', 'Kandisi',
        'Gataka Road', 'Mayor Road', 'Kware', 'Laiser Hill', 'Nazarene',
        'Fatima', 'Tumaini', 'Olekasasi',
    ],
    'Bungoma' => [
        'Bungoma Town', 'Kanduyi', 'Musikoma', 'Sang\'alo', 'Kibabii',
        'Khalaba', 'Marell', 'Bukembe',
    ],
    'Wangige' => [
        'Kwa Bishop Stage', 'Wangige Market', 'Kahuho', 'Kabete',
        'Gitaru', 'Muthure', 'King\'eero', 'Lower Kabete',
    ],
];

$rowCount = (int) $pdo->query('SELECT COUNT(*) FROM coverage_neighborhoods')->fetchColumn();
if ($rowCount === 0) {
    $seed = $pdo->prepare(
        'INSERT IGNORE INTO coverage_neighborhoods
            (coverage_area, neighborhood_name, is_active)
         VALUES
            (:coverage_area, :neighborhood_name, 1)'
    );

    foreach ($neighborhoods as $area => $names) {
        foreach ($names as $name) {
            $seed->execute([
                'coverage_area' => $area,
                'neighborhood_name' => $name,
            ]);
        }
    }
}

$ensureInquiryColumn = static function (string $column, string $definition) use ($pdo): void {
    $statement = $pdo->prepare(
        'SELECT COUNT(*)
         FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = :table_name
           AND COLUMN_NAME = :column_name'
    );
    $statement->execute([
        'table_name' => 'service_inquiries',
        'column_name' => $column,
    ]);

    if ((int) $statement->fetchColumn() === 0) {
        $pdo->exec('ALTER TABLE service_inquiries ADD COLUMN ' . $definition);
    }
};

$ensureInquiryColumn('coverage_area', 'coverage_area VARCHAR(190) NULL AFTER location');
$ensureInquiryColumn('area', 'area VARCHAR(190) NULL AFTER coverage_area');

$coverageArea = $_GET['coverage_area'] ?? null;
$query = $_GET['q'] ?? '';

if (!is_string($coverageArea) || trim($coverageArea) === '') {
    api_respond(['error' => 'Choose a coverage area.'], 422);
}

if (!is_string($query)) {
    api_respond(['error' => 'The search query must be text.'], 422);
}

$coverageArea = trim($coverageArea);
$query = trim($query);
if (mb_strlen($coverageArea) > 190 || mb_strlen($query) > 100) {
    api_respond(['error' => 'The coverage area or search query is too long.'], 422);
}

if ($coverageArea === 'Wangige (near Kwa Bishop stage)') {
    $coverageArea = 'Wangige';
}

$statement = $pdo->prepare(
    "SELECT neighborhood_name
     FROM coverage_neighborhoods
     WHERE coverage_area = :coverage_area
       AND is_active = 1
       AND neighborhood_name LIKE :query ESCAPE '!'
     ORDER BY neighborhood_name ASC
     LIMIT 15"
);
$statement->execute([
    'coverage_area' => $coverageArea,
    'query' => '%' . strtr($query, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%',
]);

api_respond([
    'coverage_area' => $coverageArea,
    'query' => $query,
    'suggestions' => array_column($statement->fetchAll(), 'neighborhood_name'),
]);
