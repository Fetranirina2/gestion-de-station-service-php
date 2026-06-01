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

<!-- Stepper progress bar -->
<div class="stepper" style="display:flex;align-items:center;justify-content:center;gap:0;margin-bottom:28px">
    <div class="step-item" style="display:flex;align-items:center">
        <div class="step-circle active" data-step="1" style="width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.9rem;background:#4880FF;color:#fff;transition:.3s">1</div>
        <span class="step-label" style="margin-left:8px;font-size:.85rem;font-weight:600;color:#4880FF;transition:.3s"><?= __('Carburant') ?></span>
    </div>
    <div class="step-line" style="width:60px;height:2px;background:rgba(255,255,255,0.1);margin:0 12px;transition:.3s;border-radius:2px"></div>
    <div class="step-item" style="display:flex;align-items:center">
        <div class="step-circle" data-step="2" style="width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.9rem;background:rgba(255,255,255,0.1);color:#9ca3af;transition:.3s">2</div>
        <span class="step-label" style="margin-left:8px;font-size:.85rem;color:#9ca3af;transition:.3s"><?= __('Pompe & Volume') ?></span>
    </div>
    <div class="step-line" style="width:60px;height:2px;background:rgba(255,255,255,0.1);margin:0 12px;transition:.3s;border-radius:2px"></div>
    <div class="step-item" style="display:flex;align-items:center">
        <div class="step-circle" data-step="3" style="width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.9rem;background:rgba(255,255,255,0.1);color:#9ca3af;transition:.3s">3</div>
        <span class="step-label" style="margin-left:8px;font-size:.85rem;color:#9ca3af;transition:.3s"><?= __('Paiement') ?></span>
    </div>
</div>

