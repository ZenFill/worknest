import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger);
gsap.defaults({ duration: 0.6, ease: 'power3.out' });

export function initMotion() {
    const mm = gsap.matchMedia();

    mm.add(
        {
            reduceMotion: '(prefers-reduced-motion: reduce)',
            allowMotion: '(prefers-reduced-motion: no-preference)',
        },
        (context) => {
            const { reduceMotion } = context.conditions;

            if (reduceMotion) {
                return () => {};
            }

            // 1. Calm, velvety global Lenis smooth scrolling across scrollable pages
            let lenis = null;
            let tick = null;

            if (document.body.dataset.disableLenis !== 'true') {
                lenis = new Lenis({
                    duration: 1.25,
                    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                    smoothWheel: true,
                    wheelMultiplier: 0.9,
                    anchors: true,
                });

                window.worknestLenis = lenis;
                lenis.on('scroll', ScrollTrigger.update);

                tick = (time) => lenis.raf(time * 1000);
                gsap.ticker.add(tick);
                gsap.ticker.lagSmoothing(0);
            }

            // 2. Gentle below-the-fold scroll reveal ONLY (never hides visible content -> zero blink)
            const cards = gsap.utils.toArray('[data-reveal-card]');
            const belowFold = cards.filter(
                (card) => card.getBoundingClientRect().top > window.innerHeight + 28
            );

            if (belowFold.length > 0) {
                gsap.set(belowFold, { opacity: 0, y: 22 });
                ScrollTrigger.batch(belowFold, {
                    start: 'top 92%',
                    once: true,
                    interval: 0.08,
                    batchMax: 6,
                    onEnter: (batch) => {
                        gsap.to(batch, {
                            opacity: 1,
                            y: 0,
                            duration: 0.72,
                            stagger: 0.09,
                            ease: 'power3.out',
                            overwrite: true,
                            clearProps: 'transform,opacity',
                        });
                    },
                });
            }

            // 3. Subtle scroll-aware shadow on sticky navbar
            const stickyHeader = document.querySelector('[data-sticky-header]');
            const onHeaderScroll = () => {
                if (!stickyHeader) return;
                stickyHeader.classList.toggle('wn-header-scrolled', window.scrollY > 12);
            };
            window.addEventListener('scroll', onHeaderScroll, { passive: true });
            onHeaderScroll();

            return () => {
                window.removeEventListener('scroll', onHeaderScroll);
                if (tick) gsap.ticker.remove(tick);
                if (lenis) {
                    lenis.destroy();
                    window.worknestLenis = null;
                }
            };
        }
    );
}

/**
 * Calm, unhurried 2-phase category filter transition (zero jumping or squashing).
 */
