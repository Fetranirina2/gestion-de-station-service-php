<?php
// views/pages/sales_new.php
// Variables : $fuels, $pumps, $errors, $old
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-plus-circle"></i> <?= __('Nouvelle vente') ?></h1>
        <p class="page-subtitle"><?= __('Enregistrer une transaction carburant') ?></p>
    </div>
    <a href="index.php?page=sales" class="btn btn-outline">
        <i class="fa-solid fa-arrow-left"></i> <?= __('Retour') ?>
    </a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger" style="margin-bottom:20px;">
    <i class="fa-solid fa-circle-exclamation"></i>
    <ul style="margin:8px 0 0 16px;">
        <?php foreach ($errors as $err): ?>
            <li><?= e($err) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>



<div class="sale-form-grid" style="display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start;">

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><?= __('Détails de la vente') ?></h3>
        </div>
        <div class="card-body">
            <form method="POST" action="index.php?page=sales_new" id="sale-form">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">

                <!-- Carburant -->
                <div class="form-group">
                    <label class="form-label" for="fuel_product_id">
                        <i class="fa-solid fa-droplet" style="color:#4880FF"></i>
                        <?= __('Carburant') ?> <span style="color:#ef4444">*</span>
                    </label>
                    <select id="fuel_product_id" name="fuel_product_id" class="form-control"
                            onchange="onFuelChange(this.value)" required>
                        <option value=""><?= __('— Choisir un carburant —') ?></option>
                        <?php foreach ($fuels as $f): ?>
                        <option value="<?= $f['id'] ?>"
                                data-price="<?= e($f['unit_price']) ?>"
                                <?= ($old['fuel_product_id'] ?? '') == $f['id'] ? 'selected' : '' ?>>
                            <?= e($f['name']) ?> — <?= formatMoney($f['unit_price']) ?>/L
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Pompe -->
                <div class="form-group">
                    <label class="form-label" for="pump_id">
                        <i class="fa-solid fa-gas-pump" style="color:#8b5cf6"></i>
                        <?= __('Pompe') ?> <span style="color:#ef4444">*</span>
                    </label>
                    <select id="pump_id" name="pump_id" class="form-control" required>
                        <option value=""><?= __('— Choisir une pompe —') ?></option>
                        <?php foreach ($pumps as $p): ?>
                        <option value="<?= $p['id'] ?>"
                                data-fuel="<?= $p['fuel_product_id'] ?>"
                                <?= ($old['pump_id'] ?? '') == $p['id'] ? 'selected' : '' ?>>
                            <?= e($p['label'] ?? $p['name'] ?? "Pompe #{$p['number']}") ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <small id="pump-hint" style="color:#9ca3af;font-size:.8rem;display:none;">
                        <?= __('Seules les pompes liées au carburant sélectionné sont affichées.') ?>
                    </small>
                </div>

                <!-- Volume -->
                <div class="form-group">
                    <label class="form-label" for="volume_liters">
                        <i class="fa-solid fa-flask" style="color:#10B981"></i>
                        <?= __('Volume distribué (L)') ?> <span style="color:#ef4444">*</span>
                    </label>
                    <input type="number" id="volume_liters" name="volume_liters"
                           class="form-control" step="0.01" min="0.01" placeholder="0,00"
                           value="<?= e($old['volume_liters'] ?? '') ?>"
                           oninput="calcTotal()" required>
                </div>

                <!-- Prix unitaire -->
                <div class="form-group">
                    <label class="form-label" for="unit_price">
                        <i class="fa-solid fa-tag" style="color:#f59e0b"></i>
                        <?= __('Prix unitaire (Ar/L)') ?> <span style="color:#ef4444">*</span>
                    </label>
                    <div style="position:relative;">
                        <input type="number" id="unit_price" name="unit_price"
                               class="form-control" step="0.01" min="0.01" placeholder="0,00"
                               value="<?= e($old['unit_price'] ?? '') ?>"
                               oninput="calcTotal()" required>
                        <span id="price-tag" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);
                              font-size:.75rem;color:#9ca3af;pointer-events:none;">Ar/L</span>
                    </div>
                </div>

                <!-- Mode de paiement -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fa-solid fa-wallet" style="color:#4880FF"></i>
                        <?= __('Mode de paiement') ?> <span style="color:#ef4444">*</span>
                    </label>
                    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px;margin-top:6px;" id="payment-grid">
                        <?php
                        $methods = [
                            'cash'     => ['fa-money-bill-wave', 'Espèces',  'success'],
                            'card'     => ['fa-credit-card',    'Carte',     'primary'],
                            'transfer' => ['fa-building-columns','Virement', 'purple'],
                            'credit'   => ['fa-file-invoice',   'Crédit',   'warning'],
                        ];
                        $selectedPm = $old['payment_method'] ?? 'cash';
                        foreach ($methods as $val => [$icon, $label, $color]):
                        ?>
                        <label class="payment-option <?= $selectedPm === $val ? 'selected' : '' ?>"
                               style="display:flex;align-items:center;gap:10px;padding:12px 14px;
                                      border:2px solid <?= $selectedPm === $val ? '#4880FF' : 'rgba(255,255,255,0.08)' ?>;
                                      border-radius:10px;cursor:pointer;transition:.2s;">
                            <input type="radio" name="payment_method" value="<?= $val ?>"
                                   <?= $selectedPm === $val ? 'checked' : '' ?>
                                   style="display:none;" onchange="selectPayment(this)">
                            <i class="fa-solid <?= $icon ?>" style="color:<?= $color==='success'?'#10B981':($color==='warning'?'#f59e0b':($color==='danger'?'#ef4444':($color==='purple'?'#8b5cf6':'#4880FF'))) ?>;font-size:1.1rem;"></i>
                            <span style="font-weight:500;"><?= $label ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <input type="hidden" name="cash_register_id" value="">

                <!-- Notes -->
                <div class="form-group">
                    <label class="form-label" for="notes">
                        <i class="fa-solid fa-note-sticky" style="color:#9ca3af"></i>
                        <?= __('Notes (optionnel)') ?>
                    </label>
                    <textarea id="notes" name="notes" class="form-control" rows="2"
                              placeholder="Observations, immatriculation…"><?= e($old['notes'] ?? '') ?></textarea>
                </div>

                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary" style="flex:1;">
                        <i class="fa-solid fa-floppy-disk"></i> <?= __('Enregistrer la vente') ?>
                    </button>
                    <a href="index.php?page=sales" class="btn btn-outline">
                        <?= __('Annuler') ?>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div style="position:sticky;top:20px;">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fa-solid fa-calculator"></i> <?= __('Récapitulatif') ?></h3>
            </div>
            <div class="card-body">
                <div style="display:flex;flex-direction:column;gap:12px;">
                    <div class="recap-row">
                        <span style="color:#9ca3af;"><?= __('Carburant') ?></span>
                        <span id="recap-fuel">—</span>
                    </div>
                    <div class="recap-row">
                        <span style="color:#9ca3af;"><?= __('Volume') ?></span>
                        <span id="recap-volume">0,00 L</span>
                    </div>
                    <div class="recap-row">
                        <span style="color:#9ca3af;"><?= __('Prix unitaire') ?></span>
                        <span id="recap-price">0,00 Ar/L</span>
                    </div>
                    <hr style="border:none;border-top:1px solid rgba(255,255,255,0.08);margin:4px 0;">
                    <div class="recap-row" style="font-size:1.4rem;font-weight:700;">
                        <span><?= __('Total') ?></span>
                        <span id="recap-total" style="color:#4880FF;">0,00 Ar</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock dispo -->
        <div class="card" style="margin-top:16px;">
            <div class="card-header">
                <h3 class="card-title"><i class="fa-solid fa-warehouse"></i> <?= __('Stock disponible') ?></h3>
            </div>
            <div class="card-body" id="stock-info">
                <p style="color:#9ca3af;font-size:.9rem;text-align:center;">
                    <?= __('Sélectionnez un carburant') ?>
                </p>
            </div>
        </div>
    </div>
