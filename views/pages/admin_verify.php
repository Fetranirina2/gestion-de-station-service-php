<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-shield-halved"></i> <?= __('Vérification requise') ?></h1>
        <p class="page-subtitle"><?= __('Veuillez entrer le mot de passe administrateur pour accéder à la gestion des utilisateurs.') ?></p>
    </div>
</div>

<?php if (!empty($error)): ?>
<div class="alert alert-danger alert-dismissible">
    <i class="fa-solid fa-circle-exclamation"></i> <?= e($error) ?>
    <button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
</div>
<?php endif; ?>

<div class="card" style="max-width:500px;margin:40px auto;">
    <div class="card-body">
        <form method="POST" action="<?= APP_URL ?>/index.php?page=admin&action=users">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
            <input type="hidden" name="action" value="verify_admin_users">

            <div class="form-group">
                <label class="form-label"><?= __('MOT DE PASSE ADMINISTRATEUR') ?> <span style="color:var(--danger);">*</span></label>
                <input type="password" name="admin_password" class="form-control" placeholder="••••••••" required>
            </div>

            <div style="display:flex;gap:8px;margin-top:20px;">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> <?= __('Vérifier') ?></button>
                <a href="index.php?page=admin&action=users&cancel=1" class="btn btn-outline"><i class="fa-solid fa-xmark"></i> <?= __('Annuler') ?></a>
            </div>
        </form>
    </div>
</div>