export function initSpaceCategoryFilter() {
    const pills = Array.from(document.querySelectorAll('[data-flip-filter]'));
    const grid = document.querySelector('[data-space-grid]');
    if (!pills.length || !grid) return;

    const cards = Array.from(grid.querySelectorAll('[data-space-card]'));
    const emptyState = document.querySelector('[data-flip-empty]');
    const counterEl = document.querySelector('[data-space-count]');
    const searchTypeInput = document.querySelector('[data-search-type-input]');
    const sortTypeInput = document.querySelector('[data-sort-type-input]');
    const serverType = grid.dataset.serverType || '';

    let activeType = pills.find((p) => p.dataset.active === 'true')?.dataset.flipFilter || 'all';
    let isTransitioning = false;

    const updatePills = (selectedPill) => {
        pills.forEach((btn) => {
            const active = btn === selectedPill;
            btn.dataset.active = active ? 'true' : 'false';
            btn.classList.toggle('border-[#0284C7]', active);
            btn.classList.toggle('text-[#0284C7]', active);
            btn.classList.toggle('bg-white', active);
            btn.classList.toggle('rounded-t-xl', active);
            btn.classList.toggle('border-transparent', !active);
            btn.classList.toggle('text-slate-500', !active);
        });

        const val = selectedPill.dataset.flipFilter || '';
        const normalized = val === 'all' ? '' : val;
        if (searchTypeInput) searchTypeInput.value = normalized;
        if (sortTypeInput) sortTypeInput.value = normalized;
    };

    const applyFilter = (targetType) => {
        const matching = [];
        cards.forEach((card) => {
            const matches = targetType === 'all' || card.dataset.roomType === targetType;
            card.classList.toggle('hidden', !matches);
            if (matches) matching.push(card);
        });

        if (counterEl) counterEl.textContent = String(matching.length);
        if (emptyState) emptyState.classList.toggle('hidden', matching.length > 0);

        return matching;
    };

    pills.forEach((pill) => {
        pill.addEventListener('click', (event) => {
            event.preventDefault();
            const targetType = pill.dataset.flipFilter || 'all';
            if (targetType === activeType && !isTransitioning) return;

            // If server pre-filtered by a specific room type, reload with the new category so other types appear
            if (serverType !== '') {
                const nextUrl = new URL(window.location.href);
                if (targetType === 'all') {
                    nextUrl.searchParams.delete('type');
                } else {
                    nextUrl.searchParams.set('type', targetType);
                }
                nextUrl.hash = 'katalog-ruangan';
                window.location.href = nextUrl.toString();
                return;
            }

            activeType = targetType;
            updatePills(pill);

            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            gsap.killTweensOf(cards);

            if (reduceMotion) {
                const matching = applyFilter(targetType);
                gsap.set(matching, { clearProps: 'transform,opacity' });
                ScrollTrigger.refresh();
                return;
            }

            isTransitioning = true;
            const lockedHeight = grid.offsetHeight;
            grid.style.minHeight = `${lockedHeight}px`;

            const currentlyVisible = cards.filter((c) => !c.classList.contains('hidden'));

            const revealNext = () => {
                const matching = applyFilter(targetType);
                if (matching.length === 0) {
                    grid.style.minHeight = '';
                    isTransitioning = false;
                    ScrollTrigger.refresh();
                    return;
                }

                gsap.fromTo(
                    matching,
                    { opacity: 0, y: 16 },
                    {
                        opacity: 1,
                        y: 0,
                        duration: 0.56,
                        stagger: 0.07,
                        ease: 'power3.out',
                        clearProps: 'transform,opacity',
                        onComplete: () => {
                            grid.style.minHeight = '';
                            isTransitioning = false;
                            ScrollTrigger.refresh();
                        },
                    }
                );
            };

            if (currentlyVisible.length > 0) {
                gsap.to(currentlyVisible, {
                    opacity: 0,
                    y: 10,
                    duration: 0.26,
                    ease: 'power2.inOut',
                    onComplete: revealNext,
                });
            } else {
                revealNext();
            }
        });
    });

    // Category shortcut cards glide smoothly to catalog and activate matching tab
    document.querySelectorAll('[data-category-jump]').forEach((card) => {
        card.addEventListener('click', () => {
            const targetType = card.dataset.categoryJump;
            const matchingTab = pills.find((p) => p.dataset.flipFilter === targetType);
            matchingTab?.click();

            const catalog = document.getElementById('katalog-ruangan');
            if (!catalog) return;

            if (window.worknestLenis) {
                window.worknestLenis.scrollTo(catalog, { offset: -76, duration: 1.05 });
            } else {
                catalog.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
}

/**
 * Calm, unhurried GSAP switcher between Sign In and Create Account with simultaneous visual cross-fade.
 */
export function initAuthSwitcher() {
    const shell = document.querySelector('[data-auth-shell]');
    if (!shell) return;

    const indicator = shell.querySelector('[data-auth-indicator]');
    const triggers = Array.from(shell.querySelectorAll('[data-auth-switch]'));
    const loginFormPanel = shell.querySelector('[data-auth-panel="login"]');
    const registerFormPanel = shell.querySelector('[data-auth-panel="register"]');
    const loginVisual = shell.querySelector('[data-auth-visual="login"]');
    const registerVisual = shell.querySelector('[data-auth-visual="register"]');

    if (!loginFormPanel || !registerFormPanel || !loginVisual || !registerVisual) return;

    let currentMode = shell.dataset.initialMode === 'register' ? 'register' : 'login';

    const syncTabStyles = (mode, immediate = false) => {
        shell.querySelectorAll('[data-auth-tab]').forEach((btn) => {
            const active = btn.dataset.authTab === mode;
            btn.classList.toggle('text-[#0284C7]', active);
            btn.classList.toggle('text-slate-500', !active);
            btn.setAttribute('aria-selected', String(active));
        });

        if (indicator) {
            const xPercent = mode === 'register' ? 100 : 0;
            if (immediate) {
                gsap.set(indicator, { xPercent });
            } else {
                gsap.to(indicator, { xPercent, duration: 0.48, ease: 'power3.inOut' });
            }
        }
    };

    const switchMode = (targetMode, pushUrl = true) => {
        if (targetMode === currentMode) return;

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const goingToRegister = targetMode === 'register';

        const outgoingForm = goingToRegister ? loginFormPanel : registerFormPanel;
        const incomingForm = goingToRegister ? registerFormPanel : loginFormPanel;
        const outgoingVisual = goingToRegister ? loginVisual : registerVisual;
        const incomingVisual = goingToRegister ? registerVisual : loginVisual;
        const direction = goingToRegister ? 1 : -1;

        currentMode = targetMode;
        syncTabStyles(targetMode, reduceMotion);

        if (pushUrl) {
            const nextUrl = targetMode === 'register' ? shell.dataset.registerUrl : shell.dataset.loginUrl;
            const nextTitle =
                targetMode === 'register' ? 'Buat Akun — WorkNest' : 'Masuk — WorkNest';
            if (nextUrl) {
                window.history.pushState({ authMode: targetMode }, nextTitle, nextUrl);
                document.title = nextTitle;
            }
        }

        gsap.killTweensOf([outgoingForm, incomingForm, outgoingVisual, incomingVisual]);

        if (reduceMotion) {
            outgoingForm.classList.add('hidden');
            incomingForm.classList.remove('hidden');
            outgoingVisual.classList.add('opacity-0', 'pointer-events-none');
            outgoingVisual.classList.remove('opacity-100');
            incomingVisual.classList.remove('opacity-0', 'pointer-events-none');
            incomingVisual.classList.add('opacity-100');
            return;
        }

        // Smooth simultaneous cross-fade on stacked left visual panel
        outgoingVisual.classList.add('pointer-events-none');
        incomingVisual.classList.remove('pointer-events-none', 'opacity-0');
        incomingVisual.classList.add('opacity-100');

        gsap.to(outgoingVisual, {
            opacity: 0,
            scale: 0.98,
            duration: 0.46,
            ease: 'power2.inOut',
        });

        gsap.fromTo(
            incomingVisual,
            { opacity: 0, scale: 1.025 },
            { opacity: 1, scale: 1, duration: 0.56, ease: 'power3.out', clearProps: 'transform' }
        );

        // Unhurried directional form glide
        gsap.to(outgoingForm, {
            opacity: 0,
            x: -16 * direction,
            duration: 0.24,
            ease: 'power2.inOut',
            onComplete: () => {
                outgoingForm.classList.add('hidden');
                incomingForm.classList.remove('hidden');
                gsap.fromTo(
                    incomingForm,
                    { opacity: 0, x: 18 * direction },
                    {
                        opacity: 1,
                        x: 0,
                        duration: 0.44,
                        ease: 'power3.out',
                        clearProps: 'transform,opacity',
                        onComplete: () => {
                            incomingForm.querySelector('input:not([type="hidden"])')?.focus();
                        },
                    }
                );
            },
        });
    };

    syncTabStyles(currentMode, true);

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            const mode = trigger.dataset.authSwitch;
            if (mode === 'login' || mode === 'register') {
                switchMode(mode, true);
            }
        });
    });

    window.addEventListener('popstate', () => {
        const mode = window.location.pathname.includes('register') ? 'register' : 'login';
        switchMode(mode, false);
    });
}

/**
 * Smooth, non-hiding KPI number count-up for Member & Admin dashboards.
 */
export function initCountUpNumbers() {
    const targets = document.querySelectorAll('[data-count-up]');
    if (!targets.length) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    targets.forEach((el) => {
        const endVal = Number(el.dataset.countUp || 0);
        const prefix = el.dataset.countPrefix || '';
        if (!Number.isFinite(endVal) || endVal <= 0) return;

        const counter = { val: 0 };
        gsap.to(counter, {
            val: endVal,
            duration: 0.9,
            ease: 'power2.out',
            onUpdate: () => {
                const formatted = Math.round(counter.val).toLocaleString('id-ID');
                el.textContent = `${prefix}${formatted}`;
            },
        });
    });
}
