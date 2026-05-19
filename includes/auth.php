<?php
// includes/auth.php
// Fonctions d'authentification et gestion de session

/**
 * Vérifie si l'utilisateur est connecté
 */
function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']) && !empty($_SESSION['user_email']);
}

/**
 * Redirige vers login si non authentifié
 */
function requireAuth(): void {
    if (!isLoggedIn()) {
        $_SESSION['flash'] = [
            'type'    => 'warning',
            'message' => 'Veuillez vous connecter pour accéder à cette page.',
        ];
        redirect('index.php?page=login');
    }
}

/**
 * Vérifie un rôle minimum
 * Hiérarchie : admin (1) > manager (2) > employee (3)
 */
function requireRole(string $role): void {
    requireAuth();
    $hierarchy = ['admin' => 1, 'manager' => 2, 'employee' => 3];
    $userRole  = $_SESSION['user_role'] ?? 'employee';
    $required  = $hierarchy[$role]     ?? 3;
    $current   = $hierarchy[$userRole] ?? 3;

    if ($current > $required) {
        $_SESSION['flash'] = [
            'type'    => 'danger',
            'message' => 'Accès refusé. Droits insuffisants.',
        ];
        redirect('index.php?page=dashboard');
    }
}

/**
 * Vérifie si l'utilisateur a un rôle donné (sans redirection)
 */
function hasRole(string $role): bool {
    $hierarchy = ['admin' => 1, 'manager' => 2, 'employee' => 3];
    $userRole  = $_SESSION['user_role'] ?? 'employee';
    return ($hierarchy[$userRole] ?? 3) <= ($hierarchy[$role] ?? 3);
}

/**
 * Démarre la session sécurisée (appelé dans index.php)
 */
function startSecureSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => false, // true en production HTTPS
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    // Régénérer l'ID de session si pas encore fait
    if (empty($_SESSION['_initiated'])) {
        session_regenerate_id(true);
        $_SESSION['_initiated'] = true;
    }

    // Générer le token CSRF si absent
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

/**
 * Vérifie le token CSRF d'une requête POST
 */
function verifyCsrfToken(): bool {
    return !empty($_POST['csrf_token'])
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

/**
 * Déconnecte l'utilisateur proprement
 */
function logoutUser(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

/**
 * Stocke les infos utilisateur dans la session après login
 */
function setUserSession(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user_id']    = $user['id'];
    $_SESSION['user_name']  = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role']  = $user['role_name'] ?? 'employee';
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}