<?php
// Représente un utilisateur de l'application. Permet de chercher,
// connecter, modifier le profil, changer le mot de passe, gérer
// les sessions et les avatars.

class User {

    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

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

    public function updateLastLogin(int $id): void {
        $stmt = $this->pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    public function verifyPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    public function createSession(array $user): void {
        session_regenerate_id(true);
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role']  = $user['role_name'];
        $_SESSION['user_label'] = $user['role_label'];
        $_SESSION['user_avatar']= $user['avatar'] ?? null;
        $_SESSION['logged_at']  = time();
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    public function destroySession(): void {
        $_SESSION = [];
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        session_destroy();
    }

    public function update(int $id, string $name, string $email): bool {
        $existing = $this->findByEmail($email);
        if ($existing && $existing['id'] !== $id) {
            return false;
        }
        $stmt = $this->pdo->prepare("UPDATE users SET name = :name, email = :email WHERE id = :id");
        return $stmt->execute([':name' => $name, ':email' => $email, ':id' => $id]);
    }

    public function changePassword(int $id, string $newPassword): bool {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("UPDATE users SET password = :password WHERE id = :id");
        return $stmt->execute([':password' => $hash, ':id' => $id]);
    }

    public function updateAvatar(int $id, ?string $avatar): bool {
        $stmt = $this->pdo->prepare("UPDATE users SET avatar = :avatar WHERE id = :id");
        return $stmt->execute([':avatar' => $avatar, ':id' => $id]);
    }

    public function getAll(): array {
        $stmt = $this->pdo->query("
            SELECT u.*, r.name as role_name, r.label as role_label
            FROM users u JOIN roles r ON u.role_id = r.id
            ORDER BY u.created_at DESC
        ");
        return $stmt->fetchAll();
    }
}