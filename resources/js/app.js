import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;
    const mode = body.dataset.portalAnim;
    if (!mode || mode === 'off') {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.querySelectorAll('.portal-reveal').forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const header = document.querySelector('.site-header');
    if (header && mode !== 'off') {
        const onScroll = () => {
            header.classList.toggle('is-scrolled', window.scrollY > 8);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    if (mode === 'motion' || mode === 'expressive') {
        const reveals = document.querySelectorAll('.portal-reveal');
        reveals.forEach((el, index) => {
            if (mode === 'expressive') {
                el.style.transitionDelay = `${Math.min(index * 45, 360)}ms`;
            }
        });

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { rootMargin: '0px 0px -5% 0px', threshold: 0.08 }
        );

        reveals.forEach((el) => observer.observe(el));
    }
});
