(function () {
    'use strict';

    function initEnquiryModal() {
        const modal = document.getElementById('bs-enquiry-modal');
        if (!modal) {
            return;
        }

        const AUTO_OPEN_DELAY_MS = 7000;
        let autoOpenTimer = null;

        const form = modal.querySelector('[data-bs-modal-form]');
        const enquiryTypeSelect = modal.querySelector('[data-bs-enquiry-type]');
        const tourWrap = modal.querySelector('[data-bs-tour-wrap]');
        const tourSelect = modal.querySelector('[data-bs-tour-select]');
        const tripFields = modal.querySelector('[data-bs-trip-fields]');
        const travellersInput = modal.querySelector('[data-bs-travellers]');
        const interestSelect = modal.querySelector('[data-bs-interest-select]');
        const closeTriggers = modal.querySelectorAll('[data-close-enquiry-modal]');

        function syncFormFields() {
            if (!enquiryTypeSelect) {
                return;
            }

            const type = enquiryTypeSelect.value;
            const isGeneral = type === 'general';
            const isPackage = type === 'package_reservation';

            if (tripFields) {
                tripFields.hidden = isGeneral;
            }

            if (travellersInput) {
                travellersInput.required = !isGeneral;
                travellersInput.disabled = isGeneral;
            }

            if (tourWrap && tourSelect) {
                tourWrap.hidden = !isPackage;
                tourSelect.required = isPackage;
                tourSelect.disabled = !isPackage;
            }
        }

        function syncInterestName() {
            if (!interestSelect) {
                return;
            }

            if (interestSelect.value) {
                interestSelect.setAttribute('name', 'interests[]');
            } else {
                interestSelect.removeAttribute('name');
            }
        }

        function clearAutoOpenTimer() {
            if (autoOpenTimer !== null) {
                window.clearTimeout(autoOpenTimer);
                autoOpenTimer = null;
            }
        }

        function openModal() {
            clearAutoOpenTimer();
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('bs-modal-locked');

            if (window.innerWidth > 768) {
                const firstInput = modal.querySelector('input[name="full_name"]');
                if (firstInput) {
                    window.setTimeout(function () {
                        firstInput.focus();
                    }, 150);
                }
            }
        }

        function closeModal() {
            clearAutoOpenTimer();
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('bs-modal-locked');
        }

        function scheduleAutoOpen() {
            if (modal.getAttribute('data-auto-open') !== 'true') {
                return;
            }
            clearAutoOpenTimer();
            autoOpenTimer = window.setTimeout(openModal, AUTO_OPEN_DELAY_MS);
        }

        closeTriggers.forEach(function (el) {
            el.addEventListener('click', closeModal);
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                closeModal();
            }
        });

        if (enquiryTypeSelect) {
            enquiryTypeSelect.addEventListener('change', syncFormFields);
        }

        if (interestSelect) {
            interestSelect.addEventListener('change', syncInterestName);
        }

        if (form) {
            form.addEventListener('submit', function () {
                syncFormFields();
                syncInterestName();
            });
        }

        window.addEventListener('pagehide', function () {
            closeModal();
        });

        window.addEventListener('pageshow', function (e) {
            if (e.persisted) {
                closeModal();
                scheduleAutoOpen();
            }
        });

        syncFormFields();
        syncInterestName();
        scheduleAutoOpen();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initEnquiryModal);
    } else {
        initEnquiryModal();
    }
})();