import gsap from 'gsap';

const IRIS_KEY = 'wn_iris_pending';
const WIPE_KEY = 'wn_wipe_pending';

function computeMaxRadius(x, y) {
    const dx = Math.max(x, window.innerWidth - x);
    const dy = Math.max(y, window.innerHeight - y);
    return Math.ceil(Math.hypot(dx, dy)) + 28;
}

function isNormalInternalLink(event, link) {
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
        return null;
    }
    const href = link.getAttribute('href');
    if (!href || href.startsWith('#')) return null;

    const targetUrl = new URL(link.href, window.location.href);
    if (targetUrl.origin !== window.location.origin) return null;
    if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search) {
        return null;
    }
    return targetUrl;
}

/**
 * Unified, zero-blink page curtain transitions:
 * 1. Curtain Iris ([data-iris-link]): circular reveal between main pages and Login/Register.
 * 2. Curtain Clip-Wipe ([data-wipe-link="in" | "out"]): horizontal clip-path sweep entering & leaving Room Detail.
 */
export function initPageCurtains() {
    const irisCurtain = document.getElementById('wn-iris-curtain');
    const irisEmblem = irisCurtain?.querySelector('[data-iris-emblem]');
    const wipeCurtain = document.getElementById('wn-wipe-curtain');
    const wipeEmblem = wipeCurtain?.querySelector('[data-wipe-emblem]');
    const wipeLabel = wipeCurtain?.querySelector('[data-wipe-label]');

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const resetAll = () => {
        document.documentElement.classList.remove(
            'wn-iris-entering',
            'wn-wipe-entering',
            'wn-curtain-active'
        );

        if (irisCurtain) {
            gsap.killTweensOf([irisCurtain, irisEmblem]);
            gsap.set(irisCurtain, {
                clipPath: 'circle(0px at 50% 50%)',
                visibility: 'hidden',
                pointerEvents: 'none',
            });
            if (irisEmblem) gsap.set(irisEmblem, { opacity: 0, scale: 0.92 });
        }

        if (wipeCurtain) {
            gsap.killTweensOf([wipeCurtain, wipeEmblem]);
            gsap.set(wipeCurtain, {
                clipPath: 'inset(0% 0% 0% 100%)',
                visibility: 'hidden',
                pointerEvents: 'none',
            });
            if (wipeEmblem) gsap.set(wipeEmblem, { opacity: 0, x: 0 });
        }
    };

    // 1A. Handle incoming Curtain Iris reveal
    const rawIris = sessionStorage.getItem(IRIS_KEY);
    if (rawIris && irisCurtain) {
        sessionStorage.removeItem(IRIS_KEY);
        let pending = null;
        try {
            pending = JSON.parse(rawIris);
        } catch {
            pending = null;
        }

        if (!reduceMotion && pending && Date.now() - pending.ts < 3500) {
            const cx = window.innerWidth / 2;
            const cy = window.innerHeight / 2;
            const maxR = computeMaxRadius(cx, cy);

            gsap.set(irisCurtain, {
                visibility: 'visible',
                pointerEvents: 'auto',
                clipPath: `circle(${maxR}px at ${cx}px ${cy}px)`,
            });
            if (irisEmblem) gsap.set(irisEmblem, { opacity: 1, scale: 1 });
            document.documentElement.classList.remove('wn-iris-entering');

            const tl = gsap.timeline({ onComplete: resetAll });
            if (irisEmblem) {
                tl.to(irisEmblem, { opacity: 0, scale: 0.9, duration: 0.3, ease: 'power2.inOut' }, 0.08);
            }
            tl.to(
                irisCurtain,
                {
                    clipPath: `circle(0px at ${cx}px ${cy}px)`,
                    duration: 0.78,
                    ease: 'power3.inOut',
                },
                0.12
            );
        } else {
            resetAll();
        }
    } else if (irisCurtain) {
        document.documentElement.classList.remove('wn-iris-entering');
    }

    // 1B. Handle incoming Curtain Clip-Wipe reveal
    const rawWipe = sessionStorage.getItem(WIPE_KEY);
    if (rawWipe && wipeCurtain) {
        sessionStorage.removeItem(WIPE_KEY);
        let pending = null;
        try {
            pending = JSON.parse(rawWipe);
        } catch {
            pending = null;
        }

        if (!reduceMotion && pending && Date.now() - pending.ts < 3500) {
            const direction = pending.dir === 'out' ? 'out' : 'in';
            // Entering detail ("in"): swept right->left, now opens away to the left (inset 0 100% 0 0)
            // Leaving detail ("out"): swept left->right, now opens away to the right (inset 0 0 0 100%)
            const revealClip = direction === 'out' ? 'inset(0% 0% 0% 100%)' : 'inset(0% 100% 0% 0%)';
            const driftX = direction === 'out' ? 24 : -24;

            if (wipeLabel) {
                wipeLabel.textContent = direction === 'out' ? 'Kembali ke katalog...' : 'Menyiapkan ruangan...';
            }

            gsap.set(wipeCurtain, {
                visibility: 'visible',
                pointerEvents: 'auto',
                clipPath: 'inset(0% 0% 0% 0%)',
            });
            if (wipeEmblem) gsap.set(wipeEmblem, { opacity: 1, x: 0 });
            document.documentElement.classList.remove('wn-wipe-entering');

            const tl = gsap.timeline({ onComplete: resetAll });
            if (wipeEmblem) {
                tl.to(
                    wipeEmblem,
                    { opacity: 0, x: driftX, duration: 0.3, ease: 'power2.inOut' },
                    0.08
                );
            }
            tl.to(
                wipeCurtain,
                {
                    clipPath: revealClip,
                    duration: 0.74,
                    ease: 'power3.inOut',
                },
                0.12
            );
        } else {
            resetAll();
        }
    } else if (wipeCurtain) {
        document.documentElement.classList.remove('wn-wipe-entering');
    }

    // Ensure browser Back/Forward bfcache never stays covered
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            resetAll();
        }
    });

    // 2. Click listener for both Curtain Iris & Curtain Clip-Wipe
    document.addEventListener('click', (event) => {
        if (reduceMotion) return;

        // A) Curtain Iris
        const irisLink = event.target.closest('a[data-iris-link]');
        if (irisLink && irisCurtain) {
            const targetUrl = isNormalInternalLink(event, irisLink);
            if (!targetUrl) return;

            event.preventDefault();
            document.documentElement.classList.add('wn-curtain-active');
            window.worknestLenis?.stop();

            const rect = irisLink.getBoundingClientRect();
            const ox = event.clientX > 0 ? event.clientX : rect.left + rect.width / 2;
            const oy = event.clientY > 0 ? event.clientY : rect.top + rect.height / 2;
            const maxR = computeMaxRadius(ox, oy);

            try {
                sessionStorage.setItem(IRIS_KEY, JSON.stringify({ x: ox, y: oy, ts: Date.now() }));
            } catch {}

            gsap.set(irisCurtain, {
                visibility: 'visible',
                pointerEvents: 'auto',
                clipPath: `circle(0px at ${ox}px ${oy}px)`,
            });
            if (irisEmblem) gsap.set(irisEmblem, { opacity: 0, scale: 0.88 });

            const tl = gsap.timeline({
                onComplete: () => {
                    window.location.href = targetUrl.href;
                },
            });

            tl.to(irisCurtain, {
                clipPath: `circle(${maxR}px at ${ox}px ${oy}px)`,
                duration: 0.62,
                ease: 'power3.inOut',
            });

            if (irisEmblem) {
                tl.to(irisEmblem, { opacity: 1, scale: 1, duration: 0.34, ease: 'power2.out' }, 0.24);
            }
            return;
        }

        // B) Curtain Clip-Wipe (Entering / Leaving Room Detail)
        const wipeLink = event.target.closest('a[data-wipe-link]');
        if (wipeLink && wipeCurtain) {
            const targetUrl = isNormalInternalLink(event, wipeLink);
            if (!targetUrl) return;

            event.preventDefault();
            document.documentElement.classList.add('wn-curtain-active');
            window.worknestLenis?.stop();

            const direction = wipeLink.dataset.wipeLink === 'out' ? 'out' : 'in';
            const startClip = direction === 'out' ? 'inset(0% 100% 0% 0%)' : 'inset(0% 0% 0% 100%)';
            const emblemStartX = direction === 'out' ? -24 : 24;

            if (wipeLabel) {
                wipeLabel.textContent = direction === 'out' ? 'Kembali ke katalog...' : 'Menyiapkan ruangan...';
            }

            try {
                sessionStorage.setItem(WIPE_KEY, JSON.stringify({ dir: direction, ts: Date.now() }));
            } catch {}

            gsap.set(wipeCurtain, {
                visibility: 'visible',
                pointerEvents: 'auto',
                clipPath: startClip,
            });
            if (wipeEmblem) gsap.set(wipeEmblem, { opacity: 0, x: emblemStartX });

            const tl = gsap.timeline({
                onComplete: () => {
                    window.location.href = targetUrl.href;
                },
            });

            tl.to(wipeCurtain, {
                clipPath: 'inset(0% 0% 0% 0%)',
                duration: 0.58,
                ease: 'power3.inOut',
            });

            if (wipeEmblem) {
                tl.to(wipeEmblem, { opacity: 1, x: 0, duration: 0.34, ease: 'power2.out' }, 0.22);
            }
        }
    });
}
