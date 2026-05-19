<?php
// ============================================================
// FuelMind AI - Configuration générale
// Fichier : config/config.php
// ============================================================

// --- Informations application ---
define('APP_NAME',    'FuelMind AI');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/projet');
define('APP_ROOT',    dirname(__DIR__)); // Chemin absolu racine du projet

// --- Session ---
define('SESSION_NAME',    'fuelmind_session');
define('SESSION_TIMEOUT', 3600); // 1 heure en secondes

// --- Sécurité ---
define('BCRYPT_COST', 12); // Coût de hashage bcrypt

// --- Pagination ---
define('ITEMS_PER_PAGE', 15);

// --- Stock ---
define('STOCK_LOW_THRESHOLD', 500); // Seuil alerte stock bas (litres)

// --- IA (Groq API) ---
define('AI_API_KEY',   'YOUR_GROQ_API_KEY');
define('AI_API_URL',   'https://api.groq.com/openai/v1/chat/completions');
define('AI_MODEL',     'llama-3.3-70b-versatile');
define('AI_MAX_TOKENS', 2048);
define('AI_TEMPERATURE', 0.7);
define('AI_RETRY_MAX', 2);
define('AI_TIMEOUT', 25);
define('AI_CACHE_TTL', 300); // 5 min de cache pour les réponses fréquentes

// --- Upload ---
define('UPLOAD_DIR',      APP_ROOT . '/assets/uploads/');
define('UPLOAD_MAX_SIZE', 2 * 1024 * 1024); // 2 Mo

// --- Fuseau horaire ---
date_default_timezone_set('Africa/Casablanca'); // Adapter selon votre pays

// --- Démarrage session sécurisée ---
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_TIMEOUT,
        'path'     => '/',
        'secure'   => false,        // Mettre true en production HTTPS
        'httponly' => true,         // Inaccessible en JavaScript
        'samesite' => 'Strict'
    ]);
    session_start();
}

// --- Autoload simple des classes ---
spl_autoload_register(function (string $class): void {
    $paths = [
        APP_ROOT . '/models/',
        APP_ROOT . '/controllers/',
        APP_ROOT . '/services/',
        APP_ROOT . '/includes/',
    ];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// --- Chargement connexion DB ---
require_once APP_ROOT . '/config/database.php';

// --- Helpers globaux ---

/**
 * Nettoie une valeur pour affichage sécurisé (anti-XSS)
 */
function e(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Redirige vers une URL
 */
function redirect(string $url): void {
    header('Location: ' . APP_URL . '/' . ltrim($url, '/'));
    exit;
}

/**
 * Vérifie si l'utilisateur est connecté
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Vérifie le rôle de l'utilisateur connecté
 */
function hasRole(string $role): bool {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

/**
 * Protège une page : redirige si non connecté
 */
function requireAuth(): void {
    if (!isLoggedIn()) {
        redirect('index.php?page=login');
    }
}

/**
 * Formate un montant en devise
 */
function formatMoney(float $amount, string $currency = 'Ar'): string {
    return number_format($amount, 2, ',', ' ') . ' ' . $currency;
}

/**
 * Formate un volume en litres
 */
function formatVolume(float $liters): string {
    return number_format($liters, 2, ',', ' ') . ' L';
}

/**
 * Génère une référence de vente unique
 * Format : VNT-YYYYMMDD-XXXX
 */
function generateSaleRef(): string {
    $pdo  = Database::getInstance();
    $date = date('Ymd');
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM sales WHERE DATE(sold_at) = CURDATE()"
    );
    $stmt->execute();
    $count = (int)$stmt->fetchColumn() + 1;
    return sprintf('VNT-%s-%04d', $date, $count);
}

/**
 * Enregistre une action dans les logs
 */
function logAction(string $action, string $module, string $description = '', $before = null, $after = null): void {
    try {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            INSERT INTO logs (user_id, action, module, description, ip_address, user_agent, data_before, data_after)
            VALUES (:user_id, :action, :module, :description, :ip, :ua, :before, :after)
        ");
        $stmt->execute([
            ':user_id'     => $_SESSION['user_id'] ?? null,
            ':action'      => $action,
            ':module'      => $module,
            ':description' => $description,
            ':ip'          => $_SERVER['REMOTE_ADDR'] ?? null,
            ':ua'          => $_SERVER['HTTP_USER_AGENT'] ?? null,
            ':before'      => $before ? json_encode($before) : null,
            ':after'       => $after  ? json_encode($after)  : null,
        ]);
    } catch (PDOException $e) {
        error_log('[FuelMind] Log error: ' . $e->getMessage());
    }
}
