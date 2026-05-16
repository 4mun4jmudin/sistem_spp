// ============================================================
// SPP Al-Hikmah - Main JavaScript Entry Point
// Import Bootstrap JS + custom interactions
// ============================================================

// Import Bootstrap JavaScript (includes Popper.js)
import * as bootstrap from 'bootstrap';

// ---- Sidebar Toggle untuk Mobile ----
document.addEventListener('DOMContentLoaded', () => {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('appSidebar');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('show');
        });

        // Tutup sidebar jika klik di luar
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 768
                && !sidebar.contains(e.target)
                && !sidebarToggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    }

    // ---- Auto-dismiss alert setelah 4 detik ----
    document.querySelectorAll('.alert-auto-dismiss').forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 4000);
    });

    // ---- Aktifkan semua tooltip Bootstrap ----
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipTriggerList.forEach(el => new bootstrap.Tooltip(el));

    // ---- Animasi fade-in-up pada elemen .fade-in-up ----
    const fadeEls = document.querySelectorAll('.fade-in-up');
    fadeEls.forEach((el, i) => {
        el.style.animationDelay = `${i * 0.07}s`;
    });
});
