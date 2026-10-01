document.addEventListener('DOMContentLoaded', () => {
    initMobileNav();
    initStickyHeader();
    initHeroReveal();
    initScrollReveals();
});

function initMobileNav() {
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
}

function initStickyHeader() {
    const header = document.querySelector('[data-site-header]');

    if (! header) {
        return;
    }

    const onScroll = () => {
        const scrolled = window.scrollY > 24;
        header.classList.toggle('fixed', scrolled);
        header.classList.toggle('absolute', ! scrolled);
        header.classList.toggle('bg-navy/95', scrolled);
        header.classList.toggle('backdrop-blur-md', scrolled);
        header.classList.toggle('shadow-[0_1px_0_rgba(0,184,196,0.25)]', scrolled);
    };

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

function initHeroReveal() {
    const items = document.querySelectorAll('[data-hero-reveal]');

    if (! items.length) {
        return;
    }

    const texts = [...items].filter((el) => ! el.hasAttribute('data-hero-btn'));
    const buttons = [...items].filter((el) => el.hasAttribute('data-hero-btn'));

    texts.forEach((el, index) => {
        el.style.transitionDelay = `${80 + index * 120}ms`;
    });

    requestAnimationFrame(() => {
        texts.forEach((el) => el.classList.add('is-visible'));

        buttons.forEach((el, index) => {
            el.style.transitionDelay = `${80 + texts.length * 120 + 160 + index * 180}ms`;
            el.classList.add('is-visible');
        });
    });
}

function initScrollReveals() {
    const heading = document.querySelector('[data-about-heading]');

    if (! heading) {
        return;
    }

    const words = heading.querySelectorAll('.reveal-up');

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (! entry.isIntersecting) {
                    return;
                }

                words.forEach((word) => word.classList.add('is-visible'));
                observer.disconnect();
            });
        },
        { threshold: 0.35 },
    );

    observer.observe(heading);
}
