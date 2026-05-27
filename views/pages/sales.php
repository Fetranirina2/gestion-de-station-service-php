<?php
// views/pages/sales.php
// Variables attendues depuis SaleController::index()
// $sales, $totalSales, $totalPages, $page, $filters, $todayStats, $fuels
?>

<?php
if (!empty($_SESSION['flash'])):
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
?>
<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible" id="flash-alert">
    <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
    <?= e($flash['message']) ?>
    <button type="button" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
</div>
<?php endif; ?>

<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-receipt"></i> <?= __('Ventes') ?></h1>
        <p class="page-subtitle"><?= __('Historique et gestion des transactions') ?></p>
    </div>
    <div style="display:flex;gap:8px;flex-shrink:0;">
        <?php
        $csvParams = [];
        if (!empty($filters['search']))         $csvParams[] = 'search='         . urlencode($filters['search']);
        if (!empty($filters['fuel_product_id'])) $csvParams[] = 'fuel_product_id=' . $filters['fuel_product_id'];
        if (!empty($filters['payment_method'])) $csvParams[] = 'payment_method=' . urlencode($filters['payment_method']);
        if (!empty($filters['date_from']))      $csvParams[] = 'date_from='      . urlencode($filters['date_from']);
        if (!empty($filters['date_to']))        $csvParams[] = 'date_to='        . urlencode($filters['date_to']);
        $csvQuery = !empty($csvParams) ? '&' . implode('&', $csvParams) : '';
        ?>
        <a href="index.php?page=sales&action=export_csv<?= $csvQuery ?>"
           class="btn btn-outline" style="height:36px">
            <i class="fa-solid fa-file-csv"></i> <?= __('Exporter CSV') ?>
        </a>
        <a href="index.php?page=sales_new" class="btn btn-primary" style="height:36px">
            <i class="fa-solid fa-plus"></i> <?= __('Nouvelle vente') ?>
        </a>
    </div>
</div>

<!-- Statistiques du jour -->
<div class="stats-grid stats-grid-3" style="margin-bottom:24px;">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(59,130,246,.12);color:#4880FF">
            <i class="fa-solid fa-receipt"></i>
        </div>
        <div class="stat-info">
            <p class="stat-label"><?= __("Ventes aujourd'hui") ?></p>
            <h3 class="stat-value"><?= (int)($todayStats['count'] ?? 0) ?></h3>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(16,185,129,.12);color:#10B981">
            <i class="fa-solid fa-coins"></i>
        </div>
        <div class="stat-info">
            <p class="stat-label"><?= __("CA aujourd'hui") ?></p>
            <h3 class="stat-value"><?= formatMoney($todayStats['revenue'] ?? 0) ?></h3>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(139,92,246,.12);color:#8b5cf6">
            <i class="fa-solid fa-droplet"></i>
        </div>
        <div class="stat-info">
            <p class="stat-label"><?= __("Volume aujourd'hui") ?></p>
            <h3 class="stat-value"><?= formatVolume($todayStats['volume'] ?? 0) ?></h3>
        </div>
    </div>
</div>

