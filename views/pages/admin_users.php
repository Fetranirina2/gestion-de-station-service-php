<?php if (!empty($_SESSION['flash'])): $f=$_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="alert alert-<?= e($f['type']) ?> alert-dismissible"><i class="fa-solid <?= $f['type']==='success'?'fa-circle-check':'fa-circle-exclamation' ?>"></i> <?= e($f['message']) ?><button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button></div>
<?php endif; ?>
<div class="page-header">
    <div><h1 class="page-title"><i class="fa-solid fa-users-gear"></i> <?= __('Gestion des utilisateurs') ?></h1><p class="page-subtitle"><?= __('Administration des comptes et rôles') ?></p></div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;"><a href="index.php?page=admin&action=logs" class="btn btn-outline"><i class="fa-solid fa-journal-whills"></i> <?= __('Journal d\'activité') ?></a><a href="index.php?page=admin&action=user_create" class="btn btn-primary"><i class="fa-solid fa-plus"></i> <?= __('Nouvel utilisateur') ?></a></div>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table"><thead><tr><th><?= __('Nom') ?></th><th><?= __('Email') ?></th><th><?= __('Téléphone') ?></th><th><?= __('Rôle') ?></th><th><?= __('Dernière connexion') ?></th><th><?= __('Statut') ?></th><th><?= __('Actions') ?></th></tr></thead><tbody>
        <?php foreach($users as $u): ?>
        <tr><td><strong><?= e($u['name']) ?></strong></td><td><?= e($u['email']) ?></td><td><?= e($u['phone']??'—') ?></td><td><span class="badge badge-<?= $u['role_name']==='admin'?'danger':($u['role_name']==='manager'?'warning':'primary') ?>"><?= e($u['role_label']??$u['role_name']) ?></span></td><td style="font-size:.85rem;color:var(--text-muted);"><?= $u['last_login']?date('d/m/Y H:i',strtotime($u['last_login'])):__('Jamais') ?></td>
        <td><?= $u['is_active']?'<span class="badge badge-success">'.__('Actif').'</span>':'<span class="badge badge-danger">'.__('Inactif').'</span>' ?></td>
        <td><div style="display:flex;gap:4px;"><a href="index.php?page=admin&action=user_edit&id=<?= $u['id'] ?>" class="btn btn-sm btn-outline"><i class="fa-solid fa-pen-to-square"></i></a><?php if((int)$u['id']!==(int)$_SESSION['user_id']): ?><form method="POST" action="index.php?page=admin&action=user_delete" style="display:inline" data-confirm-form="<?= e(__('Supprimer')) ?> <?= e($u['name']) ?> <?= e(__('?')) ?>"><input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>"><input type="hidden" name="id" value="<?= $u['id'] ?>"><button type="submit" class="btn btn-sm btn-outline"><i class="fa-solid fa-trash"></i></button></form><?php endif; ?></div></td></tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>
</div>
