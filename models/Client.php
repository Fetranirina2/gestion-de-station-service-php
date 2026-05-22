<?php
// Gère les clients : liste paginée, ajout, modification,
// suppression (protégée), dettes, paiements et validation.

class Client {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(int $page = 1, int $perPage = 20, array $filters = []): array {
        $where = ['1=1']; $params = [];
        if (!empty($filters['search'])) {
            $where[] = '(c.name LIKE ? OR c.phone LIKE ? OR c.company LIKE ?)';
            $s = '%'.$filters['search'].'%'; $params[] = $s; $params[] = $s; $params[] = $s;
        }
        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $where[] = 'c.is_active = ?'; $params[] = (int)$filters['is_active'];
        }
        $offset = ($page-1)*$perPage;
        $w = implode(' AND ', $where);
        $stmt = $this->db->prepare("
            SELECT c.*,
                COALESCE((SELECT SUM(remaining) FROM client_debts WHERE client_id=c.id AND status!='paid'),0) AS total_debt
            FROM clients c WHERE $w ORDER BY c.name ASC LIMIT $perPage OFFSET $offset
        ");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countAll(array $filters = []): int {
        $where = ['1=1']; $params = [];
        if (!empty($filters['search'])) {
            $where[] = '(name LIKE ? OR phone LIKE ? OR company LIKE ?)';
            $s = '%'.$filters['search'].'%'; $params[] = $s; $params[] = $s; $params[] = $s;
        }
        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $where[] = 'is_active = ?'; $params[] = (int)$filters['is_active'];
        }
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM clients WHERE ".implode(' AND ',$where));
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM clients WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getDebts(int $clientId): array {
        $stmt = $this->db->prepare("
            SELECT cd.*, s.reference AS sale_ref, s.sold_at
            FROM client_debts cd
            LEFT JOIN sales s ON s.id=cd.sale_id
            WHERE cd.client_id=? ORDER BY cd.created_at DESC
        ");
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }

    public function getPayments(int $clientId): array {
        $stmt = $this->db->prepare("
            SELECT cp.*, u.name AS user_name
            FROM client_payments cp
            LEFT JOIN users u ON u.id=cp.user_id
            WHERE cp.client_id=? ORDER BY cp.created_at DESC
        ");
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int|false {
        $stmt = $this->db->prepare("
            INSERT INTO clients (name, phone, email, address, company, tax_id, credit_limit, notes, is_active, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, NOW())
        ");
        $ok = $stmt->execute([
            trim($data['name']), trim($data['phone']??''), trim($data['email']??''),
            trim($data['address']??''), trim($data['company']??''), trim($data['tax_id']??''),
            (float)($data['credit_limit']??0), trim($data['notes']??''),
        ]);
        return $ok ? (int)$this->db->lastInsertId() : false;
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("
            UPDATE clients SET name=?, phone=?, email=?, address=?, company=?,
                tax_id=?, credit_limit=?, notes=?, is_active=?, updated_at=NOW()
            WHERE id=?
        ");
        return $stmt->execute([
            trim($data['name']), trim($data['phone']??''), trim($data['email']??''),
            trim($data['address']??''), trim($data['company']??''), trim($data['tax_id']??''),
            (float)($data['credit_limit']??0), trim($data['notes']??''),
            isset($data['is_active']) ? (int)$data['is_active'] : 1, $id,
        ]);
    }

    public function delete(int $id): bool|string {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM sales WHERE client_id=?");
        $stmt->execute([$id]);
        if ((int)$stmt->fetchColumn() > 0) return 'linked';
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM client_debts WHERE client_id=? AND status!='paid'");
        $stmt->execute([$id]);
        if ((int)$stmt->fetchColumn() > 0) return 'has_debt';
        $stmt = $this->db->prepare("DELETE FROM clients WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function registerDebt(int $clientId, int $saleId, float $amount, ?string $dueDate = null): int|false {
        $stmt = $this->db->prepare("
            INSERT INTO client_debts (client_id, sale_id, amount, remaining, due_date, status, created_at)
            VALUES (?, ?, ?, ?, ?, 'pending', NOW())
        ");
        $ok = $stmt->execute([$clientId, $saleId, $amount, $amount, $dueDate]);
        return $ok ? (int)$this->db->lastInsertId() : false;
    }

    public function recordPayment(int $clientId, ?int $debtId, float $amount, string $method, string $reference, string $notes, int $userId): int|false {
        try {
            $this->db->beginTransaction();
            $stmt = $this->db->prepare("
                INSERT INTO client_payments (client_id, debt_id, amount, payment_method, reference, notes, user_id, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$clientId, $debtId, $amount, $method, $reference, $notes, $userId]);
            $payId = (int)$this->db->lastInsertId();
            if ($debtId) {
                $stmt2 = $this->db->prepare("UPDATE client_debts SET amount_paid=amount_paid+?, remaining=remaining-? WHERE id=?");
                $stmt2->execute([$amount, $amount, $debtId]);
                $stmt3 = $this->db->prepare("UPDATE client_debts SET status='paid' WHERE id=? AND remaining<=0");
                $stmt3->execute([$debtId]);
            }
            $this->db->commit();
            return $payId;
        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log('Client::recordPayment error: '.$e->getMessage());
            return false;
        }
    }

    public function validate(array $data, ?int $excludeId = null): array {
        $errors = [];
        if (empty(trim($data['name'] ?? ''))) $errors['name'] = 'Le nom est obligatoire.';
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL))
            $errors['email'] = 'Email invalide.';
        if (isset($data['credit_limit']) && $data['credit_limit'] !== '' && (!is_numeric($data['credit_limit']) || (float)$data['credit_limit'] < 0))
            $errors['credit_limit'] = 'La limite de crédit doit être un nombre positif.';
        return $errors;
    }
}
