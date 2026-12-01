(function () {
    'use strict';

    function clamp(value, min, max) {
        return Math.min(max, Math.max(min, value));
    }

    function smoothstep(edge0, edge1, x) {
        if (edge1 <= edge0) {
            return x >= edge1 ? 1 : 0;
        }
        const t = clamp((x - edge0) / (edge1 - edge0), 0, 1);
        return t * t * (3 - 2 * t);
    }

    function initIntroHeritage() {
        const backdrop = document.querySelector('[data-bs-heritage-backdrop]');
        if (!backdrop) {
            return;
        }

        const section = backdrop.parentElement;
        if (!section) {
            return;
        }

        section.classList.add('bs-intro-heritage-host');

        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        const nodes = Array.from(backdrop.querySelectorAll('[data-bs-heritage-item]')).map(function (el) {
            const isMask = el.classList.contains('bs-heritage-mask');
            return {
                el: el,
                isMask: isMask,
                enter: parseFloat(el.getAttribute('data-enter') || '0.1'),
                peakStart: parseFloat(el.getAttribute('data-peak-start') || '0.3'),
                peakEnd: parseFloat(el.getAttribute('data-peak-end') || '0.7'),
                exit: parseFloat(el.getAttribute('data-exit') || '0.9'),
                shiftX: parseFloat(el.getAttribute('data-shift-x') || '0'),
                shiftY: parseFloat(el.getAttribute('data-shift-y') || '20'),
                rotate: parseFloat(el.getAttribute('data-rotate') || '0')
            };
        });

        if (nodes.length === 0) {
            return;
        }

        let ticking = false;
        let isNearViewport = true;

        function update() {
            ticking = false;
            const rect = section.getBoundingClientRect();
            const vh = window.innerHeight || document.documentElement.clientHeight;
            const totalTravel = vh + rect.height;
            const progress = totalTravel > 0 ? clamp((vh - rect.top) / totalTravel, 0, 1) : 0.5;
            const isMobile = window.innerWidth <= 820;

            nodes.forEach(function (item) {
                const fadeIn = smoothstep(item.enter, item.peakStart, progress);
                const fadeOut = 1 - smoothstep(item.peakEnd, item.exit, progress);
                const visibility = clamp(fadeIn * fadeOut, 0, 1);

                const maxOpacity = item.isMask ? (isMobile ? 0.36 : 0.9) : (isMobile ? 0.7 : 0.95);
                const finalOpacity = visibility * maxOpacity;

                const leaveFactor = smoothstep(item.peakEnd, item.exit, progress);
                const enterOffset = 1 - fadeIn;
                const tx = item.shiftX * (enterOffset - leaveFactor * 0.5);
                const ty = item.shiftY * (enterOffset - leaveFactor * 0.85);
                const scale = 0.86 + visibility * 0.14;
                const rot = item.rotate * (1 - visibility * 0.65);

                item.el.style.opacity = finalOpacity.toFixed(3);
                item.el.style.transform =
                    'translate3d(' + tx.toFixed(1) + 'px, ' + ty.toFixed(1) + 'px, 0) ' +
                    'scale(' + scale.toFixed(3) + ') ' +
                    'rotate(' + rot.toFixed(2) + 'deg)';
            });
        }

        function requestUpdate() {
            if (!isNearViewport || ticking) {
                return;
            }
            ticking = true;
            window.requestAnimationFrame(update);
        }

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(
                function (entries) {
                    entries.forEach(function (entry) {
                        isNearViewport = entry.isIntersecting;
                        if (isNearViewport) {
                            requestUpdate();
                        }
                    });
                },
                { rootMargin: '240px 0px 240px 0px' }
            );
            observer.observe(section);
        }

        window.addEventListener('scroll', requestUpdate, { passive: true });
        window.addEventListener('resize', requestUpdate, { passive: true });
        update();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initIntroHeritage);
    } else {
        initIntroHeritage();
    }
})();