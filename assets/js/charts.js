// assets/js/charts.js
// Graphiques Chart.js pour le dashboard FuelMind AI

document.addEventListener('DOMContentLoaded', () => {
    initCharts();
});

function initCharts() {
    // Récupérer les données injectées depuis DashboardController
    const daily   = window.FuelMind?.dailyRevenue   || [];
    const byFuel  = window.FuelMind?.revenueByFuel  || [];
    const byPay   = window.FuelMind?.revenueByPay   || [];

    const palette = {
        primary : '#4880FF',
        purple  : '#8280FF',
        success : '#00B69B',
        warning : '#FFA756',
        danger  : '#EF3826',
        border  : '#E8EAED',
        muted   : '#9197B3',
    };

    const defaultFont = { family: "'Inter', sans-serif", size: 12 };

    Chart.defaults.font              = defaultFont;
    Chart.defaults.color             = palette.muted;
    Chart.defaults.plugins.legend.display = false;

    // ── 1. Revenus 7 derniers jours ──────────────────
    const ctxRevenue = document.getElementById('chartDailyRevenue');
    if (ctxRevenue && daily.length) {
        new Chart(ctxRevenue, {
            type: 'line',
            data: {
                labels: daily.map(d => formatDay(d.day)),
                datasets: [{
                    label: 'CA (Ar)',
                    data : daily.map(d => parseFloat(d.revenue) || 0),
                    borderColor       : palette.primary,
                    backgroundColor   : hexAlpha(palette.primary, 0.08),
                    fill              : true,
                    tension           : 0.45,
                    pointRadius       : 4,
                    pointHoverRadius  : 6,
                    pointBackgroundColor: palette.primary,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { callbacks: {
                    label: ctx => ' ' + formatMoney(ctx.raw)
                }}},
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, ticks: { callback: v => formatMoneyShort(v) },
                         grid: { color: palette.border } }
                }
            }
        });
    }

    // ── 2. Volume 7 derniers jours ───────────────────
    const ctxVolume = document.getElementById('chartDailyVolume');
    if (ctxVolume && daily.length) {
        new Chart(ctxVolume, {
            type: 'bar',
            data: {
                labels: daily.map(d => formatDay(d.day)),
                datasets: [{
                    label: 'Volume (L)',
                    data : daily.map(d => parseFloat(d.volume) || 0),
                    backgroundColor: hexAlpha(palette.success, 0.75),
                    borderRadius   : 6,
                    borderSkipped  : false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { callbacks: {
                    label: ctx => ' ' + formatVol(ctx.raw)
                }}},
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, ticks: { callback: v => v + ' L' },
                         grid: { color: palette.border } }
                }
            }
        });
    }

    // ── 3. CA par carburant (donut) ──────────────────
    const ctxFuel = document.getElementById('chartByFuel');
    if (ctxFuel && byFuel.length) {
        const colors = [palette.primary, palette.success, palette.purple, palette.warning, palette.danger];
        new Chart(ctxFuel, {
            type: 'doughnut',
            data: {
                labels  : byFuel.map(d => d.name || d.fuel_name || '—'),
                datasets: [{
                    data           : byFuel.map(d => parseFloat(d.revenue) || 0),
                    backgroundColor: colors,
                    borderWidth    : 2,
                    borderColor    : '#fff',
                    hoverOffset    : 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        display : true,
                        position: 'bottom',
                        labels  : { padding: 14, usePointStyle: true, pointStyleWidth: 8 }
                    },
                    tooltip: { callbacks: {
                        label: ctx => ' ' + ctx.label + ' : ' + formatMoney(ctx.raw)
                    }}
                }
            }
        });
    }

    // ── 4. CA par mode de paiement (bar horizontal) ──
    const ctxPay = document.getElementById('chartByPayment');
    if (ctxPay && byPay.length) {
        const pmLabels = { cash:'Espèces', card:'Carte', transfer:'Virement', credit:'Crédit' };
        const pmColors = { cash: palette.success, card: palette.primary,
                           transfer: palette.purple, credit: palette.warning };
        new Chart(ctxPay, {
            type: 'bar',
            data: {
                labels  : byPay.map(d => pmLabels[d.payment_method] || d.payment_method),
                datasets: [{
                    label          : 'CA',
                    data           : byPay.map(d => parseFloat(d.revenue) || 0),
                    backgroundColor: byPay.map(d => pmColors[d.payment_method] || palette.muted),
                    borderRadius   : 6,
                    borderSkipped  : false,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { callbacks: {
                    label: ctx => ' ' + formatMoney(ctx.raw)
                }}},
                scales: {
                    x: { beginAtZero: true, ticks: { callback: v => formatMoneyShort(v) },
                         grid: { color: palette.border } },
                    y: { grid: { display: false } }
                }
            }
        });
    }
}

// ── Utilitaires ──────────────────────────────────────
function formatDay(dateStr) {
    if (!dateStr) return '';
    const d = new Date(dateStr);
    return d.toLocaleDateString('fr-MA', { day: '2-digit', month: 'short' });
}

function formatMoney(n) {
    return new Intl.NumberFormat('fr-MG', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(n) + ' Ar';
}

function formatMoneyShort(n) {
    if (n >= 1_000_000) return (n / 1_000_000).toFixed(1) + 'M';
    if (n >= 1_000)     return (n / 1_000).toFixed(0) + 'k';
    return n;
}

function formatVol(n) {
    return new Intl.NumberFormat('fr-MA', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(n) + ' L';
}

function hexAlpha(hex, alpha) {
    const r = parseInt(hex.slice(1,3),16);
    const g = parseInt(hex.slice(3,5),16);
    const b = parseInt(hex.slice(5,7),16);
    return `rgba(${r},${g},${b},${alpha})`;
}