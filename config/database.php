<?php
// Ce fichier établit la connexion à la base de données MySQL.
// La classe Database suit le modèle Singleton : une seule connexion
// est créée et réutilisée partout dans l'application.

define('DB_HOST',    'localhost');
define('DB_NAME',    'fuelmind_db');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

class Database {

    private static ?PDO $instance = null;

    private function __construct() {}
    private function __clone() {}

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST, DB_NAME, DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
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