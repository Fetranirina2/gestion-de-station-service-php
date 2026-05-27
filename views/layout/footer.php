<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/chatbot_widget.css">
<?php require_once APP_ROOT . '/views/layout/chatbot_widget.php'; ?>

<script src="<?= APP_URL ?>/assets/js/app.js"></script>
<script src="<?= APP_URL ?>/assets/js/chatbot_widget.js"></script>

<script>
(function() {
    const KEY = 'fuelmind_theme';
    const html = document.documentElement;
    const btn  = document.getElementById('themeToggle');
    const icon = document.getElementById('themeIcon');

    function setTheme(theme) {
        html.setAttribute('data-theme', theme);
        localStorage.setItem(KEY, theme);
        if (icon) {
            icon.className = theme === 'light' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
        }
    }

    const saved = localStorage.getItem(KEY) || 'dark';
    setTheme(saved);

    if (btn) {
        btn.addEventListener('click', function() {
            const current = html.getAttribute('data-theme') || 'dark';
            setTheme(current === 'dark' ? 'light' : 'dark');
        });
    }
})();
</script>

<!-- Custom Confirm Modal -->
<div class="modal-overlay" id="confirm-modal" style="display:none;">
    <div class="modal" style="max-width:400px">
        <div class="modal-header">
            <h3><i class="fa-solid fa-triangle-exclamation" style="color:#f59e0b"></i> <?= __('Confirmation') ?></h3>
            <button class="modal-close" onclick="closeConfirmModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <p id="confirm-msg" style="font-size:1rem;margin:0"></p>
        </div>
        <div class="modal-footer" style="gap:10px">
            <button class="btn btn-outline" onclick="closeConfirmModal()" id="confirm-no"><?= __('Non') ?></button>
            <button class="btn btn-danger" id="confirm-yes"><?= __('Oui') ?></button>
        </div>
    </div>
</div>

</main>
</div>
</body>
</html>
