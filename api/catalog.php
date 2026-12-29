<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
api_require_method('GET');

$packages = $pdo->query(
    'SELECT id, name, slug, speed_mbps, price_kes, connection_fee_kes, description, is_featured
     FROM internet_packages
     WHERE is_active = 1
     ORDER BY sort_order ASC, id ASC'
)->fetchAll();

$products = $pdo->query(
    'SELECT id, name, slug, sku, category, description, price_kes, stock_quantity, is_featured
     FROM products
     WHERE is_active = 1 AND stock_quantity > 0
     ORDER BY is_featured DESC, category ASC, name ASC'
)->fetchAll();

api_respond([
    'packages' => $packages,
    'products' => $products,
]);
