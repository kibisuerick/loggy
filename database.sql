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

CREATE TABLE IF NOT EXISTS admin_users (
    id INT NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NULL,
    role ENUM('super_admin', 'sales_billing', 'technician') NOT NULL DEFAULT 'technician',
    assigned_zone VARCHAR(100) NULL,
    password_hash VARCHAR(255) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    last_login_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_admin_users_email (email),
    KEY idx_admin_users_active_role (is_active, role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO admin_users
    (full_name, email, role, assigned_zone, password_hash, is_active)
VALUES
    (
        'Erick Kibisu',
        'kibisuerick20@gmail.com',
        'super_admin',
        'All',
        '$2y$10$k5b/t74v5uIjjIxx7obIa.Cs3WHf5OU0M5ZbnTqhkHmGgFjwB7Oq2',
        1
    );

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
    assigned_technician_id INT NULL,
    job_status VARCHAR(40) NOT NULL DEFAULT 'Pending',
    technician_notes TEXT NULL,
    status ENUM('pending', 'contacted', 'completed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_service_inquiries_status_created (status, created_at),
    KEY idx_service_inquiries_type (service_type),
    KEY idx_service_inquiries_technician (assigned_technician_id),
    CONSTRAINT fk_service_inquiries_plan
        FOREIGN KEY (internet_plan_id) REFERENCES internet_plans (id)
        ON DELETE SET NULL,
    CONSTRAINT fk_service_inquiries_technician
        FOREIGN KEY (assigned_technician_id) REFERENCES admin_users (id)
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

SET @inquiry_technician_column_exists = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'service_inquiries'
      AND COLUMN_NAME = 'assigned_technician_id'
);
SET @inquiry_technician_column_migration = IF(
    @inquiry_technician_column_exists = 0,
    'ALTER TABLE service_inquiries ADD COLUMN assigned_technician_id INT NULL',
    'SELECT 1'
);
PREPARE inquiry_technician_column_statement FROM @inquiry_technician_column_migration;
EXECUTE inquiry_technician_column_statement;
DEALLOCATE PREPARE inquiry_technician_column_statement;

SET @inquiry_job_status_column_exists = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'service_inquiries'
      AND COLUMN_NAME = 'job_status'
);
SET @inquiry_job_status_column_migration = IF(
    @inquiry_job_status_column_exists = 0,
    'ALTER TABLE service_inquiries ADD COLUMN job_status VARCHAR(40) NOT NULL DEFAULT ''Pending''',
    'SELECT 1'
);
PREPARE inquiry_job_status_column_statement FROM @inquiry_job_status_column_migration;
EXECUTE inquiry_job_status_column_statement;
DEALLOCATE PREPARE inquiry_job_status_column_statement;

SET @inquiry_technician_notes_column_exists = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'service_inquiries'
      AND COLUMN_NAME = 'technician_notes'
);
SET @inquiry_technician_notes_column_migration = IF(
    @inquiry_technician_notes_column_exists = 0,
    'ALTER TABLE service_inquiries ADD COLUMN technician_notes TEXT NULL',
    'SELECT 1'
);
PREPARE inquiry_technician_notes_column_statement FROM @inquiry_technician_notes_column_migration;
EXECUTE inquiry_technician_notes_column_statement;
DEALLOCATE PREPARE inquiry_technician_notes_column_statement;

SET @inquiry_technician_index_exists = (
    SELECT COUNT(*) FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'service_inquiries'
      AND INDEX_NAME = 'idx_service_inquiries_technician'
);
SET @inquiry_technician_index_migration = IF(
    @inquiry_technician_index_exists = 0,
    'ALTER TABLE service_inquiries ADD KEY idx_service_inquiries_technician (assigned_technician_id)',
    'SELECT 1'
);
PREPARE inquiry_technician_index_statement FROM @inquiry_technician_index_migration;
EXECUTE inquiry_technician_index_statement;
DEALLOCATE PREPARE inquiry_technician_index_statement;

