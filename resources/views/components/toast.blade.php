@if (session('success') || session('error'))
    @php
        $isError = session()->has('error');
        $message = $isError ? session('error') : session('success');
    @endphp

    <div
        class="fixed top-5 right-5 z-[60] max-w-sm w-[calc(100vw-2.5rem)] pointer-events-none"
        role="status"
        aria-live="polite"
    >
        <div
            data-flash-toast
            class="pointer-events-auto relative overflow-hidden rounded-2xl bg-white/95 backdrop-blur-md border shadow-xl shadow-slate-900/10 px-4 py-3.5 flex items-start gap-3 {{ $isError ? 'border-rose-200' : 'border-[#BAE6FD]' }}"
        >
            <span class="shrink-0 w-9 h-9 rounded-xl flex items-center justify-center {{ $isError ? 'bg-rose-50 text-rose-500' : 'bg-[#ECFDF3] text-[#22C55E]' }}">
                <i data-lucide="{{ $isError ? 'alert-circle' : 'check-circle-2' }}" class="w-5 h-5"></i>
            </span>

            <div class="flex-1 min-w-0 pt-0.5">
                <p class="text-xs font-extrabold tracking-tight {{ $isError ? 'text-rose-700' : 'text-[#1E293B]' }}">
                    {{ $isError ? 'Terjadi Kesalahan' : 'Berhasil' }}
                </p>
                <p class="mt-0.5 text-xs font-medium text-slate-600 leading-relaxed">
                    {{ $message }}
                </p>
            </div>

            <button
                type="button"
                data-dismiss-toast
                aria-label="Tutup notifikasi"
                class="shrink-0 w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer"
            >
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>

            <div
                data-toast-progress
                class="absolute bottom-0 left-0 right-0 h-0.5 origin-left {{ $isError ? 'bg-rose-400' : 'bg-[#0284C7]' }}"
            ></div>
        </div>
    </div>
@endif
