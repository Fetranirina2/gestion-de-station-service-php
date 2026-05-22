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

<!-- Niveaux de stock -->
<div class="stats-grid" style="margin-bottom:24px;">
<?php foreach ($levels as $l):
    $pct   = $l['max_capacity'] > 0 ? min(100, round($l['current_stock'] / $l['max_capacity'] * 100)) : 0;
    $color = $pct > 50 ? 'var(--success)' : ($pct > 20 ? 'var(--warning)' : 'var(--danger)');
?>
<div class="stat-card" style="flex-direction:column;align-items:flex-start;gap:10px;">
    <div style="display:flex;justify-content:space-between;width:100%;">
        <span style="font-weight:600;"><?= e($l['fuel_name']) ?></span>
        <span style="font-size:.8rem;color:var(--text-muted)"><?= $pct ?>%</span>
    </div>
    <div style="width:100%;height:8px;background:var(--border);border-radius:4px;overflow:hidden;">
        <div style="height:100%;width:<?= $pct ?>%;background:<?= $color ?>;border-radius:4px;"></div>
    </div>
    <div style="display:flex;justify-content:space-between;width:100%;font-size:.85rem;">
        <span style="color:<?= $color ?>;font-weight:600;"><?= formatVolume($l['current_stock']) ?></span>
        <span style="color:var(--text-muted)">/ <?= formatVolume($l['max_capacity']) ?></span>
    </div>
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