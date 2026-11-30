(function () {
    'use strict';

    function initScrollReveal() {
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reducedMotion || !('IntersectionObserver' in window)) {
            return;
        }

        const rootScope = document.querySelector('main') || document.body;

        function isExcluded(el) {
            return Boolean(
                el.closest(
                    '.bs-modal, .bs-floating-dock, .bs-top-chrome, .site-header, .site-footer, .hero-slides, .hero-controls, .bs-sakura-backdrop, [data-destination-marquee]'
                )
            );
        }

        function canTag(el) {
            if (!el || isExcluded(el)) {
                return false;
            }
            if (el.hasAttribute('data-reveal')) {
                return false;
            }
            if (el.closest('[data-reveal]')) {
                return false;
            }
            if (el.querySelector('[data-reveal]')) {
                return false;
            }
            const rect = el.getBoundingClientRect();
            if (rect.width === 0 && rect.height === 0) {
                return false;
            }
            return true;
        }

        const autoRules = [
            {
                selector: 'article, .content-card, [class*="-card"], [class*="__card"]',
                effect: 'up',
                stagger: 100,
                groupSize: 3,
            },
            {
                selector: '.gallery-item, .blocks-gallery-item, .wp-block-image, figure',
                effect: 'zoom',
                stagger: 85,
                groupSize: 3,
            },
            {
                selector: 'form',
                effect: 'up',
                stagger: 0,
            },
            {
                selector: '.journey-cta__content, [class*="-cta"] .site-container, [class*="-cta__content"]',
                effect: 'zoom',
                stagger: 0,
            },
            {
                selector: '.section-heading, [class*="__heading"], [class*="-hero"] h1, [class*="-hero"] p, [class*="-hero"] .button',
                effect: 'up',
                stagger: 90,
                groupSize: 4,
            },
            {
                selector: 'section h2, section h3, section p, section ul, section ol, section blockquote, section .button, section .text-link, section img',
                effect: 'up',
                stagger: 0,
            },
        ];

        autoRules.forEach(function (rule) {
            const nodes = Array.from(rootScope.querySelectorAll(rule.selector));
            let staggerIndex = 0;

            nodes.forEach(function (el) {
                if (!canTag(el)) {
                    return;
                }

                el.setAttribute('data-reveal', rule.effect);

                if (rule.stagger > 0) {
                    const groupSize = rule.groupSize || 3;
                    const delay = (staggerIndex % groupSize) * rule.stagger;
                    if (delay > 0) {
                        el.setAttribute('data-reveal-delay', String(delay));
                    }
                    staggerIndex++;
                }
            });
        });

        const elements = Array.from(document.querySelectorAll('[data-reveal]'));
        if (elements.length === 0) {
            return;
        }

        elements.forEach(function (el) {
            const delay = parseInt(el.getAttribute('data-reveal-delay') || '0', 10);
            if (delay > 0) {
                el.style.setProperty('--bs-reveal-delay', delay + 'ms');
            }
        });

        document.documentElement.classList.add('bs-reveal-ready');

        function syncVisibleElements() {
            const vh = window.innerHeight || document.documentElement.clientHeight;
            const docHeight = Math.max(
                document.documentElement.scrollHeight,
                document.body.scrollHeight
            );
            const scrollY = window.scrollY || window.pageYOffset || 0;
            const noScrollRoom = docHeight - vh <= 16;
            const atBottom = scrollY + vh >= docHeight - 24;

            elements.forEach(function (el) {
                if (noScrollRoom) {
                    el.classList.add('is-revealed');
                    return;
                }

                const rect = el.getBoundingClientRect();
                const inView = rect.top < vh * 0.96 && rect.bottom > 0;

                if (inView || (atBottom && rect.top < vh)) {
                    el.classList.add('is-revealed');
                } else if (rect.top > vh || rect.bottom < 0) {
                    el.classList.remove('is-revealed');
                }
            });
        }

        const observer = new IntersectionObserver(
            function (entries) {
                const vh = window.innerHeight || document.documentElement.clientHeight;
                const docHeight = Math.max(
                    document.documentElement.scrollHeight,
                    document.body.scrollHeight
                );
                if (docHeight - vh <= 16) {
                    elements.forEach(function (el) {
                        el.classList.add('is-revealed');
                    });
                    return;
                }

                entries.forEach(function (entry) {
                    const el = entry.target;
                    if (entry.isIntersecting) {
                        el.classList.add('is-revealed');
                    } else if (
                        entry.boundingClientRect.top > 0 ||
                        entry.boundingClientRect.bottom < 0
                    ) {
                        el.classList.remove('is-revealed');
                    }
                });
            },
            {
                root: null,
                rootMargin: '0px 0px -4% 0px',
                threshold: 0,
            }
        );

        elements.forEach(function (el) {
            observer.observe(el);
        });

        window.requestAnimationFrame(syncVisibleElements);

        let resizeTimer = null;
        function onViewportChange() {
            if (resizeTimer !== null) {
                window.clearTimeout(resizeTimer);
            }
            resizeTimer = window.setTimeout(syncVisibleElements, 60);
        }

        window.addEventListener('resize', onViewportChange, { passive: true });
        window.addEventListener('orientationchange', onViewportChange);
        window.addEventListener('load', syncVisibleElements);
        window.addEventListener('scroll', onViewportChange, { passive: true });

        if (window.visualViewport) {
            window.visualViewport.addEventListener('resize', onViewportChange);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initScrollReveal);
    } else {
        initScrollReveal();
    }
})();