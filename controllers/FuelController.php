<?php
// controllers/FuelController.php

requireAuth();

$fuelModel = new FuelProduct();
$action    = $_GET['action'] ?? 'list';
$pageTitle = 'Carburants';

// ──────────────────────────────────────────────────────────────────
// ROUTAGE INTERNE
// ──────────────────────────────────────────────────────────────────

switch ($action) {

    // ── LISTE ────────────────────────────────────────────────────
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

    // ── CRÉER (formulaire GET + soumission POST) ──────────────────
    case 'create':
        $errors = [];
        $old    = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
                        $_SESSION['user_id'],
                        'fuel_create',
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

    // ── ÉDITER (formulaire GET + soumission POST) ─────────────────
    case 'edit':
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
                        $_SESSION['user_id'],
                        'fuel_update',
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

    // ── TOGGLE ACTIF / INACTIF ───────────────────────────────────
    case 'toggle':
        $id   = (int) ($_GET['id'] ?? 0);
        $fuel = $fuelModel->getById($id);

        if ($fuel) {
            $fuelModel->toggleActive($id);
            $etat = $fuel['is_active'] ? 'désactivé' : 'activé';
            logAction(
                $_SESSION['user_id'],
                'fuel_toggle',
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

    // ── METTRE À JOUR LE PRIX SEUL (AJAX) ────────────────────────
    case 'update_price':
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
            exit;
        }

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
                $_SESSION['user_id'],
                'fuel_price_update',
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

    // ── SUPPRIMER ────────────────────────────────────────────────
    case 'delete':
        $id   = (int) ($_GET['id'] ?? 0);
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
                $_SESSION['user_id'],
                'fuel_delete',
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

    // ── ACTION INCONNUE ──────────────────────────────────────────
    default:
        redirect('index.php?page=fuels&action=list');
}