<?php
// views/pages/reports.php
?>
<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-chart-bar"></i> Rapports</h1>
        <p class="page-subtitle">Analyse des performances</p>
    </div>
    <div style="display:flex;gap:10px;align-items:center;">
        <button class="btn btn-success" onclick="genererRapportPDF()">
            <i class="fa-solid fa-file-pdf"></i> Rapport mensuel PDF
        </button>
    </div>
</div>

<!-- Filtre période -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px 20px;">
        <form method="GET" action="index.php" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
            <input type="hidden" name="page" value="reports">
            <div><label class="form-label">Début</label><input type="date" name="from" class="form-control" value="<?= e($from) ?>"></div>
            <div><label class="form-label">Fin</label><input type="date" name="to" class="form-control" value="<?= e($to) ?>"></div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Appliquer</button>
            <a href="index.php?page=reports" class="btn btn-outline"><i class="fa-solid fa-rotate-left"></i></a>
        </form>
    </div>
</div>

<!-- Stats période -->
<div class="stats-grid" style="margin-bottom:24px;">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(59,130,246,.12);color:#4880FF"><i class="fa-solid fa-receipt"></i></div>
        <div class="stat-info"><p class="stat-label">Ventes (période)</p><h3 class="stat-value"><?= number_format($periodStats['count']) ?></h3></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(16,185,129,.12);color:#10B981"><i class="fa-solid fa-coins"></i></div>
        <div class="stat-info"><p class="stat-label">CA (période)</p><h3 class="stat-value"><?= formatMoney($periodStats['revenue']) ?></h3></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(139,92,246,.12);color:#8b5cf6"><i class="fa-solid fa-droplet"></i></div>
        <div class="stat-info"><p class="stat-label">Volume (période)</p><h3 class="stat-value"><?= formatVolume($periodStats['volume']) ?></h3></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(255,167,86,.12);color:#f59e0b"><i class="fa-solid fa-receipt"></i></div>
        <div class="stat-info"><p class="stat-label">CA aujourd'hui</p><h3 class="stat-value"><?= formatMoney($todayStats['revenue'] ?? 0) ?></h3></div>
    </div>
</div>

<!-- Graphiques -->
<div class="grid-2" style="gap:20px;margin-bottom:20px;">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Revenus 30 derniers jours</h3></div>
        <div class="card-body"><canvas id="chartRevenue" height="200"></canvas></div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title">CA par carburant</h3></div>
        <div class="card-body"><canvas id="chartFuel" height="200"></canvas></div>
    </div>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
    <div class="card">
        <div class="card-header"><h3 class="card-title">CA par mode de paiement</h3></div>
        <div class="card-body"><canvas id="chartPayment" height="200"></canvas></div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title">Niveaux de stock actuels</h3></div>
        <div class="card-body"><canvas id="chartStock" height="200"></canvas></div>
    </div>
</div>

<!-- Tableau par carburant -->
<div class="card">
    <div class="card-header"><h3 class="card-title">Détail par carburant — <?= e($from) ?> → <?= e($to) ?></h3></div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Carburant</th><th>CA</th><th>Volume</th></tr></thead>
            <tbody>
            <?php if (empty($byFuel)): ?>
                <tr><td colspan="3" style="text-align:center;color:#9ca3af;padding:30px;">Aucune donnée</td></tr>
            <?php else: ?>
            <?php foreach ($byFuel as $row): ?>
            <tr>
                <td><?= e($row['name'] ?? $row['fuel_name'] ?? '—') ?></td>
                <td><strong><?= formatMoney($row['revenue']) ?></strong></td>
                <td><?= formatVolume($row['volume']) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const dailyData = <?= json_encode($dailyRevenue) ?>;
const fuelData  = <?= json_encode($byFuel) ?>;
const payData   = <?= json_encode($byPayment) ?>;
const stockData = <?= json_encode($stockLevels) ?>;

