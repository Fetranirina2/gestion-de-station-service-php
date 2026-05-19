<?php
// ============================================================
// FuelMind AI - Router Principal
// Fichier : index.php
// Description : Point d'entrée unique de l'application
// ============================================================

// Chargement configuration générale
require_once __DIR__ . '/config/config.php';

// Récupération de la page demandée (défaut : dashboard)
$page = isset($_GET['page']) ? trim($_GET['page']) : 'dashboard';

// Nettoyage anti-injection dans l'URL
$page = preg_replace('/[^a-zA-Z0-9_]/', '', $page);

// ============================================================
// ROUTES PUBLIQUES (sans authentification)
// ============================================================
$publicRoutes = ['login', 'logout'];

if (!in_array($page, $publicRoutes)) {
    requireAuth(); // Redirige vers login si non connecté
}

// ============================================================
// DISPATCH DES PAGES
// ============================================================
switch ($page) {

    // --- Authentification ---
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

    // --- Dashboard ---
    case 'dashboard':
        require_once __DIR__ . '/controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;

    // --- Carburants ---
    case 'fuels':
        require_once __DIR__ . '/models/FuelProduct.php';
        require_once __DIR__ . '/controllers/FuelController.php';
        break;

    // --- Pompes ---
    case 'pumps':
        require_once __DIR__ . '/controllers/PumpController.php';
        $controller = new PumpController();
        $controller->index();
        break;

    // --- Ventes ---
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

    // --- Stock ---
    case 'stock':
        require_once __DIR__ . '/controllers/StockController.php';
        $controller = new StockController();
        $controller->index();
        break;

    // --- Rapports ---
    case 'reports':
        require_once __DIR__ . '/controllers/ReportController.php';
        $controller = new ReportController();
        $action = trim($_GET['action'] ?? 'index');
        match($action) {
            'pdf' => $controller->pdf(),
            default => $controller->index(),
        };
        break;

    // --- Notifications ---
    case 'notifications':
        require_once __DIR__ . '/controllers/NotificationController.php';
        $controller = new NotificationController();
        $controller->index();
        break;

    // --- Clients ---
    case 'clients':
        require_once __DIR__ . '/controllers/ClientController.php';
        $controller = new ClientController();
        $controller->index();
        break;

    // --- Fournisseurs ---
    case 'suppliers':
        require_once __DIR__ . '/controllers/SupplierController.php';
        $controller = new SupplierController();
        $controller->index();
        break;

    // --- Administration ---
    case 'admin':
        require_once __DIR__ . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->index();
        break;

    // --- Chatbot IA ---
    case 'chatbot':
        require_once __DIR__ . '/controllers/ChatbotController.php';
        $controller = new ChatbotController();
        $controller->index();
        break;

    // --- Profil ---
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

    // --- Page introuvable ---
    default:
        http_response_code(404);
        require_once __DIR__ . '/controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;
}