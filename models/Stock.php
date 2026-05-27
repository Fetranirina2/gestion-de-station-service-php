<?php
// Gère les niveaux de stock des carburants, les mouvements
// (entrées/sorties), les alertes de stock bas et les stats
// du jour. Chaque mouvement met à jour stock_levels de manière atomique.

class Stock {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAllLevels(): array {
        $stmt = $this->db->query("
            SELECT sl.*, fp.name AS fuel_name
            FROM stock_levels sl
            JOIN fuel_products fp ON fp.id = sl.fuel_product_id
            ORDER BY fp.name
        ");
        return $stmt->fetchAll();
    }

    public function getLevelByFuel(int $fuelId): array|false {
        $stmt = $this->db->prepare("
            SELECT sl.*, fp.name AS fuel_name
            FROM stock_levels sl
            JOIN fuel_products fp ON fp.id = sl.fuel_product_id
            WHERE sl.fuel_product_id = ?
        ");
        $stmt->execute([$fuelId]);
        return $stmt->fetch();
    }

    public function updateLevel(int $fuelId, float $qty): bool {
        $stmt = $this->db->prepare("
            UPDATE stock_levels SET current_stock = ?, updated_at = NOW()
            WHERE fuel_product_id = ?
        ");
        return $stmt->execute([$qty, $fuelId]);
    }

    public function initLevel(int $fuelId, float $qty, float $minQty, float $maxCapacity): bool {
        $stmt = $this->db->prepare("
            INSERT INTO stock_levels (fuel_product_id, current_stock, min_threshold, max_capacity, updated_at)
            VALUES (?, ?, ?, ?, NOW())
            ON DUPLICATE KEY UPDATE current_stock=VALUES(current_stock),
                min_threshold=VALUES(min_threshold), max_capacity=VALUES(max_capacity), updated_at=NOW()
        ");
        return $stmt->execute([$fuelId, $qty, $minQty, $maxCapacity]);
    }

    public function getMovements(int $page = 1, int $perPage = 20, array $filters = []): array {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filters['fuel_product_id'])) {
            $where[]  = 'sm.fuel_product_id = ?';
            $params[] = $filters['fuel_product_id'];
        }
        if (!empty($filters['type'])) {
            $where[]  = 'sm.type = ?';
            $params[] = $filters['type'];
        }
        if (!empty($filters['date_from'])) {
            $where[]  = 'DATE(sm.created_at) >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[]  = 'DATE(sm.created_at) <= ?';
            $params[] = $filters['date_to'];
        }

        $whereStr = implode(' AND ', $where);
        $offset   = ($page - 1) * $perPage;

        $stmt = $this->db->prepare("
            SELECT sm.*, fp.name AS fuel_name, u.name AS user_name
            FROM stock_movements sm
            JOIN fuel_products fp ON fp.id = sm.fuel_product_id
            LEFT JOIN users u ON u.id = sm.user_id
            WHERE $whereStr
            ORDER BY sm.created_at DESC
            LIMIT $perPage OFFSET $offset
        ");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countMovements(array $filters = []): int {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filters['fuel_product_id'])) { $where[] = 'fuel_product_id = ?'; $params[] = $filters['fuel_product_id']; }
        if (!empty($filters['type']))             { $where[] = 'type = ?';             $params[] = $filters['type']; }
        if (!empty($filters['date_from']))         { $where[] = 'DATE(created_at) >= ?'; $params[] = $filters['date_from']; }
        if (!empty($filters['date_to']))           { $where[] = 'DATE(created_at) <= ?'; $params[] = $filters['date_to']; }

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM stock_movements WHERE " . implode(' AND ', $where));
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function addMovement(array $data): int|false {
        try {
            $this->db->beginTransaction();

            $level = $this->getLevelByFuel((int)$data['fuel_product_id']);
            $qty = (float)$data['quantity'];

            if ($data['type'] === 'in' && $level) {
                if ($level['current_stock'] + $qty > $level['max_capacity']) {
                    $this->db->rollBack();
                    return false;
                }
            } elseif ($data['type'] === 'out' && $level) {
                if ($qty > $level['current_stock']) {
                    $this->db->rollBack();
                    return false;
                }
            }

            // Récupérer le stock avant mouvement
            $stockBefore = $level ? (float)$level['current_stock'] : 0.0;
            if ($data['type'] === 'in') {
                $stockAfter = $stockBefore + $qty;
            } elseif ($data['type'] === 'out') {
                $stockAfter = $stockBefore - $qty;
            } else {
                // adjustment = valeur absolue
                $stockAfter = $qty;
            }

            $stmt = $this->db->prepare("
                INSERT INTO stock_movements
                    (fuel_product_id, type, quantity_liters, stock_before, stock_after,
                     reference, notes, user_id, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $ok = $stmt->execute([
                $data['fuel_product_id'],
                $data['type'],
                $data['quantity'],
                $stockBefore,
                $stockAfter,
                $data['reference'] ?? null,
                $data['notes']     ?? null,
                $data['user_id']   ?? null,
            ]);
            if (!$ok) { $this->db->rollBack(); return false; }

            $id = (int)$this->db->lastInsertId();

            if ($data['type'] === 'adjustment') {
                if ($qty < 0 || ($level && $qty > $level['max_capacity'])) {
                    $this->db->rollBack();
                    return false;
                }
                $stmt2 = $this->db->prepare(
                    "UPDATE stock_levels SET current_stock = ?, updated_at = NOW() WHERE fuel_product_id = ?"
                );
                $stmt2->execute([$qty, $data['fuel_product_id']]);
            } else {
                $sign = $data['type'] === 'in' ? '+' : '-';
                $cond = $data['type'] === 'out' ? ' AND current_stock >= ?' : '';
                $stmt2 = $this->db->prepare(
                    "UPDATE stock_levels SET current_stock = current_stock {$sign} ?, updated_at = NOW()
                     WHERE fuel_product_id = ?{$cond}"
                );
                $params = [$qty, $data['fuel_product_id']];
                if ($data['type'] === 'out') $params[] = $qty;
                $stmt2->execute($params);
            }
            if ($stmt2->rowCount() === 0) { $this->db->rollBack(); return false; }

            $this->db->commit();
            return $id;

        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log('Stock::addMovement() erreur : ' . $e->getMessage());
            return false;
        }
    }

    public function getLowStockAlerts(): array {
        $stmt = $this->db->query("
            SELECT sl.*, fp.name AS fuel_name
            FROM stock_levels sl
            JOIN fuel_products fp ON fp.id = sl.fuel_product_id
            WHERE sl.current_stock <= sl.min_threshold
            ORDER BY (sl.current_stock / sl.min_threshold) ASC
        ");
        return $stmt->fetchAll();
    }

    public function countLowStock(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM stock_levels WHERE current_stock <= min_threshold");
        return (int)$stmt->fetchColumn();
    }

    public function getTodayMovementStats(): array {
        $stmt = $this->db->query("
            SELECT type, COUNT(*) AS count, SUM(quantity_liters) AS total_qty
            FROM stock_movements
            WHERE DATE(created_at) = CURDATE()
            GROUP BY type
        ");
        $rows = $stmt->fetchAll();
        $out  = ['in' => ['count' => 0, 'qty' => 0], 'out' => ['count' => 0, 'qty' => 0]];
        foreach ($rows as $r) {
            $out[$r['type']] = ['count' => $r['count'], 'qty' => $r['total_qty']];
        }
        return $out;
    }

    public function validate(array $data): array {
        $errors = [];
        if (empty($data['fuel_product_id']))    $errors[] = 'Carburant obligatoire.';
        if (empty($data['type']) || !in_array($data['type'], ['in','out','adjustment'])) $errors[] = 'Type de mouvement invalide.';
        if (empty($data['quantity']) || $data['quantity'] <= 0) $errors[] = 'Quantité invalide.';

        if (empty($errors) && !empty($data['fuel_product_id']) && !empty($data['type'])) {
            $level = $this->getLevelByFuel((int)$data['fuel_product_id']);
            if ($level) {
                $qty = (float)$data['quantity'];
                if ($data['type'] === 'in') {
                    $newStock = $level['current_stock'] + $qty;
                    if ($newStock > $level['max_capacity']) {
                        $errors[] = 'Capacité maximale dépassée ! Stock actuel : ' . number_format($level['current_stock'], 2)
                            . ' L, ajout : ' . number_format($qty, 2) . ' L, capacité max : ' . number_format($level['max_capacity'], 2) . ' L.';
                    }
                } elseif ($data['type'] === 'out') {
                    if ($qty > $level['current_stock']) {
                        $errors[] = 'Stock insuffisant ! Disponible : ' . number_format($level['current_stock'], 2)
                            . ' L, demandé : ' . number_format($qty, 2) . ' L.';
                    }
                } elseif ($data['type'] === 'adjustment') {
                    if ($level && $qty > $level['max_capacity']) {
                        $errors[] = 'Valeur d\'ajustement invalide ! La quantité (' . number_format($qty, 2)
                            . ' L) dépasse la capacité maximale de la cuve (' . number_format($level['max_capacity'], 2) . ' L).';
                    }
                }
            }
        }

        return $errors;
    }
}