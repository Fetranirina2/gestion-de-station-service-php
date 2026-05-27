<?php
// views/pages/fuels.php

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<?php if ($flash): ?>
<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible" role="alert">
    <i class="fa-solid fa-<?= $flash['type'] === 'success' ? 'circle-check' : ($flash['type'] === 'warning' ? 'triangle-exclamation' : 'circle-xmark') ?>"></i>
    <?= e($flash['message']) ?>
    <button type="button" class="alert-close" onclick="this.parentElement.remove()">
        <i class="fa-solid fa-xmark"></i>
    </button>
</div>
<?php endif; ?>

<?php
if ($action === 'list'):
    $search = trim($_GET['q'] ?? '');
?>

<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title"><i class="fa-solid fa-gas-pump"></i> <?= __('Carburants') ?></h1>
        <p class="page-subtitle"><?= __('Gestion des produits carburants et tarifs') ?></p>
    </div>
    <div class="page-header-right">
        <a href="index.php?page=fuels&action=create" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> <?= __('Nouveau carburant') ?>
        </a>
    </div>
</div>

<!-- Barre de recherche -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="index.php" class="search-bar-form">
            <input type="hidden" name="page" value="fuels">
            <input type="hidden" name="action" value="list">
            <div class="input-group">
                <span class="input-group-icon"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="<?= e(__('Rechercher un carburant…')) ?>"
                    value="<?= e($search) ?>"
                    autocomplete="off"
                >
                <?php if ($search): ?>
                    <a href="index.php?page=fuels&action=list" class="btn btn-secondary btn-sm">
                        <i class="fa-solid fa-xmark"></i> <?= __('Effacer') ?>
                    </a>
                <?php endif; ?>
                <button type="submit" class="btn btn-primary btn-sm"><?= __('Rechercher') ?></button>
            </div>
        </form>
    </div>
</div>

