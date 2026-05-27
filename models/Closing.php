<?php

class Closing {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getTodayStats(): array {
        $stmt = $this->db->query("
            SELECT
                COUNT(*) AS count,
                COALESCE(SUM(total_amount),0) AS revenue,
                COALESCE(SUM(volume_liters),0) AS volume,
                COALESCE(SUM(CASE WHEN payment_method='cash' THEN total_amount ELSE 0 END),0) AS cash_total,
                COALESCE(SUM(CASE WHEN payment_method='card' THEN total_amount ELSE 0 END),0) AS card_total,
                COALESCE(SUM(CASE WHEN payment_method='transfer' THEN total_amount ELSE 0 END),0) AS transfer_total,
                COALESCE(SUM(CASE WHEN payment_method='credit' THEN total_amount ELSE 0 END),0) AS credit_total
            FROM sales
            WHERE DATE(sold_at) = CURDATE() AND status='completed'
        ");
        return $stmt->fetch() ?: [];
    }

    public function isTodayClosed(): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM daily_closings WHERE closing_date = CURDATE()");
        $stmt->execute();
        return (int)$stmt->fetchColumn() > 0;
    }

    public function getTodayClosing(): array|false {
        $stmt = $this->db->prepare("SELECT * FROM daily_closings WHERE closing_date = CURDATE()");
        $stmt->execute();
        return $stmt->fetch();
    }

    public function close(array $data): bool {
        try {
            $this->db->beginTransaction();

            if ($this->isTodayClosed()) {
                $this->db->rollBack();
                return false;
            }

            $stmt = $this->db->prepare("
                INSERT INTO daily_closings
                    (closing_date, total_sales, total_revenue, total_volume,
                     cash_amount, card_amount, transfer_amount, credit_amount,
                     cash_counted, cash_difference, notes, closed_by)
                VALUES (CURDATE(), :total_sales, :total_revenue, :total_volume,
                        :cash_amount, :card_amount, :transfer_amount, :credit_amount,
                        :cash_counted, :cash_difference, :notes, :closed_by)
            ");

            $cashExpected = (float)($data['cash_amount'] ?? 0);
            $cashCounted  = (float)($data['cash_counted'] ?? 0);

            $stmt->execute([
                ':total_sales'     => (int)$data['total_sales'],
                ':total_revenue'   => (float)$data['total_revenue'],
                ':total_volume'    => (float)$data['total_volume'],
                ':cash_amount'     => $cashExpected,
                ':card_amount'     => (float)($data['card_amount'] ?? 0),
                ':transfer_amount' => (float)($data['transfer_amount'] ?? 0),
                ':credit_amount'   => (float)($data['credit_amount'] ?? 0),
                ':cash_counted'    => $cashCounted,
                ':cash_difference' => $cashCounted - $cashExpected,
                ':notes'           => trim($data['notes'] ?? ''),
                ':closed_by'       => (int)$data['closed_by'],
            ]);

            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log('[Closing] close() error: ' . $e->getMessage());
            return false;
        }
    }

    public function getLatest(int $limit = 10): array {
        $stmt = $this->db->prepare("
            SELECT dc.*, u.name AS user_name
            FROM daily_closings dc
            LEFT JOIN users u ON u.id = dc.closed_by
            ORDER BY dc.closing_date DESC
            LIMIT ?
        ");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function reopen(): bool {
        try {
            $stmt = $this->db->prepare("DELETE FROM daily_closings WHERE closing_date = CURDATE()");
            $stmt->execute();
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log('[Closing] reopen() error: ' . $e->getMessage());
            return false;
        }
    }

    public function ensureColumns(): void {
        $stmt = $this->db->query("SHOW COLUMNS FROM daily_closings LIKE 'cash_counted'");
        if ($stmt->rowCount() === 0) {
            $this->db->exec("ALTER TABLE daily_closings
                ADD COLUMN cash_counted    DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER credit_amount,
                ADD COLUMN cash_difference DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER cash_counted");
        }
    }
}
