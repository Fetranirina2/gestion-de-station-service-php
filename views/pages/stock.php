<?php
// views/pages/stock.php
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
        <h1 class="page-title"><i class="fa-solid fa-warehouse"></i> Stock</h1>
        <p class="page-subtitle"><?= __('Niveaux et mouvements de carburant') ?></p>
    </div>
    <button class="btn btn-primary" onclick="openModal('modal-add-movement')">
        <i class="fa-solid fa-plus"></i> <?= __('Ajouter un mouvement') ?>
    </button>
</div>

<!-- Alertes stock bas -->
<?php if (!empty($lowAlerts)): ?>
<div class="alert alert-warning" style="margin-bottom:20px;">
    <i class="fa-solid fa-triangle-exclamation"></i>
    <strong><?= sprintf(__('%d carburant(s) en stock bas :'), count($lowAlerts)) ?></strong>
    <?= implode(', ', array_map(fn($a) => e($a['fuel_name']), $lowAlerts)) ?>
</div>
<?php endif; ?>

<!-- Niveaux de stock — jauges semi-circulaires SVG -->
<style>
@keyframes pulse-critical {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}
.critical-badge {
    animation: pulse-critical 1.2s ease-in-out infinite;
}
@keyframes gauge-fill {
    from { stroke-dashoffset: 157.08; }
}
.gauge-arc {
    animation: gauge-fill 1s ease-out forwards;
}
</style>

<div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(160px, 1fr));gap:16px;margin-bottom:24px">
<?php
$arcLen = 157.08;
foreach ($levels as $l):
    $pct   = $l['max_capacity'] > 0 ? min(100, round($l['current_stock'] / $l['max_capacity'] * 100)) : 0;
    $color = $pct > 50 ? '#22c55e' : ($pct > 20 ? '#f59e0b' : '#ef4444');
    $offset = $arcLen * (1 - $pct / 100);
    $critical = $pct < 20;
?>
<div class="stat-card" style="position:relative;flex-direction:column;align-items:center;gap:4px;padding:16px;text-align:center;<?= $critical ? 'border-color:rgba(239,68,68,0.3)' : '' ?>">
    <?php if ($critical): ?>
    <div style="position:absolute;top:8px;right:8px;display:flex;align-items:center;gap:4px;font-size:.7rem;font-weight:700;color:#ef4444;background:rgba(239,68,68,0.12);padding:3px 8px;border-radius:20px" class="critical-badge">
        <i class="fa-solid fa-triangle-exclamation"></i> <?= __('Critique') ?>
    </div>
    <?php endif; ?>
    <span style="font-weight:600;font-size:.82rem;margin-bottom:2px"><?= e($l['fuel_name']) ?></span>
    <svg width="120" height="72" viewBox="0 0 120 72" style="overflow:visible">
        <path d="M 10 62 A 50 50 0 0 1 110 62" fill="none" stroke="rgba(255,255,255,0.08)" stroke-width="10" stroke-linecap="round"/>
        <path d="M 10 62 A 50 50 0 0 1 110 62" fill="none" stroke="<?= $color ?>" stroke-width="10" stroke-linecap="round"
              stroke-dasharray="<?= $arcLen ?>" stroke-dashoffset="<?= $offset ?>" class="gauge-arc"
              style="transition:stroke-dashoffset .6s ease-out"/>
    </svg>
    <div style="font-size:1.5rem;font-weight:700;color:<?= $color ?>;margin-top:-8px"><?= $pct ?>%</div>
    <div style="font-size:.8rem;color:var(--text-muted)"><?= formatVolume($l['current_stock']) ?> / <?= formatVolume($l['max_capacity']) ?></div>
</div>
<?php endforeach; ?>
</div>

