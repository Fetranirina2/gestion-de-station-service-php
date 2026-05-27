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

<div class="page-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem">
    <div class="page-header-left">
        <h1 class="page-title"><i class="fa-solid fa-chart-line"></i> Dashboard</h1>
        <p class="page-subtitle"><?= __('Vue d\'ensemble en temps réel') ?></p>
    </div>
    <div class="page-header-right" style="text-align:right">
        <div id="dashboard-clock" style="font-size:0.95rem;font-weight:600;color:var(--txt);white-space:nowrap"></div>
        <div id="dashboard-refresh" style="font-size:0.8rem;color:var(--muted);margin-top:2px">Actualisation dans 60s</div>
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
            <div class="stat-value" data-target="<?= $todaySales['revenue'] ?? 0 ?>" data-format="money"><?= formatMoney($todaySales['revenue'] ?? 0) ?></div>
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
            <div class="stat-value" data-target="<?= $monthSales['revenue'] ?? 0 ?>" data-format="money"><?= formatMoney($monthSales['revenue'] ?? 0) ?></div>
            <div class="stat-sub"><?= number_format($monthSales['count'] ?? 0) ?> <?= __('transactions') ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(245,158,11,0.15)">
            <i class="fa-solid fa-gas-pump" style="color:#f59e0b"></i>
        </div>
        <div class="stat-body">
            <div class="stat-label"><?= __('Pompes actives') ?></div>
            <div class="stat-value"><span data-target="<?= $pumpsInfo['active'] ?? 0 ?>" data-format="int"><?= $pumpsInfo['active'] ?? 0 ?></span> / <?= $pumpsInfo['total'] ?? 0 ?></div>
            <div class="stat-sub"><?= __('en service') ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(239,68,68,0.15)">
            <i class="fa-solid fa-triangle-exclamation" style="color:#ef4444"></i>
        </div>
        <div class="stat-body">
            <div class="stat-label"><?= __('Stocks bas') ?></div>
            <div class="stat-value" data-target="<?= $lowStock['count'] ?? 0 ?>" data-format="int"><?= $lowStock['count'] ?? 0 ?></div>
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
                    $pct = min(100, $pct);
                    $over = $s['max_capacity'] > 0 && $s['current_stock'] > $s['max_capacity'];
                    $color = $over ? '#ef4444' : ($pct < 20 ? '#ef4444' : ($pct < 50 ? '#f59e0b' : '#22c55e'));
                ?>
                <div style="margin-bottom:1rem">
                    <div style="display:flex;justify-content:space-between;margin-bottom:.3rem">
                        <span><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:<?= e($s['color_hex'] ?? '#888') ?>;margin-right:6px"></span><?= e($s['name']) ?></span>
                        <span class="text-muted"><?= number_format($s['current_stock'], 0) ?> / <?= number_format($s['max_capacity'], 0) ?> L</span>
                    </div>
                    <div style="background:rgba(255,255,255,0.06);border-radius:4px;height:8px;overflow:hidden">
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
// Graphique CA 7 jours + moyenne mobile
(function() {
    const labels  = <?= json_encode($chartLabels  ?? []) ?>;
    const revenue = <?= json_encode($chartRevenue ?? []) ?>;
    const ctx = document.getElementById('revenueChart');
    if (!ctx || !window.Chart) return;

    const ma7 = revenue.map((_, i) => {
        const start = Math.max(0, i - 6);
        const slice = revenue.slice(start, i + 1);
        return slice.reduce((a, b) => a + b, 0) / slice.length;
    });

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'CA (Ar)',
                data: revenue,
                backgroundColor: 'rgba(72,128,255,0.6)',
                borderRadius: 6,
            },{
                label: 'Moy. mobile 7j (Ar)',
                data: ma7,
                type: 'line',
                borderColor: 'rgba(16,185,129,0.8)',
                backgroundColor: 'rgba(16,185,129,0.8)',
                pointRadius: 3,
                borderDash: [4, 4],
                pointBackgroundColor: 'rgba(16,185,129,0.8)',
                tension: 0.3,
                fill: false,
            }]
        },
        options: { responsive: true, plugins: { legend: { display: true, position: 'top' } } }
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

// Horloge temps réel + timer refresh 60s
(function() {
    const clockEl = document.getElementById('dashboard-clock');
    const refreshEl = document.getElementById('dashboard-refresh');
    if (!clockEl) return;

    const days = ['Dimanche','Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'];
    const months = ['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'];

    function updateClock() {
        const now = new Date();
        clockEl.textContent = days[now.getDay()] + ' ' + now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear()
            + ' — ' + String(now.getHours()).padStart(2,'0') + ':' + String(now.getMinutes()).padStart(2,'0')
            + ':' + String(now.getSeconds()).padStart(2,'0');
    }
    updateClock();
    setInterval(updateClock, 1000);

    if (refreshEl) {
        let remaining = 60;
        setInterval(function () {
            remaining--;
            if (remaining <= 0) { location.reload(); return; }
            refreshEl.textContent = 'Actualisation dans ' + remaining + 's';
        }, 1000);
    }
})();

// Animation des compteurs KPI
(function() {
    function easeOut(t) { return 1 - Math.pow(1 - t, 3); }

    document.querySelectorAll('[data-target]').forEach(function (el) {
        var target = parseFloat(el.dataset.target);
        if (isNaN(target)) return;
        var isMoney = el.dataset.format === 'money';
        var duration = 1200;
        var startTime = null;
        var origText = el.textContent;

        function formatMoney(val) {
            var parts = val.toFixed(2).split('.');
            var intPart = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
            return intPart + ',' + parts[1] + ' Ar';
        }

        function animate(ts) {
            if (!startTime) startTime = ts;
            var elapsed = ts - startTime;
            var progress = Math.min(elapsed / duration, 1);
            var eased = easeOut(progress);
            var current = target * eased;

            el.textContent = isMoney ? formatMoney(current) : Math.round(current);

            if (progress < 1) {
                requestAnimationFrame(animate);
            }
        }
        requestAnimationFrame(animate);
    });
})();
</script>
