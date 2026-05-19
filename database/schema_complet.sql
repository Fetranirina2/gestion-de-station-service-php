-- ============================================================
-- FuelMind AI - Schéma complet de la base de données
-- Version: 2.0.0
-- ============================================================

-- Création de la base
CREATE DATABASE IF NOT EXISTS `fuelmind_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `fuelmind_db`;

-- ============================================================
-- 1. RÔLES
-- ============================================================
CREATE TABLE IF NOT EXISTS `roles` (
    `id`   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50)  NOT NULL UNIQUE,
    `label` VARCHAR(100) NOT NULL,
    `permissions` JSON DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `roles` (`id`, `name`, `label`) VALUES
    (1, 'admin',    'Administrateur'),
    (2, 'manager',  'Gérant'),
    (3, 'cashier',  'Caissier'),
    (4, 'employee', 'Employé');

-- ============================================================
-- 2. UTILISATEURS
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`        VARCHAR(100) NOT NULL,
    `email`       VARCHAR(191) NOT NULL UNIQUE,
    `password`    VARCHAR(255) NOT NULL,
    `phone`       VARCHAR(30)  DEFAULT NULL,
    `role_id`     INT UNSIGNED NOT NULL DEFAULT 3,
    `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
    `avatar`      VARCHAR(255) DEFAULT NULL,
    `last_login`  DATETIME     DEFAULT NULL,
    `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME     DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Mot de passe: Admin@1234 (bcrypt hash)
INSERT IGNORE INTO `users` (`id`, `name`, `email`, `password`, `role_id`) VALUES
    (1, 'Admin',  'admin@fuelmind.local',  '$2y$12$LJ3m4ys3Lk0TSwHnbfOMiOXPm1Qlq5GzCKiZV1M0G0YpmRLq0xOeG', 1),
    (2, 'Gérant', 'manager@fuelmind.local','$2y$12$LJ3m4ys3Lk0TSwHnbfOMiOXPm1Qlq5GzCKiZV1M0G0YpmRLq0xOeG', 2),
    (3, 'Caissier','cashier@fuelmind.local','$2y$12$LJ3m4ys3Lk0TSwHnbfOMiOXPm1Qlq5GzCKiZV1M0G0YpmRLq0xOeG', 3);

-- ============================================================
-- 3. CARBURANTS (FUEL PRODUCTS)
-- ============================================================
CREATE TABLE IF NOT EXISTS `fuel_products` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`        VARCHAR(100) NOT NULL,
    `code`        VARCHAR(20)  NOT NULL UNIQUE,
    `unit_price`  DECIMAL(10,2) NOT NULL DEFAULT 0,
    `cost_price`  DECIMAL(10,2) NOT NULL DEFAULT 0,
    `unit`        VARCHAR(10)  NOT NULL DEFAULT 'L',
    `color_hex`   VARCHAR(20)  NOT NULL DEFAULT '#4880FF',
    `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME     DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `fuel_products` (`id`, `name`, `code`, `unit_price`, `cost_price`, `color_hex`) VALUES
    (1, 'Sans Plomb 95', 'SP95', 14.50, 12.00, '#4880FF'),
    (2, 'Sans Plomb 98', 'SP98', 15.80, 13.20, '#00B69B'),
    (3, 'Gasoil',         'GO',   12.30, 10.50, '#FFA756'),
    (4, 'GPL',            'GPL',  8.90,  7.20,  '#EF3826');

