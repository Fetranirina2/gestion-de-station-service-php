<?php if (!empty($_SESSION['flash'])): $f=$_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="alert alert-<?= e($f['type']) ?> alert-dismissible" id="flash-alert"><i class="fa-solid <?= $f['type']==='success'?'fa-circle-check':'fa-circle-exclamation' ?>"></i> <?= e($f['message']) ?><button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button></div>
<?php endif; ?>
<div class="page-header">
    <div><h1 class="page-title"><i class="fa-solid fa-truck"></i> <?= __('Fournisseurs') ?></h1><p class="page-subtitle"><?= __('Gestion des fournisseurs et livraisons') ?></p></div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;"><a href="index.php?page=suppliers&action=deliveries" class="btn btn-outline"><i class="fa-solid fa-truck-fast"></i> <?= __('Livraisons') ?></a><a href="index.php?page=suppliers&action=create" class="btn btn-primary"><i class="fa-solid fa-plus"></i> <?= __('Nouveau fournisseur') ?></a></div>
</div>
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px 20px;">
        <form method="GET" action="index.php" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
            <input type="hidden" name="page" value="suppliers">
            <div style="flex:1;min-width:200px;"><label class="form-label"><?= __('Recherche') ?></label><input type="text" name="search" class="form-control" placeholder="<?= e(__('Nom, contact, téléphone…')) ?>" value="<?= e($filters['search']) ?>"></div>
            <div style="min-width:130px;"><label class="form-label"><?= __('Statut') ?></label><select name="is_active" class="form-control"><option value=""><?= __('Tous') ?></option><option value="1" <?= $filters['is_active']==='1'?'selected':''?>><?= __('Actif') ?></option><option value="0" <?= $filters['is_active']==='0'?'selected':''?>><?= __('Inactif') ?></option></select></div>
            <div><button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> <?= __('Filtrer') ?></button> <a href="index.php?page=suppliers" class="btn btn-outline"><i class="fa-solid fa-rotate-left"></i></a></div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header"><h3 class="card-title"><?= __('Liste des fournisseurs') ?></h3><span class="badge badge-primary"><?= number_format($total) ?> <?= __('fournisseur(s)') ?></span></div>
    <div class="table-responsive">
        <table class="table"><thead><tr><th><?= __('Nom') ?></th><th><?= __('Contact') ?></th><th><?= __('Téléphone') ?></th><th><?= __('Email') ?></th><th><?= __('Statut') ?></th><th><?= __('Actions') ?></th></tr></thead><tbody>
        <?php if(empty($suppliers)): ?><tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted);"><i class="fa-solid fa-truck" style="font-size:2rem;display:block;margin-bottom:8px;"></i><?= __('Aucun fournisseur') ?></td></tr>
        <?php else: foreach($suppliers as $s): ?>
        <tr><td><a href="index.php?page=suppliers&action=view&id=<?= $s['id'] ?>" style="font-weight:600;text-decoration:none;color:var(--primary);"><?= e($s['name']) ?></a></td><td><?= e($s['contact_name']??'—') ?></td><td><?= e($s['phone']??'—') ?></td><td><?= e($s['email']??'—') ?></td><td><?= $s['is_active']?'<span class="badge badge-success">'.__('Actif').'</span>':'<span class="badge badge-danger">'.__('Inactif').'</span>' ?></td>
        <td><div style="display:flex;gap:4px;"><a href="index.php?page=suppliers&action=view&id=<?= $s['id'] ?>" class="btn btn-sm btn-outline" title="<?= e(__('Voir')) ?>"><i class="fa-solid fa-eye"></i></a><a href="index.php?page=suppliers&action=edit&id=<?= $s['id'] ?>" class="btn btn-sm btn-outline" title="<?= e(__('Modifier')) ?>"><i class="fa-solid fa-pen-to-square"></i></a><form method="POST" action="index.php?page=suppliers&action=delete" style="display:inline">
    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">
    <input type="hidden" name="id" value="<?= $s['id'] ?>">
    <button type="submit" class="btn btn-sm btn-outline" data-confirm="<?= e(__('Supprimer ?')) ?>"><i class="fa-solid fa-trash"></i></button>
</form></div></td></tr>
        <?php endforeach; endif; ?>
        </tbody></table>
    </div>
    <?php if($totalPages>1): ?><div class="card-footer" style="justify-content:flex-end;">
        <?php for($i=1;$i<=$totalPages;$i++): ?><a href="index.php?page=suppliers&p=<?= $i ?>&search=<?= urlencode($filters['search']) ?>" class="btn btn-sm <?= $i===$page?'btn-primary':'btn-outline' ?>"><?= $i ?></a><?php endfor; ?>
    </div><?php endif; ?>
</div>
<script>setTimeout(()=>{const el=document.getElementById('flash-alert');if(el)el.remove();},4000);</script>
