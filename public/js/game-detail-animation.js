/* =========================================
   ENVYTHANPEDIA - GAME DETAIL ANIMATION
========================================= */

(() => {
    const initDetailAnimation = () => {
        const page = document.querySelector('.game-detail');

        if (!page) return;

        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        const revealElements = page.querySelectorAll(
            '.game-account-section, ' +
            '.nominal-section, ' +
            '.nominal-summary, ' +
            '.selection-message, ' +
            '.detail-topup-button'
        );

        if (reducedMotion || !('IntersectionObserver' in window)) {
            revealElements.forEach(element => {
                element.classList.add('is-visible');
            });

            return;
        }

        revealElements.forEach((element, index) => {
            element.setAttribute('data-detail-reveal', '');

            if (element.classList.contains('nominal-section')) {
                element.style.transitionDelay =
                    `${Math.min(index, 3) * 70}ms`;
            }
        });

        const observer = new IntersectionObserver(
            (entries, currentObserver) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');

                        // Animasi hanya berjalan satu kali
                        currentObserver.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.12,
                rootMargin: '0px 0px -35px 0px'
            }
        );

        revealElements.forEach(element => {
            observer.observe(element);
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initDetailAnimation
        );
    } else {
        initDetailAnimation();
    }
})();