</div>

<style>
.recap-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: .95rem;
    padding: 4px 0;
}
.payment-option:hover {
    border-color: rgba(59,130,246,0.3) !important;
    background: rgba(59,130,246,.04);
}
</style>

<script>
// Initialiser le CSRF si absent
<?php if (empty($_SESSION['csrf_token'])): $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); endif; ?>

const allPumps = <?= json_encode(array_map(fn($p) => [
    'id'              => $p['id'],
    'name'            => $p['label'] ?? $p['name'] ?? "Pompe #{$p['number']}",
    'fuel_product_id' => $p['fuel_product_id'],
], $pumps)) ?>;

function fmtMoney(n) {
    return new Intl.NumberFormat('fr-MG', {minimumFractionDigits:2, maximumFractionDigits:2}).format(n) + ' Ar';
}
function fmtVolume(n) {
    return new Intl.NumberFormat('fr-MA', {minimumFractionDigits:2, maximumFractionDigits:2}).format(n) + ' L';
}

function onFuelChange(fuelId) {
    // Mettre à jour le prix
    const sel   = document.getElementById('fuel_product_id');
    const opt   = sel.options[sel.selectedIndex];
    const price = opt ? parseFloat(opt.dataset.price) || 0 : 0;
    document.getElementById('unit_price').value = price > 0 ? price.toFixed(2) : '';

    // Filtrer les pompes
    const pumpSel = document.getElementById('pump_id');
    pumpSel.innerHTML = '<option value=""><?= e(__("— Choisir une pompe —")) ?></option>';
    const filtered = fuelId ? allPumps.filter(p => p.fuel_product_id == fuelId) : allPumps;
    filtered.forEach(p => {
        const o = document.createElement('option');
        o.value = p.id;
        o.textContent = p.name;
        pumpSel.appendChild(o);
    });
    document.getElementById('pump-hint').style.display = fuelId ? 'block' : 'none';

    // Mettre à jour le récap
    document.getElementById('recap-fuel').textContent = opt && opt.value ? opt.textContent.split(' — ')[0] : '—';
    document.getElementById('recap-price').textContent = price > 0 ? fmtMoney(price).replace('Ar', 'Ar/L') : '0,00 Ar/L';

    // Récupérer le stock
    if (fuelId) fetchStock(fuelId);
    else document.getElementById('stock-info').innerHTML = '<p style="color:#9ca3af;font-size:.9rem;text-align:center;"><?= e(__("Sélectionnez un carburant")) ?></p>';

    calcTotal();
}

