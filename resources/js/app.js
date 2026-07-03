import axios from 'axios';
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/* ═══════════════════════════════════════════════════════════════════════
   Dropdown (perfiles, menú usuario)
   ═══════════════════════════════════════════════════════════════════════ */
function wireDropdown(buttonId, menuId, iconId = null) {
    const button = document.getElementById(buttonId);
    const menu   = document.getElementById(menuId);
    const icon   = iconId ? document.getElementById(iconId) : null;
    if (!button || !menu) return;

    let open = false;

    function show() {
        menu.classList.remove('hidden');
        open = true;
        if (icon) icon.style.transform = 'rotate(180deg)';
        button.setAttribute('aria-expanded', 'true');
    }

    function hide() {
        menu.classList.add('hidden');
        open = false;
        if (icon) icon.style.transform = '';
        button.setAttribute('aria-expanded', 'false');
    }

    button.addEventListener('click', e => {
        e.stopPropagation();
        open ? hide() : show();
    });

    document.addEventListener('click', e => {
        if (open && !menu.contains(e.target)) hide();
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && open) hide();
    });
}

/* ═══════════════════════════════════════════════════════════════════════
   Mobile menu (layout público)
   ═══════════════════════════════════════════════════════════════════════ */
function initMobileMenu() {
    const btn  = document.getElementById('mobileMenuButton');
    const menu = document.getElementById('mobileMenu');
    if (!btn || !menu) return;

    let open = false;

    btn.addEventListener('click', () => {
        open = !open;
        menu.classList.toggle('hidden', !open);
        btn.setAttribute('aria-expanded', String(open));
        // Alternar ícono hamburguesa ↔ X
        const icon = btn.querySelector('i');
        if (icon) {
            icon.classList.toggle('fa-bars', !open);
            icon.classList.toggle('fa-xmark', open);
        }
    });
}

/* ═══════════════════════════════════════════════════════════════════════
   Intersection Observer: animate-on-scroll
   ═══════════════════════════════════════════════════════════════════════ */
function initScrollAnimations() {
    const targets = document.querySelectorAll('[data-animate]');
    if (!targets.length) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in-up');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15 }
    );

    targets.forEach(el => {
        el.style.opacity = '0';
        observer.observe(el);
    });
}

/* ═══════════════════════════════════════════════════════════════════════
   Inicialización
   ═══════════════════════════════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
    wireDropdown('profileDropdown', 'dropdownMenu', 'dropdownIcon');
    initMobileMenu();
    initScrollAnimations();
});
