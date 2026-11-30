(function () {
    'use strict';

    const hero = document.querySelector('[data-hero-slider]');
    if (!hero) {
        return;
    }

    const slides = Array.from(hero.querySelectorAll('.hero-slide'));
    const dots = Array.from(hero.querySelectorAll('.hero-controls__dot'));
    const locationLabel = hero.querySelector('.hero-controls__location');

    if (slides.length <= 1) {
        return;
    }

    const INTERVAL_MS = 6000;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let currentIndex = 0;
    let timerId = null;

    function goToSlide(nextIndex) {
        if (nextIndex === currentIndex || nextIndex < 0 || nextIndex >= slides.length) {
            return;
        }

        const prevSlide = slides[currentIndex];
        const nextSlide = slides[nextIndex];

        slides.forEach(function (slide) {
            slide.classList.remove('is-exiting');
        });

        prevSlide.classList.remove('is-active');
        prevSlide.classList.add('is-exiting');

        // Restart subtle zoom cleanly on incoming slide
        const nextImg = nextSlide.querySelector('.hero-slide__img');
        if (nextImg && !reducedMotion) {
            nextImg.style.transition = 'none';
            nextImg.style.transform = 'scale(1.02)';
            void nextImg.offsetWidth;
            nextImg.style.transition = '';
            nextImg.style.transform = '';
        }

        nextSlide.classList.add('is-active');

        dots.forEach(function (dot, idx) {
            const active = idx === nextIndex;
            dot.classList.toggle('is-active', active);
            dot.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        if (locationLabel) {
            const labelText = nextSlide.getAttribute('data-location') || '';
            locationLabel.style.opacity = '0';
            window.setTimeout(function () {
                locationLabel.textContent = labelText;
                locationLabel.style.opacity = '1';
            }, 220);
        }

        currentIndex = nextIndex;
    }

    function startAutoPlay() {
        stopAutoPlay();
        if (reducedMotion) {
            return;
        }
        timerId = window.setInterval(function () {
            const nextIndex = (currentIndex + 1) % slides.length;
            goToSlide(nextIndex);
        }, INTERVAL_MS);
    }

    function stopAutoPlay() {
        if (timerId !== null) {
            window.clearInterval(timerId);
            timerId = null;
        }
    }

    dots.forEach(function (dot, idx) {
        dot.addEventListener('click', function () {
            goToSlide(idx);
            startAutoPlay();
        });
    });

    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            stopAutoPlay();
        } else {
            startAutoPlay();
        }
    });

    startAutoPlay();
})();