<?php
// views/pages/closing.php
// Variables : $todayStats, $alreadyClosed, $todayClosing, $history
?>
<?php if (!empty($_SESSION['flash'])): $flash = $_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible" id="flash-alert">
    <i class="fa-solid <?= $flash['type']==='success'?'fa-circle-check':'fa-circle-exclamation' ?>"></i>
    <?= e($flash['message']) ?>
    <button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
</div>
<?php endif; ?>

<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-cash-register"></i> <?= __('Clôture journalière') ?></h1>
        <p class="page-subtitle"><?= __('Récapitulatif et fermeture de la journée') ?></p>
    </div>
</div>

<!-- Stats du jour -->
<div class="stats-grid stats-grid-3" style="margin-bottom:24px;">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(59,130,246,.12);color:#4880FF"><i class="fa-solid fa-receipt"></i></div>
        <div class="stat-info">
            <p class="stat-label"><?= __('Ventes aujourd\'hui') ?></p>
            <h3 class="stat-value"><?= number_format($todayStats['count'] ?? 0) ?></h3>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(16,185,129,.12);color:#10B981"><i class="fa-solid fa-coins"></i></div>
        <div class="stat-info">
            <p class="stat-label"><?= __('Chiffre d\'affaires') ?></p>
            <h3 class="stat-value"><?= formatMoney($todayStats['revenue'] ?? 0) ?></h3>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(139,92,246,.12);color:#8b5cf6"><i class="fa-solid fa-droplet"></i></div>
        <div class="stat-info">
            <p class="stat-label"><?= __('Volume distribué') ?></p>
            <h3 class="stat-value"><?= formatVolume($todayStats['volume'] ?? 0) ?></h3>
        </div>
    </div>
</div>

<!-- Répartition par paiement -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-header"><h3 class="card-title"><?= __('Répartition par mode de paiement') ?></h3></div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px">
            <div style="text-align:center;padding:12px;background:rgba(16,185,129,.08);border-radius:10px">
                <div style="font-size:.8rem;color:#9ca3af"><?= __('Espèces') ?></div>
                <div style="font-size:1.1rem;font-weight:700;color:#10B981"><?= formatMoney($todayStats['cash_total'] ?? 0) ?></div>
            </div>
            <div style="text-align:center;padding:12px;background:rgba(59,130,246,.08);border-radius:10px">
                <div style="font-size:.8rem;color:#9ca3af"><?= __('Carte') ?></div>
                <div style="font-size:1.1rem;font-weight:700;color:#4880FF"><?= formatMoney($todayStats['card_total'] ?? 0) ?></div>
            </div>
            <div style="text-align:center;padding:12px;background:rgba(139,92,246,.08);border-radius:10px">
                <div style="font-size:.8rem;color:#9ca3af"><?= __('Virement') ?></div>
                <div style="font-size:1.1rem;font-weight:700;color:#8b5cf6"><?= formatMoney($todayStats['transfer_total'] ?? 0) ?></div>
            </div>
            <div style="text-align:center;padding:12px;background:rgba(249,115,22,.08);border-radius:10px">
                <div style="font-size:.8rem;color:#9ca3af"><?= __('Crédit') ?></div>
                <div style="font-size:1.1rem;font-weight:700;color:#f97316"><?= formatMoney($todayStats['credit_total'] ?? 0) ?></div>
            </div>
        </div>
    </div>
</div>

<?php if ($alreadyClosed && $todayClosing): ?>
<!-- Déjà clôturé -->
<div class="card" style="margin-bottom:20px;border-color:rgba(16,185,129,0.3)">
    <div class="card-header">
        <h3 class="card-title" style="color:#10B981"><i class="fa-solid fa-circle-check"></i> <?= __('Journée déjà clôturée') ?></h3>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px">
            <div>
                <div style="font-size:.8rem;color:#9ca3af"><?= __('Espèces attendues') ?></div>
                <div style="font-weight:600"><?= formatMoney($todayClosing['cash_amount'] ?? 0) ?></div>
            </div>
            <div>
                <div style="font-size:.8rem;color:#9ca3af"><?= __('Espèces comptées') ?></div>
                <div style="font-weight:600"><?= formatMoney($todayClosing['cash_counted'] ?? 0) ?></div>
            </div>
            <div>
                <div style="font-size:.8rem;color:#9ca3af"><?= __('Écart') ?></div>
                <div style="font-weight:700;color:<?= ($todayClosing['cash_difference'] ?? 0) >= 0 ? '#10B981' : '#ef4444' ?>">
                    <?= ($todayClosing['cash_difference'] ?? 0) >= 0 ? '+' : '' ?><?= formatMoney($todayClosing['cash_difference'] ?? 0) ?>
                </div>
            </div>
        </div>
        <?php if (!empty($todayClosing['notes'])): ?>
        <div style="margin-top:12px;padding-top:12px;border-top:1px solid rgba(255,255,255,0.06)">
            <div style="font-size:.8rem;color:#9ca3af"><?= __('Notes') ?></div>
            <div style="font-size:.9rem"><?= e($todayClosing['notes']) ?></div>
        </div>
        <?php endif; ?>
        <div style="margin-top:12px;font-size:.8rem;color:#9ca3af">
            <?= __('Clôturé par') ?> <strong><?= e($todayClosing['user_name'] ?? '—') ?></strong>
            — <?= date('d/m/Y H:i', strtotime($todayClosing['created_at'])) ?>
        </div>
        <div style="margin-top:16px;padding-top:12px;border-top:1px solid rgba(255,255,255,0.06);text-align:right">
            <form method="POST" action="index.php?page=closing&action=reopen" style="display:inline"
                  data-confirm-form="<?= e(__('Réouvrir la journée ? Les données de clôture seront supprimées.')) ?>">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
                <button type="submit" class="btn btn-outline" style="color:#f97316;border-color:rgba(249,115,22,0.3)">
                    <i class="fa-solid fa-lock-open"></i> <?= __('Réouvrir la journée') ?>
                </button>
            </form>
        </div>
    </div>
