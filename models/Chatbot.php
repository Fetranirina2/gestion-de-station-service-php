<?php
class Chatbot {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    public function saveMessage(int $userId, string $sessionId, string $role, string $message, ?array $context = null): int {
        $stmt = $this->pdo->prepare("INSERT INTO chatbot_conversations (user_id, session_id, role, message, context) VALUES (:uid, :sid, :role, :msg, :ctx)");
        $stmt->execute([
            ':uid' => $userId,
            ':sid' => $sessionId,
            ':role' => $role,
            ':msg' => $message,
            ':ctx' => $context ? json_encode($context) : null,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function getHistory(string $sessionId, int $limit = 50): array {
        $stmt = $this->pdo->prepare("SELECT * FROM chatbot_conversations WHERE session_id = :sid ORDER BY created_at ASC LIMIT :lim");
        $stmt->bindValue(':sid', $sessionId);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function clearHistory(string $sessionId): void {
        $stmt = $this->pdo->prepare("DELETE FROM chatbot_conversations WHERE session_id = :sid");
        $stmt->execute([':sid' => $sessionId]);
    }

    public function getSalesSummary(string $from, string $to): array {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total_sales, COALESCE(SUM(total_amount),0) as total_revenue, COALESCE(SUM(volume_liters),0) as total_volume, COALESCE(AVG(total_amount),0) as avg_ticket FROM sales WHERE DATE(sold_at) BETWEEN :from AND :to AND status='completed'");
        $stmt->execute([':from' => $from, ':to' => $to]);
        return $stmt->fetch() ?: [];
    }

    public function getStockStatus(): array {
        return $this->pdo->query("SELECT fp.name, fp.code, sl.current_stock, sl.min_threshold, sl.max_capacity FROM stock_levels sl JOIN fuel_products fp ON fp.id = sl.fuel_product_id ORDER BY fp.name")->fetchAll();
    }

    public function getActivePumps(): int {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM pumps WHERE status='active'")->fetchColumn();
    }

    public function getPumpsDetail(): array {
        return $this->pdo->query("SELECT p.id, p.label, p.status, fp.name as fuel_name FROM pumps p LEFT JOIN fuel_products fp ON fp.id = p.fuel_product_id ORDER BY p.label")->fetchAll();
    }

    public function getTotalClients(): int {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM clients WHERE is_active=1")->fetchColumn();
    }

    public function getTotalSuppliers(): int {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM suppliers WHERE is_active=1")->fetchColumn();
    }

    public function getMonthlyRevenue(): array {
        return $this->pdo->query("SELECT DATE_FORMAT(sold_at, '%Y-%m') as month, SUM(total_amount) as revenue FROM sales WHERE sold_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) AND status='completed' GROUP BY month ORDER BY month")->fetchAll();
    }

    public function getTopProducts(): array {
        return $this->pdo->query("SELECT fp.name, SUM(s.volume_liters) as total_volume, SUM(s.total_amount) as total_revenue FROM sales s JOIN fuel_products fp ON fp.id = s.fuel_product_id WHERE s.status='completed' AND s.sold_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) GROUP BY fp.id, fp.name ORDER BY total_revenue DESC LIMIT 5")->fetchAll();
    }

    /**
     * Détecte les anomalies simples
     */
    public function getAnomalies(): array {
        $anomalies = [];
        try {
            // Stock critique
            $low = $this->pdo->query("SELECT fp.name, sl.current_stock, sl.min_threshold FROM stock_levels sl JOIN fuel_products fp ON fp.id = sl.fuel_product_id WHERE sl.current_stock <= sl.min_threshold")->fetchAll();
            foreach ($low as $r) {
                $anomalies[] = "🔴 Stock critique : {$r['name']} — " . number_format((float)$r['current_stock'], 1, ',', ' ') . " L (seuil : " . number_format((float)$r['min_threshold'], 1, ',', ' ') . " L)";
            }
        } catch (\Exception $e) {}

        try {
            // Aucune vente aujourd'hui
            $today = (int)$this->pdo->query("SELECT COUNT(*) FROM sales WHERE DATE(sold_at) = CURDATE()")->fetchColumn();
            if ($today === 0) {
                $anomalies[] = "⚠️ Aucune vente enregistrée aujourd'hui.";
            }
        } catch (\Exception $e) {}

        try {
            // Caisses ouvertes depuis +24h
            $openLong = $this->pdo->query("SELECT COUNT(*) FROM cash_registers WHERE status='open' AND opened_at < DATE_SUB(NOW(), INTERVAL 24 HOUR)")->fetchColumn();
            if ((int)$openLong > 0) {
                $anomalies[] = "⏰ Caisses ouvertes depuis +24h — pensez à clôturer.";
            }
        } catch (\Exception $e) {}

        try {
            // Pompes en maintenance
            $maintenance = (int)$this->pdo->query("SELECT COUNT(*) FROM pumps WHERE status='maintenance'")->fetchColumn();
            if ($maintenance > 0) {
                $anomalies[] = "🔧 {$maintenance} pompe(s) en maintenance.";
            }
        } catch (\Exception $e) {}

        return $anomalies;
    }

    /**
     * Retourne un résumé rapide des stats du jour
     */
    public function getQuickStats(): array {
        $stats = [];
        try {
            $r = $this->pdo->query("SELECT COUNT(*) as cnt, COALESCE(SUM(total_amount),0) as rev, COALESCE(SUM(volume_liters),0) as vol FROM sales WHERE DATE(sold_at) = CURDATE() AND status='completed'")->fetch();
            $stats['today_sales'] = (int)$r['cnt'];
            $stats['today_revenue'] = (float)$r['rev'];
            $stats['today_volume'] = (float)$r['vol'];
        } catch (\Exception $e) {}

        try {
            $stats['active_pumps'] = (int)$this->pdo->query("SELECT COUNT(*) FROM pumps WHERE status='active'")->fetchColumn();
        } catch (\Exception $e) {}

        try {
            $stats['open_registers'] = (int)$this->pdo->query("SELECT COUNT(*) FROM cash_registers WHERE status='open'")->fetchColumn();
        } catch (\Exception $e) {}

        try {
            $stats['unread_notifications'] = (int)$this->pdo->query("SELECT COUNT(*) FROM notifications WHERE is_read=0")->fetchColumn();
        } catch (\Exception $e) {}

        return $stats;
    }
}