<form method="POST" action="index.php?page=sales_new" id="sale-form">
    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">

    <div class="sale-form-grid" style="display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start;">

        <!-- Left column: step content -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title" id="step-title"><?= __('Choix du carburant') ?></h3>
            </div>
            <div class="card-body">

                <!-- STEP 1 — Carburant -->
                <div class="step-panel" data-step="1">
                    <div class="form-group">
                        <label class="form-label" for="fuel_product_id">
                            <i class="fa-solid fa-droplet" style="color:#4880FF"></i>
                            <?= __('Carburant') ?> <span style="color:#ef4444">*</span>
                        </label>
                        <select id="fuel_product_id" name="fuel_product_id" class="form-control" required>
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
                </div>

                <!-- STEP 2 — Pompe + Volume + Client -->
                <div class="step-panel" data-step="2" style="display:none">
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

                    <div class="form-group">
                        <label class="form-label" for="client_name">
                            <i class="fa-solid fa-user" style="color:#8b5cf6"></i>
                            <?= __('Client (optionnel)') ?>
                        </label>
                        <input type="text" id="client_name" name="client_name" class="form-control"
                               placeholder="<?= e(__("Nom du client")) ?>"
                               value="<?= e($old['client_name'] ?? '') ?>">
                    </div>
                </div>

                <!-- STEP 3 — Récapitulatif + Paiement -->
                <div class="step-panel" data-step="3" style="display:none">
                    <!-- Mini recap inline -->
                    <div style="background:rgba(72,128,255,0.06);border-radius:10px;padding:16px;margin-bottom:20px">
                        <div style="display:flex;justify-content:space-between;font-size:.9rem;padding:4px 0">
                            <span style="color:#9ca3af"><?= __('Carburant') ?></span>
                            <span id="step3-fuel" style="font-weight:600">—</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:.9rem;padding:4px 0">
                            <span style="color:#9ca3af"><?= __('Pompe') ?></span>
                            <span id="step3-pump" style="font-weight:600">—</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:.9rem;padding:4px 0">
                            <span style="color:#9ca3af"><?= __('Volume') ?></span>
                            <span id="step3-volume" style="font-weight:600">—</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:.9rem;padding:4px 0">
                            <span style="color:#9ca3af"><?= __('Prix unitaire') ?></span>
                            <span id="step3-price" style="font-weight:600">—</span>
                        </div>
                        <hr style="border:none;border-top:1px solid rgba(255,255,255,0.08);margin:8px 0">
                        <div style="display:flex;justify-content:space-between;font-size:1.8rem;font-weight:700;color:#4880FF;padding:4px 0">
                            <span><?= __('Total') ?></span>
                            <span id="step3-total">0,00 Ar</span>
                        </div>
                    </div>

                    <!-- Paiement -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fa-solid fa-wallet" style="color:#4880FF"></i>
                            <?= __('Mode de paiement') ?> <span style="color:#ef4444">*</span>
                        </label>
                        <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px;margin-top:6px" id="payment-grid">
                            <?php
                            $methods = [
                                'cash'     => ['fa-money-bill-wave', 'Espèces',  'success'],
                                'card'     => ['fa-credit-card',    'Carte',     'primary'],
                                'transfer' => ['fa-building-columns','Virement', 'purple'],
                                'credit'   => ['fa-file-invoice',   'Crédit',   'warning'],
                            ];
                            $selectedPm = $old['payment_method'] ?? 'cash';
                            foreach ($methods as $val => [$icon, $label, $color]):
                            $pmColor = $color==='success'?'#10B981':($color==='warning'?'#f97316':($color==='purple'?'#8b5cf6':'#4880FF'));
                            ?>
                            <label class="payment-option <?= $selectedPm === $val ? 'selected' : '' ?>"
                                   style="display:flex;align-items:center;gap:10px;padding:12px 14px;
                                          border:2px solid <?= $selectedPm === $val ? '#4880FF' : 'rgba(255,255,255,0.08)' ?>;
                                          border-radius:10px;cursor:pointer;transition:.2s">
                                <input type="radio" name="payment_method" value="<?= $val ?>"
                                       <?= $selectedPm === $val ? 'checked' : '' ?>
                                       style="display:none" onchange="selectPayment(this)">
                                <i class="fa-solid <?= $icon ?>" style="color:<?= $pmColor ?>;font-size:1.1rem"></i>
                                <span style="font-weight:500"><?= $label ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <input type="hidden" name="cash_register_id" value="">

                    <div class="form-group">
                        <label class="form-label" for="notes">
                            <i class="fa-solid fa-note-sticky" style="color:#9ca3af"></i>
                            <?= __('Notes (optionnel)') ?>
                        </label>
                        <textarea id="notes" name="notes" class="form-control" rows="2"
                                  placeholder="Observations, immatriculation…"><?= e($old['notes'] ?? '') ?></textarea>
                    </div>
                </div>

                <input type="hidden" id="unit_price" name="unit_price" value="">

                <!-- Navigation buttons -->
                <div style="display:flex;gap:12px;margin-top:20px;padding-top:16px;border-top:1px solid rgba(255,255,255,0.06)">
                    <button type="button" id="btn-prev" class="btn btn-outline" style="display:none" onclick="prevStep()">
                        <i class="fa-solid fa-chevron-left"></i> <?= __('Retour') ?>
                    </button>
                    <button type="button" id="btn-next" class="btn btn-primary" onclick="nextStep()" style="margin-left:auto">
                        <?= __('Suivant') ?> <i class="fa-solid fa-chevron-right"></i>
                    </button>
                    <button type="submit" id="btn-submit" class="btn btn-primary" style="display:none;margin-left:auto">
                        <i class="fa-solid fa-floppy-disk"></i> <?= __('Enregistrer la vente') ?>
                    </button>
                </div>
            </div>
        </div>

        <!-- Right column: recap + stock -->
        <div>
            <!-- Recap card (visible on step 2) -->
            <div class="card" id="recap-card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fa-solid fa-calculator"></i> <?= __('Résumé') ?></h3>
                </div>
                <div class="card-body">
                    <div style="display:flex;flex-direction:column;gap:10px">
                        <div class="recap-row">
                            <span style="color:#9ca3af"><?= __('Carburant') ?></span>
                            <span id="recap-fuel" style="font-weight:600">—</span>
                        </div>
                        <div class="recap-row">
                            <span style="color:#9ca3af"><?= __('Prix unitaire') ?></span>
                            <span id="recap-price">0,00 Ar/L</span>
                        </div>
                        <div class="recap-row">
                            <span style="color:#9ca3af"><?= __('Volume') ?></span>
                            <span id="recap-volume">0,00 L</span>
                        </div>
                        <hr style="border:none;border-top:1px solid rgba(255,255,255,0.08);margin:4px 0">
                        <div class="recap-row" style="font-size:1.8rem;font-weight:700;color:#4880FF">
                            <span><?= __('Total') ?></span>
                            <span id="recap-total">0,00 Ar</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stock dispo -->
            <div class="card" style="margin-top:16px">
                <div class="card-header">
                    <h3 class="card-title"><i class="fa-solid fa-warehouse"></i> <?= __('Stock disponible') ?></h3>
                </div>
                <div class="card-body" id="stock-info">
                    <p style="color:#9ca3af;font-size:.9rem;text-align:center">
                        <?= __('Sélectionnez un carburant') ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</form>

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
.step-circle.done {
    background: #10B981 !important;
    color: #fff !important;
}
.step-circle.active {
    background: #4880FF !important;
    color: #fff !important;
    box-shadow: 0 0 0 4px rgba(72,128,255,0.25);
}
.step-circle[data-step].done + .step-label,
.step-circle[data-step].active + .step-label {
    color: #fff !important;
}
.step-line.done {
    background: #10B981 !important;
}
@media(max-width:768px){
  .sale-form-grid{grid-template-columns:1fr !important}
  .stepper{gap:4px !important;flex-wrap:wrap}
  .step-line{width:24px !important;margin:0 4px !important}
  .step-label{font-size:.75rem !important;margin-left:4px !important}
  .step-circle{width:28px !important;height:28px !important;font-size:.75rem !important}
  #payment-grid{grid-template-columns:1fr 1fr !important}
  .payment-option{padding:8px 10px !important;font-size:.8rem}
  .recap-row{font-size:.85rem !important}
  #recap-card{margin-top:16px}
  .card-body{padding:12px !important}
  #step3-total{font-size:1.3rem !important}
  #recap-total{font-size:1.3rem !important}
}
@media(max-width:480px){
  .sale-form-grid{grid-template-columns:1fr !important}
  #payment-grid{grid-template-columns:1fr !important}
  .stepper{gap:2px !important}
  .step-line{width:16px !important;margin:0 2px !important}
}
</style>

