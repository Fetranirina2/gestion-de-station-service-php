<?php if (!empty($_SESSION['flash'])): $f=$_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="alert alert-<?= e($f['type']) ?> alert-dismissible"><i class="fa-solid <?= $f['type']==='success'?'fa-circle-check':'fa-circle-exclamation' ?>"></i> <?= e($f['message']) ?><button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button></div>
<?php endif; ?>
<div class="page-header">
    <div><h1 class="page-title"><i class="fa-solid fa-<?= $isEdit?'pen-to-square':'plus-circle' ?>"></i> <?= $isEdit?__('Modifier le fournisseur'):__('Nouveau fournisseur') ?></h1><p class="page-subtitle"><?= $isEdit?__('Modification de « ').e($supplier['name']).__(' »'):__('Ajouter un fournisseur') ?></p></div>
    <a href="index.php?page=suppliers" class="btn btn-outline" style="flex-shrink:0;"><i class="fa-solid fa-arrow-left"></i> <?= __('Retour') ?></a>
</div>
<?php if (!empty($errors['global'])): ?><div class="alert alert-danger"><?= e($errors['global']) ?></div><?php endif; ?>
<div class="card" style="max-width:700px;">
    <div class="card-body">
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">
            <div class="grid-2" style="gap:16px;">
                <div class="form-group"><label class="form-label"><?= __('Nom') ?> *</label><input type="text" name="name" class="form-control <?= isset($errors['name'])?'is-invalid':'' ?>" value="<?= e($old['name']??'') ?>" required><?php if(isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?></div>
                <div class="form-group"><label class="form-label"><?= __('Personne contact') ?></label><input type="text" name="contact_name" class="form-control" value="<?= e($old['contact_name']??'') ?>"></div>
                <div class="form-group"><label class="form-label"><?= __('Téléphone') ?></label><input type="text" name="phone" class="form-control" value="<?= e($old['phone']??'') ?>"></div>
                <div class="form-group"><label class="form-label"><?= __('Email') ?></label><input type="email" name="email" class="form-control <?= isset($errors['email'])?'is-invalid':'' ?>" value="<?= e($old['email']??'') ?>"><?php if(isset($errors['email'])): ?><div class="invalid-feedback"><?= e($errors['email']) ?></div><?php endif; ?></div>
                <div class="form-group"><label class="form-label"><?= __('N° Fiscal') ?></label><input type="text" name="tax_id" class="form-control" value="<?= e($old['tax_id']??'') ?>"></div>
                <div></div>
            </div>
            <div class="form-group"><label class="form-label"><?= __('Adresse') ?></label><textarea name="address" class="form-control" rows="2"><?= e($old['address']??'') ?></textarea></div>
            <div class="form-group"><label class="form-label"><?= __('Notes') ?></label><textarea name="notes" class="form-control" rows="2"><?= e($old['notes']??'') ?></textarea></div>
            <?php if($isEdit): ?>
            <div class="form-group"><label class="toggle-switch"><input type="checkbox" name="is_active" value="1" <?= ($old['is_active']??1)?'checked':'' ?>><span class="toggle-slider"></span><span class="toggle-label"><?= __('Fournisseur actif') ?></span></label></div>
            <?php endif; ?>
            <div class="form-actions" style="margin-top:20px;"><a href="index.php?page=suppliers" class="btn btn-outline"><?= __('Annuler') ?></a><button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> <?= $isEdit?__('Enregistrer'):__('Créer') ?></button></div>
        </form>
    </div>
</div>

