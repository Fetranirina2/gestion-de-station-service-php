<?php
$currentPage = $_GET['page'] ?? 'dashboard';
$unreadNotifs = 0;
try {
    $pdo  = Database::getInstance();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE (user_id = :uid OR user_id IS NULL) AND is_read = 0");
    $stmt->execute([':uid' => $_SESSION['user_id'] ?? 0]);
    $unreadNotifs = (int)$stmt->fetchColumn();
} catch (Exception $e) { $unreadNotifs = 0; }
?>

<aside class="sidebar" id="sidebar">

    <div class="sidebar-logo">
        <img src="<?= APP_URL ?>/assets/images/logo.png" alt="FuelMind AI" class="logo-expanded">
        <span class="logo-compact" style="font-size:28px;font-weight:800;color:var(--primary);letter-spacing:-1px">F</span>
    </div>

    <button class="sidebar-toggle" id="sidebarCompactBtn" title="<?= e(__('Réduire le menu')) ?>">
        <i class="fa-solid fa-chevron-left toggle-icon"></i>
    </button>

    <nav class="sidebar-nav">

        <div class="nav-section-label"><?= __('Principal') ?></div>

        <a href="<?= APP_URL ?>/index.php?page=dashboard"
           class="nav-item <?= $currentPage === 'dashboard' ? 'active' : '' ?>"
           data-tooltip="<?= e(__('Dashboard')) ?>">
            <span class="nav-icon-wrap"><i class="fa fa-chart-pie nav-icon"></i></span>
            <span class="nav-label"><?= __('Dashboard') ?></span>
        </a>

        <a href="<?= APP_URL ?>/index.php?page=sales"
           class="nav-item <?= $currentPage === 'sales' ? 'active' : '' ?>"
           data-tooltip="<?= e(__('Ventes')) ?>">
            <span class="nav-icon-wrap"><i class="fa fa-receipt nav-icon"></i></span>
            <span class="nav-label"><?= __('Ventes') ?></span>
        </a>

        <a href="<?= APP_URL ?>/index.php?page=sales_new"
           class="nav-item <?= $currentPage === 'sales_new' ? 'active' : '' ?>"
           data-tooltip="<?= e(__('Nouvelle Vente')) ?>">
            <span class="nav-icon-wrap"><i class="fa fa-plus-circle nav-icon"></i></span>
            <span class="nav-label"><?= __('Nouvelle Vente') ?></span>
        </a>

        <div class="nav-section-label"><?= __('Gestion') ?></div>

        <a href="<?= APP_URL ?>/index.php?page=stock"
           class="nav-item <?= $currentPage === 'stock' ? 'active' : '' ?>"
           data-tooltip="<?= e(__('Stock Carburant')) ?>">
            <span class="nav-icon-wrap"><i class="fa fa-gas-pump nav-icon"></i></span>
            <span class="nav-label"><?= __('Stock Carburant') ?></span>
        </a>

        <a href="<?= APP_URL ?>/index.php?page=fuels"
           class="nav-item <?= $currentPage === 'fuels' ? 'active' : '' ?>"
           data-tooltip="<?= e(__('Carburants')) ?>">
            <span class="nav-icon-wrap"><i class="fa fa-droplet nav-icon"></i></span>
            <span class="nav-label"><?= __('Carburants') ?></span>
        </a>

        <a href="<?= APP_URL ?>/index.php?page=pumps"
           class="nav-item <?= $currentPage === 'pumps' ? 'active' : '' ?>"
           data-tooltip="<?= e(__('Pompes')) ?>">
            <span class="nav-icon-wrap"><i class="fa fa-plug nav-icon"></i></span>
            <span class="nav-label"><?= __('Pompes') ?></span>
        </a>

        <div class="nav-section-label"><?= __('Relationnel') ?></div>

        <a href="<?= APP_URL ?>/index.php?page=clients"
           class="nav-item <?= $currentPage === 'clients' ? 'active' : '' ?>"
           data-tooltip="<?= e(__('Clients')) ?>">
            <span class="nav-icon-wrap"><i class="fa fa-users nav-icon"></i></span>
            <span class="nav-label"><?= __('Clients') ?></span>
        </a>

        <a href="<?= APP_URL ?>/index.php?page=suppliers"
           class="nav-item <?= $currentPage === 'suppliers' ? 'active' : '' ?>"
           data-tooltip="<?= e(__('Fournisseurs')) ?>">
            <span class="nav-icon-wrap"><i class="fa fa-truck nav-icon"></i></span>
            <span class="nav-label"><?= __('Fournisseurs') ?></span>
        </a>

        <div class="nav-section-label"><?= __('Analytique') ?></div>

        <a href="<?= APP_URL ?>/index.php?page=reports"
           class="nav-item <?= $currentPage === 'reports' ? 'active' : '' ?>"
           data-tooltip="<?= e(__('Rapports')) ?>">
            <span class="nav-icon-wrap"><i class="fa fa-file-lines nav-icon"></i></span>
            <span class="nav-label"><?= __('Rapports') ?></span>
        </a>

        <a href="<?= APP_URL ?>/index.php?page=closing"
           class="nav-item <?= $currentPage === 'closing' ? 'active' : '' ?>"
           data-tooltip="<?= e(__('Clôture journalière')) ?>">
            <span class="nav-icon-wrap"><i class="fa fa-cash-register nav-icon"></i></span>
            <span class="nav-label"><?= __('Clôture journalière') ?></span>
        </a>

        <a href="<?= APP_URL ?>/index.php?page=notifications"
           class="nav-item <?= $currentPage === 'notifications' ? 'active' : '' ?>"
           data-tooltip="<?= e(__('Notifications')) ?>">
            <span class="nav-icon-wrap"><i class="fa fa-bell nav-icon"></i></span>
            <span class="nav-label"><?= __('Notifications') ?></span>
            <?php if (!empty($unreadNotifs) && $unreadNotifs > 0): ?>
            <span class="nav-badge"><?= $unreadNotifs ?></span>
            <?php endif; ?>
        </a>

        <div class="nav-section-label"><?= __('Assistance') ?></div>

        <a href="<?= APP_URL ?>/index.php?page=chatbot"
           class="nav-item <?= $currentPage === 'chatbot' ? 'active' : '' ?>"
           data-tooltip="<?= e(__('Chatbot IA')) ?>">
            <span class="nav-icon-wrap"><i class="fa fa-comment-dots nav-icon"></i></span>
            <span class="nav-label"><?= __('Chatbot IA') ?></span>
            <span class="nav-badge"><?= __('Nouveau') ?></span>
        </a>

        <div class="nav-section-label"><?= __('Administration') ?></div>

        <?php if (hasRole('admin')): ?>
        <a href="<?= APP_URL ?>/index.php?page=settings"
           class="nav-item <?= $currentPage === 'settings' ? 'active' : '' ?>"
           data-tooltip="<?= e(__('Configuration')) ?>">
            <span class="nav-icon-wrap"><i class="fa fa-gear nav-icon"></i></span>
            <span class="nav-label"><?= __('Configuration') ?></span>
        </a>
        <?php endif; ?>

        <a href="<?= APP_URL ?>/index.php?page=admin&action=users"
           class="nav-item <?= $currentPage === 'admin' && ($_GET['action']??'users') === 'users' ? 'active' : '' ?>"
           data-tooltip="<?= e(__('Utilisateurs')) ?>">
            <span class="nav-icon-wrap"><i class="fa fa-user-gear nav-icon"></i></span>
            <span class="nav-label"><?= __('Utilisateurs') ?></span>
        </a>

        <a href="<?= APP_URL ?>/index.php?page=admin&action=logs"
           class="nav-item <?= $currentPage === 'admin' && ($_GET['action']??'') === 'logs' ? 'active' : '' ?>"
           data-tooltip="<?= e(__('Journal')) ?>">
            <span class="nav-icon-wrap"><i class="fa fa-clock-rotate-left nav-icon"></i></span>
            <span class="nav-label"><?= __('Journal') ?></span>
        </a>

    </nav>

    <div class="sidebar-footer">
        <a href="<?= APP_URL ?>/index.php?page=profile"
           class="nav-item <?= $currentPage === 'profile' ? 'active' : '' ?>"
           data-tooltip="<?= e(__('Paramètres')) ?>">
            <span class="nav-icon-wrap"><i class="fa fa-gear nav-icon"></i></span>
            <span class="nav-label"><?= __('Paramètres') ?></span>
        </a>
        <a href="<?= APP_URL ?>/index.php?page=logout" class="nav-item"
           data-confirm="<?= e(__('Voulez-vous vous déconnecter ?')) ?>"
           data-tooltip="<?= e(__('Déconnexion')) ?>">
            <span class="nav-icon-wrap"><i class="fa fa-right-from-bracket nav-icon"></i></span>
            <span class="nav-label"><?= __('Déconnexion') ?></span>
        </a>
    </div>

</aside>