</div>
<?php else: ?>
<!-- Formulaire de clôture -->
<div class="card" style="margin-bottom:20px">
    <div class="card-header"><h3 class="card-title"><i class="fa-solid fa-calculator"></i> <?= __('Clôturer la journée') ?></h3></div>
    <div class="card-body">
        <?php if (($todayStats['count'] ?? 0) == 0): ?>
        <div class="alert alert-warning" style="margin-bottom:16px">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <?= __('Aucune vente enregistrée aujourd\'hui. Vous pouvez tout de même clôturer.') ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=closing&action=perform">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <div style="background:rgba(255,255,255,0.04);border-radius:10px;padding:16px">
                        <div style="font-size:.85rem;color:#9ca3af;margin-bottom:12px"><?= __('Détails espèces') ?></div>
                        <div class="form-group">
                            <label class="form-label"><?= __('Montant espèces attendu (calculé)') ?></label>
                            <div class="form-control" style="background:rgba(255,255,255,0.04);cursor:not-allowed;display:flex;align-items:center;height:36px;padding:0 10px;border-radius:6px;font-weight:600"><?= formatMoney($todayStats['cash_total'] ?? 0) ?></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><?= __('Montant espèces compté physiquement') ?> <span style="color:#ef4444">*</span></label>
                            <input type="number" name="cash_counted" class="form-control" step="0.01" min="0"
                                   value="<?= e($todayStats['cash_total'] ?? '0') ?>"
                                   oninput="calcDiff(this.value)" required
                                   style="height:36px;font-size:1rem;font-weight:600;padding:0 10px;border-radius:6px">
                        </div>
                        <div class="form-group" style="margin-top:4px">
                            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 12px;background:rgba(255,255,255,0.04);border-radius:6px">
                                <span style="font-size:.85rem;color:#9ca3af"><?= __('Écart') ?></span>
                                <span id="cash-diff" style="font-weight:700;font-size:1.1rem;color:#10B981">0,00 Ar</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <div style="background:rgba(255,255,255,0.04);border-radius:10px;padding:16px;height:100%">
                        <div style="font-size:.85rem;color:#9ca3af;margin-bottom:12px"><?= __('Informations complémentaires') ?></div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px">
                            <div>
                                <div style="font-size:.8rem;color:#9ca3af"><?= __('Carte') ?></div>
                                <div style="font-weight:600"><?= formatMoney($todayStats['card_total'] ?? 0) ?></div>
                            </div>
                            <div>
                                <div style="font-size:.8rem;color:#9ca3af"><?= __('Virement') ?></div>
                                <div style="font-weight:600"><?= formatMoney($todayStats['transfer_total'] ?? 0) ?></div>
                            </div>
                            <div>
                                <div style="font-size:.8rem;color:#9ca3af"><?= __('Crédit') ?></div>
                                <div style="font-weight:600"><?= formatMoney($todayStats['credit_total'] ?? 0) ?></div>
                            </div>
                            <div>
                                <div style="font-size:.8rem;color:#9ca3af"><?= __('Total') ?></div>
                                <div style="font-weight:700;color:#4880FF"><?= formatMoney($todayStats['revenue'] ?? 0) ?></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><?= __('Notes (optionnel)') ?></label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Observations…"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:20px;padding-top:16px;border-top:1px solid rgba(255,255,255,0.06)">
                <a href="index.php?page=dashboard" class="btn btn-outline"><?= __('Annuler') ?></a>
                <button type="submit" class="btn btn-primary" data-confirm="<?= e(__('Confirmer la clôture de la journée ?')) ?>">
                    <i class="fa-solid fa-lock"></i> <?= __('Clôturer la journée') ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Historique -->
<?php if (!empty($history)): ?>
<div class="card">
    <div class="card-header"><h3 class="card-title"><?= __('Dernières clôtures') ?></h3></div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th><?= __('Date') ?></th>
                    <th><?= __('Ventes') ?></th>
                    <th><?= __('CA') ?></th>
                    <th><?= __('Volume') ?></th>
                    <th><?= __('Écart caisse') ?></th>
                    <th><?= __('Clôturé par') ?></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($history as $h): ?>
            <tr>
                <td><?= date('d/m/Y', strtotime($h['closing_date'])) ?></td>
                <td><?= number_format($h['total_sales']) ?></td>
                <td><?= formatMoney($h['total_revenue']) ?></td>
                <td><?= formatVolume($h['total_volume']) ?></td>
                <td style="color:<?= ($h['cash_difference'] ?? 0) >= 0 ? '#10B981' : '#ef4444' ?>;font-weight:600">
                    <?= ($h['cash_difference'] ?? 0) >= 0 ? '+' : '' ?><?= formatMoney($h['cash_difference'] ?? 0) ?>
                </td>
                <td><?= e($h['user_name'] ?? '—') ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<script>
function calcDiff(val) {
    var expected = <?= (float)($todayStats['cash_total'] ?? 0) ?>;
    var counted  = parseFloat(val) || 0;
    var diff     = counted - expected;
    var el       = document.getElementById('cash-diff');
    el.textContent = (diff >= 0 ? '+' : '') + diff.toLocaleString('fr-FR', {minimumFractionDigits:2, maximumFractionDigits:2}) + ' Ar';
    el.style.color = diff >= 0 ? '#10B981' : '#ef4444';
}
setTimeout(function(){var el=document.getElementById('flash-alert');if(el)el.remove();},4000);
</script>
