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
        <img src="<?= APP_URL ?>/assets/images/logo.png" alt="FuelMind AI">
    </div>

    <nav class="sidebar-nav">

        <div class="nav-section-label"><?= __('Principal') ?></div>

        <a href="<?= APP_URL ?>/index.php?page=dashboard"
           class="nav-item <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <i class="fa fa-chart-pie nav-icon"></i>
            <?= __('Dashboard') ?>
        </a>

        <a href="<?= APP_URL ?>/index.php?page=sales"
           class="nav-item <?= $currentPage === 'sales' ? 'active' : '' ?>">
            <i class="fa fa-receipt nav-icon"></i>
            <?= __('Ventes') ?>
        </a>

        <a href="<?= APP_URL ?>/index.php?page=sales_new"
           class="nav-item <?= $currentPage === 'sales_new' ? 'active' : '' ?>">
            <i class="fa fa-plus-circle nav-icon"></i>
            <?= __('Nouvelle Vente') ?>
        </a>

        <div class="nav-section-label"><?= __('Gestion') ?></div>

        <a href="<?= APP_URL ?>/index.php?page=stock"
           class="nav-item <?= $currentPage === 'stock' ? 'active' : '' ?>">
            <i class="fa fa-gas-pump nav-icon"></i>
            <?= __('Stock Carburant') ?>
        </a>

        <a href="<?= APP_URL ?>/index.php?page=fuels"
           class="nav-item <?= $currentPage === 'fuels' ? 'active' : '' ?>">
            <i class="fa fa-droplet nav-icon"></i>
            <?= __('Carburants') ?>
        </a>

        <a href="<?= APP_URL ?>/index.php?page=pumps"
           class="nav-item <?= $currentPage === 'pumps' ? 'active' : '' ?>">
            <i class="fa fa-plug nav-icon"></i>
            <?= __('Pompes') ?>
        </a>

        <div class="nav-section-label"><?= __('Relationnel') ?></div>

        <a href="<?= APP_URL ?>/index.php?page=clients"
           class="nav-item <?= $currentPage === 'clients' ? 'active' : '' ?>">
            <i class="fa fa-users nav-icon"></i>
            <?= __('Clients') ?>
        </a>

        <a href="<?= APP_URL ?>/index.php?page=suppliers"
           class="nav-item <?= $currentPage === 'suppliers' ? 'active' : '' ?>">
            <i class="fa fa-truck nav-icon"></i>
            <?= __('Fournisseurs') ?>
        </a>

        <div class="nav-section-label"><?= __('Analytique') ?></div>

        <a href="<?= APP_URL ?>/index.php?page=reports"
           class="nav-item <?= $currentPage === 'reports' ? 'active' : '' ?>">
            <i class="fa fa-file-lines nav-icon"></i>
            <?= __('Rapports') ?>
        </a>


        <a href="<?= APP_URL ?>/index.php?page=notifications"
           class="nav-item <?= $currentPage === 'notifications' ? 'active' : '' ?>">
            <i class="fa fa-bell nav-icon"></i>
            <?= __('Notifications') ?>
            <?php if (!empty($unreadNotifs) && $unreadNotifs > 0): ?>
            <span class="nav-badge"><?= $unreadNotifs ?></span>
            <?php endif; ?>
        </a>

        <div class="nav-section-label"><?= __('Assistance') ?></div>

        <a href="<?= APP_URL ?>/index.php?page=chatbot"
           class="nav-item <?= $currentPage === 'chatbot' ? 'active' : '' ?>">
            <i class="fa fa-comment-dots nav-icon"></i>
            <?= __('Chatbot IA') ?>
            <span class="nav-badge"><?= __('Nouveau') ?></span>
        </a>

        <div class="nav-section-label"><?= __('Administration') ?></div>

        <a href="<?= APP_URL ?>/index.php?page=admin&action=users"
           class="nav-item <?= $currentPage === 'admin' && ($_GET['action']??'users') === 'users' ? 'active' : '' ?>">
            <i class="fa fa-user-gear nav-icon"></i>
            <?= __('Utilisateurs') ?>
        </a>

        <a href="<?= APP_URL ?>/index.php?page=admin&action=logs"
           class="nav-item <?= $currentPage === 'admin' && ($_GET['action']??'') === 'logs' ? 'active' : '' ?>">
            <i class="fa fa-clock-rotate-left nav-icon"></i>
            <?= __('Journal') ?>
        </a>

    </nav>

    <div class="sidebar-footer">
        <a href="<?= APP_URL ?>/index.php?page=profile"
           class="nav-item <?= $currentPage === 'profile' ? 'active' : '' ?>">
            <i class="fa fa-gear nav-icon"></i>
            <?= __('Paramètres') ?>
        </a>
        <a href="<?= APP_URL ?>/index.php?page=logout" class="nav-item"
           onclick="return confirm('<?= __('Voulez-vous vous déconnecter ?') ?>')">
            <i class="fa fa-right-from-bracket nav-icon"></i>
            <?= __('Déconnexion') ?>
        </a>
    </div>

</aside>