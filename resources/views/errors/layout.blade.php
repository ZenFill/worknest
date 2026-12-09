<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') — @yield('title') | WorkNest</title>
    @fonts
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-dvh bg-[#F8FAFC] text-[#1E293B] flex items-center justify-center p-6 selection:bg-[#0284C7]/15 selection:text-[#0284C7]">
    <main class="w-full max-w-lg text-center">
        <div class="wn-card rounded-[2rem] p-8 sm:p-10">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 mb-6">
                <span class="w-9 h-9 rounded-xl bg-[#0284C7] text-white flex items-center justify-center shadow-sm shadow-[#0284C7]/25">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/>
                        <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    </svg>
                </span>
                <span class="font-display text-lg font-extrabold tracking-tight text-[#1E293B]">Work<span class="text-[#0284C7]">Nest</span></span>
            </a>

            <div class="mx-auto w-16 h-16 rounded-2xl @yield('badge_class', 'bg-[#E0F2FE] text-[#0284C7]') flex items-center justify-center mb-5">
                <span class="font-display text-2xl font-extrabold">@yield('code')</span>
            </div>

            <h1 class="text-2xl font-extrabold text-[#1E293B] tracking-tight">@yield('title')</h1>
            <p class="mt-2.5 text-sm text-slate-500 leading-relaxed max-w-md mx-auto">
                @yield('message')
            </p>

            <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ url('/') }}" class="wn-btn-primary text-sm">
                    Kembali ke Beranda
                </a>
                <button
                    type="button"
                    onclick="window.history.length > 1 ? window.history.back() : (window.location.href = '{{ url('/') }}')"
                    class="px-4 py-3 rounded-2xl border border-[#CBD5E1] bg-white hover:bg-[#F8FAFC] text-sm font-semibold text-slate-600 transition-colors cursor-pointer"
                >
                    Halaman Sebelumnya
                </button>
            </div>
        </div>
    </main>
</body>
</html>
