<?php
// Ce fichier contient tous les réglages généraux de l'application :
// le nom, la base de données, la session, la sécurité, l'IA et les
// fonctions utiles utilisées partout dans le code.

define('APP_NAME',    'FuelMind AI');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/projet');
define('APP_ROOT',    dirname(__DIR__));

define('SESSION_NAME',    'fuelmind_session');
define('SESSION_TIMEOUT', 3600);

define('BCRYPT_COST', 12);

define('ITEMS_PER_PAGE', 15);

define('STOCK_LOW_THRESHOLD', 500);

define('AI_API_KEY',   getenv('GROQ_API_KEY') ?: die('Clé API Groq manquante. Définissez GROQ_API_KEY dans .htaccess ou les variables d\'environnement.'));
define('AI_API_URL',   'https://api.groq.com/openai/v1/chat/completions');
define('AI_MODEL',     'llama-3.3-70b-versatile');
define('AI_MAX_TOKENS', 2048);
define('AI_TEMPERATURE', 0.7);
define('AI_RETRY_MAX', 2);
define('AI_TIMEOUT', 25);
define('AI_CACHE_TTL', 300);

define('UPLOAD_DIR',      APP_ROOT . '/assets/uploads/');
define('UPLOAD_MAX_SIZE', 2 * 1024 * 1024);

date_default_timezone_set('Africa/Casablanca');

if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_TIMEOUT,
        'path'     => '/',
        'secure'   => false,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();

    if (!empty($_SESSION['_last_activity']) && (time() - $_SESSION['_last_activity']) > SESSION_TIMEOUT) {
        $_SESSION = [];
        session_destroy();
        redirect('index.php?page=login');
    }
    $_SESSION['_last_activity'] = time();
}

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

require_once APP_ROOT . '/config/database.php';

function e(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function redirect(string $url): void {
    header('Location: ' . APP_URL . '/' . ltrim($url, '/'));
    exit;
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function hasRole(string $role): bool {
    $hierarchy = ['admin' => 1, 'manager' => 2, 'employee' => 3, 'cashier' => 3];
    $userRole  = $_SESSION['user_role'] ?? 'employee';
    return ($hierarchy[$userRole] ?? 3) <= ($hierarchy[$role] ?? 3);
}

function requireAuth(): void {
    if (!isLoggedIn()) {
        redirect('index.php?page=login');
    }
}

function requireRole(string $role): void {
    requireAuth();
    if (!hasRole($role)) {
        $_SESSION['flash'] = [
            'type'    => 'danger',
            'message' => 'Accès refusé. Droits insuffisants.',
        ];
        redirect('index.php?page=dashboard');
    }
}

function formatMoney(float $amount, string $currency = 'Ar'): string {
    return number_format($amount, 2, ',', ' ') . ' ' . $currency;
}

function formatVolume(float $liters): string {
    return number_format($liters, 2, ',', ' ') . ' L';
}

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

function validateDate(string $date, string $format = 'Y-m-d'): bool {
    $d = \DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

function handleAvatarUpload(): ?string {
    if (!empty($_FILES['avatar_upload']) && $_FILES['avatar_upload']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['avatar_upload'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($ext, $allowed)) return null;
        if ($file['size'] > UPLOAD_MAX_SIZE) return null;
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        $allowedMime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($mime, $allowedMime, true)) return null;
        $avatarDir = APP_ROOT . '/assets/uploads/avatars/';
        if (!is_dir($avatarDir)) mkdir($avatarDir, 0775, true);
        $filename = 'avatar_' . bin2hex(random_bytes(8)) . '.' . $ext;
        move_uploaded_file($file['tmp_name'], $avatarDir . $filename);
        return 'assets/uploads/avatars/' . $filename;
    }
    if (!empty($_POST['avatar_preset'])) {
        $preset = $_POST['avatar_preset'];
        $allowedPresets = [];
        for ($i = 1; $i <= 8; $i++) $allowedPresets[] = 'assets/images/avatars/avatar-' . $i . '.svg';
        if (in_array($preset, $allowedPresets)) return $preset;
    }
    return null;
}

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

function __(string $key, array $params = []): string {
    static $strings = null;
    if ($strings === null) {
        $locale = $_SESSION['lang'] ?? 'fr';
        $file = APP_ROOT . "/lang/{$locale}.php";
        $strings = file_exists($file) ? require $file : [];
    }
    $str = $strings[$key] ?? $key;
    if (!empty($params)) {
        foreach ($params as $k => $v) {
            $str = str_replace(":{$k}", $v, $str);
        }
    }
    return $str;
}
