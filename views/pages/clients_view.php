<?php if (!empty($_SESSION['flash'])): $f=$_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="alert alert-<?= e($f['type']) ?> alert-dismissible" id="flash-alert"><i class="fa-solid <?= $f['type']==='success'?'fa-circle-check':'fa-circle-exclamation' ?>"></i> <?= e($f['message']) ?><button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button></div>
<?php endif; ?>
<div class="page-header">
    <div><h1 class="page-title"><i class="fa-solid fa-user"></i> <?= e($client['name']) ?></h1><p class="page-subtitle"><?= e($client['company']??__('Client particulier')) ?></p></div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;"><a href="index.php?page=clients&action=edit&id=<?= $client['id'] ?>" class="btn btn-outline"><i class="fa-solid fa-pen-to-square"></i> <?= __('Modifier') ?></a><a href="index.php?page=clients" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> <?= __('Retour') ?></a></div>
</div>
<div class="grid-2" style="margin-bottom:20px;">
    <div class="card"><div class="card-header"><h3 class="card-title"><?= __('Informations') ?></h3></div><div class="card-body">
        <div class="grid-2" style="gap:12px;font-size:.9rem;"><div><span class="text-muted"><?= __('Téléphone :') ?></span> <?= e($client['phone']??'—') ?></div><div><span class="text-muted"><?= __('Email :') ?></span> <?= e($client['email']??'—') ?></div><div><span class="text-muted"><?= __('Société :') ?></span> <?= e($client['company']??'—') ?></div><div><span class="text-muted"><?= __('N° Fiscal :') ?></span> <?= e($client['tax_id']??'—') ?></div><div><span class="text-muted"><?= __('Limite crédit :') ?></span> <?= formatMoney($client['credit_limit']??0) ?></div><div><span class="text-muted"><?= __('Adresse :') ?></span> <?= nl2br(e($client['address']??'—')) ?></div></div>
        <?php if($client['notes']): ?><p style="margin-top:12px;color:var(--text-muted);font-size:.85rem;"><?= nl2br(e($client['notes'])) ?></p><?php endif; ?>
    </div></div>
    <div class="card"><div class="card-header"><h3 class="card-title"><?= __('Résumé financier') ?></h3></div><div class="card-body">
        <?php $totalDebt = array_sum(array_map(fn($d)=>$d['remaining'],$debts)); $totalPaid = array_sum(array_map(fn($p)=>$p['amount'],$payments)); ?>
        <div class="grid-2" style="gap:16px;text-align:center;">
            <div style="padding:16px;background:rgba(239,56,38,.08);border-radius:10px;"><div style="font-size:1.5rem;font-weight:700;color:var(--danger);"><?= formatMoney($totalDebt) ?></div><div style="font-size:.8rem;color:var(--text-muted);"><?= __('Dette totale') ?></div></div>
            <div style="padding:16px;background:rgba(0,182,155,.08);border-radius:10px;"><div style="font-size:1.5rem;font-weight:700;color:var(--success);"><?= formatMoney($totalPaid) ?></div><div style="font-size:.8rem;color:var(--text-muted);"><?= __('Total payé') ?></div></div>
        </div>
    </div></div>
