<?php
// Gère les fournisseurs et leurs livraisons : liste, ajout,
// modification, suppression, et enregistrement des livraisons
// avec mise à jour atomique du stock.

class Supplier {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(int $page = 1, int $perPage = 20, array $filters = []): array {
        $where = ['1=1']; $params = [];
        if (!empty($filters['search'])) {
            $where[] = '(s.name LIKE ? OR s.contact_name LIKE ? OR s.phone LIKE ?)';
            $q = '%'.$filters['search'].'%'; $params[] = $q; $params[] = $q; $params[] = $q;
        }
        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $where[] = 's.is_active = ?'; $params[] = (int)$filters['is_active'];
        }
        $offset = ($page-1)*$perPage;
        $w = implode(' AND ', $where);
        $stmt = $this->db->prepare("
            SELECT s.* FROM suppliers s WHERE $w ORDER BY s.name ASC LIMIT $perPage OFFSET $offset
        ");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countAll(array $filters = []): int {
        $where = ['1=1']; $params = [];
        if (!empty($filters['search'])) {
            $where[] = '(name LIKE ? OR contact_name LIKE ? OR phone LIKE ?)';
            $q = '%'.$filters['search'].'%'; $params[] = $q; $params[] = $q; $params[] = $q;
        }
        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $where[] = 'is_active = ?'; $params[] = (int)$filters['is_active'];
        }
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM suppliers WHERE ".implode(' AND ',$where));
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM suppliers WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getDeliveries(int $supplierId, int $page = 1, int $perPage = 20): array {
        $offset = ($page-1)*$perPage;
        $stmt = $this->db->prepare("
            SELECT sd.*, fp.name AS fuel_name, u.name AS user_name
            FROM supplier_deliveries sd
            JOIN fuel_products fp ON fp.id=sd.fuel_product_id
            LEFT JOIN users u ON u.id=sd.user_id
            WHERE sd.supplier_id=? ORDER BY sd.created_at DESC LIMIT $perPage OFFSET $offset
        ");
        $stmt->execute([$supplierId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int|false {
        $stmt = $this->db->prepare("
            INSERT INTO suppliers (name, contact_name, phone, email, address, tax_id, notes, is_active, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, 1, NOW())
        ");
        $ok = $stmt->execute([
            trim($data['name']), trim($data['contact_name']??''), trim($data['phone']??''),
            trim($data['email']??''), trim($data['address']??''), trim($data['tax_id']??''),
            trim($data['notes']??''),
        ]);
        return $ok ? (int)$this->db->lastInsertId() : false;
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("
            UPDATE suppliers SET name=?, contact_name=?, phone=?, email=?, address=?,
                tax_id=?, notes=?, is_active=?, updated_at=NOW() WHERE id=?
        ");
        return $stmt->execute([
            trim($data['name']), trim($data['contact_name']??''), trim($data['phone']??''),
            trim($data['email']??''), trim($data['address']??''), trim($data['tax_id']??''),
            trim($data['notes']??''), isset($data['is_active'])?1:0, $id,
        ]);
    }

    public function delete(int $id): bool|string {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM supplier_deliveries WHERE supplier_id=?");
        $stmt->execute([$id]);
        if ((int)$stmt->fetchColumn() > 0) return 'linked';
        $stmt = $this->db->prepare("DELETE FROM suppliers WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function createDelivery(array $data): int|false|string {
        try {
            $this->db->beginTransaction();

            $stmtLevel = $this->db->prepare("SELECT current_stock, max_capacity FROM stock_levels WHERE fuel_product_id = ?");
            $stmtLevel->execute([(int)$data['fuel_product_id']]);
            $level = $stmtLevel->fetch();

            if ($level && $level['max_capacity'] > 0) {
                $newStock = (float)$level['current_stock'] + (float)$data['quantity_liters'];
                if ($newStock > (float)$level['max_capacity']) {
                    $this->db->rollBack();
                    $disponible = round((float)$level['max_capacity'] - (float)$level['current_stock'], 2);
                    return 'capacity_exceeded:' . $disponible . ':' . $level['max_capacity'];
                }
            }

            $stmt = $this->db->prepare("
                INSERT INTO supplier_deliveries
                    (supplier_id, fuel_product_id, reference, quantity_liters, unit_cost, total_cost,
                     invoice_number, delivery_date, status, notes, user_id, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'completed', ?, ?, NOW())
            ");
            $totalCost = round((float)$data['quantity_liters'] * (float)$data['unit_cost'], 2);
            $stmt->execute([
                (int)$data['supplier_id'], (int)$data['fuel_product_id'], trim($data['reference']),
                (float)$data['quantity_liters'], (float)$data['unit_cost'], $totalCost,
                trim($data['invoice_number']??''), $data['delivery_date'], trim($data['notes']??''),
                (int)$data['user_id'],
            ]);
            $deliveryId = (int)$this->db->lastInsertId();

            $stockBefore = (float)$level['current_stock'];
            $stockAfter  = $stockBefore + (float)$data['quantity_liters'];

            $stmt2 = $this->db->prepare("
                INSERT INTO stock_movements
                    (fuel_product_id, type, quantity_liters, stock_before, stock_after,
                     reference, notes, user_id, created_at)
                VALUES (?, 'in', ?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt2->execute([
                (int)$data['fuel_product_id'],
                (float)$data['quantity_liters'],
                $stockBefore,
                $stockAfter,
                trim($data['reference']),
                'Livraison fournisseur #' . $deliveryId,
                (int)$data['user_id']
            ]);

            $stmt3 = $this->db->prepare("UPDATE stock_levels SET current_stock=current_stock+?, updated_at=NOW() WHERE fuel_product_id=?");
            $stmt3->execute([(float)$data['quantity_liters'], (int)$data['fuel_product_id']]);

            $this->db->commit();
            return $deliveryId;
        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log('Supplier::createDelivery error: '.$e->getMessage());
            return false;
        }
    }

    public function getAllDeliveries(int $page = 1, int $perPage = 20): array {
        $offset = ($page-1)*$perPage;
        $stmt = $this->db->prepare("
            SELECT sd.*, fp.name AS fuel_name, s.name AS supplier_name, u.name AS user_name
            FROM supplier_deliveries sd
            JOIN fuel_products fp ON fp.id=sd.fuel_product_id
            JOIN suppliers s ON s.id=sd.supplier_id
            LEFT JOIN users u ON u.id=sd.user_id
            ORDER BY sd.created_at DESC LIMIT $perPage OFFSET $offset
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAllDeliveries(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM supplier_deliveries")->fetchColumn();
    }

    public function validate(array $data, ?int $excludeId = null): array {
        $errors = [];
        if (empty(trim($data['name']??''))) $errors['name'] = 'Le nom est obligatoire.';
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL))
            $errors['email'] = 'Email invalide.';
        return $errors;
    }
}
