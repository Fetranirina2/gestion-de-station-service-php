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

</main>
</div>
</body>
</html>
