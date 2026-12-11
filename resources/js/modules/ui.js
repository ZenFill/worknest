import gsap from 'gsap';

export function initMobileMenu() {
    const toggleBtn = document.querySelector('[data-mobile-toggle]');
    const drawer = document.querySelector('[data-mobile-menu]');
    if (!toggleBtn || !drawer) return;

    const iconOpen = toggleBtn.querySelector('[data-mobile-icon-open]');
    const iconClose = toggleBtn.querySelector('[data-mobile-icon-close]');

    toggleBtn.addEventListener('click', () => {
        const isClosed = drawer.classList.contains('hidden');
        toggleBtn.setAttribute('aria-expanded', String(isClosed));
        iconOpen?.classList.toggle('hidden', isClosed);
        iconClose?.classList.toggle('hidden', !isClosed);

        if (isClosed) {
            drawer.classList.remove('hidden');
            gsap.fromTo(
                drawer,
                { opacity: 0, y: -10 },
                { opacity: 1, y: 0, duration: 0.36, ease: 'power3.out', clearProps: 'transform,opacity' }
            );
        } else {
            gsap.to(drawer, {
                opacity: 0,
                y: -8,
                duration: 0.26,
                ease: 'power2.inOut',
                onComplete: () => drawer.classList.add('hidden'),
            });
        }
    });
}

export function initUserMenu() {
    const root = document.querySelector('[data-user-menu-root]');
    if (!root) return;

    const toggle = root.querySelector('[data-user-menu-toggle]');
    const menu = root.querySelector('[data-user-menu]');
    if (!toggle || !menu) return;

    const closeMenu = () => {
        if (menu.classList.contains('hidden')) return;
        toggle.setAttribute('aria-expanded', 'false');
        gsap.to(menu, {
            opacity: 0,
            y: -6,
            scale: 0.97,
            duration: 0.22,
            ease: 'power2.inOut',
            onComplete: () => menu.classList.add('hidden'),
        });
    };

    toggle.addEventListener('click', (event) => {
        event.stopPropagation();
        const isClosed = menu.classList.contains('hidden');
        if (!isClosed) {
            closeMenu();
            return;
        }

        toggle.setAttribute('aria-expanded', 'true');
        menu.classList.remove('hidden');
        gsap.fromTo(
            menu,
            { opacity: 0, y: -8, scale: 0.96 },
            { opacity: 1, y: 0, scale: 1, duration: 0.32, ease: 'power3.out', clearProps: 'transform,opacity' }
        );
    });

    document.addEventListener('click', (event) => {
        if (!root.contains(event.target)) {
            closeMenu();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeMenu();
    });
}

export function initImageUploadPreview() {
    const input = document.querySelector('[data-photo-input]');
    const preview = document.querySelector('[data-photo-preview]');
    const filenameLabel = document.querySelector('[data-photo-filename]');
    const dropzone = document.querySelector('[data-dropzone]');
    if (!input || !preview) return;

    const handleFile = (file) => {
        if (!file || !file.type.startsWith('image/')) return;

        const reader = new FileReader();
        reader.onload = (e) => {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            gsap.fromTo(
                preview,
                { scale: 0.96, opacity: 0.5 },
                { scale: 1, opacity: 1, duration: 0.42, ease: 'power3.out', clearProps: 'transform,opacity' }
            );
        };
        reader.readAsDataURL(file);

        if (filenameLabel) {
            filenameLabel.textContent = file.name;
        }
    };

    input.addEventListener('change', () => {
        handleFile(input.files?.[0]);
    });

    if (dropzone) {
        ['dragenter', 'dragover'].forEach((evt) => {
            dropzone.addEventListener(evt, (event) => {
                event.preventDefault();
                dropzone.classList.add('wn-dropzone-active');
            });
        });

        ['dragleave', 'drop'].forEach((evt) => {
            dropzone.addEventListener(evt, (event) => {
                event.preventDefault();
                dropzone.classList.remove('wn-dropzone-active');
            });
        });

        dropzone.addEventListener('drop', (event) => {
            const file = event.dataTransfer?.files?.[0];
            if (!file) return;
            const transfer = new DataTransfer();
            transfer.items.add(file);
            input.files = transfer.files;
            handleFile(file);
        });
    }
}

export function initRupiahPreview() {
    const input = document.querySelector('[data-rupiah-input]');
    const output = document.querySelector('[data-rupiah-preview]');
    if (!input || !output) return;

    const update = () => {
        const val = Number(input.value || 0);
        output.textContent = `Pratinjau: Rp ${Math.max(0, val).toLocaleString('id-ID')} / jam`;
    };

    input.addEventListener('input', update);
    update();
}

/**
 * Intercepts destructive forms marked with `data-confirm-title` and locks the confirm button on submit.
 */
export function initConfirmModal() {
    const modal = document.querySelector('[data-confirm-modal]');
    if (!modal) return;

    const backdrop = modal.querySelector('[data-modal-backdrop]');
    const dialog = modal.querySelector('[data-modal-dialog]');
    const titleEl = modal.querySelector('[data-modal-title]');
    const messageEl = modal.querySelector('[data-modal-message]');
    const confirmBtn = modal.querySelector('[data-modal-confirm]');
    const closeBtns = modal.querySelectorAll('[data-modal-close]');

    let activeForm = null;

    const openModal = (form, title, message, confirmLabel) => {
        activeForm = form;
        if (titleEl) titleEl.textContent = title || 'Konfirmasi Tindakan';
        if (messageEl) messageEl.textContent = message || 'Apakah kamu yakin ingin melanjutkan?';
        if (confirmBtn) confirmBtn.textContent = confirmLabel || 'Konfirmasi';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        window.worknestLenis?.stop();

        gsap.fromTo(backdrop, { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.34, ease: 'power2.out' });
        gsap.fromTo(
            dialog,
            { autoAlpha: 0, scale: 0.94, y: 14 },
            { autoAlpha: 1, scale: 1, y: 0, duration: 0.4, ease: 'power3.out' }
        );
    };

    const closeModal = () => {
        gsap.to(dialog, { autoAlpha: 0, scale: 0.95, y: 10, duration: 0.28, ease: 'power2.inOut' });
        gsap.to(backdrop, {
            autoAlpha: 0,
            duration: 0.28,
            ease: 'power2.inOut',
            onComplete: () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                window.worknestLenis?.start();
                activeForm = null;
            },
        });
    };

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.dataset.confirmTitle) return;
        if (form.dataset.confirmed === 'true') return;

        event.preventDefault();
        openModal(
            form,
            form.dataset.confirmTitle,
            form.dataset.confirmMessage,
            form.dataset.confirmLabel
        );
    });

    confirmBtn?.addEventListener('click', () => {
        if (!activeForm || confirmBtn.disabled) return;
        confirmBtn.disabled = true;
        confirmBtn.classList.add('opacity-75', 'cursor-wait');
        confirmBtn.textContent = 'Memproses...';
        closeBtns.forEach((btn) => {
            btn.disabled = true;
        });
        activeForm.dataset.confirmed = 'true';
        activeForm.submit();
    });

    closeBtns.forEach((btn) => btn.addEventListener('click', closeModal));
    backdrop?.addEventListener('click', closeModal);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}

