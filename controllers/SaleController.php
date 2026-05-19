<?php
// controllers/SaleController.php

require_once APP_ROOT . '/models/Sale.php';
require_once APP_ROOT . '/models/FuelProduct.php';
require_once APP_ROOT . '/models/Pump.php';

class SaleController {

    private Sale $sale;
    private FuelProduct $fuel;
    private Pump $pump;

    public function __construct() {
        requireAuth();
        $this->sale = new Sale();
        $this->fuel = new FuelProduct();
        $this->pump = new Pump();
    }

    // ─────────────────────────────────────────
    //  GET /index.php?page=sales
    // ─────────────────────────────────────────
    public function index(): void {
        $page    = max(1, (int)($_GET['p'] ?? 1));
        $perPage = 20;

        $filters = [
            'search'         => trim($_GET['search']         ?? ''),
            'fuel_product_id'=> (int)($_GET['fuel_product_id'] ?? 0),
            'payment_method' => trim($_GET['payment_method'] ?? ''),
            'status'         => trim($_GET['status']         ?? ''),
            'date_from'      => trim($_GET['date_from']      ?? ''),
            'date_to'        => trim($_GET['date_to']        ?? ''),
        ];

        $sales      = $this->sale->getAll($page, $perPage, $filters);
        $totalSales = $this->sale->countAll($filters);
        $totalPages = (int)ceil($totalSales / $perPage);
        $todayStats = $this->sale->getTodayStats();
        $fuels      = $this->fuel->getAllActive();

        $pageTitle = 'Ventes';
        require_once APP_ROOT . '/views/layout/header.php';
        require_once APP_ROOT . '/views/layout/sidebar.php';
        echo '<div class="main-content">';
        require_once APP_ROOT . '/views/layout/navbar.php';
        require_once APP_ROOT . '/views/pages/sales.php';
        require_once APP_ROOT . '/views/layout/footer.php';
        echo '</div>';
    }

    // ─────────────────────────────────────────
    //  GET  /index.php?page=sales_new
    //  POST /index.php?page=sales_new  (création)
    // ─────────────────────────────────────────
    public function newSale(): void {
        $fuels      = $this->fuel->getAllActive();
        $pumps      = $this->pump->getAllActive();
        $errors     = [];
        $old        = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();

            $data = [
                'fuel_product_id'  => (int)($_POST['fuel_product_id']  ?? 0),
                'pump_id'          => (int)($_POST['pump_id']           ?? 0),
                'volume_liters'    => (float)str_replace(',', '.', $_POST['volume_liters'] ?? ''),
                'unit_price'       => (float)str_replace(',', '.', $_POST['unit_price']    ?? ''),
                'payment_method'   => trim($_POST['payment_method'] ?? ''),
                'notes'            => trim($_POST['notes']           ?? ''),
                'user_id'          => $_SESSION['user_id'],
            ];

            // Calcul automatique du total
            $data['total_amount'] = round($data['volume_liters'] * $data['unit_price'], 2);
            $data['reference']    = 'SALE-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

            $errors = $this->sale->validate($data);
            $old    = $_POST;

            if (empty($errors)) {
                $saleId = $this->sale->create($data);

                if ($saleId) {
                    logAction('sale_create', "Vente #{$saleId} créée — ref: " . ($this->sale->getById($saleId)['reference'] ?? ''));
                    $_SESSION['flash'] = [
                        'type'    => 'success',
                        'message' => 'Vente enregistrée avec succès.'
                    ];
                    redirect('index.php?page=sales');
                } else {
                    $errors[] = 'Erreur lors de la création de la vente. Vérifiez le stock disponible et réessayez.';
                }
            }
        }

