<?php
// Gère les pompes de la station : création, modification, activation,
// mise en maintenance ou suppression. Une pompe est liée à un carburant
// et enregistre le volume distribué.

require_once APP_ROOT . '/models/Pump.php';
require_once APP_ROOT . '/models/FuelProduct.php';

class PumpController {

    private Pump $pump;
    private FuelProduct $fuel;

    public function __construct() {
        requireAuth();
        $this->pump = new Pump();
        $this->fuel = new FuelProduct();
    }

    private function verifyCsrf(): void {
        $tokenOk = !empty($_POST['csrf_token']) &&
                   hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$tokenOk) {
            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) ||
                      !empty($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json');
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Token invalide.']);
                exit;
            }
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Token invalide.'];
            redirect('index.php?page=pumps');
        }
    }

    public function index(): void {
        $action    = $_GET['action'] ?? 'list';
        $pageTitle = 'Pompes';

        switch ($action) {

            case 'create':
                requireRole('manager');
                $fuels  = $this->fuel->getAllActive();
                $errors = [];
                $old    = [];

                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $this->verifyCsrf();
                    $data = [
                        'number'          => (int)($_POST['number']          ?? 0),
                        'label'           => trim($_POST['label']            ?? ''),
                        'fuel_product_id' => (int)($_POST['fuel_product_id'] ?? 0),
                        'status'          => trim($_POST['status']           ?? 'active'),
                        'notes'           => trim($_POST['notes']            ?? ''),
                    ];
                    $errors = $this->pump->validate($data);
                    $old    = $_POST;

                    if (empty($errors)) {
                        $newId = $this->pump->create($data);
                        if ($newId) {
                            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pompe créée avec succès.'];
                            redirect('index.php?page=pumps');
                        } else {
                            $errors['global'] = 'Erreur lors de la création.';
                        }
                    }
                }
                $pageTitle = 'Nouvelle pompe';
                $this->render('pumps', compact('fuels', 'errors', 'old', 'action', 'pageTitle'));
                break;

            case 'edit':
                requireRole('manager');
                $id   = (int)($_GET['id'] ?? 0);
                $pump = $this->pump->getById($id);
                if (!$pump) {
                    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Pompe introuvable.'];
                    redirect('index.php?page=pumps');
                }
                $fuels  = $this->fuel->getAllActive();
                $errors = [];
                $old    = $pump;

                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $this->verifyCsrf();
                    $data = [
                        'number'          => (int)($_POST['number']          ?? 0),
                        'label'           => trim($_POST['label']            ?? ''),
                        'fuel_product_id' => (int)($_POST['fuel_product_id'] ?? 0),
                        'status'          => trim($_POST['status']           ?? 'active'),
                        'notes'           => trim($_POST['notes']            ?? ''),
                    ];
                    $errors = $this->pump->validate($data, $id);
                    $old    = $data;

                    if (empty($errors)) {
                        $ok = $this->pump->update($id, $data);
                        if ($ok) {
                            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pompe mise à jour.'];
                            redirect('index.php?page=pumps');
                        } else {
                            $errors['global'] = 'Erreur lors de la mise à jour.';
                        }
                    }
                }
                $pageTitle = 'Modifier la pompe';
                $this->render('pumps', compact('pump', 'fuels', 'errors', 'old', 'action', 'pageTitle'));
                break;

            case 'delete':
                requireRole('manager');
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('index.php?page=pumps'); }
                $this->verifyCsrf();
                $id     = (int)($_POST['id'] ?? 0);
                $result = $this->pump->delete($id);
                if ($result === 'linked') {
                    $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Impossible de supprimer : des ventes sont liées à cette pompe.'];
                } elseif ($result) {
                    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pompe supprimée.'];
                }
                redirect('index.php?page=pumps');
                break;

            case 'toggle_status':
                requireRole('manager');
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('index.php?page=pumps'); }
                $this->verifyCsrf();
                $id     = (int)($_POST['id']     ?? 0);
                $status = trim($_POST['status'] ?? 'active');
                $ok     = $this->pump->updateStatus($id, $status);
                $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']);
                if ($isAjax) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => $ok !== false]);
                    exit;
                }
                redirect('index.php?page=pumps');
                break;

            default:
                $pumps = $this->pump->getAll();
                $stats = $this->pump->getStatusStats();
                $this->render('pumps', compact('pumps', 'stats', 'action', 'pageTitle'));
                break;
        }
    }

    private function render(string $view, array $vars = []): void {
        extract($vars);
        require_once APP_ROOT . '/views/layout/header.php';
        require_once APP_ROOT . '/views/layout/sidebar.php';
        echo '<div class="main-content">';
        require_once APP_ROOT . '/views/layout/navbar.php';
        require_once APP_ROOT . '/views/pages/' . $view . '.php';
        require_once APP_ROOT . '/views/layout/footer.php';
        echo '</div>';
    }
}
