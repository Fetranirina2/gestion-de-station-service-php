<?php if (!empty($_SESSION['flash'])): $f=$_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="alert alert-<?= e($f['type']) ?> alert-dismissible"><i class="fa-solid <?= $f['type']==='success'?'fa-circle-check':'fa-circle-exclamation' ?>"></i> <?= e($f['message']) ?><button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button></div>
<?php endif; ?>
<div class="page-header">
    <div><h1 class="page-title"><i class="fa-solid fa-<?= $isEdit?'user-pen':'user-plus' ?>"></i> <?= $isEdit?'Modifier l\'utilisateur':'Nouvel utilisateur' ?></h1></div>
    <a href="index.php?page=admin&action=users" class="btn btn-outline" style="flex-shrink:0;"><i class="fa-solid fa-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:600px;">
    <div class="card-body">
        <form method="POST" action="">
            <div style="display:flex;flex-direction:column;gap:16px;">
                <div class="form-group"><label class="form-label">Nom complet *</label><input type="text" name="name" class="form-control <?= isset($errors['name'])?'is-invalid':'' ?>" value="<?= e($old['name']??'') ?>" required><?php if(isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?></div>
                <div class="grid-2" style="gap:12px;">
                    <div class="form-group"><label class="form-label">Email *</label><input type="email" name="email" class="form-control <?= isset($errors['email'])?'is-invalid':'' ?>" value="<?= e($old['email']??'') ?>" required><?php if(isset($errors['email'])): ?><div class="invalid-feedback"><?= e($errors['email']) ?></div><?php endif; ?></div>
                    <div class="form-group"><label class="form-label">Téléphone</label><input type="text" name="phone" class="form-control" value="<?= e($old['phone']??'') ?>"></div>
                </div>
                <div class="form-group"><label class="form-label">Rôle *</label><select name="role_id" class="form-control">
                    <?php foreach($roles as $r): ?><option value="<?= $r['id'] ?>" <?= ($old['role_id']??'')==$r['id']?'selected':'' ?>><?= e($r['label']) ?> (<?= e($r['name']) ?>)</option><?php endforeach; ?>
                </select></div>
                <div class="form-group"><label class="form-label">Mot de passe <?= !$isEdit?'*':'' ?></label><input type="password" name="password" class="form-control <?= isset($errors['password'])?'is-invalid':'' ?>" placeholder="<?= $isEdit?'Laisser vide pour conserver l\'actuel':'Minimum 6 caractères' ?>" minlength="<?= $isEdit?'0':'6' ?>">
                <?php if(isset($errors['password'])): ?><div class="invalid-feedback"><?= e($errors['password']) ?></div><?php endif; ?>
                <small style="color:#9ca3af;font-size:.8rem;"><?= $isEdit?'Laisser vide pour ne pas changer.':'' ?></small></div>
                <?php if($isEdit): ?>
                <div class="form-group"><label class="toggle-switch"><input type="checkbox" name="is_active" value="1" <?= ($old['is_active']??1)?'checked':'' ?>><span class="toggle-slider"></span><span class="toggle-label">Compte actif</span></label></div>
                <?php endif; ?>
                <div class="form-actions"><a href="index.php?page=admin&action=users" class="btn btn-outline">Annuler</a><button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> <?= $isEdit?'Enregistrer':'Créer l\'utilisateur' ?></button></div>
            </div>
        </form>
    </div>
</div>

