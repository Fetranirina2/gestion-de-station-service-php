<?php
// models/FuelProduct.php

class FuelProduct {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // ──────────────────────────────────────────
    // LECTURE
    // ──────────────────────────────────────────

    /**
     * Tous les carburants (actifs ou non), ordonnés par nom.
     */
    public function getAll(): array {
        $stmt = $this->db->prepare("
            SELECT * FROM fuel_products
            ORDER BY name ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Uniquement les carburants actifs (pour les selects, pompes, ventes…).
     */
    public function getAllActive(): array {
        $stmt = $this->db->prepare("
            SELECT * FROM fuel_products
            WHERE is_active = 1
            ORDER BY name ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Un carburant par son ID.
     */
    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("
            SELECT * FROM fuel_products
            WHERE id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Recherche par nom (LIKE, insensible à la casse).
     */
    public function searchByName(string $term): array {
        $stmt = $this->db->prepare("
            SELECT * FROM fuel_products
            WHERE name LIKE :term
            ORDER BY name ASC
        ");
        $stmt->execute([':term' => '%' . $term . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Nombre total de carburants.
     */
    public function countAll(): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM fuel_products");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    /**
     * Nombre de carburants actifs.
     */
    public function countActive(): int {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM fuel_products WHERE is_active = 1
        ");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    // ──────────────────────────────────────────
    // ÉCRITURE
    // ──────────────────────────────────────────

    /**
     * Créer un nouveau carburant.
     * Retourne l'ID inséré ou false en cas d'erreur.
     */
    public function create(array $data): int|false {
        $stmt = $this->db->prepare("
            INSERT INTO fuel_products
                (name, code, unit_price, cost_price, unit, color_hex, is_active, created_at)
            VALUES
                (:name, :code, :unit_price, :cost_price, :unit, :color_hex, :is_active, NOW())
        ");

        $ok = $stmt->execute([
            ':name'        => trim($data['name']),
            ':code'        => strtoupper(trim($data['code'])),
            ':unit_price'  => (float) $data['unit_price'],
            ':cost_price'  => (float) ($data['cost_price'] ?? 0),
            ':unit'        => $data['unit'] ?? 'L',
            ':color_hex'   => $data['color_hex'] ?? $data['color'] ?? '#4880FF',
            ':is_active'   => isset($data['is_active']) ? (int) $data['is_active'] : 1,
        ]);

        return $ok ? (int) $this->db->lastInsertId() : false;
    }

    /**
     * Mettre à jour un carburant existant.
     */
    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("
            UPDATE fuel_products SET
                name       = :name,
                code       = :code,
                unit_price = :unit_price,
                cost_price = :cost_price,
                unit       = :unit,
                color_hex  = :color_hex,
                is_active  = :is_active,
                updated_at = NOW()
            WHERE id = :id
        ");

        return $stmt->execute([
            ':name'        => trim($data['name']),
            ':code'        => strtoupper(trim($data['code'])),
            ':unit_price'  => (float) $data['unit_price'],
            ':cost_price'  => (float) ($data['cost_price'] ?? 0),
            ':unit'        => $data['unit'] ?? 'L',
            ':color_hex'   => $data['color_hex'] ?? $data['color'] ?? '#4880FF',
            ':is_active'   => (int) $data['is_active'],
            ':id'          => $id,
        ]);
    }

    /**
     * Activer / désactiver un carburant (soft toggle).
     */
    public function toggleActive(int $id): bool {
        $stmt = $this->db->prepare("
            UPDATE fuel_products
            SET is_active  = IF(is_active = 1, 0, 1),
                updated_at = NOW()
            WHERE id = :id
        ");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Supprimer un carburant — uniquement s'il n'est lié à aucune vente.
     * Retourne true si supprimé, 'linked' si des ventes existent.
     */
    public function delete(int $id): bool|string {
        // Vérifier les dépendances
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM sales WHERE fuel_product_id = :id
        ");
        $stmt->execute([':id' => $id]);
        if ((int) $stmt->fetchColumn() > 0) {
            return 'linked';
        }

        $stmt = $this->db->prepare("
            DELETE FROM fuel_products WHERE id = :id
        ");
        return $stmt->execute([':id' => $id]);
    }

    // ──────────────────────────────────────────
    // PRIX
    // ──────────────────────────────────────────

    /**
     * Mettre à jour uniquement le prix de vente unitaire.
     */
    public function updatePrice(int $id, float $newPrice): bool {
        $stmt = $this->db->prepare("
            UPDATE fuel_products
            SET unit_price = :price,
                updated_at = NOW()
            WHERE id = :id
        ");
        return $stmt->execute([
            ':price' => $newPrice,
            ':id'    => $id,
        ]);
    }

    /**
     * Récupérer uniquement le prix d'un carburant (utile dans SaleController).
     */
    public function getPriceById(int $id): float|false {
        $stmt = $this->db->prepare("
            SELECT unit_price FROM fuel_products
            WHERE id = :id AND is_active = 1
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        $val = $stmt->fetchColumn();
        return $val !== false ? (float) $val : false;
    }

    // ──────────────────────────────────────────
    // VALIDATION
    // ──────────────────────────────────────────

    /**
     * Valider les données du formulaire.
     * Retourne un tableau d'erreurs (vide = OK).
     */
    public function validate(array $data, ?int $excludeId = null): array {
        $errors = [];

        // Nom
        if (empty(trim($data['name'] ?? ''))) {
            $errors['name'] = 'Le nom du carburant est obligatoire.';
        } elseif (mb_strlen(trim($data['name'])) > 100) {
            $errors['name'] = 'Le nom ne doit pas dépasser 100 caractères.';
        }

        // Code unique
        if (empty(trim($data['code'] ?? ''))) {
            $errors['code'] = 'Le code est obligatoire.';
        } else {
            $code = strtoupper(trim($data['code']));
            $sql  = "SELECT COUNT(*) FROM fuel_products WHERE code = :code";
            $params = [':code' => $code];
            if ($excludeId !== null) {
                $sql    .= " AND id != :id";
                $params[':id'] = $excludeId;
            }
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            if ((int) $stmt->fetchColumn() > 0) {
                $errors['code'] = 'Ce code est déjà utilisé par un autre carburant.';
            }
        }

        // Prix de vente
        if (!isset($data['unit_price']) || $data['unit_price'] === '') {
            $errors['unit_price'] = 'Le prix de vente est obligatoire.';
        } elseif (!is_numeric($data['unit_price']) || (float) $data['unit_price'] <= 0) {
            $errors['unit_price'] = 'Le prix de vente doit être un nombre positif.';
        }

        // Prix de revient (optionnel mais doit être positif si renseigné)
        if (isset($data['cost_price']) && $data['cost_price'] !== '') {
            if (!is_numeric($data['cost_price']) || (float) $data['cost_price'] < 0) {
                $errors['cost_price'] = 'Le prix de revient doit être un nombre positif ou nul.';
            }
        }

        return $errors;
    }
}