<!-- Filtres mouvements -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px 20px;">
        <form method="GET" action="index.php">
            <input type="hidden" name="page" value="stock">
            <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
                <div style="min-width:150px;">
                    <label class="form-label"><?= __('Carburant') ?></label>
                    <select name="fuel_product_id" class="form-control">
                        <option value=""><?= __('Tous') ?></option>
                        <?php foreach ($fuels as $f): ?>
                        <option value="<?= $f['id'] ?>" <?= $filters['fuel_product_id']==$f['id']?'selected':'' ?>><?= e($f['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="min-width:130px;">
                    <label class="form-label"><?= __('Type') ?></label>
                    <select name="type" class="form-control">
                        <option value=""><?= __('Tous') ?></option>
                        <option value="in"         <?= $filters['type']==='in'?'selected':''?>><?= __('Entrée') ?></option>
                        <option value="out"        <?= $filters['type']==='out'?'selected':''?>><?= __('Sortie') ?></option>
                        <option value="adjustment" <?= $filters['type']==='adjustment'?'selected':''?>><?= __('Ajustement') ?></option>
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
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> <?= __('Filtrer') ?></button>
                    <a href="index.php?page=stock" class="btn btn-outline"><i class="fa-solid fa-rotate-left"></i></a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tableau mouvements -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><?= __('Mouvements de stock') ?></h3>
        <span class="badge badge-primary"><?= sprintf(__('%d mouvement(s)'), $totalMov) ?></span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr><th><?= __('Date') ?></th><th><?= __('Carburant') ?></th><th><?= __('Type') ?></th><th><?= __('Quantité') ?></th><th class="col-hide-mobile"><?= __('Référence') ?></th><th class="col-hide-mobile"><?= __('Notes') ?></th><th class="col-hide-mobile"><?= __('Utilisateur') ?></th></tr>
            </thead>
            <tbody>
            <?php if (empty($movements)): ?>
                <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted);"><?= __('Aucun mouvement trouvé') ?></td></tr>
            <?php else: ?>
            <?php foreach ($movements as $m): ?>
            <tr>
                <td style="font-size:.85rem;"><?= date('d/m/Y H:i', strtotime($m['created_at'])) ?></td>
                <td><?= e($m['fuel_name']) ?></td>
                <td>
                    <?php if ($m['type']==='in'): ?>
                        <span class="badge badge-success"><i class="fa-solid fa-arrow-down"></i> <?= __('Entrée') ?></span>
                    <?php elseif ($m['type']==='out'): ?>
                        <span class="badge badge-danger"><i class="fa-solid fa-arrow-up"></i> <?= __('Sortie') ?></span>
                    <?php else: ?>
                        <span class="badge badge-warning"><i class="fa-solid fa-sliders"></i> <?= __('Ajustement') ?></span>
                    <?php endif; ?>
                </td>
                <td><strong><?= formatVolume($m['quantity_liters']) ?></strong></td>
                <td class="col-hide-mobile" style="font-family:monospace;font-size:.85rem;"><?= e($m['reference'] ?? '—') ?></td>
                <td class="col-hide-mobile" style="font-size:.85rem;color:var(--text-muted)"><?= e($m['notes'] ?? '—') ?></td>
                <td class="col-hide-mobile" style="font-size:.85rem;"><?= e($m['user_name'] ?? '—') ?></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($totalPages > 1): ?>
    <div class="card-footer" style="justify-content:flex-end;">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="index.php?page=stock&p=<?= $i ?>&fuel_product_id=<?= $filters['fuel_product_id'] ?>&type=<?= $filters['type'] ?>"
           class="btn btn-sm <?= $i===$page?'btn-primary':'btn-outline' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Modal ajout mouvement -->
<div class="modal-overlay" id="modal-add-movement" style="display:none;">
    <div class="modal" style="max-width:480px;">
        <div class="modal-header">
            <h3><i class="fa-solid fa-plus"></i> <?= __('Nouveau mouvement de stock') ?></h3>
            <button class="modal-close" onclick="closeModal('modal-add-movement')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="index.php?page=stock&action=add_movement">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
            <div class="modal-body" style="display:flex;flex-direction:column;gap:16px;">
                <div class="form-group">
                    <label class="form-label"><?= __('Carburant *') ?></label>
                    <select name="fuel_product_id" class="form-control" required>
                        <option value=""><?= __('— Choisir —') ?></option>
                        <?php foreach ($fuels as $f): ?>
                        <option value="<?= $f['id'] ?>"><?= e($f['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label"><?= __('Type *') ?></label>
                    <select name="type" class="form-control" required>
                        <option value="in"><?= __('Entrée (approvisionnement)') ?></option>
                        <option value="out"><?= __('Sortie (perte/correction)') ?></option>
                        <option value="adjustment"><?= __('Ajustement') ?></option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label"><?= __('Quantité (L) *') ?></label>
                    <input type="number" name="quantity" class="form-control" step="0.01" min="0.01" required>
                </div>
                <div class="form-group">
                    <label class="form-label"><?= __('Référence') ?></label>
                    <input type="text" name="reference" class="form-control" placeholder="<?= e(__('N° bon de livraison…')) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label"><?= __('Notes') ?></label>
                    <textarea name="notes" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-add-movement')"><?= __('Annuler') ?></button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> <?= __('Enregistrer') ?></button>
            </div>
        </form>
    </div>
</div>
<script>setTimeout(()=>{const el=document.getElementById('flash-alert');if(el)el.remove();},4000);</script>