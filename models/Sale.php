<?php
// models/Sale.php

class Sale {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // ──────────────────────────────────────────
    // LECTURE
    // ──────────────────────────────────────────

    /**
     * Liste paginée des ventes avec jointures.
     */
    public function getAll(int $page = 1, int $perPage = 25, array $filters = []): array {
        $offset = ($page - 1) * $perPage;
        $where  = ['1=1'];
        $params = [];

        if (!empty($filters['date_from'])) {
            $where[]               = 's.sold_at >= :date_from';
            $params[':date_from']  = $filters['date_from'] . ' 00:00:00';
        }
        if (!empty($filters['date_to'])) {
            $where[]             = 's.sold_at <= :date_to';
            $params[':date_to']  = $filters['date_to'] . ' 23:59:59';
        }
        if (!empty($filters['pump_id'])) {
            $where[]            = 's.pump_id = :pump_id';
            $params[':pump_id'] = (int) $filters['pump_id'];
        }
        if (!empty($filters['fuel_product_id'])) {
            $where[]                    = 's.fuel_product_id = :fuel_id';
            $params[':fuel_id']         = (int) $filters['fuel_product_id'];
        }
        if (!empty($filters['payment_method'])) {
            $where[]                      = 's.payment_method = :pm';
            $params[':pm']                = $filters['payment_method'];
        }
        if (!empty($filters['ref'])) {
            $where[]        = 's.reference LIKE :ref';
            $params[':ref'] = '%' . $filters['ref'] . '%';
        }

        $whereStr = implode(' AND ', $where);

        $stmt = $this->db->prepare("
            SELECT s.*,
                   fp.name  AS fuel_name,
                   fp.color_hex AS fuel_color,
                   p.number AS pump_number,
                   p.label  AS pump_label,
                   u.name   AS cashier_name
            FROM sales s
            LEFT JOIN fuel_products fp ON fp.id = s.fuel_product_id
            LEFT JOIN pumps          p  ON p.id  = s.pump_id
            LEFT JOIN users          u  ON u.id  = s.user_id
            WHERE $whereStr
            ORDER BY s.sold_at DESC
            LIMIT :limit OFFSET :offset
        ");

        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Nombre total de ventes (pour la pagination).
     */
    public function countAll(array $filters = []): int {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filters['date_from'])) { $where[] = 's.sold_at >= :date_from'; $params[':date_from'] = $filters['date_from'] . ' 00:00:00'; }
        if (!empty($filters['date_to']))   { $where[] = 's.sold_at <= :date_to';   $params[':date_to']   = $filters['date_to']   . ' 23:59:59'; }
        if (!empty($filters['pump_id']))   { $where[] = 's.pump_id = :pump_id';      $params[':pump_id']   = (int) $filters['pump_id']; }
        if (!empty($filters['fuel_product_id'])) { $where[] = 's.fuel_product_id = :fuel_id'; $params[':fuel_id'] = (int) $filters['fuel_product_id']; }
        if (!empty($filters['payment_method'])) { $where[] = 's.payment_method = :pm'; $params[':pm'] = $filters['payment_method']; }
        if (!empty($filters['ref'])) { $where[] = 's.reference LIKE :ref'; $params[':ref'] = '%' . $filters['ref'] . '%'; }

        $whereStr = implode(' AND ', $where);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM sales s WHERE $whereStr");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Une vente par ID avec toutes les jointures.
     */
    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("
            SELECT s.*,
                   fp.name  AS fuel_name, fp.color_hex AS fuel_color,
                   p.number AS pump_number, p.label AS pump_label,
                   u.name   AS cashier_name,
                   cr.name  AS register_name
            FROM sales s
            LEFT JOIN fuel_products fp ON fp.id  = s.fuel_product_id
            LEFT JOIN pumps          p  ON p.id   = s.pump_id
            LEFT JOIN users          u  ON u.id   = s.user_id
            LEFT JOIN cash_registers cr ON cr.id  = s.cash_register_id
            WHERE s.id = :id LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Une vente par référence.
     */
    public function getByReference(string $ref): array|false {
        $stmt = $this->db->prepare("
            SELECT * FROM sales WHERE reference = :ref LIMIT 1
        ");
        $stmt->execute([':ref' => $ref]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ── Agrégats / stats ──────────────────────────────────────────

    /**
     * Total des ventes du jour (CA + volume).
     */
    public function getTodayStats(): array {
        $stmt = $this->db->prepare("
            SELECT
                COUNT(*)          AS count,
                COALESCE(SUM(total_amount), 0) AS revenue,
                COALESCE(SUM(volume_liters), 0)     AS volume
            FROM sales
            WHERE DATE(sold_at) = CURDATE()
        ");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * CA par jour sur N derniers jours (pour chart).
     */
    public function getDailyRevenue(int $days = 30): array {
        $stmt = $this->db->prepare("
            SELECT DATE(sold_at) AS day,
                   SUM(total_amount) AS revenue,
                   SUM(volume_liters)     AS volume
            FROM sales
            WHERE sold_at >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
            GROUP BY DATE(sold_at)
            ORDER BY day ASC
        ");
        $stmt->bindValue(':days', $days, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * CA par carburant sur une période.
     */
    public function getRevenueByFuel(?string $from = null, ?string $to = null): array {
        $where  = ['1=1'];
        $params = [];
        if ($from) { $where[] = 's.sold_at >= :from'; $params[':from'] = $from . ' 00:00:00'; }
        if ($to)   { $where[] = 's.sold_at <= :to';   $params[':to']   = $to   . ' 23:59:59'; }

        $whereStr = implode(' AND ', $where);
        $stmt = $this->db->prepare("
            SELECT fp.name, fp.color_hex,
                   SUM(s.total_amount) AS revenue,
                   SUM(s.volume_liters)     AS volume
            FROM sales s
            JOIN fuel_products fp ON fp.id = s.fuel_product_id
            WHERE $whereStr
            GROUP BY s.fuel_product_id
            ORDER BY revenue DESC
        ");
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Répartition par mode de paiement.
     */
    public function getRevenueByPaymentMethod(?string $from = null, ?string $to = null): array {
        $where  = ['1=1'];
        $params = [];
        if ($from) { $where[] = 's.sold_at >= :from'; $params[':from'] = $from . ' 00:00:00'; }
        if ($to)   { $where[] = 's.sold_at <= :to';   $params[':to']   = $to   . ' 23:59:59'; }

        $whereStr = implode(' AND ', $where);
        $stmt = $this->db->prepare("
            SELECT payment_method,
                   COUNT(*) AS count,
                   SUM(total_amount) AS revenue
            FROM sales s
            WHERE $whereStr
            GROUP BY payment_method
            ORDER BY revenue DESC
        ");
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ──────────────────────────────────────────
    // ÉCRITURE
    // ──────────────────────────────────────────

    /**
     * Créer une vente (+ mouvement de stock atomique).
     * Retourne l'ID inséré ou false.
     */
    public function create(array $data): int|false {
        try {
            $this->db->beginTransaction();

            // 1. Insérer la vente
            $stmt = $this->db->prepare("
                INSERT INTO sales
                    (reference, sold_at, pump_id, fuel_product_id, cash_register_id,
                     user_id, volume_liters, unit_price, total_amount, payment_method, notes)
                VALUES
                    (:reference, NOW(), :pump_id, :fuel_product_id, :cash_register_id,
                     :user_id, :volume_liters, :unit_price, :total_amount, :payment_method, :notes)
            ");

            $cashRegId = !empty($data['cash_register_id']) ? (int)$data['cash_register_id'] : null;
            $stmt->execute([
                ':reference'        => $data['reference'],
                ':pump_id'          => (int)   $data['pump_id'],
                ':fuel_product_id'  => (int)   $data['fuel_product_id'],
                ':cash_register_id' => $cashRegId,
                ':user_id'          => (int)   $data['user_id'],
                ':volume_liters'    => (float) ($data['volume_liters'] ?? $data['quantity'] ?? 0),
                ':unit_price'       => (float) $data['unit_price'],
                ':total_amount'     => (float) $data['total_amount'],
                ':payment_method'   => $data['payment_method'],
                ':notes'            => trim($data['notes'] ?? ''),
            ]);

            $saleId = (int) $this->db->lastInsertId();

            // 2. Décrémenter le stock
            $stmt2 = $this->db->prepare("
                INSERT INTO stock_movements
                    (fuel_product_id, type, quantity_liters, reference, user_id, created_at)
                VALUES
                    (:fid, 'out', :qty, :ref, :uid, NOW())
            ");
            $qty = (float)($data['volume_liters'] ?? $data['quantity'] ?? 0);
            $stmt2->execute([
                ':fid' => (int)   $data['fuel_product_id'],
                ':qty' => $qty,
                ':ref' => $data['reference'],
                ':uid' => (int)   $data['user_id'],
            ]);

            // 3. Mettre à jour stock_levels
            $stmt3 = $this->db->prepare("
                UPDATE stock_levels
                SET current_stock = current_stock - :qty,
                    updated_at    = NOW()
                WHERE fuel_product_id = :fid
            ");
            $stmt3->execute([
                ':qty' => $qty,
                ':fid' => (int)   $data['fuel_product_id'],
            ]);

            $this->db->commit();
            return $saleId;

        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log('Sale::create() erreur : ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Annuler une vente (soft delete via statut + restockage).
     */
    public function cancel(int $id, int $userId): bool {
        try {
            $this->db->beginTransaction();

            $sale = $this->getById($id);
            if (!$sale) { $this->db->rollBack(); return false; }

            // Mouvement de retour stock
            $stmt2 = $this->db->prepare("
                INSERT INTO stock_movements
                    (fuel_product_id, type, quantity_liters, reference, user_id, created_at)
                VALUES
                    (:fid, 'in', :qty, :ref, :uid, NOW())
            ");
            $stmt2->execute([
                ':fid' => (int)   $sale['fuel_product_id'],
                ':qty' => (float) $sale['volume_liters'],
                ':ref' => 'ANNUL-' . $sale['reference'],
                ':uid' => $userId,
            ]);

            // Recréditer le stock
            $stmt3 = $this->db->prepare("
                UPDATE stock_levels
                SET current_stock = current_stock + :qty, updated_at = NOW()
                WHERE fuel_product_id = :fid
            ");
            $stmt3->execute([
                ':qty' => (float) $sale['volume_liters'],
                ':fid' => (int)   $sale['fuel_product_id'],
            ]);

            $this->db->commit();
            return true;

        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log('Sale::cancel() erreur : ' . $e->getMessage());
            return false;
        }
    }

    // ──────────────────────────────────────────
    // VALIDATION
    // ──────────────────────────────────────────

    public function validate(array $data): array {
        $errors = [];

        if (empty($data['pump_id']) || (int)$data['pump_id'] <= 0)
            $errors['pump_id'] = 'Veuillez sélectionner une pompe.';

        if (empty($data['fuel_product_id']) || (int)$data['fuel_product_id'] <= 0)
            $errors['fuel_product_id'] = 'Veuillez sélectionner un carburant.';

        if (!empty($data['cash_register_id']) && (int)$data['cash_register_id'] < 0)
            $errors['cash_register_id'] = 'Caisse invalide.';

        $qty = $data['volume_liters'] ?? $data['quantity'] ?? 0;
        if (empty($qty) || (float)$qty <= 0)
            $errors['quantity'] = 'La quantité doit être supérieure à 0.';

        if (empty($data['unit_price']) || (float)$data['unit_price'] <= 0)
            $errors['unit_price'] = 'Le prix unitaire est invalide.';

        $allowed_pm = ['cash', 'card', 'transfer', 'credit'];
        if (!in_array($data['payment_method'] ?? '', $allowed_pm, true))
            $errors['payment_method'] = 'Mode de paiement invalide.';

        return $errors;
    }
}