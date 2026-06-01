# FuelMind AI — Guide Complet du Code

> **Version :** 2.1  
> **Langage :** PHP 8, MySQL, JavaScript, CSS  
> **Architecture :** MVC Lite (Modèle-Vue-Contrôleur)  
> **Licence :** Open Source  

---

## Table des Matières

1. [Introduction & Architecture](#1-introduction--architecture)
2. [Arborescence du Projet](#2-arborescence-du-projet)
3. [Base de Données](#3-base-de-données)
4. [Point d'Entrée (index.php)](#4-point-dentrée-indexphp)
5. [Configuration (config/)](#5-configuration-config)
6. [Sécurité](#6-sécurité)
7. [Couche Modèle (models/)](#7-couche-modèle-models)
8. [Couche Contrôleur (controllers/)](#8-couche-contrôleur-controllers)
9. [Couche Vue (views/)](#9-couche-vue-views)
10. [Services (services/)](#10-services-services)
11. [JavaScript (assets/js/)](#11-javascript-assetsjs)
12. [CSS — Design System](#12-css--design-system)
13. [Assistant IA — Chatbot](#13-assistant-ia--chatbot)
14. [Internationalisation (i18n)](#14-internationalisation-i18n)
15. [Fonctionnalités en Détail](#15-fonctionnalités-en-détail)
16. [Guide du Débutant](#16-guide-du-débutant)

---

## 1. Introduction & Architecture

### 1.1 Qu'est-ce que FuelMind AI ?

FuelMind AI est une application web SaaS (Software as a Service) de **gestion de station-service**. Elle permet aux gérants de :

- Enregistrer les ventes de carburant
- Gérer les stocks (SP95, SP98, Gasoil, GPL…)
- Suivre les pompes en temps réel
- Gérer les clients et leurs dettes
- Générer des rapports PDF
- Discuter avec un **assistant IA** (Groq Llama 3.3)
- Gérer les utilisateurs et leurs rôles

### 1.2 L'architecture MVC expliquée

Le projet utilise une architecture **MVC** (Modèle-Vue-Contrôleur). Voici comment cela fonctionne :

```
 UTILISATEUR (navigateur web)
        │
        ▼
┌─────────────────┐
│   index.php     │  ← Point d'entrée unique (Front Controller)
│  (Routeur)      │
└────────┬────────┘
         │ lit ?page=dashboard
         ▼
┌─────────────────┐
│  Contrôleur     │  ← Logique métier (ex: DashboardController.php)
│  (Logique)      │
└────────┬────────┘
         │
    ┌────┴────┐
    ▼         ▼
┌────────┐ ┌────────┐
| Modèle | |  Vue   |  ← Modèle = requêtes SQL
| (Données| | (HTML) |     Vue = affichage
└────────┘ └────────┘
```

**Exemple concret :** Quand un utilisateur visite `index.php?page=dashboard` :
1. `index.php` reconnaît `?page=dashboard`
2. Il appelle `DashboardController.php`
3. Le contrôleur demande au `Modèle` (ex: `Sale.php`, `Stock.php`) les données
4. Les modèles interrogent la **base MySQL**
5. Le contrôleur transmet les données à la **Vue** (`dashboard.php`)
6. La Vue génère le HTML que l'utilisateur voit

### 1.3 Flux d'une requête — pas à pas

```
Étape 1 :  Navigateur → https://monsite.com/index.php?page=sales
Étape 2 :  .htaccess réécrit l'URL si nécessaire
Étape 3 :  index.php démarre la session, charge config.php
Étape 4 :  index.php lit $_GET['page'] = 'sales'
Étape 5 :  Vérification : l'utilisateur est-il connecté ?
Étape 6 :  Appel de SaleController.php → index()
Étape 7 :  SaleController demande les ventes à Sale.php (Modèle)
Étape 8 :  Sale.php exécute une requête SQL préparée
Étape 9 :  SaleController passe les résultats à views/pages/sales.php (Vue)
Étape 10 : Le HTML est envoyé au navigateur
```

---

## 2. Arborescence du Projet

```
projet/
├── index.php                 ← Point d'entrée (routeur)
├── .htaccess                 ← Règles Apache (URL rewriting, sécurité)
├── .env                      ← Clés API (IGNORÉ par git)
├── .env.example              ← Modèle du fichier .env
├── .gitignore                ← Fichiers exclus de Git
│
├── config/
│   ├── config.php            ← Configuration générale + helpers
│   └── database.php          ← Connexion MySQL (Singleton PDO)
│
├── controllers/              ← Logique métier (15 fichiers)
│   ├── AuthController.php    ← Connexion, inscription, profil
│   ├── DashboardController.php
│   ├── SaleController.php    ← Ventes
│   ├── StockController.php   ← Stocks
│   ├── FuelController.php    ← Carburants
│   ├── PumpController.php    ← Pompes
│   ├── ClientController.php  ← Clients
│   ├── SupplierController.php← Fournisseurs
│   ├── ReportController.php  ← Rapports
│   ├── ClosingController.php ← Clôture journalière
│   ├── NotificationController.php
│   ├── AdminController.php   ← Admin (utilisateurs, logs)
│   ├── SettingsController.php← Paramètres station
│   ├── ChatbotController.php ← Chatbot connecté
│   └── VisitorChatbotController.php ← Chatbot public
│
├── models/                   ← Requêtes SQL (11 fichiers)
│   ├── User.php, Sale.php, Stock.php, FuelProduct.php…
│   └── Client.php, Supplier.php, Pump.php…
│
├── views/
│   ├── layout/               ← Gabarits communs
│   │   ├── header.php        ← <head>, CSS, début <body>
│   │   ├── sidebar.php       ← Menu latéral
│   │   ├── navbar.php        ← Barre du haut
│   │   ├── footer.php        ← Pied de page + JS
│   │   ├── chatbot_widget.php← Widget chatbot (connecté)
│   │   └── chatbot_visitor.php← Widget chatbot (visiteur)
│   └── pages/                ← Pages spécifiques (25+ fichiers)
│
├── services/
│   ├── AIService.php         ← Service IA (orchestrateur)
│   └── GroqProvider.php      ← Client API Groq
│
├── includes/
│   ├── auth.php              ← Fonctions d'authentification
│   └── helpers.php           ← Fonctions utilitaires
│
├── lang/
│   ├── fr.php                ← Traductions françaises (500+ chaînes)
│   ├── en.php                ← Traductions anglaises
│   └── lang_config.php       ← Gestionnaire de langue
│
├── database/                 ← Scripts SQL
│   ├── schema_complet.sql    ← Schéma complet (17 tables)
│   ├── migration_new_tables.sql
│   └── migration_*.sql       ← Migrations correctives
│
├── assets/
│   ├── css/
│   │   ├── style.css         ← Styles principaux (~3000 lignes)
│   │   ├── login.css         ← Styles login/register
│   │   └── chatbot_widget.css← Styles widget chatbot
│   ├── js/
│   │   ├── app.js            ← JavaScript global
│   │   ├── charts.js         ← Graphiques Chart.js
│   │   ├── chatbot_widget.js ← Widget chatbot connecté
│   │   └── chatbot_visitor.js← Widget chatbot visiteur
│   └── images/               ← Logo, fond, avatars SVG
│
├── cache/                    ← Cache des réponses IA (5 min)
└── assets/uploads/avatars/   ← Avatars téléchargés
```

### 2.1 Pourquoi cette structure ?

Chaque dossier a un rôle précis :

| Dossier | Rôle | Analogue à… |
|---------|------|-------------|
| `controllers/` | Les chefs d'orchestre | Comme un serveur de restaurant |
| `models/` | Les cuisiniers (manipulent les données) | Comme la cuisine |
| `views/` | Les assiettes (présentation) | Comme le plating |
| `services/` | Les services spécialisés (IA) | Comme un pâtissier expert |
| `config/` | Les règles de la maison | Comme le règlement intérieur |
| `lang/` | Les traducteurs | Comme un interprète |
| `assets/` | Le décor et l'ambiance | Comme la déco du restaurant |

### 2.2 Le fichier .htaccess expliqué

Le fichier `.htaccess` est un fichier de configuration pour le serveur Apache :

```apache
RewriteEngine On

# Réécriture d'URL : transforme les URL propres
RewriteRule ^([a-zA-Z0-9_-]+)$ index.php?page=$1 [L,QSA]

# Bloque l'accès direct aux fichiers sensibles
<FilesMatch "\.(sql|log|env)$">
    Require all denied
</FilesMatch>

# Désactive le listage des dossiers
Options -Indexes
```

**Explication ligne par ligne :**

| Ligne | Que fait-elle ? | Pourquoi ? |
|-------|----------------|------------|
| `RewriteEngine On` | Active la réécriture d'URL | Nécessaire pour les URL propres |
| `RewriteRule ^(...)$ index.php?page=$1` | Transforme `/dashboard` → `index.php?page=dashboard` | URLs plus jolies |
| `[L,QSA]` | `L` = dernière règle, `QSA` = conserve les paramètres existants | Évite les conflits |
| `FilesMatch "\.(sql\|log\|env)$"` | Bloque l'accès aux fichiers `.sql`, `.log`, `.env` | SÉCURITÉ : empêche le vol de données |
| `Options -Indexes` | Cache le contenu des dossiers vides | SÉCURITÉ : empêche l'exploration |

---

## 3. Base de Données

### 3.1 Les 17 tables

```
┌──────────────┐       ┌────────────────┐
│    roles     │       │     users      │
│──────────────│       │────────────────│
│ id (PK)      │◄──────│ role_id (FK)   │
│ name         │       │ id (PK)        │
│ description  │       │ name, email    │
└──────────────┘       │ password, etc. │
                       └────────┬───────┘
                                │
        ┌───────────────────────┼───────────────────────┐
        ▼                       ▼                       ▼
┌──────────────┐       ┌────────────────┐       ┌────────────────┐
│    sales     │       │ stock_levels   │       │    clients     │
│──────────────│       │────────────────│       │────────────────│
│ id (PK)      │       │ fuel_id (FK)   │       │ id (PK)        │
│ user_id (FK) │       │ current_qty    │       │ name, phone    │
│ fuel_id (FK) │       │ max_capacity   │       │ credit_limit   │
│ pump_id (FK) │       │ alert_threshold│       │ debt_total     │
│ volume_liters│       └────────┬───────┘       └────────┬───────┘
│ unit_price   │                │                        │
│ total_amount │                │                        │
│ payment_method│               ▼                        ▼
│ client_name  │       ┌────────────────┐       ┌────────────────┐
│ status       │       │stock_movements │       │  client_debts  │
│ sold_at      │       │────────────────│       │────────────────│
└──────────────┘       │ id, fuel_id     │       │ id, client_id  │
                        │ type (in/out)  │       │ amount, due_date
                        │ quantity       │       │ status         │
                        │ created_at     │       └────────────────┘
                        └────────────────┘
```

**Autres tables :** `fuel_products`, `pumps`, `cash_registers`, `cash_operations`, `client_payments`, `suppliers`, `supplier_deliveries`, `logs`, `notifications`, `ai_reports`, `chatbot_conversations`, `daily_closings`, `settings`

### 3.2 Les clés étrangères

Une **clé étrangère** (Foreign Key / FK) est un champ qui référence la clé primaire d'une autre table. Exemple :

```sql
-- Dans la table 'sales', le champ 'fuel_id' fait référence à 'fuel_products.id'
-- Cela garantit qu'on ne peut pas vendre un carburant qui n'existe pas
FOREIGN KEY (fuel_id) REFERENCES fuel_products(id) ON DELETE RESTRICT
```

**Explication des contraintes :**

| Contrainte | Signification | Exemple |
|------------|---------------|---------|
| `ON DELETE RESTRICT` | Empêche la suppression si des enregistrements dépendent | On ne peut pas supprimer un carburant qui a des ventes |
| `ON DELETE CASCADE` | Supprime automatiquement les enregistrements liés | Si on supprime un client, ses dettes sont aussi supprimées |
| `ON UPDATE CASCADE` | Met à jour automatiquement les références | Si l'ID change (rare), les tables liées suivent |

### 3.3 Types de données courants

| Type SQL | Usage | Taille | Exemple |
|----------|-------|--------|---------|
| `INT` | Nombres entiers | 4 octets | `id`, `quantité` |
| `DECIMAL(15,2)` | Nombres décimaux (argent) | 8 octets | `prix: 1.50`, `montant: 1250.00` |
| `VARCHAR(255)` | Texte court | Variable | `nom`, `email` |
| `TEXT` | Texte long | Jusqu'à 64KB | `description`, `notes` |
| `DATETIME` | Date + heure | 8 octets | `2024-01-15 14:30:00` |
| `ENUM('a','b')` | Valeur parmi une liste | 1 octet | `statut: 'actif'/'inactif'` |
| `BOOLEAN` | Vrai/Faux | 1 octet | `is_read`, `is_active` |

### 3.4 Les requêtes SQL préparées

Toutes les requêtes SQL utilisent des **requêtes préparées** pour éviter les injections SQL :

```php
// ❌ MAUVAISE PRATIQUE (vulnérable aux injections SQL)
$sql = "SELECT * FROM users WHERE email = '".$_POST['email']."'";

// ✅ BONNE PRATIQUE (requête préparée)
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
$stmt->execute([':email' => $_POST['email']]);
$user = $stmt->fetch();
```

**Pourquoi ?** Avec une requête préparée, la base de données sait que `:email` est une **donnée**, pas du **code SQL**. Même si un utilisateur malveillant entre `' OR 1=1 --`, cela sera traité comme du texte, pas comme une commande SQL.

---

## 4. Point d'Entrée (index.php)

### 4.1 Code complet commenté

```php
<?php
// index.php — Routeur principal (Front Controller)

// Étape 1 : Définir le chemin racine de l'application
// APP_ROOT est utilisé partout pour inclure des fichiers
define('APP_ROOT', __DIR__);

// Étape 2 : Charger la configuration (constantes, session, helpers)
require_once APP_ROOT . '/config/config.php';

// Étape 3 : Lire la page demandée dans l'URL
// ?page=dashboard → $page = 'dashboard'
// Si aucune page n'est spécifiée, on utilise 'landing'
$page = $_GET['page'] ?? 'landing';

// Étape 4 : Sécurité — Nettoyer le nom de page
// Empêche les attaques du type ?page=../../../etc/passwd
$page = preg_replace('/[^a-zA-Z0-9_-]/', '', $page);

// Étape 5 : Liste des pages qui nécessitent une connexion
$pagesProtegees = [
    'dashboard', 'sales', 'sales_new', 'stock', 'fuels',
    'pumps', 'clients', 'clients_form', 'clients_view',
    'suppliers', 'suppliers_form', 'suppliers_view',
    'suppliers_deliveries', 'reports', 'closing',
    'notifications', 'chatbot', 'admin', 'admin_logs',
    'admin_users', 'admin_user_form', 'settings', 'profile',
    'admin_verify'
];

// Étape 6 : Vérifier si l'utilisateur doit être connecté
if (in_array($page, $pagesProtegees)) {
    requireAuth(); // Redirige vers login si non connecté
}

// Étape 7 : Router vers le bon contrôleur
switch (true) {
    // Pages spéciales (sans connexion)
    case $page === 'landing':
        require_once APP_ROOT . '/views/pages/landing.php';
        break;
    case $page === 'login':
        (new AuthController())->login();
        break;
    case $page === 'register':
        (new AuthController())->register();
        break;
    case $page === 'logout':
        (new AuthController())->logout();
        break;
    case $page === 'visitor_chatbot':
        (new VisitorChatbotController())->handle();
        break;

    // Pages protégées (avec connexion)
    case $page === 'dashboard':
        (new DashboardController())->index();
        break;
    case $page === 'sales':
        (new SaleController())->index();
        break;
    // … etc pour chaque page

    // Page non trouvée → redirection vers le dashboard
    default:
        redirect('index.php?page=dashboard');
}
```

### 4.2 Le Switch True — une astuce PHP

```php
switch (true) {
    case $page === 'dashboard':
        // …
}
```

Le `switch (true)` permet d'utiliser des **conditions complexes** dans chaque `case`. Normalement, `switch ($variable)` compare `$variable` à chaque `case`. Avec `switch (true)`, chaque `case` est une **expression booléenne**.

**Fonctionnement :** Dès qu'un `case` est `true`, PHP exécute le code correspondant. C'est équivalent à :

```php
if ($page === 'dashboard') { … }
elseif ($page === 'sales') { … }
// etc.
```

### 4.3 L'autoloader expliqué

```php
// Dans config.php
spl_autoload_register(function ($class) {
    // Cherche le fichier de la classe dans controllers/ ou models/
    $paths = [
        APP_ROOT . '/controllers/' . $class . '.php',
        APP_ROOT . '/models/' . $class . '.php',
        APP_ROOT . '/services/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});
```

**Quand PHP rencontre** `new DashboardController()`, il :
1. Cherche la classe `DashboardController`
2. Ne la trouve pas (elle n'est pas encore chargée)
3. Appelle `spl_autoload_register` (le chargeur automatique)
4. Cherche dans `controllers/DashboardController.php`
5. Le trouve et l'inclut
6. PHP peut enfin instancier la classe

**Avantage :** Plus besoin d'écrire manuellement `require_once 'controllers/DashboardController.php'`. L'autoloader le fait automatiquement.

---

## 5. Configuration (config/)

### 5.1 config.php — Le cerveau de l'application

Ce fichier est inclus **au tout début** de `index.php`. Il fait plusieurs choses essentielles :

```php
// 1. Constantes de l'application
define('APP_NAME', 'FuelMind AI');
define('APP_VERSION', '2.1');
define('APP_URL', 'http://localhost/projet');

// 2. Configuration de session (sécurité)
ini_set('session.gc_maxlifetime', 3600);       // Session expire après 1h
ini_set('session.cookie_httponly', 1);          // Cookie inaccessible au JS
ini_set('session.cookie_samesite', 'Strict');   // Protège contre CSRF
ini_set('session.use_strict_mode', 1);          // Empêche le vol de session

// 3. Configuration IA
define('GROQ_API_KEY', '…');                    // Clé API Groq
define('GROQ_MODEL', 'llama-3.3-70b-versatile');// Modèle IA
define('GROQ_MAX_TOKENS', 1024);                // Longueur max réponse
define('AI_CACHE_TTL', 300);                    // Cache : 5 minutes

// 4. Configuration uploads
define('MAX_AVATAR_SIZE', 2 * 1024 * 1024);     // 2 Mo max
define('ALLOWED_AVATAR_TYPES', ['jpg','png','gif','webp']);

// 5. Fuseau horaire
date_default_timezone_set('Africa/Casablanca');
```

### 5.2 Les sessions expliquées

Une **session** est un mécanisme pour garder des données entre les pages. Sans session, à chaque page, l'utilisateur devrait se reconnecter.

```php
// Démarrer la session
session_start();

// Stocker des données dans la session
$_SESSION['user_id'] = 42;
$_SESSION['user_role'] = 'manager';

// Lire les données sur une autre page
$userId = $_SESSION['user_id'] ?? null; // null si pas connecté

// Détruire la session (déconnexion)
session_destroy();
```

**Sécurité des sessions :**

| Option | Rôle |
|--------|------|
| `httponly` | Empêche JavaScript de lire le cookie de session |
| `samesite=Strict` | Empêche l'envoi du cookie depuis un autre site |
| `use_strict_mode` | Rejette les IDs de session non initiés par le serveur |
| `gc_maxlifetime=3600` | La session expire après 1h d'inactivité |

### 5.3 Les helpers (fonctions globales)

**`e($string)` — Protection XSS :**

```php
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// Usage :
echo e($userInput);  // Transforme <script> en &lt;script&gt;
```

**`redirect($url)` — Redirection :**

```php
function redirect($url) {
    header('Location: ' . $url);
    exit;
}
```

**`isLoggedIn()` — Vérification de connexion :**

```php
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
```

**`hasRole($role)` — Vérification de rôle :**

```php
function hasRole($role) {
    $roles = ['admin' => 1, 'manager' => 2, 'cashier' => 3, 'employee' => 4];
    return ($_SESSION['user_role_id'] ?? 99) <= $roles[$role];
    // admin (1) peut tout faire, manager (2) peut moins, etc.
}
```

**`formatMoney($amount)` — Formatage monétaire :**

```php
function formatMoney($amount) {
    return number_format($amount, 0, ',', ' ') . ' Ar';
    // 1500 → "1 500 Ar"
}
```

### 5.4 database.php — La connexion PDO

```php
class Database {
    private static $instance = null;  // Singleton
    private $pdo;

    private function __construct() {
        // Connexion à MySQL
        $this->pdo = new PDO(
            'mysql:host=localhost;dbname=fuelmind_db;charset=utf8mb4',
            'root',         // Utilisateur MySQL
            '',             // Mot de passe (vide en local)
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                // En cas d'erreur, lance une exception
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // Les résultats sont des tableaux associatifs
                // ['id' => 1, 'name' => 'Jean']
            ]
        );
    }

    // Singleton : une seule connexion pour toute l'application
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Récupérer la connexion PDO
    public function getConnection() {
        return $this->pdo;
    }
}

// Usage dans tout le projet :
$pdo = Database::getInstance()->getConnection();
```

**Le pattern Singleton** garantit qu'une seule connexion à la base de données est créée, même si `Database::getInstance()` est appelé 100 fois.

---

## 6. Sécurité

### 6.1 Vue d'ensemble des mesures de sécurité

| Mesure | Où ? | Description |
|--------|------|-------------|
| **bcrypt (cost 12)** | `AuthController` | Hachage des mots de passe |
| **CSRF tokens** | Tous les formulaires | Empêche les attaques cross-site |
| **Requêtes préparées** | Tous les modèles | Empêche les injections SQL |
| **XSS escaping** | `e()` dans config.php | Neutralise les scripts malveillants |
| **Rate limiting** | `AuthController::login()` | Bloque après 5 tentatives |
| **Session sécurisée** | `config.php` | httponly, samesite, timeout |
| **.htaccess** | Racine | Bloque l'accès aux fichiers sensibles |
| **.env** | Racine (gitignoré) | Stocke les secrets hors du code |

### 6.2 bcrypt — Le hachage des mots de passe

```php
// Inscription : hacher le mot de passe
$hash = password_hash($_POST['password'], PASSWORD_BCRYPT, ['cost' => 12]);

// Connexion : vérifier le mot de passe
if (password_verify($_POST['password'], $hash)) {
    // Mot de passe correct
}

// Le résultat de password_hash ressemble à :
// $2y$12$8K1mL2X.S0R0eP1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x
//   ││  │└─────────────────────── hash (60 caractères) ──────────────────────┘
//   ││  └── coût (12 = ~250ms pour calculer)
//   │└── version (y = bcrypt)
//   └── début
```

**Pourquoi bcrypt ?** Il est **lent** volontairement (250ms pour cost 12). Un attaquant mettrait des années pour essayer tous les mots de passe possibles.

### 6.3 CSRF — Protection contre les attaques cross-site

```php
// Générer un token CSRF
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// Dans le formulaire HTML
<input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

// Vérifier à la soumission
if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('Token CSRF invalide');
}
```

**Principe :** Chaque formulaire contient un token unique que seul le site peut générer. Un site malveillant ne peut pas deviner ce token.

### 6.4 Rate Limiting — Limitation des tentatives

```php
// Dans AuthController::login()
$ip = $_SERVER['REMOTE_ADDR'];
$attempts = $_SESSION['login_attempts'][$ip] ?? 0;

if ($attempts >= 5) {
    $blockTime = $_SESSION['login_block_time'][$ip] ?? 0;
    if (time() - $blockTime < 900) { // 15 minutes
        return "Trop de tentatives. Réessayez dans 15 min.";
    }
    // Réinitialiser après 15 min
    unset($_SESSION['login_attempts'][$ip]);
}
```

### 6.5 XSS — Cross-Site Scripting

```php
// ❌ MAUVAIS : si $name = "<script>alert('hack')</script>"
echo "Bonjour $name !";
// → Le script s'exécute dans le navigateur

// ✅ BON : utiliser e() qui appelle htmlspecialchars()
echo "Bonjour " . e($name) . " !";
// → <script> devient &lt;script&gt; (affiché, pas exécuté)
```

---

## 7. Couche Modèle (models/)

### 7.1 Qu'est-ce qu'un modèle ?

Un **modèle** est une classe PHP qui contient toutes les requêtes SQL liées à une entité. Chaque table a son modèle correspondant.

```
Table SQL          Modèle PHP
─────────         ──────────
users      →      User.php
sales      →      Sale.php
fuels      →      FuelProduct.php
pumps      →      Pump.php
clients    →      Client.php
```

### 7.2 Exemple : User.php commenté

```php
<?php
class User {
    // Récupère un utilisateur par son email
    public static function findByEmail($email) {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            "SELECT * FROM users WHERE email = :email LIMIT 1"
        );
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
        // Retourne un tableau associatif ou false si non trouvé
    }

    // Vérifie le mot de passe
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
        // true si le mot de passe correspond au hash
    }

    // Met à jour la dernière connexion
    public static function updateLastLogin($userId) {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            "UPDATE users SET last_login = NOW() WHERE id = :id"
        );
        return $stmt->execute([':id' => $userId]);
    }

    // Récupère tous les utilisateurs
    public static function getAll() {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->query(
            "SELECT u.*, r.name as role_name
             FROM users u
             JOIN roles r ON u.role_id = r.id
             ORDER BY u.created_at DESC"
        );
        return $stmt->fetchAll();
        // Retourne un tableau de tous les utilisateurs
    }
}
```

**Note :** Les méthodes sont `static`. Cela signifie qu'on les appelle sans instancier la classe :

```php
$user = User::findByEmail('test@example.com');
// Pas besoin de new User()
```

### 7.3 Exemple : Sale.php — le plus gros modèle (436 lignes)

```php
class Sale {

    // Créer une vente (avec transaction)
    public static function create($data) {
        $pdo = Database::getInstance()->getConnection();

        try {
            // DÉBUT DE LA TRANSACTION
            $pdo->beginTransaction();

            // Étape 1 : Vérifier le stock disponible
            // FOR UPDATE = verrouiller la ligne pour éviter les conflits
            $stmt = $pdo->prepare(
                "SELECT current_qty FROM stock_levels
                 WHERE fuel_id = :fuel_id FOR UPDATE"
            );
            $stmt->execute([':fuel_id' => $data['fuel_id']]);
            $stock = $stmt->fetch();

            if ($stock['current_qty'] < $data['volume']) {
                throw new Exception('Stock insuffisant');
            }

            // Étape 2 : Insérer la vente
            $stmt = $pdo->prepare(
                "INSERT INTO sales (user_id, fuel_id, pump_id,
                 volume_liters, unit_price, total_amount,
                 payment_method, client_name, notes)
                 VALUES (:user_id, :fuel_id, :pump_id,
                 :volume, :price, :total,
                 :payment, :client, :notes)"
            );
            $stmt->execute($data);
            $saleId = $pdo->lastInsertId();

            // Étape 3 : Mettre à jour le stock
            $stmt = $pdo->prepare(
                "UPDATE stock_levels
                 SET current_qty = current_qty - :volume
                 WHERE fuel_id = :fuel_id"
            );
            $stmt->execute([
                ':volume' => $data['volume'],
                ':fuel_id' => $data['fuel_id']
            ]);

            // Étape 4 : Enregistrer le mouvement de stock
            $stmt = $pdo->prepare(
                "INSERT INTO stock_movements
                 (fuel_id, type, quantity, reference, user_id)
                 VALUES (:fuel_id, 'out', :quantity, :ref, :user_id)"
            );
            $stmt->execute([
                ':fuel_id' => $data['fuel_id'],
                ':quantity' => $data['volume'],
                ':ref' => 'Vente #' . $saleId,
                ':user_id' => $data['user_id']
            ]);

            // TOUT EST OK → Valider la transaction
            $pdo->commit();
            return $saleId;

        } catch (Exception $e) {
            // UNE ERREUR → Annuler toutes les modifications
            $pdo->rollBack();
            throw $e;
        }
    }
}
```

**Pourquoi les transactions ?** Si une étape échoue (ex: l'insertion du mouvement de stock plante), la vente serait enregistrée mais le stock ne serait pas mis à jour. La transaction garantit que **tout réussit ou rien n'est enregistré**.

### 7.4 Les autres modèles en bref

| Modèle | Tables gérées | Opérations principales |
|--------|---------------|----------------------|
| `FuelProduct.php` | `fuel_products` | CRUD carburants, gestion des prix, activation/désactivation |
| `Pump.php` | `pumps` | CRUD pompes, changement de statut (service/maintenance/inactive) |
| `Stock.php` | `stock_levels`, `stock_movements` | Niveaux de stock, mouvements (entrée/sortie/ajustement), alertes |
| `Client.php` | `clients`, `client_debts`, `client_payments` | CRUD clients, gestion des dettes et paiements |
| `Supplier.php` | `suppliers`, `supplier_deliveries` | CRUD fournisseurs, enregistrement des livraisons |
| `Notification.php` | `notifications` | CRUD notifications, alertes stock bas |
| `Closing.php` | `daily_closings` | Clôture journalière, réouverture |
| `Log.php` | `logs` | Journal d'activité |
| `Chatbot.php` | `chatbot_conversations` | Interface entre le chatbot et la base de données |

---

## 8. Couche Contrôleur (controllers/)

### 8.1 Le pattern d'un contrôleur

Chaque contrôleur suit le même modèle :

```php
<?php
class ExempleController {

    // Action : liste
    public function index() {
        // 1. Récupérer les données du modèle
        $items = ExempleModel::getAll();

        // 2. Inclure les vues (layout + page)
        require_once APP_ROOT . '/views/layout/header.php';
        require_once APP_ROOT . '/views/layout/sidebar.php';
        echo '<div class="main-content">';
        require_once APP_ROOT . '/views/layout/navbar.php';

        // 3. Passer les données à la vue
        require_once APP_ROOT . '/views/pages/exemple.php';

        require_once APP_ROOT . '/views/layout/footer.php';
        echo '</div>';
    }

    // Action : création
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Traiter le formulaire soumis
            ExempleModel::create($_POST);
            redirect('index.php?page=exemple');
        }
        // Afficher le formulaire
        // … (inclure les vues)
    }
}
```

### 8.2 AuthController — Authentification

**Fonctionnalités :**
- `login()` : Formulaire de connexion + vérification + rate limiting
- `register()` : Inscription en 2 étapes (vérification admin → formulaire)
- `logout()` : Déconnexion + destruction de session
- `profile()` : Modification du profil, changement mot de passe, avatar

**La méthode login() expliquée :**

```php
public function login() {
    // Si déjà connecté, rediriger vers le dashboard
    if (isLoggedIn()) {
        redirect('index.php?page=dashboard');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Vérifier le token CSRF
        if (!isset($_POST['csrf_token']) ||
            $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die('Token CSRF invalide');
        }

        // Vérifier le rate limiting
        $ip = $_SERVER['REMOTE_ADDR'];
        $attempts = $_SESSION['login_attempts'][$ip] ?? 0;

        if ($attempts >= 5) {
            $error = 'Trop de tentatives. Réessayez dans 15 minutes.';
            // Afficher le formulaire avec erreur
            require_once APP_ROOT . '/views/pages/login.php';
            return;
        }

        // Chercher l'utilisateur
        $user = User::findByEmail($_POST['email']);

        if ($user && password_verify($_POST['password'], $user['password'])) {
            // Connexion réussie
            $_SESSION['user_id'] = $user['id'];
            // ... autres données de session
            unset($_SESSION['login_attempts'][$ip]);
            redirect('index.php?page=dashboard');
        } else {
            // Échec
            $_SESSION['login_attempts'][$ip] = $attempts + 1;
            $error = 'Email ou mot de passe incorrect';
        }
    }

    // Afficher le formulaire de connexion
    require_once APP_ROOT . '/views/pages/login.php';
}
```

### 8.3 SaleController — Ventes

**Le processus de vente en 3 étapes :**

```
Étape 1 : Choisir le carburant
          ↓
Étape 2 : Choisir la pompe + saisir le volume
          ↓ (prix automatique, total calculé)
Étape 3 : Moyen de paiement + client + notes
          ↓
Validation → Sale::create() → Transaction SQL
          ↓
Retour à la liste des ventes
```

**Code clé — `newSale()` :**

```php
public function newSale() {
    // Afficher le formulaire de vente

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Valider les données
        $errors = [];

        if (empty($_POST['fuel_id'])) $errors[] = 'Carburant requis';
        if (empty($_POST['volume'])) $errors[] = 'Volume requis';
        if ($_POST['volume'] <= 0) $errors[] = 'Volume invalide';

        if (empty($errors)) {
            try {
                $saleId = Sale::create([
                    'user_id' => $_SESSION['user_id'],
                    'fuel_id' => $_POST['fuel_id'],
                    'pump_id' => $_POST['pump_id'],
                    'volume_liters' => $_POST['volume'],
                    'unit_price' => $_POST['unit_price'],
                    'total_amount' => $_POST['total'],
                    'payment_method' => $_POST['payment_method'],
                    'client_name' => $_POST['client_name'] ?? null,
                    'notes' => $_POST['notes'] ?? null,
                ]);

                $_SESSION['flash_success'] = 'Vente enregistrée !';
                redirect('index.php?page=sales');

            } catch (Exception $e) {
                $errors[] = $e->getMessage();
            }
        }
    }

    // Afficher la vue avec les données
    $fuels = FuelProduct::getAllActive();
    $pumps = Pump::getAllActive();
    // …
    require_once APP_ROOT . '/views/pages/sales_new.php';
}
```

### 8.4 DashboardController — Tableau de bord

Ce contrôleur charge les **indicateurs clés** (KPIs) :

```php
public function index() {
    // Statistiques du jour
    $todayStats = Sale::getTodayStats();
    // ['sales_count' => 38, 'total_revenue' => 2450000,
    //  'total_volume' => 1500]

    // Comparaison avec la veille
    $yesterdayRevenue = Sale::getDailyRevenue(
        date('Y-m-d', strtotime('-1 day'))
    );

    // Chiffre d'affaires du mois
    $monthlyRevenue = Sale::getDailyRevenue(
        date('Y-m-01'), // Premier jour du mois
        date('Y-m-d')    // Aujourd'hui
    );

    // Alertes stock bas
    $lowStockAlerts = Stock::getLowStockAlerts();

    // Pompes actives
    $activePumps = Pump::countActive();

    // Données pour les graphiques (7 jours)
    $chartData = Sale::getDailyRevenue('-7 days', 'today');

    // Données pour le graphique circulaire (par carburant)
    $fuelRevenue = Sale::getRevenueByFuel();

    // Niveaux de stock pour tous les carburants
    $stockLevels = Stock::getAllLevels();

    // Ventes récentes (5 dernières)
    $recentSales = Sale::getAll(['limit' => 5]);

    // Transmission aux vues
    require_once APP_ROOT . '/views/layout/header.php';
    require_once APP_ROOT . '/views/layout/sidebar.php';
    echo '<div class="main-content">';
    require_once APP_ROOT . '/views/layout/navbar.php';
    require_once APP_ROOT . '/views/pages/dashboard.php';
    require_once APP_ROOT . '/views/layout/footer.php';
    echo '</div>';
}
```

### 8.5 Les autres contrôleurs

| Contrôleur | Routes | Rôle |
|------------|--------|------|
| `FuelController` | `?page=fuels` | Gérer les carburants (CRUD + prix) |
| `PumpController` | `?page=pumps` | Gérer les pompes (CRUD + statut) |
| `StockController` | `?page=stock` | Stocks et mouvements |
| `ClientController` | `?page=clients` | Clients, dettes, paiements |
| `SupplierController` | `?page=suppliers` | Fournisseurs, livraisons |
| `ReportController` | `?page=reports` | Rapports, graphiques, analyse IA |
| `ClosingController` | `?page=closing` | Clôture journalière |
| `NotificationController` | `?page=notifications` | Centre de notifications |
| `AdminController` | `?page=admin` | Gestion des utilisateurs, logs |
| `SettingsController` | `?page=settings` | Configuration station |
| `ChatbotController` | `?page=chatbot` | Chatbot IA (connecté) |
| `VisitorChatbotController` | `?page=visitor_chatbot` | Chatbot IA (public) |

---

## 9. Couche Vue (views/)

### 9.1 Layout — Le squelette des pages

Chaque page protégée utilise le même squelette :

```php
// 1. HEADER : <head>, CSS, début du <body>
require_once APP_ROOT . '/views/layout/header.php';

// 2. SIDEBAR : menu latéral gauche
require_once APP_ROOT . '/views/layout/sidebar.php';

// 3. Ouverture du contenu principal
echo '<div class="main-content">';

// 4. NAVBAR : barre de navigation supérieure
require_once APP_ROOT . '/views/layout/navbar.php';

// 5. PAGE : le contenu spécifique
require_once APP_ROOT . '/views/pages/ma_page.php';

// 6. FOOTER : fermeture des balises + JS
require_once APP_ROOT . '/views/layout/footer.php';

// 7. Fermeture du contenu principal
echo '</div>';
```

### 9.2 header.php — Le <head>

```php
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?? 'fr' ?>" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Dashboard') ?> — FuelMind AI</title>

    <!-- CSS principal -->
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css?v=2.1">

    <!-- Font Awesome 6 (icônes) -->
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Google Fonts (Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Chart.js (graphiques) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="app-layout">
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
```

**Explication de `data-theme` :** L'attribut `data-theme="dark"` sur `<html>` permet au CSS de basculer entre le thème sombre et clair via `[data-theme="light"]`.

### 9.3 sidebar.php — Le menu latéral

Le sidebar est un `<aside>` avec :
- Le **logo** de l'application
- Un **bouton toggle** pour passer en mode compact
- La **navigation** avec des sections regroupées
- Les **badges** de notifications non lues
- Le **pied de sidebar** avec profil et déconnexion

**Comment la page active est détectée :**

```php
// Au début de sidebar.php
$currentPage = $_GET['page'] ?? 'dashboard';

// Pour chaque lien, on vérifie si c'est la page active
<a href="?page=sales"
   class="nav-item <?= $currentPage === 'sales' ? 'active' : '' ?>">
```

**Le compteur de notifications :**

```php
<?php
// Compter les notifications non lues
$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM notifications
     WHERE (user_id = :uid OR user_id IS NULL) AND is_read = 0"
);
$stmt->execute([':uid' => $_SESSION['user_id'] ?? 0]);
$unreadNotifs = (int)$stmt->fetchColumn();
?>

<!-- Afficher le badge si > 0 -->
<?php if ($unreadNotifs > 0): ?>
  <span class="nav-badge"><?= $unreadNotifs ?></span>
<?php endif; ?>
```

### 9.4 navbar.php — La barre supérieure

```php
<header class="navbar">
    <!-- Bouton hamburger (mobile) -->
    <button class="navbar-btn" id="sidebarToggle">
        <i class="fa fa-bars"></i>
    </button>

    <div class="navbar-right">
        <!-- Sélecteur de langue (FR/EN) -->
        <div class="lang-switcher">

            <!-- Drapeau français -->
            <a href="?page=<?= $_GET['page'] ?>&lang=fr"
               class="lang-option <?= $lang==='fr' ? 'active' : '' ?>">
                <svg class="lang-flag">…</svg>
            </a>

            <!-- Drapeau anglais -->
            <a href="?page=<?= $_GET['page'] ?>&lang=en"
               class="lang-option <?= $lang==='en' ? 'active' : '' ?>">
                <svg class="lang-flag">…</svg>
            </a>

            <div class="lang-slider"></div>
        </div>

        <!-- Bouton thème (sombre/clair) -->
        <button class="navbar-btn" id="themeToggle">
            <i class="fa-solid fa-moon" id="themeIcon"></i>
        </button>

        <!-- Notifications -->
        <a href="?page=notifications">
            <button class="navbar-btn">
                <i class="fa fa-bell"></i>
                <?php if ($unreadNotifs > 0): ?>
                  <span class="badge"><?= $unreadNotifs ?></span>
                <?php endif; ?>
            </button>
        </a>

        <!-- Profil utilisateur -->
        <a href="?page=profile">
            <div class="navbar-user">
                <div class="user-avatar">
                    <?= $initials // Première lettre du prénom ?>
                </div>
                <div class="user-info">
                    <strong><?= e($_SESSION['user_name']) ?></strong>
                    <span><?= e($_SESSION['user_label']) ?></span>
                </div>
            </div>
        </a>
    </div>
</header>

<!-- Le main commence ici -->
<main class="page-content">
```

### 9.5 footer.php — Le pied de page

```php
<!-- CSS du widget chatbot -->
<link rel="stylesheet" href="assets/css/chatbot_widget.css">

<!-- Le widget chatbot lui-même -->
<?php require_once 'views/layout/chatbot_widget.php'; ?>

<!-- JavaScript global -->
<script src="assets/js/app.js"></script>
<script src="assets/js/chatbot_widget.js"></script>

<script>
// Gestionnaire de thème (sombre/clair)
(function() {
    const KEY = 'fuelmind_theme';
    const html = document.documentElement;
    const btn  = document.getElementById('themeToggle');
    const icon = document.getElementById('themeIcon');

    function setTheme(theme) {
        html.setAttribute('data-theme', theme);
        localStorage.setItem(KEY, theme);
        if (icon) {
            icon.className = theme === 'light'
                ? 'fa-solid fa-sun'
                : 'fa-solid fa-moon';
        }
    }

    // Restaurer le thème sauvegardé
    const saved = localStorage.getItem(KEY) || 'dark';
    setTheme(saved);

    // Basculer au clic
    if (btn) {
        btn.addEventListener('click', function() {
            const current = html.getAttribute('data-theme') || 'dark';
            setTheme(current === 'dark' ? 'light' : 'dark');
        });
    }
})();
</script>

<!-- Modal de confirmation personnalisé -->
<div class="modal-overlay" id="confirm-modal" style="display:none;">
    <!-- ... contenu du modal ... -->
</div>

</main>  <!-- Fin de page-content -->
</div>   <!-- Fin de main-content -->
</body>
</html>
```

**Le localStorage :** Permet de sauvegarder le thème choisi. Même après avoir fermé et rouvert le navigateur, le thème reste celui choisi.

### 9.6 Les pages — Exemple avec dashboard.php

Les pages sont des fichiers PHP qui reçoivent des **variables** des contrôleurs et affichent du HTML :

```php
<!-- dashboard.php -->
<div class="page-content">
    <!-- En-tête de page -->
    <div class="page-header">
        <h1><i class="fa-solid fa-gauge-high"></i> Dashboard</h1>
    </div>

    <!-- Grille de statistiques (4 cartes) -->
    <div class="stats-grid">
        <!-- Carte : Ventes du jour -->
        <div class="stat-card">
            <div class="stat-body">
                <div class="stat-label">Ventes aujourd'hui</div>
                <div class="stat-value">
                    <?= $todayStats['sales_count'] ?? 0 ?>
                </div>
                <!-- Comparaison avec la veille -->
                <div class="stat-sub">
                    <?php $change = $todayRevenue - $yesterdayRevenue; ?>
                    <?php if ($change >= 0): ?>
                        <span class="text-success">▲ +<?= $change ?></span>
                    <?php else: ?>
                        <span class="text-danger">▼ <?= $change ?></span>
                    <?php endif; ?>
                    vs hier
                </div>
            </div>
        </div>
        <!-- ... autres cartes ... -->
    </div>

    <!-- Graphiques (Chart.js) -->
    <div class="grid-2">
        <div class="card">
            <div class="card-header">
                <h3>Revenus (7 jours)</h3>
            </div>
            <div class="card-body">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h3>Par carburant</h3>
            </div>
            <div class="card-body">
                <canvas id="fuelChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Données passées au JavaScript sous forme de variable globale -->
<script>
window.FuelMind = {
    revenueChart: <?= json_encode($chartData) ?>,
    fuelBreakdown: <?= json_encode($fuelRevenue) ?>,
    stockLevels: <?= json_encode($stockLevels) ?>
};
</script>
```

---

## 10. Services (services/)

### 10.1 AIService.php — L'orchestrateur IA

C'est le **cerveau** du système d'intelligence artificielle. Il coordonne tout :

```php
class AIService {
    private $groq;      // Client API Groq
    private $chatbot;   // Interface base de données du chatbot

    // Méthode principale : répondre à une question utilisateur
    public function ask($userId, $question, $pageContext = '') {

        // Étape 1 : Vérifier le cache (5 min)
        $cacheKey = md5($question . $pageContext);
        $cached = $this->getCache($cacheKey);
        if ($cached) return $cached;

        // Étape 2 : Construire le contexte de la station
        $context = $this->buildContext($userId);

        // Étape 3 : Construire le prompt système
        // (instructions données à l'IA sur son rôle)
        $systemPrompt = $this->buildSystemPrompt($userId, $pageContext);

        // Étape 4 : Appeler l'API Groq
        try {
            $response = $this->groq->chat([
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $question]
            ], $context);

            // Mettre en cache
            $this->setCache($cacheKey, $response);

            return $response;

        } catch (Exception $e) {
            // Étape 5 : Si Groq échoue, utiliser le fallback local
            return $this->fallbackResponse($question, $context);
        }
    }
}
```

#### 10.1.1 Le prompt système dynamique

L'IA reçoit un **prompt système** qui lui dit exactement qui elle est et ce qu'elle sait. Le plus intéressant : il est **généré dynamiquement** avec les vraies données de la station !

```php
private function buildSystemPrompt($userId, $pageContext) {
    $stats = $this->chatbot->getQuickStats();
    // $stats = [
    //     'todaySales' => 38,
    //     'todayRevenue' => '2 450 000 Ar',
    //     'activePumps' => 7,
    //     'totalProducts' => 4,
    //     'lowStockItems' => 1,
    //     'totalClients' => 120,
    //     'totalSuppliers' => 8,
    //     'monthlyRevenue' => '45 000 000 Ar'
    // ];

    $prompt = "Tu es FuelMind AI, l'assistant IA spécialisé…\n\n";
    $prompt .= "DATE : " . date('d/m/Y H:i') . "\n";
    $prompt .= "PAGE ACTUELLE : $pageContext\n\n";
    $prompt .= "=== DONNÉES DE LA STATION ===\n";
    $prompt .= "• Ventes aujourd'hui : {$stats['todaySales']}\n";
    $prompt .= "• Revenu aujourd'hui : {$stats['todayRevenue']}\n";
    $prompt .= "• Revenu du mois : {$stats['monthlyRevenue']}\n";
    $prompt .= "• Pompes actives : {$stats['activePumps']}/4\n";
    $prompt .= "• Carburants : {$stats['totalProducts']}\n";
    $prompt .= "• Stock bas : {$stats['lowStockItems']}\n";
    $prompt .= "• Clients : {$stats['totalClients']}\n";
    $prompt .= "• Fournisseurs : {$stats['totalSuppliers']}\n";

    // Si l'utilisateur est sur la page dashboard, ajouter
    // des instructions contextuelles
    if ($pageContext === 'dashboard') {
        $prompt .= "\nL'utilisateur regarde son tableau de bord. "
                 . "Propose des analyses des KPIs.";
    }

    return $prompt;
}
```

#### 10.1.2 Le fallback intelligent

Si l'API Groq est indisponible (pas de connexion, clé invalide…), le système utilise un **fallback local** qui analyse les mots-clés de la question :

```php
private function fallbackResponse($question, $context) {
    $question = mb_strtolower($question);

    // Dictionnaire de réponses basées sur des mots-clés
    if (str_contains($question, 'vente') || str_contains($question, 'vendu')) {
        return "Aujourd'hui, vous avez réalisé {$context['todaySales']} ventes "
             . "pour un total de {$context['todayRevenue']}.";
    }

    if (str_contains($question, 'stock') || str_contains($question, 'carburant')) {
        $lowStock = [];
        foreach ($context['stockLevels'] as $fuel) {
            if ($fuel['current_qty'] < $fuel['alert_threshold']) {
                $lowStock[] = $fuel['name'] . " : " . $fuel['current_qty'] . "L";
            }
        }
        if ($lowStock) {
            return "⚠️ Alertes stock bas : " . implode(', ', $lowStock);
        }
        return "Tous les stocks sont à un niveau correct.";
    }

    // Réponse par défaut
    return "Je suis désolé, je n'ai pas compris votre question. "
         . "Vous pouvez me demander :\n"
         . "• Les ventes du jour\n"
         . "• L'état des stocks\n"
         . "• Le nombre de clients\n"
         . "• Les pompes actives";
}
```

### 10.2 GroqProvider.php — Le client API

```php
class GroqProvider {
    private $apiKey;
    private $apiUrl = 'https://api.groq.com/openai/v1/chat/completions';

    public function __construct() {
        $this->apiKey = GROQ_API_KEY;
    }

    public function chat($messages, $context = []) {
        $data = [
            'model' => GROQ_MODEL,       // llama-3.3-70b-versatile
            'messages' => $messages,
            'max_tokens' => GROQ_MAX_TOKENS,  // 1024
            'temperature' => 0.7,         // Créativité (0 = strict, 1 = créatif)
        ];

        $ch = curl_init($this->apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->apiKey,
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_TIMEOUT => 30,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Gestion des erreurs
        if ($httpCode === 401) {
            throw new Exception('Clé API invalide');
        }
        if ($httpCode === 429) {
            throw new Exception('Trop de requêtes (rate limit)');
        }
        if ($httpCode !== 200) {
            throw new Exception('Erreur API : ' . $httpCode);
        }

        $result = json_decode($response, true);
        return $result['choices'][0]['message']['content'];
    }
}
```

**cURL** est une bibliothèque qui permet de faire des requêtes HTTP depuis PHP. Ici, on appelle l'API de Groq (un service d'IA) comme on appellerait une URL dans le navigateur, mais en PHP.

---

## 11. JavaScript (assets/js/)

### 11.1 app.js — Le JavaScript global

```javascript
document.addEventListener('DOMContentLoaded', function () {

    // ─── SIDEBAR : mode compact/étendu ───
    const sidebar = document.getElementById('sidebar');
    const compactBtn = document.getElementById('sidebarCompactBtn');

    // Restaurer l'état sauvegardé
    function restoreSidebarState() {
        var saved = localStorage.getItem('fuelmind_sidebar_compact');
        if (saved === 'true') {
            sidebar.classList.add('compact');
            document.body.classList.add('sidebar-compact');
        }
    }
    restoreSidebarState();

    // Basculer entre mode compact et étendu
    function toggleCompact() {
        sidebar.classList.toggle('compact');
        var isCompact = sidebar.classList.contains('compact');
        localStorage.setItem('fuelmind_sidebar_compact', isCompact);
        document.body.classList.toggle('sidebar-compact', isCompact);
    }

    if (compactBtn) {
        compactBtn.addEventListener('click', toggleCompact);
    }

    // ─── MOBILE : menu hamburger ───
    const sidebarToggle = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');    // Ouvre/ferme le sidebar
            backdrop.classList.toggle('show');   // Affiche le fond sombre
        });
    }

    // Fermer le sidebar en cliquant sur le fond
    backdrop.addEventListener('click', function () {
        sidebar.classList.remove('open');
        backdrop.classList.remove('show');
    });

    // Touche Echap pour fermer le sidebar
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            sidebar.classList.remove('open');
            backdrop.classList.remove('show');
        }
    });

    // ─── ALERTES AUTO-FERMETURE ───
    document.querySelectorAll('.alert').forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(function () { alert.remove(); }, 500);
        }, 4000);
    });
});
```

**Explication du localStorage :**
```javascript
// Sauvegarder
localStorage.setItem('fuelmind_sidebar_compact', true);

// Lire
var saved = localStorage.getItem('fuelmind_sidebar_compact');
// → 'true' ou null

// Supprimer
localStorage.removeItem('fuelmind_sidebar_compact');
```

**Le localStorage** est comme un petit stockage clé-valeur dans le navigateur. Les données persistent même après fermeture du navigateur. C'est parfait pour sauvegarder les préférences utilisateur.

### 11.2 charts.js — Les graphiques Chart.js

```javascript
// Les données sont passées de PHP à JavaScript via une variable globale
// Dans dashboard.php :
// <script>window.FuelMind = { ... }</script>

function initCharts() {
    const data = window.FuelMind;

    // Graphique 1 : Revenus des 7 derniers jours (courbe)
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: data.revenueChart.dates,  // ['Lun', 'Mar', 'Mer', …]
            datasets: [{
                label: 'Revenu (Ar)',
                data: data.revenueChart.values, // [150000, 230000, …]
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
                tension: 0.4  // Courbes arrondies
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }  // Cache la légende
            }
        }
    });

    // Graphique 2 : Répartition par carburant (camembert)
    new Chart(document.getElementById('fuelChart'), {
        type: 'doughnut',
        data: {
            labels: data.fuelBreakdown.labels, // ['SP95', 'Gasoil', …]
            datasets: [{
                data: data.fuelBreakdown.values, // [45, 30, 15, 10]
                backgroundColor: ['#3b82f6', '#10b981', '#f97316', '#8b5cf6']
            }]
        }
    });
}

// Initialiser quand la page est chargée
document.addEventListener('DOMContentLoaded', initCharts);
```

**Chart.js** est une bibliothèque JavaScript qui permet de créer des graphiques en HTML5 Canvas. Avantage : interactifs, responsives, beaux.

### 11.3 chatbot_widget.js — Le widget chatbot

Fonctionnalités clés :

```javascript
// 1. Ouvrir/fermer le chatbot
document.getElementById('chatbotToggle').addEventListener('click', function() {
    document.getElementById('chatbotPanel').classList.toggle('open');
});

// 2. Envoyer un message (AJAX)
function sendMessage(message) {
    // Ajouter le message de l'utilisateur dans la conversation
    addMessage(message, 'user');

    // Afficher l'indicateur de frappe
    showTypingIndicator();

    // Envoyer la requête au serveur
    fetch('index.php?page=chatbot&action=ask', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            message: message,
            csrf_token: csrfToken
        })
    })
    .then(response => response.json())
    .then(data => {
        hideTypingIndicator();
        addMessage(data.response, 'bot');
    })
    .catch(error => {
        hideTypingIndicator();
        addMessage('Erreur de connexion', 'bot');
    });
}
```

**AJAX** (Asynchronous JavaScript And XML) permet d'envoyer des requêtes au serveur **sans recharger la page**. C'est le cœur des applications web modernes.

---

## 12. CSS — Design System

### 12.1 Variables CSS (Custom Properties)

```css
:root {
    /* Couleurs du thème sombre (par défaut) */
    --bg-deep:       #0B1121;
    --bg-surface:    #111827;
    --primary:       #3B82F6;
    --primary-glow:  rgba(59,130,246,0.35);
    --success:       #10B981;
    --warning:       #F59E0B;
    --danger:        #EF4444;
    --text-primary:  #F1F5F9;
    --text-secondary:#94A3B8;

    /* Dimensions */
    --sidebar-w:     260px;
    --sidebar-w-compact: 78px;
    --navbar-h:      68px;

    /* Bordures */
    --radius-sm:     8px;
    --radius:        14px;
    --radius-lg:     20px;

    /* Ombres */
    --shadow: 0 4px 24px rgba(0,0,0,0.3);

    /* Police */
    --font: 'Inter', sans-serif;

    /* Transitions */
    --transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    --sidebar-transition: 0.35s ease-in-out;
}

/* Thème clair : on surcharge juste les couleurs */
[data-theme="light"] {
    --bg-deep:       #F0F2F5;
    --bg-surface:    #FFFFFF;
    --primary:       #3B82F6;
    --text-primary:  #1E293B;
    --text-secondary:#64748B;
    --shadow: 0 4px 24px rgba(0,0,0,0.06);
}
```

**Pourquoi des variables CSS ?** Au lieu de répéter `rgba(59,130,246,0.35)` partout, on écrit `var(--primary-glow)`. Pour changer la couleur primaire, on modifie UNE SEULE ligne. Et pour le thème clair/sombre, on change juste les variables !

### 12.2 Le glassmorphism (verre dépoli)

```css
.card, .sidebar, .navbar {
    background: rgba(255, 255, 255, 0.08) !important;
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.10);
}
```

**backdrop-filter: blur()** crée l'effet de verre dépoli : l'arrière-plan est flouté derrière l'élément. C'est ce qui donne ce style "glassmorphism" moderne.

### 12.3 Le sidebar compact

```css
/* Sidebar étendu (par défaut) */
.sidebar { width: var(--sidebar-w); }  /* 260px */

/* Sidebar compact */
.sidebar.compact { width: var(--sidebar-w-compact); }  /* 78px */

/* En mode compact : centrer les icônes */
.sidebar.compact .nav-item {
    justify-content: center;
    padding: 10px 0;
}

/* Cacher les labels en mode compact */
.sidebar.compact .nav-label {
    opacity: 0;
    width: 0;
    overflow: hidden;
}

/* Contenu principal s'adapte */
body.sidebar-compact .main-content {
    margin-left: var(--sidebar-w-compact);
}
```

### 12.4 Les icônes de navigation

```css
/* Conteneur de l'icône : 36x36px, centré */
.nav-icon-wrap {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 8px;
    transition: background var(--transition);
}

.icône elle-même : 16px */
.nav-item .nav-icon {
    font-size: 1rem;
    opacity: 0.7;
}

/* Au survol en mode compact */
.sidebar.compact .nav-item:hover .nav-icon-wrap {
    background: rgba(255,255,255,0.08);
}
```

### 12.5 Les transitions

```css
.nav-item {
    transition: all var(--transition);
    /* 0.25s cubic-bezier(0.4, 0, 0.2, 1) */
}

.main-content {
    transition: margin-left var(--sidebar-transition);
    /* 0.35s ease-in-out */
}
```

**cubic-bezier** est une fonction qui définit la courbe d'accélération d'une animation. Elle prend 4 paramètres qui contrôlent la vitesse au début, l'accélération, la décélération et la vitesse à la fin. `cubic-bezier(0.4, 0, 0.2, 1)` donne une animation naturelle.

---

## 13. Assistant IA — Chatbot

### 13.1 Architecture du chatbot

```
                    ┌──────────────────────┐
                    │   Navigateur Web      │
                    │  (chatbot_widget.js)  │
                    └──────────┬───────────┘
                               │ AJAX (POST)
                               ▼
                    ┌──────────────────────┐
                    │  ChatbotController    │
                    │  ou                   │
                    │  VisitorChatbotControl│
                    └──────────┬───────────┘
                               │
                    ┌──────────┴───────────┐
                    ▼                      ▼
            ┌──────────────┐     ┌──────────────────┐
            │  AIService    │     │  Chatbot (Model)  │
            │ (orchestrateur)│    │  (base de données) │
            └──────┬───────┘     └──────────────────┘
                   │
        ┌──────────┴──────────┐
        ▼                     ▼
┌──────────────┐     ┌──────────────────┐
│ GroqProvider  │     │  Fallback local   │
│ (API Llama 3) │     │  (regex + données)│
└──────────────┘     └──────────────────┘
```

### 13.2 Chatbot connecté vs visiteur

| Aspect | Chatbot connecté | Chatbot visiteur |
|--------|------------------|-------------------|
| Contrôleur | `ChatbotController` | `VisitorChatbotController` |
| Données | Accès aux vraies données de la station | Pas d'accès aux données |
| Contexte | Prompt avec stats réelles de la station | Prompt marketing général |
| Fallback | Analyse avec données de la BD | Mots-clés marketing |
| Widget | `chatbot_widget.php` + `chatbot_widget.js` | `chatbot_visitor.php` + `chatbot_visitor.js` |

### 13.3 Les suggestions contextuelles

Le chatbot propose des suggestions différentes selon la page où se trouve l'utilisateur :

```php
public function suggest($page) {
    switch ($page) {
        case 'dashboard':
            return [
                "Analyse mon chiffre d'affaires du jour",
                "Quels sont les stocks bas ?",
                "Combien de ventes aujourd'hui ?"
            ];
        case 'sales':
            return [
                "Quelle est ma meilleure vente aujourd'hui ?",
                "Quel carburant se vend le plus ?",
                "Moyen de paiement le plus utilisé ?"
            ];
        case 'stock':
            return [
                "Quels sont les niveaux de stock ?",
                "Y a-t-il des alertes ?",
                "Quand dois-je commander du Gasoil ?"
            ];
        default:
            return [
                "Présente-toi",
                "Que peux-tu faire ?",
                "Aide-moi à gérer ma station"
            ];
    }
}
```

---

## 14. Internationalisation (i18n)

### 14.1 Comment ça marche ?

L'application est disponible en **français** et en **anglais**. Le système est simple :

1. **Deux fichiers** : `lang/fr.php` et `lang/en.php`
2. Chaque fichier contient un tableau de ~500 paires clé → valeur
3. La fonction `__($cle)` retourne la traduction dans la langue courante

```php
// lang/fr.php
$_LANG = [
    'dashboard' => 'Tableau de bord',
    'sales' => 'Ventes',
    'welcome' => 'Bienvenue, %s !',  // %s sera remplacé par le nom
    'stock_low' => 'Stock bas : %d L restants',
];

// lang/en.php
$_LANG = [
    'dashboard' => 'Dashboard',
    'sales' => 'Sales',
    'welcome' => 'Welcome, %s !',
    'stock_low' => 'Low stock: %d L remaining',
];
```

### 14.2 La fonction de traduction

```php
function __($key, ...$args) {
    global $_LANG;
    $text = $_LANG[$key] ?? $key;  // Si la clé n'existe pas, afficher la clé

    if ($args) {
        // Remplacer les %s, %d par les valeurs
        return sprintf($text, ...$args);
    }
    return $text;
}

// Usage dans les vues :
echo __('dashboard');  // → "Tableau de bord" ou "Dashboard"
echo sprintf(__('welcome'), 'Jean');  // → "Bienvenue, Jean !"
```

### 14.3 Le sélecteur de langue

```php
// lang_config.php
$lang = $_GET['lang'] ?? null;
if ($lang === 'en' || $lang === 'fr') {
    $_SESSION['lang'] = $lang;
}
// Rediriger vers la page précédente
header('Location: ' . $_SERVER['HTTP_REFERER']);
```

Dans la barre de navigation :
```html
<a href="?page=dashboard&lang=fr">🇫🇷</a>
<a href="?page=dashboard&lang=en">🇬🇧</a>
```

---

## 15. Fonctionnalités en Détail

### 15.1 Le cycle de vente complet

```
1. Début : L'utilisateur clique "Nouvelle vente"
2. Choix du carburant (liste déroulante)
   → AJAX : récupère le prix unitaire
3. Choix de la pompe
   → AJAX : récupère les pompes pour ce carburant
4. Saisie du volume
   → Calcul automatique du total (volume × prix)
5. Choix du paiement (espèces/carte/credit)
6. Optionnel : nom du client + notes
7. Validation
   → Transaction SQL : INSERT sale + UPDATE stock + INSERT movement
8. Redirection vers la liste des ventes
```

**Les appels AJAX dans sales_new.php :**

```javascript
// Quand l'utilisateur change de carburant
document.getElementById('fuel_id').addEventListener('change', function() {
    var fuelId = this.value;

    // Appel AJAX pour obtenir le prix
    fetch('index.php?page=sales&action=get_price&fuel_id=' + fuelId)
        .then(r => r.json())
        .then(data => {
            document.getElementById('unit_price').value = data.price;
        });

    // Appel AJAX pour obtenir les pompes
    fetch('index.php?page=sales&action=get_pumps&fuel_id=' + fuelId)
        .then(r => r.json())
        .then(data => {
            // Remplir la liste des pompes
            var select = document.getElementById('pump_id');
            select.innerHTML = '';
            data.forEach(function(pump) {
                select.innerHTML += '<option value="' + pump.id + '">'
                                  + pump.label + '</option>';
            });
        });
});
```

### 15.2 Gestion des stocks

Le système de stock gère :

- **Niveaux** : quantité actuelle + capacité max + seuil d'alerte
- **Mouvements** : entrées (livraisons), sorties (ventes), ajustements
- **Alertes** : notifications automatiques quand le stock passe sous le seuil

**Les jauges SVG :**

```html
<!-- Jauge semi-circulaire pour un carburant -->
<svg viewBox="0 0 100 50" class="fuel-gauge">
    <!-- Arc de fond (gris) -->
    <path d="M 10 50 A 40 40 0 1 1 90 50"
          stroke="rgba(255,255,255,0.1)" fill="none" stroke-width="8"/>

    <!-- Arc de remplissage (couleur, 75%) -->
    <path d="M 10 50 A 40 40 0 0 1 70 11.3"
          stroke="#3b82f6" fill="none" stroke-width="8"
          stroke-linecap="round"/>
</svg>
```

### 15.3 Rapports PDF

Les rapports sont générés côté serveur avec **TCPDF** (bibliothèque PHP) :

```php
// ReportController.php
public function pdf($period) {
    // Récupérer les données
    $sales = Sale::getAllForExport($period);
    $revenue = Sale::getRevenueByFuel($period);
    $stock = Stock::getAllLevels();

    // Analyser avec l'IA (ou fallback)
    $analysis = $this->generateAnalysis($period, $sales, $revenue);

    // Retourner en JSON (le téléchargement PDF est géré côté client)
    header('Content-Type: application/json');
    echo json_encode([
        'sales' => $sales,
        'revenue' => $revenue,
        'stock' => $stock,
        'analysis' => $analysis
    ]);
}
```

### 15.4 Clôture journalière

La clôture permet de "fermer la journée" et d'obtenir un récapitulatif :

```php
// ClosingController.php
public function perform() {
    $stats = Sale::getTodayStats();
    $cashCounted = $_POST['cash_counted'];

    // Calculer la différence entre caisse théorique et réelle
    $expectedCash = $stats['cash_revenue'] ?? 0;
    $difference = $cashCounted - $expectedCash;

    // Enregistrer la clôture
    Closing::close([
        'closed_by' => $_SESSION['user_id'],
        'total_sales' => $stats['sales_count'],
        'total_revenue' => $stats['total_revenue'],
        'cash_counted' => $cashCounted,
        'cash_difference' => $difference,
        'notes' => $_POST['notes'] ?? ''
    ]);

    $_SESSION['flash_success'] = 'Clôture enregistrée !';
    redirect('index.php?page=closing');
}
```

---

## 16. Guide du Débutant

### 16.1 Concepts de base à connaître

| Concept | Explication simple | Analogue |
|---------|-------------------|----------|
| **PHP** | Langage qui génère du HTML dynamique côté serveur | Comme un chef qui prépare des plats |
| **MySQL** | Base de données qui stocke les infos | Comme un réfrigérateur |
| **HTML** | Structure d'une page web | Comme les murs d'une maison |
| **CSS** | Style et apparence | Comme la peinture et la déco |
| **JavaScript** | Interactivité dans le navigateur | Comme les interrupteurs |
| **AJAX** | Communication sans recharger la page | Comme un appel téléphonique |
| **Session** | Données qui persistent entre les pages | Comme un badge d'identification |
| **CRUD** | Create, Read, Update, Delete | Les 4 opérations de base |
| **MVC** | Modèle-Vue-Contrôleur | Organisation du code |

### 16.2 Comment lire le code — Par où commencer ?

```
Pour comprendre l'application, lisez dans cet ordre :

1. index.php              → Comment les pages sont routées
2. config/config.php       → Configuration et helpers
3. models/User.php         → Le modèle le plus simple
4. controllers/AuthController.php → Comprendre connexion/déconnexion
5. views/layout/header.php → Le squelette HTML
6. views/layout/sidebar.php→ Le menu
7. controllers/DashboardController.php → Premier vrai contrôleur
8. models/Sale.php         → Le modèle le plus complet
9. services/AIService.php  → L'intelligence artificielle
10. assets/js/app.js       → JavaScript global
```

### 16.3 Flux de données typique

```
1. PHP lit une donnée dans MySQL
   → $stmt = $pdo->query("SELECT * FROM sales WHERE id = 1");
   → $sale = $stmt->fetch();

2. PHP transmet la donnée à la Vue
   → $pageTitle = 'Vente #' . $sale['id'];
   → require 'views/pages/sale_detail.php';

3. La Vue affiche la donnée
   → <h1>Vente #<?= $sale['id'] ?></h1>
   → <p>Montant : <?= formatMoney($sale['total_amount']) ?></p>

4. Le navigateur reçoit du HTML
   → <h1>Vente #42</h1>
   → <p>Montant : 1 500 Ar</p>

5. JavaScript peut améliorer l'expérience
   → Graphiques, animations, mises à jour en temps réel
```

### 16.4 Les fichiers les plus importants

| Priorité | Fichier | Pourquoi le lire en premier |
|----------|---------|------------------------------|
| ⭐⭐⭐ | `index.php` | Point d'entrée, tout commence ici |
| ⭐⭐⭐ | `config/config.php` | Comprendre les constantes et helpers |
| ⭐⭐⭐ | `models/Sale.php` | Le modèle le plus complexe, montre tout |
| ⭐⭐ | `controllers/DashboardController.php` | Vue d'ensemble de l'application |
| ⭐⭐ | `assets/js/app.js` | Toute l'interactivité de base |
| ⭐⭐ | `assets/css/style.css` | Le design system complet |
| ⭐ | `services/AIService.php` | L'IA, partie la plus avancée |
| ⭐ | `views/pages/dashboard.php` | Exemple de page complète |

### 16.5 Glossaire

| Terme | Définition |
|-------|------------|
| **PDO** | PHP Data Objects — bibliothèque pour interagir avec la base de données |
| **Singleton** | Pattern qui garantit une seule instance d'une classe |
| **CRUD** | Create, Read, Update, Delete — les 4 opérations de base |
| **CSRF** | Cross-Site Request Forgery — attaque où un site malveillant fait agir un utilisateur |
| **XSS** | Cross-Site Scripting — attaque où du code malveillant est injecté dans une page |
| **bcrypt** | Algorithme de hachage de mots de passe (lent et sécurisé) |
| **AJAX** | Asynchronous JavaScript and XML — communication sans rechargement |
| **ORM** | Object-Relational Mapping — technique pour manipuler la BD comme des objets |
| **MVC** | Modèle-Vue-Contrôleur — pattern d'architecture |
| **REST** | Représentational State Transfer — style d'architecture pour les API |
| **JSON** | JavaScript Object Notation — format de données léger |
| **Token** | Jeton d'authentification unique et temporaire |
| **Salt** | Donnée aléatoire ajoutée au mot de passe avant hachage |
| **Middleware** | Code qui s'exécute entre la requête et la réponse |
| **Namespace** | Espace de noms — organisation des classes PHP |
| **Composer** | Gestionnaire de dépendances PHP |
| **CORS** | Cross-Origin Resource Sharing — politique de sécurité navigateur |

---

> **FuelMind AI** — Guide complet du code  
> Document créé le : 27 Mai 2026  
> Auteur : FuelMind Team  
> Licence : Open Source — Libre utilisation et modification  
