<?php
// ============================================================
// FuelMind AI - Modèle Utilisateur
// Fichier : models/User.php
// ============================================================

class User {

    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    // Trouver un utilisateur par email
    public function findByEmail(string $email): array|false {
        $stmt = $this->pdo->prepare("
            SELECT u.*, r.name as role_name, r.label as role_label
            FROM users u
            JOIN roles r ON u.role_id = r.id
            WHERE u.email = :email AND u.is_active = 1
            LIMIT 1
        ");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    // Trouver par ID
    public function findById(int $id): array|false {
        $stmt = $this->pdo->prepare("
            SELECT u.*, r.name as role_name, r.label as role_label
            FROM users u
            JOIN roles r ON u.role_id = r.id
            WHERE u.id = :id LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Mettre à jour la dernière connexion
    public function updateLastLogin(int $id): void {
        $stmt = $this->pdo->prepare("
            UPDATE users SET last_login = NOW() WHERE id = :id
        ");
        $stmt->execute([':id' => $id]);
    }

    // Vérifier mot de passe
    public function verifyPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    // Créer la session utilisateur
    public function createSession(array $user): void {
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role']  = $user['role_name'];
        $_SESSION['user_label'] = $user['role_label'];
        $_SESSION['user_avatar']= $user['avatar'] ?? null;
        $_SESSION['logged_at']  = time();
        // Token CSRF
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    // Détruire la session
    public function destroySession(): void {
        $_SESSION = [];
        session_destroy();
    }

    // Mettre à jour les infos personnelles
    public function update(int $id, string $name, string $email): bool {
        $stmt = $this->pdo->prepare("UPDATE users SET name = :name, email = :email WHERE id = :id");
        return $stmt->execute([':name' => $name, ':email' => $email, ':id' => $id]);
    }

    // Changer le mot de passe
    public function changePassword(int $id, string $newPassword): bool {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("UPDATE users SET password = :password WHERE id = :id");
        return $stmt->execute([':password' => $hash, ':id' => $id]);
    }

    // Tous les utilisateurs
    public function getAll(): array {
        $stmt = $this->pdo->query("
            SELECT u.*, r.label as role_label
            FROM users u JOIN roles r ON u.role_id = r.id
            ORDER BY u.created_at DESC
        ");
        return $stmt->fetchAll();
    }
}