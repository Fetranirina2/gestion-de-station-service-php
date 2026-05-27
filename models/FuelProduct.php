<?php
// Gère les carburants (SP95, SP98, Gasoil, GPL…) : liste, ajout,
// modification, activation/désactivation, prix et validation.

class FuelProduct {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        $stmt = $this->db->prepare("
            SELECT * FROM fuel_products
            ORDER BY name ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllActive(): array {
        $stmt = $this->db->prepare("
            SELECT * FROM fuel_products
            WHERE is_active = 1
            ORDER BY name ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("
            SELECT * FROM fuel_products
            WHERE id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function searchByName(string $term): array {
        $stmt = $this->db->prepare("
            SELECT * FROM fuel_products
            WHERE name LIKE :term
            ORDER BY name ASC
        ");
        $stmt->execute([':term' => '%' . $term . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM fuel_products");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function countActive(): int {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM fuel_products WHERE is_active = 1
        ");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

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

    public function toggleActive(int $id): bool {
        $stmt = $this->db->prepare("
            UPDATE fuel_products
            SET is_active  = IF(is_active = 1, 0, 1),
                updated_at = NOW()
            WHERE id = :id
        ");
        return $stmt->execute([':id' => $id]);
    }

    public function delete(int $id): bool|string {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM sales WHERE fuel_product_id = :id"
        );
        $stmt->execute([':id' => $id]);
        if ((int) $stmt->fetchColumn() > 0) {
            return 'linked';
        }

        try {
            $this->db->beginTransaction();

            // Supprimer les mouvements de stock liés
            $this->db->prepare(
                "DELETE FROM stock_movements WHERE fuel_product_id = :id"
            )->execute([':id' => $id]);

            // Supprimer la cuve dans stock_levels
            $this->db->prepare(
                "DELETE FROM stock_levels WHERE fuel_product_id = :id"
            )->execute([':id' => $id]);

            // Supprimer le carburant lui-même
            $stmt = $this->db->prepare(
                "DELETE FROM fuel_products WHERE id = :id"
            );
            $stmt->execute([':id' => $id]);

            $this->db->commit();
            return true;

        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log('FuelProduct::delete() erreur : ' . $e->getMessage());
            return false;
        }
    }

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

    public function validate(array $data, ?int $excludeId = null): array {
        $errors = [];

        if (empty(trim($data['name'] ?? ''))) {
            $errors['name'] = 'Le nom du carburant est obligatoire.';
        } elseif (mb_strlen(trim($data['name'])) > 100) {
            $errors['name'] = 'Le nom ne doit pas dépasser 100 caractères.';
        }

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

        if (!isset($data['unit_price']) || $data['unit_price'] === '') {
            $errors['unit_price'] = 'Le prix de vente est obligatoire.';
        } elseif (!is_numeric($data['unit_price']) || (float) $data['unit_price'] <= 0) {
            $errors['unit_price'] = 'Le prix de vente doit être un nombre positif.';
        }

        if (isset($data['cost_price']) && $data['cost_price'] !== '') {
            if (!is_numeric($data['cost_price']) || (float) $data['cost_price'] < 0) {
                $errors['cost_price'] = 'Le prix de revient doit être un nombre positif ou nul.';
            }
        }

        return $errors;
    }
}