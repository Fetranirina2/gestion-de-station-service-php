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

$initials = strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1));
?>

<header class="navbar">

    <button class="navbar-btn" id="sidebarCompactBtn">
        <i class="fa fa-bars"></i>
    </button>

    <div class="navbar-right">

        <div class="lang-switcher" title="<?= ($_SESSION['lang'] ?? 'fr') === 'fr' ? 'Français' : 'English' ?>">
            <a href="?page=<?= $_GET['page'] ?? 'dashboard' ?>&amp;lang=fr" class="lang-option <?= ($_SESSION['lang'] ?? 'fr') === 'fr' ? 'active' : '' ?>" data-lang="fr" aria-label="Français">
                <svg class="lang-flag" viewBox="0 0 3 2" xmlns="http://www.w3.org/2000/svg"><rect width="1" height="2" fill="#002395"/><rect x="1" width="1" height="2" fill="#fff"/><rect x="2" width="1" height="2" fill="#ED2939"/></svg>
            </a>
            <a href="?page=<?= $_GET['page'] ?? 'dashboard' ?>&amp;lang=en" class="lang-option <?= ($_SESSION['lang'] ?? '') === 'en' ? 'active' : '' ?>" data-lang="en" aria-label="English">
                <svg class="lang-flag" viewBox="0 0 3 2"><rect width="3" height="2" fill="#012169"/><path d="M0,0 L3,2 M3,0 L0,2" stroke="#fff" stroke-width=".4"/><path d="M0,0 L3,2 M3,0 L0,2" stroke="#C8102E" stroke-width=".25"/><path d="M1.5,0 V2 M0,1 H3" stroke="#fff" stroke-width=".6"/><path d="M1.5,0 V2 M0,1 H3" stroke="#C8102E" stroke-width=".35"/></svg>
            </a>
            <div class="lang-slider"></div>
        </div>

        <button class="navbar-btn" id="themeToggle" title="<?= __('Changer le thème') ?>">
            <i class="fa-solid fa-moon" id="themeIcon"></i>
        </button>

        <a href="<?= APP_URL ?>/index.php?page=notifications">
            <button class="navbar-btn" title="<?= __('Notifications') ?>">
                <i class="fa fa-bell"></i>
                <?php if ($unreadNotifs > 0): ?>
                <span class="badge"><?= $unreadNotifs > 9 ? '9+' : $unreadNotifs ?></span>
                <?php endif; ?>
            </button>
        </a>

        <a href="<?= APP_URL ?>/index.php?page=profile">
            <div class="navbar-user">
                <div class="user-avatar" <?php if (!empty($_SESSION['user_avatar'])): ?>style="background:url('<?= APP_URL ?>/<?= e($_SESSION['user_avatar']) ?>') center/cover no-repeat;background-size:cover;"<?php endif; ?>>
                    <?php if (empty($_SESSION['user_avatar'])): ?>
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

<main class="page-content">