<script>
<?php if (empty($_SESSION['csrf_token'])): $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); endif; ?>

const allPumps  = <?= json_encode(array_map(fn($p) => [
    'id'              => $p['id'],
    'name'            => $p['label'] ?? $p['name'] ?? "Pompe #{$p['number']}",
    'fuel_product_id' => $p['fuel_product_id'],
], $pumps)) ?>;

const stepTitles = [
    '',
    '<?= e(__("Choix du carburant")) ?>',
    '<?= e(__("Pompe & Volume")) ?>',
    '<?= e(__("Paiement & Confirmation")) ?>',
];

var currentStep = 1;
var totalSteps  = 3;

function fmtMoney(n) {
    return new Intl.NumberFormat('fr-MG', {minimumFractionDigits:2, maximumFractionDigits:2}).format(n) + ' Ar';
}
function fmtVolume(n) {
    return new Intl.NumberFormat('fr-MA', {minimumFractionDigits:2, maximumFractionDigits:2}).format(n) + ' L';
}

function showStep(step) {
    currentStep = step;
    document.querySelectorAll('.step-panel').forEach(el => {
        el.style.display = el.dataset.step == step ? '' : 'none';
    });
    document.getElementById('step-title').textContent = stepTitles[step];

    document.querySelectorAll('.step-circle').forEach(c => {
        var s = parseInt(c.dataset.step);
        c.classList.remove('active', 'done');
        c.style.background = s < step ? '#10B981' : (s == step ? '#4880FF' : 'rgba(255,255,255,0.1)');
        c.style.color = s <= step ? '#fff' : '#9ca3af';
        c.style.boxShadow = s == step ? '0 0 0 4px rgba(72,128,255,0.25)' : 'none';
        c.textContent = s < step ? '✓' : s;
    });
    document.querySelectorAll('.step-label').forEach(l => {
        var s = parseInt(l.closest('.step-item').querySelector('.step-circle').dataset.step);
        l.style.color = s <= step ? '#fff' : '#9ca3af';
        l.style.fontWeight = s == step ? '600' : '400';
    });
    document.querySelectorAll('.step-line').forEach((line, i) => {
        line.style.background = (i + 1 < step) ? '#10B981' : 'rgba(255,255,255,0.1)';
    });

    var btnPrev  = document.getElementById('btn-prev');
    var btnNext  = document.getElementById('btn-next');
    var btnSubmit = document.getElementById('btn-submit');
    btnPrev.style.display  = step > 1 ? '' : 'none';
    btnNext.style.display  = step < totalSteps ? '' : 'none';
    btnSubmit.style.display = step == totalSteps ? '' : 'none';

    // Recap card visible only on step 2
    document.getElementById('recap-card').style.display = step == 2 ? '' : 'none';

    if (step == 3) {
        syncStep3Recap();
    }
}

