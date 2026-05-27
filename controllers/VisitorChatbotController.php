<?php

require_once APP_ROOT . '/services/GroqProvider.php';

class VisitorChatbotController {

    private GroqProvider $groq;
    private string $cacheDir;

    public function __construct() {
        $this->groq = new GroqProvider();
        $this->cacheDir = APP_ROOT . '/cache';
        if (!is_dir($this->cacheDir)) {
            @mkdir($this->cacheDir, 0755, true);
        }
    }

    public function index(): void {
        $action = $_GET['action'] ?? 'chat';
        match ($action) {
            'ask'     => $this->ask(),
            'suggest' => $this->suggest(),
            'clear'   => $this->clear(),
            default   => $this->respondJson(false, ['message' => 'Action inconnue.']),
        };
    }

    private function ask(): void {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            $this->respondJson(false, ['message' => 'Méthode non autorisée.']);
            return;
        }

        $message = trim($_POST['message'] ?? '');
        if ($message === '') {
            $this->respondJson(false, ['message' => 'Message vide.']);
            return;
        }

        $this->saveToHistory('user', $message);

        $response = $this->generateResponse($message);

        if (!empty($response)) {
            $this->saveToHistory('assistant', $response);
        }

        $this->respondJson(true, ['response' => $response]);
    }

    private function generateResponse(string $message): string {
        $cacheKey = 'vbot_' . md5(mb_strtolower(trim($message)));
        $cached = $this->readCache($cacheKey);
        if ($cached !== null) {
            return $cached;
        }

        $result = $this->askGroq($message);

        if ($result['success']) {
            $content = $result['content'];
            $this->writeCache($cacheKey, $content);
            return $content;
        }

        return $this->fallback($message, $result);
    }

    private function askGroq(string $message): array {
        $system = "Tu es l'assistant commercial de **FuelMind AI**, un SaaS de gestion de station-service 100% gratuit.\n\n"
            . "Réponds toujours en français, sois enthousiaste et commercial.\n"
            . "Règles :\n"
            . "- Présente FuelMind AI comme une solution SaaS gratuite, moderne et complète\n"
            . "- Mets en avant : gratuité, assistant IA Groq, rapports PDF, tableaux de bord temps réel\n"
            . "- Les technologies : PHP 8, MySQL, Groq AI, Chart.js, TCPDF\n"
            . "- Le projet est 100% gratuit — pas d'abonnement, pas de carte bancaire\n"
            . "- Si le visiteur demande les fonctionnalités : liste les 8 modules (dashboard, carburants, pompes, ventes, stocks, clients, fournisseurs, IA)\n"
            . "- Si le visiteur demande comment démarrer : dis-lui de cliquer sur \"Commencer gratuitement\" en haut de la page\n"
            . "- Si le visiteur demande le prix : insiste sur le fait que c'est totalement gratuit\n"
            . "- Si le visiteur demande les technologies : cite PHP 8, MySQL, JS vanilla, Chart.js, Groq AI/Llama 3.3, TCPDF\n"
            . "- Si le visiteur demande la sécurité : parle de bcrypt, PDO, XSS protection, sessions sécurisées, .env\n"
            . "- Reste concis, utilise le Markdown (**gras**, listes)\n"
            . "- Termine par une question ou un appel à l'action (inciter à essayer)\n"
            . "- Ne réponds PAS aux questions opérationnelles (ventes, stocks, pompes) car le visiteur n'a pas de station configurée.\n"
            . "- N'invente JAMAIS de données. Si tu ne sais pas, dis-le et redirige vers les suggestions.\n\n"
            . "## Contexte de la conversation :\n"
            . $this->getHistoryContext();

        $messages = [
            ['role' => 'system', 'content' => $system],
            ['role' => 'user', 'content' => $message],
        ];

        return $this->groq->chat($messages);
    }

    private function fallback(string $message, array $errorInfo = []): string {
        $lower = mb_strtolower(trim($message));

        $errBanner = '';
        if (!empty($errorInfo['error'])) {
            $errBanner = "_(Assistant hors-ligne)_\n\n";
        }

        if (preg_match('/(bonjour|salut|hello|coucou|bonsoir|hey|salu|bsr|bjr)/i', $lower)) {
            return $errBanner . "Bonjour ! 👋\n\nJe suis l'assistant commercial de **FuelMind AI**. Je peux vous renseigner sur :\n\n- 💡 **Présentation** de l'application\n- 💰 **Tarifs** (100% gratuit)\n- ⚙️ **Fonctionnalités** disponibles\n- 🔧 **Technologies** utilisées\n- 🚀 **Comment démarrer**\n\n👉 Que souhaitez-vous savoir ?";
        }

        if (preg_match('/(quoi|présentation|présente|c\'est quoi|quest ce que|de quoi|fuelmind|explique|definition|def)/i', $lower)) {
            return $errBanner . "**FuelMind AI** est une application SaaS de gestion de station-service **100% gratuite**.\n\nElle permet de gérer :\n- 📊 **Ventes** en temps réel\n- ⛽ **Pompes et carburants**\n- 📦 **Stocks** avec alertes\n- 👥 **Clients et fournisseurs**\n- 🤖 Un **assistant IA** intégré (Groq AI)\n- 📄 **Rapports PDF**\n\n👉 Créez votre compte gratuitement en haut de la page !";
        }

        if (preg_match('/(prix|coût|combien|tarif|gratuit|payant|abonnement|free|€|euro|argent|budget)/i', $lower)) {
            return $errBanner . "✅ **FuelMind AI est 100% gratuit !**\n\n- Aucun abonnement\n- Aucune carte bancaire\n- Toutes les fonctionnalités accessibles\n- Mise à jour régulières\n\nCréez votre compte en **30 secondes** gratuitement !";
        }

        if (preg_match('/(fonctionnalité|feature|module|ce qu\'on peut|capable|fait|propose|modules)/i', $lower)) {
            return $errBanner . "⚙️ **Fonctionnalités FuelMind AI :**\n\n📊 **Dashboard** — KPIs, graphiques 7 jours\n⛽ **Carburants** — SP95, SP98, Gasoil, GPL\n🔧 **Pompes** — Statuts en direct\n💰 **Ventes** — Enregistrement, calcul auto\n📦 **Stocks** — Alertes seuil bas\n👥 **Clients** — Crédits, dettes\n🚚 **Fournisseurs** — Livraisons\n📄 **Rapports PDF** — Analyses\n🤖 **Assistant IA** — Groq intégré";
        }

        if (preg_match('/(technologie|technique|php|mysql|ia|groq|sécurité|developp|language|stack|backend|frontend)/i', $lower)) {
            return $errBanner . "🔧 **Technologies :** PHP 8, MySQL, JavaScript, Chart.js, Groq AI (Llama 3.3), TCPDF\n\n🔒 **Sécurité :** bcrypt (cost 12), PDO, XSS protection, sessions httponly/samesite, variables en .env";
        }

        if (preg_match('/(démarrer|commencer|inscription|créer compte|register|s\'inscrire|comment faire|debuter|debut)/i', $lower)) {
            return $errBanner . "🚀 **Pour démarrer :**\n\n1. Cliquez sur **\"Commencer gratuitement\"** en haut\n2. Remplissez le formulaire (nom, email, mot de passe)\n3. Choisissez votre rôle\n4. ✅ C'est fait !\n\nEnsuite, ajoutez vos carburants, pompes, clients et commencez à vendre !";
        }

        if (preg_match('/(contact|whatsapp|joindre|support|aide|telephone|tel)/i', $lower)) {
            return $errBanner . "📞 **Nous contacter :**\n\n👉 [WhatsApp FuelMind AI](https://wa.me/261387163486)\n\nOu créez un compte directement pour découvrir l'application !";
        }

        if (preg_match('/(merci|thanks|thank)/i', $lower)) {
            return $errBanner . "De rien ! 😊 N'hésitez pas si vous avez d'autres questions. Vous pouvez créer votre compte gratuitement dès maintenant en haut de la page !";
        }

        if (preg_match('/(dashboard|tableau de bord|kpi|graphique)/i', $lower)) {
            return $errBanner . "📊 Le **Dashboard** vous donne une vue d'ensemble en temps réel :\n- Chiffre d'affaires (jour/semaine/mois)\n- Volumes vendus\n- Graphiques d'évolution sur 7 jours\n- Alertes et anomalies\n- Nombre de transactions\n\n👉 Tout est automatisé dès que vous commencez à vendre !";
        }

        if (preg_match('/(pompe|distributeur|borne)/i', $lower)) {
            return $errBanner . "⛽ **Gestion des pompes :**\n- Suivi en temps réel du statut (active/maintenance/inactive)\n- Association à un carburant\n- Blocage des ventes en cas de maintenance\n\n👉 Configurez vos pompes après votre inscription !";
        }

        if (preg_match('/(client|gestion client|crédit|dette)/i', $lower)) {
            return $errBanner . "👥 **Gestion clients :**\n- Carnet d'adresses clients\n- Limite de crédit configurable\n- Historique des dettes et paiements\n- Ventes à crédit avec suivi automatique\n\n👉 Une fonctionnalité essentielle pour fidéliser !";
        }

        if (preg_match('/(rapport|pdf|export|analyse)/i', $lower)) {
            return $errBanner . "📄 **Rapports PDF :**\n- Filtrage par période\n- Ventes par produit, pompe, employé\n- Marge brute estimée\n- Graphiques inclus\n- Export en un clic\n\n👉 Idéal pour votre comptabilité !";
        }

        return $errBanner . "🤔 Je n'ai pas bien compris.\n\nVoici ce que je peux vous dire :\n- 💡 **Qu'est-ce que FuelMind AI ?**\n- 💰 **Combien ça coûte ?** (indice : gratuit)\n- ⚙️ **Les fonctionnalités**\n- 🔧 **Les technologies**\n- 🚀 **Comment démarrer**\n\n👉 Reformulez ou cliquez sur une suggestion !";
    }

    private function suggest(): void {
        header('Content-Type: application/json');
        $this->respondJson(true, [
            'suggestions' => [
                '💡 Qu\'est-ce que FuelMind AI ?',
                '💰 Combien ça coûte ?',
                '⚙️ Quelles fonctionnalités ?',
                '🚀 Comment démarrer ?'
            ]
        ]);
    }

    private function clear(): void {
        $_SESSION['visitor_chat_history'] = [];
        header('Content-Type: application/json');
        $this->respondJson(true, ['message' => 'Conversation effacée.']);
    }

    private function saveToHistory(string $role, string $message): void {
        if (!isset($_SESSION['visitor_chat_history'])) {
            $_SESSION['visitor_chat_history'] = [];
        }
        $_SESSION['visitor_chat_history'][] = [
            'role' => $role,
            'message' => $message,
            'time' => date('Y-m-d H:i:s'),
        ];
        if (count($_SESSION['visitor_chat_history']) > 50) {
            array_shift($_SESSION['visitor_chat_history']);
        }
    }

    private function getHistoryContext(): string {
        $history = $_SESSION['visitor_chat_history'] ?? [];
        if (empty($history)) return '';

        $lines = [];
        foreach (array_slice($history, -6) as $msg) {
            $prefix = $msg['role'] === 'user' ? 'Visiteur' : 'Assistant';
            $lines[] = "{$prefix} : {$msg['message']}";
        }
        return "Messages récents :\n" . implode("\n", $lines);
    }

    private function readCache(string $key): ?string {
        $file = $this->cacheDir . '/ai_' . $key . '.cache';
        if (!file_exists($file)) return null;
        if (time() - filemtime($file) > AI_CACHE_TTL) {
            @unlink($file);
            return null;
        }
        $data = @file_get_contents($file);
        return $data ?: null;
    }

    private function writeCache(string $key, string $content): void {
        $file = $this->cacheDir . '/ai_' . $key . '.cache';
        @file_put_contents($file, $content, LOCK_EX);
    }

    private function respondJson(bool $success, array $data = []): void {
        echo json_encode(array_merge(['success' => $success], $data));
        exit;
    }
}
