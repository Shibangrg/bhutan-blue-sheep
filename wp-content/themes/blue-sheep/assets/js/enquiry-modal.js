(function () {
    'use strict';

    function initEnquiryModal() {
        const modal = document.getElementById('bs-enquiry-modal');
        if (!modal) {
            return;
        }

        const SEEN_KEY = 'bs_enquiry_modal_seen_v3';
        const START_KEY = 'bs_site_visit_start_v3';
        const AUTO_OPEN_DELAY_MS = 9000;
        let autoOpenTimer = null;
        let shownInMemory = false;

        const form = modal.querySelector('[data-bs-modal-form]');
        const enquiryTypeSelect = modal.querySelector('[data-bs-enquiry-type]');
        const tourWrap = modal.querySelector('[data-bs-tour-wrap]');
        const tourSelect = modal.querySelector('[data-bs-tour-select]');
        const tripFields = modal.querySelector('[data-bs-trip-fields]');
        const travellersInput = modal.querySelector('[data-bs-travellers]');
        const interestSelect = modal.querySelector('[data-bs-interest-select]');
        const closeTriggers = modal.querySelectorAll('[data-close-enquiry-modal]');

        function getStorage() {
            try {
                return window.sessionStorage;
            } catch (err) {
                return null;
            }
        }

        function hasBeenSeen() {
            if (shownInMemory) {
                return true;
            }
            const storage = getStorage();
            if (!storage) {
                return false;
            }
            try {
                return storage.getItem(SEEN_KEY) === '1';
            } catch (err) {
                return false;
            }
        }

        function markAsSeen() {
            shownInMemory = true;
            const storage = getStorage();
            if (!storage) {
                return;
            }
            try {
                storage.setItem(SEEN_KEY, '1');
            } catch (err) {
            }
        }

        function getRemainingDelay() {
            const now = Date.now();
            const storage = getStorage();
            if (!storage) {
                return AUTO_OPEN_DELAY_MS;
            }

            let startTs = NaN;
            try {
                const raw = storage.getItem(START_KEY);
                startTs = raw ? parseInt(raw, 10) : NaN;
                if (!Number.isFinite(startTs) || startTs <= 0 || startTs > now) {
                    startTs = now;
                    storage.setItem(START_KEY, String(startTs));
                }
            } catch (err) {
                return AUTO_OPEN_DELAY_MS;
            }

            const elapsed = now - startTs;
            return Math.max(0, AUTO_OPEN_DELAY_MS - elapsed);
        }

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
            markAsSeen();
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
            if (document.getElementById('bs-ack-modal')) {
                markAsSeen();
                return;
            }
            if (hasBeenSeen()) {
                return;
            }
            clearAutoOpenTimer();
            autoOpenTimer = window.setTimeout(openModal, getRemainingDelay());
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
                markAsSeen();
                syncFormFields();
                syncInterestName();
            });
        }

        const pageEnquiryForm = document.querySelector('.bsbm-enquiry-form');
        if (pageEnquiryForm) {
            pageEnquiryForm.addEventListener('submit', markAsSeen);
        }

        window.addEventListener('pagehide', function () {
            clearAutoOpenTimer();
        });

        window.addEventListener('pageshow', function (e) {
            if (e.persisted) {
                if (hasBeenSeen()) {
                    closeModal();
                } else {
                    scheduleAutoOpen();
                }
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