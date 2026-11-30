(function () {
    'use strict';

    function initFlightJourney() {
        const zone = document.querySelector('[data-flight-zone]');
        const svg = document.querySelector('[data-flight-svg]');
        const plane = document.querySelector('[data-plane]');
        const shadow = document.querySelector('[data-plane-shadow]');
        const contrails = document.querySelector('[data-plane-contrails]');
        const appearSolidStop = document.querySelector('[data-appear-stop-solid]');
        const appearFadeStop = document.querySelector('[data-appear-stop-fade]');

        if (!zone || !svg || !plane || !shadow) {
            return;
        }

        const introSection = zone.querySelector('.intro-section');
        const destSection = zone.querySelector('.destinations-section');
        const toursSection = zone.querySelector('.tours-section');
        const approachMarker = zone.querySelector('[data-runway-approach]');
        const touchdownMarker = zone.querySelector('[data-runway-touchdown]');
        const runwayBeacon = zone.querySelector('[data-runway-beacon]');

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        let metrics = null;

        function clamp(val, min, max) {
            return Math.min(Math.max(val, min), max);
        }

        function lerp(a, b, t) {
            return a + (b - a) * t;
        }

        function easeInOutSine(t) {
            return -(Math.cos(Math.PI * clamp(t, 0, 1)) - 1) * 0.5;
        }

        function easeOutCubic(t) {
            const k = 1 - clamp(t, 0, 1);
            return 1 - k * k * k;
        }

        function easeInCubic(t) {
            const k = clamp(t, 0, 1);
            return k * k * k;
        }

        function relCenter(el, zoneRect) {
            const r = el.getBoundingClientRect();
            return {
                x: r.left + r.width * 0.5 - zoneRect.left,
                y: r.top + r.height * 0.5 - zoneRect.top,
            };
        }

        function isIntroVisible() {
            if (!introSection) {
                return true;
            }
            const vh = window.innerHeight || document.documentElement.clientHeight;
            const r = introSection.getBoundingClientRect();
            return r.bottom > 40 && r.top < vh * 0.92;
        }

        function applyAppearGradient(t) {
            const p = clamp(t, 0, 1);
            if (!appearSolidStop || !appearFadeStop) {
                return;
            }

            if (p >= 1) {
                plane.removeAttribute('mask');
                appearSolidStop.setAttribute('offset', '0%');
                appearSolidStop.setAttribute('stop-opacity', '1');
                appearFadeStop.setAttribute('offset', '100%');
                appearFadeStop.setAttribute('stop-opacity', '1');
                return;
            }

            const solidOffset = clamp(p * 145 - 45, 0, 100);
            const fadeOffset = clamp(p * 145, 0, 100);
            const solidOpacity = clamp(p * 2.2, 0, 1);
            const fadeOpacity = clamp((p - 0.82) / 0.18, 0, 1);

            plane.setAttribute('mask', 'url(#bs-plane-appear-mask)');
            appearSolidStop.setAttribute('offset', solidOffset.toFixed(1) + '%');
            appearSolidStop.setAttribute('stop-opacity', solidOpacity.toFixed(3));
            appearFadeStop.setAttribute('offset', fadeOffset.toFixed(1) + '%');
            appearFadeStop.setAttribute('stop-opacity', fadeOpacity.toFixed(3));
        }

        function clearAppearGradient() {
            applyAppearGradient(1);
        }

        function measureLayout() {
            const zoneRect = zone.getBoundingClientRect();
            const w = Math.max(zoneRect.width, 320);
            const h = Math.max(zoneRect.height, 420);

            svg.setAttribute('viewBox', '0 0 ' + w.toFixed(1) + ' ' + h.toFixed(1));

            const introRect = introSection ? introSection.getBoundingClientRect() : null;
            const destRect = destSection ? destSection.getBoundingClientRect() : null;
            const toursRect = toursSection ? toursSection.getBoundingClientRect() : null;

            const introTop = introRect ? introRect.top - zoneRect.top : 0;
            const introH = introRect ? introRect.height : h * 0.28;

            const destTop = destRect ? destRect.top - zoneRect.top : introTop + introH;
            const destH = destRect ? destRect.height : h * 0.36;

            const toursTop = toursRect ? toursRect.top - zoneRect.top : destTop + destH;
            const toursH = toursRect ? toursRect.height : h * 0.36;

            const baseScale = clamp(w / 1380, 0.28, 1.12);

            const introScale = Math.min(baseScale * 1.62, (introH * 0.78) / 236);
            const destScale = Math.min(baseScale * 1.62, (destH * 0.62) / 236);
            const landStartScale = baseScale * 1.02;
            const landedScale = baseScale * 0.74;

            const introY = introTop + introH * 0.5;
            const introStartX = w - 6 * introScale;
            const introExitX = w + 175 * introScale;

            const destY = destTop + destH * 0.48;
            const destEnterX = w + 165 * destScale;
            const destExitX = -165 * destScale;

            let runwayY = toursTop + toursH * 0.56;
            let landedX = w * 0.72;
            let runwayAngle = 0;

            if (approachMarker && touchdownMarker) {
                const a = relCenter(approachMarker, zoneRect);
                const t = relCenter(touchdownMarker, zoneRect);
                if (Math.hypot(t.x - a.x, t.y - a.y) > 20) {
                    runwayY = t.y;
                    landedX = t.x;
                    runwayAngle = (Math.atan2(t.y - a.y, t.x - a.x) * 180) / Math.PI;
                }
            }

            const landEnterX = -160 * landStartScale;
            const takeoffExitX = w + 175 * landStartScale;

            metrics = {
                w: w,
                h: h,
                baseScale: baseScale,
                introScale: introScale,
                destScale: destScale,
                landStartScale: landStartScale,
                landedScale: landedScale,
                introY: introY,
                introStartX: introStartX,
                introExitX: introExitX,
                destY: destY,
                destEnterX: destEnterX,
                destExitX: destExitX,
                runwayY: runwayY,
                landEnterX: landEnterX,
                landedX: landedX,
                takeoffExitX: takeoffExitX,
                runwayAngle: runwayAngle,
            };
        }

        function setPlanePose(pose) {
            if (!metrics) {
                return;
            }

            if (!pose.visible) {
                plane.setAttribute('opacity', '0');
                shadow.setAttribute('opacity', '0');
                if (contrails) {
                    contrails.setAttribute('opacity', '0');
                }
                return;
            }

            const alt = clamp(pose.altitude, 0, 1);
            const shadowDx = lerp(3, 38, alt) * metrics.baseScale;
            const shadowDy = lerp(6, 52, alt) * metrics.baseScale;
            const shadowScale = pose.scale * lerp(0.99, 0.88, alt);
            const shadowFactor = pose.shadowFactor !== undefined ? pose.shadowFactor : pose.opacity;
            const shadowOpacity = lerp(0.36, 0.16, alt) * shadowFactor;

            plane.setAttribute('opacity', pose.opacity.toFixed(3));
            plane.setAttribute(
                'transform',
                'translate(' + pose.x.toFixed(1) + ', ' + pose.y.toFixed(1) + ') ' +
                'rotate(' + pose.angle.toFixed(2) + ') ' +
                'scale(' + pose.scale.toFixed(3) + ')'
            );

            shadow.setAttribute('opacity', shadowOpacity.toFixed(3));
            shadow.setAttribute(
                'transform',
                'translate(' + (pose.x + shadowDx).toFixed(1) + ', ' + (pose.y + shadowDy).toFixed(1) + ') ' +
                'rotate(' + pose.angle.toFixed(2) + ') ' +
                'scale(' + shadowScale.toFixed(3) + ')'
            );

            if (contrails) {
                contrails.setAttribute('opacity', clamp(pose.contrails || 0, 0, 1).toFixed(3));
            }
        }

        function getStartPose() {
            return {
                visible: true,
                x: metrics.introStartX,
                y: metrics.introY,
                angle: 0,
                scale: metrics.introScale,
                altitude: 0.72,
                opacity: 1,
                contrails: 0,
            };
        }

        function getLandedPose() {
            return {
                visible: true,
                x: metrics.landedX,
                y: metrics.runwayY,
                angle: metrics.runwayAngle,
                scale: metrics.landedScale,
                altitude: 0.04,
                opacity: 1,
                contrails: 0,
            };
        }

        function sampleDownJourneyPose(p) {
            if (p <= 0.28) {
                const t = easeInCubic(p / 0.28);
                return {
                    visible: true,
                    x: lerp(metrics.introStartX, metrics.introExitX, t),
                    y: metrics.introY - Math.sin(t * Math.PI * 0.5) * 14 * metrics.baseScale,
                    angle: lerp(0, -2.5, t),
                    scale: metrics.introScale,
                    altitude: lerp(0.72, 0.92, t),
                    opacity: 1,
                    contrails: t > 0.06 ? 0.55 : 0,
                };
            }

            if (p < 0.32) {
                return { visible: false, opacity: 0 };
            }

            if (p <= 0.64) {
                const t = easeInOutSine((p - 0.32) / 0.32);
                const arcY = Math.sin(t * Math.PI) * -22 * metrics.baseScale;
                const bankAngle = 180 + Math.cos(t * Math.PI) * 3.5;
                return {
                    visible: true,
                    x: lerp(metrics.destEnterX, metrics.destExitX, t),
                    y: metrics.destY + arcY,
                    angle: bankAngle,
                    scale: metrics.destScale,
                    altitude: 0.88,
                    opacity: 1,
                    contrails: 0.78,
                };
            }

            if (p < 0.68) {
                return { visible: false, opacity: 0 };
            }

            const t = easeOutCubic((p - 0.68) / 0.32);
            const approachLift = (1 - t) * 26 * metrics.baseScale;
            return {
                visible: true,
                x: lerp(metrics.landEnterX, metrics.landedX, t),
                y: metrics.runwayY - approachLift,
                angle: metrics.runwayAngle + (1 - t) * 2.5,
                scale: lerp(metrics.landStartScale, metrics.landedScale, t),
                altitude: lerp(0.75, 0.04, t),
                opacity: 1,
                contrails: lerp(0.55, 0, clamp(t * 1.4, 0, 1)),
            };
        }

        function computeScrollProgress() {
            const vh = window.innerHeight || document.documentElement.clientHeight;
            const docHeight = Math.max(
                document.documentElement.scrollHeight,
                document.body.scrollHeight
            );
            const maxScroll = Math.max(0, docHeight - vh);

            if (maxScroll <= 16) {
                return 0;
            }

            const scrollY = window.scrollY || window.pageYOffset || 0;
            const introRect = (introSection || zone).getBoundingClientRect();
            const toursRect = (toursSection || zone).getBoundingClientRect();

            const introTopDoc = introRect.top + scrollY;
            const toursTopDoc = toursRect.top + scrollY;
            const toursH = toursRect.height;

            const scrollStart = Math.max(0, introTopDoc - vh * 0.36);
            const idealEnd = toursTopDoc + toursH * 0.45 - vh * 0.52;
            const scrollEnd = Math.min(maxScroll, Math.max(scrollStart + 180, idealEnd));

            const span = scrollEnd - scrollStart;
            if (span <= 4) {
                return 0;
            }

            return clamp((scrollY - scrollStart) / span, 0, 1);
        }

        let state = 'AT_START';
        let currentP = 0;
        let targetP = 0;
        let lastScrollY = window.scrollY || window.pageYOffset || 0;
        let minScrollSinceReset = lastScrollY;
        let rafId = null;
        let lastFrameTime = 0;

        let exitAnim = null;
        let appearAnim = null;

        function setBeacon(active) {
            if (runwayBeacon) {
                runwayBeacon.classList.toggle('is-landed', Boolean(active));
            }
        }

        function beginAppearGradient() {
            state = 'APPEARING';
            exitAnim = null;
            currentP = 0;
            setBeacon(false);
            appearAnim = {
                startTime: performance.now(),
                duration: 750,
            };
            applyAppearGradient(0);
            setPlanePose({
                visible: true,
                x: metrics.introStartX + 34 * metrics.baseScale,
                y: metrics.introY,
                angle: 0,
                scale: metrics.introScale,
                altitude: 0.72,
                opacity: 0,
                shadowFactor: 0,
                contrails: 0,
            });
            ensureLoop();
        }

        function queueResetToTop() {
            exitAnim = null;
            appearAnim = null;
            currentP = 0;
            minScrollSinceReset = window.scrollY || window.pageYOffset || 0;
            setBeacon(false);

            if (isIntroVisible()) {
                beginAppearGradient();
            } else {
                state = 'RESET_WAITING';
                clearAppearGradient();
                setPlanePose({ visible: false, opacity: 0 });
            }
        }

        function startTakeoffToRHS(fromPose) {
            state = 'TAKEOFF_RHS';
            appearAnim = null;
            clearAppearGradient();
            setBeacon(false);
            exitAnim = {
                startTime: performance.now(),
                duration: 1150,
                fromX: fromPose.x,
                toX: metrics.takeoffExitX,
                fromY: fromPose.y,
                toY: fromPose.y - 38 * metrics.baseScale,
                fromScale: fromPose.scale,
                toScale: metrics.landStartScale * 1.05,
                fromAlt: fromPose.altitude,
                toAlt: 0.92,
                angleStart: metrics.runwayAngle,
                angleEnd: metrics.runwayAngle - 5,
            };
            ensureLoop();
        }

        function startForwardExit(fromPose, toX) {
            state = 'EXIT_FORWARD';
            appearAnim = null;
            clearAppearGradient();
            setBeacon(false);
            exitAnim = {
                startTime: performance.now(),
                duration: 750,
                fromX: fromPose.x,
                toX: toX,
                fromY: fromPose.y,
                toY: fromPose.y,
                fromScale: fromPose.scale,
                toScale: fromPose.scale,
                fromAlt: fromPose.altitude,
                toAlt: fromPose.altitude,
                angleStart: fromPose.angle,
                angleEnd: fromPose.angle,
            };
            ensureLoop();
        }

        function ensureLoop() {
            if (rafId === null) {
                lastFrameTime = performance.now();
                rafId = window.requestAnimationFrame(tick);
            }
        }

        function tick(now) {
            rafId = null;
            const dt = clamp((now - lastFrameTime) / 1000, 0.001, 0.05);
            lastFrameTime = now;

            if (state === 'APPEARING' && appearAnim) {
                const raw = clamp((now - appearAnim.startTime) / appearAnim.duration, 0, 1);
                const eased = easeOutCubic(raw);

                applyAppearGradient(eased);
                setPlanePose({
                    visible: true,
                    x: lerp(metrics.introStartX + 34 * metrics.baseScale, metrics.introStartX, eased),
                    y: metrics.introY,
                    angle: 0,
                    scale: metrics.introScale,
                    altitude: 0.72,
                    opacity: clamp(eased * 1.15, 0, 1),
                    shadowFactor: eased * eased,
                    contrails: 0,
                });

                if (raw >= 1) {
                    appearAnim = null;
                    clearAppearGradient();
                    setPlanePose(getStartPose());
                    state = targetP <= 0.05 ? 'AT_START' : 'RESET_AT_START';
                    minScrollSinceReset = window.scrollY || window.pageYOffset || 0;
                    return;
                }

                ensureLoop();
                return;
            }

            if (state === 'TAKEOFF_RHS' || state === 'EXIT_FORWARD') {
                if (targetP <= 0.06) {
                    beginAppearGradient();
                    return;
                }

                const raw = clamp((now - exitAnim.startTime) / exitAnim.duration, 0, 1);
                const t = easeInCubic(raw);

                setPlanePose({
                    visible: true,
                    x: lerp(exitAnim.fromX, exitAnim.toX, t),
                    y: lerp(exitAnim.fromY, exitAnim.toY, t),
                    angle: lerp(exitAnim.angleStart, exitAnim.angleEnd, t),
                    scale: lerp(exitAnim.fromScale, exitAnim.toScale, t),
                    altitude: lerp(exitAnim.fromAlt, exitAnim.toAlt, t),
                    opacity: 1,
                    contrails: t > 0.12 ? 0.65 : 0,
                });

                if (raw >= 1) {
                    queueResetToTop();
                    return;
                }

                ensureLoop();
                return;
            }

            if (state === 'DOWN_JOURNEY') {
                clearAppearGradient();
                const goalP = Math.max(currentP, targetP);
                const diff = goalP - currentP;

                if (diff < 0.0006) {
                    currentP = goalP;
                    if (currentP >= 0.992) {
                        state = 'LANDED';
                        setPlanePose(getLandedPose());
                        setBeacon(true);
                    } else {
                        setPlanePose(sampleDownJourneyPose(currentP));
                        setBeacon(currentP >= 0.95);
                    }
                    return;
                }

                const smoothStep = diff * (1 - Math.exp(-5.2 * dt));
                const maxStep = 0.55 * dt;
                currentP += Math.min(smoothStep, maxStep);

                setPlanePose(sampleDownJourneyPose(currentP));
                setBeacon(currentP >= 0.95);
                ensureLoop();
            }
        }

        function handleScroll() {
            const scrollY = window.scrollY || window.pageYOffset || 0;
            const deltaY = scrollY - lastScrollY;
            lastScrollY = scrollY;
            targetP = computeScrollProgress();

            if (reducedMotion) {
                clearAppearGradient();
                setPlanePose(targetP >= 0.5 ? getLandedPose() : getStartPose());
                setBeacon(targetP >= 0.5);
                return;
            }

            if (state === 'AT_START') {
                if (targetP > 0.015 && deltaY >= 0) {
                    state = 'DOWN_JOURNEY';
                    ensureLoop();
                } else {
                    setPlanePose(getStartPose());
                }
                return;
            }

            if (state === 'RESET_WAITING') {
                if (scrollY < minScrollSinceReset) {
                    minScrollSinceReset = scrollY;
                }

                if (isIntroVisible() || targetP <= 0.14) {
                    beginAppearGradient();
                    return;
                }

                if (deltaY > 0 && scrollY - minScrollSinceReset > 90 && targetP > 0.06) {
                    state = 'DOWN_JOURNEY';
                    currentP = targetP;
                    clearAppearGradient();
                    setPlanePose(sampleDownJourneyPose(currentP));
                    ensureLoop();
                }
                return;
            }

            if (state === 'APPEARING') {
                if (deltaY > 3 && targetP > 0.04) {
                    appearAnim = null;
                    clearAppearGradient();
                    state = 'DOWN_JOURNEY';
                    currentP = Math.min(targetP, 0.04);
                    ensureLoop();
                }
                return;
            }

            if (state === 'RESET_AT_START') {
                if (scrollY < minScrollSinceReset) {
                    minScrollSinceReset = scrollY;
                }
                setPlanePose(getStartPose());

                if (targetP <= 0.05) {
                    state = 'AT_START';
                    return;
                }

                if (deltaY > 0 && scrollY - minScrollSinceReset > 90 && targetP > 0.06) {
                    state = 'DOWN_JOURNEY';
                    currentP = targetP;
                    setPlanePose(sampleDownJourneyPose(currentP));
                    ensureLoop();
                }
                return;
            }

            if (state === 'LANDED') {
                if (deltaY < -2 && targetP < 0.98) {
                    startTakeoffToRHS(getLandedPose());
                } else {
                    setPlanePose(getLandedPose());
                    setBeacon(true);
                }
                return;
            }

            if (state === 'TAKEOFF_RHS' || state === 'EXIT_FORWARD') {
                if (targetP <= 0.06) {
                    beginAppearGradient();
                }
                return;
            }

            if (state === 'DOWN_JOURNEY') {
                if (deltaY < -3 && targetP < currentP - 0.025) {
                    const curPose = sampleDownJourneyPose(currentP);
                    if (currentP >= 0.68 && curPose.visible) {
                        startTakeoffToRHS(curPose);
                    } else if (currentP >= 0.32 && currentP <= 0.64 && curPose.visible) {
                        startForwardExit(curPose, metrics.destExitX);
                    } else if (currentP > 0.06 && currentP <= 0.28 && curPose.visible) {
                        startForwardExit(curPose, metrics.introExitX);
                    } else {
                        queueResetToTop();
                    }
                    return;
                }

                ensureLoop();
            }
        }

        function handleResize() {
            measureLayout();
            targetP = computeScrollProgress();

            if (state === 'AT_START' || state === 'RESET_AT_START') {
                setPlanePose(getStartPose());
            } else if (state === 'LANDED') {
                setPlanePose(getLandedPose());
                setBeacon(true);
            } else if (state === 'DOWN_JOURNEY') {
                setPlanePose(sampleDownJourneyPose(currentP));
            }
        }

        measureLayout();
        targetP = computeScrollProgress();
        clearAppearGradient();

        if (targetP >= 0.92) {
            state = 'LANDED';
            currentP = 1;
            setPlanePose(getLandedPose());
            setBeacon(true);
        } else if (targetP <= 0.05) {
            state = 'AT_START';
            currentP = 0;
            setPlanePose(getStartPose());
            setBeacon(false);
        } else {
            state = 'DOWN_JOURNEY';
            currentP = targetP;
            setPlanePose(sampleDownJourneyPose(currentP));
            setBeacon(false);
        }

        window.addEventListener('scroll', handleScroll, { passive: true });
        window.addEventListener('resize', handleResize, { passive: true });
        window.addEventListener('orientationchange', handleResize);
        window.addEventListener('load', handleResize);

        if (window.visualViewport) {
            window.visualViewport.addEventListener('resize', handleResize);
        }

        if ('ResizeObserver' in window) {
            const ro = new ResizeObserver(handleResize);
            ro.observe(zone);
            if (toursSection) {
                ro.observe(toursSection);
            }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initFlightJourney);
    } else {
        initFlightJourney();
    }
})();