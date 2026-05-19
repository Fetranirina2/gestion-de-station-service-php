-- ============================================================
-- FuelMind AI - Migration : Tables manquantes
-- Exécuter DANS L'ORDRE via phpMyAdmin (SQL) ou MySQL CLI
-- ============================================================
USE `fuelmind_db`;

-- 1. Opérations caisse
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

-- 2. Mouvements de stock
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

-- 3. Clients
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

-- 4. Dettes clients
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

-- 5. Paiements clients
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

-- 6. Fournisseurs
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

-- 7. Livraisons fournisseurs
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

-- 8. Logs d'activité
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

-- 9. Notifications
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

-- 10. Rapports IA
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

-- 11. Conversations chatbot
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

-- 12. Clôture journalière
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

SELECT 'Migration terminée avec succès !' AS statut;
