<button id="cw-toggle" aria-label="Ouvrir l'assistant" title="Assistant FuelMind AI">
    <svg class="cw-icon-chat" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
    </svg>
    <svg class="cw-icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round">
        <line x1="18" y1="6" x2="6" y2="18"/>
        <line x1="6" y1="6" x2="18" y2="18"/>
    </svg>
    <span id="cw-badge" class="hidden">1</span>
</button>

<div id="cw-widget" role="dialog" aria-label="Assistant FuelMind AI" aria-hidden="true">

    <div id="cw-header">
        <div class="cw-avatar">⛽</div>
        <div class="cw-header-info">
            <div class="cw-header-name">FuelMind AI</div>
            <div class="cw-header-status">
                <span class="cw-dot"></span>
                <span class="cw-status-text">En ligne</span>
                <span class="cw-groq-badge">Assistant commercial</span>
            </div>
        </div>
        <button id="cw-clear-btn" title="Effacer la conversation">🗑 Effacer</button>
    </div>

    <div id="cw-messages" aria-live="polite" aria-label="Messages du chatbot">
    </div>

    <div id="cw-suggestions">
    </div>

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