function nextStep() {
    if (currentStep == 1) {
        var fuel = document.getElementById('fuel_product_id').value;
        if (!fuel) { alert('<?= e(__("Veuillez sélectionner un carburant")) ?>'); return; }
    }
    if (currentStep == 2) {
        var pump = document.getElementById('pump_id').value;
        var vol  = parseFloat(document.getElementById('volume_liters').value) || 0;
        if (!pump) { alert('<?= e(__("Veuillez sélectionner une pompe")) ?>'); return; }
        if (vol <= 0) { alert('<?= e(__("Veuillez saisir un volume valide")) ?>'); return; }
    }
    if (currentStep < totalSteps) showStep(currentStep + 1);
}

function prevStep() {
    if (currentStep > 1) showStep(currentStep - 1);
}

function onFuelChange(fuelId) {
    var sel   = document.getElementById('fuel_product_id');
    var opt   = sel.options[sel.selectedIndex];
    var price = opt ? parseFloat(opt.dataset.price) || 0 : 0;
    document.getElementById('unit_price').value = price;

    var pumpSel = document.getElementById('pump_id');
    pumpSel.innerHTML = '<option value=""><?= e(__("— Choisir une pompe —")) ?></option>';
    var filtered = fuelId ? allPumps.filter(p => p.fuel_product_id == fuelId) : allPumps;
    filtered.forEach(p => {
        var o = document.createElement('option');
        o.value = p.id;
        o.textContent = p.name;
        pumpSel.appendChild(o);
    });
    document.getElementById('pump-hint').style.display = fuelId ? 'block' : 'none';

    var fuelName = opt && opt.value ? opt.textContent.split(' — ')[0] : '—';
    document.getElementById('recap-fuel').textContent = fuelName;
    document.getElementById('recap-price').textContent = price > 0 ? fmtMoney(price).replace('Ar', 'Ar/L') : '0,00 Ar/L';

    if (fuelId) fetchStock(fuelId);
    else document.getElementById('stock-info').innerHTML = '<p style="color:#9ca3af;font-size:.9rem;text-align:center"><?= e(__("Sélectionnez un carburant")) ?></p>';

    calcTotal();
}

