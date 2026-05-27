<?php
// views/pages/pumps.php

if (empty($_SESSION['csrf_token'])): $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); endif;

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$statusLabels = [
    'active'      => ['label' => 'Active',      'badge' => 'badge-success', 'icon' => 'circle-check'],
    'maintenance' => ['label' => 'Maintenance',  'badge' => 'badge-warning', 'icon' => 'wrench'],
    'inactive'    => ['label' => 'Inactive',     'badge' => 'badge-danger',  'icon' => 'circle-xmark'],
];
?>

<?php if ($flash): ?>
<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible">
    <i class="fa-solid fa-<?= $flash['type'] === 'success' ? 'circle-check' : ($flash['type'] === 'warning' ? 'triangle-exclamation' : 'circle-xmark') ?>"></i>
    <?= e($flash['message']) ?>
    <button class="alert-close" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
</div>
<?php endif; ?>

<?php
if ($action === 'list'):
?>

<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title"><i class="fa-solid fa-charging-station"></i> <?= __('Pompes') ?></h1>
        <p class="page-subtitle"><?= __('Gestion des pompes et états de service') ?></p>
    </div>
    <div class="page-header-right">
        <a href="index.php?page=pumps&action=create" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> <?= __('Nouvelle pompe') ?>
        </a>
    </div>
</div>

<!-- Stat cards statuts -->
<div class="stats-row mb-4">
    <div class="stat-mini stat-mini-success">
        <i class="fa-solid fa-circle-check"></i>
        <div>
            <span class="stat-mini-value"><?= $stats['active'] ?></span>
            <span class="stat-mini-label"><?= __('Actives') ?></span>
        </div>
    </div>
    <div class="stat-mini stat-mini-warning">
        <i class="fa-solid fa-wrench"></i>
        <div>
            <span class="stat-mini-value"><?= $stats['maintenance'] ?></span>
            <span class="stat-mini-label"><?= __('Maintenance') ?></span>
        </div>
    </div>
    <div class="stat-mini stat-mini-danger">
        <i class="fa-solid fa-circle-xmark"></i>
        <div>
            <span class="stat-mini-value"><?= $stats['inactive'] ?></span>
            <span class="stat-mini-label"><?= __('Inactives') ?></span>
        </div>
    </div>
    <div class="stat-mini stat-mini-primary">
        <i class="fa-solid fa-charging-station"></i>
        <div>
            <span class="stat-mini-value"><?= array_sum($stats) ?></span>
            <span class="stat-mini-label"><?= __('Total') ?></span>
        </div>
    </div>
</div>

<!-- Grille des pompes -->
<?php if (empty($pumps)): ?>
<div class="card">
    <div class="card-body">
        <div class="empty-state">
            <i class="fa-solid fa-charging-station empty-icon"></i>
            <p><?= __('Aucune pompe configurée.') ?></p>
            <a href="index.php?page=pumps&action=create" class="btn btn-primary btn-sm"><?= __('Créer la première pompe') ?></a>
        </div>
    </div>
</div>
<?php else: ?>

<div class="pumps-grid">
    <?php foreach ($pumps as $pump):
        $st = $statusLabels[$pump['status']] ?? $statusLabels['inactive'];
    ?>
    <div class="pump-card pump-card-<?= e($pump['status']) ?>" data-id="<?= (int)$pump['id'] ?>">
        <!-- Bande couleur carburant -->
        <div class="pump-fuel-strip" style="background:<?= e($pump['fuel_color'] ?? '#ccc') ?>;"></div>

        <div class="pump-card-body">
            <!-- En-tête -->
            <div class="pump-header">
                <div class="pump-number">#<?= (int)$pump['number'] ?></div>
                <span class="badge <?= $st['badge'] ?>">
                    <i class="fa-solid fa-<?= $st['icon'] ?>"></i> <?= $st['label'] ?>
                </span>
            </div>

            <!-- Nom -->
            <div class="pump-label"><?= e($pump['label']) ?></div>

            <!-- Carburant -->
            <div class="pump-fuel">
                <span class="color-dot" style="background:<?= e($pump['fuel_color'] ?? '#ccc') ?>;"></span>
                <?= e($pump['fuel_name'] ?? '—') ?>
            </div>

            <?php if (!empty($pump['notes'])): ?>
            <div class="pump-notes text-muted">
                <i class="fa-solid fa-note-sticky"></i> <?= e($pump['notes']) ?>
            </div>
            <?php endif; ?>

            <!-- Changement de statut rapide -->
            <div class="pump-status-actions">
                <label class="pump-status-label"><?= __('Statut :') ?></label>
                <div class="pump-status-btns">
                    <button
                        class="btn-status <?= $pump['status'] === 'active' ? 'active' : '' ?>"
                        onclick="setStatus(<?= (int)$pump['id'] ?>, 'active')"
                        title="<?= e(__('Mettre en service')) ?>">
                        <i class="fa-solid fa-circle-check"></i>
                    </button>
                    <button
                        class="btn-status btn-status-warning <?= $pump['status'] === 'maintenance' ? 'active' : '' ?>"
                        onclick="setStatus(<?= (int)$pump['id'] ?>, 'maintenance')"
                        title="<?= e(__('Maintenance')) ?>">
                        <i class="fa-solid fa-wrench"></i>
                    </button>
                    <button
                        class="btn-status btn-status-danger <?= $pump['status'] === 'inactive' ? 'active' : '' ?>"
                        onclick="setStatus(<?= (int)$pump['id'] ?>, 'inactive')"
                        title="<?= e(__('Désactiver')) ?>">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </button>
                </div>
            </div>

            <!-- Actions -->
            <div class="pump-actions">
                <a href="index.php?page=pumps&action=edit&id=<?= (int)$pump['id'] ?>" class="btn btn-sm btn-secondary">
                    <i class="fa-solid fa-pen-to-square"></i> <?= __('Modifier') ?>
                </a>
                <form method="POST" action="index.php?page=pumps&action=delete" style="display:inline">
                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">
                    <input type="hidden" name="id" value="<?= (int)$pump['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-danger-outline"
                       data-confirm="<?= e(__('Supprimer la pompe #')) ?><?= (int)$pump['number'] ?><?= e(__(' ?')) ?>">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php endif; ?>

