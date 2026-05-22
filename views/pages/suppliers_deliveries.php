<?php if (!empty($_SESSION['flash'])): $f=$_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="alert alert-<?= e($f['type']) ?> alert-dismissible" id="flash-alert"><i class="fa-solid <?= $f['type']==='success'?'fa-circle-check':'fa-circle-exclamation' ?>"></i> <?= e($f['message']) ?><button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button></div>
<?php endif; ?>
<div class="page-header">
    <div><h1 class="page-title"><i class="fa-solid fa-truck-fast"></i> <?= __('Livraisons') ?></h1><p class="page-subtitle"><?= __('Historique des livraisons carburant') ?></p></div>
    <a href="index.php?page=suppliers" class="btn btn-outline" style="flex-shrink:0;"><i class="fa-solid fa-arrow-left"></i> <?= __('Fournisseurs') ?></a>
</div>
<div class="card"><div class="card-header"><h3 class="card-title"><?= __('Toutes les livraisons') ?></h3><span class="badge badge-primary"><?= number_format($total) ?> <?= __('livraison(s)') ?></span></div>
    <div class="table-responsive">
        <table class="table"><thead><tr><th><?= __('Date') ?></th><th><?= __('Fournisseur') ?></th><th><?= __('Carburant') ?></th><th><?= __('Réf.') ?></th><th><?= __('Qté') ?></th><th><?= __('Coût unit.') ?></th><th><?= __('Total') ?></th><th><?= __('Facture') ?></th><th><?= __('Par') ?></th></tr></thead><tbody>
        <?php if(empty($deliveries)): ?><tr><td colspan="9" style="text-align:center;padding:40px;color:var(--text-muted);"><i class="fa-solid fa-truck-fast" style="font-size:2rem;display:block;margin-bottom:8px;"></i><?= __('Aucune livraison') ?></td></tr>
        <?php else: foreach($deliveries as $d): ?>
        <tr><td style="font-size:.85rem;"><?= date('d/m/Y',strtotime($d['delivery_date'])) ?></td><td><a href="index.php?page=suppliers&action=view&id=<?= $d['supplier_id'] ?>" style="color:var(--primary);text-decoration:none;"><?= e($d['supplier_name']) ?></a></td><td><?= e($d['fuel_name']) ?></td><td style="font-family:monospace;font-size:.85rem;"><?= e($d['reference']) ?></td><td><strong><?= formatVolume($d['quantity_liters']) ?></strong></td><td><?= formatMoney($d['unit_cost']) ?>/L</td><td><?= formatMoney($d['total_cost']) ?></td><td><?= e($d['invoice_number']??'—') ?></td><td style="font-size:.85rem;"><?= e($d['user_name']??'—') ?></td></tr>
        <?php endforeach; endif; ?>
        </tbody></table>
    </div>
    <?php if($totalPages>1): ?><div class="card-footer" style="justify-content:flex-end;">
        <?php for($i=1;$i<=$totalPages;$i++): ?><a href="index.php?page=suppliers&action=deliveries&p=<?= $i ?>" class="btn btn-sm <?= $i===$page?'btn-primary':'btn-outline' ?>"><?= $i ?></a><?php endfor; ?>
    </div><?php endif; ?>
</div>
<script>setTimeout(()=>{const el=document.getElementById('flash-alert');if(el)el.remove();},4000);</script>
