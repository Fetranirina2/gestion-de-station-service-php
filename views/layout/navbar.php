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

    <button class="navbar-btn" id="sidebarToggle">
        <i class="fa fa-bars"></i>
    </button>

    <div class="navbar-right">

        <div class="lang-switcher" title="<?= ($_SESSION['lang'] ?? 'fr') === 'fr' ? 'Français' : 'English' ?>">
            <a href="?page=<?= $_GET['page'] ?? 'dashboard' ?>&amp;lang=fr" class="lang-option <?= ($_SESSION['lang'] ?? 'fr') === 'fr' ? 'active' : '' ?>" data-lang="fr" aria-label="Français">
                <svg class="lang-flag" viewBox="0 0 3 2" xmlns="http://www.w3.org/2000/svg"><rect width="1" height="2" fill="#002395"/><rect x="1" width="1" height="2" fill="#fff"/><rect x="2" width="1" height="2" fill="#ED2939"/></svg>
            </a>
            <a href="?page=<?= $_GET['page'] ?? 'dashboard' ?>&amp;lang=en" class="lang-option <?= ($_SESSION['lang'] ?? '') === 'en' ? 'active' : '' ?>" data-lang="en" aria-label="English">
                <svg class="lang-flag" viewBox="0 0 3 2" xmlns="http://www.w3.org/2000/svg"><rect width="3" height="2" fill="#fff"/><rect width="3" height="0.4" y="0.8" fill="#B22234"/><rect width="3" height="0.4" y="1.6" fill="#B22234"/><rect width="3" height="0.4" y="0" fill="#B22234"/><rect width="1.2" height="2" fill="#3C3B6E"/><g fill="#fff"><rect width="0.2" height="0.15" x="0.1" y="0.1"/><rect width="0.2" height="0.15" x="0.45" y="0.1"/><rect width="0.2" height="0.15" x="0.8" y="0.1"/><rect width="0.2" height="0.15" x="0.1" y="0.35"/><rect width="0.2" height="0.15" x="0.45" y="0.35"/><rect width="0.2" height="0.15" x="0.8" y="0.35"/><rect width="0.2" height="0.15" x="0.1" y="0.6"/><rect width="0.2" height="0.15" x="0.45" y="0.6"/><rect width="0.2" height="0.15" x="0.8" y="0.6"/><rect width="0.2" height="0.15" x="0.1" y="0.85"/><rect width="0.2" height="0.15" x="0.45" y="0.85"/><rect width="0.2" height="0.15" x="0.8" y="0.85"/><rect width="0.2" height="0.15" x="0.1" y="1.1"/><rect width="0.2" height="0.15" x="0.45" y="1.1"/><rect width="0.2" height="0.15" x="0.8" y="1.1"/><rect width="0.2" height="0.15" x="0.1" y="1.35"/><rect width="0.2" height="0.15" x="0.45" y="1.35"/><rect width="0.2" height="0.15" x="0.8" y="1.35"/><rect width="0.2" height="0.15" x="0.1" y="1.6"/><rect width="0.2" height="0.15" x="0.45" y="1.6"/><rect width="0.2" height="0.15" x="0.8" y="1.6"/></g></svg>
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