SET @inquiry_technician_fk_exists = (
    SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE()
      AND TABLE_NAME = 'service_inquiries'
      AND CONSTRAINT_NAME = 'fk_service_inquiries_technician'
);
SET @inquiry_technician_fk_migration = IF(
    @inquiry_technician_fk_exists = 0,
    'ALTER TABLE service_inquiries ADD CONSTRAINT fk_service_inquiries_technician FOREIGN KEY (assigned_technician_id) REFERENCES admin_users (id) ON DELETE SET NULL',
    'SELECT 1'
);
PREPARE inquiry_technician_fk_statement FROM @inquiry_technician_fk_migration;
EXECUTE inquiry_technician_fk_statement;
DEALLOCATE PREPARE inquiry_technician_fk_statement;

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
    coverage_area VARCHAR(80) NULL,
    delivery_address VARCHAR(500) NULL,
    notes TEXT NULL,
    assigned_technician_id INT NULL,
    job_status VARCHAR(40) NOT NULL DEFAULT 'Pending',
    technician_notes TEXT NULL,
    payment_method ENUM('mpesa', 'pay_on_delivery') NOT NULL DEFAULT 'mpesa',
    mpesa_reference VARCHAR(32) NULL,
    payment_status VARCHAR(40) NOT NULL DEFAULT 'Pending Verification',
    status ENUM('pending', 'contacted', 'completed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_orders_reference (order_reference),
    KEY idx_orders_status_created (status, created_at),
    KEY idx_orders_technician (assigned_technician_id),
    CONSTRAINT fk_orders_technician
        FOREIGN KEY (assigned_technician_id) REFERENCES admin_users (id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @orders_coverage_area_column_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'orders'
      AND COLUMN_NAME = 'coverage_area'
);
SET @orders_coverage_area_column_migration = IF(
    @orders_coverage_area_column_exists = 0,
    'ALTER TABLE `orders` ADD COLUMN coverage_area VARCHAR(80) NULL AFTER delivery_location',
    'SELECT 1'
);
PREPARE orders_coverage_area_column_statement FROM @orders_coverage_area_column_migration;
EXECUTE orders_coverage_area_column_statement;
DEALLOCATE PREPARE orders_coverage_area_column_statement;

SET @orders_delivery_address_column_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'orders'
      AND COLUMN_NAME = 'delivery_address'
);
SET @orders_delivery_address_column_migration = IF(
    @orders_delivery_address_column_exists = 0,
    'ALTER TABLE `orders` ADD COLUMN delivery_address VARCHAR(500) NULL AFTER coverage_area',
    'SELECT 1'
);
PREPARE orders_delivery_address_column_statement FROM @orders_delivery_address_column_migration;
EXECUTE orders_delivery_address_column_statement;
DEALLOCATE PREPARE orders_delivery_address_column_statement;

SET @orders_technician_column_exists = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'orders'
      AND COLUMN_NAME = 'assigned_technician_id'
);
SET @orders_technician_column_migration = IF(
    @orders_technician_column_exists = 0,
    'ALTER TABLE `orders` ADD COLUMN assigned_technician_id INT NULL',
    'SELECT 1'
);
PREPARE orders_technician_column_statement FROM @orders_technician_column_migration;
EXECUTE orders_technician_column_statement;
DEALLOCATE PREPARE orders_technician_column_statement;

SET @orders_job_status_column_exists = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'orders'
      AND COLUMN_NAME = 'job_status'
);
SET @orders_job_status_column_migration = IF(
    @orders_job_status_column_exists = 0,
    'ALTER TABLE `orders` ADD COLUMN job_status VARCHAR(40) NOT NULL DEFAULT ''Pending''',
    'SELECT 1'
);
PREPARE orders_job_status_column_statement FROM @orders_job_status_column_migration;
EXECUTE orders_job_status_column_statement;
DEALLOCATE PREPARE orders_job_status_column_statement;

SET @orders_technician_notes_column_exists = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'orders'
      AND COLUMN_NAME = 'technician_notes'
);
SET @orders_technician_notes_column_migration = IF(
    @orders_technician_notes_column_exists = 0,
    'ALTER TABLE `orders` ADD COLUMN technician_notes TEXT NULL',
    'SELECT 1'
);
PREPARE orders_technician_notes_column_statement FROM @orders_technician_notes_column_migration;
EXECUTE orders_technician_notes_column_statement;
DEALLOCATE PREPARE orders_technician_notes_column_statement;