<!-- Tableau des carburants -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <?php if ($search): ?>
                <?= __('Résultats pour « ') ?><?= e($search) ?><?= __(' » — ') ?><?= count($fuels) ?><?= __(' trouvé(s)') ?>
            <?php else: ?>
                <?= __('Tous les carburants (') ?><?= count($fuels) ?><?= __(')') ?>
            <?php endif; ?>
        </h3>
    </div>
    <div class="card-body p-0">
        <?php if (empty($fuels)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-gas-pump empty-icon"></i>
                <p><?= __('Aucun carburant trouvé.') ?></p>
                <?php if ($search): ?>
                    <a href="index.php?page=fuels&action=list" class="btn btn-secondary btn-sm"><?= __('Voir tous les carburants') ?></a>
                <?php else: ?>
                    <a href="index.php?page=fuels&action=create" class="btn btn-primary btn-sm"><?= __('Créer le premier') ?></a>
                <?php endif; ?>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th><?= __('Couleur') ?></th>
                        <th><?= __('Nom') ?></th>
                        <th><?= __('Code') ?></th>
                        <th><?= __('Prix de vente') ?></th>
                        <th><?= __('Prix de revient') ?></th>
                        <th><?= __('Unité') ?></th>
                        <th><?= __('Statut') ?></th>
                        <th class="text-right"><?= __('Actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($fuels as $fuel): ?>
                    <tr>
                        <td>
                            <span class="color-dot" style="background:<?= e($fuel['color_hex']) ?>;" title="<?= e($fuel['color_hex']) ?>"></span>
                        </td>
                        <td>
                            <span class="fw-600"><?= e($fuel['name']) ?></span>
                        </td>
                        <td>
                            <code class="badge badge-light"><?= e($fuel['code']) ?></code>
                        </td>
                        <td>
                            <span class="text-primary fw-600"><?= formatMoney($fuel['unit_price']) ?></span>
                            <small class="text-muted">/ <?= e($fuel['unit']) ?></small>
                            <!-- Édition rapide du prix -->
                            <button
                                class="btn-icon btn-icon-sm text-muted ml-1"
                                title="<?= e(__('Modifier le prix')) ?>"
                                onclick="openPriceModal(<?= (int)$fuel['id'] ?>, '<?= e($fuel['name']) ?>', <?= (float)$fuel['unit_price'] ?>)"
                            ><i class="fa-solid fa-pencil"></i></button>
                        </td>
                        <td>
                            <?php if ($fuel['cost_price'] > 0): ?>
                                <span class="text-muted"><?= formatMoney($fuel['cost_price']) ?></span>
                                <small class="text-muted">/ <?= e($fuel['unit']) ?></small>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e($fuel['unit']) ?></td>
                        <td>
                            <?php if ($fuel['is_active']): ?>
                                <span class="badge badge-success"><i class="fa-solid fa-circle-check"></i> <?= __('Actif') ?></span>
                            <?php else: ?>
                                <span class="badge badge-danger"><i class="fa-solid fa-circle-xmark"></i> <?= __('Inactif') ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-right">
                            <div class="actions-group">
                                <a href="index.php?page=fuels&action=edit&id=<?= (int)$fuel['id'] ?>"
                                   class="btn-icon" title="<?= e(__('Modifier')) ?>">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form method="POST" action="index.php?page=fuels&action=toggle" style="display:inline">
                                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">
                                    <input type="hidden" name="id" value="<?= (int)$fuel['id'] ?>">
                                    <button type="submit" class="btn-icon <?= $fuel['is_active'] ? 'text-warning' : 'text-success' ?>"
                                       title="<?= $fuel['is_active'] ? e(__('Désactiver')) : e(__('Activer')) ?>"
                                       data-confirm="<?= $fuel['is_active'] ? e(__('Désactiver ce carburant ?')) : e(__('Activer ce carburant ?')) ?>">
                                        <i class="fa-solid fa-<?= $fuel['is_active'] ? 'toggle-on' : 'toggle-off' ?>"></i>
                                    </button>
                                </form>
                                <form method="POST" action="index.php?page=fuels&action=delete" style="display:inline">
                                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">
                                    <input type="hidden" name="id" value="<?= (int)$fuel['id'] ?>">
                                    <button type="submit" class="btn-icon text-danger" title="<?= e(__('Supprimer')) ?>"
                                       data-confirm="<?= e(__('Supprimer définitivement « ')) ?><?= e($fuel['name']) ?><?= e(__(' » ?')) ?>">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal : mise à jour rapide du prix -->
<div id="priceModal" class="modal-overlay" style="display:none;">
    <div class="modal-box">
        <div class="modal-header">
            <h4 class="modal-title"><i class="fa-solid fa-tag"></i> <?= __('Modifier le prix') ?></h4>
            <button class="modal-close" onclick="closePriceModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <p class="text-muted mb-3"><?= __('Carburant :') ?> <strong id="modalFuelName">—</strong></p>
            <div class="form-group">
                <label class="form-label"><?= __('Nouveau prix unitaire (Ar / L)') ?></label>
                <input type="number" id="modalNewPrice" class="form-control"
                       step="0.01" min="0.01" placeholder="0.00">
            </div>
            <div id="modalFeedback" class="mt-2" style="display:none;"></div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closePriceModal()"><?= __('Annuler') ?></button>
            <button class="btn btn-primary" onclick="submitPrice()">
                <i class="fa-solid fa-floppy-disk"></i> <?= __('Enregistrer') ?>
            </button>
        </div>
    </div>
</div>

<script>
let _priceModalId = null;

function openPriceModal(id, name, currentPrice) {
    _priceModalId = id;
    document.getElementById('modalFuelName').textContent = name;
    document.getElementById('modalNewPrice').value = currentPrice.toFixed(2);
    document.getElementById('modalFeedback').style.display = 'none';
    document.getElementById('priceModal').style.display = 'flex';
    setTimeout(() => document.getElementById('modalNewPrice').focus(), 50);
}

function closePriceModal() {
    document.getElementById('priceModal').style.display = 'none';
    _priceModalId = null;
}

async function submitPrice() {
    const price = parseFloat(document.getElementById('modalNewPrice').value);
    const feedback = document.getElementById('modalFeedback');

    if (!_priceModalId || isNaN(price) || price <= 0) {
        feedback.innerHTML = '<span class="text-danger"><i class="fa-solid fa-triangle-exclamation"></i> <?= e(__('Prix invalide.')) ?></span>';
        feedback.style.display = 'block';
        return;
    }

    const formData = new FormData();
    formData.append('id', _priceModalId);
    formData.append('unit_price', price);

    try {
        const res  = await fetch('index.php?page=fuels&action=update_price', { method: 'POST', body: formData });
        const data = await res.json();

        if (data.success) {
            closePriceModal();
            window.location.reload();
        } else {
            feedback.innerHTML = `<span class="text-danger"><i class="fa-solid fa-circle-xmark"></i> ${data.message}</span>`;
            feedback.style.display = 'block';
        }
    } catch (e) {
        feedback.innerHTML = '<span class="text-danger"><?= e(__('Erreur réseau. Veuillez réessayer.')) ?></span>';
        feedback.style.display = 'block';
    }
}

// Fermeture du modal en cliquant à l'extérieur
document.getElementById('priceModal').addEventListener('click', function(e) {
    if (e.target === this) closePriceModal();
});
</script>

<?php
elseif ($action === 'create' || $action === 'edit'):
    $isEdit    = ($action === 'edit');
    $formAction = 'index.php?page=fuels&action=' . $action . ($isEdit ? '&id=' . (int)$fuel['id'] : '');
    $submitLabel = $isEdit ? 'Enregistrer les modifications' : 'Créer le carburant';

    // Valeurs à afficher dans le formulaire
    $v = [
        'name'       => $old['name']       ?? '',
        'code'       => $old['code']       ?? '',
        'unit_price' => $old['unit_price'] ?? '',
        'cost_price' => $old['cost_price'] ?? '',
        'unit'       => $old['unit']       ?? 'L',
        'color'      => $old['color_hex']      ?? '#4880FF',
        'is_active'  => isset($old['is_active']) ? (int)$old['is_active'] : 1,
        'max_capacity' => $old['max_capacity'] ?? '',
        'min_threshold' => $old['min_threshold'] ?? '',
    ];

    $units = ['L' => 'Litre (L)', 'kg' => 'Kilogramme (kg)', 'm3' => 'Mètre cube (m³)'];
?>

<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">
            <i class="fa-solid fa-<?= $isEdit ? 'pen-to-square' : 'plus-circle' ?>"></i>
            <?= $isEdit ? __('Modifier le carburant') : __('Nouveau carburant') ?>
        </h1>
        <p class="page-subtitle">
            <?= $isEdit ? __('Modification de « ') . e($fuel['name']) . __(' »') : __('Ajouter un produit carburant') ?>
        </p>
    </div>
    <div class="page-header-right">
        <a href="index.php?page=fuels&action=list" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> <?= __('Retour à la liste') ?>
        </a>
    </div>
</div>

<?php if (!empty($errors['global'])): ?>
    <div class="alert alert-danger">
        <i class="fa-solid fa-circle-xmark"></i> <?= e($errors['global']) ?>
    </div>
<?php endif; ?>

<div class="form-card-wrapper">
    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="<?= $formAction ?>" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">

                <!-- Nom + Code -->
                <div class="form-row">
                    <div class="form-group form-col-2">
                        <label class="form-label" for="name">
                            <?= __('Nom du carburant') ?> <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                            value="<?= e($v['name']) ?>"
                            placeholder="Ex : Sans Plomb 95"
                            maxlength="100"
                            required
                        >
                        <?php if (isset($errors['name'])): ?>
                            <div class="invalid-feedback"><?= e($errors['name']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group form-col-2">
                        <label class="form-label" for="code">
                            <?= __('Code') ?> <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            id="code"
                            name="code"
                            class="form-control font-mono <?= isset($errors['code']) ? 'is-invalid' : '' ?>"
                            value="<?= e($v['code']) ?>"
                            placeholder="Ex : SP95"
                            maxlength="20"
                            style="text-transform:uppercase;"
                            required
                        >
                        <?php if (isset($errors['code'])): ?>
                            <div class="invalid-feedback"><?= e($errors['code']) ?></div>
                        <?php endif; ?>
                        <small class="form-hint">Identifiant court, unique (ex : SP95, GO, E10).</small>
                    </div>
                </div>

                <!-- Prix de vente + Prix de revient -->
                <div class="form-row">
                    <div class="form-group form-col-2">
                        <label class="form-label" for="unit_price">
                            <?= __('Prix de vente (Ar)') ?> <span class="required">*</span>
                        </label>
                        <div class="input-group">
                            <input
                                type="number"
                                id="unit_price"
                                name="unit_price"
                                class="form-control <?= isset($errors['unit_price']) ? 'is-invalid' : '' ?>"
                                value="<?= e($v['unit_price']) ?>"
                                step="0.01"
                                min="0.01"
                                placeholder="0.00"
                                required
                            >
                            <span class="input-group-suffix">MAD</span>
                        </div>
                        <?php if (isset($errors['unit_price'])): ?>
                            <div class="invalid-feedback"><?= e($errors['unit_price']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group form-col-2">
                        <label class="form-label" for="cost_price">
                            <?= __('Prix de revient (Ar)') ?>
                        </label>
                        <div class="input-group">
                            <input
                                type="number"
                                id="cost_price"
                                name="cost_price"
                                class="form-control <?= isset($errors['cost_price']) ? 'is-invalid' : '' ?>"
                                value="<?= e($v['cost_price']) ?>"
                                step="0.01"
                                min="0"
                                placeholder="0.00"
                            >
                            <span class="input-group-suffix">Ar</span>
                        </div>
                        <?php if (isset($errors['cost_price'])): ?>
                            <div class="invalid-feedback"><?= e($errors['cost_price']) ?></div>
                        <?php endif; ?>
                        <small class="form-hint"><?= __('Optionnel — sert au calcul de la marge.') ?></small>
                    </div>
                </div>

                <!-- Unité + Couleur + Statut -->
                <div class="form-row">
                    <div class="form-group form-col-3">
                        <label class="form-label" for="unit"><?= __('Unité') ?></label>
                        <select id="unit" name="unit" class="form-control">
                            <?php foreach ($units as $key => $label): ?>
                                <option value="<?= e($key) ?>" <?= $v['unit'] === $key ? 'selected' : '' ?>>
                                    <?= e($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group form-col-3">
                        <label class="form-label" for="color"><?= __('Couleur d\'identification') ?></label>
                        <div class="color-picker-group">
                            <input
                                type="color"
                                id="color_hex"
                                name="color_hex"
                                class="form-control-color"
                                value="<?= e($v['color']) ?>"
                            >
                            <span id="colorHexDisplay" class="color-hex-label"><?= e($v['color']) ?></span>
                        </div>
                        <small class="form-hint"><?= __('Identifie visuellement le carburant.') ?></small>
                    </div>

                    <div class="form-group form-col-3">
                        <label class="form-label"><?= __('Statut') ?></label>
                        <label class="toggle-switch">
                            <input
                                type="checkbox"
                                name="is_active"
                                id="is_active"
                                value="1"
                                <?= $v['is_active'] ? 'checked' : '' ?>
                            >
                            <span class="toggle-slider"></span>
                            <span class="toggle-label" id="toggleLabel">
                                <?= $v['is_active'] ? __('Actif') : __('Inactif') ?>
                            </span>
                        </label>
                        <small class="form-hint"><?= __('Un carburant inactif n\'apparaît pas dans les ventes.') ?></small>
                    </div>
                </div>

                <!-- Capacité cuve (création uniquement) -->
                <?php if ($action === 'create'): ?>
                <div class="form-row">
                    <div class="form-group form-col-2">
                        <label class="form-label" for="max_capacity">
                            <?= __('Capacité maximale de la cuve (L)') ?> <span class="required">*</span>
                        </label>
                        <input type="number" id="max_capacity" name="max_capacity"
                               class="form-control <?= isset($errors['max_capacity']) ? 'is-invalid' : '' ?>"
                               value="<?= e($v['max_capacity']) ?>"
                               min="1" step="0.01" placeholder="Ex : 30000" required>
                        <?php if (isset($errors['max_capacity'])): ?>
                            <div class="invalid-feedback"><?= e($errors['max_capacity']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="form-group form-col-2">
                        <label class="form-label" for="min_threshold">
                            <?= __('Seuil d\'alerte minimum (L)') ?> <span class="required">*</span>
                        </label>
                        <input type="number" id="min_threshold" name="min_threshold"
                               class="form-control <?= isset($errors['min_threshold']) ? 'is-invalid' : '' ?>"
                               value="<?= e($v['min_threshold']) ?>"
                               min="0" step="0.01" placeholder="Ex : 1000" required>
                        <?php if (isset($errors['min_threshold'])): ?>
                            <div class="invalid-feedback"><?= e($errors['min_threshold']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Boutons -->
                <div class="form-actions">
                    <a href="index.php?page=fuels&action=list" class="btn btn-secondary">
                        <i class="fa-solid fa-xmark"></i> <?= __('Annuler') ?>
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> <?= __($submitLabel) ?>
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- Aperçu en temps réel -->
    <div class="card form-card-aside">
        <div class="card-header">
            <h4 class="card-title"><i class="fa-solid fa-eye"></i> <?= __('Aperçu') ?></h4>
        </div>
        <div class="card-body">
            <div class="fuel-preview-card" id="previewCard">
                <div class="fuel-preview-color" id="previewColor" style="background:<?= e($v['color']) ?>;"></div>
                <div class="fuel-preview-body">
                    <div class="fuel-preview-name" id="previewName">
                        <?= $v['name'] !== '' ? e($v['name']) : __('Nom du carburant') ?>
                    </div>
                    <div class="fuel-preview-code" id="previewCode">
                        <?= $v['code'] !== '' ? e($v['code']) : 'CODE' ?>
                    </div>
                    <div class="fuel-preview-price" id="previewPrice">
                        <?= $v['unit_price'] !== '' ? e(number_format((float)$v['unit_price'], 2, ',', ' ')) . ' Ar' : '— Ar' ?>
                    </div>
                    <div class="fuel-preview-unit text-muted" id="previewUnit">
                        <?= __('par ') ?><?= e($v['unit']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php endif; ?>
