/**
 * Smart Scout Kwarcab Kabupaten Bogor
 * 3D Leadership Portrait Physics, Progressive Reveal, 3-Second Login Lazy Loader
 * & Seamless Bidirectional Login <-> Home Page Transitions
 */
(function () {
    'use strict';

    const TRANSITION_STORAGE_KEY = 'scout_page_transition';
    const RING_CIRCUMFERENCE = 289.03;

    const prefersReducedMotion = () =>
        Boolean(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

    const hasFinePointer = () =>
        Boolean(window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches);

    /* ----------------------------------------------------------------------
     * 1. Incoming Seamless Curtain Reveal (Completes cross-page transition)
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

        // Let first frame settle, then glide the entry curtain cleanly away
        window.requestAnimationFrame(() => {
            window.requestAnimationFrame(() => {
                html.classList.add('scout-entry-reveal');
            });
        });

        window.setTimeout(() => {
            html.classList.remove('scout-entry-to-login', 'scout-entry-to-home', 'scout-entry-reveal');
        }, 1050);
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
     * 3. 3D Pointer-Tracked Physics for Leadership Profile Dossier Cards
     * ---------------------------------------------------------------------- */
    function initLeaderCardPhysics() {
        if (prefersReducedMotion() || !hasFinePointer()) return;

        const cards = document.querySelectorAll('.leader-dossier-card');
        if (!cards.length) return;

        cards.forEach((card) => {
            let rafId = null;
            let lastEvent = null;

            const applyTilt = () => {
                rafId = null;
                if (!lastEvent) return;

                const rect = card.getBoundingClientRect();
                if (!rect.width || !rect.height) return;

                const clampedX = Math.max(0, Math.min(1, (lastEvent.clientX - rect.left) / rect.width));
                const clampedY = Math.max(0, Math.min(1, (lastEvent.clientY - rect.top) / rect.height));

                const rotateY = (clampedX - 0.5) * 9.5;
                const rotateX = (0.5 - clampedY) * 8.5;
                const parallaxX = (clampedX - 0.5) * 14;
                const parallaxY = (clampedY - 0.5) * 10;

                card.style.setProperty('--rx', `${rotateX.toFixed(2)}deg`);
                card.style.setProperty('--ry', `${rotateY.toFixed(2)}deg`);
                card.style.setProperty('--gx', `${(clampedX * 100).toFixed(1)}%`);
                card.style.setProperty('--gy', `${(clampedY * 100).toFixed(1)}%`);
                card.style.setProperty('--px', `${parallaxX.toFixed(2)}px`);
                card.style.setProperty('--py', `${parallaxY.toFixed(2)}px`);
            };

            card.addEventListener('pointerenter', () => {
                card.classList.add('is-tilting');
            });

            card.addEventListener('pointermove', (event) => {
                lastEvent = event;
                if (!rafId) {
                    rafId = window.requestAnimationFrame(applyTilt);
                }
            });

            card.addEventListener('pointerleave', () => {
                if (rafId) {
                    window.cancelAnimationFrame(rafId);
                    rafId = null;
                }
                lastEvent = null;
                card.classList.remove('is-tilting');
                card.style.setProperty('--rx', '0deg');
                card.style.setProperty('--ry', '0deg');
                card.style.setProperty('--px', '0px');
                card.style.setProperty('--py', '0px');
            });
        });
    }

    /* ----------------------------------------------------------------------
     * 4. Custom 3-Second Login Lazy Loader & Reverse Login -> Home Transition
     * ---------------------------------------------------------------------- */
    function initRouteTransitions() {
        const veil = document.getElementById('scout-route-veil');
        if (!veil) return;

        const labelEl = veil.querySelector('[data-veil-label]');
        const subEl = veil.querySelector('[data-veil-sub]');
        const pctEl = veil.querySelector('[data-veil-pct]');
        const barEl = veil.querySelector('[data-veil-bar]');
        const circleEl = veil.querySelector('[data-veil-circle]');
        const stageTagEl = veil.querySelector('[data-veil-stage]');

        let activeRaf = null;
        let isNavigating = false;

        const resetVeil = () => {
            if (activeRaf) {
                window.cancelAnimationFrame(activeRaf);
                activeRaf = null;
            }
            isNavigating = false;
            veil.classList.remove('is-active', 'is-reverse', 'is-complete');
            veil.setAttribute('aria-hidden', 'true');
            if (barEl) barEl.style.transform = 'scaleX(0)';
            if (circleEl) circleEl.style.strokeDashoffset = String(RING_CIRCUMFERENCE);
            if (pctEl) pctEl.textContent = '0%';
        };

        window.addEventListener('pageshow', () => {
            resetVeil();
            document.documentElement.classList.remove('scout-entry-to-login', 'scout-entry-to-home', 'scout-entry-reveal');
        });

        const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);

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

            const mode = link.getAttribute('data-route-veil') || 'login';
            const isReturnHome = mode === 'home';

            // Login gets the requested 3-second choreographed lazy loader;
            // returning from Login -> Home gets a brisk, fluid 950ms reverse curtain sweep.
            const totalDuration = isReturnHome ? 950 : 3000;
            const progressPhase = isReturnHome ? 700 : 2580;

            const stages = isReturnHome
                ? [
                      { at: 0, text: 'Menutup sesi formulir masuk...' },
                      { at: 45, text: 'Menyiapkan Beranda Smart Scout Kabupaten Bogor...' },
                      { at: 96, text: 'Beranda siap ditampilkan' },
                  ]
                : [
                      { at: 0, text: 'Menyiapkan gerbang autentikasi Portal e-Pusda...' },
                      { at: 36, text: 'Memuat tingkatan hak akses & kode keamanan 4 digit...' },
                      { at: 74, text: 'Menyelaraskan sesi pengurus Kwarcab Kabupaten Bogor...' },
                      { at: 99, text: 'Selesai memuat - Membuka halaman masuk' },
                  ];

            veil.classList.remove('is-complete', 'is-reverse');
            if (isReturnHome) {
                veil.classList.add('is-reverse');
            }

            if (labelEl) {
                labelEl.textContent = link.getAttribute('data-veil-title') || (isReturnHome ? 'Beranda Smart Scout' : 'Portal e-Pusda');
            }
            if (stageTagEl) {
                stageTagEl.textContent = isReturnHome ? 'Kembali ke Beranda' : 'Smart Scout Kwarcab Bogor';
            }
            if (subEl) {
                subEl.textContent = stages[0].text;
            }
            if (barEl) barEl.style.transform = 'scaleX(0)';
            if (circleEl) circleEl.style.strokeDashoffset = String(RING_CIRCUMFERENCE);
            if (pctEl) pctEl.textContent = '0%';

            veil.setAttribute('aria-hidden', 'false');
            // Force reflow when toggling reverse direction before activating
            void veil.offsetWidth;
            veil.classList.add('is-active');

            const startAt = performance.now();
            let completedMarked = false;

            const tick = (now) => {
                const elapsed = now - startAt;
                const rawRatio = Math.min(1, elapsed / progressPhase);
                const eased = easeOutCubic(rawRatio);
                const pct = Math.round(eased * 100);

                if (pctEl) pctEl.textContent = `${pct}%`;
                if (barEl) barEl.style.transform = `scaleX(${eased.toFixed(4)})`;
                if (circleEl) {
                    const offset = RING_CIRCUMFERENCE * (1 - eased);
                    circleEl.style.strokeDashoffset = offset.toFixed(2);
                }

                if (subEl) {
                    let currentStageText = stages[0].text;
                    for (let i = 0; i < stages.length; i += 1) {
                        if (pct >= stages[i].at) {
                            currentStageText = stages[i].text;
                        }
                    }
                    if (subEl.textContent !== currentStageText) {
                        subEl.textContent = currentStageText;
                    }
                }

                if (rawRatio >= 1 && !completedMarked) {
                    completedMarked = true;
                    veil.classList.add('is-complete');
                }

                if (elapsed < totalDuration) {
                    activeRaf = window.requestAnimationFrame(tick);
                } else {
                    try {
                        window.sessionStorage.setItem(
                            TRANSITION_STORAGE_KEY,
                            JSON.stringify({
                                to: isReturnHome ? 'home' : 'login',
                                at: Date.now(),
                            })
                        );
                    } catch {
                        // Ignore restricted storage contexts
                    }
                    window.location.assign(targetUrl.href);
                }
            };

            activeRaf = window.requestAnimationFrame(tick);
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
