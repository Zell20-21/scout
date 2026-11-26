/**
 * Smart Scout Kwarcab Kabupaten Bogor
 * 3D Leadership Portrait Physics, Progressive Reveal, 60fps Motion Stickman
 * Scroll/Mat Pull Transition (To Login) & Seamless Bidirectional Page Transitions
 */
(function () {
    'use strict';

    const TRANSITION_STORAGE_KEY = 'scout_page_transition';

    const prefersReducedMotion = () =>
        Boolean(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

    const hasFinePointer = () =>
        Boolean(window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches);

    const clamp = (val, min, max) => Math.max(min, Math.min(max, val));
    const lerp = (a, b, t) => a + (b - a) * t;
    const smoothstep = (e0, e1, x) => {
        const t = clamp((x - e0) / (e1 - e0), 0, 1);
        return t * t * (3 - 2 * t);
    };
    const smootherstep = (e0, e1, x) => {
        const t = clamp((x - e0) / (e1 - e0), 0, 1);
        return t * t * t * (t * (t * 6 - 15) + 10);
    };
    // C2 smooth minimum prevents jarring velocity slam when stickman meets floor/ceiling
    const smoothMin = (a, b, k) => {
        const h = clamp(0.5 + (0.5 * (b - a)) / k, 0, 1);
        return lerp(b, a, h) - k * h * (1 - h);
    };
    const smoothMax = (a, b, k) => -smoothMin(-a, -b, k);

    /**
     * Frame-rate independent critically-damped spring step (identical feel on 60/120/144Hz).
     */
    function stepSpring(state, target, stiffness, damping, dt) {
        const safeDt = Math.min(dt, 0.05);
        const accel = (target - state.value) * stiffness - state.velocity * damping;
        state.velocity += accel * safeDt;
        state.value += state.velocity * safeDt;
        return state.value;
    }

    /**
     * Exact 2-bone analytic Inverse Kinematics solver.
     * Guarantees stickman elbows and knees connect smoothly with fixed limb lengths.
     */
    function solveTwoBoneIK(ax, ay, bx, by, len1, len2, bendDir) {
        const dx = bx - ax;
        const dy = by - ay;
        const dist = Math.max(0.001, Math.min(len1 + len2 - 0.5, Math.hypot(dx, dy)));
        const baseAngle = Math.atan2(dy, dx);
        const cosA = clamp((len1 * len1 + dist * dist - len2 * len2) / (2 * len1 * dist), -1, 1);
        const angle = baseAngle + bendDir * Math.acos(cosA);
        return {
            x: ax + Math.cos(angle) * len1,
            y: ay + Math.sin(angle) * len1,
        };
    }

    /* ----------------------------------------------------------------------
     * 1. Incoming Seamless Curtain Reveal (Waits for Paint Settle -> Pure GPU Lift)
     * ---------------------------------------------------------------------- */
    function completeIncomingTransition() {
        const html = document.documentElement;
        const hasLoginEntry = html.classList.contains('scout-entry-to-login');
        const hasHomeEntry = html.classList.contains('scout-entry-to-home');

        if (!hasLoginEntry && !hasHomeEntry) return;

        try {
            window.sessionStorage.removeItem(TRANSITION_STORAGE_KEY);
        } catch {
            // Ignore restricted storage contexts
        }

        if (prefersReducedMotion()) {
            html.classList.remove('scout-entry-to-login', 'scout-entry-to-home', 'scout-entry-reveal');
            return;
        }

        let started = false;
        const startReveal = () => {
            if (started) return;
            started = true;
            window.requestAnimationFrame(() => {
                window.requestAnimationFrame(() => {
                    html.classList.add('scout-entry-reveal');
                });
            });
            window.setTimeout(() => {
                html.classList.remove('scout-entry-to-login', 'scout-entry-to-home', 'scout-entry-reveal');
            }, 820);
        };

        // Allow fonts/Tailwind JIT a brief 90ms settle window so frame 1 of the GPU lift never drops
        const settleTimer = window.setTimeout(startReveal, 90);
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(() => {
                window.clearTimeout(settleTimer);
                startReveal();
            });
        }
    }

    /* ----------------------------------------------------------------------
     * 2. Progressive Section & Card Lazy Reveal (IntersectionObserver)
     * ---------------------------------------------------------------------- */
    function initProgressiveReveals() {
        const nodes = document.querySelectorAll('[data-lazy-reveal]');
        if (!nodes.length) return;

        if (prefersReducedMotion() || !('IntersectionObserver' in window)) {
            nodes.forEach((el) => el.classList.add('is-revealed'));
            return;
        }

        document.documentElement.classList.add('js-lazy-ready');

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const target = entry.target;
                        const delay = target.getAttribute('data-reveal-delay');
                        if (delay) {
                            target.style.setProperty('--reveal-delay', delay);
                        }
                        target.classList.add('is-revealed');
                        observer.unobserve(target);
                    }
                });
            },
            { rootMargin: '0px 0px -6% 0px', threshold: 0.06 }
        );

        nodes.forEach((el) => observer.observe(el));

        // Safety fallback so content near viewport can never remain invisible
        window.setTimeout(() => {
            nodes.forEach((el) => {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight * 1.15) {
                    el.classList.add('is-revealed');
                }
            });
        }, 950);
    }

    /* ----------------------------------------------------------------------
     * 3. Pointer-Tracked Studio Key-Light & Subtle Parallax for Portrait Plates
     * ---------------------------------------------------------------------- */
    function initLeaderCardPhysics() {
        if (prefersReducedMotion() || !hasFinePointer()) return;

        const cards = document.querySelectorAll('.leader-dossier-card');
        if (!cards.length) return;

        cards.forEach((card) => {
            let rafId = null;
            let lastEvent = null;

            const applyStudioLight = () => {
                rafId = null;
                if (!lastEvent) return;

                const rect = card.getBoundingClientRect();
                if (!rect.width || !rect.height) return;

                const clampedX = clamp((lastEvent.clientX - rect.left) / rect.width, 0, 1);
                const clampedY = clamp((lastEvent.clientY - rect.top) / rect.height, 0, 1);
                const parallaxX = (clampedX - 0.5) * 10;
                const parallaxY = (clampedY - 0.5) * 6;

                card.style.setProperty('--gx', `${(clampedX * 100).toFixed(1)}%`);
                card.style.setProperty('--gy', `${(clampedY * 100).toFixed(1)}%`);
                card.style.setProperty('--px', `${parallaxX.toFixed(2)}px`);
                card.style.setProperty('--py', `${parallaxY.toFixed(2)}px`);
            };

            card.addEventListener('pointermove', (event) => {
                lastEvent = event;
                if (!rafId) {
                    rafId = window.requestAnimationFrame(applyStudioLight);
                }
            });

            card.addEventListener('pointerleave', () => {
                if (rafId) {
                    window.cancelAnimationFrame(rafId);
                    rafId = null;
                }
                lastEvent = null;
                card.style.setProperty('--gx', '50%');
                card.style.setProperty('--gy', '32%');
                card.style.setProperty('--px', '0px');
                card.style.setProperty('--py', '0px');
            });
        });
    }

    /* ----------------------------------------------------------------------
     * 4. Bidirectional Spring-Physics Scout Stickman & Woven Scroll Transition
     *    - Forward (Landing -> Login): Exact 5.0s Top->Bottom Pull + Scout Salute
     *    - Return  (Login -> Landing): Smooth 2.8s Bottom->Top Stickman Hoist
     *    Pure GPU transforms, zero fake progress loaders, frame-rate independent.
     * ---------------------------------------------------------------------- */
    function initRouteTransitions() {
        const veil = document.getElementById('scout-route-veil');
        if (!veil) return;

        const matCurtain = veil.querySelector('[data-mat-curtain]');
        const matContent = veil.querySelector('[data-mat-content]');
        const matRule = veil.querySelector('[data-mat-rule]');
        const matTitle = veil.querySelector('[data-mat-title]');
        const matSub = veil.querySelector('[data-mat-sub]');
        const grainBottom = veil.querySelector('[data-mat-roller-grain-bottom]');
        const grainTop = veil.querySelector('[data-mat-roller-grain-top]');

        const stickmanActor = veil.querySelector('[data-stickman-actor]');
        const smShadow = veil.querySelector('[data-sm-shadow]');
        const smRope = veil.querySelector('[data-sm-rope]');
        const smRing = veil.querySelector('[data-sm-ring]');
        const smTassel = veil.querySelector('[data-sm-tassel]');
        const smArmBack = veil.querySelector('[data-sm-arm-back]');
        const smArmFront = veil.querySelector('[data-sm-arm-front]');
        const smHandBack = veil.querySelector('[data-sm-hand-back]');
        const smHandFront = veil.querySelector('[data-sm-hand-front]');
        const smLegBack = veil.querySelector('[data-sm-leg-back]');
        const smLegFront = veil.querySelector('[data-sm-leg-front]');
        const smBootBack = veil.querySelector('[data-sm-boot-back]');
        const smBootFront = veil.querySelector('[data-sm-boot-front]');
        const smTorso = veil.querySelector('[data-sm-torso]');
        const smScarf = veil.querySelector('[data-sm-scarf]');
        const smScarfKnot = veil.querySelector('[data-sm-scarf-knot]');
        const smHeadGroup = veil.querySelector('[data-sm-head-group]');
        const smSparks = veil.querySelector('[data-sm-sparks]');
        const smSaluteSpark = veil.querySelector('[data-sm-salute-spark]');

        let activeRaf = null;
        let isNavigating = false;

        const resetVeil = () => {
            if (activeRaf) {
                window.cancelAnimationFrame(activeRaf);
                activeRaf = null;
            }
            isNavigating = false;
            veil.classList.remove('is-active', 'is-mat-mode', 'is-return-mode');
            veil.setAttribute('aria-hidden', 'true');
            if (matCurtain) matCurtain.style.transform = 'translate3d(0, -100%, 0)';
            if (matContent) {
                matContent.style.opacity = '0';
                matContent.style.transform = 'translate3d(0, 14px, 0)';
            }
            if (matRule) matRule.style.transform = 'scaleX(0)';
            if (stickmanActor) stickmanActor.style.opacity = '0';
        };

        window.addEventListener('pageshow', () => {
            resetVeil();
            document.documentElement.classList.remove('scout-entry-to-login', 'scout-entry-to-home', 'scout-entry-reveal');
        });

        /**
         * Continuous C-infinity monotonic pull curve with smooth harmonic tug pulses.
         * Zero sharp velocity corners -> velvety, film-grade rhythmic motion.
         */
        function sampleContinuousWave(t, cycles, waveAmp) {
            const p = smootherstep(0, 1, t);
            // Smooth sinusoidal modulation whose integral is strictly monotonic & vanishes at 0 and 1
            const theta = p * cycles * Math.PI * 2;
            const envelope = Math.sin(p * Math.PI);
            const rhythmicProgress = clamp(p - (waveAmp / (cycles * Math.PI * 2)) * Math.sin(theta) * envelope, 0, 1);
            // Instantaneous smooth exertion 0..1 peaking cleanly mid-tug
            const effort = clamp((0.5 - 0.5 * Math.cos(theta)) * envelope, 0, 1);
            // Smooth alternating phase (-1..+1) for left/right hand-over-hand cadence
            const handAlt = Math.sin(p * cycles * Math.PI);
            return { progress: rhythmicProgress, effort, handAlt };
        }

        function updateCrestReveal(coverage) {
            const reveal = smootherstep(0.36, 0.78, coverage);
            if (matContent) {
                matContent.style.opacity = reveal.toFixed(3);
                matContent.style.transform = `translate3d(0, ${((1 - reveal) * 18).toFixed(2)}px, 0)`;
            }
            if (matRule) {
                const ruleScale = smootherstep(0.48, 0.88, coverage);
                matRule.style.transform = `scaleX(${ruleScale.toFixed(3)})`;
            }
        }

        /**
         * Shared SVG bone renderer for both Downward Pull and Upward Hoist modes.
         */
        function paintStickmanPose(pose) {
            const frontKnee = solveTwoBoneIK(pose.hipX, pose.hipY, pose.frontFootX, pose.frontFootY, 27, 26, -1);
            const backKnee = solveTwoBoneIK(pose.hipX, pose.hipY, pose.backFootX, pose.backFootY, 27, 26, -1);
            const frontElbow = solveTwoBoneIK(pose.shoulderX, pose.shoulderY, pose.frontHandX, pose.frontHandY, 24, 23, pose.frontElbowBend);
            const backElbow = solveTwoBoneIK(pose.shoulderX, pose.shoulderY, pose.backHandX, pose.backHandY, 24, 23, pose.backElbowBend);

            if (smTorso) {
                const ctrlX = (pose.hipX + pose.shoulderX) * 0.5 + pose.spineCurveX;
                const ctrlY = (pose.hipY + pose.shoulderY) * 0.5 + pose.spineCurveY;
                smTorso.setAttribute('d', `M${pose.hipX.toFixed(1)} ${pose.hipY.toFixed(1)} Q${ctrlX.toFixed(1)} ${ctrlY.toFixed(1)} ${pose.shoulderX.toFixed(1)} ${pose.shoulderY.toFixed(1)}`);
            }

            if (smHeadGroup) {
                smHeadGroup.setAttribute('transform', `translate(${pose.headX.toFixed(1)}, ${pose.headY.toFixed(1)}) rotate(${pose.headTilt.toFixed(1)})`);
            }

            if (smLegFront) {
                smLegFront.setAttribute('d', `M${pose.hipX.toFixed(1)} ${pose.hipY.toFixed(1)} L${frontKnee.x.toFixed(1)} ${frontKnee.y.toFixed(1)} L${pose.frontFootX.toFixed(1)} ${pose.frontFootY.toFixed(1)}`);
            }
            if (smLegBack) {
                smLegBack.setAttribute('d', `M${pose.hipX.toFixed(1)} ${pose.hipY.toFixed(1)} L${backKnee.x.toFixed(1)} ${backKnee.y.toFixed(1)} L${pose.backFootX.toFixed(1)} ${pose.backFootY.toFixed(1)}`);
            }
            if (smBootFront) {
                smBootFront.setAttribute('d', `M${(pose.frontFootX - 2).toFixed(1)} ${pose.frontFootY.toFixed(1)} L${(pose.frontFootX + 9).toFixed(1)} ${pose.frontFootY.toFixed(1)}`);
            }
            if (smBootBack) {
                smBootBack.setAttribute('d', `M${(pose.backFootX - 2).toFixed(1)} ${pose.backFootY.toFixed(1)} L${(pose.backFootX + 9).toFixed(1)} ${pose.backFootY.toFixed(1)}`);
            }

            if (smArmFront) {
                smArmFront.setAttribute('d', `M${pose.shoulderX.toFixed(1)} ${pose.shoulderY.toFixed(1)} L${frontElbow.x.toFixed(1)} ${frontElbow.y.toFixed(1)} L${pose.frontHandX.toFixed(1)} ${pose.frontHandY.toFixed(1)}`);
            }
            if (smArmBack) {
                smArmBack.setAttribute('d', `M${pose.shoulderX.toFixed(1)} ${pose.shoulderY.toFixed(1)} L${backElbow.x.toFixed(1)} ${backElbow.y.toFixed(1)} L${pose.backHandX.toFixed(1)} ${pose.backHandY.toFixed(1)}`);
            }
            if (smHandFront) {
                smHandFront.setAttribute('cx', pose.frontHandX.toFixed(1));
                smHandFront.setAttribute('cy', pose.frontHandY.toFixed(1));
            }
            if (smHandBack) {
                smHandBack.setAttribute('cx', pose.backHandX.toFixed(1));
                smHandBack.setAttribute('cy', pose.backHandY.toFixed(1));
            }

            if (smScarf && smScarfKnot) {
                const wave = Math.sin(pose.timeSec * 9.5) * (2.6 + pose.effort * 3.8);
                const tailX = pose.shoulderX - 28 - pose.effort * 8;
                const tailY = pose.shoulderY + pose.scarfTrailY + wave;
                const midX = pose.shoulderX - 14;
                const midY = pose.shoulderY + pose.scarfTrailY * 0.45 + wave * 0.45;
                smScarf.setAttribute(
                    'd',
                    `M${pose.shoulderX.toFixed(1)} ${(pose.shoulderY + 1).toFixed(1)} Q${midX.toFixed(1)} ${midY.toFixed(1)} ${tailX.toFixed(1)} ${tailY.toFixed(1)} Q${(midX + 1).toFixed(1)} ${(midY + 8.5).toFixed(1)} ${pose.shoulderX.toFixed(1)} ${(pose.shoulderY + 6).toFixed(1)} Z`
                );
                smScarfKnot.setAttribute('cx', (pose.shoulderX + 1.5).toFixed(1));
                smScarfKnot.setAttribute('cy', (pose.shoulderY + 2.5).toFixed(1));
            }

            if (smShadow) {
                smShadow.setAttribute('opacity', pose.shadowOpacity.toFixed(2));
            }

            if (smRing) {
                smRing.setAttribute('cy', pose.ringLocalY.toFixed(1));
                smRing.setAttribute('opacity', pose.ropeOpacity.toFixed(2));
            }
            if (smRope) {
                smRope.setAttribute('d', `M80 ${pose.ringLocalY.toFixed(1)} L80 ${pose.ropeEndY.toFixed(1)}`);
                smRope.setAttribute('stroke-dashoffset', pose.ropeDashOffset.toFixed(1));
                smRope.setAttribute('opacity', pose.ropeOpacity.toFixed(2));
            }
            if (smTassel) {
                smTassel.setAttribute(
                    'd',
                    `M80 ${pose.ropeEndY.toFixed(1)} L76 ${(pose.ropeEndY + 9).toFixed(1)} M80 ${pose.ropeEndY.toFixed(1)} L80 ${(pose.ropeEndY + 11).toFixed(1)} M80 ${pose.ropeEndY.toFixed(1)} L84 ${(pose.ropeEndY + 9).toFixed(1)}`
                );
                smTassel.setAttribute('opacity', pose.ropeOpacity.toFixed(2));
            }

            if (smSparks) {
                smSparks.setAttribute('opacity', pose.sparkAlpha.toFixed(2));
                smSparks.setAttribute('transform', `translate(0, ${pose.sparkOffsetY.toFixed(1)})`);
            }
            if (smSaluteSpark) {
                smSaluteSpark.setAttribute('opacity', pose.saluteSparkAlpha.toFixed(2));
            }
        }

        /**
         * MODE A: Exact 5.0-second Downward Pull Transition (Landing Page -> Login Form)
         */
        function runLoginPullTransition(targetUrl, titleText) {
            const totalDuration = 5000;
            const pullEnd = 3750;
            const saluteStart = 3650;
            const saluteEnd = 4350;
            const actorFadeStart = 4520;
            const actorFadeEnd = 4920;

            if (matTitle) matTitle.textContent = titleText || 'Portal e-Pusda';
            if (matSub) matSub.textContent = 'Kwartir Cabang Gerakan Pramuka Kabupaten Bogor';
            if (matCurtain) matCurtain.style.transform = 'translate3d(0, -100%, 0)';

            veil.classList.add('is-mat-mode');
            veil.setAttribute('aria-hidden', 'false');
            void veil.offsetWidth;
            veil.classList.add('is-active');

            const matSpring = { value: 0, velocity: 0 };
            const effortSpring = { value: 0, velocity: 0 };
            const startAt = performance.now();
            let lastTime = startAt;

            const tick = (now) => {
                const elapsed = now - startAt;
                const dt = Math.max(0.001, (now - lastTime) / 1000);
                lastTime = now;

                const pullRatio = clamp(elapsed / pullEnd, 0, 1);
                const wave = sampleContinuousWave(pullRatio, 4, 0.56);
                const matProgress = clamp(stepSpring(matSpring, wave.progress, 68, 16.5, dt), 0, 1);
                const effort = clamp(stepSpring(effortSpring, pullRatio >= 1 ? 0 : wave.effort, 72, 16, dt), 0, 1);

                const vh = window.innerHeight || 800;
                const curtainY = matProgress * vh;

                if (matCurtain) {
                    const offsetPct = (matProgress - 1) * 100;
                    matCurtain.style.transform = `translate3d(0, ${offsetPct.toFixed(3)}%, 0)`;
                }
                if (grainBottom) {
                    const grainY = (matProgress * 280) % 18;
                    grainBottom.style.transform = `translate3d(0, ${grainY.toFixed(2)}px, 0)`;
                }

                updateCrestReveal(matProgress);

                // Smooth floor landing via C2 smoothMin (eliminates abrupt bottom stop)
                const floorY = Math.max(24, vh - 186);
                const stickmanTop = smoothMin(curtainY - 14, floorY, 34);
                const floorPlant = smoothstep(floorY - 46, floorY - 4, curtainY);

                const introFade = smoothstep(0, 320, elapsed);
                const outroFade = 1 - smoothstep(actorFadeStart, actorFadeEnd, elapsed);
                const actorOpacity = introFade * outroFade;

                if (stickmanActor) {
                    stickmanActor.style.transform = `translate3d(0, ${stickmanTop.toFixed(2)}px, 0)`;
                    stickmanActor.style.opacity = actorOpacity.toFixed(3);
                }

                const saluteBlend = smootherstep(saluteStart, saluteEnd, elapsed);
                const activePull = effort * (1 - saluteBlend);

                const hipX = lerp(52 - activePull * 5.8, 58, saluteBlend);
                const hipY = lerp(112 + activePull * 9.5 + floorPlant * 3, 110, saluteBlend);
                const shoulderX = lerp(57 - activePull * 9.2, 60, saluteBlend);
                const shoulderY = lerp(74 + activePull * 8.2 + floorPlant * 2.5, 72, saluteBlend);
                const headX = lerp(shoulderX + 2.8 - activePull * 2.2, shoulderX + 1, saluteBlend);
                const headY = lerp(shoulderY - 18 + activePull * 1.2, shoulderY - 19, saluteBlend);
                const headTilt = lerp(-activePull * 9.5 + wave.handAlt * 2.4, -1.5, saluteBlend);

                const frontFootX = lerp(41 - activePull * 1.8, 51, saluteBlend);
                const backFootX = lerp(70 + activePull * 2.2, 67, saluteBlend);

                const ringLocalY = clamp((curtainY + 8) - stickmanTop, 16, 172);
                const baseGripY = clamp(ringLocalY + 30 + activePull * 16, 46, 118);

                // Alternating hand-over-hand cadence along the golden rope
                const handSpread = 13 * (1 - saluteBlend);
                const frontPullY = clamp(baseGripY + wave.handAlt * handSpread, 42, 122);
                const backPullY = clamp(baseGripY - wave.handAlt * handSpread, 38, 116);

                const frontHandX = lerp(80, headX + 12, saluteBlend);
                const frontHandY = lerp(frontPullY, headY - 5, saluteBlend);
                const backHandX = lerp(80, hipX - 13, saluteBlend);
                const backHandY = lerp(backPullY, hipY - 2, saluteBlend);

                const ropeRetract = smootherstep(saluteStart - 120, saluteStart + 260, elapsed);
                const fullRopeEnd = clamp(Math.max(ringLocalY + 22, Math.max(frontPullY, backPullY) + 18), 44, 166);
                const ropeEndY = lerp(fullRopeEnd, ringLocalY + 6, ropeRetract);

                paintStickmanPose({
                    hipX,
                    hipY,
                    shoulderX,
                    shoulderY,
                    headX,
                    headY,
                    headTilt,
                    frontFootX,
                    frontFootY: 158,
                    backFootX,
                    backFootY: 158,
                    frontHandX,
                    frontHandY,
                    backHandX,
                    backHandY,
                    frontElbowBend: 1,
                    backElbowBend: saluteBlend > 0.5 ? -1 : 1,
                    spineCurveX: -activePull * 3.8,
                    spineCurveY: 0,
                    scarfTrailY: 2 - activePull * 10,
                    effort: activePull,
                    timeSec: elapsed / 1000,
                    shadowOpacity: floorPlant * 0.85,
                    ringLocalY,
                    ropeEndY,
                    ropeDashOffset: -matProgress * 120,
                    ropeOpacity: clamp(1 - ropeRetract * 1.15, 0, 1),
                    sparkAlpha: smoothstep(0.62, 0.95, activePull) * 0.85,
                    sparkOffsetY: frontPullY - 68,
                    saluteSparkAlpha: smoothstep(0.65, 1, saluteBlend) * outroFade,
                });

                if (elapsed < totalDuration) {
                    activeRaf = window.requestAnimationFrame(tick);
                } else {
                    try {
                        window.sessionStorage.setItem(
                            TRANSITION_STORAGE_KEY,
                            JSON.stringify({ to: 'login', at: Date.now() })
                        );
                    } catch {
                        // Ignore restricted storage contexts
                    }
                    window.location.assign(targetUrl.href);
                }
            };

            activeRaf = window.requestAnimationFrame(tick);
        }

        /**
         * MODE B: Polished Stickman Bottom->Top Curtain Hoist (Login / Dashboard -> Landing Page)
         */
        function runHomeHoistTransition(targetUrl, titleText) {
            const totalDuration = 2800;
            const hoistEnd = 2050;
            const saluteStart = 1980;
            const saluteEnd = 2420;
            const actorFadeStart = 2450;
            const actorFadeEnd = 2760;

            if (matTitle) matTitle.textContent = titleText || 'Smart Scout';
            if (matSub) matSub.textContent = 'Kwartir Cabang Gerakan Pramuka Kabupaten Bogor';
            if (matCurtain) matCurtain.style.transform = 'translate3d(0, 100%, 0)';

            veil.classList.add('is-return-mode');
            veil.setAttribute('aria-hidden', 'false');
            void veil.offsetWidth;
            veil.classList.add('is-active');

            const matSpring = { value: 0, velocity: 0 };
            const effortSpring = { value: 0, velocity: 0 };
            const startAt = performance.now();
            let lastTime = startAt;

            const tick = (now) => {
                const elapsed = now - startAt;
                const dt = Math.max(0.001, (now - lastTime) / 1000);
                lastTime = now;

                const hoistRatio = clamp(elapsed / hoistEnd, 0, 1);
                const wave = sampleContinuousWave(hoistRatio, 3, 0.48);
                const matProgress = clamp(stepSpring(matSpring, wave.progress, 74, 17, dt), 0, 1);
                const effort = clamp(stepSpring(effortSpring, hoistRatio >= 1 ? 0 : wave.effort, 74, 16.5, dt), 0, 1);

                const vh = window.innerHeight || 800;
                // Curtain rises smoothly from bottom (+100%) to top (0%)
                const offsetPct = (1 - matProgress) * 100;
                const rollerY = (1 - matProgress) * vh;

                if (matCurtain) {
                    matCurtain.style.transform = `translate3d(0, ${offsetPct.toFixed(3)}%, 0)`;
                }
                if (grainTop) {
                    const grainY = 18 - ((matProgress * 220) % 18);
                    grainTop.style.transform = `translate3d(0, ${grainY.toFixed(2)}px, 0)`;
                }

                updateCrestReveal(matProgress);

                // Stickman rises locked right beneath the rising top golden bamboo roller (zero floating gap)
                const desiredTop = rollerY - 28;
                const ceilingStop = 32;
                const stickmanTop = smoothMax(desiredTop, ceilingStop, 38);

                const introFade = smoothstep(0, 220, elapsed);
                const outroFade = 1 - smoothstep(actorFadeStart, actorFadeEnd, elapsed);
                const actorOpacity = introFade * outroFade;

                if (stickmanActor) {
                    stickmanActor.style.transform = `translate3d(0, ${stickmanTop.toFixed(2)}px, 0)`;
                    stickmanActor.style.opacity = actorOpacity.toFixed(3);
                }

                const saluteBlend = smootherstep(saluteStart, saluteEnd, elapsed);
                const activeHoist = effort * (1 - saluteBlend);

                // Athletic upward hoisting posture: crouches slightly then pushes upward into roller bar
                const hipX = lerp(60 + activeHoist * 2, 58, saluteBlend);
                const hipY = lerp(114 - activeHoist * 8, 110, saluteBlend);
                const shoulderX = lerp(61 + activeHoist * 3, 60, saluteBlend);
                const shoulderY = lerp(75 - activeHoist * 8, 72, saluteBlend);
                const headX = lerp(shoulderX + 1.5, shoulderX + 1, saluteBlend);
                const headY = lerp(shoulderY - 18.5, shoulderY - 19, saluteBlend);
                const headTilt = lerp(-6 - activeHoist * 5, -1.5, saluteBlend);

                const frontFootX = lerp(45 - activeHoist * 1.5, 51, saluteBlend);
                const backFootX = lerp(73 + activeHoist * 1.5, 67, saluteBlend);

                // Both hands stay physically locked against the rising golden bamboo roller bar (natural bent elbows)
                const barLocalY = clamp(rollerY - stickmanTop + 2, 22, 42);
                const pushAlt = wave.handAlt * 3.5 * (1 - saluteBlend);

                const frontHandX = lerp(74, headX + 12, saluteBlend);
                const frontHandY = lerp(barLocalY + pushAlt, headY - 5, saluteBlend);
                const backHandX = lerp(52, hipX - 13, saluteBlend);
                const backHandY = lerp(barLocalY - pushAlt, hipY - 2, saluteBlend);

                paintStickmanPose({
                    hipX,
                    hipY,
                    shoulderX,
                    shoulderY,
                    headX,
                    headY,
                    headTilt,
                    frontFootX,
                    frontFootY: 158,
                    backFootX,
                    backFootY: 158,
                    frontHandX,
                    frontHandY,
                    backHandX,
                    backHandY,
                    frontElbowBend: 1,
                    backElbowBend: -1,
                    spineCurveX: activeHoist * 3.5,
                    spineCurveY: 0,
                    scarfTrailY: 12 + activeHoist * 10,
                    effort: activeHoist,
                    timeSec: elapsed / 1000,
                    shadowOpacity: smoothstep(0.65, 1, matProgress) * 0.55,
                    ringLocalY: 20,
                    ropeEndY: 20,
                    ropeDashOffset: 0,
                    ropeOpacity: 0,
                    sparkAlpha: smoothstep(0.6, 0.94, activeHoist) * 0.8,
                    sparkOffsetY: barLocalY - 64,
                    saluteSparkAlpha: smoothstep(0.65, 1, saluteBlend) * outroFade,
                });

                if (elapsed < totalDuration) {
                    activeRaf = window.requestAnimationFrame(tick);
                } else {
                    try {
                        window.sessionStorage.setItem(
                            TRANSITION_STORAGE_KEY,
                            JSON.stringify({ to: 'home', at: Date.now() })
                        );
                    } catch {
                        // Ignore restricted storage contexts
                    }
                    window.location.assign(targetUrl.href);
                }
            };

            activeRaf = window.requestAnimationFrame(tick);
        }

        document.addEventListener('click', (event) => {
            if (isNavigating || prefersReducedMotion()) return;
            if (event.defaultPrevented || event.button !== 0) return;
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

            const link = event.target.closest('a[data-route-veil]');
            if (!link) return;

            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || link.target === '_blank') return;

            let targetUrl;
            try {
                targetUrl = new URL(href, window.location.origin);
            } catch {
                return;
            }
            if (targetUrl.origin !== window.location.origin) return;

            event.preventDefault();
            isNavigating = true;

            // Warm server/browser cache during the animation for instant zero-stall page handoff
            try {
                window.fetch(targetUrl.href, { credentials: 'same-origin' }).catch(() => {});
            } catch {
                // Ignore prefetch errors
            }

            const mode = link.getAttribute('data-route-veil') || 'login';
            const titleText = link.getAttribute('data-veil-title') || '';
            veil.classList.remove('is-mat-mode', 'is-return-mode');

            if (mode === 'home') {
                runHomeHoistTransition(targetUrl, titleText || 'Smart Scout');
            } else {
                runLoginPullTransition(targetUrl, titleText || 'Portal e-Pusda');
            }
        });
    }

    /* ----------------------------------------------------------------------
     * 5. Dynamic Script Lazy Loader (2.92MB Bogor GeoJSON)
     * ---------------------------------------------------------------------- */
    window.loadScoutScriptOnce = function (src) {
        window.__scoutLoadedScripts = window.__scoutLoadedScripts || {};
        if (window.__scoutLoadedScripts[src]) {
            return window.__scoutLoadedScripts[src];
        }

        window.__scoutLoadedScripts[src] = new Promise((resolve, reject) => {
            const existing = document.querySelector(`script[src="${src}"]`);
            if (existing && existing.dataset.loaded === '1') {
                resolve();
                return;
            }

            const script = document.createElement('script');
            script.src = src;
            script.async = true;
            script.onload = () => {
                script.dataset.loaded = '1';
                resolve();
            };
            script.onerror = () => reject(new Error(`Gagal memuat aset: ${src}`));
            document.head.appendChild(script);
        });

        return window.__scoutLoadedScripts[src];
    };

    /* ----------------------------------------------------------------------
     * 6. Clipboard Helper for Kontak Section
     * ---------------------------------------------------------------------- */
    window.copyScoutText = async function (text) {
        if (!text) return false;
        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(text);
                return true;
            }
        } catch {
            // Fall through to legacy textarea fallback
        }

        const area = document.createElement('textarea');
        area.value = text;
        area.setAttribute('readonly', '');
        area.style.position = 'fixed';
        area.style.opacity = '0';
        document.body.appendChild(area);
        area.select();
        let ok = false;
        try {
            ok = document.execCommand('copy');
        } catch {
            ok = false;
        }
        document.body.removeChild(area);
        return ok;
    };

    document.addEventListener('DOMContentLoaded', () => {
        completeIncomingTransition();
        initProgressiveReveals();
        initLeaderCardPhysics();
        initRouteTransitions();
    });
})();