</div>
<div class="grid-2">
    <div class="card"><div class="card-header"><h3 class="card-title"><?= __('Dettes') ?></h3><span class="badge badge-primary"><?= count($debts) ?></span></div>
        <div class="table-responsive"><?php if(empty($debts)): ?><div style="text-align:center;padding:30px;color:var(--text-muted);"><?= __('Aucune dette') ?></div><?php else: ?>
        <table class="table"><thead><tr><th><?= __('Vente') ?></th><th><?= __('Montant') ?></th><th><?= __('Restant') ?></th><th><?= __('Échéance') ?></th><th><?= __('Statut') ?></th></tr></thead><tbody>
        <?php foreach($debts as $d): ?>
        <tr><td><code><?= e($d['sale_ref']??'—') ?></code></td><td><?= formatMoney($d['amount']) ?></td><td><strong style="color:<?= $d['remaining']>0?'var(--danger)':'var(--success)' ?>"><?= formatMoney($d['remaining']) ?></strong></td><td><?= $d['due_date']?date('d/m/Y',strtotime($d['due_date'])):'—' ?></td><td><?php $st=['pending'=>'En attente','partial'=>'Partiel','paid'=>'Payé','overdue'=>'En retard']; ?><span class="badge badge-<?= $d['status']==='paid'?'success':($d['status']==='overdue'?'danger':'warning') ?>"><?= __($st[$d['status']]??$d['status']) ?></span></td></tr>
        <?php endforeach; ?></tbody></table><?php endif; ?>
    </div></div>
    <div class="card"><div class="card-header"><h3 class="card-title"><?= __('Paiements reçus') ?></h3><span class="badge badge-success"><?= count($payments) ?></span><button class="btn btn-sm btn-primary" onclick="openModal('modal-payment')"><i class="fa-solid fa-plus"></i> <?= __('Paiement') ?></button></div>
        <div class="table-responsive"><?php if(empty($payments)): ?><div style="text-align:center;padding:30px;color:var(--text-muted);"><?= __('Aucun paiement') ?></div><?php else: ?>
        <table class="table"><thead><tr><th><?= __('Date') ?></th><th><?= __('Montant') ?></th><th><?= __('Méthode') ?></th><th><?= __('Réf.') ?></th><th><?= __('Par') ?></th></tr></thead><tbody>
        <?php foreach($payments as $p): ?>
        <tr><td style="font-size:.85rem;"><?= date('d/m/Y H:i',strtotime($p['created_at'])) ?></td><td><strong><?= formatMoney($p['amount']) ?></strong></td><td><?= e($p['payment_method']) ?></td><td style="font-family:monospace;font-size:.85rem;"><?= e($p['reference']??'—') ?></td><td style="font-size:.85rem;"><?= e($p['user_name']??'—') ?></td></tr>
        <?php endforeach; ?></tbody></table><?php endif; ?>
    </div></div>
</div>
<!-- Modal paiement -->
<div class="modal-overlay" id="modal-payment" style="display:none;">
    <div class="modal" style="max-width:440px;">
        <div class="modal-header"><h3><?= __('Enregistrer un paiement') ?></h3><button class="modal-close" onclick="closeModal('modal-payment')"><i class="fa-solid fa-xmark"></i></button></div>
        <form method="POST" action="index.php?page=clients&action=add_payment">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">
            <input type="hidden" name="client_id" value="<?= $client['id'] ?>">
            <div class="modal-body" style="display:flex;flex-direction:column;gap:14px;">
                <div class="form-group"><label class="form-label"><?= __('Dette concernée') ?></label><select name="debt_id" class="form-control"><option value=""><?= __('— Paiement sans affectation —') ?></option>
                    <?php foreach(array_filter($debts,fn($d)=>$d['remaining']>0) as $d): ?>
                    <option value="<?= $d['id'] ?>"><?= e($d['sale_ref']??'Dette #'.$d['id']) ?> — Restant: <?= formatMoney($d['remaining']) ?></option>
                    <?php endforeach; ?>
                </select></div>
                <div class="form-group"><label class="form-label"><?= __('Montant (Ar) *') ?></label><input type="number" name="amount" class="form-control" step="0.01" min="0.01" required></div>
                <div class="form-group"><label class="form-label"><?= __('Méthode') ?></label><select name="payment_method" class="form-control"><option value="cash"><?= __('Espèces') ?></option><option value="card"><?= __('Carte') ?></option><option value="transfer"><?= __('Virement') ?></option><option value="credit"><?= __('Crédit') ?></option></select></div>
                <div class="form-group"><label class="form-label"><?= __('Référence') ?></label><input type="text" name="reference" class="form-control" placeholder="<?= e(__('N° reçu, chèque…')) ?>"></div>
                <div class="form-group"><label class="form-label"><?= __('Notes') ?></label><textarea name="notes" class="form-control" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline" onclick="closeModal('modal-payment')"><?= __('Annuler') ?></button><button type="submit" class="btn btn-success"><i class="fa-solid fa-check"></i> <?= __('Enregistrer le paiement') ?></button></div>
        </form>
    </div>
</div>
<script>setTimeout(()=>{const el=document.getElementById('flash-alert');if(el)el.remove();},4000);</script>