-- ============================================================
-- 4. POMPES
-- ============================================================
CREATE TABLE IF NOT EXISTS `pumps` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `number`          INT NOT NULL UNIQUE,
    `label`           VARCHAR(100) NOT NULL,
    `fuel_product_id` INT UNSIGNED NOT NULL,
    `status`          ENUM('active','maintenance','inactive') NOT NULL DEFAULT 'active',
    `notes`           TEXT DEFAULT NULL,
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`fuel_product_id`) REFERENCES `fuel_products`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 5. CAISSES (CASH REGISTERS)
-- ============================================================
CREATE TABLE IF NOT EXISTS `cash_registers` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`            VARCHAR(100) NOT NULL,
    `user_id`         INT UNSIGNED NOT NULL DEFAULT 1,
    `opened_at`       DATETIME DEFAULT CURRENT_TIMESTAMP,
    `opened_by`       INT DEFAULT NULL,
    `closed_at`       DATETIME DEFAULT NULL,
    `closed_by`       INT DEFAULT NULL,
    `opening_amount`  DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `closing_amount`  DECIMAL(12,2) DEFAULT NULL,
    `expected_amount` DECIMAL(12,2) DEFAULT NULL,
    `difference`      DECIMAL(12,2) DEFAULT NULL,
    `status`          ENUM('open','closed') NOT NULL DEFAULT 'open',
    `opening_balance` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `current_balance` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `assigned_user_id` INT DEFAULT NULL,
    `notes`           TEXT DEFAULT NULL,
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 5b. OPÉRATIONS CAISSE
-- ============================================================
CREATE TABLE IF NOT EXISTS `cash_operations` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `cash_register_id` INT UNSIGNED NOT NULL,
    `type`            VARCHAR(30) NOT NULL,
    `amount`          DECIMAL(12,2) NOT NULL,
    `user_id`         INT UNSIGNED DEFAULT NULL,
    `notes`           TEXT DEFAULT NULL,
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`cash_register_id`) REFERENCES `cash_registers`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 6. VENTES
-- ============================================================
CREATE TABLE IF NOT EXISTS `sales` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `reference`       VARCHAR(50) NOT NULL UNIQUE,
    `sold_at`         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `pump_id`         INT UNSIGNED DEFAULT NULL,
    `fuel_product_id` INT UNSIGNED DEFAULT NULL,
    `cash_register_id` INT UNSIGNED DEFAULT NULL,
    `user_id`         INT UNSIGNED DEFAULT NULL,
    `client_id`       INT UNSIGNED DEFAULT NULL,
    `volume_liters`   DECIMAL(10,3) NOT NULL DEFAULT 0,
    `unit_price`      DECIMAL(10,2) NOT NULL DEFAULT 0,
    `total_amount`    DECIMAL(12,2) NOT NULL DEFAULT 0,
    `payment_method`  ENUM('cash','card','transfer','credit') NOT NULL DEFAULT 'cash',
    `status`          ENUM('completed','cancelled') NOT NULL DEFAULT 'completed',
    `notes`           TEXT DEFAULT NULL,
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`pump_id`)          REFERENCES `pumps`(`id`)          ON DELETE SET NULL,
    FOREIGN KEY (`fuel_product_id`)  REFERENCES `fuel_products`(`id`)  ON DELETE SET NULL,
    FOREIGN KEY (`cash_register_id`) REFERENCES `cash_registers`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`user_id`)          REFERENCES `users`(`id`)          ON DELETE SET NULL,
    FOREIGN KEY (`client_id`)        REFERENCES `clients`(`id`)        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 7. STOCKS
-- ============================================================
CREATE TABLE IF NOT EXISTS `stock_levels` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `fuel_product_id` INT UNSIGNED NOT NULL UNIQUE,
    `current_stock`   DECIMAL(12,2) NOT NULL DEFAULT 0,
    `min_threshold`   DECIMAL(12,2) NOT NULL DEFAULT 500,
    `max_capacity`    DECIMAL(12,2) NOT NULL DEFAULT 10000,
    `updated_at`      DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`fuel_product_id`) REFERENCES `fuel_products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `stock_levels` (`fuel_product_id`, `current_stock`, `min_threshold`, `max_capacity`) VALUES
    (1, 5000, 500, 10000),
    (2, 3000, 400, 8000),
    (3, 8000, 600, 15000),
    (4, 2000, 200, 5000);

