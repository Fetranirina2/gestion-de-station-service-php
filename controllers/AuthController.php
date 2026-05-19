<?php
// ============================================================
// FuelMind AI - Contrôleur Authentification
// Fichier : controllers/AuthController.php
// ============================================================

class AuthController {

    private User $userModel;

    public function __construct() {
        require_once APP_ROOT . '/models/User.php';
        $this->userModel = new User();
        // Générer CSRF si absent
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    // -------------------------------------------------------
    // Page + traitement Login
    // -------------------------------------------------------
    public function login(): void {
        $error   = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Vérification CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                $error = 'Requête invalide. Veuillez réessayer.';
            } else {
                $email    = trim($_POST['email']    ?? '');
                $password = trim($_POST['password'] ?? '');

                // Validation basique
                if (empty($email) || empty($password)) {
                    $error = 'Veuillez remplir tous les champs.';
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $error = 'Adresse email invalide.';
                } else {
                    // Recherche utilisateur
                    $user = $this->userModel->findByEmail($email);

                    if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
                        $error = 'Email ou mot de passe incorrect.';
                        logAction('login_failed', 'auth', "Tentative échouée pour : $email");
                    } else {
                        // Connexion réussie
                        $this->userModel->createSession($user);
                        $this->userModel->updateLastLogin($user['id']);
                        logAction('login', 'auth', "Connexion réussie : {$user['email']}");
                        redirect('index.php?page=dashboard');
                    }
                }
            }
        }

        // Affichage vue login
        require_once APP_ROOT . '/views/pages/login.php';
    }

    // -------------------------------------------------------
    // Déconnexion
    // -------------------------------------------------------
    public function logout(): void {
        if (isLoggedIn()) {
            logAction('logout', 'auth', "Déconnexion : {$_SESSION['user_email']}");
        }
        $this->userModel->destroySession();
        redirect('index.php?page=login');
    }

    // -------------------------------------------------------
    // Profil utilisateur
    // -------------------------------------------------------
    public function profile(): void {
        requireAuth();

        $errorsInfo = [];
        $errorsPass = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = trim($_GET['action'] ?? '');

            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                $error = 'Requête invalide.';
            } elseif ($action === 'update_info') {
                $name  = trim($_POST['name']  ?? '');
                $email = trim($_POST['email'] ?? '');

                if (empty($name) || empty($email)) {
                    $errorsInfo[] = 'Tous les champs sont obligatoires.';
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errorsInfo[] = 'Email invalide.';
                } else {
                    $existing = $this->userModel->findByEmail($email);
                    if ($existing && $existing['id'] !== $_SESSION['user_id']) {
                        $errorsInfo[] = 'Cet email est déjà utilisé.';
                    } else {
                        $this->userModel->update($_SESSION['user_id'], $name, $email);
                        $_SESSION['user_name']  = $name;
                        $_SESSION['user_email'] = $email;
                        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Profil mis à jour.'];
                        redirect('index.php?page=profile');
                    }
                }
            } elseif ($action === 'change_password') {
                $current     = $_POST['current_password'] ?? '';
                $new         = $_POST['new_password']     ?? '';
                $confirm     = $_POST['confirm_password']  ?? '';
                $user        = $this->userModel->findById($_SESSION['user_id']);

                if (empty($current) || empty($new) || empty($confirm)) {
                    $errorsPass[] = 'Tous les champs sont obligatoires.';
                } elseif (!$this->userModel->verifyPassword($current, $user['password'])) {
                    $errorsPass[] = 'Mot de passe actuel incorrect.';
                } elseif (strlen($new) < 8) {
                    $errorsPass[] = 'Le nouveau mot de passe doit faire au moins 8 caractères.';
                } elseif ($new !== $confirm) {
                    $errorsPass[] = 'Les nouveaux mots de passe ne correspondent pas.';
                } else {
                    $this->userModel->changePassword($_SESSION['user_id'], $new);
                    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Mot de passe modifié.'];
                    redirect('index.php?page=profile');
                }
            }
        }

        $user = $this->userModel->findById($_SESSION['user_id']);
        $pageTitle = 'Mon profil';
        require_once APP_ROOT . '/views/layout/header.php';
        require_once APP_ROOT . '/views/layout/sidebar.php';
        echo '<div class="main-content">';
        require_once APP_ROOT . '/views/layout/navbar.php';
        require_once APP_ROOT . '/views/pages/profile.php';
        require_once APP_ROOT . '/views/layout/footer.php';
        echo '</div>';
    }
}