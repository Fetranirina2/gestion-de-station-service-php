<?php
// views/pages/profile.php
// Variable : $user (array depuis AuthController::profile())
?>
<?php if (!empty($_SESSION['flash'])): $flash=$_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible" id="flash-alert">
    <i class="fa-solid <?= $flash['type']==='success'?'fa-circle-check':'fa-circle-exclamation' ?>"></i>
    <?= e($flash['message']) ?>
    <button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
</div>
<?php endif; ?>

<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-user-circle"></i> Mon profil</h1>
        <p class="page-subtitle">Gérer vos informations et mot de passe</p>
    </div>
</div>

<div class="profile-grid" style="display:grid;grid-template-columns:280px 1fr;gap:24px;align-items:start;">

    <!-- Carte identité -->
    <div class="card" style="text-align:center;padding:30px 20px;">
        <div style="width:80px;height:80px;border-radius:50%;background:var(--primary);
                    display:flex;align-items:center;justify-content:center;
                    font-size:2rem;color:#fff;font-weight:700;margin:0 auto 16px;">
            <?= mb_strtoupper(mb_substr($user['name'],0,1)) ?>
        </div>
        <h3 style="margin:0 0 4px;font-size:1.1rem;"><?= e($user['name']) ?></h3>
        <p style="color:var(--text-muted);font-size:.85rem;margin:0 0 12px;"><?= e($user['email']) ?></p>
        <span class="badge badge-primary"><?= e($user['role_name'] ?? 'Utilisateur') ?></span>
        <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border);
                    text-align:left;font-size:.82rem;color:var(--text-muted);">
            <p style="margin:4px 0;"><i class="fa-solid fa-calendar" style="width:16px;"></i>
                Membre depuis <?= date('M Y', strtotime($user['created_at'])) ?></p>
            <?php if (!empty($user['last_login'])): ?>
            <p style="margin:4px 0;"><i class="fa-solid fa-clock" style="width:16px;"></i>
                Dernière connexion <?= date('d/m/Y H:i', strtotime($user['last_login'])) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Formulaires -->
    <div style="display:flex;flex-direction:column;gap:20px;">

        <!-- Infos générales -->
        <div class="card">
            <div class="card-header"><h3 class="card-title">Informations personnelles</h3></div>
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
                            <label class="form-label">Nom complet *</label>
                            <input type="text" name="name" class="form-control"
                                   value="<?= e($user['name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= e($user['email']) ?>" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Enregistrer
                    </button>
                </form>
            </div>
        </div>

        <!-- Mot de passe -->
        <div class="card">
            <div class="card-header"><h3 class="card-title">Changer le mot de passe</h3></div>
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
                            <label class="form-label">Mot de passe actuel *</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nouveau mot de passe *</label>
                            <input type="password" name="new_password" class="form-control"
                                   id="new-pass" oninput="checkStrength(this.value)" required>
                            <div id="strength-bar" style="height:4px;border-radius:2px;margin-top:6px;background:var(--border);overflow:hidden;">
                                <div id="strength-fill" style="height:100%;width:0;transition:.3s;border-radius:2px;"></div>
                            </div>
                            <small id="strength-label" style="font-size:.75rem;color:var(--text-muted);"></small>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Confirmer *</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-warning">
                        <i class="fa-solid fa-key"></i> Changer le mot de passe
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
        { color:'var(--danger)',  pct:'25%', txt:'Très faible' },
        { color:'var(--warning)', pct:'50%', txt:'Faible'      },
        { color:'#f0b429',        pct:'75%', txt:'Moyen'       },
        { color:'var(--success)', pct:'100%',txt:'Fort'        },
    ];
    const l = levels[Math.max(0, score-1)] || levels[0];
    fill.style.width      = val.length ? l.pct   : '0';
    fill.style.background = val.length ? l.color : 'var(--border)';
    label.textContent     = val.length ? l.txt   : '';
}
setTimeout(()=>{const el=document.getElementById('flash-alert');if(el)el.remove();},4000);
</script>