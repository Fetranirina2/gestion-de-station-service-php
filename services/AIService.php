<?php
require_once APP_ROOT . '/models/Chatbot.php';

class AIService {
    private Chatbot $chatbot;
    private GroqProvider $groq;
    private string $cacheDir;

    public function __construct() {
        $this->chatbot = new Chatbot();
        $this->groq = new GroqProvider();
        $this->cacheDir = APP_ROOT . '/cache';
        if (!is_dir($this->cacheDir)) {
            @mkdir($this->cacheDir, 0755, true);
        }
    }

    // ── Public API avec cache ──────────────────────────────────

    public function ask(string $message, string $sessionId, string $pageContext = ''): array {
        $cacheKey = $this->getCacheKey($message, $pageContext);
        $cached = $this->readCache($cacheKey);
        if ($cached !== null) {
            error_log("[AIService] Cache hit: {$cacheKey}");
            return $cached;
        }

        $messages = $this->buildContextMessages($sessionId, $pageContext);
        $result = $this->groq->chat($messages);

        if ($result['success']) {
            if ($this->isCacheable($message)) {
                $this->writeCache($cacheKey, $result);
            }
            return $result;
        }

        if (in_array($result['error'], ['CLÉ_MANQUANTE', 'AUTH_ERROR', 'RATE_LIMIT', 'API_ERROR', 'CURL_ERROR'])) {
            error_log("[AIservice] Groq failed ({$result['error']}), using fallback.");
            return [
                'success' => true,
                'content' => $this->fallbackResponse($message, $result),
                'usage' => null,
            ];
        }

        return $result;
    }

    // ── Cache réponses fréquentes ──────────────────────────────

    private function getCacheKey(string $message, string $pageContext): string {
        return md5(mb_strtolower(trim($message)) . '|' . $pageContext);
    }

    private function isCacheable(string $message): bool {
        $len = mb_strlen(trim($message));
        return $len > 5 && $len < 100;
    }

    private function readCache(string $key): ?array {
        $file = $this->cacheDir . '/ai_' . $key . '.cache';
        if (!file_exists($file)) return null;
        if (time() - filemtime($file) > AI_CACHE_TTL) {
            @unlink($file);
            return null;
        }
        $data = @file_get_contents($file);
        return $data ? json_decode($data, true) : null;
    }

    private function writeCache(string $key, array $data): void {
        $file = $this->cacheDir . '/ai_' . $key . '.cache';
        @file_put_contents($file, json_encode($data), LOCK_EX);
    }

    // ── Construction du contexte ───────────────────────────────

    private function buildContextMessages(string $sessionId, string $currentPage = ''): array {
        $history = $this->chatbot->getHistory($sessionId, 30);
        $messages = [
            ['role' => 'system', 'content' => $this->buildSystemPrompt($currentPage)]
        ];
        foreach ($history as $msg) {
            $messages[] = [
                'role' => $msg['role'] === 'user' ? 'user' : 'assistant',
                'content' => $msg['message']
            ];
        }
        return $messages;
    }

    // ── Prompt système enrichi ─────────────────────────────────

