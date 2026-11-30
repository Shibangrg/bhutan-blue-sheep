(function () {
    'use strict';

    function initGalleryLightbox() {
        const container = document.querySelector('.gallery-content');
        if (!container) {
            return;
        }

        const images = Array.from(container.querySelectorAll('img')).filter(function (img) {
            return img.naturalWidth !== 0 || img.getAttribute('src');
        });

        if (images.length === 0) {
            return;
        }

        const items = images.map(function (img) {
            const parentLink = img.closest('a');
            const figure = img.closest('figure, .gallery-item');
            const captionEl = figure ? figure.querySelector('figcaption, .wp-caption-text') : null;
            const href = parentLink ? parentLink.getAttribute('href') : '';
            const isImageLink = /\.(jpe?g|png|webp|gif|avif)(\?.*)?$/i.test(href || '');

            return {
                img: img,
                link: parentLink,
                src: isImageLink ? href : (img.currentSrc || img.src),
                alt: img.getAttribute('alt') || '',
                caption: captionEl ? captionEl.textContent.trim() : (img.getAttribute('alt') || ''),
            };
        });

        // Build lightbox overlay once and attach to <body>
        const overlay = document.createElement('div');
        overlay.className = 'bs-lightbox';
        overlay.setAttribute('role', 'dialog');
        overlay.setAttribute('aria-modal', 'true');
        overlay.setAttribute('aria-hidden', 'true');
        overlay.innerHTML =
            '<button type="button" class="bs-lightbox__btn bs-lightbox__close" aria-label="Close photo viewer">' +
                '<svg viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>' +
            '</button>' +
            '<button type="button" class="bs-lightbox__btn bs-lightbox__prev" aria-label="Previous photo">' +
                '<svg viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>' +
            '</button>' +
            '<figure class="bs-lightbox__figure">' +
                '<img class="bs-lightbox__img" src="" alt="">' +
                '<div class="bs-lightbox__meta">' +
                    '<span class="bs-lightbox__caption"></span>' +
                    '<span class="bs-lightbox__counter"></span>' +
                '</div>' +
            '</figure>' +
            '<button type="button" class="bs-lightbox__btn bs-lightbox__next" aria-label="Next photo">' +
                '<svg viewBox="0 0 24 24"><path d="M9 18l6-6-6-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>' +
            '</button>';

        document.body.appendChild(overlay);

        const lbImg = overlay.querySelector('.bs-lightbox__img');
        const lbCaption = overlay.querySelector('.bs-lightbox__caption');
        const lbCounter = overlay.querySelector('.bs-lightbox__counter');
        const closeBtn = overlay.querySelector('.bs-lightbox__close');
        const prevBtn = overlay.querySelector('.bs-lightbox__prev');
        const nextBtn = overlay.querySelector('.bs-lightbox__next');

        let activeIndex = 0;

        function renderIndex(idx) {
            activeIndex = (idx + items.length) % items.length;
            const current = items[activeIndex];
            lbImg.src = current.src;
            lbImg.alt = current.alt;
            lbCaption.textContent = current.caption;
            lbCounter.textContent = (activeIndex + 1) + ' / ' + items.length;

            const showArrows = items.length > 1;
            prevBtn.hidden = !showArrows;
            nextBtn.hidden = !showArrows;
        }

        function openAt(idx) {
            renderIndex(idx);
            overlay.classList.add('is-open');
            overlay.setAttribute('aria-hidden', 'false');
            document.body.classList.add('bs-modal-locked');
        }

        function close() {
            overlay.classList.remove('is-open');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('bs-modal-locked');
        }

        items.forEach(function (item, idx) {
            const clickTarget = item.link || item.img;
            clickTarget.addEventListener('click', function (e) {
                e.preventDefault();
                openAt(idx);
            });
        });

        closeBtn.addEventListener('click', close);
        prevBtn.addEventListener('click', function () { renderIndex(activeIndex - 1); });
        nextBtn.addEventListener('click', function () { renderIndex(activeIndex + 1); });

        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) {
                close();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (!overlay.classList.contains('is-open')) {
                return;
            }
            if (e.key === 'Escape') {
                close();
            } else if (e.key === 'ArrowLeft') {
                renderIndex(activeIndex - 1);
            } else if (e.key === 'ArrowRight') {
                renderIndex(activeIndex + 1);
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initGalleryLightbox);
    } else {
        initGalleryLightbox();
    }
})();