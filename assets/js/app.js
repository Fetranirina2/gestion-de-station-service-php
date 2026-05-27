// ============================================================
// FuelMind AI - JavaScript Global
// Fichier : assets/js/app.js
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // --- Sidebar state management ---
    const sidebar       = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const backdrop      = document.getElementById('sidebarBackdrop');
    const compactBtn    = document.getElementById('sidebarCompactBtn');

    // Restore saved compact state on desktop
    function restoreSidebarState() {
        if (!sidebar || window.innerWidth <= 900) return;
        var saved = localStorage.getItem('fuelmind_sidebar_compact');
        document.body.classList.toggle('sidebar-compact', saved === 'true');
        if (saved === 'true') {
            sidebar.classList.add('compact');
        } else {
            sidebar.classList.remove('compact');
        }
    }
    restoreSidebarState();

    // Toggle compact/expanded on desktop
    function toggleCompact() {
        if (window.innerWidth <= 900) return;
        sidebar.classList.toggle('compact');
        var isCompact = sidebar.classList.contains('compact');
        localStorage.setItem('fuelmind_sidebar_compact', isCompact);
        document.body.classList.toggle('sidebar-compact', isCompact);
    }

    // --- Mobile sidebar toggle ---
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            if (backdrop) backdrop.classList.toggle('show');
        });
        if (backdrop) {
            backdrop.addEventListener('click', function () {
                sidebar.classList.remove('open');
                backdrop.classList.remove('show');
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && sidebar.classList.contains('open')) {
                sidebar.classList.remove('open');
                if (backdrop) backdrop.classList.remove('show');
            }
        });
    }

    if (compactBtn) {
        compactBtn.addEventListener('click', toggleCompact);
    }

    // --- Handle responsive ---
    function checkMobile() {
        if (sidebarToggle) {
            sidebarToggle.style.display = window.innerWidth <= 900 ? 'flex' : 'none';
        }
        if (window.innerWidth <= 900) {
            document.body.classList.remove('sidebar-compact');
            if (sidebar) sidebar.classList.remove('compact');
        }
        if (backdrop && window.innerWidth > 900) {
            backdrop.classList.remove('show');
            if (sidebar) sidebar.classList.remove('open');
        }
        // On resize to desktop, reapply compact state
        if (window.innerWidth > 900 && sidebar) {
            restoreSidebarState();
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

    // --- Custom Confirm Modal ---
    const confirmModal  = document.getElementById('confirm-modal');
    const confirmMsg    = document.getElementById('confirm-msg');
    const confirmYes    = document.getElementById('confirm-yes');
    const confirmNo     = document.getElementById('confirm-no');
    let confirmResolve  = null;

    window.customConfirm = function (msg) {
        return new Promise(function (resolve) {
            confirmMsg.textContent   = msg;
            confirmResolve           = resolve;
            confirmModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        });
    };

    window.closeConfirmModal = function () {
        confirmModal.style.display = 'none';
        document.body.style.overflow = '';
        if (confirmResolve) {
            confirmResolve(false);
            confirmResolve = null;
        }
    };

    if (confirmYes) {
        confirmYes.addEventListener('click', function () {
            confirmModal.style.display = 'none';
            document.body.style.overflow = '';
            if (confirmResolve) {
                confirmResolve(true);
                confirmResolve = null;
            }
        });
    }

    if (confirmNo) {
        confirmNo.addEventListener('click', closeConfirmModal);
    }

    // data-confirm attribute handler (buttons, links)
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', async function (e) {
            var msg = this.getAttribute('data-confirm');
            if (!msg) return;
            e.preventDefault();
            var confirmed = await window.customConfirm(msg);
            if (confirmed) {
                if (this.tagName === 'A') {
                    window.location.href = this.href;
                } else if (this.tagName === 'BUTTON' && this.form) {
                    this.form.submit();
                } else if (this.tagName === 'INPUT') {
                    var form = this.closest('form');
                    if (form) form.submit();
                }
            }
        });
    });

    // data-confirm-form attribute handler (form onsubmit)
    document.querySelectorAll('[data-confirm-form]').forEach(function (form) {
        form.addEventListener('submit', async function (e) {
            var msg = this.getAttribute('data-confirm-form');
            if (!msg) return;
            e.preventDefault();
            var confirmed = await window.customConfirm(msg);
            if (confirmed) {
                this.submit();
            }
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