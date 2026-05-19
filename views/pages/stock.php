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
        <p class="page-subtitle">Niveaux et mouvements de carburant</p>
    </div>
    <button class="btn btn-primary" onclick="openModal('modal-add-movement')">
        <i class="fa-solid fa-plus"></i> Ajouter un mouvement
    </button>
</div>

<!-- Alertes stock bas -->
<?php if (!empty($lowAlerts)): ?>
<div class="alert alert-warning" style="margin-bottom:20px;">
    <i class="fa-solid fa-triangle-exclamation"></i>
    <strong><?= count($lowAlerts) ?> carburant(s) en stock bas :</strong>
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
                    <label class="form-label">Carburant</label>
                    <select name="fuel_product_id" class="form-control">
                        <option value="">Tous</option>
                        <?php foreach ($fuels as $f): ?>
                        <option value="<?= $f['id'] ?>" <?= $filters['fuel_product_id']==$f['id']?'selected':'' ?>><?= e($f['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="min-width:130px;">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-control">
                        <option value="">Tous</option>
                        <option value="in"         <?= $filters['type']==='in'?'selected':''?>>Entrée</option>
                        <option value="out"        <?= $filters['type']==='out'?'selected':''?>>Sortie</option>
                        <option value="adjustment" <?= $filters['type']==='adjustment'?'selected':''?>>Ajustement</option>
                    </select>
                </div>
                <div style="min-width:130px;">
                    <label class="form-label">Date début</label>
                    <input type="date" name="date_from" class="form-control" value="<?= e($filters['date_from']) ?>">
                </div>
                <div style="min-width:130px;">
                    <label class="form-label">Date fin</label>
                    <input type="date" name="date_to" class="form-control" value="<?= e($filters['date_to']) ?>">
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Filtrer</button>
                    <a href="index.php?page=stock" class="btn btn-outline"><i class="fa-solid fa-rotate-left"></i></a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tableau mouvements -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Mouvements de stock</h3>
        <span class="badge badge-primary"><?= number_format($totalMov) ?> mouvement(s)</span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr><th>Date</th><th>Carburant</th><th>Type</th><th>Quantité</th><th class="col-hide-mobile">Référence</th><th class="col-hide-mobile">Notes</th><th class="col-hide-mobile">Utilisateur</th></tr>
            </thead>
            <tbody>
            <?php if (empty($movements)): ?>
                <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted);">Aucun mouvement trouvé</td></tr>
            <?php else: ?>
            <?php foreach ($movements as $m): ?>
            <tr>
                <td style="font-size:.85rem;"><?= date('d/m/Y H:i', strtotime($m['created_at'])) ?></td>
                <td><?= e($m['fuel_name']) ?></td>
                <td>
                    <?php if ($m['type']==='in'): ?>
                        <span class="badge badge-success"><i class="fa-solid fa-arrow-down"></i> Entrée</span>
                    <?php elseif ($m['type']==='out'): ?>
                        <span class="badge badge-danger"><i class="fa-solid fa-arrow-up"></i> Sortie</span>
                    <?php else: ?>
                        <span class="badge badge-warning"><i class="fa-solid fa-sliders"></i> Ajustement</span>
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
            <h3><i class="fa-solid fa-plus"></i> Nouveau mouvement de stock</h3>
            <button class="modal-close" onclick="closeModal('modal-add-movement')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="index.php?page=stock&action=add_movement">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
            <div class="modal-body" style="display:flex;flex-direction:column;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Carburant *</label>
                    <select name="fuel_product_id" class="form-control" required>
                        <option value="">— Choisir —</option>
                        <?php foreach ($fuels as $f): ?>
                        <option value="<?= $f['id'] ?>"><?= e($f['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-control" required>
                        <option value="in">Entrée (approvisionnement)</option>
                        <option value="out">Sortie (perte/correction)</option>
                        <option value="adjustment">Ajustement</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Quantité (L) *</label>
                    <input type="number" name="quantity" class="form-control" step="0.01" min="0.01" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Référence</label>
                    <input type="text" name="reference" class="form-control" placeholder="N° bon de livraison…">
                </div>
                <div class="form-group">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-add-movement')">Annuler</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button>
            </div>
        </form>
    </div>
</div>
<script>setTimeout(()=>{const el=document.getElementById('flash-alert');if(el)el.remove();},4000);</script>