-- ============================================================
-- 7b. MOUVEMENTS DE STOCK
-- ============================================================
CREATE TABLE IF NOT EXISTS `stock_movements` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `fuel_product_id` INT UNSIGNED NOT NULL,
    `type`            ENUM('in','out','adjustment') NOT NULL,
    `quantity_liters` DECIMAL(12,3) NOT NULL,
    `reference`       VARCHAR(100) DEFAULT NULL,
    `notes`           TEXT DEFAULT NULL,
    `user_id`         INT UNSIGNED DEFAULT NULL,
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`fuel_product_id`) REFERENCES `fuel_products`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`)         REFERENCES `users`(`id`)         ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 8. CLIENTS
-- ============================================================
CREATE TABLE IF NOT EXISTS `clients` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`        VARCHAR(100) NOT NULL,
    `phone`       VARCHAR(30)  DEFAULT NULL,
    `email`       VARCHAR(191) DEFAULT NULL,
    `address`     TEXT         DEFAULT NULL,
    `company`     VARCHAR(100) DEFAULT NULL,
    `tax_id`      VARCHAR(50)  DEFAULT NULL,
    `credit_limit` DECIMAL(12,2) NOT NULL DEFAULT 0,
    `notes`       TEXT         DEFAULT NULL,
    `is_active`   TINYINT(1)  NOT NULL DEFAULT 1,
    `created_at`  DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME    DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 8b. DETTES CLIENTS
-- ============================================================
CREATE TABLE IF NOT EXISTS `client_debts` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `client_id`       INT UNSIGNED NOT NULL,
    `sale_id`         INT UNSIGNED DEFAULT NULL,
    `amount`          DECIMAL(12,2) NOT NULL,
    `amount_paid`     DECIMAL(12,2) NOT NULL DEFAULT 0,
    `remaining`       DECIMAL(12,2) NOT NULL,
    `due_date`        DATE DEFAULT NULL,
    `status`          ENUM('pending','partial','paid','overdue') NOT NULL DEFAULT 'pending',
    `notes`           TEXT DEFAULT NULL,
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`sale_id`)   REFERENCES `sales`(`id`)   ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 8c. PAIEMENTS CLIENTS
-- ============================================================
CREATE TABLE IF NOT EXISTS `client_payments` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `client_id`       INT UNSIGNED NOT NULL,
    `debt_id`         INT UNSIGNED DEFAULT NULL,
    `amount`          DECIMAL(12,2) NOT NULL,
    `payment_method`  VARCHAR(30) NOT NULL DEFAULT 'cash',
    `reference`       VARCHAR(100) DEFAULT NULL,
    `notes`           TEXT DEFAULT NULL,
    `user_id`         INT UNSIGNED DEFAULT NULL,
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`debt_id`)   REFERENCES `client_debts`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`user_id`)   REFERENCES `users`(`id`)        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 9. FOURNISSEURS
-- ============================================================
CREATE TABLE IF NOT EXISTS `suppliers` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`        VARCHAR(100) NOT NULL,
    `contact_name` VARCHAR(100) DEFAULT NULL,
    `phone`       VARCHAR(30)  DEFAULT NULL,
    `email`       VARCHAR(191) DEFAULT NULL,
    `address`     TEXT         DEFAULT NULL,
    `tax_id`      VARCHAR(50)  DEFAULT NULL,
    `notes`       TEXT         DEFAULT NULL,
    `is_active`   TINYINT(1)  NOT NULL DEFAULT 1,
    `created_at`  DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME    DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 9b. LIVRAISONS FOURNISSEURS
-- ============================================================
CREATE TABLE IF NOT EXISTS `supplier_deliveries` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `supplier_id`     INT UNSIGNED NOT NULL,
    `fuel_product_id` INT UNSIGNED NOT NULL,
    `reference`       VARCHAR(100) NOT NULL,
    `quantity_liters` DECIMAL(12,3) NOT NULL,
    `unit_cost`       DECIMAL(10,2) NOT NULL DEFAULT 0,
    `total_cost`      DECIMAL(12,2) NOT NULL DEFAULT 0,
    `invoice_number`  VARCHAR(100) DEFAULT NULL,
    `delivery_date`   DATE NOT NULL,
    `status`          ENUM('pending','completed','cancelled') NOT NULL DEFAULT 'completed',
    `notes`           TEXT DEFAULT NULL,
    `user_id`         INT UNSIGNED DEFAULT NULL,
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`supplier_id`)     REFERENCES `suppliers`(`id`)      ON DELETE RESTRICT,
    FOREIGN KEY (`fuel_product_id`) REFERENCES `fuel_products`(`id`)  ON DELETE RESTRICT,
    FOREIGN KEY (`user_id`)         REFERENCES `users`(`id`)          ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 10. LOGS
-- ============================================================
CREATE TABLE IF NOT EXISTS `logs` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`     INT UNSIGNED DEFAULT NULL,
    `action`      VARCHAR(100) NOT NULL,
    `module`      VARCHAR(50)  DEFAULT NULL,
    `description` TEXT         DEFAULT NULL,
    `details`     TEXT         DEFAULT NULL,
    `ip_address`  VARCHAR(45)  DEFAULT NULL,
    `user_agent`  TEXT         DEFAULT NULL,
    `data_before` JSON        DEFAULT NULL,
    `data_after`  JSON        DEFAULT NULL,
    `created_at`  DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 11. NOTIFICATIONS
