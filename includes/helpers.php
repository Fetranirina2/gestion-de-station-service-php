<?php
// includes/helpers.php
// Fonctions utilitaires globales du projet FuelMind AI

/**
 * Échappe une valeur pour affichage HTML sécurisé (anti-XSS)
 */
function e(mixed $val): string {
    return htmlspecialchars((string)($val ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Redirige vers une URL et stoppe l'exécution
 */
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

/**
 * Formate un montant en Ar (ariary malgache)
 * Ex: 1250.5 → "1 250,50 Ar"
 */
function formatMoney(float|int|string $amount): string {
    return number_format((float)$amount, 2, ',', ' ') . ' Ar';
}

/**
 * Formate un volume en litres
 * Ex: 500.25 → "500,25 L"
 */
function formatVolume(float|int|string $liters): string {
    return number_format((float)$liters, 2, ',', ' ') . ' L';
}

/**
 * Génère une référence unique de vente
 * Format : VNT-AAAAMMJJ-NNNN
 */
function generateSaleRef(): string {
    $db    = Database::getInstance();
    $today = date('Ymd');
    $stmt  = $db->prepare("
        SELECT COUNT(*) FROM sales WHERE DATE(sale_date) = CURDATE()
    ");
    $stmt->execute();
    $count = (int)$stmt->fetchColumn() + 1;
    return 'VNT-' . $today . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
}

/**
 * Écrit une entrée dans la table logs
 */
function logAction(string $action, string $details = ''): void {
    try {
        $db   = Database::getInstance();
        $stmt = $db->prepare("
            INSERT INTO logs (user_id, action, details, ip_address, created_at)
            VALUES (?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            $_SESSION['user_id'] ?? null,
            $action,
            $details,
            $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    } catch (Exception) {
        // Silencieux — les logs ne doivent jamais casser l'app
    }
}

/**
 * Tronque une chaîne avec ellipsis
 */
function truncate(string $str, int $length = 80): string {
    if (mb_strlen($str) <= $length) return $str;
    return mb_substr($str, 0, $length) . '…';
}

/**
 * Retourne une classe badge selon le statut
 */
function statusBadge(string $status): string {
    return match($status) {
        'active','open','completed' => 'badge-success',
        'maintenance','pending'     => 'badge-warning',
        'inactive','closed'         => 'badge-danger',
        'cancelled'                 => 'badge-danger',
        default                     => 'badge-primary',
    };
}

/**
 * Calcule le nombre de jours entre deux dates
 */
function daysBetween(string $from, string $to): int {
    $d1 = new DateTime($from);
    $d2 = new DateTime($to);
    return (int)$d1->diff($d2)->days;
}

/**
 * Retourne la date d'aujourd'hui en format Y-m-d
 */
function today(): string {
    return date('Y-m-d');
}

/**
 * Retourne le début du mois courant en Y-m-d
 */
function startOfMonth(): string {
    return date('Y-m-01');
}

/**
 * Retourne un tableau de couleurs pour les graphiques
 */
function chartColors(int $count = 5): array {
    $base = ['#4880FF','#00B69B','#8280FF','#FFA756','#EF3826'];
    $out  = [];
    for ($i = 0; $i < $count; $i++) {
        $out[] = $base[$i % count($base)];
    }
    return $out;
}

/**
 * Vérifie si une date est valide (format Y-m-d)
 */
function isValidDate(string $date): bool {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

/**
 * Pagination simple — retourne les paramètres
 */
function paginate(int $total, int $perPage, int $currentPage): array {
    $totalPages = (int)ceil($total / $perPage);
    return [
        'total'       => $total,
        'per_page'    => $perPage,
        'current'     => $currentPage,
        'total_pages' => $totalPages,
        'offset'      => ($currentPage - 1) * $perPage,
        'has_prev'    => $currentPage > 1,
        'has_next'    => $currentPage < $totalPages,
    ];
}