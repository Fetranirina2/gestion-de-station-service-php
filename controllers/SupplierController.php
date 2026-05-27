<?php
// Gère les fournisseurs et leurs livraisons de carburant.
// Chaque fournisseur peut livrer plusieurs fois ; on enregistre
// les quantités, les prix, les factures et les dates.

require_once APP_ROOT . '/models/Supplier.php';
require_once APP_ROOT . '/models/FuelProduct.php';

class SupplierController {
    private Supplier $supplier;
    private FuelProduct $fuel;

    public function __construct() {
        requireAuth();
        $this->supplier = new Supplier();
        $this->fuel = new FuelProduct();
    }

    public function index(): void {
        $action = $_GET['action'] ?? 'list';
        switch ($action) {
            case 'create': $this->handleForm(); break;
            case 'edit': $this->handleForm((int)($_GET['id']??0)); break;
            case 'view': $this->view((int)($_GET['id']??0)); break;
            case 'delete': $this->delete(); break;
            case 'add_delivery': $this->addDelivery(); break;
            case 'deliveries': $this->deliveriesList(); break;
            default: $this->listView(); break;
        }
    }

    private function listView(): void {
        $page = max(1, (int)($_GET['p']??1));
        $perPage = 20;
        $filters = ['search'=>trim($_GET['search']??''), 'is_active'=>$_GET['is_active']??''];
        $suppliers = $this->supplier->getAll($page, $perPage, $filters);
        $total = $this->supplier->countAll($filters);
        $totalPages = (int)ceil($total/$perPage);
        $pageTitle = 'Fournisseurs';
        $this->render('suppliers', compact('suppliers','total','totalPages','page','filters','pageTitle'));
    }

    private function handleForm(?int $id = null): void {
        $isEdit = $id && $id > 0;
        $supplier = $isEdit ? $this->supplier->getById($id) : null;
        $errors = []; $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $data = [
                'name'=>$_POST['name']??'', 'contact_name'=>$_POST['contact_name']??'',
                'phone'=>$_POST['phone']??'', 'email'=>$_POST['email']??'',
                'address'=>$_POST['address']??'', 'tax_id'=>$_POST['tax_id']??'',
                'notes'=>$_POST['notes']??'', 'is_active'=>isset($_POST['is_active'])?1:0,
            ];
            $errors = $this->supplier->validate($data, $id);
            $old = $data;
            if (empty($errors)) {
                if ($isEdit) {
                    $this->supplier->update($id, $data);
                    $_SESSION['flash'] = ['type'=>'success','message'=>'Fournisseur mis à jour.'];
                } else {
                    $this->supplier->create($data);
                    $_SESSION['flash'] = ['type'=>'success','message'=>'Fournisseur créé.'];
                }
                redirect('index.php?page=suppliers');
            }
        } elseif ($isEdit && $supplier) $old = $supplier;

        $pageTitle = $isEdit ? 'Modifier le fournisseur' : 'Nouveau fournisseur';
        $this->render('suppliers_form', compact('isEdit','supplier','errors','old','pageTitle'));
    }

    private function view(int $id): void {
        $supplier = $this->supplier->getById($id);
        if (!$supplier) { $_SESSION['flash']=['type'=>'danger','message'=>'Fournisseur introuvable.']; redirect('index.php?page=suppliers'); }
        $deliveries = $this->supplier->getDeliveries($id);
        $fuels = $this->fuel->getAllActive();
        $pageTitle = 'Fournisseur : '.e($supplier['name']);
        $this->render('suppliers_view', compact('supplier','deliveries','fuels','pageTitle'));
    }

    private function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('index.php?page=suppliers'); }
        $this->verifyCsrf();
        $id = (int)($_POST['id']??0);
        $res = $this->supplier->delete($id);
        if ($res === 'linked') $_SESSION['flash']=['type'=>'warning','message'=>'Impossible : des livraisons sont liées.'];
        elseif ($res) $_SESSION['flash']=['type'=>'success','message'=>'Fournisseur supprimé.'];
        else $_SESSION['flash']=['type'=>'danger','message'=>'Erreur.'];
        redirect('index.php?page=suppliers');
    }

    private function addDelivery(): void {
        $this->verifyCsrf();
        $data = [
            'supplier_id'=>(int)($_POST['supplier_id']??0),
            'fuel_product_id'=>(int)($_POST['fuel_product_id']??0),
            'reference'=>trim($_POST['reference']??''),
            'quantity_liters'=>(float)str_replace(',','.',$_POST['quantity_liters']??'0'),
            'unit_cost'=>(float)str_replace(',','.',$_POST['unit_cost']??'0'),
            'invoice_number'=>trim($_POST['invoice_number']??''),
            'delivery_date'=>trim($_POST['delivery_date']??date('Y-m-d')),
            'notes'=>trim($_POST['notes']??''),
            'user_id'=>$_SESSION['user_id'],
        ];
        if (empty($data['reference']) || $data['quantity_liters']<=0 || $data['unit_cost']<=0) {
            $_SESSION['flash']=['type'=>'danger','message'=>'Données invalides.'];
            redirect('index.php?page=suppliers&action=view&id='.$data['supplier_id']);
        }
        $result = $this->supplier->createDelivery($data);
        if (is_string($result) && str_starts_with($result, 'capacity_exceeded:')) {
            $parts = explode(':', $result);
            $disponible = number_format((float)($parts[1] ?? 0), 2, '.', ' ');
            $maxCap     = number_format((float)($parts[2] ?? 0), 2, '.', ' ');
            $_SESSION['flash'] = ['type'=>'danger','message'=>
                "Capacité maximale dépassée ! Espace disponible : {$disponible} L (capacité max : {$maxCap} L). Réduisez la quantité livrée."];
        } elseif ($result) {
            $_SESSION['flash'] = ['type'=>'success','message'=>'Livraison enregistrée avec succès.'];
            logAction('supplier_delivery', 'supplier', "Livraison #{$result} — {$data['quantity_liters']}L");
        } else {
            $_SESSION['flash'] = ['type'=>'danger','message'=>'Erreur lors de l\'enregistrement.'];
        }
        redirect('index.php?page=suppliers&action=view&id='.$data['supplier_id']);
    }

    private function deliveriesList(): void {
        $page = max(1, (int)($_GET['p']??1));
        $perPage = 20;
        $deliveries = $this->supplier->getAllDeliveries($page, $perPage);
        $total = $this->supplier->countAllDeliveries();
        $totalPages = (int)ceil($total/$perPage);
        $pageTitle = 'Livraisons';
        $this->render('suppliers_deliveries', compact('deliveries','total','totalPages','page','pageTitle'));
    }

    private function verifyCsrf(): void {
        if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token']??'', $_POST['csrf_token'])) {
            $_SESSION['flash'] = ['type'=>'danger','message'=>'Token invalide.'];
            redirect('index.php?page=suppliers');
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