-- ============================================================
CREATE TABLE IF NOT EXISTS `notifications` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `type`        VARCHAR(50)  NOT NULL DEFAULT 'info',
    `title`       VARCHAR(200) NOT NULL,
    `message`     TEXT         NOT NULL,
    `user_id`     INT UNSIGNED DEFAULT NULL,
    `is_read`     TINYINT(1)   NOT NULL DEFAULT 0,
    `created_at`  DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 12. RAPPORTS IA
-- ============================================================
CREATE TABLE IF NOT EXISTS `ai_reports` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`     INT UNSIGNED DEFAULT NULL,
    `report_type` VARCHAR(50)  NOT NULL DEFAULT 'general',
    `prompt`      TEXT         DEFAULT NULL,
    `response`    LONGTEXT     NOT NULL,
    `period_from` DATE         DEFAULT NULL,
    `period_to`   DATE         DEFAULT NULL,
    `created_at`  DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 13. CHATBOT CONVERSATIONS
-- ============================================================
CREATE TABLE IF NOT EXISTS `chatbot_conversations` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`     INT UNSIGNED DEFAULT NULL,
    `session_id`  VARCHAR(100) NOT NULL,
    `role`        ENUM('user','assistant') NOT NULL,
    `message`     TEXT NOT NULL,
    `context`     JSON DEFAULT NULL,
    `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 14. CLÔTURE JOURNALIÈRE
-- ============================================================
CREATE TABLE IF NOT EXISTS `daily_closings` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `closing_date`    DATE NOT NULL UNIQUE,
    `total_sales`     INT NOT NULL DEFAULT 0,
    `total_revenue`   DECIMAL(12,2) NOT NULL DEFAULT 0,
    `total_volume`    DECIMAL(12,2) NOT NULL DEFAULT 0,
    `cash_amount`     DECIMAL(12,2) NOT NULL DEFAULT 0,
    `card_amount`     DECIMAL(12,2) NOT NULL DEFAULT 0,
    `transfer_amount` DECIMAL(12,2) NOT NULL DEFAULT 0,
    `credit_amount`   DECIMAL(12,2) NOT NULL DEFAULT 0,
    `expenses`        DECIMAL(12,2) NOT NULL DEFAULT 0,
    `profit_estimate` DECIMAL(12,2) NOT NULL DEFAULT 0,
    `cash_register_count` INT NOT NULL DEFAULT 0,
    `status`          ENUM('open','closed') NOT NULL DEFAULT 'open',
    `notes`           TEXT DEFAULT NULL,
    `closed_by`       INT UNSIGNED DEFAULT NULL,
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`closed_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
