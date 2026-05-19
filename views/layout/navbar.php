<?php
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$unreadNotifs = 0;
try {
    $pdo  = Database::getInstance();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE (user_id = :uid OR user_id IS NULL) AND is_read = 0");
    $stmt->execute([':uid' => $_SESSION['user_id']]);
    $unreadNotifs = (int)$stmt->fetchColumn();
} catch (Exception $e) { $unreadNotifs = 0; }

// Initiales utilisateur pour avatar
$initials = strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1));
?>

<!-- ========== NAVBAR ========== -->
<header class="navbar">

    <!-- Bouton menu mobile -->
    <button class="navbar-btn" id="sidebarToggle">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Droite -->
    <div class="navbar-right">

        <!-- Theme Toggle -->
        <button class="navbar-btn" id="themeToggle" title="Changer le thème">
            <i class="fa-solid fa-moon" id="themeIcon"></i>
        </button>

        <!-- Notifications -->
        <a href="<?= APP_URL ?>/index.php?page=notifications">
            <button class="navbar-btn" title="Notifications">
                <i class="fa fa-bell"></i>
                <?php if ($unreadNotifs > 0): ?>
                <span class="badge"><?= $unreadNotifs > 9 ? '9+' : $unreadNotifs ?></span>
                <?php endif; ?>
            </button>
        </a>

        <!-- Profil utilisateur -->
        <a href="<?= APP_URL ?>/index.php?page=profile">
            <div class="navbar-user">
                <div class="user-avatar">
                    <?php if (!empty($_SESSION['user_avatar'])): ?>
                        <img src="<?= e($_SESSION['user_avatar']) ?>" alt="avatar">
                    <?php else: ?>
                        <?= $initials ?>
                    <?php endif; ?>
                </div>
                <div class="user-info">
                    <strong><?= e($_SESSION['user_name'] ?? '') ?></strong>
                    <span><?= e($_SESSION['user_label'] ?? '') ?></span>
                </div>
                <i class="fa fa-chevron-down" style="font-size:11px;color:var(--text-muted);margin-left:4px"></i>
            </div>
        </a>

    </div>
</header>

<!-- Contenu page -->
<main class="page-content">