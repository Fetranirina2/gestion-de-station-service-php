<?php
// Fonctions de connexion, déconnexion et vérification des droits.
// Ce fichier gère qui peut voir quelle page dans l'application.

if (!function_exists('isLoggedIn_')):

function isLoggedIn_(): bool {
    return !empty($_SESSION['user_id']) && !empty($_SESSION['user_email']);
}

function requireAuth_(): void {
    if (!isLoggedIn_()) {
        $_SESSION['flash'] = [
            'type'    => 'warning',
            'message' => 'Veuillez vous connecter pour accéder à cette page.',
        ];
        redirect('index.php?page=login');
    }
}

function requireRole_(string $role): void {
    requireAuth_();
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

function hasRole_(string $role): bool {
    $hierarchy = ['admin' => 1, 'manager' => 2, 'employee' => 3];
    $userRole  = $_SESSION['user_role'] ?? 'employee';
    return ($hierarchy[$userRole] ?? 3) <= ($hierarchy[$role] ?? 3);
}

function startSecureSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => false,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    if (empty($_SESSION['_initiated'])) {
        session_regenerate_id(true);
        $_SESSION['_initiated'] = true;
    }

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

function verifyCsrfToken(): bool {
    return !empty($_POST['csrf_token'])
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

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

function setUserSession(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user_id']    = $user['id'];
    $_SESSION['user_name']  = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role']  = $user['role_name'] ?? 'employee';
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

endif;