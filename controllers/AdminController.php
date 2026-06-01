<?php
// Interface d'administration : gestion des utilisateurs (création,
// modification, suppression), consultation du journal d'activité.
// L'accès nécessite une vérification du mot de passe admin.

class AdminController {
    private PDO $pdo;

    public function __construct() {
        requireAuth();
        require_once APP_ROOT . '/models/User.php';
        $this->pdo = Database::getInstance();
    }

    public function index(): void {
        $action = $_GET['action'] ?? 'users';

        $protectedActions = ['users', 'user_create', 'user_edit', 'user_delete'];
        if (in_array($action, $protectedActions)) {
            if (isset($_GET['cancel'])) {
                unset($_SESSION['admin_users_verified']);
                redirect('index.php?page=dashboard');
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'verify_admin_users') {
                $error = '';
                if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                    $error = 'Requête invalide.';
                } else {
                    $adminPassword = trim($_POST['admin_password'] ?? '');
                    if (empty($adminPassword)) {
                        $error = 'Veuillez saisir le mot de passe administrateur.';
                    } else {
                        $userModel = new User();
                        $admin = $userModel->findByEmail('admin@fuelmind.local');
                        if (!$admin || !$userModel->verifyPassword($adminPassword, $admin['password'])) {
                            $error = 'Mot de passe administrateur incorrect.';
                            logAction('admin_verification_failed', 'admin', "Échec vérification admin pour page utilisateurs");
                        } else {
                            $_SESSION['admin_users_verified'] = true;
                            $_SESSION['admin_register_verified'] = true;
                            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                            redirect('index.php?page=admin&action=users');
                        }
                    }
                }
                $pageTitle = 'Vérification administrateur';
                require_once APP_ROOT . '/views/layout/header.php';
                require_once APP_ROOT . '/views/layout/sidebar.php';
                echo '<div class="main-content">';
                require_once APP_ROOT . '/views/layout/navbar.php';
                require_once APP_ROOT . '/views/pages/admin_verify.php';
                require_once APP_ROOT . '/views/layout/footer.php';
                echo '</div>';
                return;
            }

            if (empty($_SESSION['admin_users_verified'])) {
                $error = '';
                $pageTitle = 'Vérification administrateur';
                require_once APP_ROOT . '/views/layout/header.php';
                require_once APP_ROOT . '/views/layout/sidebar.php';
                echo '<div class="main-content">';
                require_once APP_ROOT . '/views/layout/navbar.php';
                require_once APP_ROOT . '/views/pages/admin_verify.php';
                require_once APP_ROOT . '/views/layout/footer.php';
                echo '</div>';
                return;
            }
        }

