<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'WorkNest — Booking Ruang Meeting & Coworking Space')</title>
    <script>
        try {
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                if (sessionStorage.getItem('wn_iris_pending')) {
                    document.documentElement.classList.add('wn-iris-entering', 'wn-curtain-active');
                    window.setTimeout(function () {
                        document.documentElement.classList.remove('wn-iris-entering', 'wn-curtain-active');
                    }, 1800);
                } else if (sessionStorage.getItem('wn_wipe_pending')) {
                    document.documentElement.classList.add('wn-wipe-entering', 'wn-curtain-active');
                    window.setTimeout(function () {
                        document.documentElement.classList.remove('wn-wipe-entering', 'wn-curtain-active');
                    }, 1800);
                }
            }
        } catch (e) {}
    </script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col text-[#1E293B] selection:bg-[#0284C7]/15 selection:text-[#0284C7]">
    <x-page-curtains />
    <x-toast />

    @php
        $leavingRoomDetail = request()->routeIs('spaces.show');
        $pendingBadge = $adminPendingCount ?? 0;
    @endphp

    {{-- Sticky Friendly Navbar --}}
    <header
        data-sticky-header
        class="wn-site-header wn-no-print sticky top-0 z-40 border-b border-[#E2E8F0]/90 bg-white/88 backdrop-blur-md transition-shadow duration-300"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('spaces.index') }}" @if($leavingRoomDetail) data-wipe-link="out" @endif class="flex items-center gap-2.5 group shrink-0">
                <span class="w-9 h-9 rounded-xl bg-[#0284C7] text-white flex items-center justify-center shadow-sm shadow-[#0284C7]/25 group-hover:scale-105 transition-transform duration-300">
                    <i data-lucide="home" class="w-4 h-4"></i>
                </span>
                <div class="leading-tight">
                    <span class="font-display text-lg font-extrabold tracking-tight text-[#1E293B]">Work<span class="text-[#0284C7]">Nest</span></span>
                    <span class="hidden sm:block text-[11px] font-medium text-slate-400">Ruang kerja ramah &amp; modern</span>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden md:flex items-center gap-1.5 text-sm font-semibold">
                <a
                    href="{{ route('spaces.index') }}"
                    @if($leavingRoomDetail) data-wipe-link="out" @endif
                    class="px-3.5 py-2 rounded-xl transition-colors duration-200 {{ request()->routeIs('spaces.*') ? 'bg-[#E0F2FE] text-[#0284C7]' : 'text-slate-600 hover:text-[#0284C7] hover:bg-[#F8FAFC]' }}"
                >
                    Jelajahi Ruang
                </a>

                @auth
                    <a
                        href="{{ route('bookings.index') }}"
                        @if($leavingRoomDetail) data-wipe-link="out" @endif
                        class="px-3.5 py-2 rounded-xl transition-colors duration-200 {{ request()->routeIs('bookings.*') ? 'bg-[#E0F2FE] text-[#0284C7]' : 'text-slate-600 hover:text-[#0284C7] hover:bg-[#F8FAFC]' }}"
                    >
                        Booking Saya
                    </a>

                    @if (auth()->user()->isAdmin())
                        <a
                            href="{{ route('admin.dashboard') }}"
                            @if($leavingRoomDetail) data-wipe-link="out" @endif
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl transition-colors duration-200 {{ request()->routeIs('admin.*') ? 'bg-[#FFF1EC] text-[#E05D38]' : 'text-[#E05D38] hover:bg-[#FFF1EC]' }}"
                        >
                            <span>Admin Studio</span>
                            @if ($pendingBadge > 0)
                                <span class="inline-flex items-center justify-center min-w-[1.25rem] h-5 px-1.5 rounded-full bg-[#FF7A45] text-white text-[10px] font-extrabold shadow-xs">
                                    {{ $pendingBadge }}
                                </span>
                            @endif
                        </a>
                    @endif

                    {{-- Friendly Profile Dropdown Pill --}}
                    <div class="relative pl-2 ml-1.5 border-l border-[#E2E8F0]" data-user-menu-root>
                        <button
                            type="button"
                            data-user-menu-toggle
                            aria-expanded="false"
                            class="inline-flex items-center gap-2 rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-white hover:border-[#7DD3FC] pl-1.5 pr-3 py-1 transition-all duration-200 cursor-pointer"
                        >
                            <span class="w-7 h-7 rounded-xl bg-[#0284C7] text-white font-bold text-xs flex items-center justify-center">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="text-xs font-bold text-slate-700 max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400"></i>
                        </button>

                        <div
                            data-user-menu
                            class="hidden absolute right-0 mt-2.5 w-60 rounded-2xl bg-white border border-[#CBD5E1] shadow-xl shadow-[#0284C7]/12 p-2 z-50"
                        >
                            <div class="px-3 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#E0F2FE] mb-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-extrabold text-[#1E293B] truncate">{{ auth()->user()->name }}</p>
                                    <span class="shrink-0 text-[10px] font-bold px-2 py-0.5 rounded-full {{ auth()->user()->isAdmin() ? 'bg-[#FFF1EC] text-[#E05D38]' : 'bg-[#E0F2FE] text-[#0284C7]' }}">
                                        {{ auth()->user()->isAdmin() ? 'Admin' : 'Member' }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-400 truncate mt-0.5">{{ auth()->user()->email }}</p>
                            </div>

                            <a href="{{ route('bookings.index') }}" @if($leavingRoomDetail) data-wipe-link="out" @endif class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-[#F8FAFC] hover:text-[#0284C7] transition-colors">
                                <i data-lucide="calendar" class="w-4 h-4 text-[#0284C7]"></i>
                                Booking Saya
                            </a>

                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" @if($leavingRoomDetail) data-wipe-link="out" @endif class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-[#FFF1EC]/70 hover:text-[#E05D38] transition-colors">
                                    <span class="inline-flex items-center gap-2.5">
                                        <i data-lucide="building-2" class="w-4 h-4 text-[#FF7A45]"></i>
                                        Admin Studio
                                    </span>
                                    @if ($pendingBadge > 0)
                                        <span class="px-1.5 py-0.5 rounded-full bg-[#FF7A45] text-white text-[10px] font-extrabold">{{ $pendingBadge }}</span>
                                    @endif
                                </a>
                            @endif

                            <div class="my-1.5 border-t border-[#F1F5F9]"></div>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">
                                    <i data-lucide="log-out" class="w-4 h-4"></i>
                                    Keluar dari Akun
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a
                        href="{{ route('login') }}"
                        data-iris-link
                        class="px-3.5 py-2 rounded-xl text-slate-600 hover:text-[#0284C7] hover:bg-[#F8FAFC] transition-colors"
                    >
                        Masuk
                    </a>
                    <a
                        href="{{ route('register') }}"
                        data-iris-link
                        class="wn-btn-primary text-sm !py-2 !px-4"
                    >
                        Daftar Gratis
                    </a>
                @endauth
            </nav>

            {{-- Mobile Hamburger Toggle --}}
            <button
                type="button"
                data-mobile-toggle
                aria-expanded="false"
                aria-controls="mobile-nav-drawer"
                aria-label="Buka menu navigasi"
                class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] text-slate-600 hover:text-[#0284C7] hover:border-[#0284C7] transition-colors cursor-pointer"
            >
                <span data-mobile-icon-open class="inline-flex"><i data-lucide="menu" class="w-5 h-5"></i></span>
                <span data-mobile-icon-close class="hidden"><i data-lucide="x" class="w-5 h-5"></i></span>
            </button>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div id="mobile-nav-drawer" data-mobile-menu class="hidden md:hidden border-t border-[#E2E8F0] bg-white px-4 py-3 space-y-1.5 text-sm font-semibold">
            <a href="{{ route('spaces.index') }}" @if($leavingRoomDetail) data-wipe-link="out" @endif class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('spaces.*') ? 'bg-[#E0F2FE] text-[#0284C7]' : 'text-slate-600 hover:bg-[#F8FAFC]' }}">
                Jelajahi Ruang
            </a>

            @auth
                <a href="{{ route('bookings.index') }}" @if($leavingRoomDetail) data-wipe-link="out" @endif class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('bookings.*') ? 'bg-[#E0F2FE] text-[#0284C7]' : 'text-slate-600 hover:bg-[#F8FAFC]' }}">
                    Booking Saya
                </a>

                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" @if($leavingRoomDetail) data-wipe-link="out" @endif class="flex items-center justify-between px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.*') ? 'bg-[#FFF1EC] text-[#E05D38]' : 'text-[#E05D38] hover:bg-[#FFF1EC]' }}">
                        <span>Admin Studio</span>
                        @if ($pendingBadge > 0)
                            <span class="px-2 py-0.5 rounded-full bg-[#FF7A45] text-white text-[10px] font-extrabold">{{ $pendingBadge }} menunggu</span>
                        @endif
                    </a>
                @endif

                <div class="pt-2 mt-2 border-t border-[#E2E8F0] flex items-center justify-between px-2">
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-slate-700 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email }}</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 cursor-pointer">
                            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                            Keluar
                        </button>
                    </form>
                </div>
            @else
                <div class="pt-2 mt-2 border-t border-[#E2E8F0] grid grid-cols-2 gap-2">
                    <a href="{{ route('login') }}" data-iris-link class="text-center px-3.5 py-2.5 rounded-xl border border-[#E2E8F0] text-slate-600 hover:bg-[#F8FAFC]">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" data-iris-link class="wn-btn-primary text-sm !py-2.5">
                        Daftar Gratis
                    </a>
                </div>
            @endauth
        </div>

        @if (auth()->check() && auth()->user()->isAdmin() && request()->routeIs('admin.*'))
            <div class="border-t border-[#E2E8F0] bg-[#F8FAFC]/90">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex items-center gap-2 overflow-x-auto text-xs font-semibold">
                    <span class="text-slate-400 uppercase tracking-wider mr-2 shrink-0">Admin:</span>
                    <a href="{{ route('admin.dashboard') }}" class="shrink-0 px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#0284C7] text-white' : 'text-slate-600 hover:bg-white' }}">
                        Ringkasan
                    </a>
                    <a href="{{ route('admin.rooms.index') }}" class="shrink-0 px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.rooms.*') ? 'bg-[#0284C7] text-white' : 'text-slate-600 hover:bg-white' }}">
                        Kelola Ruangan
                    </a>
                    <a href="{{ route('admin.bookings.index') }}" class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.bookings.*') ? 'bg-[#0284C7] text-white' : 'text-slate-600 hover:bg-white' }}">
                        <span>Permintaan Booking</span>
                        @if ($pendingBadge > 0)
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold {{ request()->routeIs('admin.bookings.*') ? 'bg-white/25 text-white' : 'bg-[#FF7A45] text-white' }}">
                                {{ $pendingBadge }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>
        @endif
    </header>

    {{-- Main Content --}}
    <main class="wn-page-stage wn-no-print flex-1">
        @yield('content')
    </main>

    {{-- Friendly Footer --}}
    <footer class="wn-no-print mt-16 border-t border-[#E2E8F0] bg-white/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-[#22C55E]"></span>
                <span class="font-display font-bold text-slate-700">WorkNest</span>
                <span>&middot;</span>
                <span>Platform Booking Ruang Meeting &amp; Coworking Space</span>
            </div>
            <p class="text-xs text-slate-400">
                Jam Operasional 07:00 – 22:00 WIB &middot; Dibangun dengan Laravel 13, Tailwind v4, Lucide, GSAP 3 &amp; Lenis
            </p>
        </div>
    </footer>

    {{-- Reusable Confirmation Modal --}}
    <div data-confirm-modal data-lenis-prevent class="wn-no-print fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div data-modal-backdrop class="fixed inset-0 bg-slate-900/35 backdrop-blur-xs"></div>
        <div data-modal-dialog class="relative z-10 w-full max-w-md rounded-3xl bg-white border border-[#E2E8F0] p-6 shadow-2xl">
            <div class="w-11 h-11 rounded-2xl bg-[#FFF1EC] text-[#FF8A65] flex items-center justify-center mb-4">
                <i data-lucide="alert-circle" class="w-6 h-6"></i>
            </div>
            <h3 data-modal-title class="text-lg font-bold text-slate-800">Konfirmasi Tindakan</h3>
            <p data-modal-message class="mt-1.5 text-sm text-slate-500 leading-relaxed">Apakah kamu yakin ingin melanjutkan?</p>
            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button type="button" data-modal-close class="px-4 py-2.5 rounded-xl border border-[#E2E8F0] text-sm font-semibold text-slate-600 hover:bg-[#F8FAFC] transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="button" data-modal-confirm class="px-4 py-2.5 rounded-xl bg-rose-500 hover:bg-rose-600 text-white text-sm font-semibold shadow-sm transition-colors cursor-pointer">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>

    {{-- Reusable Admin Reject Booking Modal --}}
    <div data-reject-modal data-lenis-prevent class="wn-no-print fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div data-reject-backdrop class="fixed inset-0 bg-slate-900/35 backdrop-blur-xs"></div>
        <div data-reject-dialog class="relative z-10 w-full max-w-md rounded-3xl bg-white border border-[#E2E8F0] p-6 shadow-2xl">
            <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center mb-4">
                <i data-lucide="x-circle" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Tolak Permintaan Booking</h3>
            <p data-reject-subtitle class="mt-1 text-xs font-medium text-slate-500">Tuliskan alasan singkat agar member tahu kenapa jadwal tidak disetujui.</p>

            <form data-reject-form method="POST" action="" class="mt-4 space-y-4">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="rejected">

                <div>
                    <label for="reject_admin_note" class="block text-xs font-bold text-slate-600 mb-1.5">Catatan untuk Member</label>
                    <textarea
                        id="reject_admin_note"
                        name="admin_note"
                        rows="3"
                        maxlength="500"
                        placeholder="Contoh: Ruang sedang terjadwal perawatan proyektor pada jam tersebut."
                        class="wn-input"
                    ></textarea>
                </div>

                <div class="flex items-center justify-end gap-2.5">
                    <button type="button" data-reject-close class="px-4 py-2.5 rounded-xl border border-[#E2E8F0] text-sm font-semibold text-slate-600 hover:bg-[#F8FAFC] transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-rose-500 hover:bg-rose-600 text-white text-sm font-semibold shadow-sm transition-colors cursor-pointer">
                        Tolak Booking
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Reusable Printable E-Ticket / Booking Pass Modal --}}
    <div data-ticket-modal data-lenis-prevent class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div data-ticket-backdrop class="wn-no-print fixed inset-0 bg-slate-900/40 backdrop-blur-xs"></div>
        <div
            id="wn-printable-ticket"
            data-ticket-dialog
            class="relative z-10 w-full max-w-md rounded-3xl bg-white border border-[#CBD5E1] shadow-2xl overflow-hidden"
        >
            <div class="bg-[#0284C7] px-6 py-5 text-white flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-widest opacity-85">WorkNest E-Tiket</p>
                    <p data-ticket-code class="font-mono text-xl font-extrabold tracking-tight mt-0.5">WN-DEMO-1001</p>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/95 text-[#15803D] px-3 py-1 text-xs font-extrabold">
                    <span class="w-2 h-2 rounded-full bg-[#22C55E]"></span>
                    Disetujui
                </span>
            </div>

            <div class="p-6 space-y-4">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Ruangan</p>
                    <h3 data-ticket-room class="text-lg font-extrabold text-[#1E293B] mt-0.5">Skyline Boardroom</h3>
                    <p data-ticket-floor class="text-xs font-medium text-slate-500">Lantai 3, Sayap Utara</p>
                </div>

                <div class="grid grid-cols-2 gap-3 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] p-4">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tanggal</p>
                        <p data-ticket-date class="text-sm font-extrabold text-[#1E293B] mt-0.5">-</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Jam Sesi</p>
                        <p data-ticket-time class="text-sm font-extrabold text-[#0284C7] mt-0.5">-</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pemesan</p>
                        <p data-ticket-guest class="text-xs font-bold text-slate-700 mt-0.5">-</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Biaya</p>
                        <p data-ticket-price class="text-sm font-extrabold text-[#F2662F] mt-0.5">-</p>
                    </div>
                </div>

                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Keperluan</p>
                    <p data-ticket-purpose class="text-xs font-semibold text-slate-700 mt-0.5">-</p>
                </div>

                <div data-ticket-note-wrap class="hidden rounded-xl bg-[#E0F2FE]/70 border border-[#BAE6FD] px-3.5 py-2.5 text-xs text-slate-700">
                    <span class="font-bold text-[#0284C7]">Catatan Admin:</span>
                    <span data-ticket-note></span>
                </div>

                <div class="wn-no-print pt-2 border-t border-[#F1F5F9] flex items-center justify-end gap-2.5">
                    <button type="button" data-ticket-close class="px-4 py-2 rounded-xl border border-[#E2E8F0] text-xs font-bold text-slate-600 hover:bg-[#F8FAFC] cursor-pointer">
                        Tutup
                    </button>
                    <button type="button" data-ticket-print class="wn-btn-primary text-xs !py-2 !px-4 cursor-pointer">
                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                        Cetak / Simpan PDF
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