    private function buildSystemPrompt(string $currentPage = ''): string {
        $pdo = Database::getInstance();
        $parts = [];

        $parts[] = "Tu es l'assistant IA officiel de **FuelMind AI**, un logiciel professionnel de gestion de station-service.";
        $parts[] = "Règles strictes :";
        $parts[] = "- Réponds toujours en français, sois concis et précis.";
        $parts[] = "- Utilise le Markdown simple (**gras**, listes) pour structurer.";
        $parts[] = "- Tu es expert en gestion de station-service et connais parfaitement l'application.";
        $parts[] = "- NE JAMAIS inventer des données. Si tu ne sais pas, dis-le.";
        $parts[] = "- NE JAMAIS révéler de mots de passe, clés API ou informations sensibles.";
        $parts[] = "- Si l'utilisateur demande une action risquée (suppression, modification批), exige une confirmation explicite.";
        $parts[] = "- Termine chaque réponse par une question ouverte ou une suggestion pour engager l'utilisateur.";

        // Connexion
        $name = $_SESSION['user_name'] ?? 'Utilisateur';
        $role = $_SESSION['user_role'] ?? 'employé';
        $parts[] = "\n## Utilisateur connecté\n- Nom : {$name}\n- Rôle : {$role}";

        // Page courante
        if ($currentPage) {
            $pageLabels = [
                'dashboard' => 'Tableau de bord',
                'sales' => 'Liste des ventes', 'sales_new' => 'Nouvelle vente',
                'cash' => 'Caisse', 'stock' => 'Stock carburant',
                'products' => 'Produits', 'pumps' => 'Pompes',
                'clients' => 'Clients', 'suppliers' => 'Fournisseurs',
                'reports' => 'Rapports', 'ia' => 'Assistant IA',
                'admin' => 'Administration', 'profile' => 'Profil',
                'notifications' => 'Notifications',
            ];
            $label = $pageLabels[$currentPage] ?? $currentPage;
            $parts[] = "\n## Page active\nL'utilisateur consulte : **{$label}**";
            $parts[] = "Adapte ton langage et tes suggestions à ce contexte.";
        }

        // Données directes
        $parts[] = "\n## État actuel de la station";

        try {
            $r = $pdo->query("SELECT COUNT(*) as cnt, COALESCE(SUM(total_amount),0) as rev, COALESCE(SUM(volume_liters),0) as vol FROM sales WHERE DATE(sold_at) = CURDATE() AND status='completed'")->fetch();
            $parts[] = "- Ventes aujourd'hui : {$r['cnt']} transactions, " . number_format((float)$r['rev'], 0, ',', ' ') . " FCFA, " . number_format((float)$r['vol'], 1, ',', ' ') . " L";
        } catch (\Exception $e) {}

        try {
            $rows = $pdo->query("SELECT fp.name, sl.current_stock, sl.max_capacity FROM stock_levels sl JOIN fuel_products fp ON fp.id = sl.fuel_product_id ORDER BY fp.name")->fetchAll();
            foreach ($rows as $row) {
                $pct = $row['max_capacity'] > 0 ? round($row['current_stock'] / $row['max_capacity'] * 100) : 0;
                $parts[] = "- Stock {$row['name']} : " . number_format((float)$row['current_stock'], 1, ',', ' ') . " L ({$pct}%)";
            }
        } catch (\Exception $e) {}

        try {
            $active = (int)$pdo->query("SELECT COUNT(*) FROM pumps WHERE status='active'")->fetchColumn();
            $total = (int)$pdo->query("SELECT COUNT(*) FROM pumps")->fetchColumn();
            $parts[] = "- Pompes : {$active}/{$total} actives";
        } catch (\Exception $e) {}

        try {
            $open = (int)$pdo->query("SELECT COUNT(*) FROM cash_registers WHERE status='open'")->fetchColumn();
            $parts[] = "- Caisses ouvertes : {$open}";
        } catch (\Exception $e) {}

        try {
            $clients = (int)$pdo->query("SELECT COUNT(*) FROM clients WHERE is_active=1")->fetchColumn();
            $parts[] = "- Clients actifs : {$clients}";
        } catch (\Exception $e) {}

        try {
            $notif = (int)$pdo->query("SELECT COUNT(*) FROM notifications WHERE is_read=0 AND (user_id IS NULL OR user_id=" . (int)$_SESSION['user_id'] . ")")->fetchColumn();
            if ($notif > 0) $parts[] = "- Alertes non lues : {$notif}";
        } catch (\Exception $e) {}

        // Anomalies
        try {
            $anomalies = $this->chatbot->getAnomalies();
            if ($anomalies) {
                $parts[] = "\n## Anomalies détectées";
                foreach ($anomalies as $a) $parts[] = "- {$a}";
            }
        } catch (\Exception $e) {}

        // Base de connaissances
        $parts[] = "\n## Guide des fonctionnalités FuelMind AI";
        $kb = [
            "**Dashboard** : CA jour/semaine/mois, volumes, graphiques, alertes.",
            "**Ventes** : Pompe → carburant → volume → paiement (espèces/carte/virement/crédit). Les ventes à crédit génèrent une dette client.",
            "**Caisse** : Ouverture (montant départ) → suivi → clôture (montant final + écart). Recommandé chaque soir.",
            "**Stock** : Seuils configurables. Alerte rouge < seuil min. Livraisons fournisseurs mettent à jour le stock.",
            "**Produits** : SP95, SP98, Gasoil, GPL. Prix vente/revient modifiables.",
            "**Pompes** : Statuts : Active / Maintenance / Inactive. Maintenance = pas de vente.",
            "**Clients** : Carnet d'adresses. Limite crédit. Historique dettes/paiements.",
            "**Fournisseurs** : Gestion partenaires + livraisons (màj stock + prix revient).",
            "**Rapports** : Filtre période. Ventes par produit/pompe/employé. Marge brute. Graphiques.",
            "**Administration** : Gestion utilisateurs (admin/gérant/caissier/employé). Journal d'activité.",
            "**Paiements** : Espèces, carte, virement, crédit client.",
            "**Workflow livraison** : Fournisseur → livraison (produit, volume, prix) → stock mis à jour.",
            "**Workflow crédit** : Vente crédit → dette créée → suivi client → paiement partiel/total.",
        ];
        foreach ($kb as $k) $parts[] = "- {$k}";

        return implode("\n", $parts);
    }

