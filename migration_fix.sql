-- ============================================================
-- Migration correctrice FuelMind AI
-- À exécuter une seule fois dans phpMyAdmin ou MySQL CLI
-- ============================================================

-- 1. Ajouter la colonne `unit` à fuel_products si elle n'existe pas
ALTER TABLE `fuel_products`
    ADD COLUMN IF NOT EXISTS `unit` VARCHAR(10) NOT NULL DEFAULT 'L' AFTER `cost_price`;

-- 2. Renommer `color` en `color_hex` si `color_hex` n'existe pas encore
-- (si `color` existe déjà et `color_hex` non, renommer)
ALTER TABLE `fuel_products`
    CHANGE COLUMN IF EXISTS `color` `color_hex` VARCHAR(20) NOT NULL DEFAULT '#4880FF';

-- 3. Si `color_hex` n'existe pas du tout (aucune des deux), l'ajouter
ALTER TABLE `fuel_products`
    ADD COLUMN IF NOT EXISTS `color_hex` VARCHAR(20) NOT NULL DEFAULT '#4880FF' AFTER `unit`;

-- 4. S'assurer que la colonne de date de vente est `sold_at`
-- (si `sale_date` existe et `sold_at` non, renommer)
ALTER TABLE `sales`
    CHANGE COLUMN IF EXISTS `sale_date` `sold_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;

-- 5. Si `sold_at` n'existe pas encore, l'ajouter
ALTER TABLE `sales`
    ADD COLUMN IF NOT EXISTS `sold_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `id`;

-- 6. Renommer `quantity` en `volume_liters` si nécessaire
ALTER TABLE `sales`
    CHANGE COLUMN IF EXISTS `quantity` `volume_liters` DECIMAL(10,3) NOT NULL DEFAULT 0;

-- 7. Si `volume_liters` n'existe pas encore, l'ajouter
ALTER TABLE `sales`
    ADD COLUMN IF NOT EXISTS `volume_liters` DECIMAL(10,3) NOT NULL DEFAULT 0;

-- 8. Ajouter `assigned_user_id` à cash_registers si manquant
ALTER TABLE `cash_registers`
    ADD COLUMN IF NOT EXISTS `assigned_user_id` INT(11) NULL DEFAULT NULL AFTER `name`;

SELECT 'Migration terminée avec succès !' AS statut;
