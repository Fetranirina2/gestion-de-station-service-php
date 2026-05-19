<?php
// ============================================================
// FuelMind AI - Contrôleur Dashboard
// Fichier : controllers/DashboardController.php
// ============================================================

class DashboardController {

    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    public function index(): void {
        requireAuth();

        // --- Ventes du jour ---
        $stmt = $this->pdo->query("
            SELECT COUNT(*) as count, COALESCE(SUM(total_amount),0) as revenue
            FROM sales WHERE DATE(sold_at) = CURDATE()
        ");
        $todaySales = $stmt->fetch();

        // --- Ventes hier (pour % évolution) ---
        $stmt = $this->pdo->query("
            SELECT COALESCE(SUM(total_amount),0) as revenue
            FROM sales WHERE DATE(sold_at) = CURDATE() - INTERVAL 1 DAY
        ");
        $yesterdaySales = $stmt->fetch();

        // Calcul % évolution
        $revenueEvolution = 0;
        if ($yesterdaySales['revenue'] > 0) {
            $revenueEvolution = round(
                (($todaySales['revenue'] - $yesterdaySales['revenue']) / $yesterdaySales['revenue']) * 100, 1
            );
        }

        // --- Total ventes du mois ---
        $stmt = $this->pdo->query("
            SELECT COUNT(*) as count, COALESCE(SUM(total_amount),0) as revenue
            FROM sales WHERE MONTH(sold_at) = MONTH(CURDATE()) AND YEAR(sold_at) = YEAR(CURDATE())
        ");
        $monthSales = $stmt->fetch();

        // --- Stocks bas ---
        $stmt = $this->pdo->query("
            SELECT COUNT(*) as count FROM stock_levels
            WHERE current_stock <= min_threshold
        ");
        $lowStock = $stmt->fetch();

        // --- Pompes actives ---
        $stmt = $this->pdo->query("
            SELECT COUNT(*) as total,
                   SUM(CASE WHEN status='active' THEN 1 ELSE 0 END) as active
            FROM pumps
        ");
        $pumpsInfo = $stmt->fetch();

        // --- Graphique ventes 7 derniers jours ---
        $stmt = $this->pdo->query("
            SELECT DATE(sold_at) as day,
                   COALESCE(SUM(total_amount),0) as revenue,
                   COUNT(*) as count
            FROM sales
            WHERE sold_at >= CURDATE() - INTERVAL 6 DAY
            GROUP BY DATE(sold_at)
            ORDER BY day ASC
        ");
        $chartSales = $stmt->fetchAll();

        // Remplir les 7 jours (même si pas de ventes)
        $chartLabels  = [];
        $chartRevenue = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $chartLabels[] = date('d/m', strtotime($date));
            $found = false;
            foreach ($chartSales as $row) {
                if ($row['day'] === $date) {
                    $chartRevenue[] = (float)$row['revenue'];
                    $found = true;
                    break;
                }
            }
            if (!$found) $chartRevenue[] = 0;
        }

        // --- Ventes par carburant (donut) ---
        $stmt = $this->pdo->query("
            SELECT fp.name, fp.color_hex,
                   COALESCE(SUM(s.total_amount),0) as revenue
            FROM fuel_products fp
            LEFT JOIN sales s ON s.fuel_product_id = fp.id
                AND MONTH(s.sold_at) = MONTH(CURDATE())
            GROUP BY fp.id
            ORDER BY revenue DESC
        ");
        $fuelChart = $stmt->fetchAll();

        // --- Stocks actuels ---
        $stmt = $this->pdo->query("
            SELECT fp.name, fp.color_hex, sl.current_stock, sl.min_threshold, sl.max_capacity
            FROM stock_levels sl
            JOIN fuel_products fp ON fp.id = sl.fuel_product_id
            ORDER BY sl.current_stock ASC
        ");
        $stocks = $stmt->fetchAll();

        // --- Dernières ventes ---
        $stmt = $this->pdo->query("
            SELECT s.reference, s.total_amount, s.volume_liters,
                   s.payment_method, s.sold_at,
                   fp.name as fuel_name, fp.color_hex,
                   p.number as pump_number,
                   u.name as cashier_name
            FROM sales s
            JOIN fuel_products fp ON fp.id = s.fuel_product_id
            JOIN pumps p ON p.id = s.pump_id
            JOIN users u ON u.id = s.user_id
            ORDER BY s.sold_at DESC
            LIMIT 8
        ");
        $recentSales = $stmt->fetchAll();

        // --- Rendu vue ---
        $pageTitle = 'Dashboard';
        require_once APP_ROOT . '/views/layout/header.php';
        require_once APP_ROOT . '/views/layout/sidebar.php';

        // Wrapper main-content
        echo '<div class="main-content">';
        require_once APP_ROOT . '/views/layout/navbar.php';
        require_once APP_ROOT . '/views/pages/dashboard.php';
        require_once APP_ROOT . '/views/layout/footer.php';
        echo '</div>';
    }
}