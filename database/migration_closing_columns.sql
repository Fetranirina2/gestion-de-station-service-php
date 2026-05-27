-- Ajout des colonnes cash_counted et cash_difference à la table daily_closings
-- Exécuter UNE SEULE FOIS

ALTER TABLE `daily_closings`
    ADD COLUMN `cash_counted`    DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER `credit_amount`,
    ADD COLUMN `cash_difference` DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER `cash_counted`;
