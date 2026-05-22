<?php
// Vue du tableau de bord — variables préparées par DashboardController

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<?php if ($flash): ?>
<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible" role="alert">
    <i class="fa-solid fa-<?= $flash['type'] === 'success' ? 'circle-check' : 'circle-xmark' ?>"></i>
    <?= e($flash['message']) ?>
    <button type="button" class="alert-close" onclick="this.parentElement.remove()">
        <i class="fa-solid fa-xmark"></i>
    </button>
</div>
<?php endif; ?>

<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title"><i class="fa-solid fa-chart-line"></i> Dashboard</h1>
        <p class="page-subtitle"><?= __('Vue d\'ensemble en temps réel') ?></p>
    </div>
</div>

<!-- KPI Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(72,128,255,0.15)">
            <i class="fa-solid fa-money-bill-wave" style="color:#4880FF"></i>
        </div>
        <div class="stat-body">
            <div class="stat-label"><?= __('CA aujourd\'hui') ?></div>
            <div class="stat-value"><?= formatMoney($todaySales['revenue'] ?? 0) ?></div>
            <div class="stat-sub <?= ($revenueEvolution ?? 0) >= 0 ? 'text-success' : 'text-danger' ?>">
                <?= ($revenueEvolution ?? 0) >= 0 ? '▲' : '▼' ?> <?= abs($revenueEvolution ?? 0) ?>% <?= __('vs hier') ?>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(16,185,129,0.15)">
            <i class="fa-solid fa-receipt" style="color:#10B981"></i>
        </div>
        <div class="stat-body">
            <div class="stat-label"><?= __('Ventes du mois') ?></div>
            <div class="stat-value"><?= formatMoney($monthSales['revenue'] ?? 0) ?></div>
            <div class="stat-sub"><?= number_format($monthSales['count'] ?? 0) ?> <?= __('transactions') ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(245,158,11,0.15)">
            <i class="fa-solid fa-gas-pump" style="color:#f59e0b"></i>
        </div>
        <div class="stat-body">
            <div class="stat-label"><?= __('Pompes actives') ?></div>
            <div class="stat-value"><?= $pumpsInfo['active'] ?? 0 ?> / <?= $pumpsInfo['total'] ?? 0 ?></div>
            <div class="stat-sub"><?= __('en service') ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(239,68,68,0.15)">
            <i class="fa-solid fa-triangle-exclamation" style="color:#ef4444"></i>
        </div>
        <div class="stat-body">
            <div class="stat-label"><?= __('Stocks bas') ?></div>
            <div class="stat-value"><?= $lowStock['count'] ?? 0 ?></div>
            <div class="stat-sub"><?= __('carburant(s) sous le seuil') ?></div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row" style="display:flex;flex-wrap:wrap;gap:1.5rem;margin-top:1.5rem">
    <!-- Bar chart: CA 7 jours -->
    <div class="card" style="flex:2;min-width:300px">
        <div class="card-header">
            <h3 class="card-title"><?= __('Chiffre d\'affaires — 7 derniers jours') ?></h3>
        </div>
        <div class="card-body">
            <canvas id="revenueChart" height="120"></canvas>
        </div>
    </div>

    <!-- Donut: par carburant -->
    <div class="card" style="flex:1;min-width:250px">
        <div class="card-header">
            <h3 class="card-title"><?= __('Ventes par carburant') ?></h3>
        </div>
        <div class="card-body" style="display:flex;align-items:center;justify-content:center">
            <canvas id="fuelDonut" height="180"></canvas>
        </div>
    </div>
</div>

<!-- Stock levels + Recent sales -->
<div class="row" style="display:flex;flex-wrap:wrap;gap:1.5rem;margin-top:1.5rem">
    <!-- Stocks -->
    <div class="card" style="flex:1;min-width:280px">
        <div class="card-header">
            <h3 class="card-title"><?= __('Niveaux de stock') ?></h3>
        </div>
        <div class="card-body">
            <?php if (empty($stocks)): ?>
                <p class="text-muted"><?= __('Aucun stock enregistré.') ?></p>
            <?php else: ?>
                <?php foreach ($stocks as $s): ?>
                <?php
                    $pct = $s['max_capacity'] > 0 ? round(($s['current_stock'] / $s['max_capacity']) * 100) : 0;
                    $color = $pct < 20 ? '#ef4444' : ($pct < 50 ? '#f59e0b' : '#22c55e');
                ?>
                <div style="margin-bottom:1rem">
                    <div style="display:flex;justify-content:space-between;margin-bottom:.3rem">
                        <span><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:<?= e($s['color_hex'] ?? '#888') ?>;margin-right:6px"></span><?= e($s['name']) ?></span>
                        <span class="text-muted"><?= number_format($s['current_stock'], 0) ?> / <?= number_format($s['max_capacity'], 0) ?> L</span>
                    </div>
                    <div style="background:rgba(255,255,255,0.06);border-radius:4px;height:8px">
                        <div style="width:<?= $pct ?>%;background:<?= $color ?>;border-radius:4px;height:8px;transition:.3s"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent sales -->
    <div class="card" style="flex:2;min-width:300px">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
            <h3 class="card-title"><?= __('Dernières ventes') ?></h3>
            <a href="index.php?page=sales" class="btn btn-sm btn-outline"><?= __('Voir tout') ?></a>
        </div>
        <div class="card-body" style="padding:0">
            <?php if (empty($recentSales)): ?>
                <p class="text-muted" style="padding:1rem"><?= __('Aucune vente enregistrée.') ?></p>
            <?php else: ?>
            <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th><?= __('Réf.') ?></th>
                        <th><?= __('Carburant') ?></th>
                        <th><?= __('Pompe') ?></th>
                        <th><?= __('Montant') ?></th>
                        <th><?= __('Paiement') ?></th>
                        <th><?= __('Heure') ?></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($recentSales as $s): ?>
                <tr>
                    <td><code><?= e($s['reference']) ?></code></td>
                    <td>
                        <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:<?= e($s['color_hex'] ?? '#888') ?>;margin-right:4px"></span>
                        <?= e($s['fuel_name']) ?>
                    </td>
                    <td>#<?= e($s['pump_number']) ?></td>
                    <td><?= formatMoney($s['total_amount']) ?></td>
                    <td><span class="badge"><?= e($s['payment_method']) ?></span></td>
                    <td class="text-muted"><?= date('H:i', strtotime($s['sold_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Graphique CA 7 jours
(function() {
    const labels  = <?= json_encode($chartLabels  ?? []) ?>;
    const revenue = <?= json_encode($chartRevenue ?? []) ?>;
    const ctx = document.getElementById('revenueChart');
    if (!ctx || !window.Chart) return;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'CA (Ar)',
                data: revenue,
                backgroundColor: 'rgba(72,128,255,0.6)',
                borderRadius: 6,
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });
})();

// Donut carburants
(function() {
    const fuelData = <?= json_encode(array_values($fuelChart ?? [])) ?>;
    const ctx = document.getElementById('fuelDonut');
    if (!ctx || !window.Chart || !fuelData.length) return;
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels:   fuelData.map(f => f.name),
            datasets: [{
                data:            fuelData.map(f => parseFloat(f.revenue)),
                backgroundColor: fuelData.map(f => f.color_hex || '#4880FF'),
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });
})();
</script>
