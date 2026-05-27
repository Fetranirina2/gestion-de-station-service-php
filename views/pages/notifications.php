<?php
// views/pages/notifications.php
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
        <h1 class="page-title"><i class="fa-solid fa-bell"></i> Notifications
            <?php if ($unread > 0): ?>
            <span class="badge badge-danger" style="font-size:.7rem;vertical-align:middle;"><?= $unread ?></span>
            <?php endif; ?>
        </h1>
        <p class="page-subtitle"><?= __('Alertes et messages système') ?></p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <?php if ($unread > 0): ?>
        <form method="POST" action="index.php?page=notifications">
            <input type="hidden" name="_action" value="mark_all_read">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">
            <button type="submit" class="btn btn-outline"><i class="fa-solid fa-check-double"></i> <?= __('Tout marquer lu') ?></button>
        </form>
        <?php endif; ?>
        <?php if (!empty($notifications)): ?>
        <form method="POST" action="index.php?page=notifications"
              data-confirm-form="<?= e(__('Supprimer toutes les notifications ?')) ?>">
            <input type="hidden" name="_action" value="delete_all">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">
            <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash"></i> <?= __('Tout supprimer') ?></button>
        </form>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
    <?php if (empty($notifications)): ?>
        <div style="text-align:center;padding:60px;color:#9ca3af;">
            <i class="fa-solid fa-bell-slash" style="font-size:2.5rem;display:block;margin-bottom:12px;"></i>
            <?= __('Aucune notification') ?>
        </div>
    <?php else: ?>
        <?php
        $typeIcons = [
            'stock_alert' => ['fa-warehouse','warning'],
            'sale'        => ['fa-receipt',  'primary'],
            'system'      => ['fa-gear',     'purple'],
            'cash'        => ['fa-cash-register','success'],
        ];
        foreach ($notifications as $n):
            [$icon, $color] = $typeIcons[$n['type']] ?? ['fa-bell','primary'];
        ?>
        <div style="display:flex;align-items:flex-start;gap:16px;padding:16px 20px;
                    border-bottom:1px solid rgba(255,255,255,0.08);
                    background:<?= $n['is_read']?'transparent':'rgba(59,130,246,.06)' ?>;">             
            <div style="width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;
                        background:rgba(<?= $color==='warning'?'255,167,86':'72,128,255' ?>,.12);
                        flex-shrink:0;">
                <i class="fa-solid <?= $icon ?>" style="color:<?= $color==='warning'?'#f59e0b':($color==='success'?'#10B981':($color==='purple'?'#8b5cf6':'#4880FF')) ?>;"></i>
            </div>
            <div style="flex:1;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:4px;">
                    <strong style="font-size:.95rem;<?= $n['is_read']?'color:#9ca3af':'' ?>"><?= e($n['title']) ?></strong>
                    <span style="font-size:.75rem;color:#9ca3af;white-space:nowrap;">
                        <?= date('d/m/Y H:i', strtotime($n['created_at'])) ?>
                    </span>
                </div>
                <p style="margin:4px 0 0;font-size:.85rem;color:#9ca3af;"><?= e($n['message']) ?></p>
            </div>
            <div style="display:flex;gap:6px;flex-shrink:0;">
                <?php if (!$n['is_read']): ?>
                <form method="POST" action="index.php?page=notifications">
                    <input type="hidden" name="_action" value="mark_read">
                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">
                    <input type="hidden" name="id" value="<?= $n['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline" title="<?= e(__('Marquer lu')) ?>"><i class="fa-solid fa-check"></i></button>
                </form>
                <?php endif; ?>
                <form method="POST" action="index.php?page=notifications">
                    <input type="hidden" name="_action" value="delete">
                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">
                    <input type="hidden" name="id" value="<?= $n['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline" title="<?= e(__('Supprimer')) ?>"><i class="fa-solid fa-xmark"></i></button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
    </div>
    <?php if ($totalPages > 1): ?>
    <div class="card-footer" style="justify-content:flex-end;">
        <?php for ($i=1;$i<=$totalPages;$i++): ?>
        <a href="index.php?page=notifications&p=<?= $i ?>" class="btn btn-sm <?= $i===$page?'btn-primary':'btn-outline' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>
<script>setTimeout(()=>{const el=document.getElementById('flash-alert');if(el)el.remove();},4000);</script>
