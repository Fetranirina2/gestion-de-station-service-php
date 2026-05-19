/**
 * CHATBOT WIDGET FLOTTANT — FuelMind AI
 * À placer dans : assets/js/chatbot_widget.js
 *
 * Dépendances : aucune (vanilla JS)
 * Backend attendu :
 *   POST index.php?page=chatbot&action=ask  { message, page }
 *   GET  index.php?page=chatbot&action=suggest&page=X
 *   GET  index.php?page=chatbot&action=clearAjax
 */

(function () {
    'use strict';

    /* ── Config ─────────────────────────────────────────────── */
    const BASE_URL   = 'index.php';
    const BOT_NAME   = 'Assistant FuelMind';
    const BOT_EMOJI  = '⛽';
    const USER_EMOJI = '👤';
    const STORAGE_KEY = 'cw_open';          // se souvient si ouvert

    /* ── État ───────────────────────────────────────────────── */
    let isOpen    = false;
    let isTyping  = false;
    let msgCount  = 0;
    let currentPage = '';

    /* ── DOM refs ────────────────────────────────────────────── */
    const widget      = document.getElementById('cw-widget');
    const toggle      = document.getElementById('cw-toggle');
    const badge       = document.getElementById('cw-badge');
    const messages    = document.getElementById('cw-messages');
    const input       = document.getElementById('cw-input');
    const sendBtn     = document.getElementById('cw-send');
    const suggestions = document.getElementById('cw-suggestions');
    const clearBtn    = document.getElementById('cw-clear-btn');

    if (!widget) return; // Guard si le widget n'est pas dans la page

    /* ── Utilitaires ─────────────────────────────────────────── */

    /** Convertit le Markdown basique en HTML sûr */
    function mdToHtml(text) {
        return text
            .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
            .replace(/\*(.+?)\*/g, '<em>$1</em>')
            .replace(/`(.+?)`/g, '<code>$1</code>')
            .replace(/^#{1,3}\s+(.+)$/gm, '<strong>$1</strong>')
            .replace(/^[-•]\s+(.+)$/gm, '• $1')
            .replace(/\n{2,}/g, '</p><p>')
            .replace(/\n/g, '<br>')
            .replace(/^(.+)$/, '<p>$1</p>');
    }

    function formatTime(d) {
        d = d || new Date();
        return d.toLocaleTimeString('fr-FR', { hour:'2-digit', minute:'2-digit' });
    }

    function scrollBottom() {
        messages.scrollTo({ top: messages.scrollHeight, behavior: 'smooth' });
    }

    function getCurrentPage() {
        const params = new URLSearchParams(window.location.search);
        return params.get('page') || '';
    }

    /* ── Toggle ──────────────────────────────────────────────── */

    function openWidget() {
        isOpen = true;
        widget.classList.add('open');
        toggle.classList.add('open');
        badge.classList.add('hidden');
        input.focus();
        sessionStorage.setItem(STORAGE_KEY, '1');
        currentPage = getCurrentPage();
        // Charger les suggestions si pas encore de messages
        if (messages.children.length === 0) {
            addWelcomeMessage();
            loadSuggestions(currentPage);
        }
        setTimeout(scrollBottom, 100);
    }

    function closeWidget() {
        isOpen = false;
        widget.classList.remove('open');
        toggle.classList.remove('open');
        sessionStorage.removeItem(STORAGE_KEY);
    }

    toggle.addEventListener('click', () => isOpen ? closeWidget() : openWidget());

    // ── Re-ouvrir si était ouvert avant rechargement
    if (sessionStorage.getItem(STORAGE_KEY)) openWidget();

    /* ── Messages ────────────────────────────────────────────── */

    function addWelcomeMessage() {
        const name = document.body.dataset.userName || '';
        const greeting = name ? `Bonjour **${name}** ! 👋` : 'Bonjour ! 👋';
        addBotMessage(`${greeting}\n\nJe suis votre assistant **FuelMind AI**. Je peux vous aider avec :\n\n- 📊 Ventes & Rapports\n- 📦 Stocks & Livraisons\n- ⛽ Pompes & Produits\n- 👥 Clients & Fournisseurs\n- 💰 Caisse\n\nPosez votre question !`);
    }

    function addBotMessage(text) {
        removePreviousTyping();
        const div = document.createElement('div');
        div.className = 'cw-msg bot';
        div.innerHTML = `
            <div class="cw-msg-avatar">${BOT_EMOJI}</div>
            <div>
                <div class="cw-bubble">${mdToHtml(text)}</div>
                <div class="cw-time">${formatTime()}</div>
            </div>`;
        messages.appendChild(div);
        scrollBottom();
        return div;
    }

    function addUserMessage(text) {
        hideSuggestions();
        const div = document.createElement('div');
        div.className = 'cw-msg user';
        div.innerHTML = `
            <div class="cw-msg-avatar">${USER_EMOJI}</div>
            <div>
                <div class="cw-bubble">${text.replace(/</g,'&lt;')}</div>
                <div class="cw-time">${formatTime()}</div>
            </div>`;
        messages.appendChild(div);
        scrollBottom();

        // Badge si fermé
        if (!isOpen) {
            msgCount++;
            badge.textContent = msgCount > 9 ? '9+' : msgCount;
            badge.classList.remove('hidden');
        }
    }

    function showTyping() {
        removePreviousTyping();
        isTyping = true;
        const div = document.createElement('div');
        div.className = 'cw-msg bot cw-typing';
        div.id = 'cw-typing-msg';
        div.innerHTML = `
            <div class="cw-msg-avatar">${BOT_EMOJI}</div>
            <div class="cw-bubble">
                <div class="cw-typing-dots"><span></span><span></span><span></span></div>
            </div>`;
        messages.appendChild(div);
        scrollBottom();
    }

    function removePreviousTyping() {
        isTyping = false;
        const existing = document.getElementById('cw-typing-msg');
        if (existing) existing.remove();
    }

    /* ── Suggestions ─────────────────────────────────────────── */

    function hideSuggestions() {
        suggestions.style.display = 'none';
    }

    function loadSuggestions(page) {
        fetch(`${BASE_URL}?page=chatbot&action=suggest&page=${encodeURIComponent(page)}`)
            .then(r => r.json())
            .then(data => {
                if (!data.success || !data.suggestions) return;
                renderSuggestions(data.suggestions.slice(0, 4));
            })
            .catch(() => {
                // Fallback suggestions
                renderSuggestions(['📊 Ventes du jour', '📦 État des stocks', '⛽ Pompes', '❓ Aide']);
            });
    }

    function renderSuggestions(items) {
        suggestions.innerHTML = '';
        suggestions.style.display = 'flex';
        items.forEach(text => {
            const btn = document.createElement('button');
            btn.className = 'cw-chip';
            btn.textContent = text;
            btn.addEventListener('click', () => {
                input.value = text;
                send();
            });
            suggestions.appendChild(btn);
        });
    }

    /* ── Envoi ───────────────────────────────────────────────── */

    async function send() {
        const msg = input.value.trim();
        if (!msg || isTyping) return;

        input.value = '';
        input.style.height = 'auto';
        sendBtn.disabled = true;

        addUserMessage(msg);
        showTyping();

        const formData = new FormData();
        formData.append('message', msg);
        formData.append('page', currentPage);

        try {
            const res  = await fetch(`${BASE_URL}?page=chatbot&action=ask`, {
                method: 'POST',
                body: formData,
            });
            const data = await res.json();

            if (data.success && data.response) {
                addBotMessage(data.response);
            } else {
                addBotMessage("🤖 Désolé, je n'ai pas pu répondre. Réessayez.");
            }
        } catch (err) {
            addBotMessage("🌐 Erreur réseau. Vérifiez votre connexion.");
        } finally {
            sendBtn.disabled = false;
            input.focus();
            // Recharger les suggestions après une réponse
            setTimeout(() => loadSuggestions(currentPage), 800);
        }
    }

    /* ── Effacer la conversation ─────────────────────────────── */

    clearBtn.addEventListener('click', () => {
        if (!confirm('Effacer la conversation ?')) return;
        fetch(`${BASE_URL}?page=chatbot&action=clearAjax`)
            .then(() => {
                messages.innerHTML = '';
                addWelcomeMessage();
                loadSuggestions(currentPage);
            });
    });

    /* ── Input events ────────────────────────────────────────── */

    sendBtn.addEventListener('click', send);

    input.addEventListener('keydown', e => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            send();
        }
    });

    // Auto-resize textarea
    input.addEventListener('input', () => {
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 80) + 'px';
    });

    /* ── Fermer si clic en dehors ────────────────────────────── */
    document.addEventListener('click', e => {
        if (isOpen && !widget.contains(e.target) && !toggle.contains(e.target)) {
            closeWidget();
        }
    });

})();