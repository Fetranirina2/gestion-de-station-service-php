<?php
// Gère les pompes à carburant : liste, création, mise à jour,
// changement de statut, suppression (protégée) et validation.

class Pump {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        $stmt = $this->db->prepare("
            SELECT p.*, fp.name AS fuel_name, fp.color_hex AS fuel_color, fp.unit AS fuel_unit
            FROM pumps p
            LEFT JOIN fuel_products fp ON fp.id = p.fuel_product_id
            ORDER BY p.number ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllActive(): array {
        $stmt = $this->db->prepare("
            SELECT p.*, fp.name AS fuel_name, fp.color_hex AS fuel_color,
                   fp.unit_price, fp.unit AS fuel_unit
            FROM pumps p
            LEFT JOIN fuel_products fp ON fp.id = p.fuel_product_id
            WHERE p.status = 'active'
            ORDER BY p.number ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("
            SELECT p.*, fp.name AS fuel_name, fp.color_hex AS fuel_color, fp.unit AS fuel_unit
            FROM pumps p
            LEFT JOIN fuel_products fp ON fp.id = p.fuel_product_id
            WHERE p.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByFuelProduct(int $fuelProductId): array {
        $stmt = $this->db->prepare("
            SELECT * FROM pumps
            WHERE fuel_product_id = :fid
            ORDER BY number ASC
        ");
        $stmt->execute([':fid' => $fuelProductId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM pumps");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function countActive(): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM pumps WHERE status = 'active'");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function getStatusStats(): array {
        $stmt = $this->db->prepare("
            SELECT status, COUNT(*) AS total
            FROM pumps
            GROUP BY status
        ");
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stats = ['active' => 0, 'maintenance' => 0, 'inactive' => 0];
        foreach ($rows as $r) {
            $stats[$r['status']] = (int) $r['total'];
        }
        return $stats;
    }

    public function create(array $data): int|false {
        $stmt = $this->db->prepare("
            INSERT INTO pumps
                (number, label, fuel_product_id, status, notes, created_at)
            VALUES
                (:number, :label, :fuel_product_id, :status, :notes, NOW())
        ");

        $ok = $stmt->execute([
            ':number'          => (int) $data['number'],
            ':label'           => trim($data['label']),
            ':fuel_product_id' => (int) $data['fuel_product_id'],
            ':status'          => $data['status'] ?? 'active',
            ':notes'           => trim($data['notes'] ?? ''),
        ]);

        return $ok ? (int) $this->db->lastInsertId() : false;
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("
            UPDATE pumps SET
                number          = :number,
                label           = :label,
                fuel_product_id = :fuel_product_id,
                status          = :status,
                notes           = :notes,
                updated_at      = NOW()
            WHERE id = :id
        ");

        return $stmt->execute([
            ':number'          => (int) $data['number'],
            ':label'           => trim($data['label']),
            ':fuel_product_id' => (int) $data['fuel_product_id'],
            ':status'          => $data['status'],
            ':notes'           => trim($data['notes'] ?? ''),
            ':id'              => $id,
        ]);
    }

    public function updateStatus(int $id, string $status): bool {
        $allowed = ['active', 'maintenance', 'inactive'];
        if (!in_array($status, $allowed, true)) return false;

        $stmt = $this->db->prepare("
            UPDATE pumps SET status = :status, updated_at = NOW()
            WHERE id = :id
        ");
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function delete(int $id): bool|string {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM sales WHERE pump_id = :id");
        $stmt->execute([':id' => $id]);
        if ((int) $stmt->fetchColumn() > 0) return 'linked';

        $stmt = $this->db->prepare("DELETE FROM pumps WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function validate(array $data, ?int $excludeId = null): array {
        $errors = [];

        if (empty($data['number']) || (int)$data['number'] <= 0) {
            $errors['number'] = 'Le numéro de pompe est obligatoire et doit être positif.';
        } else {
            $sql    = "SELECT COUNT(*) FROM pumps WHERE number = :number";
            $params = [':number' => (int)$data['number']];
            if ($excludeId !== null) { $sql .= " AND id != :id"; $params[':id'] = $excludeId; }
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            if ((int)$stmt->fetchColumn() > 0) {
                $errors['number'] = 'Ce numéro de pompe est déjà utilisé.';
            }
        }

        if (empty(trim($data['label'] ?? ''))) {
            $errors['label'] = 'Le libellé est obligatoire.';
        }

        if (empty($data['fuel_product_id']) || (int)$data['fuel_product_id'] <= 0) {
            $errors['fuel_product_id'] = 'Veuillez associer un carburant.';
        }

        $allowed = ['active', 'maintenance', 'inactive'];
        if (!in_array($data['status'] ?? '', $allowed, true)) {
            $errors['status'] = 'Statut invalide.';
        }

        return $errors;
    }
}