<?php
// Page de vérification admin — approuve ou rejette les inscriptions
?>
<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autorisation Inscription — FuelMind AI</title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/login.css?v=2.2">
    <!-- Icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Police Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<div class="login-wrapper form-only">

    <div class="login-form-panel">
        
        <!-- Theme toggle placed inside form panel for high visibility -->
        <button id="loginThemeToggle" class="login-theme-toggle" title="<?= e(__('Changer le thème')) ?>">
            <i class="fa-solid fa-moon" id="loginThemeIcon"></i>
        </button>

        <div class="login-form-header">
            <h2>Admin Verification</h2>
            <p>Please enter the administrator password to authorize user registration.</p>
        </div>

        <!-- Message d'erreur -->
        <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <i class="fa fa-circle-exclamation"></i>
            <?= e($error) ?>
        </div>
        <?php endif; ?>

        <!-- Formulaire -->
        <form method="POST" action="<?= APP_URL ?>/index.php?page=register" id="loginForm">

            <!-- Token CSRF -->
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
            <input type="hidden" name="action" value="verify_admin">

            <!-- Mot de passe Administrateur -->
            <div class="form-group">
                <label for="password">ADMIN PASSWORD <span class="required-star">*</span></label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input
                        type="password"
                        id="password"
                        name="admin_password"
                        placeholder="••••••••"
                        required
                        autocomplete="current-password"
                    >
                    <button type="button" class="toggle-password" onclick="togglePassword()">
                        <i class="fa-regular fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Boutons actions -->
            <button type="submit" class="btn-login" id="btnLogin">
                Authorize Access <i class="fa-solid fa-arrow-right"></i>
            </button>

            <button type="button" class="btn-register" id="btnCancel" onclick="window.location.href='index.php?page=login'">
                Back to Sign In
            </button>
        </form>

        <!-- Footer -->
        <div class="login-footer">
            <a href="#" class="footer-link" onclick="alert('<?= e(__('Veuillez contacter l\'administrateur système (admin@fuelmind.local)')) ?>')">
                <i class="fa-regular fa-circle-question"></i> Contact Support
            </a>
            <span class="footer-version">System Version v0.0.1</span>
        </div>

    </div>
</div>

<script>
// Afficher/masquer le mot de passe
function togglePassword() {
    const input   = document.getElementById('password');
    const icon    = document.getElementById('eyeIcon');
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    icon.className = isHidden ? 'fa fa-eye-slash' : 'fa fa-eye';
}

// Animation bouton au submit
document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('btnLogin');
    btn.classList.add('loading');
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> <?= e(__('Vérification...')) ?>';
});

(function() {
    const KEY = 'fuelmind_theme';
    const html = document.documentElement;
    const saved = localStorage.getItem(KEY) || 'dark';
    html.setAttribute('data-theme', saved);
    const toggle = document.getElementById('loginThemeToggle');
    const icon   = document.getElementById('loginThemeIcon');
    function setTheme(t) {
        html.setAttribute('data-theme', t);
        localStorage.setItem(KEY, t);
        if (icon) icon.className = t === 'light' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    }
    if (toggle) {
        toggle.addEventListener('click', function() {
            setTheme(html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
        });
    }
})();
</script>

</body>
</html>
