// ============================================================
// FuelMind AI - JavaScript Global
// Fichier : assets/js/app.js
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // --- Toggle sidebar mobile ---
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar       = document.getElementById('sidebar');
    const backdrop      = document.getElementById('sidebarBackdrop');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            if (backdrop) backdrop.classList.toggle('show');
        });
        // Fermer en cliquant sur le backdrop
        if (backdrop) {
            backdrop.addEventListener('click', function () {
                sidebar.classList.remove('open');
                backdrop.classList.remove('show');
            });
        }
        // Fermer avec Escape
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && sidebar.classList.contains('open')) {
                sidebar.classList.remove('open');
                if (backdrop) backdrop.classList.remove('show');
            }
        });
    }

    // --- Afficher toggle mobile si petit écran ---
    function checkMobile() {
        if (sidebarToggle) {
            sidebarToggle.style.display = window.innerWidth <= 900 ? 'flex' : 'none';
        }
        // Hide backdrop on desktop
        if (backdrop && window.innerWidth > 900) {
            backdrop.classList.remove('show');
            if (sidebar) sidebar.classList.remove('open');
        }
    }
    checkMobile();
    window.addEventListener('resize', checkMobile);

    // --- Auto-fermeture alertes ---
    document.querySelectorAll('.alert').forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity    = '0';
            setTimeout(function () { alert.remove(); }, 500);
        }, 4000);
    });

    // --- Confirm suppression ---
    document.querySelectorAll('[data-confirm]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            const msg = this.getAttribute('data-confirm') || 'Confirmer cette action ?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

});
// ============================================================
// MODAL FUNCTIONS
// ============================================================

function openModal(id) {
    var el = document.getElementById(id);
    if (el) {
        el.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(id) {
    var el = document.getElementById(id);
    if (el) {
        el.style.display = 'none';
        document.body.style.overflow = '';
    }
}

// Fermer le modal en cliquant sur l'overlay (fond sombre)
document.addEventListener('click', function(e) {
    if (e.target && e.target.classList.contains('modal-overlay')) {
        e.target.style.display = 'none';
        document.body.style.overflow = '';
    }
});

// Fermer avec la touche Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay').forEach(function(el) {
            el.style.display = 'none';
        });
        document.body.style.overflow = '';
    }
});