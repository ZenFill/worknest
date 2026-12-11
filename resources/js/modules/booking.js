import gsap from 'gsap';

function toMinutes(timeStr) {
    if (!timeStr || !timeStr.includes(':')) return -1;
    const [h, m] = timeStr.split(':').map(Number);
    return h * 60 + m;
}

function getLocalTodayInfo() {
    const now = new Date();
    const y = now.getFullYear();
    const m = String(now.getMonth() + 1).padStart(2, '0');
    const d = String(now.getDate()).padStart(2, '0');
    return {
        dateStr: `${y}-${m}-${d}`,
        nowMinutes: now.getHours() * 60 + now.getMinutes(),
    };
}

/**
 * Powers the room detail and reschedule views:
 * - Paints occupied and elapsed same-day slots (including read-only guest view)
 * - Supports two-click range selection on the hourly grid
 * - Fetches live availability on date change and locks submit on invalid/conflicting ranges
 */
export function initBookingCalculatorAndSlots() {
    const form = document.querySelector('[data-booking-form]');
    const slotGrid = document.querySelector('[data-slot-grid]');
    const slotCells = Array.from(document.querySelectorAll('[data-slot-cell]'));

    // Guest read-only view: paint occupied and past-today hour cells accurately
    if (!form) {
        if (!slotGrid || slotCells.length === 0) return;
        let guestSlots = [];
        try {
            guestSlots = JSON.parse(slotGrid.dataset.initialSlots || '[]');
        } catch {
            guestSlots = [];
        }
        const activeDate = slotGrid.dataset.selectedDate || '';
        const today = getLocalTodayInfo();

        slotCells.forEach((cell) => {
            const cStart = toMinutes(cell.dataset.slotStart);
            const cEnd = toMinutes(cell.dataset.slotEnd);
            const isPast = activeDate === today.dateStr && cStart <= today.nowMinutes;
            const busy = guestSlots.some((s) => toMinutes(s.start_time) < cEnd && toMinutes(s.end_time) > cStart);
            cell.disabled = true;
            cell.classList.remove('cursor-pointer', 'hover:border-[#0284C7]');
            if (busy) {
                cell.classList.remove('bg-white', 'text-slate-700', 'border-[#CBD5E1]');
                cell.classList.add('bg-rose-50', 'text-rose-400', 'border-rose-200', 'line-through');
            } else if (isPast) {
                cell.classList.remove('bg-white', 'text-slate-700', 'border-[#CBD5E1]');
                cell.classList.add('bg-slate-100', 'text-slate-400', 'border-slate-200', 'opacity-70');
                cell.title = 'Jam sudah lewat';
            }
        });
        return;
    }

    const rate = Number(form.dataset.pricePerHour || 0);
    const availabilityUrl = form.dataset.availabilityUrl || '';
    const ignoreBookingId = form.dataset.ignoreBookingId || '';
    const initialDate = form.dataset.initialDate || '';

    const dateInput = form.querySelector('[name="booking_date"]');
    const startInput = form.querySelector('[name="start_time"]');
    const endInput = form.querySelector('[name="end_time"]');
    const submitBtn = form.querySelector('[data-booking-submit]');

    const durationEl = document.querySelector('[data-est-duration]');
    const totalEl = document.querySelector('[data-est-total]');
    const overlapEl = document.querySelector('[data-overlap-status]');
    const slotsContainer = document.querySelector('[data-busy-slots]');
    const slotsDateLabel = document.querySelector('[data-busy-date-label]');

    let currentBusySlots = [];
    try {
        currentBusySlots = JSON.parse(form.dataset.initialSlots || '[]');
    } catch {
        currentBusySlots = [];
    }

    const formatRupiah = (amount) => 'Rp ' + Math.round(amount).toLocaleString('id-ID');

    const findConflict = (startStr, endStr) => {
        const reqStart = toMinutes(startStr);
        const reqEnd = toMinutes(endStr);
        if (reqStart < 0 || reqEnd < 0) return null;

        return currentBusySlots.find((slot) => {
            const slotStart = toMinutes(slot.start_time);
            const slotEnd = toMinutes(slot.end_time);
            return slotStart < reqEnd && slotEnd > reqStart;
        }) || null;
    };

    const isSlotPast = (startMinutes) => {
        const today = getLocalTodayInfo();
        return Boolean(dateInput?.value && dateInput.value === today.dateStr && startMinutes <= today.nowMinutes);
    };

    const setSubmitAllowed = (allowed) => {
        if (!submitBtn) return;
        submitBtn.disabled = !allowed;
        submitBtn.classList.toggle('opacity-50', !allowed);
        submitBtn.classList.toggle('cursor-not-allowed', !allowed);
        submitBtn.classList.toggle('cursor-pointer', allowed);
    };

    const renderSlotGrid = () => {
        if (slotCells.length === 0) return;

        const selStart = toMinutes(startInput?.value);
        const selEnd = toMinutes(endInput?.value);

        slotCells.forEach((cell) => {
            const cellStart = toMinutes(cell.dataset.slotStart);
            const cellEnd = toMinutes(cell.dataset.slotEnd);

            const isBusy = currentBusySlots.some((slot) => {
                const s = toMinutes(slot.start_time);
                const e = toMinutes(slot.end_time);
                return s < cellEnd && e > cellStart;
            });

            const isPast = !isBusy && isSlotPast(cellStart);
            const isSelected =
                !isBusy && !isPast && selStart >= 0 && selEnd > selStart && cellStart >= selStart && cellEnd <= selEnd;

            cell.disabled = isBusy || isPast;
            cell.title = isBusy ? 'Slot sudah terisi' : isPast ? 'Jam sudah lewat' : '';
            cell.classList.remove(
                'bg-white', 'text-slate-700', 'border-[#CBD5E1]', 'hover:border-[#0284C7]', 'cursor-pointer',
                'bg-[#0284C7]', 'text-white', 'border-[#0284C7]', 'shadow-sm',
                'bg-rose-50', 'text-rose-400', 'border-rose-200', 'cursor-not-allowed', 'line-through',
                'bg-slate-100', 'text-slate-400', 'border-slate-200', 'opacity-70'
            );

            if (isBusy) {
                cell.classList.add('bg-rose-50', 'text-rose-400', 'border-rose-200', 'cursor-not-allowed', 'line-through');
            } else if (isPast) {
                cell.classList.add('bg-slate-100', 'text-slate-400', 'border-slate-200', 'cursor-not-allowed', 'opacity-70');
            } else if (isSelected) {
                cell.classList.add('bg-[#0284C7]', 'text-white', 'border-[#0284C7]', 'shadow-sm', 'cursor-pointer');
            } else {
                cell.classList.add('bg-white', 'text-slate-700', 'border-[#CBD5E1]', 'hover:border-[#0284C7]', 'cursor-pointer');
            }
        });
    };

    const renderOverlapIndicator = () => {
        if (!overlapEl || !startInput?.value || !endInput?.value) return;

        const startMin = toMinutes(startInput.value);
        const endMin = toMinutes(endInput.value);
        const diffMinutes = endMin - startMin;

        overlapEl.classList.remove(
            'bg-[#ECFDF3]', 'border-[#BBF7D0]', 'text-[#15803D]',
            'bg-amber-50', 'border-amber-200', 'text-amber-700',
            'bg-rose-50', 'border-rose-200', 'text-rose-600'
        );

        if (diffMinutes < 60) {
            overlapEl.classList.add('bg-amber-50', 'border-amber-200', 'text-amber-700');
            overlapEl.textContent = 'Durasi minimal 1 jam dan jam selesai harus lebih besar dari jam mulai.';
            setSubmitAllowed(false);
            return;
        }

        if (isSlotPast(startMin)) {
            overlapEl.classList.add('bg-rose-50', 'border-rose-200', 'text-rose-600');
            overlapEl.textContent = 'Jam mulai ini sudah lewat untuk hari ini. Silakan pilih jam berikutnya atau tanggal lain.';
            setSubmitAllowed(false);
            return;
        }

        const conflict = findConflict(startInput.value, endInput.value);
        if (conflict) {
            overlapEl.classList.add('bg-rose-50', 'border-rose-200', 'text-rose-600');
            overlapEl.textContent = `Jadwal ini bertabrakan dengan slot terisi (${conflict.time_range} WIB). Silakan pilih jam lain.`;
            setSubmitAllowed(false);
            return;
        }

        overlapEl.classList.add('bg-[#ECFDF3]', 'border-[#BBF7D0]', 'text-[#15803D]');
        overlapEl.textContent = 'Slot jam ini tersedia dan siap dipesan.';
        setSubmitAllowed(true);
    };

    const updateEstimate = () => {
        if (!startInput?.value || !endInput?.value) return;

        const diffMinutes = toMinutes(endInput.value) - toMinutes(startInput.value);

        if (diffMinutes <= 0) {
            if (durationEl) durationEl.textContent = 'Rentang jam tidak valid';
            if (totalEl) totalEl.textContent = 'Rp 0';
        } else {
            const hours = diffMinutes / 60;
            const total = hours * rate;

            if (durationEl) {
                durationEl.textContent = Number.isInteger(hours) ? `${hours} jam` : `${hours.toFixed(1)} jam`;
            }
            if (totalEl) {
                totalEl.textContent = formatRupiah(total);
            }
        }

        renderSlotGrid();
        renderOverlapIndicator();
    };

    // Interactive two-click range selection: first click sets a 1h anchor, second click extends the range.
    let anchorHourStart = null;
    slotCells.forEach((cell) => {
        cell.addEventListener('click', () => {
            if (cell.disabled || !startInput || !endInput) return;

            const clickedStart = cell.dataset.slotStart;
            const clickedEnd = cell.dataset.slotEnd;

            if (
                anchorHourStart &&
                toMinutes(clickedStart) > toMinutes(anchorHourStart) &&
                !isSlotPast(toMinutes(anchorHourStart)) &&
                !findConflict(anchorHourStart, clickedEnd)
            ) {
                startInput.value = anchorHourStart;
                endInput.value = clickedEnd;
                anchorHourStart = null;
            } else {
                startInput.value = clickedStart;
                endInput.value = clickedEnd;
                anchorHourStart = clickedStart;
            }

            gsap.fromTo(cell, { scale: 0.94 }, { scale: 1, duration: 0.3, ease: 'power2.out', clearProps: 'transform' });
            updateEstimate();
        });
    });

    const fetchSlots = async () => {
        if (!availabilityUrl || !dateInput?.value || !slotsContainer) return;

        const params = new URLSearchParams({ date: dateInput.value });
        if (ignoreBookingId) {
            params.set('ignore_booking_id', ignoreBookingId);
        }

        if (slotsDateLabel) {
            slotsDateLabel.textContent = dateInput.value;
        }

        try {
            const response = await fetch(`${availabilityUrl}?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) return;

            const payload = await response.json();
            currentBusySlots = payload.slots || [];
            anchorHourStart = null;

            if (currentBusySlots.length === 0) {
                slotsContainer.innerHTML =
                    '<p class="text-sm text-emerald-700 bg-[#ECFDF3] border border-[#BBF7D0] rounded-xl px-3.5 py-2.5">Semua slot (07:00 - 22:00 WIB) masih tersedia pada tanggal ini!</p>';
            } else {
                slotsContainer.innerHTML = currentBusySlots
                    .map((slot) => {
                        const badgeColor =
                            slot.status_value === 'approved'
                                ? 'bg-[#ECFDF3] text-[#15803D] border-[#BBF7D0]'
                                : 'bg-[#FFF5EB] text-[#D97706] border-[#FDE68A]';
                        return `
                            <div class="flex items-center justify-between rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-sm">
                                <span class="font-semibold text-slate-700">${slot.time_range} WIB</span>
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full border ${badgeColor}">${slot.status}</span>
                            </div>
                        `;
                    })
                    .join('');
            }

            updateEstimate();
        } catch {
            // Keep server-rendered slots if request fails
        }
    };

    startInput?.addEventListener('change', () => {
        anchorHourStart = null;
        updateEstimate();
    });
    endInput?.addEventListener('change', () => {
        anchorHourStart = null;
        updateEstimate();
    });
    dateInput?.addEventListener('change', fetchSlots);

    // After a validation redirect with old('booking_date'), re-fetch slots if the date changed from server defaults.
    if (dateInput?.value && initialDate && dateInput.value !== initialDate) {
        fetchSlots();
    } else {
        updateEstimate();
    }
}
