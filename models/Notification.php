<?php
// models/Notification.php

class Notification {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(int $userId, int $page = 1, int $perPage = 20): array {
        $offset = ($page - 1) * $perPage;
        $stmt = $this->db->prepare("
            SELECT * FROM notifications
            WHERE user_id = ? OR user_id IS NULL
            ORDER BY created_at DESC
            LIMIT $perPage OFFSET $offset
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function countAll(int $userId): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? OR user_id IS NULL");
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    public function countUnread(int $userId): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM notifications WHERE (user_id=? OR user_id IS NULL) AND is_read=0");
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    public function getRecent(int $userId, int $limit = 5): array {
        $stmt = $this->db->prepare("
            SELECT * FROM notifications
            WHERE user_id=? OR user_id IS NULL
            ORDER BY created_at DESC LIMIT $limit
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function markRead(int $id, int $userId): bool {
        $stmt = $this->db->prepare("UPDATE notifications SET is_read=1 WHERE id=? AND (user_id=? OR user_id IS NULL)");
        return $stmt->execute([$id, $userId]);
    }

    public function markAllRead(int $userId): bool {
        $stmt = $this->db->prepare("UPDATE notifications SET is_read=1 WHERE user_id=? OR user_id IS NULL");
        return $stmt->execute([$userId]);
    }

    public function create(string $type, string $title, string $message, ?int $userId = null): int|false {
        $stmt = $this->db->prepare("
            INSERT INTO notifications (type, title, message, user_id, is_read, created_at)
            VALUES (?, ?, ?, ?, 0, NOW())
        ");
        $ok = $stmt->execute([$type, $title, $message, $userId]);
        return $ok ? (int)$this->db->lastInsertId() : false;
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM notifications WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function deleteAll(int $userId): bool {
        $stmt = $this->db->prepare("DELETE FROM notifications WHERE user_id=? OR user_id IS NULL");
        return $stmt->execute([$userId]);
    }

    // Génération automatique d'alertes stock bas
    public function checkAndCreateStockAlerts(): void {
        $stmt = $this->db->query("
            SELECT sl.*, fp.name AS fuel_name
            FROM stock_levels sl JOIN fuel_products fp ON fp.id=sl.fuel_product_id
            WHERE sl.current_qty <= sl.min_qty
        ");
        $alerts = $stmt->fetchAll();
        foreach ($alerts as $a) {
            // Éviter les doublons : vérifier si une notif identique existe aujourd'hui
            $check = $this->db->prepare("
                SELECT COUNT(*) FROM notifications
                WHERE type='stock_alert' AND title LIKE ? AND DATE(created_at)=CURDATE()
            ");
            $check->execute(["%{$a['fuel_name']}%"]);
            if ((int)$check->fetchColumn() === 0) {
                $this->create(
                    'stock_alert',
                    "Stock bas : {$a['fuel_name']}",
                    "Le stock de {$a['fuel_name']} est à " . number_format($a['current_qty'],2) . " L (seuil min : " . number_format($a['min_qty'],2) . " L)."
                );
            }
        }
    }
}