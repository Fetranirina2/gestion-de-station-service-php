<?php
// ============================================================
// FuelMind AI - Page de connexion
// Fichier : views/pages/login.php
// ============================================================

// Rediriger si déjà connecté
if (isLoggedIn()) {
    redirect('index.php?page=dashboard');
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — FuelMind AI</title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/login.css?v=2.1">
    <!-- Icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Police Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="login-wrapper">

    <!-- Theme toggle (login) -->
    <button id="loginThemeToggle" class="login-theme-toggle" title="Changer le thème">
        <i class="fa-solid fa-moon" id="loginThemeIcon"></i>
    </button>

    <!-- ========== PANNEAU GAUCHE - VISUEL ========== -->
    <div class="login-visual">

        <!-- Logo -->
        <div class="login-visual-logo">
            <img src="<?= APP_URL ?>/assets/images/logo.png" alt="FuelMind AI" style="height:48px;width:auto;">
        </div>

        <!-- Titre -->
        <div class="login-visual-title">
            Gestion Intelligente<br>de Station-Service
        </div>
        <div class="login-visual-sub">
            Pilotez vos ventes, stocks et pompes<br>avec la puissance de l'IA
        </div>

        <!-- Cartes flottantes décoratives -->
        <div class="float-cards">
            <div class="float-card">
                <div class="float-card-icon">📊</div>
                <div class="float-card-info">
                    <strong>Ventes du jour</strong>
                    <span>Suivi en temps réel</span>
                </div>
            </div>
            <div class="float-card">
                <div class="float-card-icon">🛢️</div>
                <div class="float-card-info">
                    <strong>Stock carburant</strong>
                    <span>Alertes automatiques</span>
                </div>
            </div>
            <div class="float-card">
                <div class="float-card-icon">🤖</div>
                <div class="float-card-info">
                    <strong>Assistant IA</strong>
                    <span>Rapports intelligents</span>
                </div>
            </div>
        </div>

    </div>

    <!-- ========== PANNEAU DROIT - FORMULAIRE ========== -->
    <div class="login-form-panel">

        <div class="login-form-header">
            <h1>Bon retour ! 👋</h1>
            <p>Connectez-vous à votre espace de gestion</p>
        </div>

        <!-- Message d'erreur -->
        <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <i class="fa fa-circle-exclamation"></i>
            <?= e($error) ?>
        </div>
        <?php endif; ?>

        <!-- Message de succès -->
        <?php if (!empty($success)): ?>
        <div class="alert alert-success">
            <i class="fa fa-circle-check"></i>
            <?= e($success) ?>
        </div>
        <?php endif; ?>

        <!-- Formulaire -->
        <form method="POST" action="<?= APP_URL ?>/index.php?page=login" id="loginForm">

            <!-- Token CSRF -->
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">

            <!-- Email -->
            <div class="form-group">
                <label for="email">Adresse Email</label>
                <div class="input-wrapper">
                    <i class="fa fa-envelope input-icon"></i>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="admin@fuelmind.local"
                        value="<?= e($_POST['email'] ?? '') ?>"
                        required
                        autocomplete="email"
                    >
                </div>
            </div>

            <!-- Mot de passe -->
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <div class="input-wrapper">
                    <i class="fa fa-lock input-icon"></i>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        autocomplete="current-password"
                    >
                    <button type="button" class="toggle-password" onclick="togglePassword()">
                        <i class="fa fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Se souvenir / Mot de passe oublié -->
            <div class="login-options">
                <label class="remember-me">
                    <input type="checkbox" name="remember" value="1">
                    Se souvenir de moi
                </label>
                <a href="#" class="forgot-link">Mot de passe oublié ?</a>
            </div>

            <!-- Bouton connexion -->
            <button type="submit" class="btn-login" id="btnLogin">
                <i class="fa fa-right-to-bracket"></i>
                Se connecter
            </button>

        </form>

        <!-- Footer -->
        <div class="login-footer">
            <p>FuelMind AI v1.0 — <strong>Gestion Station-Service</strong></p>
            <p style="margin-top:6px; font-size:12px;">
                Compte démo : admin@fuelmind.local / Admin@1234
            </p>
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
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Connexion...';
});

// ── Theme Toggle (login page) ──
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