<script>
async function setStatus(id, status) {
    const fd = new FormData();
    fd.append('id', id);
    fd.append('status', status);
    fd.append('csrf_token', '<?= e($_SESSION['csrf_token'] ?? '') ?>');

    try {
        const res = await fetch('index.php?page=pumps&action=toggle_status', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: fd
        });

        const data = await res.json();
        if (data.success) {
            window.location.reload();
        } else {
            alert(data.message || '<?= e(__('Erreur lors du changement de statut.')) ?>');
        }
    } catch(e) {
        alert('<?= e(__('Erreur réseau.')) ?>');
    }
}
</script>

<?php
elseif ($action === 'create' || $action === 'edit'):
    $isEdit     = ($action === 'edit');
    $formAction = 'index.php?page=pumps&action=' . $action . ($isEdit ? '&id=' . (int)$pump['id'] : '');

    $v = [
        'number'          => $old['number']          ?? '',
        'label'           => $old['label']           ?? '',
        'fuel_product_id' => $old['fuel_product_id'] ?? '',
        'status'          => $old['status']           ?? 'active',
        'notes'           => $old['notes']            ?? '',
    ];

    $statusOptions = [
        'active'      => 'Active',
        'maintenance' => 'En maintenance',
        'inactive'    => 'Inactive',
    ];
?>

<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">
            <i class="fa-solid fa-<?= $isEdit ? 'pen-to-square' : 'plus-circle' ?>"></i>
            <?= $isEdit ? __('Modifier la pompe') : __('Nouvelle pompe') ?>
        </h1>
        <p class="page-subtitle">
            <?= $isEdit ? __('Modification de « ') . e($pump['label']) . __(' »') : __('Ajouter une pompe à la station') ?>
        </p>
    </div>
    <div class="page-header-right">
        <a href="index.php?page=pumps&action=list" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> <?= __('Retour') ?>
        </a>
    </div>
</div>

<?php if (!empty($errors['global'])): ?>
    <div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i> <?= e($errors['global']) ?></div>
<?php endif; ?>

<div class="card form-card-single">
    <div class="card-body">
        <form method="POST" action="<?= $formAction ?>" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>">

            <div class="form-row">
                <div class="form-group form-col-sm">
                    <label class="form-label" for="number"><?= __('Numéro') ?> <span class="required">*</span></label>
                    <input type="number" id="number" name="number" min="1"
                        class="form-control <?= isset($errors['number']) ? 'is-invalid' : '' ?>"
                        value="<?= e($v['number']) ?>" placeholder="1" required>
                    <?php if (isset($errors['number'])): ?>
                        <div class="invalid-feedback"><?= e($errors['number']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group form-col-lg">
                    <label class="form-label" for="label"><?= __('Libellé') ?> <span class="required">*</span></label>
                    <input type="text" id="label" name="label"
                        class="form-control <?= isset($errors['label']) ? 'is-invalid' : '' ?>"
                        value="<?= e($v['label']) ?>" placeholder="Ex : Pompe 1 — SP95" required>
                    <?php if (isset($errors['label'])): ?>
                        <div class="invalid-feedback"><?= e($errors['label']) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group form-col-2">
                    <label class="form-label" for="fuel_product_id"><?= __('Carburant associé') ?> <span class="required">*</span></label>
                    <select id="fuel_product_id" name="fuel_product_id"
                        class="form-control <?= isset($errors['fuel_product_id']) ? 'is-invalid' : '' ?>" required>
                        <option value=""><?= __('— Sélectionner —') ?></option>
                        <?php foreach ($fuels as $f): ?>
                            <option value="<?= (int)$f['id'] ?>"
                                <?= (int)$v['fuel_product_id'] === (int)$f['id'] ? 'selected' : '' ?>>
                                <?= e($f['name']) ?> (<?= e($f['code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['fuel_product_id'])): ?>
                        <div class="invalid-feedback"><?= e($errors['fuel_product_id']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group form-col-2">
                    <label class="form-label" for="status"><?= __('Statut') ?></label>
                    <select id="status" name="status" class="form-control">
                        <?php foreach ($statusOptions as $val => $lbl): ?>
                            <option value="<?= $val ?>" <?= $v['status'] === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="notes"><?= __('Notes (optionnel)') ?></label>
                <textarea id="notes" name="notes" class="form-control" rows="3"
                    placeholder="<?= e(__('Observations, historique de maintenance…')) ?>"><?= e($v['notes']) ?></textarea>
            </div>

            <div class="form-actions">
                <a href="index.php?page=pumps&action=list" class="btn btn-secondary">
                    <i class="fa-solid fa-xmark"></i> <?= __('Annuler') ?>
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <?= $isEdit ? __('Enregistrer les modifications') : __('Créer la pompe') ?>
                </button>
            </div>
        </form>
    </div>
</div>

<?php endif; ?>
