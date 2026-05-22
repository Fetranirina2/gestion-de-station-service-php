<?php
// Affiche la liste des carburants (essence, diesel, etc.) et permet
// d'en ajouter, modifier, activer/désactiver, mettre à jour le prix
// ou supprimer. Les actions importantes sont réservées au manager.

requireAuth();

if (!function_exists('verifyCsrf')):
function verifyCsrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && (
        empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])
    )) {
        $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Token de sécurité invalide.'];
        redirect('index.php?page=fuels&action=list');
    }
}
endif;

$fuelModel = new FuelProduct();
$action    = $_GET['action'] ?? 'list';
$pageTitle = 'Carburants';

switch ($action) {

    case 'list':
        $search   = trim($_GET['q'] ?? '');
        $fuels    = $search
            ? $fuelModel->searchByName($search)
            : $fuelModel->getAll();

        $pageTitle = 'Carburants';
        require_once APP_ROOT . '/views/layout/header.php';
        require_once APP_ROOT . '/views/layout/sidebar.php';
        echo '<div class="main-content">';
        require_once APP_ROOT . '/views/layout/navbar.php';
        require_once APP_ROOT . '/views/pages/fuels.php';
        require_once APP_ROOT . '/views/layout/footer.php';
        echo '</div>';
        break;

    case 'create':
        requireRole('manager');
        $errors = [];
        $old    = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $data = [
                'name'       => $_POST['name']       ?? '',
                'code'       => $_POST['code']       ?? '',
                'unit_price' => $_POST['unit_price'] ?? '',
                'cost_price' => $_POST['cost_price'] ?? '',
                'unit'       => $_POST['unit']       ?? 'L',
                'color'      => $_POST['color']      ?? '#4880FF',
                'is_active'  => isset($_POST['is_active']) ? 1 : 0,
            ];

            $errors = $fuelModel->validate($data);

            if (empty($errors)) {
                $newId = $fuelModel->create($data);
                if ($newId) {
                    logAction(
                        'fuel_create',
                        'fuel',
                        "Carburant créé : {$data['name']} (ID $newId)"
                    );
                    $_SESSION['flash'] = [
                        'type'    => 'success',
                        'message' => "Carburant « {$data['name']} » créé avec succès.",
                    ];
                    redirect('index.php?page=fuels&action=list');
                } else {
                    $errors['global'] = 'Une erreur est survenue lors de la création.';
                }
            }

            $old = $data;
        }

        $pageTitle = 'Nouveau carburant';
        require_once APP_ROOT . '/views/layout/header.php';
        require_once APP_ROOT . '/views/layout/sidebar.php';
        echo '<div class="main-content">';
        require_once APP_ROOT . '/views/layout/navbar.php';
        require_once APP_ROOT . '/views/pages/fuels.php';
        require_once APP_ROOT . '/views/layout/footer.php';
        echo '</div>';
        break;

    case 'edit':
        requireRole('manager');
        $id   = (int) ($_GET['id'] ?? 0);
        $fuel = $fuelModel->getById($id);

        if (!$fuel) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'message' => 'Carburant introuvable.',
            ];
            redirect('index.php?page=fuels&action=list');
        }

        $errors = [];
        $old    = $fuel;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $data = [
                'name'       => $_POST['name']       ?? '',
                'code'       => $_POST['code']       ?? '',
                'unit_price' => $_POST['unit_price'] ?? '',
                'cost_price' => $_POST['cost_price'] ?? '',
                'unit'       => $_POST['unit']       ?? 'L',
                'color'      => $_POST['color']      ?? '#4880FF',
                'is_active'  => isset($_POST['is_active']) ? 1 : 0,
            ];

            $errors = $fuelModel->validate($data, $id);

            if (empty($errors)) {
                $ok = $fuelModel->update($id, $data);
                if ($ok) {
                    logAction(
                        'fuel_update',
                        'fuel',
                        "Carburant modifié : {$data['name']} (ID $id)"
                    );
                    $_SESSION['flash'] = [
                        'type'    => 'success',
                        'message' => "Carburant « {$data['name']} » mis à jour.",
                    ];
                    redirect('index.php?page=fuels&action=list');
                } else {
                    $errors['global'] = 'Une erreur est survenue lors de la mise à jour.';
                }
            }

            $old = $data;
        }

        $pageTitle = 'Modifier le carburant';
        require_once APP_ROOT . '/views/layout/header.php';
        require_once APP_ROOT . '/views/layout/sidebar.php';
        echo '<div class="main-content">';
        require_once APP_ROOT . '/views/layout/navbar.php';
        require_once APP_ROOT . '/views/pages/fuels.php';
        require_once APP_ROOT . '/views/layout/footer.php';
        echo '</div>';
        break;

    case 'toggle':
        requireRole('manager');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=fuels&action=list');
        }
        verifyCsrf();
        $id   = (int) ($_POST['id'] ?? 0);
        $fuel = $fuelModel->getById($id);

        if ($fuel) {
            $fuelModel->toggleActive($id);
            $etat = $fuel['is_active'] ? 'désactivé' : 'activé';
            logAction(
                'fuel_toggle',
                'fuel',
                "Carburant {$etat} : {$fuel['name']} (ID $id)"
            );
            $_SESSION['flash'] = [
                'type'    => 'success',
                'message' => "Carburant « {$fuel['name']} » {$etat}.",
            ];
        } else {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'message' => 'Carburant introuvable.',
            ];
        }

        redirect('index.php?page=fuels&action=list');
        break;

    case 'update_price':
        requireRole('manager');
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
            exit;
        }

        verifyCsrf();

        $id       = (int) ($_POST['id'] ?? 0);
        $newPrice = (float) ($_POST['unit_price'] ?? 0);

        if ($id <= 0 || $newPrice <= 0) {
            echo json_encode(['success' => false, 'message' => 'Données invalides.']);
            exit;
        }

        $fuel = $fuelModel->getById($id);
        if (!$fuel) {
            echo json_encode(['success' => false, 'message' => 'Carburant introuvable.']);
            exit;
        }

        $ok = $fuelModel->updatePrice($id, $newPrice);
        if ($ok) {
            logAction(
                'fuel_price_update',
                'fuel',
                "Prix mis à jour : {$fuel['name']} → " . number_format($newPrice, 2) . " Ar/L"
            );
            echo json_encode([
                'success'      => true,
                'message'      => 'Prix mis à jour avec succès.',
                'new_price'    => $newPrice,
                'new_price_fmt' => formatMoney($newPrice),
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour.']);
        }
        exit;

    case 'delete':
        requireRole('manager');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=fuels&action=list');
        }
        verifyCsrf();
        $id   = (int) ($_POST['id'] ?? 0);
        $fuel = $fuelModel->getById($id);

        if (!$fuel) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'message' => 'Carburant introuvable.',
            ];
            redirect('index.php?page=fuels&action=list');
        }

        $result = $fuelModel->delete($id);

        if ($result === 'linked') {
            $_SESSION['flash'] = [
                'type'    => 'warning',
                'message' => "Impossible de supprimer « {$fuel['name']} » : des ventes y sont associées. Désactivez-le à la place.",
            ];
        } elseif ($result === true) {
            logAction(
                'fuel_delete',
                'fuel',
                "Carburant supprimé : {$fuel['name']} (ID $id)"
            );
            $_SESSION['flash'] = [
                'type'    => 'success',
                'message' => "Carburant « {$fuel['name']} » supprimé.",
            ];
        } else {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'message' => 'Une erreur est survenue lors de la suppression.',
            ];
        }

        redirect('index.php?page=fuels&action=list');
        break;

    default:
        redirect('index.php?page=fuels&action=list');
}
}
endif;

