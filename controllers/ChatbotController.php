<?php
// Assistant IA conversationnel. Les utilisateurs peuvent poser des
// questions sur l'application (comment faire une vente, état des
// stocks, etc.) et le chatbot répond via l'API Groq ou un fallback
// local. L'historique des conversations est sauvegardé par session.

require_once APP_ROOT . '/models/Chatbot.php';
require_once APP_ROOT . '/services/AIService.php';
require_once APP_ROOT . '/services/GroqProvider.php';

class ChatbotController {
    private Chatbot $chatbot;
    private AIService $ai;

    public function __construct() {
        $action = $_GET['action'] ?? '';
        if (!in_array($action, ['visitor_ask', 'visitor_suggest'], true)) {
            requireAuth();
        }
        $this->chatbot = new Chatbot();
        $this->ai = new AIService();
    }

    public function index(): void {
        $action = $_GET['action'] ?? 'chat';
        match ($action) {
            'clear'          => $this->clear(),
            'clearAjax'      => $this->clearAjax(),
            'ask'            => $this->ask(),
            'suggest'        => $this->suggest(),
            'visitor_ask'    => $this->visitorAsk(),
            'visitor_suggest'=> $this->visitorSuggest(),
            default          => $this->chatView(),
        };
    }

    private function chatView(): void {
        $sessionId = $this->getSessionId();
        $history = $this->chatbot->getHistory($sessionId);
        $pageTitle = 'Chatbot IA';
        $this->render('chatbot', compact('history', 'sessionId', 'pageTitle'));
    }

    private function ask(): void {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
            exit;
        }

        $message = trim($_POST['message'] ?? '');
        if ($message === '') {
            echo json_encode(['success' => false, 'message' => 'Message vide.']);
            exit;
        }

        $sessionId = $this->getSessionId();
        $pageContext = trim($_POST['page'] ?? '');

        $this->chatbot->saveMessage(
            (int)$_SESSION['user_id'],
            $sessionId,
            'user',
            $message,
            $pageContext ? ['page' => $pageContext] : null
        );

        $result = $this->ai->ask($message, $sessionId, $pageContext);
        $response = $result['content'] ?? "🤖 Je n'ai pas pu générer de réponse.";

        $this->chatbot->saveMessage((int)$_SESSION['user_id'], $sessionId, 'assistant', $response);

        echo json_encode(['success' => true, 'response' => $response]);
        exit;
    }

    private function clear(): void {
        $this->chatbot->clearHistory($this->getSessionId());
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Conversation effacée.'];
        redirect('index.php?page=chatbot');
    }

    private function clearAjax(): void {
        header('Content-Type: application/json');
        $this->chatbot->clearHistory($this->getSessionId());
        echo json_encode(['success' => true]);
        exit;
    }

    private function suggest(): void {
        header('Content-Type: application/json');
        $page = trim($_GET['page'] ?? '');
        echo json_encode(['success' => true, 'suggestions' => $this->getSuggestionsForPage($page)]);
        exit;
    }

    private function getSessionId(): string {
        if (empty($_SESSION['chatbot_session'])) {
            $_SESSION['chatbot_session'] = bin2hex(random_bytes(16));
        }
        return $_SESSION['chatbot_session'];
    }

    private function visitorAsk(): void {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
            exit;
        }

        $message = trim($_POST['message'] ?? '');
        if ($message === '') {
            echo json_encode(['success' => false, 'message' => 'Message vide.']);
            exit;
        }

        $response = $this->ai->visitorAsk($message);
        $content = $response['content'] ?? "🤖 Je n'ai pas pu générer de réponse.";

        echo json_encode(['success' => true, 'response' => $content]);
        exit;
    }

    private function visitorSuggest(): void {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'suggestions' => [
                '💡 Qu\'est-ce que FuelMind AI ?',
                '💰 Combien ça coûte ?',
                '⚙️ Quelles fonctionnalités ?',
                '🚀 Comment démarrer ?'
            ]
        ]);
        exit;
    }

    private function getSuggestionsForPage(string $page): array {
        $common = ['📊 Ventes du jour', '📦 État des stocks', '❓ Aide application'];
        $map = [
            'dashboard'   => ['📊 Ventes du jour', '🔔 Suis-je notifié ?', '⚠️ Y a-t-il des anomalies ?', ...$common],
            'sales'       => ['💳 Comment enregistrer une vente ?', '📊 Ventes du jour', '🔄 Que faire si une vente échoue ?', ...$common],
            'sales_new'   => ['💳 Comment enregistrer une vente ?', '💰 Quels modes de paiement ?', '📊 Ventes du jour', ...$common],
            'stock'       => ['📦 État des stocks', '🚚 Comment enregistrer une livraison ?', ...$common],
            'products'    => ['⛽ Quels sont les carburants ?', '💰 Comment modifier un prix ?', ...$common],
            'pumps'       => ['⛽ Pourquoi une pompe ne fonctionne pas ?', '🔧 Changer le statut d\'une pompe ?', ...$common],
            'clients'     => ['👥 Comment ajouter un client ?', '💳 Gérer un crédit client ?', ...$common],
            'suppliers'   => ['🚚 Ajouter un fournisseur ?', '📦 Enregistrer une livraison ?', ...$common],
            'reports'     => ['📊 Générer un rapport ?', '📈 Ventes du mois', ...$common],
            'ia'          => ['🤖 Comment fonctionne l\'IA ?', '📊 Ventes du jour', ...$common],
            'admin'       => ['👥 Ajouter un utilisateur ?', '📋 Journal d\'activité', ...$common],
            'profile'     => ['👤 Modifier mon profil ?', '🔑 Changer mon mot de passe', ...$common],
            'notifications' => ['🔔 Gérer les notifications ?', ...$common],
        ];
        return $map[$page] ?? $common;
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
