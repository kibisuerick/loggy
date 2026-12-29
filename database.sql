CREATE DATABASE IF NOT EXISTS coregrazer_technologies
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE coregrazer_technologies;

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

CREATE TABLE IF NOT EXISTS internet_packages (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL,
    speed_mbps SMALLINT UNSIGNED NOT NULL,
    price_kes DECIMAL(10, 2) UNSIGNED NOT NULL,
    connection_fee_kes DECIMAL(10, 2) UNSIGNED NOT NULL DEFAULT 0.00,
    description TEXT NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_internet_packages_slug (slug),
    KEY idx_internet_packages_active_order (is_active, sort_order)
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
    service_type ENUM('internet', 'cctv', 'electric_fence', 'dstv', 'general') NOT NULL,
    internet_package_id BIGINT UNSIGNED NULL,
    message TEXT NULL,
    status ENUM('pending', 'contacted', 'completed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_service_inquiries_status_created (status, created_at),
    KEY idx_service_inquiries_type (service_type),
    CONSTRAINT fk_service_inquiries_package
        FOREIGN KEY (internet_package_id) REFERENCES internet_packages (id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS product_orders (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_reference VARCHAR(32) NOT NULL,
    customer_name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NULL,
    phone VARCHAR(40) NOT NULL,
    delivery_location VARCHAR(190) NULL,
    notes TEXT NULL,
    status ENUM('pending', 'contacted', 'completed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_product_orders_reference (order_reference),
    KEY idx_product_orders_status_created (status, created_at)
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
        FOREIGN KEY (product_order_id) REFERENCES product_orders (id)
        ON DELETE CASCADE,
    CONSTRAINT fk_product_order_items_product
        FOREIGN KEY (product_id) REFERENCES products (id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO internet_packages
    (name, slug, speed_mbps, price_kes, connection_fee_kes, description, is_featured, sort_order)
VALUES
    ('Bronze', 'bronze', 10, 1500.00, 0.00, 'Entry-level home fiber for everyday browsing and messaging.', 0, 1),
    ('Silver', 'silver', 20, 2500.00, 0.00, 'Reliable home fiber for streaming and connected households.', 1, 2),
    ('Gold', 'gold', 40, 4000.00, 0.00, 'Faster fiber for busy households and multiple devices.', 1, 3),
    ('Business Dedicated', 'business-dedicated', 100, 12000.00, 0.00, 'Business-oriented high-speed connectivity; confirm availability and SLA with sales.', 0, 4);

INSERT INTO products
    (name, slug, sku, category, description, price_kes, stock_quantity, is_featured)
VALUES
    ('Dual-Band Wi-Fi Router', 'dual-band-wifi-router', 'NET-RT-001', 'Routers', 'Dual-band router for home and small-office networks.', 4500.00, 10, 1),
    ('8-Port Gigabit Switch', '8-port-gigabit-switch', 'NET-SW-008', 'Switches', 'Unmanaged 8-port gigabit Ethernet switch.', 3800.00, 8, 1),
    ('Cat6 Ethernet Cable (305 m)', 'cat6-ethernet-cable-305m', 'NET-CB-CAT6-305', 'Cables', '305-metre box of Cat6 Ethernet cable for structured cabling.', 14500.00, 5, 0),
    ('Fiber Patch Cord (SC/APC)', 'fiber-patch-cord-scapc', 'NET-FB-SCAPC-01', 'Fiber Accessories', 'Single-mode SC/APC fiber patch cord for compatible installations.', 650.00, 25, 0),
    ('RJ45 Crimping Tool', 'rj45-crimping-tool', 'NET-TL-RJ45-01', 'Tools', 'Hand tool for terminating compatible modular network plugs.', 1800.00, 6, 0);