$fuelModel = new FuelProduct();
$action    = $_GET['action'] ?? 'list';
$pageTitle = 'Carburants';

// Routage interne

switch ($action) {

    case 'list':
        $search   = trim($_GET['q'] ?? '');
        $fuels    = $search
            ? $fuelModel->searchByName($search)
            : $fuelModel->getAll();

        $pageTitle = 'Carburants';
        require_once APP_ROOT . '/views/layout/header.php';
        require_once APP_ROOT . '/views/layout/sidebar.php';
        echo '<div class="main-content">';
        require_once APP_ROOT . '/views/layout/navbar.php';
        require_once APP_ROOT . '/views/pages/fuels.php';
        require_once APP_ROOT . '/views/layout/footer.php';
        echo '</div>';
        break;

    // Création d'un carburant (formulaire GET + soumission POST)
    case 'create':
        requireRole('manager');
        $errors = [];
        $old    = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $data = [
                'name'       => $_POST['name']       ?? '',
                'code'       => $_POST['code']       ?? '',
                'unit_price' => $_POST['unit_price'] ?? '',
                'cost_price' => $_POST['cost_price'] ?? '',
                'unit'       => $_POST['unit']       ?? 'L',
                'color'      => $_POST['color']      ?? '#4880FF',
                'is_active'  => isset($_POST['is_active']) ? 1 : 0,
            ];

            $errors = $fuelModel->validate($data);

            if (empty($errors)) {
                $newId = $fuelModel->create($data);
                if ($newId) {
                    logAction(
                        'fuel_create',
                        'fuel',
                        "Carburant créé : {$data['name']} (ID $newId)"
                    );
                    $_SESSION['flash'] = [
                        'type'    => 'success',
                        'message' => "Carburant « {$data['name']} » créé avec succès.",
                    ];
                    redirect('index.php?page=fuels&action=list');
                } else {
                    $errors['global'] = 'Une erreur est survenue lors de la création.';
                }
            }

            $old = $data; // repopuler le formulaire
        }

        $pageTitle = 'Nouveau carburant';
        require_once APP_ROOT . '/views/layout/header.php';
        require_once APP_ROOT . '/views/layout/sidebar.php';
        echo '<div class="main-content">';
        require_once APP_ROOT . '/views/layout/navbar.php';
        require_once APP_ROOT . '/views/pages/fuels.php';
        require_once APP_ROOT . '/views/layout/footer.php';
        echo '</div>';
        break;

    // Modification d'un carburant
    case 'edit':
        requireRole('manager');
        $id   = (int) ($_GET['id'] ?? 0);
        $fuel = $fuelModel->getById($id);

        if (!$fuel) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'message' => 'Carburant introuvable.',
            ];
            redirect('index.php?page=fuels&action=list');
        }

        $errors = [];
        $old    = $fuel; // valeurs initiales

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $data = [
                'name'       => $_POST['name']       ?? '',
                'code'       => $_POST['code']       ?? '',
                'unit_price' => $_POST['unit_price'] ?? '',
                'cost_price' => $_POST['cost_price'] ?? '',
                'unit'       => $_POST['unit']       ?? 'L',
                'color'      => $_POST['color']      ?? '#4880FF',
                'is_active'  => isset($_POST['is_active']) ? 1 : 0,
            ];

            $errors = $fuelModel->validate($data, $id);

            if (empty($errors)) {
                $ok = $fuelModel->update($id, $data);
                if ($ok) {
                    logAction(
                        'fuel_update',
                        'fuel',
                        "Carburant modifié : {$data['name']} (ID $id)"
                    );
                    $_SESSION['flash'] = [
                        'type'    => 'success',
                        'message' => "Carburant « {$data['name']} » mis à jour.",
                    ];
                    redirect('index.php?page=fuels&action=list');
                } else {
                    $errors['global'] = 'Une erreur est survenue lors de la mise à jour.';
                }
            }

            $old = $data; // repopuler avec ce qui a été soumis
        }

        $pageTitle = 'Modifier le carburant';
        require_once APP_ROOT . '/views/layout/header.php';
        require_once APP_ROOT . '/views/layout/sidebar.php';
        echo '<div class="main-content">';
        require_once APP_ROOT . '/views/layout/navbar.php';
        require_once APP_ROOT . '/views/pages/fuels.php';
        require_once APP_ROOT . '/views/layout/footer.php';
        echo '</div>';
        break;

    // Activation / désactivation d'un carburant
    case 'toggle':
        requireRole('manager');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=fuels&action=list');
        }
        verifyCsrf();
        $id   = (int) ($_POST['id'] ?? 0);
        $fuel = $fuelModel->getById($id);

        if ($fuel) {
            $fuelModel->toggleActive($id);
            $etat = $fuel['is_active'] ? 'désactivé' : 'activé';
            logAction(
                'fuel_toggle',
                'fuel',
                "Carburant {$etat} : {$fuel['name']} (ID $id)"
            );
            $_SESSION['flash'] = [
                'type'    => 'success',
                'message' => "Carburant « {$fuel['name']} » {$etat}.",
            ];
        } else {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'message' => 'Carburant introuvable.',
            ];
        }

        redirect('index.php?page=fuels&action=list');
        break;

    // Mise à jour du prix unitaire (AJAX)
    case 'update_price':
        requireRole('manager');
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
            exit;
        }

        verifyCsrf();

        $id       = (int) ($_POST['id'] ?? 0);
        $newPrice = (float) ($_POST['unit_price'] ?? 0);

        if ($id <= 0 || $newPrice <= 0) {
            echo json_encode(['success' => false, 'message' => 'Données invalides.']);
            exit;
        }

        $fuel = $fuelModel->getById($id);
        if (!$fuel) {
            echo json_encode(['success' => false, 'message' => 'Carburant introuvable.']);
            exit;
        }

        $ok = $fuelModel->updatePrice($id, $newPrice);
        if ($ok) {
            logAction(
                'fuel_price_update',
                'fuel',
                "Prix mis à jour : {$fuel['name']} → " . number_format($newPrice, 2) . " Ar/L"
            );
            echo json_encode([
                'success'      => true,
                'message'      => 'Prix mis à jour avec succès.',
                'new_price'    => $newPrice,
                'new_price_fmt' => formatMoney($newPrice),
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour.']);
        }
        exit;

    // Suppression d'un carburant
    case 'delete':
        requireRole('manager');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=fuels&action=list');
        }
        verifyCsrf();
        $id   = (int) ($_POST['id'] ?? 0);
        $fuel = $fuelModel->getById($id);

        if (!$fuel) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'message' => 'Carburant introuvable.',
            ];
            redirect('index.php?page=fuels&action=list');
        }

        $result = $fuelModel->delete($id);

        if ($result === 'linked') {
            $_SESSION['flash'] = [
                'type'    => 'warning',
                'message' => "Impossible de supprimer « {$fuel['name']} » : des ventes y sont associées. Désactivez-le à la place.",
            ];
        } elseif ($result === true) {
            logAction(
                'fuel_delete',
                'fuel',
                "Carburant supprimé : {$fuel['name']} (ID $id)"
            );
            $_SESSION['flash'] = [
                'type'    => 'success',
                'message' => "Carburant « {$fuel['name']} » supprimé.",
            ];
        } else {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'message' => 'Une erreur est survenue lors de la suppression.',
            ];
        }

        redirect('index.php?page=fuels&action=list');
        break;

    // Action inconnue → redirection vers la liste
    default:
        redirect('index.php?page=fuels&action=list');
}