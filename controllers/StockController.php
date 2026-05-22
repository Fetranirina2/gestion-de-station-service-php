<?php
// Suit les niveaux de stock de chaque carburant et enregistre les
// mouvements (entrées, sorties, ajustements). Déclenche des alertes
// quand un stock passe sous le seuil minimum.

require_once APP_ROOT . '/models/Stock.php';
require_once APP_ROOT . '/models/FuelProduct.php';
require_once APP_ROOT . '/models/Notification.php';

class StockController {
    private Stock $stock;
    private FuelProduct $fuel;

    public function __construct() {
        requireAuth();
        $this->stock = new Stock();
        $this->fuel  = new FuelProduct();
    }

    public function index(): void {
        $action = $_GET['action'] ?? 'list';

        switch ($action) {

            case 'add_movement':
                $this->verifyCsrf();
                $data = [
                    'fuel_product_id' => (int)($_POST['fuel_product_id'] ?? 0),
                    'type'            => trim($_POST['type'] ?? ''),
                    'quantity'        => (float)str_replace(',', '.', $_POST['quantity'] ?? ''),
                    'reference'       => trim($_POST['reference'] ?? ''),
                    'notes'           => trim($_POST['notes'] ?? ''),
                    'user_id'         => $_SESSION['user_id'],
                ];

                $errors = $this->stock->validate($data);

                if (empty($errors)) {
                    $id = $this->stock->addMovement($data);
                    if ($id) {
                        logAction('stock_movement', 'stock', "Mouvement #{$id} — type:{$data['type']} qty:{$data['quantity']}L");
                        (new Notification())->checkAndCreateStockAlerts();
                        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Mouvement enregistré avec succès.'];
                    } else {
                        $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Erreur lors de l\'enregistrement.'];
                    }
                } else {
                    $_SESSION['flash'] = ['type' => 'danger', 'message' => implode(' ', $errors)];
                }
                redirect('index.php?page=stock');
                break;

            case 'get_level':
                header('Content-Type: application/json');
                $fuelId = (int)($_GET['fuel_product_id'] ?? 0);
                $level  = $this->stock->getLevelByFuel($fuelId);

                if (!$level) {
                    echo json_encode(['success' => false]);
                    exit;
                }
                echo json_encode([
                    'success'      => true,
                    'current_qty'  => (float)$level['current_stock'],
                    'min_qty'      => (float)$level['min_threshold'],
                    'max_capacity' => (float)$level['max_capacity'],
                ]);
                exit;

            default:
                $page    = max(1, (int)($_GET['p'] ?? 1));
                $perPage = 20;
                $filters = [
                    'fuel_product_id' => (int)($_GET['fuel_product_id'] ?? 0),
                    'type'            => trim($_GET['type'] ?? ''),
                    'date_from'       => trim($_GET['date_from'] ?? ''),
                    'date_to'         => trim($_GET['date_to'] ?? ''),
                ];

                $levels      = $this->stock->getAllLevels();
                $movements   = $this->stock->getMovements($page, $perPage, $filters);
                $totalMov    = $this->stock->countMovements($filters);
                $totalPages  = (int)ceil($totalMov / $perPage);
                $fuels       = $this->fuel->getAllActive();
                $lowAlerts   = $this->stock->getLowStockAlerts();
                $todayStats  = $this->stock->getTodayMovementStats();

                $pageTitle = 'Stock';
                require_once APP_ROOT . '/views/layout/header.php';
                require_once APP_ROOT . '/views/layout/sidebar.php';
                echo '<div class="main-content">';
                require_once APP_ROOT . '/views/layout/navbar.php';
                require_once APP_ROOT . '/views/pages/stock.php';
                require_once APP_ROOT . '/views/layout/footer.php';
                echo '</div>';
                break;
        }
    }

    private function verifyCsrf(): void {
        if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Token invalide.'];
            redirect('index.php?page=stock');
        }
    }
}