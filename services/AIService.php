<?php
require_once APP_ROOT . '/models/Chatbot.php';

// Service principal de l'assistant IA. Orchestre les appels à
// l'API Groq, gère le cache des réponses fréquentes, construit
// le contexte (prompt système + historique) et fournit un mode
// fallback local quand l'API est indisponible.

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

    public function visitorAsk(string $message): array {
        $cacheKey = 'visitor_' . md5(mb_strtolower(trim($message)));
        $cached = $this->readCache($cacheKey);
        if ($cached !== null) {
            return $cached;
        }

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
            . "- N'invente JAMAIS de données. Si tu ne sais pas, dis-le et redirige vers les suggestions.";

        $messages = [
            ['role' => 'system', 'content' => $system],
            ['role' => 'user', 'content' => $message],
        ];

        $result = $this->groq->chat($messages);

        if ($result['success']) {
            $this->writeCache($cacheKey, $result);
            return $result;
        }

        return $this->visitorFallback($message, $result);
    }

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

        $name = $_SESSION['user_name'] ?? 'Utilisateur';
        $role = $_SESSION['user_role'] ?? 'employé';
        $parts[] = "\n## Utilisateur connecté\n- Nom : {$name}\n- Rôle : {$role}";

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

        $currency = getSetting('currency', 'Ar');

        $parts[] = "\n## État actuel de la station";

        try {
            $r = $pdo->query("SELECT COUNT(*) as cnt, COALESCE(SUM(total_amount),0) as rev, COALESCE(SUM(volume_liters),0) as vol FROM sales WHERE DATE(sold_at) = CURDATE() AND status='completed'")->fetch();
            $parts[] = "- Ventes aujourd'hui : {$r['cnt']} transactions, " . number_format((float)$r['rev'], 0, ',', ' ') . " {$currency}, " . number_format((float)$r['vol'], 1, ',', ' ') . " L";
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

        try {
            $anomalies = $this->chatbot->getAnomalies();
            if ($anomalies) {
                $parts[] = "\n## Anomalies détectées";
                foreach ($anomalies as $a) $parts[] = "- {$a}";
            }
        } catch (\Exception $e) {}

        $parts[] = "\n## Guide complet des fonctionnalités FuelMind AI";
        $parts[] = "";
        $parts[] = "### 📊 Dashboard (page=dashboard)";
        $parts[] = "- **Emplacement :** Sidebar → **Dashboard** (1er lien)";
        $parts[] = "- **KPIs :** Ventes aujourd'hui, CA aujourd'hui, Volume (L), Ventes en attente, Stock alerte";
        $parts[] = "- **Graphique :** Courbe d'évolution des ventes sur 7 jours (moyenne mobile)";
        $parts[] = "- **Horloge :** Affichage temps réel en haut du dashboard";
        $parts[] = "- **Compteurs animés :** Les KPIs s'animent au chargement (1.2s)";
        $parts[] = "";
        $parts[] = "### 💳 Ventes (page=sales)";
        $parts[] = "- **Emplacement :** Sidebar → **Ventes**";
        $parts[] = "- **Barre de filtres :** compacte avec date, pompe, carburant, mode paiement, référence";
        $parts[] = "- **Stats du jour :** 3 cartes en haut (nb ventes, CA, volume)";
        $parts[] = "- **Bouton Exporter CSV :** en haut à droite (filtre respecté)";
        $parts[] = "- **Badges paiement :** colorés (espèces=vert, carte=bleu, virement=orange, crédit=violet)";
        $parts[] = "- **Modal ticket thermique :** clic sur une vente → aperçu reçu → `printReceipt()`";
        $parts[] = "- **Annulation :** bouton dans la ligne de vente → remet le stock en cuve";
        $parts[] = "";
        $parts[] = "### ➕ Nouvelle Vente (page=sales_new)";
        $parts[] = "- **Emplacement :** Sidebar → **Nouvelle Vente** ou bouton Ventes → Nouvelle vente";
        $parts[] = "- **Stepper 3 étapes :**";
        $parts[] = "  1. **Carburant** — choisir le produit → prix unitaire affiché automatiquement";
        $parts[] = "  2. **Pompe & Volume** — choisir pompe → saisir le volume en litres → total calculé en temps réel";
        $parts[] = "  3. **Paiement** — choisir le mode (Espèces/Carte/Virement/Crédit client) → optionnel : nom client, notes → **Valider**";
        $parts[] = "- **Champ client_name :** sauvegardé et affiché sur le ticket";
        $parts[] = "- **Champ caché unit_price :** synchronisé automatiquement via JS avec `data-price`";
        $parts[] = "- **Validation :** le stock est vérifié (pas de vente si stock insuffisant)";
        $parts[] = "- **Post-soumission :** seulement à l'étape 3 (pas avant)";
        $parts[] = "";
        $parts[] = "### ⛽ Stock Carburant (page=stock)";
        $parts[] = "- **Emplacement :** Sidebar → **Stock Carburant**";
        $parts[] = "- **Jauges SVG :** vue semi-circulaire de chaque cuve avec couleur conditionnelle (vert >50%, orange 20-50%, rouge <20%)";
        $parts[] = "- **Badge Critique :** apparaît quand stock < 20% avec animation pulse";
        $parts[] = "- **Affichage :** `stock_actuel / capacité_max` sous chaque jauge";
        $parts[] = "- **Bouton \"Ajouter un mouvement\" :** modal avec type (Entrée/Sortie/Ajustement), quantité, référence, notes";
        $parts[] = "- **Ajustement :** valeur absolue (SET), protégé par bornes 0 ≤ val ≤ max_capacity";
        $parts[] = "- **Tableau des mouvements :** historique avec filtres (carburant, type, dates)";
        $parts[] = "- **Alertes stock bas :** bandeau jaune en haut si des cuves sont sous le seuil min";
        $parts[] = "";
        $parts[] = "### 🛢️ Carburants (page=fuels)";
        $parts[] = "- **Emplacement :** Sidebar → **Carburants**";
        $parts[] = "- **Liste :** tous les carburants avec couleur, code, prix vente/revient, statut";
        $parts[] = "- **Création :**";
        $parts[] = "  - Bouton **Nouveau carburant** → formulaire avec nom, code, prix vente, prix revient, unité, couleur, statut";
        $parts[] = "  - **Capacité maximale de la cuve (L)** (champ obligatoire à la création uniquement)";
        $parts[] = "  - **Seuil d'alerte minimum (L)** (champ obligatoire à la création uniquement)";
        $parts[] = "  - La cuve (`stock_levels`) est créée automatiquement avec stock=0 à la création";
        $parts[] = "- **Modification :** prix, nom, code, etc. (pas de modification capacité/stock ici)";
        $parts[] = "- **Suppression :** bouton poubelle → si ventes liées, retourne 'linked' → désactiver à la place";
        $parts[] = "  - Supprime en cascade : stock_movements → stock_levels → fuel_products (dans une transaction)";
        $parts[] = "- **Mise à jour rapide du prix :** clic sur l'icône crayon à côté du prix → modal";
        $parts[] = "- **Activer/Désactiver :** bouton toggle dans la liste";
        $parts[] = "";
        $parts[] = "### ⛽ Pompes (page=pumps)";
        $parts[] = "- **Emplacement :** Sidebar → **Pompes**";
        $parts[] = "- **Cartes pompes :** une carte par pompe avec numéro, label, statut (pills)";
        $parts[] = "- **Statuts (pills horizontaux) :**";
        $parts[] = "  - **Service** (vert) → prête à vendre";
        $parts[] = "  - **Maintenance** (orange) → en réparation";
        $parts[] = "  - **Inactif** (gris) → désactivée";
        $parts[] = "- **Création :** bouton Nouvelle pompe → formulaire (numéro, label, carburant associé)";
        $parts[] = "- **Modification :** clic sur le crayon → formulaire pré-rempli";
        $parts[] = "- **Changement de statut :** bouton dans la carte → toggle via AJAX (fetch avec X-Requested-With)";
        $parts[] = "";
        $parts[] = "### 👥 Clients (page=clients)";
        $parts[] = "- **Emplacement :** Sidebar → **Clients**";
        $parts[] = "- **Création :** bouton **Nouveau client** → formulaire (nom, téléphone, email, société, N° fiscal, limite crédit, adresse, notes)";
        $parts[] = "- **Modification :** clic sur le client → modification avec statut actif/inactif";
        $parts[] = "- **Crédit client :** limite définie → vente en mode 'Crédit' → dette créée automatiquement";
        $parts[] = "- **Paiement de dette :** fiche client → Enregistrer paiement → partiel ou total";
        $parts[] = "";
        $parts[] = "### 🚚 Fournisseurs (page=suppliers)";
        $parts[] = "- **Emplacement :** Sidebar → **Fournisseurs**";
        $parts[] = "- **Création :** formulaire (nom, contact, téléphone, email, N° fiscal, adresse)";
        $parts[] = "- **Livraison :**";
        $parts[] = "  1. Cliquer sur un fournisseur → onglet **Nouvelle livraison** (sur la droite)";
        $parts[] = "  2. Remplir : carburant, quantité (L), prix revient ({$currency}/L), référence, date, N° facture";
        $parts[] = "  3. Cliquer **Enregistrer la livraison**";
        $parts[] = "  4. Le stock est mis à jour automatiquement (+ quantity_liters)";
        $parts[] = "  5. Si la capacité max est dépassée → message d'erreur avec espace disponible";
        $parts[] = "- **Historique :** tableau en bas de la page fournisseur";
        $parts[] = "";
        $parts[] = "### 📈 Rapports (page=reports)";
        $parts[] = "- **Emplacement :** Sidebar → **Rapports**";
        $parts[] = "- **Pills rapides :** Aujourd'hui / Cette semaine / Ce mois / Cette année";
        $parts[] = "- **Indicateurs :** Ventes, CA, Volume avec ▲/▼ par rapport à la période précédente";
        $parts[] = "- **Filtres :** période personnalisée, comparaison";
        $parts[] = "";
        $parts[] = "### 💰 Clôture journalière (page=closing)";
        $parts[] = "- **Emplacement :** Sidebar → **Clôture journalière**";
        $parts[] = "- **Stats du jour :** 3 cartes (ventes, CA, volume)";
        $parts[] = "- **Répartition par paiement :** tableau (espèces, carte, virement, crédit)";
        $parts[] = "- **Formulaire de clôture :**";
        $parts[] = "  - Saisir le montant compté en caisse (cash_counted)";
        $parts[] = "  - L'écart est calculé en temps réel (cash_counted - total_especes)";
        $parts[] = "  - Notes optionnelles → **Fermer la journée**";
        $parts[] = "- **Historique :** 15 dernières clôtures avec statut, écart, utilisateur";
        $parts[] = "- **Réouverture :** bouton pour rouvrir une journée clôturée (permet de continuer à vendre)";
        $parts[] = "";
        $parts[] = "### ⚙️ Configuration (page=settings, admin uniquement)";
        $parts[] = "- **Emplacement :** Sidebar → **Configuration** (visible seulement pour admin)";
        $parts[] = "- **Infos station :** nom, adresse, téléphone, email";
        $parts[] = "- **Préférences :** devise ({$currency}), nom sur les tickets";
        $parts[] = "- **Sauvegarde :** les valeurs sont lues partout via `getSetting('key')`";
        $parts[] = "";
        $parts[] = "### 🔔 Notifications (page=notifications)";
        $parts[] = "- **Emplacement :** Sidebar → **Notifications** (avec badge count)";
        $parts[] = "- **Alertes :** stock bas, pompes en maintenance, etc.";
        $parts[] = "";
        $parts[] = "### 👤 Utilisateurs (page=admin&action=users, admin uniquement)";
        $parts[] = "- **Emplacement :** Sidebar → **Utilisateurs**";
        $parts[] = "- **Vérification admin :** mot de passe admin requis avant d'accéder";
        $parts[] = "- **Création :** nom, email, téléphone, avatar (upload ou preset), rôle, mot de passe";
        $parts[] = "- **Modification :** mêmes champs + statut actif/inactif";
        $parts[] = "- **Suppression :** bouton poubelle (POST avec CSRF), auto-protection (pas de self-delete)";
        $parts[] = "- **Rôles :** admin, gérant, caissier, employé";
        $parts[] = "";
        $parts[] = "### 📋 Journal d'activité (page=admin&action=logs)";
        $parts[] = "- **Emplacement :** Sidebar → **Journal**";
        $parts[] = "- **Filtres :** action, date";
        $parts[] = "- **Traçabilité :** toutes les actions importantes sont loguées (création, modification, suppression, connexion...)";
        $parts[] = "";
        $parts[] = "### 🧠 Assistant IA (page=chatbot)";
        $parts[] = "- **Emplacement :** Sidebar → **Chatbot IA** (ou widget flottant en bas à droite)";
        $parts[] = "- **Capacités :** répond aux questions sur l'utilisation de l'application, donne des stats en temps réel";
        $parts[] = "- **Cache :** les réponses fréquentes sont mises en cache";
        $parts[] = "- **Widget :** présent sur toutes les pages (sauf landing page)";
        $parts[] = "";
        $parts[] = "### 💳 Modes de paiement disponibles";
        $parts[] = "- **Espèces (cash)** — encaissement direct";
        $parts[] = "- **Carte (card)** — paiement par carte bancaire";
        $parts[] = "- **Virement (voucher)** — virement ou bon d'achat";
        $parts[] = "- **Crédit client (credit)** — crée une dette dans la fiche client";
        $parts[] = "";
        $parts[] = "### 🔄 Workflows transverses";
        $parts[] = "- **Workflow livraison :** Fournisseur → Nouvelle livraison (produit, volume, prix revient) → stock mis à jour + mouvement 'in' enregistré";
        $parts[] = "- **Workflow crédit :** Vente en mode Crédit → dette créée automatiquement → suivi dans fiche client → encaissement partiel/total";
        $parts[] = "- **Workflow clôture :** Fin de journée → Clôture → montant compté → écart → fermeture → réouverture possible le lendemain";
        $parts[] = "- **Workflow annulation vente :** Bouton annuler → stock remis en cuve (plafonné à max_capacity) → mouvement 'in' enregistré";
        $parts[] = "";
        $parts[] = "### 🔒 Sécurité";
        $parts[] = "- **CSRF :** tous les formulaires ont un token caché, vérifié côté serveur";
        $parts[] = "- **Mots de passe :** bcrypt (cost 12)";
        $parts[] = "- **Sessions :** httponly, samesite";
        $parts[] = "- **XSS :** fonction `e()` pour échapper l'affichage";
        $parts[] = "- **Rôles :** each page vérifie le rôle (requireRole/admin)";
        $parts[] = "- **Vérification admin :** double protection pour la page utilisateurs";
        $parts[] = "- **Clé API Groq :** stockée dans config.php (variable AI_API_KEY)";

        return implode("\n", $parts);
    }

    private function fallbackResponse(string $message, array $errorInfo = []): string {
        $cur_fb = getSetting('currency', 'Ar');
        $lower = mb_strtolower(trim($message));
        $pdo = Database::getInstance();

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

        if (preg_match('/(vente|transaction|ca|chiffre).*(jour|aujourd)/i', $lower)) {
            $r = $pdo->query("SELECT COUNT(*) as cnt, COALESCE(SUM(total_amount),0) as rev, COALESCE(SUM(volume_liters),0) as vol FROM sales WHERE DATE(sold_at) = CURDATE() AND status='completed'")->fetch();
            $cur1 = getSetting('currency', 'Ar');
            return $errBanner . "📊 **Ventes du jour**\n- Transactions : **{$r['cnt']}**\n- CA : **" . number_format((float)$r['rev'], 0, ',', ' ') . " {$cur1}**\n- Volume : **" . number_format((float)$r['vol'], 1, ',', ' ') . " L**";
        }

        if (preg_match('/(vente|revenu|ca|chiffre).*mois/i', $lower) || preg_match('/mois.*(vente|revenu|ca)/i', $lower)) {
            $r = $pdo->query("SELECT COUNT(*) as cnt, COALESCE(SUM(total_amount),0) as rev FROM sales WHERE YEAR(sold_at) = YEAR(CURDATE()) AND MONTH(sold_at) = MONTH(CURDATE()) AND status='completed'")->fetch();
            $cur2 = getSetting('currency', 'Ar');
            return $errBanner . "📆 **Ventes du mois**\n- Transactions : **{$r['cnt']}**\n- CA : **" . number_format((float)$r['rev'], 0, ',', ' ') . " {$cur2}**";
        }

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

        if (strpos($lower, 'pompe') !== false && preg_match('/(statut|état|active|maintenance|inactive)/i', $lower)) {
            $rows = $this->chatbot->getPumpsDetail();
            if (!$rows) return $errBanner . "⛽ Aucune pompe.";
            $lines = ["⛽ **État des pompes** :"];
            $icons = ['active' => '✅', 'maintenance' => '🔧', 'inactive' => '⛔'];
            foreach ($rows as $r) $lines[] = ($icons[$r['status']] ?? '❓') . " **{$r['label']}** — {$r['status']}" . ($r['fuel_name'] ? " ({$r['fuel_name']})" : '');
            return $errBanner . implode("\n", $lines);
        }

        if (preg_match('/client.*(combien|nombre|total)/i', $lower)) {
            return $errBanner . "👥 **" . $this->chatbot->getTotalClients() . " clients actifs** dans votre base.";
        }
        if (preg_match('/fournisseur.*(combien|nombre|total)/i', $lower)) {
            return $errBanner . "🚚 **" . $this->chatbot->getTotalSuppliers() . " fournisseurs** enregistrés.";
        }

        if (preg_match('/(comment|aide).*(vente|vendre|enregistrer)/i', $lower)) {
            return $errBanner . "💳 **Enregistrer une vente :**\n\n1. Sidebar → **Nouvelle Vente**\n2. **Étape 1 :** Choisis le **carburant** (le prix s'affiche)\n3. **Étape 2 :** Choisis la **pompe** et saisis le **volume** en litres\n4. **Étape 3 :** Choisis le **mode de paiement** (Espèces/Carte/Virement/Crédit)\n5. Optionnel : saisis le **nom du client** et des **notes**\n6. Clique **Valider** → le reçu est généré\n\n💡 **Raccourci :** Bouton \"Nouvelle vente\" en haut de la page Ventes\n💡 **Crédit client :** la dette est créée automatiquement dans la fiche client";
        }
        if (preg_match('/(comment|aide).*(carburant|produit|cuve|créer.*carburant|ajouter.*carburant|nouveau.*carburant)/i', $lower)) {
            return $errBanner . "🛢️ **Ajouter un carburant :**\n\n1. Sidebar → **Carburants**\n2. Bouton **Nouveau carburant**\n3. Remplis :\n   - **Nom** (ex: Sans Plomb 95)\n   - **Code** (ex: SP95) — unique\n   - **Prix de vente** ({$cur_fb}/L)\n   - **Prix de revient** (optionnel)\n   - **Unité** (L, kg, m³)\n   - **Couleur** (identification visuelle)\n4. ⚠️ **Capacité maximale de la cuve** (ex: 30000 L)\n5. ⚠️ **Seuil d'alerte minimum** (ex: 1000 L)\n6. Clique **Créer le carburant**\n\n✅ La cuve est créée automatiquement avec stock=0\n💡 Le seuil d'alerte déclenche une notification quand le stock passe en dessous";
        }
        if (preg_match('/(comment|aide).*(caisse|clôture|cloture|fermer.*journée|clôturer)/i', $lower)) {
            return $errBanner . "💰 **Clôture journalière :**\n\n1. Sidebar → **Clôture journalière**\n2. Consulte les **stats du jour** (ventes, CA, volume)\n3. Regarde la **répartition par paiement**\n4. Saisis le **montant compté en caisse** (cash_counted)\n5. L'**écart** se calcule en temps réel\n6. Ajoute des **notes** si nécessaire\n7. Clique **Fermer la journée**\n\n✅ **Réouverture :** bouton pour rouvrir si besoin\n💡 Clôture recommandée chaque soir avant de quitter";
        }
        if (preg_match('/(comment|aide).*(livraison|approvisionner|réapprovisionner|réception)/i', $lower)) {
            return $errBanner . "🚚 **Enregistrer une livraison :**\n\n1. Sidebar → **Fournisseurs**\n2. Clique sur le **fournisseur** concerné\n3. Dans la carte **Nouvelle livraison** (à droite), remplis :\n   - **Carburant** (choisir dans la liste)\n   - **Quantité** en litres\n   - **Prix de revient** ({$cur_fb}/L)\n   - **Référence** (N° bon de livraison)\n   - **Date de livraison** (aujourd'hui par défaut)\n   - **N° Facture** (optionnel)\n4. Clique **Enregistrer la livraison**\n\n✅ Le stock est mis à jour automatiquement\n⚠️ Si la capacité max de la cuve est dépassée, un message d'erreur indique l'espace disponible";
        }
        if (preg_match('/(comment|aide).*(rapport|analyse|chiffre|performance)/i', $lower)) {
            return $errBanner . "📊 **Consulter les rapports :**\n\n1. Sidebar → **Rapports**\n2. Choisis une **période rapide** : Aujourd'hui / Cette semaine / Ce mois / Cette année\n3. Les **indicateurs** s'affichent : Ventes, CA, Volume\n4. Les ▲/▼ comparent avec la **période précédente**\n5. Tu peux aussi **filtrer par date personnalisée**\n\n💡 Utilise aussi l'**Assistant IA** pour des analyses en langage naturel !";
        }
        if (preg_match('/(comment|aide).*(client.*créer|nouveau.*client|ajouter.*client|créer.*client)/i', $lower)) {
            return $errBanner . "👥 **Ajouter un client :**\n\n1. Sidebar → **Clients**\n2. Bouton **Nouveau client**\n3. Remplis :\n   - **Nom** (obligatoire)\n   - **Téléphone, Email, Société**\n   - **N° Fiscal**\n   - **Limite de crédit** (important pour les ventes à crédit)\n   - **Adresse, Notes**\n4. Clique **Créer le client**\n\n💡 La **limite de crédit** permet de contrôler l'endettement du client";
        }
        if (preg_match('/(comment|aide).*(fournisseur.*créer|nouveau.*fournisseur|ajouter.*fournisseur|créer.*fournisseur)/i', $lower)) {
            return $errBanner . "🚚 **Ajouter un fournisseur :**\n\n1. Sidebar → **Fournisseurs**\n2. Bouton **Nouveau fournisseur**\n3. Remplis :\n   - **Nom** (obligatoire)\n   - **Personne contact, Téléphone, Email**\n   - **N° Fiscal**\n   - **Adresse, Notes**\n4. Clique **Créer**\n\n💡 Une fois créé, tu pourras lui **enregistrer des livraisons** pour mettre le stock à jour";
        }
        if (preg_match('/(comment|aide).*(pompe.*créer|nouvelle.*pompe|ajouter.*pompe|créer.*pompe)/i', $lower)) {
            return $errBanner . "⛽ **Ajouter une pompe :**\n\n1. Sidebar → **Pompes**\n2. Bouton **Nouvelle pompe**\n3. Remplis :\n   - **Numéro** (identifiant unique)\n   - **Label** (ex: Pompe 1)\n   - **Carburant associé**\n4. Clique **Créer**\n\n💡 Le **statut** par défaut est 'Service'. Tu peux le changer en Maintenance ou Inactif depuis la carte pompe";
        }
        if (preg_match('/(comment|aide).*(pompe.*maintenance|pompe.*panne|changer.*statut|pompe.*statut)/i', $lower)) {
            return $errBanner . "🔧 **Changer le statut d'une pompe :**\n\n1. Sidebar → **Pompes**\n2. Trouve la pompe dans la liste\n3. Clique sur le **bouton de statut** (Service/Maintenance/Inactif)\n4. Le statut change immédiatement (AJAX)\n\n📌 **Service** = prête à vendre\n📌 **Maintenance** = en réparation, pas de vente\n📌 **Inactif** = désactivée\n\n✅ Seules les pompes en **Service** peuvent être utilisées pour les ventes";
        }
        if (preg_match('/(client|crédit|credit|dette).*(comment|aide)/i', $lower) || preg_match('/(comment).*(client.*crédit|crédit.*client|encaisser.*dette|payer.*dette)/i', $lower)) {
            return $errBanner . "💳 **Crédit client :**\n\n**Vente à crédit :**\n1. Nouvelle vente → choisir **Crédit** comme mode de paiement\n2. La dette est créée automatiquement dans la fiche client\n\n**Encaisser une dette :**\n1. Sidebar → **Clients** → cliquer sur le client\n2. Chercher la section **Dettes/Paiements**\n3. Cliquer **Enregistrer paiement**\n4. Saisir le montant (partiel ou total)\n\n💡 La **limite de crédit** est définie dans la fiche client (paramétrable)";
        }
        if (preg_match('/(export|csv|exporter|fichier)/i', $lower)) {
            return $errBanner . "📄 **Exporter les ventes en CSV :**\n\n1. Sidebar → **Ventes**\n2. Configure tes **filtres** (dates, carburant, paiement...) si besoin\n3. Clique sur **Exporter CSV** (bouton en haut à droite)\n4. Le fichier CSV se télécharge automatiquement\n\n📋 **Colonnes exportées :** référence, date, carburant, pompe, volume, prix unitaire, total, paiement, client, caissier\n💡 Les filtres actuels sont appliqués à l'export";
        }
        if (preg_match('/(ajustement|ajuster.*stock|corriger.*stock|mouvement.*stock)/i', $lower)) {
            return $errBanner . "📦 **Ajuster le stock :**\n\n1. Sidebar → **Stock Carburant**\n2. Bouton **Ajouter un mouvement**\n3. Choisis :\n   - **Carburant** concerné\n   - **Type :** Ajustement\n   - **Quantité (L) :** la valeur ABSOLUE souhaitée (ex: 15000 pour fixer le stock à 15000 L)\n4. Optionnel : référence et notes\n5. Clique **Enregistrer**\n\n⚠️ L'ajustement remplace le stock actuel par la valeur saisie (dans la limite de la capacité max de la cuve)";
        }
        if (preg_match('/(notification|alerte|notif)/i', $lower) && preg_match('/(comment|voir|consulter|lire)/i', $lower)) {
            return $errBanner . "🔔 **Notifications :**\n\n1. Sidebar → **Notifications** (le badge rouge indique le nombre de non lues)\n2. Tu y verras : alertes stock bas, pompes en maintenance, etc.\n3. Clique sur une notification pour plus de détails\n\n💡 Les notifications sont automatiquement générées par le système";
        }
        if (preg_match('/(utilisateur.*créer|nouvel.*utilisateur|ajouter.*employé|créer.*compte)/i', $lower)) {
            return $errBanner . "👤 **Ajouter un utilisateur :**\n\n1. Sidebar → **Utilisateurs** (admin uniquement)\n2. Saisis ton **mot de passe admin** pour vérification\n3. Bouton **Nouvel utilisateur**\n4. Remplis : **Nom, Email, Téléphone, Avatar, Rôle, Mot de passe**\n5. Clique **Créer l'utilisateur**\n\n📌 **Rôles disponibles :** admin, gérant, caissier, employé\n💡 Seul l'admin peut gérer les utilisateurs";
        }
        if (preg_match('/(configuration|settings|paramètre|devise|nom.*ticket|infos.*station)/i', $lower)) {
            return $errBanner . "⚙️ **Configuration de la station :**\n\n1. Sidebar → **Configuration** (admin uniquement)\n\n**Informations station :**\n- Nom, adresse, téléphone, email\n\n**Préférences :**\n- **Devise :** Ar (Ariary), EUR ou USD\n- **Nom sur les tickets :** personnalisable\n\n💡 Les modifications s'appliquent partout dans l'application (formatMoney(), tickets...)";
        }

        if (preg_match('/(bonjour|salut|hello|coucou|bonsoir|hey)/i', $lower)) {
            $n = explode(' ', $_SESSION['user_name'] ?? '')[0];
            return $errBanner . "Bonjour **{$n}** ! 👋\n\nJe suis votre assistant FuelMind AI. Je peux vous aider à :\n- 💳 **Ventes** (enregistrer, modes de paiement)\n- 📦 **Stocks** (consulter, livraisons, ajustement)\n- 👥 **Clients & Fournisseurs** (création, crédits, livraisons)\n- 📊 **Rapports** (analyses, export CSV)\n- ⛽ **Pompes** (statuts, maintenance)\n- 🛢️ **Carburants** (création avec capacité cuve)\n- 💰 **Clôture journalière**\n\n👉 Posez votre question !";
        }

        if (preg_match('/merci/i', $lower)) return $errBanner . "De rien ! 😊 D'autres questions ? Je suis là.";

        return $errBanner . "Je n'ai pas bien compris 🤔\n\nVoici ce que je peux faire :\n- 📊 **Ventes du jour / du mois**\n- 📦 **État des stocks**\n- 👥 **Infos clients & fournisseurs**\n- ⛽ **Pompes**\n- 💡 **Aide pas à pas** (vente, carburant, livraison, clôture, etc.)\n\n👉 Reformulez votre question ou cliquez sur une suggestion !\n\n*💡 Configurez une **clé API Groq** dans `config.php` pour des réponses IA complètes !*";
    }

    private function visitorFallback(string $message, array $errorInfo = []): array {
        $lower = mb_strtolower(trim($message));

        $errBanner = '';
        if (!empty($errorInfo['error'])) {
            $errBanner = "_(Assistant hors-ligne)_\n\n";
        }

        if (preg_match('/(bonjour|salut|hello|coucou|bonsoir|hey)/i', $lower)) {
            return ['success' => true, 'content' => $errBanner . "Bonjour ! 👋\n\nJe suis l'assistant commercial de **FuelMind AI**. Je peux vous renseigner sur :\n\n- 💡 **Présentation** de l'application\n- 💰 **Tarifs** (100% gratuit)\n- ⚙️ **Fonctionnalités** disponibles\n- 🔧 **Technologies** utilisées\n- 🚀 **Comment démarrer**\n\n👉 Que souhaitez-vous savoir ?"];
        }

        if (preg_match('/(quoi|présentation|présente|fuelmind|c\'est quoi|quest ce que|de quoi)/i', $lower)) {
            return ['success' => true, 'content' => $errBanner . "**FuelMind AI** est une application SaaS de gestion de station-service **100% gratuite**.\n\nElle permet de gérer :\n- 📊 **Ventes** en temps réel\n- ⛽ **Pompes et carburants**\n- 📦 **Stocks** avec alertes\n- 👥 **Clients et fournisseurs**\n- 🤖 Un **assistant IA** intégré (Groq AI)\n- 📄 **Rapports PDF**\n\n👉 Créez votre compte gratuitement en haut de la page !"];
        }

        if (preg_match('/(prix|coût|combien|tarif|gratuit|payant|abonnement|free)/i', $lower)) {
            return ['success' => true, 'content' => $errBanner . "✅ **FuelMind AI est 100% gratuit !**\n\n- Aucun abonnement\n- Aucune carte bancaire\n- Toutes les fonctionnalités accessibles\n- Mise à jour régulières\n\nCréez votre compte en **30 secondes** gratuitement !"];
        }

        if (preg_match('/(fonctionnalité|feature|module|ce qu\'on peut|capable)/i', $lower)) {
            return ['success' => true, 'content' => $errBanner . "⚙️ **Fonctionnalités FuelMind AI :**\n\n📊 **Dashboard** — KPIs, graphiques 7 jours\n⛽ **Carburants** — SP95, SP98, Gasoil, GPL\n🔧 **Pompes** — Statuts en direct\n💰 **Ventes** — Enregistrement, calcul auto\n📦 **Stocks** — Alertes seuil bas\n👥 **Clients** — Crédits, dettes\n🚚 **Fournisseurs** — Livraisons\n📄 **Rapports PDF** — Analyses\n🤖 **Assistant IA** — Groq intégré"];
        }

        if (preg_match('/(technologie|technique|php|mysql|ia|groq|sécurité|developp|language)/i', $lower)) {
            return ['success' => true, 'content' => $errBanner . "🔧 **Technologies :** PHP 8, MySQL, JavaScript, Chart.js, Groq AI (Llama 3.3), TCPDF\n\n🔒 **Sécurité :** bcrypt (cost 12), PDO, XSS protection, sessions httponly/samesite, variables en .env"];
        }

        if (preg_match('/(démarrer|commencer|inscription|créer compte|register|s\'inscrire|comment faire)/i', $lower)) {
            return ['success' => true, 'content' => $errBanner . "🚀 **Pour démarrer :**\n\n1. Cliquez sur **\"Commencer gratuitement\"** en haut\n2. Remplissez le formulaire (nom, email, mot de passe)\n3. Choisissez votre rôle\n4. ✅ C'est fait !\n\nEnsuite, ajoutez vos carburants, pompes, clients et commencez à vendre !"];
        }

        if (preg_match('/(contact|whatsapp|joindre|support)/i', $lower)) {
            return ['success' => true, 'content' => $errBanner . "📞 **Nous contacter :**\n\n👉 [WhatsApp FuelMind AI](https://wa.me/261387163486)\n\nOu créez un compte directement pour découvrir l'application !"];
        }

        if (preg_match('/merci/i', $lower)) {
            return ['success' => true, 'content' => $errBanner . "De rien ! 😊 N'hésitez pas si vous avez d'autres questions. Vous pouvez créer votre compte gratuitement dès maintenant en haut de la page !"];
        }

        return ['success' => true, 'content' => $errBanner . "🤔 Je n'ai pas bien compris.\n\nVoici ce que je peux vous dire :\n- 💡 **Qu'est-ce que FuelMind AI ?**\n- 💰 **Combien ça coûte ?** (indice : gratuit)\n- ⚙️ **Les fonctionnalités**\n- 🔧 **Les technologies**\n- 🚀 **Comment démarrer**\n\n👉 Reformulez ou cliquez sur une suggestion !"];
    }
}
