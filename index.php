<?php
// Ce fichier est le point d'entrée de l'application. Toutes les requêtes
// passent par ici. Il charge la configuration, puis regarde dans l'URL
// quelle page est demandée (page=login, page=dashboard, etc.) pour
// appeler le bon contrôleur.

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/lang/lang_config.php';

$page = isset($_GET['page']) ? trim($_GET['page']) : (isLoggedIn() ? 'dashboard' : 'landing');

$page = preg_replace('/[^a-zA-Z0-9_]/', '', $page);

$publicRoutes = ['landing', 'login', 'logout', 'register', 'visitor_chatbot'];

if (!in_array($page, $publicRoutes)) {
    requireAuth();
}

$adminProtectedActions = ['users', 'user_create', 'user_edit', 'user_delete'];
$currentAdminAction = trim($_GET['action'] ?? 'users');
if ($page !== 'admin' || !in_array($currentAdminAction, $adminProtectedActions)) {
    unset($_SESSION['admin_users_verified']);
}

switch ($page) {

    case 'landing':
        $pageTitle = 'FuelMind AI';
        require_once __DIR__ . '/views/pages/landing.php';
        break;

    case 'login':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
        break;

    case 'logout':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;

    case 'register':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->register();
        break;

    case 'dashboard':
        require_once __DIR__ . '/controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;

    case 'fuels':
        require_once __DIR__ . '/models/FuelProduct.php';
        require_once __DIR__ . '/controllers/FuelController.php';
        break;

    case 'pumps':
        require_once __DIR__ . '/controllers/PumpController.php';
        $controller = new PumpController();
        $controller->index();
        break;

    case 'sales':
        require_once __DIR__ . '/controllers/SaleController.php';
        $controller = new SaleController();
        $controller->index();
        break;

    case 'sales_new':
        require_once __DIR__ . '/controllers/SaleController.php';
        $controller = new SaleController();
        $controller->newSale();
        break;

    case 'stock':
        require_once __DIR__ . '/controllers/StockController.php';
        $controller = new StockController();
        $controller->index();
        break;

    case 'reports':
        require_once __DIR__ . '/controllers/ReportController.php';
        $controller = new ReportController();
        $action = trim($_GET['action'] ?? 'index');
        match($action) {
            'pdf' => $controller->pdf(),
            default => $controller->index(),
        };
        break;

    case 'notifications':
        $action = trim($_POST['_action'] ?? $_GET['action'] ?? 'index');
        require_once __DIR__ . '/controllers/NotificationController.php';
        $controller = new NotificationController();
        match($action) {
            'delete'     => $controller->delete(),
            'delete_all' => $controller->deleteAll(),
            'mark_read'  => $controller->markRead(),
            'mark_all_read'=> $controller->markAllRead(),
            default      => $controller->index(),
        };
        break;

    case 'closing':
        require_once __DIR__ . '/controllers/ClosingController.php';
        $controller = new ClosingController();
        $controller->index();
        break;

    case 'settings':
        require_once __DIR__ . '/controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->index();
        break;

    case 'clients':
        require_once __DIR__ . '/controllers/ClientController.php';
        $controller = new ClientController();
        $controller->index();
        break;

    case 'suppliers':
        require_once __DIR__ . '/controllers/SupplierController.php';
        $controller = new SupplierController();
        $controller->index();
        break;

    case 'admin':
        require_once __DIR__ . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->index();
        break;

    case 'chatbot':
        require_once __DIR__ . '/controllers/ChatbotController.php';
        $controller = new ChatbotController();
        $controller->index();
        break;

    case 'visitor_chatbot':
        require_once __DIR__ . '/controllers/VisitorChatbotController.php';
        $controller = new VisitorChatbotController();
        $controller->index();
        break;

    case 'profile':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $action = trim($_GET['action'] ?? 'index');
        match($action) {
            'update_info' => $controller->profile(),
            'change_password' => $controller->profile(),
            default => $controller->profile(),
        };
        break;

    default:
        http_response_code(404);
        require_once __DIR__ . '/controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;
}