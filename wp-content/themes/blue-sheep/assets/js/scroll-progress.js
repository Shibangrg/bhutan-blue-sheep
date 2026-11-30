(function () {
    'use strict';

    const scrollTopBtn = document.getElementById('bs-scroll-top');
    const ringCircle = scrollTopBtn
        ? scrollTopBtn.querySelector('.bs-scroll-top__progress')
        : null;

    if (!scrollTopBtn) {
        return;
    }

    const RING_CIRCUMFERENCE = 2 * Math.PI * 19; // matches r="19" in SVG
    let ticking = false;

    function updateScrollButton() {
        const scrollTop = window.scrollY || document.documentElement.scrollTop || 0;
        const maxScroll = Math.max(
            document.documentElement.scrollHeight - window.innerHeight,
            0
        );
        const progress = maxScroll > 0 ? Math.min(Math.max(scrollTop / maxScroll, 0), 1) : 0;

        if (ringCircle) {
            const offset = RING_CIRCUMFERENCE * (1 - progress);
            ringCircle.style.strokeDashoffset = offset.toFixed(2);
        }

        if (scrollTop > 280) {
            scrollTopBtn.classList.add('is-visible');
        } else {
            scrollTopBtn.classList.remove('is-visible');
        }

        ticking = false;
    }

    function requestTick() {
        if (!ticking) {
            window.requestAnimationFrame(updateScrollButton);
            ticking = true;
        }
    }

    window.addEventListener('scroll', requestTick, { passive: true });
    window.addEventListener('resize', requestTick, { passive: true });
    window.addEventListener('load', updateScrollButton);

    scrollTopBtn.addEventListener('click', function () {
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({
            top: 0,
            behavior: reducedMotion ? 'auto' : 'smooth',
        });
    });

    updateScrollButton();
})();