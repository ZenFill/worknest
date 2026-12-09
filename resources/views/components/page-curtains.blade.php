{{-- Curtain Iris Overlay (Home <-> Login / Register) --}}
<div
    id="wn-iris-curtain"
    aria-hidden="true"
    class="fixed inset-0 z-[80] flex items-center justify-center bg-[#0284C7] invisible pointer-events-none"
>
    <div data-iris-emblem class="flex items-center gap-3 text-white opacity-0">
        <span class="w-12 h-12 rounded-2xl bg-white/15 border border-white/25 backdrop-blur-sm flex items-center justify-center shadow-lg">
            <i data-lucide="home" class="w-6 h-6 text-white"></i>
        </span>
        <span class="font-display text-2xl font-bold tracking-tight">WorkNest</span>
    </div>
</div>

{{-- Curtain Clip-Wipe Overlay (Catalog <-> Room Detail) --}}
<div
    id="wn-wipe-curtain"
    aria-hidden="true"
    class="fixed inset-0 z-[80] flex items-center justify-center bg-[#F0F9FF] invisible pointer-events-none"
>
    <div data-wipe-emblem class="flex items-center gap-3 text-[#1E293B] opacity-0">
        <span class="w-11 h-11 rounded-2xl bg-[#0284C7] text-white flex items-center justify-center shadow-lg shadow-[#0284C7]/25">
            <i data-lucide="building-2" class="w-5 h-5"></i>
        </span>
        <div class="leading-tight">
            <span class="block font-display text-xl font-bold tracking-tight">Work<span class="text-[#0284C7]">Nest</span></span>
            <span data-wipe-label class="block text-[11px] font-semibold text-slate-400">Menyiapkan ruangan...</span>
        </div>
    </div>
</div>
