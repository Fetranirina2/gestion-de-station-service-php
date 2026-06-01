<?php
// views/pages/profile.php
// Variable : $user (array depuis AuthController::profile())
?>
<style>
@media(max-width:768px){
  .profile-grid{grid-template-columns:1fr!important}
  .profile-grid .card-body form>div[style*="grid-template-columns"]{grid-template-columns:1fr!important}
}
</style>
<?php if (!empty($_SESSION['flash'])): $flash=$_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible" id="flash-alert">
    <i class="fa-solid <?= $flash['type']==='success'?'fa-circle-check':'fa-circle-exclamation' ?>"></i>
    <?= e($flash['message']) ?>
    <button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
</div>
<?php endif; ?>

<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-user-circle"></i> <?= __('Mon profil') ?></h1>
        <p class="page-subtitle"><?= __('Gérer vos informations et mot de passe') ?></p>
    </div>
</div>

<div class="profile-grid" style="display:grid;grid-template-columns:280px 1fr;gap:24px;align-items:start;">

    <!-- Carte identité -->
    <div class="card" style="text-align:center;padding:30px 20px;">
        <div id="profileAvatarDisplay" style="width:100px;height:100px;border-radius:50;
                    display:flex;align-items:center;justify-content:center;
                    font-size:2.5rem;color:#fff;font-weight:700;margin:0 auto 16px;overflow:hidden;
                    <?php if (!empty($user['avatar'])): ?>background:var(--primary) url('<?= APP_URL ?>/<?= e($user['avatar']) ?>') center/cover no-repeat;<?php else: ?>background:var(--primary);<?php endif; ?>">
            <?php if (empty($user['avatar'])): ?>
            <?= mb_strtoupper(mb_substr($user['name'],0,1)) ?>
            <?php endif; ?>
        </div>
        <h3 style="margin:0 0 4px;font-size:1.1rem;"><?= e($user['name']) ?></h3>
        <p style="color:var(--text-muted);font-size:.85rem;margin:0 0 12px;"><?= e($user['email']) ?></p>
        <span class="badge badge-primary"><?= e($user['role_name'] ?? __('Utilisateur')) ?></span>
        <form method="POST" action="index.php?page=profile&action=update_avatar" enctype="multipart/form-data" style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border);">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">
            <label class="form-label" style="font-size:.8rem;margin-bottom:8px;display:block;text-align:left;"><?= __('Avatar') ?></label>
            <div style="display:flex;gap:6px;flex-wrap:wrap;justify-content:center;">
                <label class="btn btn-outline" style="font-size:.75rem;padding:4px 8px;cursor:pointer;">
                    <i class="fa-solid fa-camera"></i> <?= __('Upload') ?>
                    <input type="file" name="avatar_upload" accept="image/jpeg,image/png,image/gif,image/webp" style="display:none;" onchange="previewProfileUpload(this)">
                </label>
            </div>
            <div style="display:flex;gap:5px;flex-wrap:wrap;justify-content:center;margin-top:8px;">
                <?php
                $avatarFiles = glob('assets/images/avatars/avatar-*.svg');
                if ($avatarFiles === false) $avatarFiles = [];
                sort($avatarFiles);
                foreach ($avatarFiles as $path):
                ?>
                <label style="cursor:pointer;width:34px;">
                    <input type="radio" name="avatar_preset" value="<?= e($path) ?>" style="display:none;" onchange="selectProfilePreset(this, '<?= APP_URL ?>/<?= e($path) ?>')">
                    <img src="<?= APP_URL ?>/<?= e($path) ?>" alt="Avatar" style="width:30px;height:30px;border-radius:50%;border:2px solid transparent;transition:all .2s;object-fit:cover;">
                </label>
                <?php endforeach; ?>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top:10px;font-size:.8rem;padding:4px 12px;width:100%;"><i class="fa-solid fa-check"></i> <?= __('Appliquer') ?></button>
        </form>
        <script>
        function previewProfileUpload(input) {
            const display = document.getElementById('profileAvatarDisplay');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    display.style.background = "var(--primary) url('" + e.target.result + "') center/cover no-repeat";
                    display.innerHTML = '';
                    document.querySelectorAll('input[name="avatar_preset"]').forEach(r => r.checked = false);
                    document.querySelectorAll('input[name="avatar_preset"] + img').forEach(i => i.style.borderColor = 'transparent');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        function selectProfilePreset(radio, src) {
            const display = document.getElementById('profileAvatarDisplay');
            display.style.background = "var(--primary) url('" + src + "') center/cover no-repeat";
            display.innerHTML = '';
            document.querySelectorAll('input[name="avatar_preset"] + img').forEach(i => i.style.borderColor = 'transparent');
            radio.nextElementSibling.style.borderColor = 'var(--primary)';
            const fi = document.querySelector('input[name="avatar_upload"]');
            if (fi) fi.value = '';
        }
        </script>
        <div style="margin-top:12px;padding-top:16px;border-top:1px solid var(--border);
                    text-align:left;font-size:.82rem;color:var(--text-muted);">
            <p style="margin:4px 0;"><i class="fa-solid fa-calendar" style="width:16px;"></i>
                <?= sprintf(__('Membre depuis %s'), date('M Y', strtotime($user['created_at']))) ?></p>
            <?php if (!empty($user['last_login'])): ?>
            <p style="margin:4px 0;"><i class="fa-solid fa-clock" style="width:16px;"></i>
                <?= sprintf(__('Dernière connexion %s'), date('d/m/Y H:i', strtotime($user['last_login']))) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Formulaires -->
    <div style="display:flex;flex-direction:column;gap:20px;">

        <!-- Infos générales -->
        <div class="card">
            <div class="card-header"><h3 class="card-title"><?= __('Informations personnelles') ?></h3></div>
            <div class="card-body">
                <?php if (!empty($errorsInfo)): ?>
                <div class="alert alert-danger" style="margin-bottom:16px;">
                    <?php foreach ($errorsInfo as $e): ?><div><i class="fa-solid fa-circle-exclamation"></i> <?= e($e) ?></div><?php endforeach; ?>
                </div>
                <?php endif; ?>
                <form method="POST" action="index.php?page=profile&action=update_info">
                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                        <div class="form-group">
                            <label class="form-label"><?= __('Nom complet *') ?></label>
                            <input type="text" name="name" class="form-control"
                                   value="<?= e($user['name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><?= __('Email *') ?></label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= e($user['email']) ?>" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> <?= __('Enregistrer') ?>
                    </button>
                </form>
            </div>
        </div>

        <!-- Mot de passe -->
        <div class="card">
            <div class="card-header"><h3 class="card-title"><?= __('Changer le mot de passe') ?></h3></div>
            <div class="card-body">
                <?php if (!empty($errorsPass)): ?>
                <div class="alert alert-danger" style="margin-bottom:16px;">
                    <?php foreach ($errorsPass as $ep): ?><div><i class="fa-solid fa-circle-exclamation"></i> <?= e($ep) ?></div><?php endforeach; ?>
                </div>
                <?php endif; ?>
                <form method="POST" action="index.php?page=profile&action=change_password">
                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
                        <div class="form-group">
                            <label class="form-label"><?= __('Mot de passe actuel *') ?></label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><?= __('Nouveau mot de passe *') ?></label>
                            <input type="password" name="new_password" class="form-control"
                                   id="new-pass" oninput="checkStrength(this.value)" required>
                            <div id="strength-bar" style="height:4px;border-radius:2px;margin-top:6px;background:var(--border);overflow:hidden;">
                                <div id="strength-fill" style="height:100%;width:0;transition:.3s;border-radius:2px;"></div>
                            </div>
                            <small id="strength-label" style="font-size:.75rem;color:var(--text-muted);"></small>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><?= __('Confirmer *') ?></label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-warning">
                        <i class="fa-solid fa-key"></i> <?= __('Changer le mot de passe') ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function checkStrength(val) {
    const fill  = document.getElementById('strength-fill');
    const label = document.getElementById('strength-label');
    let score = 0;
    if (val.length >= 8)              score++;
    if (/[A-Z]/.test(val))           score++;
    if (/[0-9]/.test(val))           score++;
    if (/[^a-zA-Z0-9]/.test(val))   score++;

    const levels = [
        { color:'var(--danger)',  pct:'25%', txt:'<?= e(__('Très faible')) ?>' },
        { color:'var(--warning)', pct:'50%', txt:'<?= e(__('Faible')) ?>'      },
        { color:'#f0b429',        pct:'75%', txt:'<?= e(__('Moyen')) ?>'       },
        { color:'var(--success)', pct:'100%',txt:'<?= e(__('Fort')) ?>'        },
    ];
    const l = levels[Math.max(0, score-1)] || levels[0];
    fill.style.width      = val.length ? l.pct   : '0';
    fill.style.background = val.length ? l.color : 'var(--border)';
    label.textContent     = val.length ? l.txt   : '';
}
setTimeout(()=>{const el=document.getElementById('flash-alert');if(el)el.remove();},4000);
</script>