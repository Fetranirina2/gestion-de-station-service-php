<?php
/**
 * CHATBOT WIDGET FLOTTANT — FuelMind AI
 * À inclure dans : views/layout/footer.php
 *
 * Ce fichier contient le HTML du widget flottant.
 * Il est affiché uniquement si l'utilisateur est connecté.
 *
 * Prérequis dans footer.php (avant ce include) :
 *   <link rel="stylesheet" href="assets/css/chatbot_widget.css">
 *
 * Prérequis à la fin du footer (après ce include) :
 *   <script src="assets/js/chatbot_widget.js"></script>
 */

// Afficher uniquement si connecté
if (!isset($_SESSION['user_id'])) return;

$userName = htmlspecialchars($_SESSION['user_name'] ?? '', ENT_QUOTES, 'UTF-8');
$userRole = htmlspecialchars($_SESSION['user_role'] ?? 'employé', ENT_QUOTES, 'UTF-8');
?>

<!-- ╔══════════════════════════════════════════╗ -->
<!-- ║  CHATBOT WIDGET FLOTTANT — FuelMind AI  ║ -->
<!-- ╚══════════════════════════════════════════╝ -->

<!-- Transmet le nom d'utilisateur au JS -->
<body data-user-name="<?= $userName ?>">

<!-- Bouton flottant -->
<button id="cw-toggle" aria-label="Ouvrir l'assistant IA" title="Assistant FuelMind AI">
    <!-- Icône chat -->
    <svg class="cw-icon-chat" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
    </svg>
    <!-- Icône fermer -->
    <svg class="cw-icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round">
        <line x1="18" y1="6" x2="6" y2="18"/>
        <line x1="6" y1="6" x2="18" y2="18"/>
    </svg>
    <!-- Badge notification -->
    <span id="cw-badge" class="hidden">1</span>
</button>

<!-- Widget chat -->
<div id="cw-widget" role="dialog" aria-label="Chatbot FuelMind AI" aria-hidden="true">

    <!-- Header -->
    <div id="cw-header">
        <div class="cw-avatar">⛽</div>
        <div class="cw-header-info">
            <div class="cw-header-name">Assistant FuelMind AI</div>
            <div class="cw-header-status">
                <span class="cw-dot"></span>
                <span class="cw-status-text">En ligne</span>
                <span class="cw-groq-badge">Propulsé par Groq AI</span>
            </div>
        </div>
        <button id="cw-clear-btn" title="Effacer la conversation">
            🗑 Effacer
        </button>
    </div>

    <!-- Zone de messages -->
    <div id="cw-messages" aria-live="polite" aria-label="Messages du chatbot">
        <!-- Les messages sont injectés dynamiquement par chatbot_widget.js -->
    </div>

    <!-- Suggestions rapides -->
    <div id="cw-suggestions">
        <!-- Chargées dynamiquement selon la page active -->
    </div>

    <!-- Zone de saisie -->
    <div id="cw-input-area">
        <textarea
            id="cw-input"
            placeholder="Posez votre question…"
            rows="1"
            autocomplete="off"
            aria-label="Votre message"
            maxlength="500"
        ></textarea>
        <button id="cw-send" aria-label="Envoyer" title="Envoyer (Entrée)">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="22" y1="2" x2="11" y2="13"/>
                <polygon points="22 2 15 22 11 13 2 9 22 2"/>
            </svg>
        </button>
    </div>

</div>
<!-- ══ FIN CHATBOT WIDGET ══════════════════════════════════ -->