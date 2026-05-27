<?php
// Page des rapports : affiche les graphiques de ventes, le chiffre
// d'affaires par carburant, et génère une analyse IA avec Groq.
// Propose aussi un export PDF des données.

require_once APP_ROOT . '/models/Sale.php';
require_once APP_ROOT . '/models/Stock.php';
require_once APP_ROOT . '/models/FuelProduct.php';

class ReportController {
    private Sale $sale;
    private Stock $stock;
    private FuelProduct $fuel;

    public function __construct() {
        requireAuth();
        $this->sale  = new Sale();
        $this->stock = new Stock();
        $this->fuel  = new FuelProduct();
    }

    public function index(): void {
        $from = $_GET['from'] ?? date('Y-m-01');
        $to   = $_GET['to']   ?? date('Y-m-d');
        $from = validateDate($from, 'Y-m-d') ? $from : date('Y-m-01');
        $to   = validateDate($to, 'Y-m-d') ? $to : date('Y-m-d');

        $dailyRevenue  = $this->sale->getDailyRevenue(30);
        $byFuel        = $this->sale->getRevenueByFuel($from, $to);
        $byPayment     = $this->sale->getRevenueByPaymentMethod($from, $to);
        $todayStats    = $this->sale->getTodayStats();

        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT COUNT(*) AS count, COALESCE(SUM(total_amount),0) AS revenue, COALESCE(SUM(volume_liters), 0) AS volume
            FROM sales WHERE DATE(sold_at) BETWEEN ? AND ?
        ");
        $stmt->execute([$from, $to]);
        $periodStats = $stmt->fetch();

        $prevStats = ['count' => 0, 'revenue' => 0, 'volume' => 0];
        $prevFrom = $prevTo = '';
        if ($from && $to) {
            $days = max(1, round((strtotime($to) - strtotime($from)) / 86400));
            $prevTo   = date('Y-m-d', strtotime($from . ' -1 day'));
            $prevFrom = date('Y-m-d', strtotime($prevTo . ' -' . $days . ' days'));
            $st = $db->prepare("
                SELECT COUNT(*) AS count, COALESCE(SUM(total_amount),0) AS revenue, COALESCE(SUM(volume_liters),0) AS volume
                FROM sales WHERE DATE(sold_at) BETWEEN ? AND ?
            ");
            $st->execute([$prevFrom, $prevTo]);
            $prevStats = $st->fetch();
        }

        $fuels       = $this->fuel->getAllActive();
        $stockLevels = $this->stock->getAllLevels();

        $pageTitle = 'Rapports';
        require_once APP_ROOT . '/views/layout/header.php';
        require_once APP_ROOT . '/views/layout/sidebar.php';
        echo '<div class="main-content">';
        require_once APP_ROOT . '/views/layout/navbar.php';
        require_once APP_ROOT . '/views/pages/reports.php';
        require_once APP_ROOT . '/views/layout/footer.php';
        echo '</div>';
    }

    public function pdf(): void {
        header('Content-Type: application/json');
        $from = $_GET['from'] ?? date('Y-m-01');
        $to   = $_GET['to']   ?? date('Y-m-d');
        $from = validateDate($from, 'Y-m-d') ? $from : date('Y-m-01');
        $to   = validateDate($to, 'Y-m-d') ? $to : date('Y-m-d');

        $db = Database::getInstance();

        $stmt = $db->prepare("SELECT COUNT(*) AS count, COALESCE(SUM(total_amount),0) AS revenue, COALESCE(SUM(volume_liters),0) AS volume FROM sales WHERE DATE(sold_at) BETWEEN ? AND ?");
        $stmt->execute([$from, $to]);
        $sales = $stmt->fetch();

        $stmt = $db->prepare("SELECT fp.name, COALESCE(SUM(s.total_amount),0) AS revenue, COALESCE(SUM(s.volume_liters),0) AS volume FROM sales s JOIN fuel_products fp ON fp.id=s.fuel_product_id WHERE DATE(s.sold_at) BETWEEN ? AND ? GROUP BY fp.id, fp.name ORDER BY revenue DESC");
        $stmt->execute([$from, $to]);
        $byFuel = $stmt->fetchAll();

        $stmt = $db->query("SELECT fp.name, sl.current_stock, sl.min_threshold, sl.max_capacity FROM stock_levels sl JOIN fuel_products fp ON fp.id=sl.fuel_product_id");
        $stock = $stmt->fetchAll();

        $analysis = $this->generateAnalysis($sales, $byFuel, $stock, $from, $to);

        echo json_encode(['success' => true, 'sales' => $sales, 'byFuel' => $byFuel, 'stock' => $stock, 'analysis' => $analysis]);
        exit;
    }

    private function generateAnalysis(array $sales, array $byFuel, array $stock, string $from, string $to): string {
        try {
            require_once APP_ROOT . '/services/GroqProvider.php';
            $groq = new GroqProvider();

            $revenue = (float)$sales['revenue'];
            $volume = (float)$sales['volume'];
            $count = (int)$sales['count'];

            $fuelLines = [];
            foreach ($byFuel as $f) {
                $fuelLines[] = "- {$f['name']}: " . number_format((float)$f['revenue'], 0, ',', ' ') . " Ar (" . number_format((float)$f['volume'], 1, ',', ' ') . " L)";
            }
            $fuelStr = implode("\n", $fuelLines);

            $stockLines = [];
            foreach ($stock as $s) {
                $pct = $s['max_capacity'] > 0 ? round($s['current_stock'] / $s['max_capacity'] * 100, 1) : 0;
                $alert = $s['current_stock'] <= $s['min_threshold'] ? ' ⚠️ SOUS SEUIL' : '';
                $stockLines[] = "- {$s['name']}: " . number_format((float)$s['current_stock'], 1, ',', ' ') . " L / " . number_format((float)$s['max_capacity'], 1, ',', ' ') . " L ({$pct}%){$alert}";
            }
            $stockStr = implode("\n", $stockLines);

            $prevFrom = date('Y-m-d', strtotime($from . ' - ' . (date_diff(date_create($from), date_create($to))->days + 1) . ' days'));
            $prevTo = date('Y-m-d', strtotime($from . ' -1 day'));
            $db = Database::getInstance();
            $st = $db->prepare("SELECT COALESCE(SUM(total_amount),0) AS revenue, COALESCE(SUM(volume_liters),0) AS volume FROM sales WHERE DATE(sold_at) BETWEEN ? AND ?");
            $st->execute([$prevFrom, $prevTo]);
            $prev = $st->fetch();
            $prevRevenue = (float)$prev['revenue'];
            $trend = $prevRevenue > 0 ? round(($revenue - $prevRevenue) / $prevRevenue * 100, 1) : 0;

            $prompt = "Tu es un analyste financier expert en gestion de station-service. Rédige une **analyse professionnelle et concise** (max 10 lignes, en français) du rapport ci-dessous, comme si tu présentais à un directeur général.

Période: {$from} → {$to}
Ventes totales: {$count} transactions
Chiffre d'affaires: " . number_format($revenue, 0, ',', ' ') . " Ar
Volume total: " . number_format($volume, 1, ',', ' ') . " L
Tendance vs période précédente: " . ($trend >= 0 ? '+' : '') . "{$trend}%

Ventes par carburant:
{$fuelStr}

État des stocks:
{$stockStr}

Structure ta réponse ainsi:
- **Résumé** (1 phrase)
- **Points clés** (2-3 bullet points)
- **Recommandations** (2-3 recommandations actionnables)
- Ne pas inventer de chiffres. Sois factuel et précis.";

            $result = $groq->chat([
                ['role' => 'system', 'content' => 'Tu es un analyste financier expert en station-service. Réponds en français, concis, professionnel.'],
                ['role' => 'user', 'content' => $prompt]
            ]);

            if ($result['success']) {
                return $result['content'];
            }
        } catch (\Exception $e) {
            error_log('[Report] AI analysis failed: ' . $e->getMessage());
        }

        return $this->fallbackAnalysis($sales, $byFuel, $stock, $from, $to);
    }

    private function fallbackAnalysis(array $sales, array $byFuel, array $stock, string $from, string $to): string {
        $revenue = (float)$sales['revenue'];
        $volume = (float)$sales['volume'];
        $count = (int)$sales['count'];
        $ticketMoyen = $count > 0 ? $revenue / $count : 0;

        $lines = ["**Analyse de la période {$from} → {$to}**\n"];
        $lines[] = "- **Résumé** : {$count} ventes réalisées, CA de " . number_format($revenue, 0, ',', ' ') . " Ar, volume total de " . number_format($volume, 1, ',', ' ') . " L.";
        $lines[] = "- **Ticket moyen** : " . number_format($ticketMoyen, 2, ',', ' ') . " Ar par transaction.";

        $top = null;
        foreach ($byFuel as $f) {
            if (!$top || (float)$f['revenue'] > (float)$top['revenue']) $top = $f;
        }
        if ($top) {
            $pct = $revenue > 0 ? round((float)$top['revenue'] / $revenue * 100, 1) : 0;
            $lines[] = "- **Meilleur carburant** : {$top['name']} ({$pct}% du CA).";
        }

        $low = array_filter($stock, fn($s) => $s['current_stock'] <= $s['min_threshold']);
        if ($low) {
            $names = implode(', ', array_map(fn($s) => $s['name'], $low));
            $lines[] = "- **⚠️ Alertes stock** : {$names} sous le seuil minimum. Réapprovisionnement nécessaire.";
        }

        $lines[] = "- **Décision recommandée** : " . (count($low) > 0 ? "Prioriser les commandes fournisseurs pour les carburants en alerte. " : "Les stocks sont à des niveaux acceptables. ") . (count($byFuel) > 1 && $top ? "Considérer une promotion sur les carburants les moins vendus pour équilibrer les ventes." : "");

        return implode("\n", $lines);
    }
}