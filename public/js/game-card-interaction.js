/* =========================================
   ENVYTHANPEDIA - GAME CARD INTERACTION
   Premium floating poster + mouse-follow glow
========================================= */

(() => {
    const initGameCardInteraction = () => {
        const cards = document.querySelectorAll('.catalog-section .game-card');
        if (!cards.length) return;

        const supportsHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        if (!supportsHover) return;

        cards.forEach(card => {
            const poster = card.querySelector('.game-poster');
            if (!poster) return;

            poster.addEventListener('pointermove', event => {
                const rect = poster.getBoundingClientRect();
                poster.style.setProperty('--mouse-x', `${event.clientX - rect.left}px`);
                poster.style.setProperty('--mouse-y', `${event.clientY - rect.top}px`);
                poster.classList.add('is-pointer-active');
            });

            poster.addEventListener('pointerleave', () => {
                poster.style.removeProperty('--mouse-x');
                poster.style.removeProperty('--mouse-y');
                poster.classList.remove('is-pointer-active');
            });
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initGameCardInteraction, { once: true });
    } else {
        initGameCardInteraction();
    }
})();
