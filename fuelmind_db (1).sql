-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 22 mai 2026 à 03:45
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `fuelmind_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `ai_reports`
--

CREATE TABLE `ai_reports` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `prompt` text NOT NULL,
  `content` longtext NOT NULL,
  `report_type` enum('daily','weekly','monthly','custom','assistant') NOT NULL DEFAULT 'custom',
  `period_start` date DEFAULT NULL,
  `period_end` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `cash_operations`
--

CREATE TABLE `cash_operations` (
  `id` int(10) UNSIGNED NOT NULL,
  `cash_register_id` int(10) UNSIGNED NOT NULL,
  `type` varchar(30) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `cash_registers`
--

CREATE TABLE `cash_registers` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL DEFAULT 'Caisse',
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `opened_at` datetime NOT NULL DEFAULT current_timestamp(),
  `opened_by` int(11) DEFAULT NULL,
  `closed_at` datetime DEFAULT NULL,
  `closed_by` int(11) DEFAULT NULL,
  `opening_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `closing_amount` decimal(12,2) DEFAULT NULL,
  `expected_amount` decimal(12,2) DEFAULT NULL,
  `difference` decimal(12,2) DEFAULT NULL,
  `status` enum('open','closed') NOT NULL DEFAULT 'open',
  `opening_balance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `current_balance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `assigned_user_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `chatbot_conversations`
--

CREATE TABLE `chatbot_conversations` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `session_id` varchar(100) NOT NULL,
  `role` enum('user','assistant') NOT NULL,
  `message` text NOT NULL,
  `context` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`context`)),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `chatbot_conversations`
--

INSERT INTO `chatbot_conversations` (`id`, `user_id`, `session_id`, `role`, `message`, `context`, `created_at`) VALUES
(1, 1, '6b881b04f229c6998a9357b80123faad', 'user', 'salu', NULL, '2026-05-14 17:06:12'),
(2, 1, '6b881b04f229c6998a9357b80123faad', 'user', 'rkdkf', NULL, '2026-05-14 17:06:15'),
(3, 1, '6b881b04f229c6998a9357b80123faad', 'user', 'Comment gérer les clients ?', NULL, '2026-05-14 17:06:19'),
(4, 1, '6b881b04f229c6998a9357b80123faad', 'assistant', 'Les **Clients** vous permettent de gérer votre carnet d\'adresses :\n\n- 👤 Ajoutez des clients (nom, téléphone, email, adresse)\n- 💳 Définissez une **limite de crédit** pour les ventes à crédit\n- 📋 Consultez l\'**historique des dettes et paiements**\n- 🔍 Recherchez et filtrez la liste\n\n✅ Utile pour les clients professionnels ou les ventes régulières.\n\n', NULL, '2026-05-14 17:06:19'),
(5, 1, '6b881b04f229c6998a9357b80123faad', 'user', 'fefe', NULL, '2026-05-14 17:48:36'),
(6, 1, '6b881b04f229c6998a9357b80123faad', 'assistant', 'Je suis votre assistant FuelMind AI. Voici ce que je peux faire :\n\n- 📊 **Ventes du jour/mois**\n- 📦 **État des stocks**\n- 👥 **Infos clients et fournisseurs**\n- ⛽ **Statut des pompes**\n- 💡 **Aide sur les fonctionnalités**\n\n👉 Configurez une **clé API DeepSeek** dans `config.php` pour des réponses encore plus intelligentes !', NULL, '2026-05-14 17:48:36'),
(7, 1, '6b881b04f229c6998a9357b80123faad', 'user', 'fefef', NULL, '2026-05-14 17:48:42'),
(8, 1, '6b881b04f229c6998a9357b80123faad', 'assistant', 'Je suis votre assistant FuelMind AI. Voici ce que je peux faire :\n\n- 📊 **Ventes du jour/mois**\n- 📦 **État des stocks**\n- 👥 **Infos clients et fournisseurs**\n- ⛽ **Statut des pompes**\n- 💡 **Aide sur les fonctionnalités**\n\n👉 Configurez une **clé API DeepSeek** dans `config.php` pour des réponses encore plus intelligentes !', NULL, '2026-05-14 17:48:42'),
(9, 1, '6b881b04f229c6998a9357b80123faad', 'user', 'fefefgle', NULL, '2026-05-14 17:48:54'),
(10, 1, '6b881b04f229c6998a9357b80123faad', 'assistant', 'Je suis votre assistant FuelMind AI. Voici ce que je peux faire :\n\n- 📊 **Ventes du jour/mois**\n- 📦 **État des stocks**\n- 👥 **Infos clients et fournisseurs**\n- ⛽ **Statut des pompes**\n- 💡 **Aide sur les fonctionnalités**\n\n👉 Configurez une **clé API DeepSeek** dans `config.php` pour des réponses encore plus intelligentes !', NULL, '2026-05-14 17:48:54'),
(11, 1, '6b881b04f229c6998a9357b80123faad', 'user', 'ddff', NULL, '2026-05-14 17:59:06'),
(12, 1, '6b881b04f229c6998a9357b80123faad', 'assistant', '❌ *Clé API invalide* : DeepSeek a refusé la connexion (HTTP 401).\n\n👉 Vérifie la clé `AI_API_KEY` dans `config/config.php`.', NULL, '2026-05-14 17:59:07'),
(13, 1, '6b881b04f229c6998a9357b80123faad', 'user', 'feff', NULL, '2026-05-14 17:59:10'),
(14, 1, '6b881b04f229c6998a9357b80123faad', 'assistant', '❌ *Clé API invalide* : DeepSeek a refusé la connexion (HTTP 401).\n\n👉 Vérifie la clé `AI_API_KEY` dans `config/config.php`.', NULL, '2026-05-14 17:59:11'),
(15, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'user', 'salut', NULL, '2026-05-14 18:06:29'),
(16, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'assistant', '**Bonjour Administrateur**,\n\nJe vois que vous venez de vous connecter à FuelMind AI. Tout semble fonctionner normalement à la station-service pour le moment, mais il n\'y a pas encore eu de ventes enregistrées aujourd\'hui. \n\nQue souhaitez-vous faire en premier ? Voulez-vous **ouvrir une caisse** ou **consulter le stock actuel** ?', NULL, '2026-05-14 18:06:30'),
(17, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'user', 'tu sait qui a cree cette app', NULL, '2026-05-14 18:07:04'),
(18, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'assistant', '**FuelMind AI** a été développée par une équipe d\'experts en gestion de station-service et en intelligence artificielle. Malheureusement, je n\'ai pas d\'informations sur les individus spécifiques qui ont créé l\'application.\n\nCependant, je peux vous dire que FuelMind AI est conçue pour aider les propriétaires et les gestionnaires de stations-service à gérer leurs opérations de manière efficace et efficiente.\n\n**Que pensez-vous de l\'application jusqu\'à présent ?** Avez-vous des suggestions pour améliorer son fonctionnement ou des questions sur ses fonctionnalités ?', NULL, '2026-05-14 18:07:05'),
(19, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'user', 'comment je cree des nouveau vente', NULL, '2026-05-14 18:07:30'),
(20, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'assistant', '**Créer une nouvelle vente** est une étape clé dans la gestion de votre station-service. Voici les étapes à suivre :\n\n1. **Sélectionnez la pompe** : Choisissez la pompe à partir de laquelle vous souhaitez effectuer la vente.\n2. **Sélectionnez le carburant** : Sélectionnez le type de carburant que vous souhaitez vendre (Gazole, GPL/Autogas, Sans Plomb 95, Sans Plomb 98, etc.).\n3. **Saisissez le volume** : Entrez le volume de carburant à vendre.\n4. **Sélectionnez le mode de paiement** : Choisissez le mode de paiement (espèces, carte, virement, crédit client).\n\nVous pouvez effectuer ces étapes en suivant les menus de **FuelMind AI** :\n\n* Allez dans le menu **Ventes**\n* Cliquez sur **Nouvelle vente**\n* Suivez les étapes ci-dessus pour créer une nouvelle vente\n\n**Avez-vous besoin d\'aide pour créer une nouvelle vente ou souhaitez-vous que je vous guide à travers le processus ?**', NULL, '2026-05-14 18:07:32'),
(21, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'user', 'Comment enregistrer une vente ?', '{\"page\":\"admin\"}', '2026-05-14 18:08:13'),
(22, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'assistant', '**Enregistrer une vente** est une étape importante pour suivre les transactions de votre station-service. Voici les étapes à suivre pour enregistrer une vente dans **FuelMind AI** :\n\n1. **Accédez au menu Ventes** : Cliquez sur le menu **Ventes** dans le menu principal de FuelMind AI.\n2. **Cliquez sur Nouvelle vente** : Sélectionnez l\'option **Nouvelle vente** pour créer une nouvelle transaction.\n3. **Sélectionnez la pompe** : Choisissez la pompe à partir de laquelle vous souhaitez enregistrer la vente.\n4. **Sélectionnez le carburant** : Sélectionnez le type de carburant vendu (Gazole, GPL/Autogas, Sans Plomb 95, Sans Plomb 98, etc.).\n5. **Saisissez le volume** : Entrez le volume de carburant vendu.\n6. **Sélectionnez le mode de paiement** : Choisissez le mode de paiement (espèces, carte, virement, crédit client).\n7. **Validez la vente** : Cliquez sur **Valider** pour enregistrer la vente.\n\nUne fois que vous avez suivi ces étapes, la vente sera enregistrée dans le système et vous pourrez la consulter dans l\'historique des ventes.\n\n**Avez-vous besoin d\'aide pour enregistrer une vente spécifique ou souhaitez-vous que je vous montre comment consulter l\'historique des ventes ?**', NULL, '2026-05-14 18:08:15'),
(23, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'user', 'Comment enregistrer une vente ?', '{\"page\":\"reports\"}', '2026-05-14 18:09:01'),
(24, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'assistant', '**Enregistrer une vente** dans **FuelMind AI** est une étape simple. Voici les étapes à suivre :\n\n1. **Allez dans le menu Ventes**\n2. **Sélectionnez la pompe** : Choisissez la pompe à partir de laquelle vous souhaitez enregistrer la vente.\n3. **Sélectionnez le carburant** : Sélectionnez le type de carburant vendu (Gazole, GPL/Autogas, Sans Plomb 95, Sans Plomb 98, etc.).\n4. **Entrez le volume** : Saisissez le volume de carburant vendu.\n5. **Sélectionnez le mode de paiement** : Choisissez le mode de paiement (espèces, carte, virement, crédit client).\n6. **Cliquez sur \"Enregistrer la vente\"**\n\n**Exemple de champ à remplir :**\n\n* Pompe : Pompe 1\n* Carburant : Gazole\n* Volume : 50 litres\n* Mode de paiement : Espèces\n\n**Une fois que vous avez rempli ces champs, cliquez sur \"Enregistrer la vente\"** pour enregistrer la transaction.\n\n**Avez-vous des questions sur le processus d\'enregistrement d\'une vente ou souhaitez-vous que je vous aide à résoudre un problème spécifique ?**', NULL, '2026-05-14 18:09:02'),
(25, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'user', 'Comment clôturer la caisse ?', '{\"page\":\"pumps\"}', '2026-05-14 18:16:16'),
(26, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'assistant', '**Clôturer la caisse** est une étape importante pour mettre à jour les comptes et assurer la sécurité financière de votre station-service. Voici les étapes à suivre pour clôturer la caisse dans **FuelMind AI** :\n\n1. **Allez dans le menu Caisse**\n2. **Sélectionnez la caisse à clôturer** : Choisissez la caisse que vous souhaitez clôturer.\n3. **Vérifiez le solde** : Vérifiez le solde de la caisse pour vous assurer que tout est en ordre.\n4. **Entrez le montant de clôture** : Saisissez le montant de clôture de la caisse.\n5. **Cliquez sur \"Clôturer la caisse\"**\n\n**FuelMind AI** vous demandera de confirmer la clôture de la caisse pour vous assurer que tout est en ordre.\n\n**Exemple de champ à remplir :**\n\n* Caisse : Caisse 1\n* Montant de clôture : 1000 €\n\n**Une fois que vous avez rempli ces champs, cliquez sur \"Clôturer la caisse\"** pour clôturer la caisse et mettre à jour les comptes.\n\n**Avez-vous des questions sur le processus de clôture de la caisse ou souhaitez-vous que je vous aide à résoudre un problème spécifique ?**', NULL, '2026-05-14 18:16:18'),
(27, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'user', 'EST CE QUE TU A ACEES AU BASE DE DONNER DE L\'APPLICATION', NULL, '2026-05-14 18:26:12'),
(28, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'assistant', '**Non**, en tant qu\'assistant, je n\'ai pas d\'accès direct à la base de données de l\'application **FuelMind AI**. Je suis conçu pour fournir des informations et des aides basées sur les données que vous me fournissez ou sur les connaissances que j\'ai acquises lors de ma formation.\n\n**Je ne peux pas** :\n\n* Accéder aux données sensibles ou confidentielles de votre station-service\n* Modifier ou supprimer des données dans la base de données de l\'application\n* Effectuer des requêtes SQL ou des opérations de base de données\n\n**Je peux** :\n\n* Fournir des informations sur les fonctionnalités et les utilisations de l\'application\n* Aider à résoudre des problèmes ou des erreurs d\'utilisation\n* Fournir des conseils et des recommandations pour améliorer l\'utilisation de l\'application\n\n**Si vous avez besoin d\'accéder à la base de données de l\'application**, je vous recommande de contacter le support technique de **FuelMind AI** ou l\'administrateur de votre station-service pour obtenir de l\'aide.\n\n**Avez-vous des questions sur la sécurité des données ou les fonctionnalités de l\'application ?**', NULL, '2026-05-14 18:26:14'),
(29, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'user', 'OU JE PEUT MODIFIER MON NOM', NULL, '2026-05-14 18:26:33'),
(30, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'assistant', '**Modifier votre nom** dans l\'application **FuelMind AI** est une étape simple. Voici les étapes à suivre :\n\n1. **Allez dans le menu Administration**\n2. **Sélectionnez \"Utilisateurs\"**\n3. **Cliquez sur votre nom d\'utilisateur**\n4. **Modifiez votre nom** : Saisissez votre nouveau nom dans le champ correspondant\n5. **Cliquez sur \"Enregistrer\"** pour sauvegarder les modifications\n\n**Alternativement**, vous pouvez également contacter l\'administrateur de votre station-service pour demander qu\'il modifie votre nom pour vous.\n\n**Il est important de noter** que seuls les utilisateurs avec des privilèges d\'administration peuvent modifier les informations d\'utilisateur.\n\n**Avez-vous des questions sur la modification de votre nom ou souhaitez-vous que je vous aide à résoudre un problème spécifique ?**', NULL, '2026-05-14 18:26:35'),
(31, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'user', 'OK HEUR D\'OUVERTURE', NULL, '2026-05-14 18:31:23'),
(32, 1, 'f321ceb203cc485ab6f8aeb6f9a86f14', 'assistant', '**Définir les heures d\'ouverture** de votre station-service est important pour informer vos clients et gérer vos opérations. Voici les étapes à suivre pour définir les heures d\'ouverture dans l\'application **FuelMind AI** :\n\n1. **Allez dans le menu Administration**\n2. **Sélectionnez \"Paramètres\"**\n3. **Cliquez sur \"Heures d\'ouverture\"**\n4. **Définissez les heures d\'ouverture** : Saisissez les heures d\'ouverture et de fermeture pour chaque jour de la semaine\n5. **Cliquez sur \"Enregistrer\"** pour sauvegarder les modifications\n\n**Exemple de champ à remplir :**\n\n* Lundi : 6h00 - 22h00\n* Mardi : 6h00 - 22h00\n* Mercredi : 6h00 - 22h00\n* Jeudi : 6h00 - 22h00\n* Vendredi : 6h00 - 22h00\n* Samedi : 7h00 - 21h00\n* Dimanche : 8h00 - 20h00\n\n**Il est important de noter** que les heures d\'ouverture peuvent varier en fonction des besoins de votre station-service et des lois locales.\n\n**Avez-vous des questions sur la définition des heures d\'ouverture ou souhaitez-vous que je vous aide à résoudre un problème spécifique ?**', NULL, '2026-05-14 18:31:25'),
(37, 1, '5913274f21d443fb2e264c420fb5a4c9', 'user', '❓ Aide', '{\"page\":\"dashboard\"}', '2026-05-15 05:04:53'),
(38, 1, '5913274f21d443fb2e264c420fb5a4c9', 'assistant', '**Bienvenue sur le Tableau de bord de FuelMind AI !**\n\nVous êtes actuellement connecté en tant qu\'Administrateur. Vous avez accès à toutes les fonctionnalités de l\'application.\n\n**État actuel de la station :**\n\n* Les stocks de carburant sont relativement bas, notamment pour le Sans Plomb 98 et le Sans Plomb E10.\n* Aucune vente n\'a été enregistrée aujourd\'hui.\n* Les pompes sont toutes actives et il n\'y a pas de caisses ouvertes.\n\n**Que souhaitez-vous faire ?**\n\n* Voulez-vous **enregistrer une vente** pour commencer la journée ?\n* Ou peut-être **consulter les stocks** pour planifier les livraisons ?\n* Ou encore **ouvrir une caisse** pour commencer à servir les clients ?', NULL, '2026-05-15 05:04:54'),
(39, 1, '5913274f21d443fb2e264c420fb5a4c9', 'user', 'tu est l\'ia groq c\'est ca', '{\"page\":\"dashboard\"}', '2026-05-15 05:05:15'),
(40, 1, '5913274f21d443fb2e264c420fb5a4c9', 'assistant', '**Non**, je suis l\'assistant IA de **FuelMind AI**, un logiciel professionnel de gestion de station-service. Je suis là pour vous aider à gérer votre station-service de manière efficace et efficiente.\n\n**Qu\'est-ce que vous aimeriez faire aujourd\'hui ?**\n\n* Voulez-vous **consulter les rapports** pour analyser les ventes et les marges ?\n* Ou peut-être **gérer les stocks** pour éviter les ruptures de stock ?\n* Ou encore **configurer les paramètres** de la station-service pour optimiser les opérations ?', NULL, '2026-05-15 05:05:17'),
(41, 1, '5913274f21d443fb2e264c420fb5a4c9', 'user', 'gjas', '{\"page\":\"chatbot\"}', '2026-05-15 05:06:00'),
(42, 1, '5913274f21d443fb2e264c420fb5a4c9', 'assistant', '**Je ne comprends pas** votre message. Pouvez-vous **réessayer** avec une question ou une demande plus claire ?\n\n**Voici quelques suggestions :**\n\n* Voulez-vous **enregistrer une vente** ?\n* Ou peut-être **consulter les stocks** de carburant ?\n* Ou encore **ouvrir une caisse** pour commencer à servir les clients ?\n\n**Dites-moi comment je peux vous aider !**', NULL, '2026-05-15 05:06:01'),
(45, 1, 'ffff508b0f4d93c1088f531a94fe0254', 'user', '📦 État des stocks', '{\"page\":\"ai\"}', '2026-05-16 16:39:42'),
(46, 1, 'ffff508b0f4d93c1088f531a94fe0254', 'assistant', '**État actuel des stocks :**\n\n* Stock Gazole : 18 695,0 L (37%)\n* Stock GPL/Autogas : 6 500,0 L (65%)\n* Stock Sans Plomb 95 : 12 490,0 L (42%)\n* Stock Sans Plomb 98 : 4 200,0 L (28%)\n* Stock Sans Plomb E10 : 3 100,0 L (16%)\n\nIl semble que les niveaux de stock varient selon les produits. Le Gazole et le Sans Plomb 95 sont en dessous de la moitié de leur capacité, tandis que le GPL/Autogas est bien approvisionné.\n\n**Que souhaitez-vous faire ensuite ?** Voulez-vous passer une commande auprès d\'un fournisseur pour reconstituer les stocks ou consulter les historiques de vente pour mieux comprendre les tendances de consommation ?', NULL, '2026-05-16 16:39:44'),
(47, 1, 'ffff508b0f4d93c1088f531a94fe0254', 'user', '📦 État des stocks', '{\"page\":\"ai\"}', '2026-05-16 16:43:14'),
(48, 1, 'ffff508b0f4d93c1088f531a94fe0254', 'assistant', '**État actuel des stocks :**\n\n* Stock Gazole : 18 695,0 L (37%)\n* Stock GPL/Autogas : 6 500,0 L (65%)\n* Stock Sans Plomb 95 : 12 490,0 L (42%)\n* Stock Sans Plomb 98 : 4 200,0 L (28%)\n* Stock Sans Plomb E10 : 3 100,0 L (16%)\n\nIl semble que les niveaux de stock varient selon les produits. Le Gazole et le Sans Plomb 95 sont en dessous de la moitié de leur capacité, tandis que le GPL/Autogas est bien approvisionné.\n\n**Que souhaitez-vous faire ensuite ?** Voulez-vous passer une commande auprès d\'un fournisseur pour reconstituer les stocks ou consulter les historiques de vente pour mieux comprendre les tendances de consommation ?', NULL, '2026-05-16 16:43:14'),
(49, 1, 'ffff508b0f4d93c1088f531a94fe0254', 'user', 'salut', '{\"page\":\"ai\"}', '2026-05-16 16:43:21'),
(50, 1, 'ffff508b0f4d93c1088f531a94fe0254', 'assistant', '**Bonjour !** Comment puis-je vous aider aujourd\'hui ? Vous souhaitez peut-être consulter les ventes, gérer les stocks ou accéder à un autre module de FuelMind AI ?', NULL, '2026-05-16 16:43:22'),
(51, 1, 'ffff508b0f4d93c1088f531a94fe0254', 'user', 'salut', '{\"page\":\"ai\"}', '2026-05-16 16:44:25'),
(52, 1, 'ffff508b0f4d93c1088f531a94fe0254', 'assistant', '**Bonjour !** Tout se passe bien à la station-service ? Vous avez besoin d\'aide pour gérer les ventes, les stocks ou peut-être configurer les paramètres de FuelMind AI ?', NULL, '2026-05-16 16:44:26'),
(53, 1, 'ffff508b0f4d93c1088f531a94fe0254', 'user', '📊 Ventes du jour', '{\"page\":\"ai\"}', '2026-05-16 16:47:50'),
(54, 1, 'ffff508b0f4d93c1088f531a94fe0254', 'assistant', '**Ventes du jour :**\n\nMalheureusement, je n\'ai pas accès aux données de ventes du jour en temps réel. Cependant, je peux vous suggérer de consulter le **Dashboard** de FuelMind AI pour obtenir une vue d\'ensemble des ventes du jour, y compris les chiffres d\'affaires, les volumes vendus et les graphiques de vente.\n\n**Que souhaitez-vous faire ensuite ?** Voulez-vous consulter les détails des ventes du jour, par exemple les ventes par produit ou par pompe, ou peut-être analyser les tendances de vente pour optimiser votre stratégie commerciale ?', NULL, '2026-05-16 16:47:51'),
(55, 1, 'ffff508b0f4d93c1088f531a94fe0254', 'user', 'salut', '{\"page\":\"ai\"}', '2026-05-16 16:55:32'),
(56, 1, 'ffff508b0f4d93c1088f531a94fe0254', 'assistant', '**Bonjour !** Comment allez-vous ? Vous êtes actuellement connecté en tant qu\'**Administrateur** de FuelMind AI. Vous avez accès à toutes les fonctionnalités de l\'application, y compris la gestion des ventes, des stocks, des clients et des fournisseurs.\n\n**Que souhaitez-vous faire aujourd\'hui ?** Voulez-vous consulter les ventes du jour, gérer les stocks de carburant ou peut-être configurer les paramètres de l\'application ?', NULL, '2026-05-16 16:55:33'),
(57, 1, 'fa3d2539c55979f30c945653bd8813db', 'user', '❓ Aide', '{\"page\":\"reports\"}', '2026-05-17 18:48:06'),
(58, 1, 'fa3d2539c55979f30c945653bd8813db', 'assistant', '> 💡 *🌐 Mode hors-ligne — réponses limitées*\n\nJe n\'ai pas bien compris 🤔\n\nVoici ce que je peux faire :\n- 📊 **Ventes du jour / du mois**\n- 📦 **État des stocks**\n- 👥 **Infos clients & fournisseurs**\n- ⛽ **Pompes**\n- 💡 **Aide pas à pas**\n\n👉 Reformulez votre question ou cliquez sur une suggestion !\n\n*💡 Configurez une **clé API Groq** dans `config.php` pour des réponses IA complètes !*', NULL, '2026-05-17 18:48:08'),
(59, 1, 'fa3d2539c55979f30c945653bd8813db', 'user', 'salut', '{\"page\":\"reports\"}', '2026-05-17 18:48:16'),
(60, 1, 'fa3d2539c55979f30c945653bd8813db', 'assistant', '> 💡 *🌐 Mode hors-ligne — réponses limitées*\n\nBonjour **admin** ! 👋\n\nJe suis votre assistant FuelMind AI. Je peux vous aider à :\n- 💳 **Ventes** (enregistrer, modes de paiement)\n- 📦 **Stocks** (consulter, livraisons)\n- 👥 **Clients & Fournisseurs** (crédits)\n- 📊 **Rapports** (analyses)\n- ⛽ **Pompes** (statuts)\n\n👉 Posez votre question !', NULL, '2026-05-17 18:48:18'),
(61, 1, '54e6a39c0b728bed8268a2abd8271aa5', 'user', 'salut', '{\"page\":\"dashboard\"}', '2026-05-19 22:19:55'),
(62, 1, '54e6a39c0b728bed8268a2abd8271aa5', 'assistant', '> 💡 *🌐 Mode hors-ligne — réponses limitées*\n\nBonjour **admin** ! 👋\n\nJe suis votre assistant FuelMind AI. Je peux vous aider à :\n- 💳 **Ventes** (enregistrer, modes de paiement)\n- 📦 **Stocks** (consulter, livraisons)\n- 👥 **Clients & Fournisseurs** (crédits)\n- 📊 **Rapports** (analyses)\n- ⛽ **Pompes** (statuts)\n\n👉 Posez votre question !', NULL, '2026-05-19 22:19:57'),
(63, 1, '54e6a39c0b728bed8268a2abd8271aa5', 'user', 'salut', '{\"page\":\"dashboard\"}', '2026-05-19 22:20:22'),
(64, 1, '54e6a39c0b728bed8268a2abd8271aa5', 'assistant', 'Bienvenue sur le **Tableau de bord** de FuelMind AI, **admin** !\n\nVous avez un aperçu global de votre station-service, notamment :\n- **Stocks** : Gazole (18 695,0 L), GPL/Autogas (6 500,0 L), Sans Plomb 95 (41 090,0 L), Sans Plomb 98 (54 200,0 L) et Sans Plomb E10 (3 100,0 L)\n- **Pompes** : 4/5 actives\n- **Anomalies** : Aucune vente enregistrée aujourd\'hui et 1 pompe en maintenance\n\nQue souhaitez-vous faire ? \nVoulez-vous **ouvrir une caisse**, **consulter les ventes** ou peut-être **gérer les pompes** ?', NULL, '2026-05-19 22:20:23'),
(65, 1, '05dc71f87ae992a10b5970658227cd8f', 'user', 'salut', NULL, '2026-05-20 07:54:43'),
(66, 1, '05dc71f87ae992a10b5970658227cd8f', 'assistant', '**Bonjour !** Bienvenue dans FuelMind AI, votre logiciel de gestion de station-service. Je suis là pour vous aider à gérer vos opérations quotidiennes.\n\nJe vois que vous êtes connecté en tant qu\'**admin**, ce qui vous donne accès à toutes les fonctionnalités de l\'application.\n\nQu\'est-ce que vous aimeriez faire en premier ? Voulez-vous :\n* Consulter le **Dashboard** pour avoir un aperçu des ventes et des stocks ?\n* Gérer les **Ventes** pour enregistrer une nouvelle transaction ?\n* Ou peut-être configurer les **Paramètres** de l\'application pour personnaliser votre expérience ?', NULL, '2026-05-20 07:54:45'),
(67, 5, '77d0a3d7c214c7b4ea319c7d4e33055a', 'user', 'salut', '{\"page\":\"stock\"}', '2026-05-22 03:40:15'),
(68, 5, '77d0a3d7c214c7b4ea319c7d4e33055a', 'assistant', '**Bonjour kiyotaka**, manager de la station-service. Je vois que vous consultez la page **Stock carburant**. Vous avez une alerte rouge pour le **Sans Plomb 98**, dont le stock est critique avec seulement 200,0 L.\n\nQue souhaitez-vous faire en premier lieu pour gérer cette situation ? Voulez-vous peut-être passer une commande de livraison pour le Sans Plomb 98 ou vérifier les prévisions de ventes pour les prochains jours ?', NULL, '2026-05-22 03:40:17');

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

CREATE TABLE `clients` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `company` varchar(100) DEFAULT NULL,
  `tax_id` varchar(50) DEFAULT NULL,
  `credit_limit` decimal(12,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `clients`
--

INSERT INTO `clients` (`id`, `name`, `phone`, `email`, `address`, `company`, `tax_id`, `credit_limit`, `notes`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'fetra randry', '0387163486', 'fetranirinanomena@gmail.com', 'Fianarantsoa', 'Randry.dev', '', 0.00, '', 1, '2026-05-14 17:26:57', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `client_debts`
--

CREATE TABLE `client_debts` (
  `id` int(10) UNSIGNED NOT NULL,
  `client_id` int(10) UNSIGNED NOT NULL,
  `sale_id` int(10) UNSIGNED DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `amount_paid` decimal(12,2) NOT NULL DEFAULT 0.00,
  `remaining` decimal(12,2) NOT NULL,
  `due_date` date DEFAULT NULL,
  `status` enum('pending','partial','paid','overdue') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `client_payments`
--

CREATE TABLE `client_payments` (
  `id` int(10) UNSIGNED NOT NULL,
  `client_id` int(10) UNSIGNED NOT NULL,
  `debt_id` int(10) UNSIGNED DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_method` varchar(30) NOT NULL DEFAULT 'cash',
  `reference` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `daily_closings`