function calcTotal() {
    const vol   = parseFloat(document.getElementById('volume_liters').value) || 0;
    const price = parseFloat(document.getElementById('unit_price').value)    || 0;
    const total = vol * price;
    document.getElementById('recap-volume').textContent = fmtVolume(vol);
    document.getElementById('recap-price').textContent  = fmtMoney(price).replace('Ar', 'Ar/L');
    document.getElementById('recap-total').textContent  = fmtMoney(total);
}

function selectPayment(radio) {
    document.querySelectorAll('.payment-option').forEach(el => {
        el.style.borderColor = 'rgba(255,255,255,0.08)';
        el.classList.remove('selected');
    });
    const label = radio.closest('.payment-option');
    label.style.borderColor = '#4880FF';
    label.classList.add('selected');
}

async function fetchStock(fuelId) {
    const box = document.getElementById('stock-info');
    box.innerHTML = '<p style="color:#9ca3af;font-size:.9rem;text-align:center;"><i class="fa-solid fa-spinner fa-spin"></i> <?= e(__("Chargement…")) ?></p>';
    try {
        const resp = await fetch(`index.php?page=stock&action=get_level&fuel_product_id=${fuelId}`);
        const data = await resp.json();
        if (data.success) {
            const pct   = Math.min(100, Math.round((data.current_qty / data.max_capacity) * 100));
            const color = pct > 50 ? '#10B981' : pct > 20 ? '#f59e0b' : '#ef4444';
            box.innerHTML = `
                <div style="text-align:center;margin-bottom:10px;">
                    <div style="font-size:1.5rem;font-weight:700;color:${color}">${fmtVolume(data.current_qty)}</div>
                    <div style="font-size:.8rem;color:#9ca3af;"><?= e(__("disponible sur")) ?> ${fmtVolume(data.max_capacity)}</div>
                </div>
                <div style="height:8px;background:rgba(255,255,255,0.08);border-radius:4px;overflow:hidden;">
                    <div style="height:100%;width:${pct}%;background:${color};border-radius:4px;transition:.4s;"></div>
                </div>
                <div style="text-align:center;margin-top:6px;font-size:.8rem;color:#9ca3af;">${pct}%</div>
            `;
        } else {
            box.innerHTML = '<p style="color:#9ca3af;font-size:.9rem;text-align:center;"><?= e(__("Stock non configuré")) ?></p>';
        }
    } catch {
        box.innerHTML = '<p style="color:#ef4444;font-size:.9rem;text-align:center;"><?= e(__("Erreur de chargement")) ?></p>';
    }
}

// Init si valeurs préremplies (après erreur de validation)
document.addEventListener('DOMContentLoaded', () => {
    const fuelSel = document.getElementById('fuel_product_id');
    if (fuelSel.value) onFuelChange(fuelSel.value);
    calcTotal();
});
</script>
