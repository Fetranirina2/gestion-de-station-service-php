<?php
// Centre de notifications : alerte quand un stock passe sous le
// seuil, permet de marquer comme lu, supprimer, ou compter les
// notifications non lues (affiché dans la barre de navigation).

require_once APP_ROOT . '/models/Notification.php';

class NotificationController {
    private Notification $notif;

    public function __construct() {
        requireAuth();
        $this->notif = new Notification();
    }

    private function verifyCsrf(): void {
        if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token']??'', $_POST['csrf_token'])) {
            $_SESSION['flash'] = ['type'=>'danger','message'=>'Token invalide.'];
            redirect('index.php?page=notifications');
        }
    }

    public function index(): void {
        $this->notif->checkAndCreateStockAlerts();
        $this->notif->markAllRead($_SESSION['user_id']);
        $page        = max(1, (int)($_GET['p'] ?? 1));
        $perPage     = 20;
        $userId      = $_SESSION['user_id'];
        $notifications = $this->notif->getAll($userId, $page, $perPage);
        $total       = $this->notif->countAll($userId);
        $totalPages  = (int)ceil($total / $perPage);
        $unread      = $this->notif->countUnread($userId);

        $pageTitle = 'Notifications';
        require_once APP_ROOT . '/views/layout/header.php';
        require_once APP_ROOT . '/views/layout/sidebar.php';
        echo '<div class="main-content">';
        require_once APP_ROOT . '/views/layout/navbar.php';
        require_once APP_ROOT . '/views/pages/notifications.php';
        require_once APP_ROOT . '/views/layout/footer.php';
        echo '</div>';
    }

    public function markRead(): void {
        $this->verifyCsrf();
        $id     = (int)($_POST['id'] ?? 0);
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']);
        $ok     = $this->notif->markRead($id, $_SESSION['user_id']);
        if ($isAjax) { header('Content-Type: application/json'); echo json_encode(['success'=>$ok]); exit; }
        redirect('index.php?page=notifications');
    }

    public function markAllRead(): void {
        $this->verifyCsrf();
        $this->notif->markAllRead($_SESSION['user_id']);
        $_SESSION['flash'] = ['type'=>'success','message'=>'Toutes les notifications marquées comme lues.'];
        redirect('index.php?page=notifications');
    }

    public function delete(): void {
        $this->verifyCsrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($id && $this->notif->delete($id)) {
            $_SESSION['flash'] = ['type'=>'success','message'=>'Notification supprimée.'];
        }
        redirect('index.php?page=notifications');
    }

    public function deleteAll(): void {
        $this->verifyCsrf();
        $this->notif->deleteAll($_SESSION['user_id']);
        $_SESSION['flash'] = ['type'=>'success','message'=>'Toutes les notifications supprimées.'];
        redirect('index.php?page=notifications');
    }

    public function unreadCount(): void {
        header('Content-Type: application/json');
        $count = $this->notif->countUnread($_SESSION['user_id']);
        echo json_encode(['count' => $count]);
        exit;
    }
}