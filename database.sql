CREATE DATABASE IF NOT EXISTS coregrazer_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE coregrazer_db;

CREATE TABLE IF NOT EXISTS site_settings (
    setting_key VARCHAR(64) NOT NULL,
    setting_value TEXT NOT NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff') NOT NULL DEFAULT 'admin',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS internet_plans (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(80) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    speed_mbps SMALLINT UNSIGNED NOT NULL,
    price_kes DECIMAL(10, 2) UNSIGNED NOT NULL,
    description TEXT NOT NULL,
    is_popular TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_internet_plans_slug (slug),
    KEY idx_internet_plans_active_order (is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS service_packages (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS products (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(160) NOT NULL,
    slug VARCHAR(180) NOT NULL,
    sku VARCHAR(80) NULL,
    category VARCHAR(80) NOT NULL,
    description TEXT NULL,
    price_kes DECIMAL(10, 2) UNSIGNED NOT NULL,
    stock_quantity INT UNSIGNED NOT NULL DEFAULT 0,
    image_path VARCHAR(255) NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_products_slug (slug),
    UNIQUE KEY uq_products_sku (sku),
    KEY idx_products_category_active (category, is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS service_inquiries (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    customer_name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NULL,
    phone VARCHAR(40) NOT NULL,
    location VARCHAR(190) NULL,
    coverage_area VARCHAR(190) NULL,
    area VARCHAR(190) NULL,
    service_type ENUM('internet', 'cctv', 'electric_fence', 'dstv', 'general') NOT NULL,
    internet_plan_id BIGINT UNSIGNED NULL,
    mpesa_reference VARCHAR(32) NULL,
    message TEXT NULL,
    status ENUM('pending', 'contacted', 'completed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_service_inquiries_status_created (status, created_at),
    KEY idx_service_inquiries_type (service_type),
    CONSTRAINT fk_service_inquiries_plan
        FOREIGN KEY (internet_plan_id) REFERENCES internet_plans (id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @coverage_area_column_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'service_inquiries'
      AND COLUMN_NAME = 'coverage_area'
);
SET @coverage_area_column_migration = IF(
    @coverage_area_column_exists = 0,
    'ALTER TABLE service_inquiries ADD COLUMN coverage_area VARCHAR(190) NULL AFTER location',
    'SELECT 1'
);
PREPARE coverage_area_column_statement FROM @coverage_area_column_migration;
EXECUTE coverage_area_column_statement;
DEALLOCATE PREPARE coverage_area_column_statement;

SET @area_column_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'service_inquiries'
      AND COLUMN_NAME = 'area'
);
SET @area_column_migration = IF(
    @area_column_exists = 0,
    'ALTER TABLE service_inquiries ADD COLUMN area VARCHAR(190) NULL AFTER coverage_area',
    'SELECT 1'
);
PREPARE area_column_statement FROM @area_column_migration;
EXECUTE area_column_statement;
DEALLOCATE PREPARE area_column_statement;

CREATE TABLE IF NOT EXISTS coverage_neighborhoods (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    coverage_area VARCHAR(190) NOT NULL,
    neighborhood_name VARCHAR(190) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_coverage_neighborhood (coverage_area, neighborhood_name),
    KEY idx_coverage_neighborhoods_active (coverage_area, is_active, neighborhood_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `orders` (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_reference VARCHAR(32) NOT NULL,
    customer_name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NULL,
    phone VARCHAR(40) NOT NULL,
    delivery_location VARCHAR(190) NULL,
    notes TEXT NULL,
    payment_method ENUM('mpesa', 'pay_on_delivery') NOT NULL DEFAULT 'mpesa',
    mpesa_reference VARCHAR(32) NULL,
    status ENUM('pending', 'contacted', 'completed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_orders_reference (order_reference),
    KEY idx_orders_status_created (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS product_order_items (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    product_order_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NULL,
    product_name_snapshot VARCHAR(160) NOT NULL,
    sku_snapshot VARCHAR(80) NULL,
    unit_price_kes DECIMAL(10, 2) UNSIGNED NOT NULL,
    quantity SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    KEY idx_product_order_items_order (product_order_id),
    KEY idx_product_order_items_product (product_id),
    CONSTRAINT fk_product_order_items_order
        FOREIGN KEY (product_order_id) REFERENCES `orders` (id)
        ON DELETE CASCADE,
    CONSTRAINT fk_product_order_items_product
        FOREIGN KEY (product_id) REFERENCES products (id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO site_settings (setting_key, setting_value)
VALUES
    ('official_phone', '0725012894'),
    ('official_phone_e164', '+254725012894'),
    ('whatsapp_url', 'https://wa.me/254725012894'),
    ('mpesa_send_money_number', '0725012894'),
    ('support_email', 'support@coregrazer.co.ke'),
    ('standard_installation_fee_kes', '1500'),
    ('byor_installation_fee_kes', '500'),
    ('coverage_areas', '["Ongata Rongai","Bungoma","Wangige (near Kwa Bishop stage)"]')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

INSERT INTO coverage_neighborhoods (coverage_area, neighborhood_name)
VALUES
    ('Ongata Rongai', 'Magadi Road'),
    ('Ongata Rongai', 'Maasai Lodge'),
    ('Ongata Rongai', 'Rimpa'),
    ('Ongata Rongai', 'Nkoroi'),
    ('Ongata Rongai', 'Kandisi'),
    ('Ongata Rongai', 'Gataka Road'),
    ('Ongata Rongai', 'Mayor Road'),
    ('Ongata Rongai', 'Kware'),
    ('Ongata Rongai', 'Laiser Hill'),
    ('Ongata Rongai', 'Nazarene'),
    ('Ongata Rongai', 'Fatima'),
    ('Ongata Rongai', 'Tumaini'),
    ('Ongata Rongai', 'Olekasasi'),
    ('Wangige', 'Kwa Bishop Stage'),
    ('Wangige', 'Wangige Market'),
    ('Wangige', 'Kahuho'),
    ('Wangige', 'Kabete'),
    ('Wangige', 'Gitaru'),
    ('Wangige', 'Muthure'),
    ('Wangige', 'King''eero'),
    ('Wangige', 'Lower Kabete'),
    ('Bungoma', 'Bungoma Town'),
    ('Bungoma', 'Kanduyi'),
    ('Bungoma', 'Musikoma'),
    ('Bungoma', 'Sang''alo'),
    ('Bungoma', 'Kibabii'),
    ('Bungoma', 'Khalaba'),
    ('Bungoma', 'Marell'),
    ('Bungoma', 'Bukembe')
ON DUPLICATE KEY UPDATE is_active = 1;

INSERT INTO internet_plans
    (name, slug, speed_mbps, price_kes, description, is_popular, sort_order)
VALUES
    ('5 Mbps', '5-mbps', 5, 1500.00, 'Ideal for browsing, social media & light streaming; unlimited data, 24/7 support', 0, 1),
    ('10 Mbps', '10-mbps', 10, 1900.00, 'Ideal for HD streaming, remote work & multiple devices; unlimited data, 24/7 support', 0, 2),
    ('15 Mbps', '15-mbps', 15, 2500.00, 'Fast family & small office fiber; smooth 4K streaming, video calls & gaming', 1, 3),
    ('20 Mbps', '20-mbps', 20, 3000.00, 'Heavy business & power-user fiber; ultra-low latency, priority support', 0, 4)
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    speed_mbps = VALUES(speed_mbps),
    price_kes = VALUES(price_kes),
    description = VALUES(description),
    is_popular = VALUES(is_popular),
    is_active = 1,
    sort_order = VALUES(sort_order);

INSERT IGNORE INTO service_packages (service_type, slug, name, description, sort_order)
VALUES
    ('cctv', 'residential-4-camera-kit', 'Residential 4-Camera Kit', 'Four HD/IP night-vision cameras, mobile viewing setup, and DVR/NVR recording for a home.', 1),
    ('cctv', 'commercial-8-camera-kit', 'Commercial 8-Camera Kit', 'Eight-camera coverage for a shop or workplace, with remote viewing and recording setup.', 2),
    ('cctv', 'cctv-maintenance-upgrade', 'Maintenance / Upgrade', 'CCTV fault diagnosis, camera replacements, recording upgrades, and maintenance.', 3),
    ('electric_fence', 'wall-top-perimeter', 'Wall-Top Perimeter', 'Wall-top electric fencing with an appropriately sized energizer and alarm connection.', 1),
    ('electric_fence', 'high-security-razor-electric', 'High-Security Razor + Electric', 'Combined razor wire and electric perimeter protection with alarm integration.', 2),
    ('electric_fence', 'energizer-repair', 'Energizer Repair', 'Energizer, battery, siren, and perimeter fault inspection and repair.', 3),
    ('dstv', 'new-dish-decoder-setup', 'New Dish + Decoder Setup', 'Dish mounting, LNB alignment, decoder setup, and signal verification.', 1),
    ('dstv', 'extraview-multi-room', 'ExtraView Multi-Room', 'ExtraView decoder connection and cabling for additional rooms or viewing points.', 2),
    ('dstv', 'signal-realignment', 'Signal Re-alignment', 'Signal diagnosis, dish realignment, LNB checks, and reception troubleshooting.', 3);

INSERT INTO products
    (name, slug, sku, category, description, price_kes, stock_quantity, is_featured)
VALUES
    ('Dual-Band Wi-Fi Router', 'dual-band-wifi-router', 'NET-RT-001', 'Routers', 'Dual-band router for home and small-office networks.', 4500.00, 10, 1),
    ('8-Port Gigabit Switch', '8-port-gigabit-switch', 'NET-SW-008', 'Switches', 'Unmanaged 8-port gigabit Ethernet switch.', 3800.00, 8, 1),
    ('Cat6 Ethernet Cable (305 m)', 'cat6-ethernet-cable-305m', 'NET-CB-CAT6-305', 'Cables', '305-metre box of Cat6 Ethernet cable for structured cabling.', 14500.00, 5, 0),
    ('Fiber Patch Cord (SC/APC)', 'fiber-patch-cord-scapc', 'NET-FB-SCAPC-01', 'Fiber Accessories', 'Single-mode SC/APC fiber patch cord for compatible installations.', 650.00, 25, 0),
    ('RJ45 Crimping Tool', 'rj45-crimping-tool', 'NET-TL-RJ45-01', 'Tools', 'Hand tool for terminating compatible modular network plugs.', 1800.00, 6, 0)
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    category = VALUES(category),
    description = VALUES(description),
    price_kes = VALUES(price_kes),
    stock_quantity = VALUES(stock_quantity),
    is_featured = VALUES(is_featured),
    is_active = 1;