// Revenus 30j
new Chart(document.getElementById('chartRevenue'), {
    type: 'line',
    data: {
        labels: dailyData.map(d => d.day),
        datasets: [{
            label: 'CA (Ar)',
            data: dailyData.map(d => parseFloat(d.revenue)||0),
            borderColor: '#4880FF', backgroundColor: 'rgba(72,128,255,.1)',
            fill: true, tension: 0.4, pointRadius: 3
        }]
    },
    options: { responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}} }
});
// Par carburant
new Chart(document.getElementById('chartFuel'), {
    type: 'doughnut',
    data: {
        labels: fuelData.map(d => d.name || d.fuel_name),
        datasets: [{ data: fuelData.map(d => parseFloat(d.revenue)||0),
            backgroundColor: ['#4880FF','#10B981','#8B5CF6','#F59E0B','#EF4444'] }]
    },
    options: { responsive:true, plugins:{legend:{position:'bottom'}} }
});
// Paiement
const pmLabels = { cash:'Espèces', card:'Carte', transfer:'Virement', credit:'Crédit' };
new Chart(document.getElementById('chartPayment'), {
    type: 'bar',
    data: {
        labels: payData.map(d => pmLabels[d.payment_method]||d.payment_method),
        datasets: [{ label:'CA', data: payData.map(d => parseFloat(d.revenue)||0),
            backgroundColor: '#8280FF', borderRadius: 6 }]
    },
    options: { responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}} }
});
// Stock
new Chart(document.getElementById('chartStock'), {
    type: 'bar',
    data: {
        labels: stockData.map(d => d.fuel_name),
        datasets: [
            { label:'Stock actuel', data: stockData.map(d=>parseFloat(d.current_stock)||0), backgroundColor:'#00B69B', borderRadius:4 },
            { label:'Minimum', data: stockData.map(d=>parseFloat(d.min_threshold)||0), backgroundColor:'#EF3826', borderRadius:4 }
        ]
    },
    options: { responsive:true, scales:{y:{beginAtZero:true}} }
});
</script>
<script>
async function genererRapportPDF() {
    const btn  = document.querySelector('[onclick="genererRapportPDF()"]');
    const from = document.querySelector('[name="from"]')?.value || '<?= date('Y-m-01') ?>';
    const to   = document.querySelector('[name="to"]')?.value   || '<?= date('Y-m-d') ?>';

    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Génération…';

    try {
        const resp = await fetch(`index.php?page=reports&action=pdf&from=${from}&to=${to}`);
        const data = await resp.json();

        if (!data.success) throw new Error(data.message);

        const html = `<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Rapport Mensuel</title>
<style>
  body { font-family:Arial,sans-serif; font-size:13px; margin:40px; line-height:1.8; }
  h1   { font-size:22px; color:#4880FF; border-bottom:2px solid #4880FF; padding-bottom:8px; }
  h2   { font-size:16px; color:#202224; margin-top:20px; }
  table { width:100%; border-collapse:collapse; margin:16px 0; }
  th,td { border:1px solid #ddd; padding:8px 10px; text-align:left; }
  th { background:#f5f6fa; }
  .total-row { background:#e8f0fe; font-weight:bold; }
  .footer { margin-top:40px; font-size:10px; color:#9197B3; border-top:1px solid #E8EAED; padding-top:10px; text-align:center; }
</style>
</head>
<body>
<h1>⛽ FuelMind AI — Rapport Mensuel</h1>
<p>Période : ${from} → ${to}</p>
<h2>Ventes par carburant</h2>
<table>
<tr><th>Carburant</th><th>CA (Ar)</th><th>Volume (L)</th></tr>
${data.byFuel.map(f => `<tr><td>${f.name||f.fuel_name}</td><td>${(f.revenue||0).toLocaleString('fr-MG')} Ar</td><td>${parseFloat(f.volume||0).toFixed(1)} L</td></tr>`).join('')}
<tr class="total-row"><td>Total</td><td>${(data.sales.revenue||0).toLocaleString('fr-MG')} Ar</td><td>${parseFloat(data.sales.volume||0).toFixed(1)} L</td></tr>
</table>
<h2>Niveaux de stock</h2>
<table>
<tr><th>Carburant</th><th>Stock</th><th>Seuil min.</th><th>Capacité max.</th></tr>
${data.stock.map(s => `<tr><td>${s.name}</td><td>${parseFloat(s.current_stock||0).toFixed(1)} L</td><td>${parseFloat(s.min_threshold||0).toFixed(1)} L</td><td>${parseFloat(s.max_capacity||0).toFixed(1)} L</td></tr>`).join('')}
</table>
<div class="footer">Document généré automatiquement par FuelMind AI — ${new Date().toLocaleDateString('fr-FR')}</div>
<script>window.onload=function(){window.print();window.onafterprint=function(){window.close();};};<\/script>
</body></html>`;

        const blob = new Blob([html], {type:'text/html'});
        window.open(URL.createObjectURL(blob), '_blank');
    } catch(e) {
        alert('Erreur : ' + e.message);
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-file-pdf"></i> Rapport mensuel PDF';
    }
}
</script>