SET @orders_payment_status_column_exists = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'orders'
      AND COLUMN_NAME = 'payment_status'
);
SET @orders_payment_status_column_migration = IF(
    @orders_payment_status_column_exists = 0,
    'ALTER TABLE `orders` ADD COLUMN payment_status VARCHAR(40) NOT NULL DEFAULT ''Pending Verification''',
    'SELECT 1'
);
PREPARE orders_payment_status_column_statement FROM @orders_payment_status_column_migration;
EXECUTE orders_payment_status_column_statement;
DEALLOCATE PREPARE orders_payment_status_column_statement;
UPDATE `orders`
SET payment_status = 'Unpaid / Pay on Delivery'
WHERE payment_method = 'pay_on_delivery'
  AND payment_status = 'Pending Verification';

SET @orders_technician_index_exists = (
    SELECT COUNT(*) FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'orders'
      AND INDEX_NAME = 'idx_orders_technician'
);
SET @orders_technician_index_migration = IF(
    @orders_technician_index_exists = 0,
    'ALTER TABLE `orders` ADD KEY idx_orders_technician (assigned_technician_id)',
    'SELECT 1'
);
PREPARE orders_technician_index_statement FROM @orders_technician_index_migration;
EXECUTE orders_technician_index_statement;
DEALLOCATE PREPARE orders_technician_index_statement;

SET @orders_technician_fk_exists = (
    SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE()
      AND TABLE_NAME = 'orders'
      AND CONSTRAINT_NAME = 'fk_orders_technician'
);
SET @orders_technician_fk_migration = IF(
    @orders_technician_fk_exists = 0,
    'ALTER TABLE `orders` ADD CONSTRAINT fk_orders_technician FOREIGN KEY (assigned_technician_id) REFERENCES admin_users (id) ON DELETE SET NULL',
    'SELECT 1'
);
PREPARE orders_technician_fk_statement FROM @orders_technician_fk_migration;
EXECUTE orders_technician_fk_statement;
DEALLOCATE PREPARE orders_technician_fk_statement;

