(function () {
    'use strict';

    const BOT_NAME   = 'FuelMind AI';
    const BOT_EMOJI  = '⛽';
    const USER_EMOJI = '👤';
    const STORAGE_KEY = 'cw_visitor_open';
    const BASE_URL   = 'index.php';

    let isOpen   = false;
    let isTyping = false;
    let msgCount = 0;

    const widget      = document.getElementById('cw-widget');
    const toggle      = document.getElementById('cw-toggle');
    const badge       = document.getElementById('cw-badge');
    const messages    = document.getElementById('cw-messages');
    const input       = document.getElementById('cw-input');
    const sendBtn     = document.getElementById('cw-send');
    const suggestions = document.getElementById('cw-suggestions');
    const clearBtn    = document.getElementById('cw-clear-btn');

    if (!widget) return;

    function scrollBottom() {
        messages.scrollTo({ top: messages.scrollHeight, behavior: 'smooth' });
    }

    function formatTime(d) {
        d = d || new Date();
        return d.toLocaleTimeString('fr-FR', { hour:'2-digit', minute:'2-digit' });
    }

    function openWidget() {
        isOpen = true;
        widget.classList.add('open');
        toggle.classList.add('open');
        badge.classList.add('hidden');
        input.focus();
        sessionStorage.setItem(STORAGE_KEY, '1');
        if (messages.children.length === 0) {
            addWelcomeMessage();
            loadVisitorSuggestions();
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

    if (sessionStorage.getItem(STORAGE_KEY)) openWidget();

    function addWelcomeMessage() {
        addBotMessage(
            '👋 **Bienvenue sur FuelMind AI** !\n\nJe suis votre assistant commercial. Je peux vous renseigner sur :\n\n' +
            '💡 **L\'application** — fonctionnalités, gratuité\n' +
            '⚙️ **Modules** — dashboard, ventes, stocks, IA\n' +
            '🔧 **Technologies** — PHP, Groq AI, sécurité\n' +
            '🚀 **Démarrage** — inscription rapide\n\n' +
            'Posez-moi votre question !'
        );
    }

    function addBotMessage(text) {
        removeTyping();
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
        if (!isOpen) {
            msgCount++;
            badge.textContent = msgCount > 9 ? '9+' : msgCount;
            badge.classList.remove('hidden');
        }
    }

    function showTyping() {
        removeTyping();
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

    function removeTyping() {
        isTyping = false;
        const el = document.getElementById('cw-typing-msg');
        if (el) el.remove();
    }

    function hideSuggestions() {
        suggestions.style.display = 'none';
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

    function loadVisitorSuggestions() {
        fetch(BASE_URL + '?page=visitor_chatbot&action=suggest')
            .then(r => r.json())
            .then(data => {
                if (data.success && data.suggestions) {
                    renderSuggestions(data.suggestions.slice(0, 4));
                }
            })
            .catch(() => {
                renderSuggestions([
                    '💡 Qu\'est-ce que FuelMind AI ?',
                    '💰 Combien ça coûte ?',
                    '⚙️ Quelles fonctionnalités ?',
                    '🚀 Comment démarrer ?'
                ]);
            });
    }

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

        try {
            const res = await fetch(BASE_URL + '?page=visitor_chatbot&action=ask', {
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
            setTimeout(() => loadVisitorSuggestions(), 800);
        }
    }

    sendBtn.addEventListener('click', send);

    input.addEventListener('keydown', e => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            send();
        }
    });

    input.addEventListener('input', () => {
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 80) + 'px';
    });

    clearBtn.addEventListener('click', () => {
        if (!confirm('Effacer la conversation ?')) return;
        messages.innerHTML = '';
        addWelcomeMessage();
        loadVisitorSuggestions();
    });

    document.addEventListener('click', e => {
        if (isOpen && !widget.contains(e.target) && !toggle.contains(e.target)) {
            closeWidget();
        }
    });
})();
