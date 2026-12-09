@extends('layouts.auth')

@section('title', ($mode === 'register' ? 'Buat Akun' : 'Masuk').' — WorkNest')

@section('content')
    @php
        $isRegister = $mode === 'register';
    @endphp

    <div
        data-auth-shell
        data-initial-mode="{{ $mode }}"
        data-login-url="{{ route('login') }}"
        data-register-url="{{ route('register') }}"
        class="wn-card w-full lg:h-[min(570px,calc(100dvh-2.5rem))] rounded-[2rem] overflow-hidden grid grid-cols-1 lg:grid-cols-12 shadow-xl shadow-[#0284C7]/10"
    >
        {{-- Left Visual Showcase Panel --}}
        <div class="hidden lg:grid lg:col-span-6 relative bg-[#F0F9FF] border-r border-[#E2E8F0] p-7 overflow-hidden min-h-0">
            <div class="pointer-events-none absolute -top-16 -right-16 w-48 h-48 rounded-full bg-[#BAE6FD]/40 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-20 -left-16 w-52 h-52 rounded-full bg-[#FFEDD5]/60 blur-2xl"></div>

            {{-- Visual State: Login --}}
            <div
                data-auth-visual="login"
                class="col-start-1 row-start-1 relative z-10 flex flex-col gap-4 h-full min-h-0 {{ $isRegister ? 'opacity-0 pointer-events-none' : 'opacity-100' }}"
            >
                <div class="shrink-0">
                    <a href="{{ route('spaces.index') }}" data-iris-link class="inline-flex items-center gap-2 group mb-4" title="Kembali ke Beranda WorkNest">
                        <span class="w-8 h-8 rounded-xl bg-[#0284C7] text-white flex items-center justify-center shadow-sm shadow-[#0284C7]/25 group-hover:scale-105 transition-transform">
                            <i data-lucide="home" class="w-4 h-4"></i>
                        </span>
                        <span class="text-base font-extrabold tracking-tight text-[#1E293B]">Work<span class="text-[#0284C7]">Nest</span></span>
                    </a>

                    <h2 class="text-2xl font-extrabold tracking-tight text-[#1E293B] leading-snug">
                        Lanjutkan produktivitas timmu di sini.
                    </h2>
                    <p class="mt-1.5 text-xs text-slate-600 leading-relaxed">
                        Cek ketersediaan ruang secara langsung, pesan slot eksklusif, dan pantau status persetujuan dengan mudah.
                    </p>
                </div>

                <div class="relative flex-1 min-h-[150px] rounded-3xl overflow-hidden border-4 border-white shadow-lg shadow-[#0284C7]/15 bg-[#E0F2FE]">
                    <img
                        src="{{ asset('storage/rooms/skyline-boardroom.jpg') }}"
                        alt="Skyline Boardroom"
                        class="w-full h-full object-cover"
                    >
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-900/60 via-slate-900/15 to-transparent p-3.5 flex items-end justify-between text-white">
                        <div>
                            <p class="text-xs font-bold">Skyline Boardroom</p>
                            <p class="text-[11px] opacity-85">Level 3 &middot; 12 Orang &middot; 07:00–22:00 WIB</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/95 text-[#15803D] px-2.5 py-0.5 text-[11px] font-bold">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#22C55E]"></span>
                            Tersedia
                        </span>
                    </div>
                </div>

                <div class="shrink-0 grid grid-cols-3 gap-2">
                    <div class="rounded-2xl bg-white/85 border border-[#E2E8F0] px-3 py-2">
                        <p class="text-[11px] font-extrabold text-[#1E293B]">Anti Bentrok</p>
                        <p class="text-[10px] text-slate-500">Validasi otomatis</p>
                    </div>
                    <div class="rounded-2xl bg-white/85 border border-[#E2E8F0] px-3 py-2">
                        <p class="text-[11px] font-extrabold text-[#1E293B]">Tarif Jelas</p>
                        <p class="text-[10px] text-slate-500">Hitung per jam</p>
                    </div>
                    <div class="rounded-2xl bg-white/85 border border-[#E2E8F0] px-3 py-2">
                        <p class="text-[11px] font-extrabold text-[#1E293B]">Cepat &amp; Rapi</p>
                        <p class="text-[10px] text-slate-500">Pantau real-time</p>
                    </div>
                </div>
            </div>

            {{-- Visual State: Register --}}
            <div
                data-auth-visual="register"
                class="col-start-1 row-start-1 relative z-10 flex flex-col gap-4 h-full min-h-0 {{ $isRegister ? 'opacity-100' : 'opacity-0 pointer-events-none' }}"
            >
                <div class="shrink-0">
                    <a href="{{ route('spaces.index') }}" data-iris-link class="inline-flex items-center gap-2 group mb-4" title="Kembali ke Beranda WorkNest">
                        <span class="w-8 h-8 rounded-xl bg-[#0284C7] text-white flex items-center justify-center shadow-sm shadow-[#0284C7]/25 group-hover:scale-105 transition-transform">
                            <i data-lucide="home" class="w-4 h-4"></i>
                        </span>
                        <span class="text-base font-extrabold tracking-tight text-[#1E293B]">Work<span class="text-[#0284C7]">Nest</span></span>
                    </a>

                    <h2 class="text-2xl font-extrabold tracking-tight text-[#1E293B] leading-snug">
                        Ruang kerja favoritmu tinggal satu langkah lagi.
                    </h2>
                    <p class="mt-1.5 text-xs text-slate-600 leading-relaxed">
                        Buat akun gratis untuk memesan focus pod, private office, atau ruang acara tanpa khawatir jadwal bentrok.
                    </p>
                </div>

                <div class="relative flex-1 min-h-[150px] rounded-3xl overflow-hidden border-4 border-white shadow-lg shadow-[#0284C7]/15 bg-[#E0F2FE]">
                    <img
                        src="{{ asset('storage/rooms/horizon-event-hall.jpg') }}"
                        alt="Horizon Event Lounge"
                        class="w-full h-full object-cover"
                    >
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-900/60 via-slate-900/15 to-transparent p-3.5 flex items-end justify-between text-white">
                        <div>
                            <p class="text-xs font-bold">Horizon Event Lounge</p>
                            <p class="text-[11px] opacity-85">Level 5 &middot; 35 Orang &middot; Rooftop View</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/95 text-[#0284C7] px-2.5 py-0.5 text-[11px] font-bold">
                            6 Ruang Siap
                        </span>
                    </div>
                </div>

                <div class="shrink-0 grid grid-cols-3 gap-2">
                    <div class="rounded-2xl bg-white/85 border border-[#E2E8F0] px-3 py-2">
                        <p class="text-[11px] font-extrabold text-[#1E293B]">Daftar Gratis</p>
                        <p class="text-[10px] text-slate-500">Tanpa langganan</p>
                    </div>
                    <div class="rounded-2xl bg-white/85 border border-[#E2E8F0] px-3 py-2">
                        <p class="text-[11px] font-extrabold text-[#1E293B]">Ubah Jadwal</p>
                        <p class="text-[10px] text-slate-500">Fleksibel saat pending</p>
                    </div>
                    <div class="rounded-2xl bg-white/85 border border-[#E2E8F0] px-3 py-2">
                        <p class="text-[11px] font-extrabold text-[#1E293B]">Fasilitas Lengkap</p>
                        <p class="text-[10px] text-slate-500">Wi-Fi, Kopi &amp; TV</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Form Panel --}}
        <div data-lenis-prevent class="lg:col-span-6 bg-white px-6 py-6 sm:px-9 lg:px-10 lg:py-6 flex flex-col overflow-y-auto min-h-0">
            <div class="my-auto max-w-sm w-full mx-auto">
                <div class="lg:hidden flex justify-center mb-4">
                    <a href="{{ route('spaces.index') }}" data-iris-link class="inline-flex items-center gap-2">
                        <span class="w-8 h-8 rounded-xl bg-[#0284C7] text-white flex items-center justify-center shadow-sm">
                            <i data-lucide="home" class="w-4 h-4"></i>
                        </span>
                        <span class="text-base font-extrabold text-[#1E293B]">Work<span class="text-[#0284C7]">Nest</span></span>
                    </a>
                </div>

                {{-- Sliding Pill Segmented Control --}}
                <div class="relative grid grid-cols-2 rounded-2xl bg-[#F1F5F9] border border-[#E2E8F0] p-1 mb-5" role="tablist">
                    <div
                        data-auth-indicator
                        class="pointer-events-none absolute top-1 bottom-1 left-1 w-[calc(50%-0.25rem)] rounded-xl bg-white shadow-sm border border-[#E2E8F0]"
                    ></div>
                    <button
                        type="button"
                        role="tab"
                        data-auth-tab="login"
                        data-auth-switch="login"
                        aria-selected="{{ $isRegister ? 'false' : 'true' }}"
                        class="relative z-10 py-1.5 text-xs font-bold rounded-xl transition-colors cursor-pointer {{ $isRegister ? 'text-slate-500' : 'text-[#0284C7]' }}"
                    >
                        Masuk
                    </button>
                    <button
                        type="button"
                        role="tab"
                        data-auth-tab="register"
                        data-auth-switch="register"
                        aria-selected="{{ $isRegister ? 'true' : 'false' }}"
                        class="relative z-10 py-1.5 text-xs font-bold rounded-xl transition-colors cursor-pointer {{ $isRegister ? 'text-[#0284C7]' : 'text-slate-500' }}"
                    >
                        Buat Akun
                    </button>
                </div>

                {{-- LOGIN FORM PANEL --}}
                <div data-auth-panel="login" class="{{ $isRegister ? 'hidden' : '' }}">
                    <div class="mb-4">
                        <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#1E293B]">Selamat datang kembali</h1>
                        <p class="mt-0.5 text-xs text-slate-500">Masukkan email dan kata sandi untuk melanjutkan.</p>
                    </div>

                    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-3">
                        @csrf

                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-600 mb-1">Alamat Email</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                    <i data-lucide="mail" class="w-4 h-4"></i>
                                </span>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ $isRegister ? '' : old('email') }}"
                                    required
                                    autocomplete="email"
                                    class="wn-input !pl-10 !py-2 !text-sm"
                                    placeholder="kamu@contoh.com"
                                >
                            </div>
                            @if (! $isRegister)
                                @error('email')
                                    <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-bold text-slate-600 mb-1">Kata Sandi</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                    <i data-lucide="lock" class="w-4 h-4"></i>
                                </span>
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    class="wn-input !pl-10 !pr-14 !py-2 !text-sm"
                                    placeholder="Masukkan kata sandi"
                                >
                                <button
                                    type="button"
                                    data-toggle-password="password"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-3 px-1.5 text-[11px] font-bold text-[#0284C7] hover:text-[#0369A1] cursor-pointer"
                                >
                                    Lihat
                                </button>
                            </div>
                            @if (! $isRegister)
                                @error('password')
                                    <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>

                        <div class="flex items-center justify-between pt-0.5">
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600 cursor-pointer">
                                <input type="checkbox" name="remember" value="1" class="rounded border-[#CBD5E1] text-[#0284C7] focus:ring-[#0284C7]">
                                Ingat saya
                            </label>
                            <a href="{{ route('register') }}" data-auth-switch="register" class="text-xs font-bold text-[#0284C7] hover:underline">
                                Belum punya akun?
                            </a>
                        </div>

                        <button type="submit" class="wn-btn-primary w-full !py-2.5 text-sm cursor-pointer">
                            Masuk Sekarang
                        </button>
                    </form>

                    {{-- Compact 1-Click Demo Row --}}
                    <div class="mt-4 pt-3.5 border-t border-[#F1F5F9]">
                        <div class="flex items-center justify-between text-[11px] mb-2">
                            <span class="font-bold text-slate-600">Isi Cepat Akun Demo</span>
                            <span class="text-slate-400">Sandi: <code class="font-mono text-[#0284C7]">password</code></span>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <button
                                type="button"
                                data-fill-demo="admin@worknest.test"
                                class="rounded-xl bg-[#FFF1EC]/70 hover:bg-[#FFF1EC] border border-[#FFD9CC] px-3 py-1.5 text-xs font-bold text-[#E05D38] transition-colors cursor-pointer"
                            >
                                Isi Admin
                            </button>
                            <button
                                type="button"
                                data-fill-demo="member@worknest.test"
                                class="rounded-xl bg-[#E0F2FE]/70 hover:bg-[#E0F2FE] border border-[#BAE6FD] px-3 py-1.5 text-xs font-bold text-[#0284C7] transition-colors cursor-pointer"
                            >
                                Isi Member
                            </button>
                        </div>
                    </div>
                </div>

                {{-- REGISTER FORM PANEL --}}
                <div data-auth-panel="register" class="{{ $isRegister ? '' : 'hidden' }}">
                    <div class="mb-4">
                        <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#1E293B]">Buat akun baru</h1>
                        <p class="mt-0.5 text-xs text-slate-500">Daftar gratis dan mulai pesan ruangan pertamamu.</p>
                    </div>

                    <form method="POST" action="{{ route('register.store') }}" class="space-y-3">
                        @csrf

                        <div>
                            <label for="register_name" class="block text-xs font-bold text-slate-600 mb-1">Nama Lengkap</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                    <i data-lucide="user" class="w-4 h-4"></i>
                                </span>
                                <input
                                    id="register_name"
                                    type="text"
                                    name="name"
                                    value="{{ $isRegister ? old('name') : '' }}"
                                    required
                                    autocomplete="name"
                                    class="wn-input !pl-10 !py-2 !text-sm"
                                    placeholder="Contoh: Dimas Pratama"
                                >
                            </div>
                            @if ($isRegister)
                                @error('name')
                                    <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>

                        <div>
                            <label for="register_email" class="block text-xs font-bold text-slate-600 mb-1">Alamat Email</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                    <i data-lucide="mail" class="w-4 h-4"></i>
                                </span>
                                <input
                                    id="register_email"
                                    type="email"
                                    name="email"
                                    value="{{ $isRegister ? old('email') : '' }}"
                                    required
                                    autocomplete="email"
                                    class="wn-input !pl-10 !py-2 !text-sm"
                                    placeholder="kamu@contoh.com"
                                >
                            </div>
                            @if ($isRegister)
                                @error('email')
                                    <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <div>
                                <label for="register_password" class="block text-xs font-bold text-slate-600 mb-1">Kata Sandi</label>
                                <div class="relative">
                                    <input
                                        id="register_password"
                                        type="password"
                                        name="password"
                                        required
                                        autocomplete="new-password"
                                        class="wn-input !pr-12 !py-2 !text-sm"
                                        placeholder="Min. 8 karakter"
                                    >
                                    <button
                                        type="button"
                                        data-toggle-password="register_password"
                                        aria-pressed="false"
                                        class="absolute inset-y-0 right-2.5 px-1 text-[11px] font-bold text-[#0284C7] hover:text-[#0369A1] cursor-pointer"
                                    >
                                        Lihat
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="register_password_confirmation" class="block text-xs font-bold text-slate-600 mb-1">Konfirmasi</label>
                                <div class="relative">
                                    <input
                                        id="register_password_confirmation"
                                        type="password"
                                        name="password_confirmation"
                                        required
                                        autocomplete="new-password"
                                        class="wn-input !pr-12 !py-2 !text-sm"
                                        placeholder="Ulangi sandi"
                                    >
                                    <button
                                        type="button"
                                        data-toggle-password="register_password_confirmation"
                                        aria-pressed="false"
                                        class="absolute inset-y-0 right-2.5 px-1 text-[11px] font-bold text-[#0284C7] hover:text-[#0369A1] cursor-pointer"
                                    >
                                        Lihat
                                    </button>
                                </div>
                            </div>
                        </div>
                        @if ($isRegister)
                            @error('password')
                                <p class="text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                            @enderror
                        @endif

                        <button type="submit" class="wn-btn-primary w-full !py-2.5 text-sm cursor-pointer">
                            Daftar Gratis
                        </button>
                    </form>

                    <p class="mt-4 text-center text-xs text-slate-500">
                        Sudah punya akun WorkNest?
                        <a href="{{ route('login') }}" data-auth-switch="login" class="font-bold text-[#0284C7] hover:underline">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