<!-- Filtres de recherche (barre compacte) -->
<form method="GET" action="index.php" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;background:rgba(255,255,255,0.06);border-radius:10px;padding:12px 16px;margin-bottom:20px">
    <input type="hidden" name="page" value="sales">
    <input type="text" name="search" class="form-control"
           placeholder="<?= e(__("Référence, carburant…")) ?>"
           value="<?= e($filters['search']) ?>"
           style="flex:1;min-width:140px;height:36px;font-size:.85rem;padding:0 10px;border-radius:6px">
    <select name="fuel_product_id" class="form-control"
            style="min-width:120px;height:36px;font-size:.85rem;padding:0 10px;border-radius:6px">
        <option value=""><?= __('Tous carburants') ?></option>
        <?php foreach ($fuels as $f): ?>
        <option value="<?= $f['id'] ?>" <?= $filters['fuel_product_id'] == $f['id'] ? 'selected' : '' ?>><?= e($f['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="payment_method" class="form-control"
            style="min-width:110px;height:36px;font-size:.85rem;padding:0 10px;border-radius:6px">
        <option value=""><?= __('Paiement') ?></option>
        <option value="cash"     <?= $filters['payment_method'] === 'cash'     ? 'selected' : '' ?>><?= __('Espèces') ?></option>
        <option value="card"     <?= $filters['payment_method'] === 'card'     ? 'selected' : '' ?>><?= __('Carte') ?></option>
        <option value="transfer" <?= $filters['payment_method'] === 'transfer' ? 'selected' : '' ?>><?= __('Virement') ?></option>
        <option value="credit"   <?= $filters['payment_method'] === 'credit'   ? 'selected' : '' ?>><?= __('Crédit') ?></option>
    </select>
    <select name="status" class="form-control"
            style="min-width:100px;height:36px;font-size:.85rem;padding:0 10px;border-radius:6px">
        <option value=""><?= __('Statut') ?></option>
        <option value="completed" <?= $filters['status'] === 'completed' ? 'selected' : '' ?>><?= __('Complétée') ?></option>
        <option value="cancelled" <?= $filters['status'] === 'cancelled' ? 'selected' : '' ?>><?= __('Annulée') ?></option>
    </select>
    <input type="date" name="date_from" class="form-control"
           value="<?= e($filters['date_from']) ?>"
           style="min-width:120px;height:36px;font-size:.85rem;padding:0 10px;border-radius:6px">
    <input type="date" name="date_to" class="form-control"
           value="<?= e($filters['date_to']) ?>"
           style="min-width:120px;height:36px;font-size:.85rem;padding:0 10px;border-radius:6px">
    <div style="display:flex;gap:6px">
        <button type="submit" class="btn btn-primary" style="height:36px;font-size:.85rem;padding:0 14px">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        <a href="index.php?page=sales" class="btn btn-outline" style="height:36px;width:36px;display:flex;align-items:center;justify-content:center">
            <i class="fa-solid fa-rotate-left" style="font-size:.85rem"></i>
        </a>
    </div>
</form>

<!-- Tableau des ventes -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><?= __('Liste des ventes') ?></h3>
        <span class="badge badge-primary"><?= number_format($totalSales) ?> <?= __('transaction') ?><?= $totalSales > 1 ? 's' : '' ?></span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th><?= __('Référence') ?></th>
                    <th><?= __('Date') ?></th>
                    <th><?= __('Carburant') ?></th>
                    <th class="col-hide-mobile"><?= __('Pompe') ?></th>
                    <th class="col-hide-mobile"><?= __('Volume') ?></th>
                    <th class="col-hide-mobile"><?= __('Prix unit.') ?></th>
                    <th><?= __('Total') ?></th>
                    <th><?= __('Paiement') ?></th>
                    <th class="col-hide-mobile"><?= __('Caissier') ?></th>
                    <th><?= __('Statut') ?></th>
                    <th><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($sales)): ?>
                <tr>
                    <td colspan="11" style="text-align:center;padding:40px;color:#9ca3af;">
                        <i class="fa-solid fa-inbox" style="font-size:2rem;display:block;margin-bottom:8px;"></i>
                        <?= __('Aucune vente trouvée') ?>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($sales as $s): ?>
                <tr>
                    <td>
                        <span style="font-family:monospace;font-size:.85rem;font-weight:600;color:#4880FF">
                            <?= e($s['reference']) ?>
                        </span>
                    </td>
                    <td style="white-space:nowrap;font-size:.85rem;">
                        <?= date('d/m/Y', strtotime($s['sold_at'])) ?><br>
                        <span style="color:#9ca3af"><?= date('H:i', strtotime($s['sold_at'])) ?></span>
                    </td>
                    <td>
                        <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#4880FF;margin-right:6px;"></span>
                        <?= e($s['fuel_name'] ?? '—') ?>
                    </td>
                    <td class="col-hide-mobile"><?= e($s['pump_name'] ?? '—') ?></td>
                    <td class="col-hide-mobile"><?= formatVolume($s['volume_liters']) ?></td>
                    <td class="col-hide-mobile"><?= formatMoney($s['unit_price']) ?></td>
                    <td><strong><?= formatMoney($s['total_amount']) ?></strong></td>
                    <td>
                        <?php
                        $pmStyles = [
                            'cash'     => ['fa-money-bill-wave', 'rgba(16,185,129,0.15)', '#10B981', __('Espèces')],
                            'card'     => ['fa-credit-card',     'rgba(59,130,246,0.15)', '#4880FF', __('Carte')],
                            'transfer' => ['fa-building-columns','rgba(139,92,246,0.15)','#8b5cf6',  __('Virement')],
                            'credit'   => ['fa-file-invoice',    'rgba(249,115,22,0.15)','#f97316',  __('Crédit')],
                        ];
                        $pm = $pmStyles[$s['payment_method']] ?? ['fa-question', 'rgba(255,255,255,0.08)', '#9ca3af', $s['payment_method']];
                        ?>
                        <span style="display:inline-flex;align-items:center;gap:4px;font-size:.8rem;font-weight:600;padding:4px 10px;border-radius:20px;background:<?= $pm[1] ?>;color:<?= $pm[2] ?>;white-space:nowrap">
                            <i class="fa-solid <?= $pm[0] ?>"></i> <?= $pm[3] ?>
                        </span>
                    </td>
                    <td class="col-hide-mobile" style="font-size:.85rem;"><?= e($s['user_name'] ?? '—') ?></td>
                    <td>
                        <?php if (($s['status'] ?? 'completed') === 'completed'): ?>
                            <span class="badge badge-success"><i class="fa-solid fa-circle-check"></i> <?= __('Complétée') ?></span>
                        <?php else: ?>
                            <span class="badge badge-danger"><i class="fa-solid fa-ban"></i> <?= __('Annulée') ?></span>
                        <?php endif; ?>
                    </td>
                    <td style="display:flex;gap:6px">
                        <?php if (($s['status'] ?? 'completed') === 'completed'): ?>
                        <button class="btn btn-sm btn-outline btn-receipt"
                                data-id="<?= $s['id'] ?>"
                                data-ref="<?= e($s['reference']) ?>"
                                data-date="<?= date('d/m/Y H:i', strtotime($s['sold_at'])) ?>"
                                data-fuel="<?= e($s['fuel_name'] ?? '—') ?>"
                                data-volume="<?= $s['volume_liters'] ?>"
                                data-price="<?= $s['unit_price'] ?>"
                                data-total="<?= $s['total_amount'] ?>"
                                data-payment="<?= e($s['payment_method']) ?>"
                                data-pump="<?= e($s['pump_label'] ?? $s['pump_number'] ?? '—') ?>"
                                data-cashier="<?= e($s['cashier_name'] ?? '—') ?>"
                                data-client="<?= e($s['client_name'] ?? '') ?>"
                                title="<?= e(__('Ticket de caisse')) ?>">
                            <i class="fa-solid fa-receipt"></i>
                        </button>
                        <button class="btn btn-sm btn-danger btn-cancel-sale"
                                data-id="<?= $s['id'] ?>"
                                data-ref="<?= e($s['reference']) ?>"
                                title="<?= e(__('Annuler')) ?>">
                            <i class="fa-solid fa-ban"></i>
                        </button>
                        <?php else: ?>
                        <span style="color:#9ca3af;font-size:.8rem;">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
    <div class="card-footer">
        <span style="font-size:.85rem;color:#9ca3af;">
            <?= __('Page') ?> <?= $page ?> / <?= $totalPages ?> — <?= number_format($totalSales) ?> <?= __('résultat') ?><?= $totalSales > 1 ? 's' : '' ?>
        </span>
        <div style="display:flex;gap:6px;flex-wrap:wrap;justify-content:center;">
            <?php
            $baseUrl = 'index.php?page=sales'
                . '&search='          . urlencode($filters['search'])
                . '&fuel_product_id=' . $filters['fuel_product_id']
                . '&payment_method='  . urlencode($filters['payment_method'])
                . '&status='          . urlencode($filters['status'])
                . '&date_from='       . urlencode($filters['date_from'])
                . '&date_to='         . urlencode($filters['date_to']);
            ?>
            <?php if ($page > 1): ?>
                <a href="<?= $baseUrl ?>&p=<?= $page - 1 ?>" class="btn btn-outline btn-sm">
                    <i class="fa-solid fa-chevron-left"></i>
                </a>
            <?php endif; ?>
            <?php
            $start = max(1, $page - 2);
            $end   = min($totalPages, $page + 2);
            for ($i = $start; $i <= $end; $i++):
            ?>
                <a href="<?= $baseUrl ?>&p=<?= $i ?>"
                   class="btn btn-sm <?= $i === $page ? 'btn-primary' : 'btn-outline' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="<?= $baseUrl ?>&p=<?= $page + 1 ?>" class="btn btn-outline btn-sm">
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Modal de confirmation d'annulation -->
<div class="modal-overlay" id="modal-cancel" style="display:none;">
    <div class="modal" style="max-width:440px;">
        <div class="modal-header">
            <h3><i class="fa-solid fa-triangle-exclamation" style="color:#ef4444"></i> <?= __('Annuler la vente') ?></h3>
            <button class="modal-close" onclick="closeModal('modal-cancel')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="modal-body">
            <p><?= __('Voulez-vous annuler la vente') ?> <strong id="cancel-ref"></strong> ?</p>
            <p style="color:#9ca3af;font-size:.9rem;margin-top:8px;">
                <i class="fa-solid fa-info-circle"></i>
                <?= __('Le stock sera automatiquement remis à jour.') ?>
            </p>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('modal-cancel')"><?= __('Annuler') ?></button>
            <form method="POST" action="index.php?page=sales&action=cancel" id="form-cancel">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
                <input type="hidden" name="id" id="cancel-id">
                <button type="submit" class="btn btn-danger">
                    <i class="fa-solid fa-ban"></i> <?= __("Confirmer l'annulation") ?>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Modal ticket de caisse -->
<div class="modal-overlay" id="modal-receipt" style="display:none;">
    <div class="modal" style="max-width:380px">
        <div class="modal-header">
            <h3><i class="fa-solid fa-receipt" style="color:#4880FF"></i> <?= __('Ticket de caisse') ?></h3>
            <button class="modal-close" onclick="closeModal('modal-receipt')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="modal-body" style="padding:0">
            <div id="receipt-content" style="background:#fff;color:#222;font-family:'Courier New',Courier,monospace;font-size:12px;line-height:1.6;width:300px;margin:20px auto;padding:20px;border:2px dashed #ccc;border-radius:4px">
                <div style="text-align:center;margin-bottom:12px">
                    <div style="font-size:16px;font-weight:700"><?= e(getSetting('ticket_name', 'FuelMind AI')) ?></div>
                    <div style="font-size:10px;color:#666"><?= e(getSetting('station_name', 'Station-service')) ?></div>
                    <div style="border-top:1px dashed #ccc;margin:8px 0"></div>
                </div>
                <table style="width:100%;font-size:12px">
                    <tr><td style="color:#666">Réf.</td><td style="text-align:right;font-weight:600" id="r-ref"></td></tr>
                    <tr><td style="color:#666">Date</td><td style="text-align:right" id="r-date"></td></tr>
                    <tr><td style="color:#666">Caissier</td><td style="text-align:right" id="r-cashier"></td></tr>
                    <tr id="r-client-row" style="display:none"><td style="color:#666">Client</td><td style="text-align:right" id="r-client"></td></tr>
                </table>
                <div style="border-top:1px dashed #ccc;margin:8px 0"></div>
                <table style="width:100%;font-size:12px">
                    <tr><td style="color:#666">Carburant</td><td style="text-align:right" id="r-fuel"></td></tr>
                    <tr><td style="color:#666">Volume</td><td style="text-align:right" id="r-volume"></td></tr>
                    <tr><td style="color:#666">Prix unit.</td><td style="text-align:right" id="r-price"></td></tr>
                    <tr><td style="color:#666">Pompe</td><td style="text-align:right" id="r-pump"></td></tr>
                </table>
                <div style="border-top:1px dashed #ccc;margin:8px 0"></div>
                <table style="width:100%;font-size:12px">
                    <tr><td style="color:#666">Paiement</td><td style="text-align:right;font-weight:600" id="r-payment"></td></tr>
                    <tr><td style="font-weight:700;font-size:14px">Total</td><td style="text-align:right;font-weight:700;font-size:14px" id="r-total"></td></tr>
                </table>
                <div style="border-top:1px dashed #ccc;margin:8px 0"></div>
                <div style="text-align:center;font-size:10px;color:#666">Merci de votre visite !</div>
            </div>
        </div>
        <div class="modal-footer" style="justify-content:center">
            <button class="btn btn-primary" onclick="printReceipt()">
                <i class="fa-solid fa-print"></i> <?= __('Imprimer') ?>
            </button>
        </div>
    </div>
</div>

<script>
// Génération du token CSRF si absent
<?php if (empty($_SESSION['csrf_token'])): $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); endif; ?>

