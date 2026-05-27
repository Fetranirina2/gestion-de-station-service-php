<?php
// Gère la création et le listing des ventes de carburant.
// Permet aussi d'annuler une vente, de récupérer le prix d'un
// carburant en AJAX, et les statistiques pour le tableau de bord.

require_once APP_ROOT . '/models/Sale.php';
require_once APP_ROOT . '/models/FuelProduct.php';
require_once APP_ROOT . '/models/Pump.php';
require_once APP_ROOT . '/models/Notification.php';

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

    public function index(): void {
        $action = trim($_GET['action'] ?? '');
        if ($action === 'cancel')     { $this->cancel();     return; }
        if ($action === 'export_csv') { $this->exportCsv(); return; }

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
                'client_name'      => trim($_POST['client_name']      ?? ''),
                'user_id'          => $_SESSION['user_id'],
            ];

            $data['total_amount'] = round($data['volume_liters'] * $data['unit_price'], 2);
            $data['reference']    = 'SALE-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

            $errors = $this->sale->validate($data);
            $old    = $_POST;

            if (empty($errors)) {
                $saleId = $this->sale->create($data);

                if ($saleId) {
                    logAction('sale_create', "Vente #{$saleId} créée — ref: " . ($this->sale->getById($saleId)['reference'] ?? ''));
                    (new Notification())->checkAndCreateStockAlerts();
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

    public function getPumpsByFuel(): void {
        header('Content-Type: application/json');

        $fuelId = (int)($_GET['fuel_product_id'] ?? 0);
        $pumps  = $this->pump->getByFuelProduct($fuelId);

        $active = array_filter($pumps, fn($p) => $p['status'] === 'active');

        echo json_encode(['success' => true, 'pumps' => array_values($active)]);
        exit;
    }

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

    private function exportCsv(): void {
        $filters = [
            'ref'            => trim($_GET['search']         ?? ''),
            'fuel_product_id'=> (int)($_GET['fuel_product_id'] ?? 0),
            'payment_method' => trim($_GET['payment_method'] ?? ''),
            'status'         => trim($_GET['status']         ?? ''),
            'date_from'      => trim($_GET['date_from']      ?? ''),
            'date_to'        => trim($_GET['date_to']        ?? ''),
        ];

        $rows = $this->sale->getAllForExport($filters);

        $dateLabel = date('Y-m-d');
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="ventes_' . $dateLabel . '.csv"');

        $out = fopen('php://output', 'w');
        fprintf($out, "\xEF\xBB\xBF"); // BOM UTF-8

        fputcsv($out, ['Référence', 'Date', 'Heure', 'Carburant', 'Pompe',
                        'Volume (L)', 'Prix unitaire', 'Montant total',
                        'Mode de paiement', 'Client']);

        $pmLabels = [
            'cash'     => 'Espèces',
            'card'     => 'Carte',
            'transfer' => 'Virement',
            'credit'   => 'Crédit',
        ];

        foreach ($rows as $r) {
            $dt = new DateTime($r['sold_at']);
            fputcsv($out, [
                $r['reference'],
                $dt->format('d/m/Y'),
                $dt->format('H:i'),
                $r['fuel_name'],
                $r['pump_label'],
                number_format((float)$r['volume_liters'], 2, ',', ' '),
                number_format((float)$r['unit_price'], 2, ',', ' ') . ' Ar',
                number_format((float)$r['total_amount'], 2, ',', ' ') . ' Ar',
                $pmLabels[$r['payment_method']] ?? $r['payment_method'],
                $r['client_name'],
            ]);
        }

        fclose($out);
        exit;
    }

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