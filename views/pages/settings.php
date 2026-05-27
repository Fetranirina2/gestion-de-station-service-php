<?php
// settings.php — Variables : $settings (tableau key => value)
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
        <h1 class="page-title"><i class="fa-solid fa-gear"></i> <?= __('Configuration') ?></h1>
        <p class="page-subtitle"><?= __('Paramètres généraux de la station') ?></p>
    </div>
</div>

<form method="POST" action="index.php?page=settings&action=save">
    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">

    <div class="card" style="margin-bottom:20px">
        <div class="card-header"><h3 class="card-title"><?= __('Informations de la station') ?></h3></div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div class="form-group">
                    <label class="form-label"><?= __('Nom de la station') ?></label>
                    <input type="text" name="station_name" class="form-control"
                           value="<?= e($settings['station_name'] ?? '') ?>"
                           placeholder="Ma Station">
                </div>
                <div class="form-group">
                    <label class="form-label"><?= __('Adresse') ?></label>
                    <input type="text" name="station_address" class="form-control"
                           value="<?= e($settings['station_address'] ?? '') ?>"
                           placeholder="123 Rue Exemple">
                </div>
                <div class="form-group">
                    <label class="form-label"><?= __('Téléphone') ?></label>
                    <input type="text" name="station_phone" class="form-control"
                           value="<?= e($settings['station_phone'] ?? '') ?>"
                           placeholder="+261 XX XX XXX XX">
                </div>
                <div class="form-group">
                    <label class="form-label"><?= __('Email') ?></label>
                    <input type="email" name="station_email" class="form-control"
                           value="<?= e($settings['station_email'] ?? '') ?>"
                           placeholder="contact@station.com">
                </div>
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom:20px">
        <div class="card-header"><h3 class="card-title"><?= __('Préférences') ?></h3></div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div class="form-group">
                    <label class="form-label"><?= __('Devise') ?></label>
                    <select name="currency" class="form-control" style="height:36px;border-radius:6px">
                        <option value="Ar"  <?= ($settings['currency'] ?? 'Ar') === 'Ar'  ? 'selected' : '' ?>>Ar (Ariary)</option>
                        <option value="EUR" <?= ($settings['currency'] ?? 'Ar') === 'EUR' ? 'selected' : '' ?>>EUR (Euro)</option>
                        <option value="USD" <?= ($settings['currency'] ?? 'Ar') === 'USD' ? 'selected' : '' ?>>USD (Dollar)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label"><?= __('Nom sur les tickets') ?></label>
                    <input type="text" name="ticket_name" class="form-control"
                           value="<?= e($settings['ticket_name'] ?? 'FuelMind AI') ?>"
                           placeholder="FuelMind AI">
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:12px;justify-content:flex-end;padding-top:16px;border-top:1px solid rgba(255,255,255,0.06)">
        <a href="index.php?page=dashboard" class="btn btn-outline"><?= __('Annuler') ?></a>
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i> <?= __('Enregistrer') ?>
        </button>
    </div>
</form>

<script>
setTimeout(function(){var el=document.getElementById('flash-alert');if(el)el.remove();},4000);
</script>