--

CREATE TABLE `daily_closings` (
  `id` int(10) UNSIGNED NOT NULL,
  `closing_date` date NOT NULL,
  `total_sales` int(11) NOT NULL DEFAULT 0,
  `total_revenue` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_volume` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cash_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `card_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `transfer_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `credit_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `expenses` decimal(12,2) NOT NULL DEFAULT 0.00,
  `profit_estimate` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cash_register_count` int(11) NOT NULL DEFAULT 0,
  `status` enum('open','closed') NOT NULL DEFAULT 'open',
  `notes` text DEFAULT NULL,
  `closed_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `fuel_products`
--

CREATE TABLE `fuel_products` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `unit_price` decimal(10,4) NOT NULL,
  `cost_price` decimal(10,4) NOT NULL,
  `color_hex` varchar(7) DEFAULT '#4880FF',
  `unit` varchar(10) NOT NULL DEFAULT 'L',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `fuel_products`
--

INSERT INTO `fuel_products` (`id`, `code`, `name`, `description`, `unit_price`, `cost_price`, `color_hex`, `unit`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'SP95', 'Sans Plomb 95', 'Essence 95 octanes', 4900.0000, 1.4200, '#4880FF', 'L', 1, '2026-05-07 21:32:53', '2026-05-19 19:28:12'),
(2, 'SP98', 'Sans Plomb 98', 'Essence 98 octanes', 4800.0000, 1.5500, '#8280FF', 'L', 1, '2026-05-07 21:32:53', '2026-05-19 19:28:27'),
(3, 'GAZOLE', 'Gazole', 'Diesel standard', 5000.0000, 4950.0000, '#4880FF', 'L', 1, '2026-05-07 21:32:53', '2026-05-21 22:49:40'),
(4, 'E10', 'Sans Plomb E10', 'Essence + ethanol', 52500.0000, 1.3900, '#FFA756', 'L', 1, '2026-05-07 21:32:53', '2026-05-19 19:28:43'),
(5, 'GPL', 'GPL/Autogas', 'Gaz petrol liquefie', 5200.0000, 0.7200, '#EF3826', 'L', 1, '2026-05-07 21:32:53', '2026-05-19 19:28:04');

-- --------------------------------------------------------

--
-- Structure de la table `logs`
--

CREATE TABLE `logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `module` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `data_before` text DEFAULT NULL,
  `data_after` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `logs`
--

INSERT INTO `logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `user_agent`, `data_before`, `data_after`, `created_at`) VALUES
(1, NULL, 'login_failed', 'auth', 'Tentative échouée pour : randrinomena456@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 12:07:46'),
(2, NULL, 'login_failed', 'auth', 'Tentative échouée pour : randrinomena456@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 12:07:48'),
(3, NULL, 'login_failed', 'auth', 'Tentative échouée pour : randrinomena456@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 12:07:49'),
(4, NULL, 'login_failed', 'auth', 'Tentative échouée pour : randrinomena456@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 12:07:50'),
(5, NULL, 'login_failed', 'auth', 'Tentative échouée pour : randrinomena456@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 12:07:50'),
(6, NULL, 'login_failed', 'auth', 'Tentative échouée pour : randrinomena456@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 12:07:51'),
(7, NULL, 'login_failed', 'auth', 'Tentative échouée pour : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 12:08:15'),
(8, NULL, 'login_failed', 'auth', 'Tentative échouée pour : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 12:08:39'),
(9, 1, 'logout', 'auth', 'Déconnexion : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 12:18:59'),
(10, NULL, 'login_failed', 'auth', 'Tentative échouée pour : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 13:13:06'),
(11, NULL, 'login_failed', 'auth', 'Tentative échouée pour : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 13:13:24'),
(12, NULL, 'login_failed', 'auth', 'Tentative échouée pour : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 13:13:56'),
(13, NULL, 'login_failed', 'auth', 'Tentative échouée pour : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 13:42:53'),
(14, NULL, 'login_failed', 'auth', 'Tentative échouée pour : randrinomena456@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 13:44:00'),
(15, NULL, 'login_failed', 'auth', 'Tentative échouée pour : randrinomena456@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 13:44:07'),
(16, NULL, 'login_failed', 'auth', 'Tentative échouée pour : randrinomena456@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 13:44:10'),
(17, NULL, 'login_failed', 'auth', 'Tentative échouée pour : randrinomena456@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 13:55:13'),
(18, NULL, 'login_failed', 'auth', 'Tentative échouée pour : randrinomena456@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 13:55:16'),
(19, NULL, 'login_failed', 'auth', 'Tentative échouée pour : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 13:55:53'),
(20, NULL, 'login_failed', 'auth', 'Tentative échouée pour : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-09 13:55:59'),
(21, NULL, 'login_failed', 'auth', 'Tentative échouée pour : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-10 01:11:53'),
(22, NULL, 'login_failed', 'auth', 'Tentative échouée pour : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-10 01:20:57'),
(23, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-10 04:44:29'),
(24, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-10 05:44:08'),
(25, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-11 00:36:19'),
(26, 1, 'logout', 'auth', 'Déconnexion : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-11 01:21:43'),
(27, NULL, 'login_failed', 'auth', 'Tentative échouée pour : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-11 01:21:50'),
(28, NULL, 'login_failed', 'auth', 'Tentative échouée pour : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-11 01:21:56'),
(29, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-11 01:22:06'),
(30, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-11 01:39:41'),
(31, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-11 04:57:28'),
(32, 1, 'logout', 'auth', 'Déconnexion : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-11 05:22:39'),
(33, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-11 05:22:46'),
(34, 1, '1', 'fuel_toggle', 'Carburant désactivé : Gazole (ID 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-11 05:23:06'),
(35, 1, '1', 'fuel_toggle', 'Carburant activé : Gazole (ID 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-11 05:23:13'),
(36, 1, 'logout', 'auth', 'Déconnexion : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-11 05:24:27'),
(37, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-11 06:09:38'),
(38, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-11 11:54:37'),
(39, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-14 13:05:47'),
(40, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-14 14:05:51'),
(41, 1, 'client_create', 'client', 'Client #1 créé', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-14 14:26:57'),
(42, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-14 15:06:12'),
(43, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-15 02:04:25'),
(44, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-15 06:24:04'),
(45, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-16 11:57:26'),
(46, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-16 12:58:09'),
(47, 1, 'sale_create', 'Vente #2 créée — ref: SALE-20260516-F8AFF7', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-16 12:58:23'),
(48, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-16 13:58:37'),
(49, 1, 'logout', 'auth', 'Déconnexion : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-16 14:08:50'),
(50, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-16 14:08:52'),
(51, 1, 'logout', 'auth', 'Déconnexion : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-16 14:08:58'),
(52, NULL, 'login_failed', 'auth', 'Tentative échouée pour : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-16 14:09:02'),
(53, NULL, 'login_failed', 'auth', 'Tentative échouée pour : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-16 14:09:05'),
(54, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-16 14:09:09'),
(55, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-16 15:12:12'),
(56, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-17 15:47:31'),
(57, 1, 'sale_create', 'Vente #3 créée — ref: SALE-20260517-8C5E6A', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-17 15:48:57'),
(58, 1, 'stock_movement', 'stock', 'Mouvement #4 — type:in qty:1000L', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-17 15:55:16'),
(59, 1, 'stock_movement', 'stock', 'Mouvement #5 — type:in qty:40000L', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-17 15:55:55'),
(60, 1, 'supplier_delivery', 'supplier', 'Livraison #1 — 50000L', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-17 15:57:37'),
(61, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-19 19:19:30'),
(62, 1, '1', 'fuel_price_update', 'Prix mis à jour : Gazole → 5,000.00 Ar/L', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-19 19:27:53'),
(63, 1, '1', 'fuel_price_update', 'Prix mis à jour : GPL/Autogas → 5,200.00 Ar/L', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-19 19:28:04'),
(64, 1, '1', 'fuel_price_update', 'Prix mis à jour : Sans Plomb 95 → 4,900.00 Ar/L', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-19 19:28:12'),
(65, 1, '1', 'fuel_price_update', 'Prix mis à jour : Sans Plomb 98 → 4,800.00 Ar/L', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-19 19:28:27'),
(66, 1, '1', 'fuel_price_update', 'Prix mis à jour : Sans Plomb E10 → 52,500.00 Ar/L', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-19 19:28:43'),
(67, 1, 'sale_create', 'Vente #4 créée — ref: SALE-20260519-FE4E7F', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-19 19:29:36'),
(68, 1, 'sale_create', 'Vente #5 créée — ref: SALE-20260519-EC716A', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-19 19:30:06'),
(69, 1, 'logout', 'auth', 'Déconnexion : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-19 20:11:56'),
(70, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-19 20:11:59'),
(71, 1, 'logout', 'auth', 'Déconnexion : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-19 20:16:02'),
(72, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-19 20:16:14'),
(73, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-19 20:19:58'),
(74, 1, 'logout', 'auth', 'Déconnexion : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-19 20:39:10'),
(75, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-19 20:39:15'),
(76, 1, 'logout', 'auth', 'Déconnexion : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-19 20:48:27'),
(77, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-19 20:48:31'),
(78, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-20 04:53:55'),
(79, 1, 'logout', 'auth', 'Déconnexion : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-20 04:57:00'),
(80, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-20 05:13:02'),
(81, 1, 'sale_create', 'Vente #6 créée — ref: SALE-20260520-AF2698', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-20 05:13:31'),
(82, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-20 06:22:59'),
(83, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-21 22:44:47'),
(84, 1, 'logout', 'auth', 'Déconnexion : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-21 22:46:09'),
(85, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-21 22:47:55'),
(86, 1, '1', 'fuel_update', 'Carburant modifié : Gazole (ID 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-21 22:49:16'),
(87, 1, '1', 'fuel_toggle', 'Carburant désactivé : Gazole (ID 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-21 22:49:27'),
(88, 1, '1', 'fuel_toggle', 'Carburant activé : Gazole (ID 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-21 22:49:40'),
(89, 1, 'admin_user_create', 'admin', 'Nouvel utilisateur mis à jour : kiyo@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-21 23:04:28'),
(90, 1, 'admin_user_create', 'admin', 'Nouvel utilisateur mis à jour : fetra@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-21 23:19:27'),
(91, 1, 'logout', 'auth', 'Déconnexion : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-21 23:19:45'),
(92, 5, 'login', 'auth', 'Connexion réussie : fetra@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-21 23:19:51'),
(93, 5, 'login', 'auth', 'Connexion réussie : fetra@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-21 23:44:33'),
(94, 5, 'sale_create', 'Vente #7 créée — ref: SALE-20260522-B00CD3', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-21 23:45:15'),
(95, 5, 'sale_create', 'Vente #8 créée — ref: SALE-20260522-35F574', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-21 23:53:55'),
(96, 5, 'sale_create', 'Vente #9 créée — ref: SALE-20260522-A400EC', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-22 00:06:34'),
(97, 5, 'sale_cancel', 'Vente #9 annulée par user #5', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-22 00:20:11'),
(98, 5, 'sale_cancel', 'Vente #7 annulée par user #5', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-22 00:20:41'),
(99, 5, 'admin_verification_failed', 'admin', 'Échec vérification admin pour page utilisateurs', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-22 00:40:33'),
(100, 5, 'logout', 'auth', 'Déconnexion : fetra@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-22 00:41:25'),
(101, 1, 'login', 'auth', 'Connexion réussie : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-22 00:41:29'),
(102, 1, 'logout', 'auth', 'Déconnexion : admin@fuelmind.local', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-22 01:06:40'),
(103, NULL, 'admin_verification_failed', 'auth', 'Échec vérification admin pour inscription', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-22 01:07:00'),
(104, NULL, 'login_failed', 'auth', 'Tentative échouée pour : fetra@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-22 01:10:06'),
(105, 5, 'login', 'auth', 'Connexion réussie : fetra@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', NULL, NULL, '2026-05-22 01:10:15');

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `type` enum('info','warning','danger','success') NOT NULL DEFAULT 'info',
  `title` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `icon` varchar(50) DEFAULT 'bell',
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `title`, `message`, `icon`, `link`, `is_read`, `created_at`) VALUES
(2, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 0.00 L (seuil min : 0.00 L).', 'bell', NULL, 1, '2026-05-21 23:45:32'),
(3, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 0.00 L (seuil min : 0.00 L).', 'bell', NULL, 1, '2026-05-21 23:45:46'),
(4, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:46:55'),
(5, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:47:12'),
(6, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:47:18'),
(7, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:47:22'),
(8, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:47:32'),
(9, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:50:50'),
(10, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:50:57'),
(11, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:50:58'),
(12, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:50:59'),
(13, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:51:01'),
(14, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:51:02'),
(15, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:51:03'),
(16, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:51:03'),
(17, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:51:04'),
(18, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:51:04'),
(19, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:51:05'),
(20, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:51:05'),
(21, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:51:06'),
(22, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:51:07'),
(23, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:51:10'),
(24, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:51:15'),
(25, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:53:10'),
(26, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:53:14'),
(27, NULL, '', 'Stock bas : Sans Plomb 98', 'Le stock de Sans Plomb 98 est à 200.00 L (seuil min : 500.00 L).', 'bell', NULL, 1, '2026-05-21 23:53:55'),
(28, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:53:55'),
(29, NULL, '', 'Stock bas : Sans Plomb 98', 'Le stock de Sans Plomb 98 est à 200.00 L (seuil min : 500.00 L).', 'bell', NULL, 1, '2026-05-21 23:53:58'),
(30, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-21 23:53:58'),
(31, NULL, '', 'Stock bas : Sans Plomb 98', 'Le stock de Sans Plomb 98 est à 200.00 L (seuil min : 500.00 L).', 'bell', NULL, 1, '2026-05-22 00:06:34'),
(32, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-22 00:06:34'),
(33, NULL, '', 'Stock bas : Sans Plomb 98', 'Le stock de Sans Plomb 98 est à 200.00 L (seuil min : 500.00 L).', 'bell', NULL, 1, '2026-05-22 00:06:38'),
(34, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-22 00:06:38'),
(35, NULL, '', 'Stock bas : Sans Plomb 98', 'Le stock de Sans Plomb 98 est à 200.00 L (seuil min : 500.00 L).', 'bell', NULL, 1, '2026-05-22 00:16:31'),
(36, NULL, '', 'Stock bas : Gazole', 'Le stock de Gazole est à 693.00 L (seuil min : 2,000.00 L).', 'bell', NULL, 1, '2026-05-22 00:16:32'),
(37, NULL, '', 'Stock bas : Sans Plomb 98', 'Le stock de Sans Plomb 98 est à 200.00 L (seuil min : 500.00 L).', 'bell', NULL, 1, '2026-05-22 00:40:49');

-- --------------------------------------------------------

--
-- Structure de la table `pumps`
--

CREATE TABLE `pumps` (
  `id` int(10) UNSIGNED NOT NULL,
  `fuel_product_id` int(10) UNSIGNED NOT NULL,
  `number` varchar(10) NOT NULL,
  `label` varchar(100) NOT NULL,
  `status` enum('active','inactive','maintenance') NOT NULL DEFAULT 'active',
  `total_volume` decimal(15,4) NOT NULL DEFAULT 0.0000,
  `last_reset` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `pumps`
--

INSERT INTO `pumps` (`id`, `fuel_product_id`, `number`, `label`, `status`, `total_volume`, `last_reset`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, '1', 'Pompe 1 - SP95', 'active', 0.0000, NULL, '', '2026-05-07 21:36:47', '2026-05-22 01:45:46'),
(2, 1, '2', 'Pompe 2 - SP95', 'active', 0.0000, NULL, '', '2026-05-07 21:36:47', '2026-05-17 19:01:20'),
(3, 3, '3', 'Pompe 3 - Gazole', 'active', 0.0000, NULL, '', '2026-05-07 21:36:47', '2026-05-17 19:01:26'),
(4, 3, '4', 'Pompe 4 - Gazole', 'active', 0.0000, NULL, '', '2026-05-07 21:36:47', '2026-05-17 19:01:39'),
(5, 2, '5', 'Pompe 5 - SP98', 'active', 0.0000, NULL, '', '2026-05-07 21:36:47', '2026-05-17 19:01:46');

-- --------------------------------------------------------

--
-- Structure de la table `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `label` varchar(100) NOT NULL,
  `permissions` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `roles`
--

INSERT INTO `roles` (`id`, `name`, `label`, `permissions`, `created_at`) VALUES
(1, 'admin', 'Administrateur', '{\"all\": true}', '2026-05-07 21:32:53'),
(2, 'manager', 'Responsable', '{\"dashboard\":true,\"sales\":true,\"stock\":true}', '2026-05-07 21:32:53'),
(3, 'cashier', 'Caissier', '{\"dashboard\":true,\"sales\":true,\"cash\":true}', '2026-05-07 21:32:53');

-- --------------------------------------------------------

--
-- Structure de la table `sales`
--

CREATE TABLE `sales` (
  `id` int(10) UNSIGNED NOT NULL,
  `reference` varchar(30) NOT NULL,
  `pump_id` int(10) UNSIGNED NOT NULL,
  `fuel_product_id` int(10) UNSIGNED NOT NULL,
  `cash_register_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `volume_liters` decimal(10,4) NOT NULL,
  `unit_price` decimal(10,4) NOT NULL,
  `total_amount` decimal(12,2) NOT NULL,
  `payment_method` enum('cash','card','voucher','mobile') NOT NULL DEFAULT 'cash',
  `client_name` varchar(100) DEFAULT NULL,
  `client_plate` varchar(20) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('completed','cancelled') NOT NULL DEFAULT 'completed',
  `sold_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `sales`
--

INSERT INTO `sales` (`id`, `reference`, `pump_id`, `fuel_product_id`, `cash_register_id`, `user_id`, `volume_liters`, `unit_price`, `total_amount`, `payment_method`, `client_name`, `client_plate`, `notes`, `status`, `sold_at`, `created_at`, `updated_at`) VALUES
(1, 'SALE-20260516-DADEE6', 1, 1, NULL, 1, 10.0000, 15.5000, 155.00, 'cash', NULL, NULL, 'Test CLI', 'completed', '2026-05-16 12:54:37', '2026-05-16 12:54:37', NULL),
(2, 'SALE-20260516-F8AFF7', 3, 3, NULL, 1, 5.0000, 1.6800, 8.40, 'cash', NULL, NULL, '', 'completed', '2026-05-16 12:58:23', '2026-05-16 12:58:23', NULL),
(3, 'SALE-20260517-8C5E6A', 1, 1, NULL, 1, 12400.0000, 1.7500, 21700.00, 'card', NULL, NULL, '', 'completed', '2026-05-17 15:48:56', '2026-05-17 15:48:56', NULL),
(4, 'SALE-20260519-FE4E7F', 2, 1, NULL, 1, 12000.0000, 4900.0000, 58800000.00, 'cash', NULL, NULL, '', 'completed', '2026-05-19 19:29:35', '2026-05-19 19:29:35', NULL),
(5, 'SALE-20260519-EC716A', 5, 2, NULL, 1, 40000.0000, 4800.0000, 192000000.00, 'cash', NULL, NULL, '', 'completed', '2026-05-19 19:30:06', '2026-05-19 19:30:06', NULL),
(6, 'SALE-20260520-AF2698', 3, 3, NULL, 1, 2.0000, 5000.0000, 10000.00, 'cash', NULL, NULL, '', 'completed', '2026-05-20 05:13:30', '2026-05-20 05:13:30', NULL),
(7, 'SALE-20260522-B00CD3', 3, 3, NULL, 5, 18000.0000, 5000.0000, 90000000.00, 'card', NULL, NULL, '', 'cancelled', '2026-05-21 23:45:15', '2026-05-21 23:45:15', '2026-05-22 03:20:41'),
(8, 'SALE-20260522-35F574', 5, 2, NULL, 5, 14000.0000, 4800.0000, 67200000.00, 'cash', NULL, NULL, '', 'completed', '2026-05-21 23:53:55', '2026-05-21 23:53:55', NULL),
(9, 'SALE-20260522-A400EC', 1, 1, NULL, 5, 10.0000, 4900.0000, 49000.00, 'cash', NULL, NULL, '', 'cancelled', '2026-05-22 00:06:34', '2026-05-22 00:06:34', '2026-05-22 03:20:11');

-- --------------------------------------------------------

--
-- Structure de la table `stock_levels`
--

CREATE TABLE `stock_levels` (
  `id` int(10) UNSIGNED NOT NULL,
  `fuel_product_id` int(10) UNSIGNED NOT NULL,
  `current_stock` decimal(12,4) NOT NULL DEFAULT 0.0000,
  `min_threshold` decimal(12,4) NOT NULL DEFAULT 500.0000,
  `max_capacity` decimal(12,4) NOT NULL DEFAULT 50000.0000,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `stock_levels`
--

INSERT INTO `stock_levels` (`id`, `fuel_product_id`, `current_stock`, `min_threshold`, `max_capacity`, `updated_at`) VALUES
(1, 1, 29090.0000, 1000.0000, 30000.0000, '2026-05-22 00:20:11'),
(2, 2, 200.0000, 500.0000, 15000.0000, '2026-05-21 23:53:55'),
(3, 3, 18693.0000, 2000.0000, 50000.0000, '2026-05-22 00:20:41'),
(4, 4, 3100.0000, 800.0000, 20000.0000, '2026-05-07 21:32:53'),
(5, 5, 6500.0000, 500.0000, 10000.0000, '2026-05-07 21:32:53');

-- --------------------------------------------------------

--
-- Structure de la table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` int(10) UNSIGNED NOT NULL,
  `fuel_product_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `type` enum('in','out','adjustment') NOT NULL,
  `quantity_liters` decimal(12,4) NOT NULL,
  `stock_before` decimal(12,4) NOT NULL,
  `stock_after` decimal(12,4) NOT NULL,
  `unit_cost` decimal(10,4) DEFAULT NULL,
  `reference` varchar(100) DEFAULT NULL,
  `sale_id` int(10) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `moved_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `fuel_product_id`, `user_id`, `type`, `quantity_liters`, `stock_before`, `stock_after`, `unit_cost`, `reference`, `sale_id`, `notes`, `moved_at`, `created_at`) VALUES
(1, 1, 1, 'out', 10.0000, 0.0000, 0.0000, NULL, 'SALE-20260516-DADEE6', NULL, NULL, '2026-05-16 12:54:37', '2026-05-16 12:54:37'),
(2, 3, 1, 'out', 5.0000, 0.0000, 0.0000, NULL, 'SALE-20260516-F8AFF7', NULL, NULL, '2026-05-16 12:58:23', '2026-05-16 12:58:23'),
(3, 1, 1, 'out', 12400.0000, 0.0000, 0.0000, NULL, 'SALE-20260517-8C5E6A', NULL, NULL, '2026-05-17 15:48:56', '2026-05-17 15:48:56'),
(4, 1, 1, 'in', 1000.0000, 0.0000, 0.0000, NULL, '12045', NULL, 'livraison de sans plomb 95', '2026-05-17 15:55:15', '2026-05-17 15:55:15'),
(5, 1, 1, 'in', 40000.0000, 0.0000, 0.0000, NULL, '12356', NULL, 'livraison de sans plomb 95', '2026-05-17 15:55:55', '2026-05-17 15:55:55'),
(6, 2, 1, 'in', 50000.0000, 0.0000, 0.0000, NULL, '5548', NULL, 'Livraison fournisseur #1', '2026-05-17 15:57:36', '2026-05-17 15:57:36'),
(7, 1, 1, 'out', 12000.0000, 0.0000, 0.0000, NULL, 'SALE-20260519-FE4E7F', NULL, NULL, '2026-05-19 19:29:36', '2026-05-19 19:29:36'),
(8, 2, 1, 'out', 40000.0000, 0.0000, 0.0000, NULL, 'SALE-20260519-EC716A', NULL, NULL, '2026-05-19 19:30:06', '2026-05-19 19:30:06'),
(9, 3, 1, 'out', 2.0000, 0.0000, 0.0000, NULL, 'SALE-20260520-AF2698', NULL, NULL, '2026-05-20 05:13:31', '2026-05-20 05:13:31'),
(10, 3, 5, 'out', 18000.0000, 0.0000, 0.0000, NULL, 'SALE-20260522-B00CD3', NULL, NULL, '2026-05-21 23:45:15', '2026-05-21 23:45:15'),
(11, 2, 5, 'out', 14000.0000, 0.0000, 0.0000, NULL, 'SALE-20260522-35F574', NULL, NULL, '2026-05-21 23:53:55', '2026-05-21 23:53:55'),
(12, 1, 5, 'out', 10.0000, 0.0000, 0.0000, NULL, 'SALE-20260522-A400EC', NULL, NULL, '2026-05-22 00:06:34', '2026-05-22 00:06:34'),
(13, 1, 5, 'in', 10.0000, 0.0000, 0.0000, NULL, 'ANNUL-SALE-20260522-A400EC', NULL, NULL, '2026-05-22 00:20:11', '2026-05-22 00:20:11'),
(14, 3, 5, 'in', 18000.0000, 0.0000, 0.0000, NULL, 'ANNUL-SALE-20260522-B00CD3', NULL, NULL, '2026-05-22 00:20:41', '2026-05-22 00:20:41');

-- --------------------------------------------------------

--
-- Structure de la table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `contact_name` varchar(100) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `tax_id` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `contact_name`, `phone`, `email`, `address`, `tax_id`, `notes`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'kiyotaka', 'ayanokojy', '0387163486', 'fetranirinanomena@gmail.com', 'Fianarantsoa', '022115133', 'forniseur sans plomb', 1, '2026-05-17 18:53:59', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `supplier_deliveries`
--

CREATE TABLE `supplier_deliveries` (
  `id` int(10) UNSIGNED NOT NULL,
  `supplier_id` int(10) UNSIGNED NOT NULL,
  `fuel_product_id` int(10) UNSIGNED NOT NULL,
  `reference` varchar(100) NOT NULL,
  `quantity_liters` decimal(12,3) NOT NULL,
  `unit_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `invoice_number` varchar(100) DEFAULT NULL,
  `delivery_date` date NOT NULL,
  `status` enum('pending','completed','cancelled') NOT NULL DEFAULT 'completed',
  `notes` text DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `supplier_deliveries`
--

INSERT INTO `supplier_deliveries` (`id`, `supplier_id`, `fuel_product_id`, `reference`, `quantity_liters`, `unit_cost`, `total_cost`, `invoice_number`, `delivery_date`, `status`, `notes`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 1, 2, '5548', 50000.000, 1.89, 94500.00, '85656', '2026-05-17', 'completed', '', 1, '2026-05-17 18:57:36', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `password`, `avatar`, `phone`, `is_active`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 1, 'admin', 'admin@fuelmind.local', '$2y$10$rJxzHqFHzo6WIg9ygKDBVeiulTuxls.VwCFPFeMqbfEiKm1SZISta', NULL, NULL, 1, '2026-05-22 03:41:29', '2026-05-07 21:36:46', '2026-05-22 03:41:29'),
(5, 2, 'kiyotaka', 'fetra@gmail.com', '$2y$12$nmamLmqFQ1ZwUKh6zNWl4.O0JcD55O3TB8G/OuVTazdxqaQC6wnjC', 'assets/uploads/avatars/avatar_8941733195971c01.png', '0387163486', 1, '2026-05-22 04:10:15', '2026-05-22 02:19:26', '2026-05-22 04:10:15');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `ai_reports`
--
ALTER TABLE `ai_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_report_user` (`user_id`);

--
-- Index pour la table `cash_operations`
--
ALTER TABLE `cash_operations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cash_register_id` (`cash_register_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `cash_registers`
--
ALTER TABLE `cash_registers`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `chatbot_conversations`
--
ALTER TABLE `chatbot_conversations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `client_debts`
--
ALTER TABLE `client_debts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `sale_id` (`sale_id`);

--
-- Index pour la table `client_payments`
--
ALTER TABLE `client_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `debt_id` (`debt_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `daily_closings`
--
ALTER TABLE `daily_closings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `closing_date` (`closing_date`),
  ADD KEY `closed_by` (`closed_by`);

--
-- Index pour la table `fuel_products`
--
ALTER TABLE `fuel_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_fuel_code` (`code`);

--
-- Index pour la table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_log_user` (`user_id`),
  ADD KEY `idx_log_module` (`module`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notif_user` (`user_id`);

--
-- Index pour la table `pumps`
--
ALTER TABLE `pumps`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_pump_number` (`number`);

--
-- Index pour la table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_role_name` (`name`);

--
-- Index pour la table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_sale_reference` (`reference`),
  ADD KEY `fk_sale_pump` (`pump_id`),
  ADD KEY `fk_sale_fuel` (`fuel_product_id`),
  ADD KEY `fk_sale_register` (`cash_register_id`),
  ADD KEY `fk_sale_user` (`user_id`);

--
-- Index pour la table `stock_levels`
--
ALTER TABLE `stock_levels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_stock_fuel` (`fuel_product_id`);

--
-- Index pour la table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_stock_fuel` (`fuel_product_id`),
  ADD KEY `fk_stock_user` (`user_id`),
  ADD KEY `fk_stock_sale` (`sale_id`);

--
-- Index pour la table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `supplier_deliveries`
--
ALTER TABLE `supplier_deliveries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_id` (`supplier_id`),
  ADD KEY `fuel_product_id` (`fuel_product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_user_email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `ai_reports`
--
ALTER TABLE `ai_reports`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `cash_operations`
--
ALTER TABLE `cash_operations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `cash_registers`
--
ALTER TABLE `cash_registers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `chatbot_conversations`
--
ALTER TABLE `chatbot_conversations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT pour la table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `client_debts`
--
ALTER TABLE `client_debts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `client_payments`
--
ALTER TABLE `client_payments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `daily_closings`
--
ALTER TABLE `daily_closings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `fuel_products`
--
ALTER TABLE `fuel_products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT pour la table `pumps`
--
ALTER TABLE `pumps`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `stock_levels`
--
ALTER TABLE `stock_levels`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `supplier_deliveries`
--
ALTER TABLE `supplier_deliveries`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `ai_reports`
--
ALTER TABLE `ai_reports`
  ADD CONSTRAINT `fk_report_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `cash_operations`
--
ALTER TABLE `cash_operations`
  ADD CONSTRAINT `cash_operations_ibfk_1` FOREIGN KEY (`cash_register_id`) REFERENCES `cash_registers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cash_operations_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `chatbot_conversations`
--
ALTER TABLE `chatbot_conversations`
  ADD CONSTRAINT `chatbot_conversations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `client_debts`
--
ALTER TABLE `client_debts`
  ADD CONSTRAINT `client_debts_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `client_debts_ibfk_2` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `client_payments`
--
ALTER TABLE `client_payments`
  ADD CONSTRAINT `client_payments_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `client_payments_ibfk_2` FOREIGN KEY (`debt_id`) REFERENCES `client_debts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `client_payments_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `daily_closings`
--
ALTER TABLE `daily_closings`
  ADD CONSTRAINT `daily_closings_ibfk_1` FOREIGN KEY (`closed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `fk_sale_fuel` FOREIGN KEY (`fuel_product_id`) REFERENCES `fuel_products` (`id`),
  ADD CONSTRAINT `fk_sale_pump` FOREIGN KEY (`pump_id`) REFERENCES `pumps` (`id`),
  ADD CONSTRAINT `fk_sale_register` FOREIGN KEY (`cash_register_id`) REFERENCES `cash_registers` (`id`),
  ADD CONSTRAINT `fk_sale_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `stock_levels`
--
ALTER TABLE `stock_levels`
  ADD CONSTRAINT `fk_stocklevel_fuel` FOREIGN KEY (`fuel_product_id`) REFERENCES `fuel_products` (`id`);

--
-- Contraintes pour la table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `fk_stock_fuel` FOREIGN KEY (`fuel_product_id`) REFERENCES `fuel_products` (`id`),
  ADD CONSTRAINT `fk_stock_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`),
  ADD CONSTRAINT `fk_stock_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `supplier_deliveries`
--
ALTER TABLE `supplier_deliveries`
  ADD CONSTRAINT `supplier_deliveries_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`),
  ADD CONSTRAINT `supplier_deliveries_ibfk_2` FOREIGN KEY (`fuel_product_id`) REFERENCES `fuel_products` (`id`),
  ADD CONSTRAINT `supplier_deliveries_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
