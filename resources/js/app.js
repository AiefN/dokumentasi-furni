const initOverview = () => {
    const menuToggle = document.querySelector('[data-menu-toggle]');
    const navigation = document.querySelector('[data-navigation]');
    const header = document.querySelector('[data-header]');
    const reduceMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

    document.body.classList.add('motion-ready');

    const revealTargets = document.querySelectorAll(
        '.intro-section, .roles-section, .documentation-section, .documentation-category, .documentation-list-section, .permissions-section, .site-footer',
    );
    const staggerTargets = document.querySelectorAll('.role-card, .documentation-card, .documentation-item, .permission-row');

    revealTargets.forEach((element) => element.classList.add('motion-reveal'));
    staggerTargets.forEach((element, index) => {
        element.classList.add('motion-stagger');
        element.style.setProperty('--stagger-index', index % 5);
    });

    const showMotionTargets = () => {
        document.querySelectorAll('.motion-reveal, .motion-stagger').forEach((element) => {
            element.classList.add('is-visible');
        });
    };

    if (!reduceMotionQuery.matches && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, currentObserver) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    currentObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.14, rootMargin: '0px 0px -8% 0px' });

        document.querySelectorAll('.motion-reveal, .motion-stagger').forEach((element) => observer.observe(element));
    } else {
        showMotionTargets();
    }

    let scrollFrame;
    const updateHeaderState = () => {
        scrollFrame = undefined;

        if (header) {
            header.classList.toggle('is-scrolled', window.scrollY > 50);
        }

        if (!reduceMotionQuery.matches) {
            const visual = document.querySelector('.visual-canvas');
            if (visual) {
                const offset = Math.min(window.scrollY * 0.045, 18);
                visual.style.setProperty('--parallax-y', `${offset}px`);
            }
        }
    };

    const requestHeaderUpdate = () => {
        if (!scrollFrame) {
            scrollFrame = window.requestAnimationFrame(updateHeaderState);
        }
    };

    window.addEventListener('scroll', requestHeaderUpdate, { passive: true });
    updateHeaderState();

    if (!reduceMotionQuery.matches && window.matchMedia('(pointer: fine)').matches) {
        document.querySelectorAll('.button-dark, .nav-cta').forEach((button) => {
            button.addEventListener('pointermove', (event) => {
                const bounds = button.getBoundingClientRect();
                const x = (event.clientX - bounds.left - bounds.width / 2) * 0.12;
                const y = (event.clientY - bounds.top - bounds.height / 2) * 0.12;

                button.style.setProperty('--magnetic-x', `${x}px`);
                button.style.setProperty('--magnetic-y', `${y}px`);
            });

            button.addEventListener('pointerleave', () => {
                button.style.setProperty('--magnetic-x', '0px');
                button.style.setProperty('--magnetic-y', '0px');
            });
        });
    }

    if (menuToggle && navigation) {
        const closeNavigation = () => {
            navigation.classList.remove('is-open');
            menuToggle.setAttribute('aria-expanded', 'false');
        };

        menuToggle.addEventListener('click', () => {
            const isOpen = navigation.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', String(isOpen));
        });

        navigation.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeNavigation));
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initOverview, { once: true });
} else {
    initOverview();
}
