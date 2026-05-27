<?php

require_once APP_ROOT . '/models/Closing.php';

class ClosingController {
    private Closing $closing;

    public function __construct() {
        requireAuth();
        $this->closing = new Closing();
        $this->closing->ensureColumns();
    }

    public function index(): void {
        $action = trim($_GET['action'] ?? '');
        if ($action === 'perform') { $this->perform(); return; }
        if ($action === 'reopen')  { $this->reopen();  return; }

        $todayStats = $this->closing->getTodayStats();
        $alreadyClosed = $this->closing->isTodayClosed();
        $todayClosing = $alreadyClosed ? $this->closing->getTodayClosing() : null;
        $history = $this->closing->getLatest(15);

        $pageTitle = 'Clôture journalière';
        require_once APP_ROOT . '/views/layout/header.php';
        require_once APP_ROOT . '/views/layout/sidebar.php';
        echo '<div class="main-content">';
        require_once APP_ROOT . '/views/layout/navbar.php';
        require_once APP_ROOT . '/views/pages/closing.php';
        require_once APP_ROOT . '/views/layout/footer.php';
        echo '</div>';
    }

    private function perform(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=closing');
        }

        if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Token de sécurité invalide.'];
            redirect('index.php?page=closing');
        }

        if ($this->closing->isTodayClosed()) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'La journée a déjà été clôturée.'];
            redirect('index.php?page=closing');
        }

        $stats = $this->closing->getTodayStats();

        $data = [
            'total_sales'     => (int)$stats['count'],
            'total_revenue'   => (float)$stats['revenue'],
            'total_volume'    => (float)$stats['volume'],
            'cash_amount'     => (float)$stats['cash_total'],
            'card_amount'     => (float)$stats['card_total'],
            'transfer_amount' => (float)$stats['transfer_total'],
            'credit_amount'   => (float)$stats['credit_total'],
            'cash_counted'    => (float)str_replace(',', '.', $_POST['cash_counted'] ?? '0'),
            'notes'           => trim($_POST['notes'] ?? ''),
            'closed_by'       => (int)$_SESSION['user_id'],
        ];

        $ok = $this->closing->close($data);

        if ($ok) {
            logAction('closing_create', 'Clôture journalière', 'Journée clôturée — CA: ' . number_format((float)$stats['revenue'], 0, ',', ' ') . ' Ar');
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Clôture enregistrée avec succès.'];
        } else {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Erreur lors de la clôture. Vérifiez que la journée n\'est pas déjà clôturée.'];
        }

        redirect('index.php?page=closing');
    }

    private function reopen(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=closing');
        }
        if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Token de sécurité invalide.'];
            redirect('index.php?page=closing');
        }
        if (!$this->closing->isTodayClosed()) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'La journée n\'est pas clôturée.'];
            redirect('index.php?page=closing');
        }

        $ok = $this->closing->reopen();

        if ($ok) {
            logAction('closing_reopen', 'Clôture journalière', 'Journée réouverte');
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Journée réouverte avec succès. Vous pouvez refaire la clôture.'];
        } else {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Erreur lors de la réouverture.'];
        }
        redirect('index.php?page=closing');
    }
}