function calcTotal() {
    var vol   = parseFloat(document.getElementById('volume_liters').value) || 0;
    var sel   = document.getElementById('fuel_product_id');
    var opt   = sel.options[sel.selectedIndex];
    var price = opt ? parseFloat(opt.dataset.price) || 0 : 0;
    var total = vol * price;
    document.getElementById('unit_price').value = price;

    document.getElementById('recap-volume').textContent = fmtVolume(vol);
    document.getElementById('recap-price').textContent  = fmtMoney(price).replace('Ar', 'Ar/L');
    document.getElementById('recap-total').textContent  = fmtMoney(total);
}

function syncStep3Recap() {
    var sel = document.getElementById('fuel_product_id');
    var opt  = sel.options[sel.selectedIndex];
    var fuelName = opt && opt.value ? opt.textContent.split(' — ')[0] : '—';
    document.getElementById('step3-fuel').textContent = fuelName;

    var pumpSel = document.getElementById('pump_id');
    var pumpOpt = pumpSel.options[pumpSel.selectedIndex];
    document.getElementById('step3-pump').textContent = pumpOpt && pumpOpt.value ? pumpOpt.textContent : '—';

    var vol   = parseFloat(document.getElementById('volume_liters').value) || 0;
    var price = opt ? parseFloat(opt.dataset.price) || 0 : 0;
    var total = vol * price;

    document.getElementById('step3-volume').textContent = fmtVolume(vol);
    document.getElementById('step3-price').textContent  = fmtMoney(price).replace('Ar', 'Ar/L');
    document.getElementById('step3-total').textContent  = fmtMoney(total);
}

function selectPayment(radio) {
    document.querySelectorAll('.payment-option').forEach(el => {
        el.style.borderColor = 'rgba(255,255,255,0.08)';
        el.classList.remove('selected');
    });
    var label = radio.closest('.payment-option');
    label.style.borderColor = '#4880FF';
    label.classList.add('selected');
}

async function fetchStock(fuelId) {
    var box = document.getElementById('stock-info');
    box.innerHTML = '<p style="color:#9ca3af;font-size:.9rem;text-align:center"><i class="fa-solid fa-spinner fa-spin"></i> <?= e(__("Chargement…")) ?></p>';
    try {
        var resp = await fetch('index.php?page=stock&action=get_level&fuel_product_id=' + fuelId);
        var data = await resp.json();
        if (data.success) {
            var pct   = Math.min(100, Math.round((data.current_qty / data.max_capacity) * 100));
            var color = pct > 50 ? '#10B981' : pct > 20 ? '#f59e0b' : '#ef4444';
            box.innerHTML =
                '<div style="text-align:center;margin-bottom:10px">' +
                    '<div style="font-size:1.5rem;font-weight:700;color:' + color + '">' + fmtVolume(data.current_qty) + '</div>' +
                    '<div style="font-size:.8rem;color:#9ca3af"><?= e(__("disponible sur")) ?> ' + fmtVolume(data.max_capacity) + '</div>' +
                '</div>' +
                '<div style="height:8px;background:rgba(255,255,255,0.08);border-radius:4px;overflow:hidden">' +
                    '<div style="height:100%;width:' + pct + '%;background:' + color + ';border-radius:4px;transition:.4s"></div>' +
                '</div>' +
                '<div style="text-align:center;margin-top:6px;font-size:.8rem;color:#9ca3af">' + pct + '%</div>';
        } else {
            box.innerHTML = '<p style="color:#9ca3af;font-size:.9rem;text-align:center"><?= e(__("Stock non configuré")) ?></p>';
        }
    } catch (_) {
        box.innerHTML = '<p style="color:#ef4444;font-size:.9rem;text-align:center"><?= e(__("Erreur de chargement")) ?></p>';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    var fuelSel = document.getElementById('fuel_product_id');
    fuelSel.addEventListener('change', function () { onFuelChange(this.value); });

    if (fuelSel.value) onFuelChange(fuelSel.value);
    calcTotal();
    showStep(1);
});
</script>
