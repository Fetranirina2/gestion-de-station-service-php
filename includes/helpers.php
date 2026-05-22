<?php
// Petites fonctions pratiques utilisées un peu partout dans le code :
// formater les montants, sécuriser l'affichage, gérer les dates, etc.

function e(mixed $val): string {
    return htmlspecialchars((string)($val ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

function formatMoney(float|int|string $amount): string {
    return number_format((float)$amount, 2, ',', ' ') . ' Ar';
}

function formatVolume(float|int|string $liters): string {
    return number_format((float)$liters, 2, ',', ' ') . ' L';
}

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
    }
}

function truncate(string $str, int $length = 80): string {
    if (mb_strlen($str) <= $length) return $str;
    return mb_substr($str, 0, $length) . '…';
}

function statusBadge(string $status): string {
    return match($status) {
        'active','open','completed' => 'badge-success',
        'maintenance','pending'     => 'badge-warning',
        'inactive','closed'         => 'badge-danger',
        'cancelled'                 => 'badge-danger',
        default                     => 'badge-primary',
    };
}

function daysBetween(string $from, string $to): int {
    $d1 = new DateTime($from);
    $d2 = new DateTime($to);
    return (int)$d1->diff($d2)->days;
}

function today(): string {
    return date('Y-m-d');
}

function startOfMonth(): string {
    return date('Y-m-01');
}

function chartColors(int $count = 5): array {
    $base = ['#4880FF','#00B69B','#8280FF','#FFA756','#EF3826'];
    $out  = [];
    for ($i = 0; $i < $count; $i++) {
        $out[] = $base[$i % count($base)];
    }
    return $out;
}

function isValidDate(string $date): bool {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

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