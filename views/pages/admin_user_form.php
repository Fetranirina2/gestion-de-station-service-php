<?php if (!empty($_SESSION['flash'])): $f=$_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="alert alert-<?= e($f['type']) ?> alert-dismissible"><i class="fa-solid <?= $f['type']==='success'?'fa-circle-check':'fa-circle-exclamation' ?>"></i> <?= e($f['message']) ?><button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button></div>
<?php endif; ?>
<div class="page-header">
    <div><h1 class="page-title"><i class="fa-solid fa-<?= $isEdit?'user-pen':'user-plus' ?>"></i> <?= $isEdit?__('Modifier l\'utilisateur'):__('Nouvel utilisateur') ?></h1></div>
    <a href="index.php?page=admin&action=users" class="btn btn-outline" style="flex-shrink:0;"><i class="fa-solid fa-arrow-left"></i> <?= __('Retour') ?></a>
</div>
<div class="card" style="max-width:600px;">
    <div class="card-body">
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">
            <div style="display:flex;flex-direction:column;gap:16px;">
                <div class="form-group"><label class="form-label"><?= __('Nom complet *') ?></label><input type="text" name="name" class="form-control <?= isset($errors['name'])?'is-invalid':'' ?>" value="<?= e($old['name']??'') ?>" required><?php if(isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?></div>
                <div class="grid-2" style="gap:12px;">
                    <div class="form-group"><label class="form-label"><?= __('Email *') ?></label><input type="email" name="email" class="form-control <?= isset($errors['email'])?'is-invalid':'' ?>" value="<?= e($old['email']??'') ?>" required><?php if(isset($errors['email'])): ?><div class="invalid-feedback"><?= e($errors['email']) ?></div><?php endif; ?></div>
                    <div class="form-group"><label class="form-label"><?= __('Téléphone') ?></label><input type="text" name="phone" class="form-control" value="<?= e($old['phone']??'') ?>"></div>
                </div>
                <!-- Avatar -->
                <div class="form-group">
                    <label class="form-label"><?= __('Avatar') ?></label>
                    <div style="display:flex;gap:12px;align-items:center;margin-top:4px;">
                        <div id="adminAvatarPreview" style="width:64px;height:64px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.5rem;font-weight:700;overflow:hidden;flex-shrink:0;<?php if (!empty($old['avatar'])): ?>background:var(--primary) url('<?= APP_URL ?>/<?= e($old['avatar']) ?>') center/cover no-repeat;<?php else: ?>background:var(--primary);<?php endif; ?>">
                            <?php if (empty($old['avatar'])): ?>
                            <i class="fa-solid fa-user"></i>
                            <?php endif; ?>
                        </div>
                        <div style="flex:1;">
                            <label class="btn btn-outline" style="font-size:.8rem;padding:4px 10px;cursor:pointer;">
                                <i class="fa-solid fa-camera"></i> Upload
                                <input type="file" name="avatar_upload" accept="image/jpeg,image/png,image/gif,image/webp" style="display:none;" onchange="previewAdminUpload(this)">
                            </label>
                            <span style="color:var(--text-muted);font-size:.8rem;margin-left:4px;"><?= __('ou avatar') ?></span>
                        </div>
                    </div>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:8px;">
                        <?php
                        $avatarFiles = glob('assets/images/avatars/avatar-*.svg');
                        if ($avatarFiles === false) $avatarFiles = [];
                        sort($avatarFiles);
                        foreach ($avatarFiles as $path):
                        ?>
                        <label style="cursor:pointer;width:40px;">
                            <input type="radio" name="avatar_preset" value="<?= e($path) ?>" style="display:none;" onchange="selectAdminPreset(this, '<?= APP_URL ?>/<?= e($path) ?>')">
                            <img src="<?= APP_URL ?>/<?= e($path) ?>" alt="Avatar" style="width:36px;height:36px;border-radius:50%;border:2px solid transparent;transition:all .2s;object-fit:cover;">
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <script>
                function previewAdminUpload(input) {
                    const preview = document.getElementById('adminAvatarPreview');
                    if (input.files && input.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            preview.style.background = "var(--primary) url('" + e.target.result + "') center/cover no-repeat";
                            preview.innerHTML = '';
                            document.querySelectorAll('input[name="avatar_preset"]').forEach(r => r.checked = false);
                            document.querySelectorAll('input[name="avatar_preset"] + img').forEach(i => i.style.borderColor = 'transparent');
                        };
                        reader.readAsDataURL(input.files[0]);
                    }
                }
                function selectAdminPreset(radio, src) {
                    const preview = document.getElementById('adminAvatarPreview');
                    preview.style.background = "var(--primary) url('" + src + "') center/cover no-repeat";
                    preview.innerHTML = '';
                    document.querySelectorAll('input[name="avatar_preset"] + img').forEach(i => i.style.borderColor = 'transparent');
                    radio.nextElementSibling.style.borderColor = 'var(--primary)';
                    const fileInput = document.querySelector('input[name="avatar_upload"]');
                    if (fileInput) fileInput.value = '';
                }
                </script>
                <div class="form-group"><label class="form-label"><?= __('Rôle *') ?></label><select name="role_id" class="form-control">
                    <?php foreach($roles as $r): ?><option value="<?= $r['id'] ?>" <?= ($old['role_id']??'')==$r['id']?'selected':'' ?>><?= e($r['label']) ?> (<?= e($r['name']) ?>)</option><?php endforeach; ?>
                </select></div>
                <div class="form-group"><label class="form-label"><?= __('Mot de passe') ?> <?= !$isEdit?'*':'' ?></label><input type="password" name="password" class="form-control <?= isset($errors['password'])?'is-invalid':'' ?>" placeholder="<?= $isEdit?e(__('Laisser vide pour conserver l\'actuel')):e(__('Minimum 6 caractères')) ?>" minlength="<?= $isEdit?'0':'6' ?>">
                <?php if(isset($errors['password'])): ?><div class="invalid-feedback"><?= e($errors['password']) ?></div><?php endif; ?>
                <small style="color:#9ca3af;font-size:.8rem;"><?= $isEdit?__('Laisser vide pour ne pas changer.'):'' ?></small></div>
                <?php if($isEdit): ?>
                <div class="form-group"><label class="toggle-switch"><input type="checkbox" name="is_active" value="1" <?= ($old['is_active']??1)?'checked':'' ?>><span class="toggle-slider"></span><span class="toggle-label"><?= __('Compte actif') ?></span></label></div>
                <?php endif; ?>
                <div class="form-actions"><a href="index.php?page=admin&action=users" class="btn btn-outline"><?= __('Annuler') ?></a><button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> <?= $isEdit?__('Enregistrer'):__('Créer l\'utilisateur') ?></button></div>
            </div>
        </form>
    </div>
</div>

