<div class="page-header">
    <div><h1 class="page-title"><i class="fa-solid fa-journal-whills"></i> <?= __('Journal d\'activité') ?></h1><p class="page-subtitle"><?= __('Traçabilité des actions système') ?></p></div>
    <a href="index.php?page=admin&action=users" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> <?= __('Utilisateurs') ?></a>
</div>
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px 20px;">
        <form method="GET" action="index.php" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
            <input type="hidden" name="page" value="admin"><input type="hidden" name="action" value="logs">
            <div style="min-width:150px;"><label class="form-label"><?= __('Action') ?></label><select name="action_filter" class="form-control"><option value=""><?= __('Toutes') ?></option><?php foreach($actions as $a): ?><option value="<?= e($a) ?>" <?= $filters['action']===$a?'selected':'' ?>><?= e($a) ?></option><?php endforeach; ?></select></div>
            <div><label class="form-label"><?= __('Du') ?></label><input type="date" name="date_from" class="form-control" value="<?= e($filters['date_from']) ?>"></div>
            <div><label class="form-label"><?= __('Au') ?></label><input type="date" name="date_to" class="form-control" value="<?= e($filters['date_to']) ?>"></div>
            <div><button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> <?= __('Filtrer') ?></button> <a href="index.php?page=admin&action=logs" class="btn btn-outline"><i class="fa-solid fa-rotate-left"></i></a></div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header"><h3 class="card-title"><?= __('Journal') ?></h3><span class="badge badge-primary"><?= number_format($total) ?> <?= __('entrée(s)') ?></span></div>
    <div class="table-responsive">
        <table class="table"><thead><tr><th><?= __('Date') ?></th><th><?= __('Utilisateur') ?></th><th><?= __('Action') ?></th><th><?= __('Module') ?></th><th><?= __('Description') ?></th><th><?= __('IP') ?></th></tr></thead><tbody>
        <?php if(empty($logs)): ?><tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted);"><?= __('Aucune entrée') ?></td></tr>
        <?php else: foreach($logs as $l): ?>
        <tr><td style="font-size:.8rem;"><?= date('d/m/Y H:i:s',strtotime($l['created_at'])) ?></td><td style="font-size:.85rem;"><?= e($l['user_name']??'—') ?></td><td><code style="font-size:.75rem;"><?= e($l['action']) ?></code></td><td><?= e($l['module']??'—') ?></td><td style="font-size:.85rem;max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= e($l['description']??'—') ?></td><td style="font-size:.8rem;font-family:monospace;"><?= e($l['ip_address']??'—') ?></td></tr>
        <?php endforeach; endif; ?>
        </tbody></table>
    </div>
    <?php if($totalPages>1): ?><div class="card-footer" style="justify-content:flex-end;">
        <?php for($i=1;$i<=$totalPages;$i++): ?><a href="index.php?page=admin&action=logs&p=<?= $i ?>" class="btn btn-sm <?= $i===$page?'btn-primary':'btn-outline' ?>"><?= $i ?></a><?php endfor; ?>
    </div><?php endif; ?>
</div>
