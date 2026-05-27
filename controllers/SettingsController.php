<?php

class SettingsController {

    public function index(): void {
        requireRole('admin');

        $this->ensureTable();

        $action = trim($_GET['action'] ?? '');
        if ($action === 'save') { $this->save(); return; }

        $settings = $this->getAll();
        $pageTitle = 'Configuration';
        require_once APP_ROOT . '/views/layout/header.php';
        require_once APP_ROOT . '/views/layout/sidebar.php';
        echo '<div class="main-content">';
        require_once APP_ROOT . '/views/layout/navbar.php';
        require_once APP_ROOT . '/views/pages/settings.php';
        require_once APP_ROOT . '/views/layout/footer.php';
        echo '</div>';
    }

    private function save(): void {
        requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=settings');
        }
        if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Token de sécurité invalide.'];
            redirect('index.php?page=settings');
        }

        $allowed = [
            'station_name', 'station_address', 'station_phone', 'station_email',
            'currency', 'ticket_name',
        ];

        $defaults = [
            'station_name' => '', 'station_address' => '', 'station_phone' => '',
            'station_email' => '', 'currency' => 'Ar', 'ticket_name' => '',
        ];

        $pdo = Database::getInstance();

        foreach ($allowed as $key) {
            $val = trim($_POST[$key] ?? $defaults[$key]);

            if ($key === 'station_email' && $val !== '' && !filter_var($val, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Adresse email invalide.'];
                redirect('index.php?page=settings');
            }
            if ($key === 'currency' && !in_array($val, ['Ar', 'EUR', 'USD'], true)) {
                $val = 'Ar';
            }

            $stmt = $pdo->prepare("INSERT INTO settings (key_name, value) VALUES (:k, :v) ON DUPLICATE KEY UPDATE value = :v2");
            $stmt->execute([':k' => $key, ':v' => $val, ':v2' => $val]);
        }

        unset($_SESSION['_settings_cache']);
        logAction('settings_update', 'Configuration', 'Paramètres mis à jour');
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Paramètres enregistrés.'];
        redirect('index.php?page=settings');
    }

    private function ensureTable(): void {
        $pdo = Database::getInstance();
        try {
            $pdo->query("SELECT 1 FROM settings LIMIT 1");
        } catch (PDOException $e) {
            $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
                key_name VARCHAR(100) PRIMARY KEY,
                value TEXT,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )");
            $pdo->exec("INSERT IGNORE INTO settings (key_name, value) VALUES
                ('station_name',        'Ma Station'),
                ('station_address',     ''),
                ('station_phone',       ''),
                ('station_email',       ''),
                ('currency',            'Ar'),

                ('ticket_name',         'FuelMind AI')
            ");
        }
    }

    private function getAll(): array {
        $pdo = Database::getInstance();
        $stmt = $pdo->query("SELECT key_name, value FROM settings");
        $rows = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        return $rows;
    }
}
