(function () {
    'use strict';

    function initAcknowledgementModal() {
        const modal = document.getElementById('bs-ack-modal');
        if (!modal) {
            return;
        }

        const closeTriggers = modal.querySelectorAll('[data-close-ack-modal]');

        function cleanUrlParams() {
            if (!window.history || !window.history.replaceState) {
                return;
            }
            try {
                const url = new URL(window.location.href);
                if (url.searchParams.has('bsbm_enquiry') || url.searchParams.has('bsbm_ack')) {
                    url.searchParams.delete('bsbm_enquiry');
                    url.searchParams.delete('bsbm_ack');
                    window.history.replaceState({}, document.title, url.pathname + url.search + url.hash);
                }
            } catch (err) {
            }
        }

        function openModal() {
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('bs-ack-modal-locked');
            cleanUrlParams();

            const primaryBtn = modal.querySelector('.bs-ack-modal__btn--primary');
            if (primaryBtn) {
                window.setTimeout(function () {
                    primaryBtn.focus();
                }, 120);
            }
        }

        function closeModal() {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('bs-ack-modal-locked');
        }

        closeTriggers.forEach(function (el) {
            el.addEventListener('click', closeModal);
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                closeModal();
            }
        });

        window.requestAnimationFrame(openModal);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAcknowledgementModal);
    } else {
        initAcknowledgementModal();
    }
})();