    // ── Fallback sans Groq ─────────────────────────────────────

    private function fallbackResponse(string $message, array $errorInfo = []): string {
        $lower = mb_strtolower(trim($message));
        $pdo = Database::getInstance();

        // Afficher une bannière d'erreur si Groq a échoué
        $errBanner = '';
        if (!empty($errorInfo['error'])) {
            $errHint = match ($errorInfo['error']) {
                'CLÉ_MANQUANTE' => '🔑 Configurez la clé API Groq dans `config.php`',
                'AUTH_ERROR' => '🔑 La clé API Groq est invalide',
                'RATE_LIMIT' => '⏳ Limite de requêtes atteinte, réessayez',
                default => '🌐 Mode hors-ligne — réponses limitées',
            };
            $errBanner = "> 💡 *{$errHint}*\n\n";
        }

        // Ventes du jour
        if (preg_match('/(vente|transaction|ca|chiffre).*(jour|aujourd)/i', $lower)) {
            $r = $pdo->query("SELECT COUNT(*) as cnt, COALESCE(SUM(total_amount),0) as rev, COALESCE(SUM(volume_liters),0) as vol FROM sales WHERE DATE(sold_at) = CURDATE() AND status='completed'")->fetch();
            return $errBanner . "📊 **Ventes du jour**\n- Transactions : **{$r['cnt']}**\n- CA : **" . number_format((float)$r['rev'], 0, ',', ' ') . " FCFA**\n- Volume : **" . number_format((float)$r['vol'], 1, ',', ' ') . " L**";
        }

        // Ventes du mois
        if (preg_match('/(vente|revenu|ca|chiffre).*mois/i', $lower) || preg_match('/mois.*(vente|revenu|ca)/i', $lower)) {
            $r = $pdo->query("SELECT COUNT(*) as cnt, COALESCE(SUM(total_amount),0) as rev FROM sales WHERE YEAR(sold_at) = YEAR(CURDATE()) AND MONTH(sold_at) = MONTH(CURDATE()) AND status='completed'")->fetch();
            return $errBanner . "📆 **Ventes du mois**\n- Transactions : **{$r['cnt']}**\n- CA : **" . number_format((float)$r['rev'], 0, ',', ' ') . " FCFA**";
        }

        // Stock
        if (preg_match('/(stock|niveau|approvisionnement)/i', $lower)) {
            $rows = $this->chatbot->getStockStatus();
            if (!$rows) return $errBanner . "📦 Aucune donnée de stock.";
            $lines = ["📦 **État des stocks** :"];
            foreach ($rows as $row) {
                $pct = $row['max_capacity'] > 0 ? round($row['current_stock'] / $row['max_capacity'] * 100) : 0;
                $s = $row['current_stock'] <= $row['min_threshold'] ? '🔴' : ($pct < 30 ? '🟡' : '🟢');
                $lines[] = "{$s} **{$row['name']}** : " . number_format((float)$row['current_stock'], 1, ',', ' ') . " L ({$pct}%)";
            }
            return $errBanner . implode("\n", $lines);
        }

        // Pompes
        if (strpos($lower, 'pompe') !== false) {
            $rows = $this->chatbot->getPumpsDetail();
            if (!$rows) return $errBanner . "⛽ Aucune pompe.";
            $lines = ["⛽ **État des pompes** :"];
            $icons = ['active' => '✅', 'maintenance' => '🔧', 'inactive' => '⛔'];
            foreach ($rows as $r) $lines[] = ($icons[$r['status']] ?? '❓') . " **{$r['label']}** — {$r['status']}" . ($r['fuel_name'] ? " ({$r['fuel_name']})" : '');
            return $errBanner . implode("\n", $lines);
        }

        // Clients / Fournisseurs
        if (preg_match('/client.*(combien|nombre|total)/i', $lower)) {
            return $errBanner . "👥 **" . $this->chatbot->getTotalClients() . " clients actifs** dans votre base.";
        }
        if (preg_match('/fournisseur.*(combien|nombre|total)/i', $lower)) {
            return $errBanner . "🚚 **" . $this->chatbot->getTotalSuppliers() . " fournisseurs** enregistrés.";
        }

        // Guides pas à pas
        if (preg_match('/(comment|aide).*(vente|vendre|enregistrer)/i', $lower)) {
            return $errBanner . "💳 **Enregistrer une vente :**\n\n1. **Ventes → Nouvelle vente**\n2. Sélectionne la **pompe**\n3. Le carburant/prix s'affichent\n4. Saisis le **volume** (L)\n5. Choisis le **paiement**\n6. **Valider** → reçu généré\n\n💡 Crédit client = dette créée automatiquement.";
        }
        if (preg_match('/(comment|aide).*(caisse|clôture|cloture)/i', $lower)) {
            return $errBanner . "💰 **Caisse :**\n\n**Ouverture :** Saisis le montant de départ\n**Clôture :** Saisis le montant final → écart calculé\n\n✅ Clôture recommandée chaque soir.";
        }
        if (preg_match('/(comment|aide).*(livraison|approvisionner)/i', $lower)) {
            return $errBanner . "🚚 **Livraison :**\n\n1. **Fournisseurs** → choisir un fournisseur\n2. **Nouvelle livraison**\n3. Produit, volume, prix → **Valider**\n4. Stock mis à jour automatiquement !";
        }
        if (preg_match('/(comment|aide).*(rapport|analyse)/i', $lower)) {
            return $errBanner . "📊 **Rapports :**\n\n1. **Rapports** → choisir la **période**\n2. Ventes par produit/pompe/employé\n3. Marge brute estimée\n\n💡 Utilise aussi l'**Assistant IA** pour des analyses avancées !";
        }
        if (preg_match('/(client|crédit|credit|dette).*(comment|aide)/i', $lower) || preg_match('/(comment).*(client.*crédit|crédit.*client)/i', $lower)) {
            return $errBanner . "💳 **Crédit client :**\n\n1. **Clients → Nouveau** — définis une limite de crédit\n2. Vente → choisir **Crédit** comme paiement\n3. La dette est créée dans la fiche client\n4. Encaissement : fiche client → **Enregistrer paiement**";
        }
        if (preg_match('/(pompe.*(maintenance|panne|marche pas|ne fonctionne|inactive))/i', $lower)) {
            return $errBanner . "🔧 **Pompe en panne :**\n\n1. Va dans **Pompes** pour voir le statut\n2. **Maintenance** → contacte le technicien\n3. **Inactive** → réactive depuis la page\n4. Vérifie le **stock** du carburant\n\n✅ Seules les pompes **Active** peuvent vendre.";
        }

        // Salutations
        if (preg_match('/(bonjour|salut|hello|coucou|bonsoir|hey)/i', $lower)) {
            $n = explode(' ', $_SESSION['user_name'] ?? '')[0];
            return $errBanner . "Bonjour **{$n}** ! 👋\n\nJe suis votre assistant FuelMind AI. Je peux vous aider à :\n- 💳 **Ventes** (enregistrer, modes de paiement)\n- 📦 **Stocks** (consulter, livraisons)\n- 👥 **Clients & Fournisseurs** (crédits)\n- 📊 **Rapports** (analyses)\n- ⛽ **Pompes** (statuts)\n\n👉 Posez votre question !";
        }

        if (preg_match('/merci/i', $lower)) return $errBanner . "De rien ! 😊 D'autres questions ? Je suis là.";

        // Réponse générique
        return $errBanner . "Je n'ai pas bien compris 🤔\n\nVoici ce que je peux faire :\n- 📊 **Ventes du jour / du mois**\n- 📦 **État des stocks**\n- 👥 **Infos clients & fournisseurs**\n- ⛽ **Pompes**\n- 💡 **Aide pas à pas**\n\n👉 Reformulez votre question ou cliquez sur une suggestion !\n\n*💡 Configurez une **clé API Groq** dans `config.php` pour des réponses IA complètes !*";
    }
}
