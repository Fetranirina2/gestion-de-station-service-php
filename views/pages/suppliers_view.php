<?php if (!empty($_SESSION['flash'])): $f=$_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="alert alert-<?= e($f['type']) ?> alert-dismissible" id="flash-alert"><i class="fa-solid <?= $f['type']==='success'?'fa-circle-check':'fa-circle-exclamation' ?>"></i> <?= e($f['message']) ?><button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button></div>
<?php endif; ?>
<div class="page-header">
    <div><h1 class="page-title"><i class="fa-solid fa-truck"></i> <?= e($supplier['name']) ?></h1><p class="page-subtitle"><?= e($supplier['contact_name']??'') ?></p></div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;"><a href="index.php?page=suppliers&action=edit&id=<?= $supplier['id'] ?>" class="btn btn-outline"><i class="fa-solid fa-pen-to-square"></i> <?= __('Modifier') ?></a><a href="index.php?page=suppliers" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> <?= __('Retour') ?></a></div>
</div>
<div class="grid-2" style="margin-bottom:20px;">
    <div class="card"><div class="card-header"><h3 class="card-title"><?= __('Informations') ?></h3></div><div class="card-body">
        <div class="grid-2" style="gap:12px;font-size:.9rem;">
            <div><span class="text-muted"><?= __('Contact :') ?></span> <?= e($supplier['contact_name']??'—') ?></div>
            <div><span class="text-muted"><?= __('Téléphone :') ?></span> <?= e($supplier['phone']??'—') ?></div>
            <div><span class="text-muted"><?= __('Email :') ?></span> <?= e($supplier['email']??'—') ?></div>
            <div><span class="text-muted"><?= __('N° Fiscal :') ?></span> <?= e($supplier['tax_id']??'—') ?></div>
        </div>
        <?php if($supplier['address']): ?><p style="margin-top:12px;"><span class="text-muted"><?= __('Adresse :') ?></span><br><?= nl2br(e($supplier['address'])) ?></p><?php endif; ?>
        <?php if($supplier['notes']): ?><p style="margin-top:8px;color:var(--text-muted);font-size:.85rem;"><?= nl2br(e($supplier['notes'])) ?></p><?php endif; ?>
    </div></div>
    <div class="card"><div class="card-header"><h3 class="card-title"><?= __('Nouvelle livraison') ?></h3></div>
        <div class="card-body">
            <form method="POST" action="index.php?page=suppliers&action=add_delivery">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">
                <input type="hidden" name="supplier_id" value="<?= $supplier['id'] ?>">
                <div style="display:flex;flex-direction:column;gap:12px;">
                    <div class="form-group"><label class="form-label"><?= __('Carburant *') ?></label><select name="fuel_product_id" class="form-control" required>
                        <option value=""><?= __('— Choisir —') ?></option>
                        <?php foreach($fuels as $f): ?><option value="<?= $f['id'] ?>"><?= e($f['name']) ?> (<?= formatMoney($f['unit_price']) ?>/L)</option><?php endforeach; ?>
                    </select></div>
                    <div class="grid-2" style="gap:12px;">
                        <div class="form-group"><label class="form-label"><?= __('Quantité (L) *') ?></label><input type="number" name="quantity_liters" class="form-control" step="0.01" min="0.01" required></div>
                        <div class="form-group"><label class="form-label"><?= __('Prix revient (Ar/L) *') ?></label><input type="number" name="unit_cost" class="form-control" step="0.001" min="0.001" required></div>
                    </div>
                    <div class="grid-2" style="gap:12px;">
                        <div class="form-group"><label class="form-label"><?= __('Référence *') ?></label><input type="text" name="reference" class="form-control" placeholder="<?= e(__('N° bon livraison')) ?>" required></div>
                        <div class="form-group"><label class="form-label"><?= __('Date livraison') ?></label><input type="date" name="delivery_date" class="form-control" value="<?= date('Y-m-d') ?>"></div>
                    </div>
                    <div class="form-group"><label class="form-label"><?= __('N° Facture') ?></label><input type="text" name="invoice_number" class="form-control" placeholder="<?= e(__('Optionnel')) ?>"></div>
                    <div class="form-group"><label class="form-label"><?= __('Notes') ?></label><textarea name="notes" class="form-control" rows="2"></textarea></div>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> <?= __('Enregistrer la livraison') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="card"><div class="card-header"><h3 class="card-title"><?= __('Historique des livraisons') ?></h3><span class="badge badge-primary"><?= count($deliveries) ?></span></div>
    <div class="table-responsive"><?php if(empty($deliveries)): ?><div style="text-align:center;padding:30px;color:var(--text-muted);"><?= __('Aucune livraison') ?></div><?php else: ?>
    <table class="table"><thead><tr><th><?= __('Date') ?></th><th><?= __('Carburant') ?></th><th><?= __('Référence') ?></th><th><?= __('Quantité') ?></th><th><?= __('Prix revient') ?></th><th><?= __('Total') ?></th><th><?= __('Facture') ?></th><th><?= __('Par') ?></th></tr></thead><tbody>
    <?php foreach($deliveries as $d): ?>
    <tr><td style="font-size:.85rem;"><?= date('d/m/Y',strtotime($d['delivery_date'])) ?></td><td><?= e($d['fuel_name']) ?></td><td style="font-family:monospace;font-size:.85rem;"><?= e($d['reference']) ?></td><td><strong><?= formatVolume($d['quantity_liters']) ?></strong></td><td><?= formatMoney($d['unit_cost']) ?>/L</td><td><?= formatMoney($d['total_cost']) ?></td><td><?= e($d['invoice_number']??'—') ?></td><td style="font-size:.85rem;"><?= e($d['user_name']??'—') ?></td></tr>
    <?php endforeach; ?></tbody></table><?php endif; ?>
</div></div>
<script>setTimeout(()=>{const el=document.getElementById('flash-alert');if(el)el.remove();},4000);</script>
