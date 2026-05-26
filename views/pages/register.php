<?php
// Page d'inscription — formulaire de création de compte utilisateur
?>
<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte — FuelMind AI</title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/login.css?v=2.2">
    <!-- Icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Police Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<div class="login-wrapper form-only">

    <div class="login-form-panel" style="padding: 40px 48px;">
        
        <!-- Theme toggle placed inside form panel for high visibility -->
        <button id="loginThemeToggle" class="login-theme-toggle" title="<?= e(__('Changer le thème')) ?>">
            <i class="fa-solid fa-moon" id="loginThemeIcon"></i>
        </button>

        <div class="login-form-header" style="margin-bottom: 20px;">
            <h2>Register Operator</h2>
            <p>Create a new terminal account. Authorized by Administrator.</p>
        </div>

        <!-- Messages de notification -->
        <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <i class="fa fa-circle-exclamation"></i>
            <?= e($error) ?>
        </div>
        <?php endif; ?>

        <!-- Formulaire -->
        <form method="POST" action="<?= APP_URL ?>/index.php?page=register" id="loginForm" enctype="multipart/form-data">

            <!-- Token CSRF -->
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
            <input type="hidden" name="action" value="register_user">

            <!-- Nom Complet -->
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="name">FULL NAME <span class="required-star">*</span></label>
                <div class="input-wrapper">
                    <i class="fa-regular fa-user input-icon"></i>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Jean Dupont"
                        value="<?= e($_POST['name'] ?? '') ?>"
                        required
                    >
                </div>
            </div>

            <!-- Email -->
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="email">EMAIL ADDRESS <span class="required-star">*</span></label>
                <div class="input-wrapper">
                    <i class="fa-regular fa-envelope input-icon"></i>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="jean.dupont@fuelmind.local"
                        value="<?= e($_POST['email'] ?? '') ?>"
                        required
                        autocomplete="email"
                    >
                </div>
            </div>

            <!-- Téléphone -->
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="phone">PHONE NUMBER</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-phone input-icon"></i>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        placeholder="+261 34 00 000 00"
                        value="<?= e($_POST['phone'] ?? '') ?>"
                    >
                </div>
            </div>

            <!-- Mot de passe -->
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="password">PASSWORD <span class="required-star">*</span></label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="••••••••"
                        required
                    >
                    <button type="button" class="toggle-password" onclick="togglePassword()">
                        <i class="fa-regular fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Avatar -->
            <div class="form-group" style="margin-bottom: 15px;">
                <label>AVATAR</label>
                <div style="display:flex;gap:12px;align-items:center;margin-top:6px;">
                    <div id="avatarPreview" style="width:72px;height:72px;border-radius:50%;background:var(--primary) center/cover no-repeat;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.8rem;font-weight:700;overflow:hidden;flex-shrink:0;">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div style="flex:1;">
                        <label class="btn-login" style="font-size:.8rem;padding:6px 12px;cursor:pointer;display:inline-block;">
                            <i class="fa-solid fa-camera"></i> Upload photo
                            <input type="file" name="avatar_upload" accept="image/jpeg,image/png,image/gif,image/webp" style="display:none;" onchange="previewUpload(this)">
                        </label>
                        <span style="color:var(--text-muted);font-size:.8rem;margin-left:6px;"><?= __('ou choisis un avatar') ?></span>
                    </div>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px;" id="avatarPresets">
                    <?php
                    $avatarFiles = glob('assets/images/avatars/avatar-*.svg');
                    if ($avatarFiles === false) $avatarFiles = [];
                    sort($avatarFiles);
                    foreach ($avatarFiles as $path):
                    ?>
                    <label class="avatar-option" style="cursor:pointer;text-align:center;width:48px;">
                        <input type="radio" name="avatar_preset" value="<?= e($path) ?>" style="display:none;" onchange="selectPreset(this, '<?= APP_URL ?>/<?= e($path) ?>')">
                        <img src="<?= APP_URL ?>/<?= e($path) ?>" alt="Avatar" style="width:44px;height:44px;border-radius:50%;border:2px solid transparent;transition:all .2s;object-fit:cover;">
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <script>
            function previewUpload(input) {
                const preview = document.getElementById('avatarPreview');
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.style.background = "var(--primary) url('" + e.target.result + "') center/cover no-repeat";
                        preview.innerHTML = '';
                        document.querySelectorAll('input[name="avatar_preset"]').forEach(r => r.checked = false);
                        document.querySelectorAll('.avatar-option img').forEach(i => i.style.borderColor = 'transparent');
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            }
            function selectPreset(radio, src) {
                const preview = document.getElementById('avatarPreview');
                preview.style.background = "var(--primary) url('" + src + "') center/cover no-repeat";
                preview.innerHTML = '';
                document.querySelectorAll('.avatar-option img').forEach(i => i.style.borderColor = 'transparent');
                radio.nextElementSibling.style.borderColor = 'var(--primary)';
                const fileInput = document.querySelector('input[name="avatar_upload"]');
                if (fileInput) fileInput.value = '';
            }
            </script>

            <!-- Rôle -->
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="role_id">ROLE <span class="required-star">*</span></label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-briefcase input-icon"></i>
                    <select id="role_id" name="role_id" required>
                        <option value="3">Caissier / Cashier</option>
                        <option value="2">Gérant / Manager</option>
                        <option value="4">Employé / Employee</option>
                    </select>
                </div>
            </div>

            <!-- Boutons actions -->
            <button type="submit" class="btn-login" id="btnLogin" style="margin-top: 15px;">
                Create Account <i class="fa-solid fa-user-plus"></i>
            </button>

            <button type="button" class="btn-register" id="btnCancel" onclick="window.location.href='index.php?page=register&action=cancel'">
                Cancel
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
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> <?= e(__('Création...')) ?>';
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