export function initRejectModal() {
    const modal = document.querySelector('[data-reject-modal]');
    if (!modal) return;

    const backdrop = modal.querySelector('[data-reject-backdrop]');
    const dialog = modal.querySelector('[data-reject-dialog]');
    const subtitle = modal.querySelector('[data-reject-subtitle]');
    const form = modal.querySelector('[data-reject-form]');
    const noteInput = modal.querySelector('#reject_admin_note');
    const closeBtns = modal.querySelectorAll('[data-reject-close]');

    const openModal = (actionUrl, label) => {
        if (form) form.action = actionUrl;
        if (subtitle) {
            subtitle.textContent = label
                ? `Menolak ${label}. Tambahkan catatan singkat untuk member:`
                : 'Tuliskan alasan singkat untuk member:';
        }
        if (noteInput) noteInput.value = '';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        window.worknestLenis?.stop();

        gsap.fromTo(backdrop, { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.34, ease: 'power2.out' });
        gsap.fromTo(
            dialog,
            { autoAlpha: 0, scale: 0.94, y: 14 },
            {
                autoAlpha: 1,
                scale: 1,
                y: 0,
                duration: 0.4,
                ease: 'power3.out',
                onComplete: () => noteInput?.focus(),
            }
        );
    };

    const closeModal = () => {
        gsap.to(dialog, { autoAlpha: 0, scale: 0.95, y: 10, duration: 0.28, ease: 'power2.inOut' });
        gsap.to(backdrop, {
            autoAlpha: 0,
            duration: 0.28,
            ease: 'power2.inOut',
            onComplete: () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                window.worknestLenis?.start();
            },
        });
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-reject-trigger]');
        if (!trigger) return;
        openModal(trigger.dataset.rejectAction || '', trigger.dataset.rejectLabel || '');
    });

    closeBtns.forEach((btn) => btn.addEventListener('click', closeModal));
    backdrop?.addEventListener('click', closeModal);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}

