<?php
$userName = explode(' ', $_SESSION['user_name'] ?? 'Utilisateur')[0];
$csrf = $_SESSION['csrf_token'] ?? '';
?>
<div class="chatbot-page">
    <div class="page-header">
        <div>
            <h1 class="page-title"><i class="fa fa-comment-dots"></i> Chatbot IA</h1>
            <p class="page-subtitle"><?= __('Assistant virtuel pour l\'aide à l\'utilisation') ?></p>
        </div>
        <div class="page-actions">
            <a href="?page=chatbot&action=clear" class="btn btn-sm btn-outline" onclick="return confirm('<?= e(__('Effacer toute la conversation ?')) ?>')">
                <i class="fa fa-trash-can"></i> <?= __('Effacer') ?>
            </a>
        </div>
    </div>

    <div class="chatbot-container">
        <div class="chatbot-messages" id="chatMessages">
            <?php if (empty($history)): ?>
            <div class="chat-welcome">
                <div class="chat-welcome-icon">💬</div>
                <h3><?= sprintf(__('Bonjour %s !'), e($userName)) ?></h3>
                <p><?= __('Je suis l\'assistant FuelMind AI. Posez-moi des questions sur l\'application :') ?></p>
                <div class="chat-suggestions">
                    <button class="suggestion-chip" data-msg="<?= e(__('Comment enregistrer une vente ?')) ?>"><?= __('💳 Enregistrer une vente') ?></button>
                    <button class="suggestion-chip" data-msg="<?= e(__('Quel est l\'état des stocks ?')) ?>"><?= __('📦 État des stocks') ?></button>
                    <button class="suggestion-chip" data-msg="<?= e(__('Comment gérer les clients ?')) ?>"><?= __('👥 Gérer les clients') ?></button>
                    <button class="suggestion-chip" data-msg="<?= e(__('Ventes du jour')) ?>"><?= __('📊 Ventes du jour') ?></button>
                    <button class="suggestion-chip" data-msg="<?= e(__('Comment fonctionne la caisse ?')) ?>"><?= __('💰 La caisse') ?></button>
                    <button class="suggestion-chip" data-msg="<?= e(__('Ventes du mois')) ?>"><?= __('📆 Ventes du mois') ?></button>
                </div>
            </div>
            <?php else: ?>
                <?php foreach ($history as $msg):
                    $isUser = $msg['role'] === 'user';
                ?>
                <div class="chat-message <?= $isUser ? 'chat-message-user' : 'chat-message-assistant' ?>">
                    <div class="chat-avatar"><?= $isUser ? '👤' : '🤖' ?></div>
                    <div class="chat-bubble">
                        <?= $isUser ? e($msg['message']) : nl2br(e($msg['message'])) ?>
                        <div class="chat-time"><?= date('H:i', strtotime($msg['created_at'])) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
            <div id="chatTyping" class="chat-typing" style="display:none">
                <span></span><span></span><span></span>
            </div>
        </div>

        <div class="chatbot-input">
            <form id="chatForm" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                <input type="text" name="message" id="chatInput" placeholder="<?= e(__('Posez votre question...')) ?>" autofocus>
                <button type="submit" id="chatSendBtn">
                    <i class="fa fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</div>


<script>
(function() {
    const form = document.getElementById('chatForm');
    const input = document.getElementById('chatInput');
    const sendBtn = document.getElementById('chatSendBtn');
    const messages = document.getElementById('chatMessages');
    const typing = document.getElementById('chatTyping');

    function addMessage(role, text) {
        const div = document.createElement('div');
        div.className = 'chat-message ' + (role === 'user' ? 'chat-message-user' : 'chat-message-assistant');
        div.innerHTML = '<div class="chat-avatar">' + (role === 'user' ? '👤' : '🤖') + '</div>' +
            '<div class="chat-bubble">' + text + '<div class="chat-time">' + new Date().toLocaleTimeString('fr-FR', {hour:'2-digit',minute:'2-digit'}) + '</div></div>';
        messages.insertBefore(div, typing);
        messages.scrollTop = messages.scrollHeight;
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const msg = input.value.trim();
        if (!msg) return;

        input.value = '';
        sendBtn.disabled = true;

        addMessage('user', escapeHtml(msg));
        typing.style.display = 'flex';
        messages.scrollTop = messages.scrollHeight;

        const params = new URLSearchParams();
        params.set('message', msg);
        params.set('csrf_token', document.querySelector('[name="csrf_token"]').value);

        fetch('index.php?page=chatbot&action=ask', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: params.toString()
        })
        .then(r => r.json())
        .then(data => {
            typing.style.display = 'none';
            sendBtn.disabled = false;
            if (data.success) {
                addMessage('assistant', nl2br(escapeHtml(data.response)));
            } else {
                addMessage('assistant', '<?= e(__('❌ Erreur : ')) ?>' + escapeHtml(data.message));
            }
        })
        .catch(() => {
            typing.style.display = 'none';
            sendBtn.disabled = false;
            addMessage('assistant', '<?= e(__('❌ Erreur de connexion. Veuillez réessayer.')) ?>');
        });
    });

    document.querySelectorAll('.suggestion-chip').forEach(btn => {
        btn.addEventListener('click', function() {
            input.value = this.dataset.msg;
            form.dispatchEvent(new Event('submit'));
        });
    });

    function escapeHtml(t) {
        const d = document.createElement('div');
        d.textContent = t;
        return d.innerHTML;
    }
    function nl2br(t) {
        return t.replace(/\n/g, '<br>');
    }
})();
</script>