        switch ($action) {
            case 'users': $this->usersList(); break;
            case 'user_create': $this->userForm(); break;
            case 'user_edit': $this->userForm((int)($_GET['id']??0)); break;
            case 'user_delete': $this->userDelete(); break;
            case 'logs': $this->logsList(); break;
            default: $this->usersList(); break;
        }
    }

    private function usersList(): void {
        if ($_SESSION['user_role'] !== 'admin') { redirect('index.php?page=dashboard'); }
        $users = (new User())->getAll();
        $pageTitle = 'Gestion des utilisateurs';
        $this->render('admin_users', compact('users','pageTitle'));
    }

    private function userForm(?int $id = null): void {
        if ($_SESSION['user_role'] !== 'admin') { redirect('index.php?page=dashboard'); }
        $isEdit = $id && $id > 0;
        $userModel = new User();
        $user = $isEdit ? $userModel->findById($id) : null;
        $errors = []; $old = [];
        $roles = $this->pdo->query("SELECT * FROM roles ORDER BY id")->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_POST['csrf_token']) ||
                !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Token invalide.'];
                redirect('index.php?page=admin&action=users');
                return;
            }
            $data = [
                'name' => trim($_POST['name']??''),
                'email' => trim($_POST['email']??''),
                'phone' => trim($_POST['phone']??''),
                'role_id' => (int)($_POST['role_id']??3),
                'is_active' => isset($_POST['is_active'])?1:0,
            ];
            $errors = [];
            if (empty($data['name'])) $errors['name'] = 'Le nom est obligatoire.';
            if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Email valide requis.';
            if (!$isEdit && empty($_POST['password'])) $errors['password'] = 'Le mot de passe est obligatoire.';
            if (!empty($_POST['password']) && strlen($_POST['password']) < 6) $errors['password'] = '6 caractères minimum.';

            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ?" . ($isEdit ? " AND id != ?" : ""));
            $stmt->execute($isEdit ? [$data['email'], $id] : [$data['email']]);
            if ($stmt->fetch()) $errors['email'] = 'Cet email est déjà utilisé.';

            if (empty($errors)) {
                $avatar = handleAvatarUpload();
                if ($isEdit) {
                    $stmt = $this->pdo->prepare("UPDATE users SET name=?, email=?, phone=?, role_id=?, is_active=? WHERE id=?");
                    $stmt->execute([$data['name'], $data['email'], $data['phone'], $data['role_id'], $data['is_active'], $id]);
                    if (!empty($_POST['password'])) {
                        $hash = password_hash($_POST['password'], PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
                        $this->pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([$hash, $id]);
                    }
                    if ($avatar !== null) {
                        $this->pdo->prepare("UPDATE users SET avatar=? WHERE id=?")->execute([$avatar, $id]);
                    }
                    $_SESSION['flash'] = ['type'=>'success','message'=>'Utilisateur mis à jour.'];
                } else {
                    $hash = password_hash($_POST['password'], PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
                    $stmt = $this->pdo->prepare("INSERT INTO users (name, email, phone, password, role_id, is_active, avatar, created_at) VALUES (?,?,?,?,?,1,?,NOW())");
                    $stmt->execute([$data['name'], $data['email'], $data['phone'], $hash, $data['role_id'], $avatar]);
                    $_SESSION['flash'] = ['type'=>'success','message'=>'Utilisateur créé.'];
                }
                logAction('admin_user_'.($isEdit?'update':'create'), 'admin', ($isEdit?"User #{$id}":"Nouvel utilisateur")." mis à jour : {$data['email']}");
                redirect('index.php?page=admin&action=users');
            }
            $old = $data;
        } elseif ($isEdit && $user) {
            $old = $user;
        }

        $pageTitle = $isEdit ? 'Modifier utilisateur' : 'Nouvel utilisateur';
        $this->render('admin_user_form', compact('isEdit','user','errors','old','roles','pageTitle'));
    }

    private function userDelete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=admin&action=users');
            return;
        }
        if (empty($_POST['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Token invalide.'];
            redirect('index.php?page=admin&action=users');
            return;
        }
        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)$_SESSION['user_id']) {
            $_SESSION['flash'] = ['type' => 'danger',
                'message' => 'Vous ne pouvez pas vous supprimer vous-même.'];
            redirect('index.php?page=admin&action=users');
            return;
        }
        try {
            $this->pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Utilisateur supprimé.'];
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $_SESSION['flash'] = [
                    'type' => 'danger',
                    'message' => 'Impossible de supprimer cet utilisateur : il possède des ventes, mouvements de stock ou rapports liés. Désactivez-le plutôt ou réaffectez ses enregistrements avant de réessayer.'
                ];
            } else {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Erreur lors de la suppression.'];
            }
        }
        redirect('index.php?page=admin&action=users');
    }

    private function logsList(): void {
        require_once APP_ROOT . '/models/Log.php';
        $page = max(1, (int)($_GET['p']??1));
        $perPage = 30;
        $filters = ['action'=>$_GET['action_filter']??'', 'date_from'=>$_GET['date_from']??'', 'date_to'=>$_GET['date_to']??''];
        $logModel = new Log();
        $logs = $logModel->getAll($page, $perPage, $filters);
        $total = $logModel->countAll($filters);
        $totalPages = (int)ceil($total/$perPage);
        $actions = $logModel->getDistinctActions();
        $pageTitle = 'Journal d\'activité';
        $this->render('admin_logs', compact('logs','total','totalPages','page','filters','actions','pageTitle'));
    }

    private function render(string $view, array $vars = []): void {
        extract($vars);
        require_once APP_ROOT . '/views/layout/header.php';
        require_once APP_ROOT . '/views/layout/sidebar.php';
        echo '<div class="main-content">';
        require_once APP_ROOT . '/views/layout/navbar.php';
        require_once APP_ROOT . '/views/pages/' . $view . '.php';
        require_once APP_ROOT . '/views/layout/footer.php';
        echo '</div>';
    }
}
