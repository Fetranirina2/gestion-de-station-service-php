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
    <a href="index.php?page=sales_new" class="btn btn-primary" style="flex-shrink:0;">
        <i class="fa-solid fa-plus"></i> <?= __('Nouvelle vente') ?>
    </a>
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

<!-- Filtres de recherche -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px 20px;">
        <form method="GET" action="index.php" class="filter-form">
            <input type="hidden" name="page" value="sales">
            <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
                <div style="flex:1;min-width:180px;">
                    <label class="form-label"><?= __('Recherche') ?></label>
                    <input type="text" name="search" class="form-control"
                           placeholder="<?= e(__("Référence, carburant…")) ?>"
                           value="<?= e($filters['search']) ?>">
                </div>
                <div style="min-width:150px;">
                    <label class="form-label"><?= __('Carburant') ?></label>
                    <select name="fuel_product_id" class="form-control">
                        <option value=""><?= __('Tous') ?></option>
                        <?php foreach ($fuels as $f): ?>
                        <option value="<?= $f['id'] ?>" <?= $filters['fuel_product_id'] == $f['id'] ? 'selected' : '' ?>>
                            <?= e($f['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="min-width:140px;">
                    <label class="form-label"><?= __('Paiement') ?></label>
                    <select name="payment_method" class="form-control">
                        <option value=""><?= __('Tous') ?></option>
                        <option value="cash"     <?= $filters['payment_method'] === 'cash'     ? 'selected' : '' ?>><?= __('Espèces') ?></option>
                        <option value="card"     <?= $filters['payment_method'] === 'card'     ? 'selected' : '' ?>><?= __('Carte') ?></option>
                        <option value="transfer" <?= $filters['payment_method'] === 'transfer' ? 'selected' : '' ?>><?= __('Virement') ?></option>
                        <option value="credit"   <?= $filters['payment_method'] === 'credit'   ? 'selected' : '' ?>><?= __('Crédit') ?></option>
                    </select>
                </div>
                <div style="min-width:120px;">
                    <label class="form-label"><?= __('Statut') ?></label>
                    <select name="status" class="form-control">
                        <option value=""><?= __('Tous') ?></option>
                        <option value="completed" <?= $filters['status'] === 'completed' ? 'selected' : '' ?>><?= __('Complétée') ?></option>
                        <option value="cancelled" <?= $filters['status'] === 'cancelled' ? 'selected' : '' ?>><?= __('Annulée') ?></option>
                    </select>
                </div>
                <div style="min-width:130px;">
                    <label class="form-label"><?= __('Date début') ?></label>
                    <input type="date" name="date_from" class="form-control" value="<?= e($filters['date_from']) ?>">
                </div>
                <div style="min-width:130px;">
                    <label class="form-label"><?= __('Date fin') ?></label>
                    <input type="date" name="date_to" class="form-control" value="<?= e($filters['date_to']) ?>">
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-magnifying-glass"></i> <?= __('Filtrer') ?>
                    </button>
                    <a href="index.php?page=sales" class="btn btn-outline">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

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
                        $pmIcons = [
                            'cash'     => ['fa-money-bill-wave', 'success', 'Espèces'],
                            'card'     => ['fa-credit-card',     'primary', 'Carte'],
                            'transfer' => ['fa-building-columns','purple',  'Virement'],
                            'credit'   => ['fa-file-invoice',    'warning', 'Crédit'],
                        ];
                        $pm = $pmIcons[$s['payment_method']] ?? ['fa-question', 'muted', $s['payment_method']];
                        ?>
                        <span class="badge badge-<?= $pm[1] ?>">
                            <i class="fa-solid <?= $pm[0] ?>"></i> <?= $pm[2] ?>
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
                    <td>
                        <?php if (($s['status'] ?? 'completed') === 'completed'): ?>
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

// Auto-dismiss flash après 4s
setTimeout(() => {
    const el = document.getElementById('flash-alert');
    if (el) el.remove();
}, 4000);
</script>