export function initTicketModal() {
    const modal = document.querySelector('[data-ticket-modal]');
    if (!modal) return;

    const backdrop = modal.querySelector('[data-ticket-backdrop]');
    const dialog = modal.querySelector('[data-ticket-dialog]');
    const closeBtns = modal.querySelectorAll('[data-ticket-close]');
    const printBtn = modal.querySelector('[data-ticket-print]');

    const setField = (selector, value) => {
        const el = modal.querySelector(selector);
        if (el) el.textContent = value || '-';
    };

    const openModal = (btn) => {
        setField('[data-ticket-code]', btn.dataset.ticketCode);
        setField('[data-ticket-room]', btn.dataset.ticketRoom);
        setField('[data-ticket-floor]', btn.dataset.ticketFloor);
        setField('[data-ticket-date]', btn.dataset.ticketDate);
        setField('[data-ticket-time]', btn.dataset.ticketTime);
        setField('[data-ticket-guest]', btn.dataset.ticketGuest);
        setField('[data-ticket-price]', btn.dataset.ticketPrice);
        setField('[data-ticket-purpose]', btn.dataset.ticketPurpose);

        const noteWrap = modal.querySelector('[data-ticket-note-wrap]');
        const noteText = btn.dataset.ticketNote || '';
        if (noteWrap) {
            noteWrap.classList.toggle('hidden', noteText.trim() === '');
            setField('[data-ticket-note]', noteText);
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        window.worknestLenis?.stop();

        gsap.fromTo(backdrop, { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.34, ease: 'power2.out' });
        gsap.fromTo(
            dialog,
            { autoAlpha: 0, scale: 0.94, y: 16 },
            { autoAlpha: 1, scale: 1, y: 0, duration: 0.42, ease: 'power3.out' }
        );
    };

    const closeModal = () => {
        gsap.to(dialog, { autoAlpha: 0, scale: 0.95, y: 10, duration: 0.28, ease: 'power2.inOut' });
        gsap.to(backdrop, {
            autoAlpha: 0,
            duration: 0.28,
            ease: 'power2.inOut',
            onComplete: () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                window.worknestLenis?.start();
            },
        });
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-ticket-trigger]');
        if (!trigger) return;
        openModal(trigger);
    });

    printBtn?.addEventListener('click', () => window.print());
    closeBtns.forEach((btn) => btn.addEventListener('click', closeModal));
    backdrop?.addEventListener('click', closeModal);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}

/**
 * Floating flash notification with a 5-second countdown bar that pauses while hovered.
 */
export function initFlashToast() {
    const toast = document.querySelector('[data-flash-toast]');
    if (!toast) return;

    const progress = toast.querySelector('[data-toast-progress]');
    const dismissBtn = toast.querySelector('[data-dismiss-toast]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let dismissed = false;

    const closeToast = () => {
        if (dismissed) return;
        dismissed = true;
        gsap.killTweensOf([toast, progress]);

        if (reduceMotion) {
            toast.parentElement?.remove();
            return;
        }

        gsap.to(toast, {
            x: 28,
            opacity: 0,
            scale: 0.96,
            duration: 0.36,
            ease: 'power2.inOut',
            onComplete: () => toast.parentElement?.remove(),
        });
    };

    if (!reduceMotion) {
        gsap.fromTo(
            toast,
            { x: 32, opacity: 0, scale: 0.95 },
            {
                x: 0,
                opacity: 1,
                scale: 1,
                duration: 0.56,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
            }
        );
    }

    let progressTween = null;
    if (progress) {
        progressTween = gsap.fromTo(
            progress,
            { scaleX: 1 },
            {
                scaleX: 0,
                duration: 5.0,
                ease: 'none',
                onComplete: closeToast,
            }
        );

        toast.addEventListener('mouseenter', () => progressTween?.pause());
        toast.addEventListener('mouseleave', () => progressTween?.resume());
    }

    dismissBtn?.addEventListener('click', closeToast);
}

/**
 * Prevents duplicate POST/PUT/PATCH/DELETE submissions while leaving GET filters untouched.
 * Runs after confirm-modal handlers by honoring `event.defaultPrevented`.
 */
export function initFormSubmitState() {
    document.addEventListener('submit', (event) => {
        if (event.defaultPrevented) return;
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        if ((form.method || 'get').toLowerCase() === 'get') return;

        const submitBtn = event.submitter || form.querySelector('button[type="submit"]');
        if (!(submitBtn instanceof HTMLButtonElement)) return;

        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-75', 'cursor-wait');
        submitBtn.textContent = 'Memproses...';
    });
}

export function initAuthHelpers() {
    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.dataset.togglePassword;
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(isHidden));
            button.textContent = isHidden ? 'Tutup' : 'Lihat';
        });
    });

    document.querySelectorAll('[data-fill-demo]').forEach((button) => {
        button.addEventListener('click', () => {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            if (!emailInput || !passwordInput) return;

            emailInput.value = button.dataset.fillDemo || '';
            passwordInput.value = 'password';

            gsap.fromTo(
                [emailInput, passwordInput],
                { scale: 0.985 },
                { scale: 1, duration: 0.32, ease: 'power2.out', clearProps: 'transform' }
            );
            emailInput.focus();
        });
    });
}
