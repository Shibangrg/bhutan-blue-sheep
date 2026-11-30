(function () {
    'use strict';

    function initSakuraBackdrop() {
        const backdrop = document.querySelector('[data-sakura-backdrop]');
        if (!backdrop) {
            return;
        }

        const section = backdrop.closest('.experiences-section') || backdrop.parentElement;
        if (!section) {
            return;
        }

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const branches = Array.from(backdrop.querySelectorAll('.bs-sakura-branch')).map(function (path) {
            const length = path.getTotalLength();
            const start = parseFloat(path.getAttribute('data-start') || '0');
            const end = parseFloat(path.getAttribute('data-end') || '1');

            path.style.strokeDasharray = length.toFixed(2);
            path.style.strokeDashoffset = reducedMotion ? '0' : length.toFixed(2);

            return {
                el: path,
                length: length,
                start: start,
                end: Math.max(end, start + 0.05),
            };
        });

        const leaves = Array.from(backdrop.querySelectorAll('.bs-sakura-leaf')).map(function (node) {
            return {
                el: node,
                at: parseFloat(node.getAttribute('data-at') || '0.5'),
                rot: parseFloat(node.getAttribute('data-rot') || '0'),
                scale: parseFloat(node.getAttribute('data-scale') || '1'),
            };
        });

        const blooms = Array.from(backdrop.querySelectorAll('.bs-sakura-bloom')).map(function (node) {
            return {
                el: node,
                at: parseFloat(node.getAttribute('data-at') || '0.5'),
                rot: parseFloat(node.getAttribute('data-rot') || '0'),
                scale: parseFloat(node.getAttribute('data-scale') || '1'),
            };
        });

        const petals = Array.from(backdrop.querySelectorAll('.bs-sakura-petal')).map(function (node) {
            return {
                el: node,
                at: parseFloat(node.getAttribute('data-at') || '0.6'),
                rot: parseFloat(node.getAttribute('data-rot') || '0'),
                scale: parseFloat(node.getAttribute('data-scale') || '1'),
            };
        });

        function clamp01(val) {
            return Math.min(Math.max(val, 0), 1);
        }

        function easeOutCubic(t) {
            return 1 - Math.pow(1 - t, 3);
        }

        function easeOutBack(t) {
            const c1 = 1.45;
            const c3 = c1 + 1;
            return 1 + c3 * Math.pow(t - 1, 3) + c1 * Math.pow(t - 1, 2);
        }

        function applyProgress(p) {
            for (let i = 0; i < branches.length; i++) {
                const b = branches[i];
                const local = clamp01((p - b.start) / (b.end - b.start));
                const eased = easeOutCubic(local);
                b.el.style.strokeDashoffset = (b.length * (1 - eased)).toFixed(2);
            }

            for (let i = 0; i < leaves.length; i++) {
                const l = leaves[i];
                const local = clamp01((p - l.at) / 0.14);
                const eased = easeOutCubic(local);
                const curScale = (l.scale * eased).toFixed(3);
                const curRot = (l.rot + (1 - eased) * 26).toFixed(1);
                l.el.style.opacity = eased.toFixed(3);
                l.el.setAttribute('transform', 'rotate(' + curRot + ') scale(' + curScale + ')');
            }

            for (let i = 0; i < blooms.length; i++) {
                const bl = blooms[i];
                const local = clamp01((p - bl.at) / 0.16);
                const eased = local <= 0 ? 0 : easeOutBack(local);
                const curScale = Math.max(0, bl.scale * eased).toFixed(3);
                const curRot = (bl.rot - (1 - local) * 35).toFixed(1);
                bl.el.style.opacity = clamp01(local * 1.4).toFixed(3);
                bl.el.setAttribute('transform', 'rotate(' + curRot + ') scale(' + curScale + ')');
            }

            for (let i = 0; i < petals.length; i++) {
                const pt = petals[i];
                const local = clamp01((p - pt.at) / 0.22);
                const eased = easeOutCubic(local);
                const driftX = ((1 - eased) * 26).toFixed(1);
                const driftY = ((1 - eased) * 18).toFixed(1);
                const curScale = (pt.scale * eased).toFixed(3);
                const curRot = (pt.rot + (1 - eased) * 45).toFixed(1);
                pt.el.style.opacity = (eased * 0.85).toFixed(3);
                pt.el.setAttribute(
                    'transform',
                    'translate(' + driftX + ', ' + driftY + ') rotate(' + curRot + ') scale(' + curScale + ')'
                );
            }
        }

        if (reducedMotion) {
            applyProgress(1);
            return;
        }

        function computeTargetProgress() {
            const vh = window.innerHeight || document.documentElement.clientHeight;
            const docHeight = Math.max(
                document.documentElement.scrollHeight,
                document.body.scrollHeight
            );
            const maxScroll = Math.max(0, docHeight - vh);

            // If the whole page fits inside the current window/zoom level, bloom fully
            if (maxScroll <= 16) {
                return 1;
            }

            const scrollY = window.scrollY || window.pageYOffset || 0;
            const rect = section.getBoundingClientRect();
            const sectionTopDoc = rect.top + scrollY;

            // Reach 100% bloom either near the upper viewport OR by the bottom of the page
            const idealEnd = Math.max(0, sectionTopDoc - vh * 0.16);
            const scrollEnd = Math.min(maxScroll, idealEnd);

            // Begin creeping as the section enters from below, clamping cleanly for tall windows
            const idealStart = sectionTopDoc - vh * 0.96;
            const minSpan = Math.min(vh * 0.35, scrollEnd);
            const scrollStart = Math.max(0, Math.min(idealStart, scrollEnd - minSpan));

            const span = scrollEnd - scrollStart;
            if (span <= 4) {
                return rect.top < vh ? 1 : 0;
            }

            return clamp01((scrollY - scrollStart) / span);
        }

        let currentProgress = computeTargetProgress();
        let targetProgress = currentProgress;
        let rafId = null;

        applyProgress(currentProgress);

        function animate() {
            const diff = targetProgress - currentProgress;

            if (Math.abs(diff) < 0.0008) {
                currentProgress = targetProgress;
                applyProgress(currentProgress);
                rafId = null;
                return;
            }

            currentProgress += diff * 0.14;
            applyProgress(currentProgress);
            rafId = window.requestAnimationFrame(animate);
        }

        function scheduleUpdate() {
            targetProgress = computeTargetProgress();
            if (rafId === null) {
                rafId = window.requestAnimationFrame(animate);
            }
        }

        window.addEventListener('scroll', scheduleUpdate, { passive: true });
        window.addEventListener('resize', scheduleUpdate, { passive: true });
        window.addEventListener('orientationchange', scheduleUpdate);
        window.addEventListener('load', scheduleUpdate);

        if (window.visualViewport) {
            window.visualViewport.addEventListener('resize', scheduleUpdate);
        }

        if ('ResizeObserver' in window) {
            const ro = new ResizeObserver(scheduleUpdate);
            ro.observe(section);
            ro.observe(document.body);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSakuraBackdrop);
    } else {
        initSakuraBackdrop();
    }
})();