document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('[data-mobile-nav-toggle]');
    const root = document.querySelector('[data-mobile-nav]');
    const panel = document.querySelector('[data-mobile-nav-panel]');
    const overlay = document.querySelector('[data-mobile-nav-overlay]');
    const close = document.querySelector('[data-mobile-nav-close]');

    if (! toggle || ! root || ! panel) {
        return;
    }

    let open = false;
    let closeTimer = null;

    const setOpen = (nextOpen) => {
        open = nextOpen;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        root.setAttribute('aria-hidden', open ? 'false' : 'true');
        document.body.classList.toggle('overflow-hidden', open);

        if (closeTimer) {
            clearTimeout(closeTimer);
            closeTimer = null;
        }

        if (open) {
            toggle.classList.add('invisible', 'pointer-events-none');
            root.classList.remove('hidden');
            panel.classList.add('-translate-x-full');
            panel.classList.remove('translate-x-0');

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    if (! open) {
                        return;
                    }
                    panel.classList.remove('-translate-x-full');
                    panel.classList.add('translate-x-0');
                });
            });

            return;
        }

        panel.classList.add('-translate-x-full');
        panel.classList.remove('translate-x-0');

        closeTimer = setTimeout(() => {
            if (! open) {
                root.classList.add('hidden');
                toggle.classList.remove('invisible', 'pointer-events-none');
            }
            closeTimer = null;
        }, 300);
    };

    toggle.addEventListener('click', () => setOpen(! open));
    close?.addEventListener('click', () => setOpen(false));
    overlay?.addEventListener('click', () => setOpen(false));

    root.querySelectorAll('[data-mobile-nav-link]').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && open) {
            setOpen(false);
        }
    });
});
