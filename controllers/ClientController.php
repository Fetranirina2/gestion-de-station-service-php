<?php
// Gère le carnet de clients : ajout, modification, consultation
// des dettes, enregistrement des paiements. Chaque client peut
// avoir un crédit et un historique de ses achats.

require_once APP_ROOT . '/models/Client.php';

class ClientController {
    private Client $client;

    public function __construct() {
        requireAuth();
        $this->client = new Client();
    }

    public function index(): void {
        $action = $_GET['action'] ?? 'list';
        switch ($action) {
            case 'create':
                $this->handleForm();
                break;
            case 'edit':
                $this->handleForm((int)($_GET['id'] ?? 0));
                break;
            case 'view':
                $this->view((int)($_GET['id'] ?? 0));
                break;
            case 'delete':
                $this->delete();
                break;
            case 'add_payment':
                $this->addPayment();
                break;
            default:
                $this->listView();
                break;
        }
    }

    private function listView(): void {
        $page = max(1, (int)($_GET['p'] ?? 1));
        $perPage = 20;
        $filters = ['search' => trim($_GET['search']??''),
                     'is_active' => $_GET['is_active'] ?? ''];
        $clients = $this->client->getAll($page, $perPage, $filters);
        $total = $this->client->countAll($filters);
        $totalPages = (int)ceil($total / $perPage);
        $pageTitle = 'Clients';
        $this->render('clients', compact('clients','total','totalPages','page','filters','pageTitle'));
    }

    private function handleForm(?int $id = null): void {
        $isEdit = $id !== null && $id > 0;
        $client = $isEdit ? $this->client->getById($id) : null;
        $errors = []; $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $data = [
                'name' => $_POST['name'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'email' => $_POST['email'] ?? '',
                'address' => $_POST['address'] ?? '',
                'company' => $_POST['company'] ?? '',
                'tax_id' => $_POST['tax_id'] ?? '',
                'credit_limit' => $_POST['credit_limit'] ?? 0,
                'notes' => $_POST['notes'] ?? '',
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
            ];
            $errors = $this->client->validate($data, $id);
            $old = $data;

            if (empty($errors)) {
                if ($isEdit) {
                    $ok = $this->client->update($id, $data);
                    if ($ok) {
                        logAction('client_update', 'client', "Client #{$id} mis à jour");
                        $_SESSION['flash'] = ['type'=>'success','message'=>'Client mis à jour avec succès.'];
                        redirect('index.php?page=clients');
                    } else $errors['global'] = 'Erreur lors de la mise à jour.';
                } else {
                    $newId = $this->client->create($data);
                    if ($newId) {
                        logAction('client_create', 'client', "Client #{$newId} créé");
                        $_SESSION['flash'] = ['type'=>'success','message'=>'Client créé avec succès.'];
                        redirect('index.php?page=clients');
                    } else $errors['global'] = 'Erreur lors de la création.';
                }
            }
        } elseif ($isEdit && $client) {
            $old = $client;
        }

        $pageTitle = $isEdit ? 'Modifier le client' : 'Nouveau client';
        $this->render('clients_form', compact('isEdit','client','errors','old','pageTitle'));
    }

    private function view(int $id): void {
        $client = $this->client->getById($id);
        if (!$client) { $_SESSION['flash'] = ['type'=>'danger','message'=>'Client introuvable.']; redirect('index.php?page=clients'); }
        $debts = $this->client->getDebts($id);
        $payments = $this->client->getPayments($id);
        $pageTitle = 'Client : '.e($client['name']);
        $this->render('clients_view', compact('client','debts','payments','pageTitle'));
    }

    private function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('index.php?page=clients'); }
        $this->verifyCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $res = $this->client->delete($id);
        if ($res === 'linked') $_SESSION['flash'] = ['type'=>'warning','message'=>'Impossible : des ventes sont liées à ce client.'];
        elseif ($res === 'has_debt') $_SESSION['flash'] = ['type'=>'warning','message'=>'Impossible : le client a des dettes impayées.'];
        elseif ($res) $_SESSION['flash'] = ['type'=>'success','message'=>'Client supprimé.'];
        else $_SESSION['flash'] = ['type'=>'danger','message'=>'Erreur lors de la suppression.'];
        redirect('index.php?page=clients');
    }

    private function addPayment(): void {
        $this->verifyCsrf();
        $clientId = (int)($_POST['client_id'] ?? 0);
        $debtId = !empty($_POST['debt_id']) ? (int)$_POST['debt_id'] : null;
        $amount = (float)str_replace(',','.',$_POST['amount'] ?? '0');
        $method = trim($_POST['payment_method'] ?? 'cash');
        $reference = trim($_POST['reference'] ?? '');
        $notes = trim($_POST['notes'] ?? '');

        if ($amount <= 0) { $_SESSION['flash'] = ['type'=>'danger','message'=>'Montant invalide.']; redirect("index.php?page=clients&action=view&id=$clientId"); }

        $ok = $this->client->recordPayment($clientId, $debtId, $amount, $method, $reference, $notes, $_SESSION['user_id']);
        $_SESSION['flash'] = $ok
            ? ['type'=>'success','message'=>'Paiement enregistré avec succès.']
            : ['type'=>'danger','message'=>'Erreur lors de l\'enregistrement du paiement.'];
        if ($ok) logAction('client_payment', 'client', "Paiement de {$amount} Ar pour client #{$clientId}");
        redirect("index.php?page=clients&action=view&id=$clientId");
    }

    private function verifyCsrf(): void {
        if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token']??'', $_POST['csrf_token'])) {
            $_SESSION['flash'] = ['type'=>'danger','message'=>'Token invalide.'];
            redirect('index.php?page=clients');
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
