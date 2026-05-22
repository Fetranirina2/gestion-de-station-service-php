<?php
// Journal d'activité de l'application : enregistre chaque
// action utilisateur (connexion, vente, modification, etc.)
// avec les détails et l'adresse IP, et permet le filtrage.

class Log {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(int $page = 1, int $perPage = 30, array $filters = []): array {
        $where = ['1=1']; $params = [];
        if (!empty($filters['user_id']))  { $where[] = 'l.user_id=?';           $params[] = $filters['user_id']; }
        if (!empty($filters['action']))   { $where[] = 'l.action LIKE ?';        $params[] = '%'.$filters['action'].'%'; }
        if (!empty($filters['date_from'])){ $where[] = 'DATE(l.created_at)>=?';  $params[] = $filters['date_from']; }
        if (!empty($filters['date_to']))  { $where[] = 'DATE(l.created_at)<=?';  $params[] = $filters['date_to']; }

        $w = implode(' AND ', $where);
        $offset = ($page-1)*$perPage;
        $stmt = $this->db->prepare("
            SELECT l.*, u.name AS user_name
            FROM logs l LEFT JOIN users u ON u.id=l.user_id
            WHERE $w ORDER BY l.created_at DESC LIMIT $perPage OFFSET $offset
        ");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countAll(array $filters = []): int {
        $where = ['1=1']; $params = [];
        if (!empty($filters['user_id']))  { $where[] = 'user_id=?';         $params[] = $filters['user_id']; }
        if (!empty($filters['action']))   { $where[] = 'action LIKE ?';      $params[] = '%'.$filters['action'].'%'; }
        if (!empty($filters['date_from'])){ $where[] = 'DATE(created_at)>=?';$params[] = $filters['date_from']; }
        if (!empty($filters['date_to']))  { $where[] = 'DATE(created_at)<=?';$params[] = $filters['date_to']; }
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM logs WHERE ".implode(' AND ',$where));
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function write(string $action, string $details = '', ?int $userId = null, ?string $ip = null): bool {
        $stmt = $this->db->prepare("
            INSERT INTO logs (user_id, action, details, ip_address, created_at)
            VALUES (?, ?, ?, ?, NOW())
        ");
        return $stmt->execute([$userId, $action, $details, $ip ?? $_SERVER['REMOTE_ADDR'] ?? null]);
    }

    public function getDistinctActions(): array {
        $stmt = $this->db->query("SELECT DISTINCT action FROM logs ORDER BY action");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}