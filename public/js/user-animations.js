/* =========================================
   ENVYTHANPEDIA - USER PAGE ANIMATIONS
========================================= */

(() => {
    const initUserAnimations = () => {
        const body = document.body;

        // Hormati pengaturan pengurangan animasi perangkat
        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        if (reducedMotion) {
            return;
        }

        body.classList.add('js-animations-ready');

        // Elemen utama halaman
        const pageEnterSelectors = [
            '.site-header',
            '.hero-banner'
        ];

        pageEnterSelectors.forEach(selector => {
            document.querySelectorAll(selector).forEach(element => {
                element.setAttribute('data-page-enter', '');
            });
        });

        // Bagian halaman yang muncul ketika di-scroll
        const revealSelectors = [
            'main > section',
            '.recommendation-card',
            '.game-card',
            '.article-card',
            '.checkout-preview-container',
            '.checkout-preview-card',
            '.game-detail',
            '.game-detail-card',
            '.nominal-section',
            '.game-account-section',
            '.payment-page',
            '.payment-container',
            '.site-footer'
        ];

        const elements = new Set();

        revealSelectors.forEach(selector => {
            document.querySelectorAll(selector).forEach(element => {
                elements.add(element);
            });
        });

        // Atur animasi bertahap untuk kartu
        const staggerSelectors = [
            '.recommendation-card',
            '.game-card',
            '.article-card'
        ];

        staggerSelectors.forEach(selector => {
            document.querySelectorAll(selector).forEach((element, index) => {
                element.style.setProperty(
                    '--reveal-delay',
                    `${Math.min(index, 7) * 65}ms`
                );
            });
        });

        elements.forEach(element => {
            element.setAttribute('data-reveal', '');
        });

        // Fallback jika browser tidak mendukung IntersectionObserver
        if (!('IntersectionObserver' in window)) {
            elements.forEach(element => {
                element.classList.add('is-visible');
            });
            return;
        }

        const observer = new IntersectionObserver((entries, currentObserver) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');

                    // Animasi hanya sekali
                    currentObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -35px 0px'
        });
/* =========================================
   ENVYTHANPEDIA - GAME CARD INTERACTION
========================================= */

(() => {
    const initGameCardInteraction = () => {
        const cards = document.querySelectorAll('.game-card');

        if (!cards.length) return;

        const isTouchDevice = window.matchMedia(
            '(hover: none), (pointer: coarse)'
        ).matches;

        if (isTouchDevice) return;

        cards.forEach(card => {
            card.addEventListener('pointermove', event => {
                const rect = card.getBoundingClientRect();

                const x = event.clientX - rect.left;
                const y = event.clientY - rect.top;

                card.style.setProperty('--mouse-x', `${x}px`);
                card.style.setProperty('--mouse-y', `${y}px`);

                card.classList.add('is-pointer-active');
            });

            card.addEventListener('pointerleave', () => {
                card.style.removeProperty('--mouse-x');
                card.style.removeProperty('--mouse-y');
                card.classList.remove('is-pointer-active');
            });
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initGameCardInteraction);
    } else {
        initGameCardInteraction();
    }
})();
        elements.forEach(element => {
            observer.observe(element);
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initUserAnimations);
    } else {
        initUserAnimations();
    }
})();