        $pageTitle = 'Nouvelle vente';
        require_once APP_ROOT . '/views/layout/header.php';
        require_once APP_ROOT . '/views/layout/sidebar.php';
        echo '<div class="main-content">';
        require_once APP_ROOT . '/views/layout/navbar.php';
        require_once APP_ROOT . '/views/pages/sales_new.php';
        require_once APP_ROOT . '/views/layout/footer.php';
        echo '</div>';
    }

    // ─────────────────────────────────────────
    //  POST /index.php?page=sales&action=cancel
    //  AJAX ou form — annule une vente
    // ─────────────────────────────────────────
    public function cancel(): void {
        $this->verifyCsrf();

        $id     = (int)($_POST['id'] ?? 0);
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']);

        if (!$id) {
            $this->respondError($isAjax, 'Identifiant manquant.', 'index.php?page=sales');
        }

        $saleRow = $this->sale->getById($id);

        if (!$saleRow) {
            $this->respondError($isAjax, 'Vente introuvable.', 'index.php?page=sales');
        }

        if ($saleRow['status'] === 'cancelled') {
            $this->respondError($isAjax, 'Cette vente est déjà annulée.', 'index.php?page=sales');
        }

        $ok = $this->sale->cancel($id, $_SESSION['user_id']);

        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => $ok, 'message' => $ok ? 'Vente annulée.' : 'Erreur lors de l\'annulation.']);
            exit;
        }

        $_SESSION['flash'] = [
            'type'    => $ok ? 'success' : 'danger',
            'message' => $ok ? 'Vente annulée avec succès.' : 'Impossible d\'annuler cette vente.'
        ];

        if ($ok) {
            logAction('sale_cancel', "Vente #{$id} annulée par user #{$_SESSION['user_id']}");
        }

        redirect('index.php?page=sales');
    }

    // ─────────────────────────────────────────
    //  AJAX GET  ?page=sales&action=get_price
    //  Retourne le prix unitaire d'un carburant
    // ─────────────────────────────────────────
    public function getPrice(): void {
        header('Content-Type: application/json');

        $fuelId = (int)($_GET['fuel_product_id'] ?? 0);
        $price  = $this->fuel->getPriceById($fuelId);

        if ($price === false) {
            echo json_encode(['success' => false, 'message' => 'Carburant introuvable.']);
            exit;
        }

        echo json_encode(['success' => true, 'price' => $price]);
        exit;
    }

    // ─────────────────────────────────────────
    //  AJAX GET  ?page=sales&action=get_pumps_by_fuel
    //  Retourne les pompes actives d'un carburant
    // ─────────────────────────────────────────
    public function getPumpsByFuel(): void {
        header('Content-Type: application/json');

        $fuelId = (int)($_GET['fuel_product_id'] ?? 0);
        $pumps  = $this->pump->getByFuelProduct($fuelId);

        // Filtrer uniquement les pompes actives
        $active = array_filter($pumps, fn($p) => $p['status'] === 'active');

        echo json_encode(['success' => true, 'pumps' => array_values($active)]);
        exit;
    }

    // ─────────────────────────────────────────
    //  AJAX GET  ?page=sales&action=stats
    //  Stats today + graphes (pour dashboard refresh)
    // ─────────────────────────────────────────
    public function stats(): void {
        header('Content-Type: application/json');

        $todayStats    = $this->sale->getTodayStats();
        $dailyRevenue  = $this->sale->getDailyRevenue(7);
        $byFuel        = $this->sale->getRevenueByFuel();
        $byPayment     = $this->sale->getRevenueByPaymentMethod();

        echo json_encode([
            'success'       => true,
            'today'         => $todayStats,
            'daily_revenue' => $dailyRevenue,
            'by_fuel'       => $byFuel,
            'by_payment'    => $byPayment,
        ]);
        exit;
    }

    // ─────────────────────────────────────────
    //  Helpers internes
    // ─────────────────────────────────────────

    private function verifyCsrf(): void {
        if (
            empty($_POST['csrf_token']) ||
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
        ) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Token de sécurité invalide.'];
            redirect('index.php?page=sales');
        }
    }

    private function respondError(bool $isAjax, string $message, string $redirect): void {
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $message]);
            exit;
        }
        $_SESSION['flash'] = ['type' => 'danger', 'message' => $message];
        redirect($redirect);
    }
}