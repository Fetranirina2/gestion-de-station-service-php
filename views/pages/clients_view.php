<?php if (!empty($_SESSION['flash'])): $f=$_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="alert alert-<?= e($f['type']) ?> alert-dismissible" id="flash-alert"><i class="fa-solid <?= $f['type']==='success'?'fa-circle-check':'fa-circle-exclamation' ?>"></i> <?= e($f['message']) ?><button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button></div>
<?php endif; ?>
<div class="page-header">
    <div><h1 class="page-title"><i class="fa-solid fa-user"></i> <?= e($client['name']) ?></h1><p class="page-subtitle"><?= e($client['company']??'Client particulier') ?></p></div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;"><a href="index.php?page=clients&action=edit&id=<?= $client['id'] ?>" class="btn btn-outline"><i class="fa-solid fa-pen-to-square"></i> Modifier</a><a href="index.php?page=clients" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Retour</a></div>
</div>
<div class="grid-2" style="margin-bottom:20px;">
    <div class="card"><div class="card-header"><h3 class="card-title">Informations</h3></div><div class="card-body">
        <div class="grid-2" style="gap:12px;font-size:.9rem;"><div><span class="text-muted">Téléphone :</span> <?= e($client['phone']??'—') ?></div><div><span class="text-muted">Email :</span> <?= e($client['email']??'—') ?></div><div><span class="text-muted">Société :</span> <?= e($client['company']??'—') ?></div><div><span class="text-muted">N° Fiscal :</span> <?= e($client['tax_id']??'—') ?></div><div><span class="text-muted">Limite crédit :</span> <?= formatMoney($client['credit_limit']??0) ?></div><div><span class="text-muted">Adresse :</span> <?= nl2br(e($client['address']??'—')) ?></div></div>
        <?php if($client['notes']): ?><p style="margin-top:12px;color:var(--text-muted);font-size:.85rem;"><?= nl2br(e($client['notes'])) ?></p><?php endif; ?>
    </div></div>
    <div class="card"><div class="card-header"><h3 class="card-title">Résumé financier</h3></div><div class="card-body">
        <?php $totalDebt = array_sum(array_map(fn($d)=>$d['remaining'],$debts)); $totalPaid = array_sum(array_map(fn($p)=>$p['amount'],$payments)); ?>
        <div class="grid-2" style="gap:16px;text-align:center;">
            <div style="padding:16px;background:rgba(239,56,38,.08);border-radius:10px;"><div style="font-size:1.5rem;font-weight:700;color:var(--danger);"><?= formatMoney($totalDebt) ?></div><div style="font-size:.8rem;color:var(--text-muted);">Dette totale</div></div>
            <div style="padding:16px;background:rgba(0,182,155,.08);border-radius:10px;"><div style="font-size:1.5rem;font-weight:700;color:var(--success);"><?= formatMoney($totalPaid) ?></div><div style="font-size:.8rem;color:var(--text-muted);">Total payé</div></div>
        </div>
    </div></div>
</div>
<div class="grid-2">
    <div class="card"><div class="card-header"><h3 class="card-title">Dettes</h3><span class="badge badge-primary"><?= count($debts) ?></span></div>
        <div class="table-responsive"><?php if(empty($debts)): ?><div style="text-align:center;padding:30px;color:var(--text-muted);">Aucune dette</div><?php else: ?>
        <table class="table"><thead><tr><th>Vente</th><th>Montant</th><th>Restant</th><th>Échéance</th><th>Statut</th></tr></thead><tbody>
        <?php foreach($debts as $d): ?>
        <tr><td><code><?= e($d['sale_ref']??'—') ?></code></td><td><?= formatMoney($d['amount']) ?></td><td><strong style="color:<?= $d['remaining']>0?'var(--danger)':'var(--success)' ?>"><?= formatMoney($d['remaining']) ?></strong></td><td><?= $d['due_date']?date('d/m/Y',strtotime($d['due_date'])):'—' ?></td><td><?php $st=['pending'=>'En attente','partial'=>'Partiel','paid'=>'Payé','overdue'=>'En retard']; ?><span class="badge badge-<?= $d['status']==='paid'?'success':($d['status']==='overdue'?'danger':'warning') ?>"><?= $st[$d['status']]??$d['status'] ?></span></td></tr>
        <?php endforeach; ?></tbody></table><?php endif; ?>
    </div></div>
    <div class="card"><div class="card-header"><h3 class="card-title">Paiements reçus</h3><span class="badge badge-success"><?= count($payments) ?></span><button class="btn btn-sm btn-primary" onclick="openModal('modal-payment')"><i class="fa-solid fa-plus"></i> Paiement</button></div>
        <div class="table-responsive"><?php if(empty($payments)): ?><div style="text-align:center;padding:30px;color:var(--text-muted);">Aucun paiement</div><?php else: ?>
        <table class="table"><thead><tr><th>Date</th><th>Montant</th><th>Méthode</th><th>Réf.</th><th>Par</th></tr></thead><tbody>
        <?php foreach($payments as $p): ?>
        <tr><td style="font-size:.85rem;"><?= date('d/m/Y H:i',strtotime($p['created_at'])) ?></td><td><strong><?= formatMoney($p['amount']) ?></strong></td><td><?= e($p['payment_method']) ?></td><td style="font-family:monospace;font-size:.85rem;"><?= e($p['reference']??'—') ?></td><td style="font-size:.85rem;"><?= e($p['user_name']??'—') ?></td></tr>
        <?php endforeach; ?></tbody></table><?php endif; ?>
    </div></div>
</div>
<!-- Modal paiement -->
<div class="modal-overlay" id="modal-payment" style="display:none;">
    <div class="modal" style="max-width:440px;">
        <div class="modal-header"><h3>Enregistrer un paiement</h3><button class="modal-close" onclick="closeModal('modal-payment')"><i class="fa-solid fa-xmark"></i></button></div>
        <form method="POST" action="index.php?page=clients&action=add_payment">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">
            <input type="hidden" name="client_id" value="<?= $client['id'] ?>">
            <div class="modal-body" style="display:flex;flex-direction:column;gap:14px;">
                <div class="form-group"><label class="form-label">Dette concernée</label><select name="debt_id" class="form-control"><option value="">— Paiement sans affectation —</option>
                    <?php foreach(array_filter($debts,fn($d)=>$d['remaining']>0) as $d): ?>
                    <option value="<?= $d['id'] ?>"><?= e($d['sale_ref']??'Dette #'.$d['id']) ?> — Restant: <?= formatMoney($d['remaining']) ?></option>
                    <?php endforeach; ?>
                </select></div>
                <div class="form-group"><label class="form-label">Montant (Ar) *</label><input type="number" name="amount" class="form-control" step="0.01" min="0.01" required></div>
                <div class="form-group"><label class="form-label">Méthode</label><select name="payment_method" class="form-control"><option value="cash">Espèces</option><option value="card">Carte</option><option value="transfer">Virement</option><option value="credit">Crédit</option></select></div>
                <div class="form-group"><label class="form-label">Référence</label><input type="text" name="reference" class="form-control" placeholder="N° reçu, chèque…"></div>
                <div class="form-group"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline" onclick="closeModal('modal-payment')">Annuler</button><button type="submit" class="btn btn-success"><i class="fa-solid fa-check"></i> Enregistrer le paiement</button></div>
        </form>
    </div>
</div>
<script>setTimeout(()=>{const el=document.getElementById('flash-alert');if(el)el.remove();},4000);</script>
