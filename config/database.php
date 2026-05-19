<?php
// ============================================================
// FuelMind AI - Connexion base de données (PDO)
// Fichier : config/database.php
// ============================================================

// --- Paramètres de connexion ---
define('DB_HOST',    'localhost');
define('DB_NAME',    'fuelmind_db');
define('DB_USER',    'root');       // Utilisateur XAMPP par défaut
define('DB_PASS',    '');           // Mot de passe XAMPP par défaut (vide)
define('DB_CHARSET', 'utf8mb4');

/**
 * Classe Database - Singleton PDO
 * Usage : $pdo = Database::getInstance();
 */
class Database {

    private static ?PDO $instance = null;

    // Empêche l'instanciation directe
    private function __construct() {}
    private function __clone() {}

    /**
     * Retourne l'instance PDO unique (Singleton)
     */
    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST, DB_NAME, DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // Exceptions sur erreur
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // Résultats en tableau associatif
                PDO::ATTR_EMULATE_PREPARES   => false,                    // Requêtes préparées natives
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"       // Encodage UTF-8
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // En production : logger l'erreur sans l'afficher
                error_log('[FuelMind] Erreur DB : ' . $e->getMessage());
                die(json_encode([
                    'success' => false,
                    'message' => 'Connexion base de données impossible. Vérifiez que MySQL est démarré.'
                ]));
            }
        }

        return self::$instance;
    }
}