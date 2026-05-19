<?php
// controllers/ReportController.php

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

        $dailyRevenue  = $this->sale->getDailyRevenue(30);
        $byFuel        = $this->sale->getRevenueByFuel($from, $to);
        $byPayment     = $this->sale->getRevenueByPaymentMethod($from, $to);
        $todayStats    = $this->sale->getTodayStats();

        // Stats globales période
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT COUNT(*) AS count, COALESCE(SUM(total_amount),0) AS revenue, COALESCE(SUM(volume_liters), 0) AS volume
            FROM sales WHERE DATE(sold_at) BETWEEN ? AND ?
        ");
        $stmt->execute([$from, $to]);
        $periodStats = $stmt->fetch();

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

        $db = Database::getInstance();

        $stmt = $db->prepare("SELECT COUNT(*) AS count, COALESCE(SUM(total_amount),0) AS revenue, COALESCE(SUM(volume_liters),0) AS volume FROM sales WHERE DATE(sold_at) BETWEEN ? AND ?");
        $stmt->execute([$from, $to]);
        $sales = $stmt->fetch();

        $stmt = $db->prepare("SELECT fp.name, COALESCE(SUM(s.total_amount),0) AS revenue, COALESCE(SUM(s.volume_liters),0) AS volume FROM sales s JOIN fuel_products fp ON fp.id=s.fuel_product_id WHERE DATE(s.sold_at) BETWEEN ? AND ? GROUP BY fp.id, fp.name ORDER BY revenue DESC");
        $stmt->execute([$from, $to]);
        $byFuel = $stmt->fetchAll();

        $stmt = $db->query("SELECT fp.name, sl.current_stock, sl.min_threshold, sl.max_capacity FROM stock_levels sl JOIN fuel_products fp ON fp.id=sl.fuel_product_id");
        $stock = $stmt->fetchAll();

        echo json_encode(['success' => true, 'sales' => $sales, 'byFuel' => $byFuel, 'stock' => $stock]);
        exit;
    }
}