CREATE TABLE IF NOT EXISTS notification_outbox (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    token_hash CHAR(64) NOT NULL,
    record_type ENUM('order', 'inquiry') NOT NULL,
    record_id BIGINT UNSIGNED NOT NULL,
    status ENUM('pending', 'sending', 'sent', 'failed') NOT NULL DEFAULT 'pending',
    attempt_count TINYINT UNSIGNED NOT NULL DEFAULT 0,
    error_message VARCHAR(500) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    sent_at TIMESTAMP NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_notification_outbox_token_hash (token_hash),
    KEY idx_notification_outbox_record (record_type, record_id)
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
    ('official_phone', '0759506718'),
    ('official_phone_e164', '+254759506718'),
    ('whatsapp_url', 'https://wa.me/254759506718'),
    ('mpesa_send_money_number', '0759506718'),
    ('support_email', 'kibisuerick20@gmail.com'),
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

INSERT IGNORE INTO products
    (name, slug, sku, category, description, price_kes, stock_quantity, is_featured)
VALUES
    ('Dual-Band Wi-Fi Router', 'dual-band-wifi-router', 'NET-RT-001', 'Routers', 'Dual-band router for home and small-office networks.', 4500.00, 10, 1),
    ('8-Port Gigabit Switch', '8-port-gigabit-switch', 'NET-SW-008', 'Switches', 'Unmanaged 8-port gigabit Ethernet switch.', 3800.00, 8, 1),
    ('Cat6 Ethernet Cable (305 m)', 'cat6-ethernet-cable-305m', 'NET-CB-CAT6-305', 'Cables', '305-metre box of Cat6 Ethernet cable for structured cabling.', 14500.00, 5, 0),
    ('Fiber Patch Cord (SC/APC)', 'fiber-patch-cord-scapc', 'NET-FB-SCAPC-01', 'Fiber Accessories', 'Single-mode SC/APC fiber patch cord for compatible installations.', 650.00, 25, 0),
    ('RJ45 Crimping Tool', 'rj45-crimping-tool', 'NET-TL-RJ45-01', 'Tools', 'Hand tool for terminating compatible modular network plugs.', 1800.00, 6, 0);

INSERT IGNORE INTO products
    (name, slug, sku, category, description, price_kes, stock_quantity, is_featured)
VALUES
    ('Outdoor Drop Fiber Cable – 1km (1-Core, G.657A1)', 'outdoor-drop-fiber-1km-1core-g657a1', 'CG-FIB-OD-1C-1K', 'Fiber Cables', '1,000m UV-resistant outdoor FTTH drop cable drum; 1-core G.657A1 bend-insensitive fiber with steel messenger / FRP reinforcement.', 16500.00, 20, 0),
    ('Outdoor Drop Fiber Cable – 2km (1-Core, G.657A1)', 'outdoor-drop-fiber-2km-1core-g657a1', 'CG-FIB-OD-1C-2K', 'Fiber Cables', '2,000m heavy-duty aerial / duct FTTH drop cable drum; 1-core G.657A1 fiber with outdoor reinforcement.', 31000.00, 12, 0),
    ('Outdoor Drop Fiber Cable – 1km (2-Core, G.657A1)', 'outdoor-drop-fiber-1km-2core-g657a1', 'CG-FIB-OD-2C-1K', 'Fiber Cables', '1,000m outdoor reinforced FTTH drop cable drum; 2-core G.657A1 for primary and backup line routing.', 26000.00, 14, 0),
    ('Outdoor Drop Fiber Cable – 2km (2-Core, G.657A1)', 'outdoor-drop-fiber-2km-2core-g657a1', 'CG-FIB-OD-2C-2K', 'Fiber Cables', '2,000m heavy-duty outdoor FTTH drop cable drum; 2-core G.657A1 for primary and backup line routing.', 49000.00, 8, 0),
    ('Indoor FTTH Fiber Cable – 1km (1-Core, LSZH)', 'indoor-ftth-fiber-1km-1core-lszh', 'CG-FIB-IN-1C-1K', 'Fiber Cables', '1,000m white LSZH low-smoke indoor fiber cable drum; 1-core for neat interior FTTH routing.', 7500.00, 20, 0),
    ('Indoor FTTH Fiber Cable – 1km (2-Core, LSZH)', 'indoor-ftth-fiber-1km-2core-lszh', 'CG-FIB-IN-2C-1K', 'Fiber Cables', '1,000m white LSZH low-smoke indoor fiber cable drum; 2-core for interior routing and spare fiber.', 11500.00, 18, 0),
    ('Gigabit Fiber Media Converter Pair (Single-Mode, SC/UPC)', 'gigabit-sm-sc-upc-media-converter-pair', 'CG-NET-MC-GE-SM', 'OLT & Media Converters', 'A/B transceiver pair; 10/100/1000Mbps RJ45 to single-mode SC/UPC fiber, up to 20km, includes power adapters.', 6500.00, 16, 0),
    ('GPON / EPON OLT – 4-Port Chassis', 'gpon-epon-olt-4-port', 'CG-NET-OLT-4P', 'OLT & Media Converters', 'Rack-mountable 4-PON-port ISP Optical Line Terminal with SFP uplinks for FTTH distribution; confirm optics and compatibility before purchase.', 48000.00, 5, 0),
    ('GPON / EPON OLT – 8-Port Chassis', 'gpon-epon-olt-8-port', 'CG-NET-OLT-8P', 'OLT & Media Converters', 'Rack-mountable 8-PON-port ISP Optical Line Terminal with SFP uplinks for FTTH distribution; confirm optics and compatibility before purchase.', 86000.00, 3, 0),
    ('SC/UPC Fast Field Connectors (10-Pack)', 'sc-upc-fast-field-connectors-10-pack', 'CG-FIB-ACC-SCUPC-10', 'Fiber Accessories', 'Pack of 10 SC/UPC fast field-installable connectors for compatible single-mode FTTH drop cable.', 3500.00, 30, 0),
    ('Single-Mode Optical Patch Cord (SC/UPC, 3m)', 'single-mode-optical-patch-cord-sc-upc-3m', 'CG-FIB-PC-SCUPC-3M', 'Fiber Accessories', '3m single-mode OS2 patch cord with SC/UPC connectors for compatible optical equipment.', 650.00, 40, 0),
    ('PLC Fiber Splitter (1x8, SC/UPC)', 'plc-fiber-splitter-1x8-sc-upc', 'CG-FIB-SPL-1X8', 'Fiber Accessories', '1x8 single-mode PLC splitter with SC/UPC connectors for passive FTTH distribution.', 900.00, 25, 0),
    ('PLC Fiber Splitter (1x16, SC/UPC)', 'plc-fiber-splitter-1x16-sc-upc', 'CG-FIB-SPL-1X16', 'Fiber Accessories', '1x16 single-mode PLC splitter with SC/UPC connectors for passive FTTH distribution.', 1500.00, 20, 0);

UPDATE products
SET image_path = CASE slug
    WHEN 'dual-band-wifi-router' THEN 'assets/images/products/wireless-router.jpg'
    WHEN '8-port-gigabit-switch' THEN 'assets/images/products/optical-network-rack.jpg'
    WHEN 'cat6-ethernet-cable-305m' THEN 'assets/images/products/fiber-cable-reels.jpg'
    WHEN 'fiber-patch-cord-scapc' THEN 'assets/images/products/optical-network-rack.jpg'
    WHEN 'rj45-crimping-tool' THEN 'assets/images/image-fallback.svg'
    WHEN 'outdoor-drop-fiber-1km-1core-g657a1' THEN 'assets/images/products/fiber-cable-reels.jpg'
    WHEN 'outdoor-drop-fiber-2km-1core-g657a1' THEN 'assets/images/products/fiber-cable-reels.jpg'
    WHEN 'outdoor-drop-fiber-1km-2core-g657a1' THEN 'assets/images/products/fiber-cable-reels.jpg'
    WHEN 'outdoor-drop-fiber-2km-2core-g657a1' THEN 'assets/images/products/fiber-cable-reels.jpg'
    WHEN 'indoor-ftth-fiber-1km-1core-lszh' THEN 'assets/images/products/fiber-cable-reels.jpg'
    WHEN 'indoor-ftth-fiber-1km-2core-lszh' THEN 'assets/images/products/fiber-cable-reels.jpg'
    WHEN 'gigabit-sm-sc-upc-media-converter-pair' THEN 'assets/images/products/optical-network-rack.jpg'
    WHEN 'gpon-epon-olt-4-port' THEN 'assets/images/products/server-rack.jpg'
    WHEN 'gpon-epon-olt-8-port' THEN 'assets/images/products/server-rack.jpg'
    WHEN 'sc-upc-fast-field-connectors-10-pack' THEN 'assets/images/products/optical-network-rack.jpg'
    WHEN 'single-mode-optical-patch-cord-sc-upc-3m' THEN 'assets/images/products/optical-network-rack.jpg'
    WHEN 'plc-fiber-splitter-1x8-sc-upc' THEN 'assets/images/products/optical-network-rack.jpg'
    WHEN 'plc-fiber-splitter-1x16-sc-upc' THEN 'assets/images/products/optical-network-rack.jpg'
END
WHERE (image_path IS NULL OR image_path = '')
  AND slug IN (
    'dual-band-wifi-router',
    '8-port-gigabit-switch',
    'cat6-ethernet-cable-305m',
    'fiber-patch-cord-scapc',
    'rj45-crimping-tool',
    'outdoor-drop-fiber-1km-1core-g657a1',
    'outdoor-drop-fiber-2km-1core-g657a1',
    'outdoor-drop-fiber-1km-2core-g657a1',
    'outdoor-drop-fiber-2km-2core-g657a1',
    'indoor-ftth-fiber-1km-1core-lszh',
    'indoor-ftth-fiber-1km-2core-lszh',
    'gigabit-sm-sc-upc-media-converter-pair',
    'gpon-epon-olt-4-port',
    'gpon-epon-olt-8-port',
    'sc-upc-fast-field-connectors-10-pack',
    'single-mode-optical-patch-cord-sc-upc-3m',
    'plc-fiber-splitter-1x8-sc-upc',
    'plc-fiber-splitter-1x16-sc-upc'
  );
