<?php
// Gère la connexion, l'inscription, la déconnexion et le profil
// des utilisateurs. Vérifie aussi les mots de passe et protège
// contre les tentatives de connexion répétées.

class AuthController {

    private User $userModel;

    public function __construct() {
        require_once APP_ROOT . '/models/User.php';
        $this->userModel = new User();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    public function login(): void {
        $error   = '';
        $success = '';

        if (isset($_SESSION['success_flash'])) {
            $success = $_SESSION['success_flash'];
            unset($_SESSION['success_flash']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rateKey = 'login_attempts';
            $attempts = $_SESSION[$rateKey]['count'] ?? 0;
            $blockUntil = $_SESSION[$rateKey]['block_until'] ?? 0;

            if ($blockUntil > time()) {
                $remaining = ceil(($blockUntil - time()) / 60);
                $error = "Trop de tentatives. Réessayez dans $remaining min.";
            } elseif ($attempts >= 5) {
                $_SESSION[$rateKey]['block_until'] = time() + 900;
                $error = 'Trop de tentatives. Compte bloqué 15 min.';
            } elseif (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                $error = 'Requête invalide. Veuillez réessayer.';
            } else {
                $email    = trim($_POST['email']    ?? '');
                $password = trim($_POST['password'] ?? '');

                if (empty($email) || empty($password)) {
                    $error = 'Veuillez remplir tous les champs.';
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $error = 'Adresse email invalide.';
                } else {
                    $user = $this->userModel->findByEmail($email);

                    if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
                        $_SESSION[$rateKey]['count'] = ($_SESSION[$rateKey]['count'] ?? 0) + 1;
                        $error = 'Email ou mot de passe incorrect.';
                        logAction('login_failed', 'auth', "Tentative échouée pour : $email");
                    } else {
                        unset($_SESSION[$rateKey]);
                        $this->userModel->createSession($user);
                        $this->userModel->updateLastLogin($user['id']);
                        logAction('login', 'auth', "Connexion réussie : {$user['email']}");
                        redirect('index.php?page=dashboard');
                    }
                }
            }
        }

        require_once APP_ROOT . '/views/pages/login.php';
    }

    public function register(): void {
        if (isLoggedIn()) {
            redirect('index.php?page=dashboard');
        }

        $error = '';
        $success = '';
        
        $action = $_GET['action'] ?? '';

        if ($action === 'cancel') {
            unset($_SESSION['admin_register_verified']);
            redirect('index.php?page=login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                $error = 'Requête invalide. Veuillez réessayer.';
            } else {
                $formAction = $_POST['action'] ?? '';

                if ($formAction === 'verify_admin') {
                    $adminPassword = trim($_POST['admin_password'] ?? '');

                    if (empty($adminPassword)) {
                        $error = 'Veuillez saisir le mot de passe administrateur.';
                    } else {
                        $admin = $this->userModel->findByEmail('admin@fuelmind.local');

                        if (!$admin || !$this->userModel->verifyPassword($adminPassword, $admin['password'])) {
                            $error = 'Mot de passe administrateur incorrect.';
                            logAction('admin_verification_failed', 'auth', "Échec vérification admin pour inscription");
                        } else {
                            $_SESSION['admin_register_verified'] = true;
                            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                            redirect('index.php?page=register');
                        }
                    }
                } elseif ($formAction === 'register_user') {
                    if (empty($_SESSION['admin_register_verified'])) {
                        redirect('index.php?page=register');
                    }

                    $name     = trim($_POST['name'] ?? '');
                    $email    = trim($_POST['email'] ?? '');
                    $phone    = trim($_POST['phone'] ?? '');
                    $password = $_POST['password'] ?? '';
                    $roleId   = (int)($_POST['role_id'] ?? 3);

                    if (empty($name) || empty($email) || empty($password)) {
                        $error = 'Veuillez remplir tous les champs obligatoires.';
                    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $error = 'Adresse email invalide.';
                    } elseif (strlen($password) < 6) {
                        $error = 'Le mot de passe doit faire au moins 6 caractères.';
                    } else {
                        if ($this->userModel->findByEmail($email)) {
                            $error = 'Cette adresse email est déjà utilisée.';
                        } else {
                            $db = Database::getInstance();
                            $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
                            $avatar = handleAvatarUpload();

                            $stmt = $db->prepare("
                                INSERT INTO users (name, email, phone, password, role_id, is_active, avatar, created_at)
                                VALUES (:name, :email, :phone, :password, :role_id, 1, :avatar, NOW())
                            ");

                            $successInsert = $stmt->execute([
                                ':name'     => $name,
                                ':email'    => $email,
                                ':phone'    => $phone ? $phone : null,
                                ':password' => $hash,
                                ':role_id'  => $roleId,
                                ':avatar'   => $avatar
                            ]);

                            if ($successInsert) {
                                logAction('user_registered', 'auth', "Nouvel opérateur créé après validation admin : $email");
                                unset($_SESSION['admin_register_verified']);

                                $_SESSION['success_flash'] = "Compte opérateur créé avec succès !";
                                redirect('index.php?page=login');
                            } else {
                                $error = 'Une erreur est survenue lors de la création du compte.';
                            }
                        }
                    }
                }
            }
        }

        if (!empty($_SESSION['admin_register_verified'])) {
            require_once APP_ROOT . '/views/pages/register.php';
        } else {
            require_once APP_ROOT . '/views/pages/register_verify.php';
        }
    }

    public function logout(): void {
        if (isLoggedIn()) {
            logAction('logout', 'auth', "Déconnexion : {$_SESSION['user_email']}");
        }
        $this->userModel->destroySession();
        redirect('index.php?page=login');
    }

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
            } elseif ($action === 'update_avatar') {
                $avatar = handleAvatarUpload();
                if ($avatar !== null) {
                    $this->userModel->updateAvatar($_SESSION['user_id'], $avatar);
                    $_SESSION['user_avatar'] = $avatar;
                    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Avatar mis à jour.'];
                } else {
                    $_SESSION['flash'] = ['type' => 'info', 'message' => 'Aucune modification apportée à l\'avatar.'];
                }
                redirect('index.php?page=profile');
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