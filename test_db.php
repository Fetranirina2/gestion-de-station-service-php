<?php
require_once __DIR__ . '/config/database.php';
try {
    $db = Database::getInstance();
    echo "Connexion OK\n";
    $stmt = $db->query("SELECT COUNT(*) as cnt FROM users");
    $row = $stmt->fetch();
    echo "Utilisateurs dans la DB: " . $row['cnt'] . "\n";

    $stmt = $db->query("SELECT COUNT(*) as cnt FROM roles");
    $row = $stmt->fetch();
    echo "Rôles dans la DB: " . $row['cnt'] . "\n";
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}
