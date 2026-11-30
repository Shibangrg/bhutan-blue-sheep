(function () {
    'use strict';

    const marquee = document.querySelector('[data-destination-marquee]');
    if (!marquee) {
        return;
    }

    const viewport = marquee.querySelector('.bs-dest-marquee__viewport');
    const track = marquee.querySelector('.bs-dest-marquee__track');
    const prevBtn = document.querySelector('[data-dest-prev]');
    const nextBtn = document.querySelector('[data-dest-next]');

    if (!viewport || !track) {
        return;
    }

    const originalCards = Array.from(track.children);
    if (originalCards.length === 0) {
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion) {
        return;
    }

    const AUTO_SPEED_PX_PER_SEC = 42;
    const DRAG_THRESHOLD_PX = 6;
    let singleSetWidth = 0;
    let offset = 0;
    let nudgeDelta = 0;
    let isHovered = false;
    let isPointerDown = false;
    let isDragging = false;
    let activePointerId = null;
    let dragStartX = 0;
    let dragStartOffset = 0;
    let dragMoved = false;
    let lastTimestamp = 0;

    function getGapPx() {
        const styles = window.getComputedStyle(track);
        return parseFloat(styles.columnGap || styles.gap || '24') || 24;
    }

    function measureSingleSetWidth() {
        const gap = getGapPx();
        let total = 0;
        originalCards.forEach(function (card) {
            total += card.getBoundingClientRect().width + gap;
        });
        return total;
    }

    function buildClones() {
        track.querySelectorAll('[data-marquee-clone="true"]').forEach(function (node) {
            node.remove();
        });

        singleSetWidth = measureSingleSetWidth();
        if (singleSetWidth <= 0) {
            return;
        }

        const viewportWidth = viewport.getBoundingClientRect().width || window.innerWidth;
        const copiesNeeded = Math.max(2, Math.ceil(viewportWidth / singleSetWidth) + 2);

        for (let c = 1; c < copiesNeeded; c++) {
            originalCards.forEach(function (card) {
                const clone = card.cloneNode(true);
                clone.setAttribute('data-marquee-clone', 'true');
                clone.setAttribute('aria-hidden', 'true');
                clone.querySelectorAll('a, button').forEach(function (focusable) {
                    focusable.setAttribute('tabindex', '-1');
                });
                track.appendChild(clone);
            });
        }
    }

    function normalizeOffset(value) {
        if (singleSetWidth <= 0) {
            return 0;
        }
        return ((value % singleSetWidth) + singleSetWidth) % singleSetWidth;
    }

    function render() {
        track.style.transform = 'translate3d(' + (-offset).toFixed(2) + 'px, 0, 0)';
    }

    function step(timestamp) {
        if (!lastTimestamp) {
            lastTimestamp = timestamp;
        }

        const dt = Math.min((timestamp - lastTimestamp) / 1000, 0.05);
        lastTimestamp = timestamp;

        if (!isPointerDown && !isDragging && singleSetWidth > 0) {
            if (Math.abs(nudgeDelta) > 0.3) {
                const move = nudgeDelta * Math.min(1, dt * 9);
                offset = normalizeOffset(offset + move);
                nudgeDelta -= move;
            } else {
                nudgeDelta = 0;
                if (!isHovered) {
                    offset = normalizeOffset(offset + AUTO_SPEED_PX_PER_SEC * dt);
                }
            }
            render();
        }

        window.requestAnimationFrame(step);
    }

    marquee.addEventListener('mouseenter', function () {
        isHovered = true;
    });
    marquee.addEventListener('mouseleave', function () {
        isHovered = false;
    });
    marquee.addEventListener('focusin', function () {
        isHovered = true;
    });
    marquee.addEventListener('focusout', function () {
        isHovered = false;
    });

    track.addEventListener('dragstart', function (e) {
        e.preventDefault();
    });

    viewport.addEventListener('pointerdown', function (e) {
        if (e.button !== 0 && e.pointerType === 'mouse') {
            return;
        }
        isPointerDown = true;
        isDragging = false;
        activePointerId = e.pointerId;
        dragMoved = false;
        nudgeDelta = 0;
        dragStartX = e.clientX;
        dragStartOffset = offset;
    });

    viewport.addEventListener('pointermove', function (e) {
        if (!isPointerDown || e.pointerId !== activePointerId || singleSetWidth <= 0) {
            return;
        }

        const deltaX = e.clientX - dragStartX;

        if (!isDragging) {
            if (Math.abs(deltaX) <= DRAG_THRESHOLD_PX) {
                return;
            }
            isDragging = true;
            dragMoved = true;
            viewport.classList.add('is-dragging');
            if (viewport.setPointerCapture) {
                try {
                    viewport.setPointerCapture(e.pointerId);
                } catch (err) {
                }
            }
        }

        offset = normalizeOffset(dragStartOffset - deltaX);
        render();
    });

    function endDrag(e) {
        if (!isPointerDown) {
            return;
        }
        if (e && activePointerId !== null && e.pointerId !== activePointerId) {
            return;
        }

        const pointerId = activePointerId;
        isPointerDown = false;
        activePointerId = null;

        if (isDragging) {
            isDragging = false;
            viewport.classList.remove('is-dragging');
            if (viewport.releasePointerCapture && pointerId !== null) {
                try {
                    if (!viewport.hasPointerCapture || viewport.hasPointerCapture(pointerId)) {
                        viewport.releasePointerCapture(pointerId);
                    }
                } catch (err) {
                }
            }
            window.setTimeout(function () {
                dragMoved = false;
            }, 0);
        }
    }

    window.addEventListener('pointerup', endDrag);
    window.addEventListener('pointercancel', endDrag);

    viewport.addEventListener('click', function (e) {
        if (dragMoved) {
            e.preventDefault();
            e.stopPropagation();
            dragMoved = false;
        }
    }, true);

    function getCardStep() {
        const firstCard = originalCards[0];
        return (firstCard ? firstCard.getBoundingClientRect().width : 360) + getGapPx();
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            nudgeDelta -= getCardStep();
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            nudgeDelta += getCardStep();
        });
    }

    let resizeTimer = null;
    window.addEventListener('resize', function () {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(function () {
            buildClones();
            offset = normalizeOffset(offset);
            render();
        }, 180);
    });

    buildClones();
    render();
    window.requestAnimationFrame(step);
})();