document.querySelectorAll('.btn-cancel-sale').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('cancel-id').value  = btn.dataset.id;
        document.getElementById('cancel-ref').textContent = btn.dataset.ref;
        openModal('modal-cancel');
    });
});

document.querySelectorAll('.btn-receipt').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('r-ref').textContent     = btn.dataset.ref;
        document.getElementById('r-date').textContent    = btn.dataset.date;
        document.getElementById('r-cashier').textContent  = btn.dataset.cashier;
        document.getElementById('r-fuel').textContent    = btn.dataset.fuel;
        document.getElementById('r-volume').textContent  = parseFloat(btn.dataset.volume).toLocaleString('fr-FR', {minimumFractionDigits:2}) + ' L';
        document.getElementById('r-price').textContent   = parseFloat(btn.dataset.price).toLocaleString('fr-FR', {minimumFractionDigits:2}) + ' Ar';
        document.getElementById('r-pump').textContent    = btn.dataset.pump;
        document.getElementById('r-payment').textContent = btn.dataset.payment === 'cash' ? 'Espèces'
            : btn.dataset.payment === 'card' ? 'Carte'
            : btn.dataset.payment === 'transfer' ? 'Virement'
            : btn.dataset.payment === 'credit' ? 'Crédit'
            : btn.dataset.payment;
        document.getElementById('r-total').textContent   = parseFloat(btn.dataset.total).toLocaleString('fr-FR', {minimumFractionDigits:2}) + ' Ar';
        var rClientRow = document.getElementById('r-client-row');
        if (btn.dataset.client) {
            document.getElementById('r-client').textContent = btn.dataset.client;
            rClientRow.style.display = '';
        } else {
            rClientRow.style.display = 'none';
        }
        openModal('modal-receipt');
    });
});

function printReceipt() {
    var content = document.getElementById('receipt-content').innerHTML;
    var win = window.open('', '', 'width=380,height=600');
    win.document.write(
        '<!DOCTYPE html><html><head><title><?= e(__('Ticket de caisse')) ?></title>'
        + '<style>@media print{@page{margin:0}body{margin:20px}}'
        + 'body{font-family:"Courier New",Courier,monospace;font-size:12px;color:#222;background:#fff}'
        + '.receipt{width:300px;margin:0 auto;padding:20px}'
        + 'table{width:100%;font-size:12px}td{padding:2px 0}'
        + '.line{border-top:1px dashed #ccc;margin:8px 0}'
        + '</style></head><body>'
        + '<div class="receipt">' + content + '</div>'
        + '<script>window.onload=function(){window.print();window.close()}<\/script>'
        + '</body></html>'
    );
    win.document.close();
}

// Auto-dismiss flash après 4s
setTimeout(() => {
    const el = document.getElementById('flash-alert');
    if (el) el.remove();
}, 4000);
</script>
