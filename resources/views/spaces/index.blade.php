@extends('layouts.app')

@section('title', 'WorkNest — Booking Ruang Meeting & Coworking Space')

@section('content')
    @php
        $typeIcons = [
            'meeting_room' => 'users',
            'private_office' => 'building-2',
            'focus_pod' => 'headphones',
            'event_space' => 'calendar',
        ];
    @endphp

    {{-- HERO BANNER --}}
    <section class="relative bg-[#0284C7] text-white pt-10 pb-28 sm:pt-12 sm:pb-32 overflow-hidden">
        {{-- Subtle friendly sunlit sky accents --}}
        <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-white/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 left-1/4 w-80 h-80 rounded-full bg-[#38BDF8]/25 blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h1 class="text-2xl sm:text-4xl lg:text-[2.6rem] font-extrabold tracking-tight leading-[1.18] max-w-3xl mx-auto">
                Dari Rapat Tim hingga Ruang Fokus, Semua Bisa Dipesan Sekejap
            </h1>
            <p class="mt-3 text-sm sm:text-base text-white/85 max-w-2xl mx-auto font-medium">
                Pilih ruang kerja &amp; meeting room modern dengan fasilitas lengkap, tarif transparan per jam, dan perlindungan jadwal anti-bentrok.
            </p>
        </div>
    </section>

    {{-- FLOATING SEARCH WIDGET --}}
    <section class="relative z-20 -mt-20 sm:-mt-24 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl border border-[#CBD5E1] shadow-xl shadow-[#0284C7]/12 overflow-hidden">
            {{-- Top Category Tabs inside Search Card --}}
            <div class="flex items-center gap-1 overflow-x-auto border-b border-[#E0F2FE] bg-[#F8FAFC] px-3 sm:px-5 pt-2.5" data-lenis-prevent>
                <button
                    type="button"
                    data-flip-filter="all"
                    data-active="{{ $selectedType === '' ? 'true' : 'false' }}"
                    class="shrink-0 inline-flex items-center gap-2 px-4 py-2.5 text-xs sm:text-sm font-bold border-b-2 transition-colors cursor-pointer {{ $selectedType === '' ? 'border-[#0284C7] text-[#0284C7] bg-white rounded-t-xl' : 'border-transparent text-slate-500 hover:text-[#0284C7]' }}"
                >
                    <i data-lucide="home" class="w-4 h-4"></i>
                    <span>Semua Ruang</span>
                </button>

                @foreach ($roomTypes as $type)
                    <button
                        type="button"
                        data-flip-filter="{{ $type->value }}"
                        data-active="{{ $selectedType === $type->value ? 'true' : 'false' }}"
                        class="shrink-0 inline-flex items-center gap-2 px-4 py-2.5 text-xs sm:text-sm font-bold border-b-2 transition-colors cursor-pointer {{ $selectedType === $type->value ? 'border-[#0284C7] text-[#0284C7] bg-white rounded-t-xl' : 'border-transparent text-slate-500 hover:text-[#0284C7]' }}"
                    >
                        <i data-lucide="{{ $typeIcons[$type->value] ?? 'building-2' }}" class="w-4 h-4"></i>
                        <span>{{ $type->label() }}</span>
                    </button>
                @endforeach
            </div>

            {{-- Clean 4-Field Search Form --}}
            <form method="GET" action="{{ route('spaces.index') }}#katalog-ruangan" class="p-4 sm:p-5">
                <input type="hidden" name="type" data-search-type-input value="{{ $selectedType }}">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-end">
                    <div class="md:col-span-4">
                        <label for="search" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">
                            Nama Ruang atau Lantai
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-[#0284C7]">
                                <i data-lucide="search" class="w-4 h-4"></i>
                            </span>
                            <input
                                id="search"
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Cari Skyline, Focus Pod, Lantai 3..."
                                class="wn-input !pl-10 !bg-[#F8FAFC] focus:!bg-white"
                            >
                        </div>
                    </div>

                    <div class="md:col-span-3">
                        <label for="date" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">
                            Tanggal Pemakaian
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-[#0284C7]">
                                <i data-lucide="calendar" class="w-4 h-4"></i>
                            </span>
                            <input
                                id="date"
                                type="date"
                                name="date"
                                min="{{ now()->toDateString() }}"
                                value="{{ $selectedDate }}"
                                class="wn-input !pl-10 !bg-[#F8FAFC] focus:!bg-white"
                            >
                        </div>
                    </div>

                    <div class="md:col-span-3">
                        <label for="capacity" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">
                            Jumlah Peserta
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-[#0284C7]">
                                <i data-lucide="users" class="w-4 h-4"></i>
                            </span>
                            <select id="capacity" name="capacity" class="wn-input !pl-10 !bg-[#F8FAFC] focus:!bg-white">
                                <option value="">Semua Kapasitas</option>
                                <option value="2" @selected($minCapacity === 2)>Min. 2 orang</option>
                                <option value="6" @selected($minCapacity === 6)>Min. 6 orang</option>
                                <option value="10" @selected($minCapacity === 10)>Min. 10 orang</option>
                                <option value="20" @selected($minCapacity === 20)>Min. 20 orang</option>
                            </select>
                        </div>
                    </div>

                    <div class="md:col-span-2 flex items-center gap-2">
                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-[#FF7A45] hover:bg-[#F2662F] text-white font-bold text-sm py-3 px-4 shadow-md shadow-[#FF7A45]/30 transition-all hover:-translate-y-0.5 cursor-pointer"
                        >
                            <i data-lucide="search" class="w-4 h-4"></i>
                            <span>Cari</span>
                        </button>
                        @if ($search !== '' || $minCapacity > 0 || $selectedType !== '' || $sort !== 'price_asc')
                            <a
                                href="{{ route('spaces.index') }}"
                                title="Reset pencarian"
                                class="shrink-0 w-11 h-11 rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-white text-slate-500 hover:text-[#0284C7] flex items-center justify-center transition-colors"
                            >
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        {{-- Compact Value / Trust Strip --}}
        <div class="mt-5 grid grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="rounded-2xl bg-white/90 border border-[#E2E8F0] px-4 py-3 flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-[#E0F2FE] text-[#0284C7] flex items-center justify-center shrink-0">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-extrabold text-[#1E293B] truncate">Anti Bentrok Jadwal</p>
                    <p class="text-[11px] text-slate-500 truncate">Slot terkunci eksklusif</p>
                </div>
            </div>

            <div class="rounded-2xl bg-white/90 border border-[#E2E8F0] px-4 py-3 flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-[#FFF1EC] text-[#FF7A45] flex items-center justify-center shrink-0">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-extrabold text-[#1E293B] truncate">Tarif Jelas per Jam</p>
                    <p class="text-[11px] text-slate-500 truncate">Tanpa biaya tersembunyi</p>
                </div>
            </div>

            <div class="rounded-2xl bg-white/90 border border-[#E2E8F0] px-4 py-3 flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-[#ECFDF3] text-[#22C55E] flex items-center justify-center shrink-0">
                    <i data-lucide="wifi" class="w-4 h-4"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-extrabold text-[#1E293B] truncate">Fasilitas Lengkap</p>
                    <p class="text-[11px] text-slate-500 truncate">Wi-Fi cepat, AC &amp; layar 4K</p>
                </div>
            </div>

            <div class="rounded-2xl bg-white/90 border border-[#E2E8F0] px-4 py-3 flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-[#E0F2FE] text-[#0284C7] flex items-center justify-center shrink-0">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-extrabold text-[#1E293B] truncate">Ubah Jadwal Mudah</p>
                    <p class="text-[11px] text-slate-500 truncate">Fleksibel selama pending</p>
                </div>
            </div>
        </div>
    </section>

    {{-- MAIN CATALOG SECTION --}}
    <section id="katalog-ruangan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#1E293B]">
                    Rekomendasi Ruangan Pilihan
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Menampilkan <span data-space-count class="font-bold text-[#1E293B]">{{ $rooms->count() }}</span> ruang tersedia untuk tanggal <span class="font-semibold text-[#0284C7]">{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d M Y') }}</span>
                </p>
            </div>

            {{-- Sort Control --}}
            <form method="GET" action="{{ route('spaces.index') }}#katalog-ruangan" class="flex items-center gap-2 shrink-0">
                @if ($search !== '')
                    <input type="hidden" name="search" value="{{ $search }}">
                @endif
                @if ($minCapacity > 0)
                    <input type="hidden" name="capacity" value="{{ $minCapacity }}">
                @endif
                <input type="hidden" name="type" data-sort-type-input value="{{ $selectedType }}">
                <input type="hidden" name="date" value="{{ $selectedDate }}">

                <label for="sort" class="text-xs font-bold text-slate-500">Urutkan:</label>
                <select
                    id="sort"
                    name="sort"
                    onchange="this.form.submit()"
                    class="rounded-xl border border-[#CBD5E1] bg-white px-3.5 py-2 text-xs font-bold text-slate-700 focus:outline-none focus:border-[#0284C7] cursor-pointer"
                >
                    <option value="price_asc" @selected($sort === 'price_asc')>Harga Terendah</option>
                    <option value="price_desc" @selected($sort === 'price_desc')>Harga Tertinggi</option>
                    <option value="capacity_desc" @selected($sort === 'capacity_desc')>Kapasitas Terbesar</option>
                </select>
            </form>
        </div>

        {{-- Listing Cards Grid --}}
        <div data-space-grid data-server-type="{{ $selectedType }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($rooms as $room)
                @php
                    $detailUrl = route('spaces.show', ['room' => $room, 'date' => $selectedDate]);
                @endphp
                <article
                    data-reveal-card
                    data-space-card
                    data-room-type="{{ $room->type->value }}"
                    class="wn-card wn-card-hover rounded-2xl overflow-hidden flex flex-col group"
                >
                    <a href="{{ $detailUrl }}" data-wipe-link="in" class="relative block aspect-[16/10] overflow-hidden bg-[#E0F2FE]">
                        <img
                            src="{{ $room->photo_url }}"
                            alt="{{ $room->name }}"
                            loading="lazy"
                            class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                        >
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg text-[11px] font-bold border backdrop-blur-xs {{ $room->type->badgeClasses() }}">
                            {{ $room->type->label() }}
                        </span>
                        <span class="absolute bottom-3 left-3 inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-900/65 text-white text-[11px] font-bold backdrop-blur-xs">
                            <i data-lucide="users" class="w-3 h-3"></i>
                            {{ $room->capacity }} orang
                        </span>
                        @if ($room->status->value !== 'available')
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-lg text-[11px] font-bold border backdrop-blur-xs {{ $room->status->badgeClasses() }}">
                                {{ $room->status->label() }}
                            </span>
                        @endif
                    </a>

                    <div class="p-4 sm:p-5 flex-1 flex flex-col">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <h3 class="text-base sm:text-lg font-extrabold text-[#1E293B] group-hover:text-[#0284C7] transition-colors truncate">
                                    <a href="{{ $detailUrl }}" data-wipe-link="in">{{ $room->name }}</a>
                                </h3>
                                <p class="mt-0.5 text-xs font-medium text-slate-500 flex items-center gap-1">
                                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-[#0284C7] shrink-0"></i>
                                    <span class="truncate">{{ $room->floor_location }}</span>
                                </p>
                            </div>
                            @if ($room->status->value === 'available')
                                @if (($room->day_bookings_count ?? 0) === 0)
                                    <span class="shrink-0 inline-flex items-center gap-1 text-[11px] font-bold text-[#15803D] bg-[#ECFDF3] px-2 py-0.5 rounded-md">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#22C55E]"></span>
                                        Kosong penuh
                                    </span>
                                @else
                                    <span class="shrink-0 inline-flex items-center gap-1 text-[11px] font-bold text-[#D97706] bg-[#FFF5EB] px-2 py-0.5 rounded-md">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#F59E0B]"></span>
                                        {{ $room->day_bookings_count }} terisi
                                    </span>
                                @endif
                            @endif
                        </div>

                        <p class="mt-2.5 text-xs sm:text-sm text-slate-500 line-clamp-2 leading-relaxed">
                            {{ $room->description }}
                        </p>

                        <div class="mt-3.5 mb-4 flex flex-wrap gap-1.5">
                            @foreach (array_slice($room->facilities ?? [], 0, 3) as $facility)
                                <span class="px-2 py-0.5 rounded-md bg-[#F8FAFC] border border-[#E2E8F0] text-[11px] font-semibold text-slate-600">
                                    {{ $facility }}
                                </span>
                            @endforeach
                            @if (count($room->facilities ?? []) > 3)
                                <span class="px-2 py-0.5 rounded-md bg-[#FFF1EC] text-[11px] font-semibold text-[#E05D38]">
                                    +{{ count($room->facilities) - 3 }} lainnya
                                </span>
                            @endif
                        </div>

                        <div class="mt-auto pt-3.5 border-t border-[#F1F5F9] flex items-end justify-between gap-3">
                            <div>
                                <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Mulai dari</span>
                                <span class="text-lg font-extrabold text-[#F2662F]">{{ $room->formatted_price }}</span>
                                <span class="text-xs font-medium text-slate-400">/ jam</span>
                            </div>
                            <a
                                href="{{ $detailUrl }}"
                                data-wipe-link="in"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-[#0284C7] hover:bg-[#0369A1] text-white px-4 py-2 text-xs font-bold shadow-sm shadow-[#0284C7]/25 transition-colors"
                            >
                                Pilih Ruang
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Empty State --}}
        <div data-flip-empty class="{{ $rooms->isEmpty() ? '' : 'hidden' }} wn-card rounded-3xl p-12 text-center mt-4">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-[#E0F2FE] text-[#0284C7] flex items-center justify-center mb-4">
                <i data-lucide="search" class="w-7 h-7"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Ruangan tidak ditemukan</h3>
            <p class="mt-1 text-sm text-slate-500">Coba ubah kata kunci, kapasitas, atau pilih kategori lain.</p>
            <a href="{{ route('spaces.index') }}" class="mt-5 wn-btn-primary text-sm">Tampilkan Semua Ruangan</a>
        </div>
    </section>

    {{-- BROWSE BY CATEGORY --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14">
        <div class="mb-5">
            <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#1E293B]">Jelajahi Berdasarkan Kebutuhan</h2>
            <p class="mt-1 text-sm text-slate-500">Temukan tipe ruangan yang paling cocok untuk agenda kerjamu hari ini.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($categorySummaries as $cat)
                <button
                    type="button"
                    data-category-jump="{{ $cat['type']->value }}"
                    class="group relative rounded-2xl overflow-hidden aspect-[4/3] text-left border border-[#E2E8F0] shadow-md shadow-[#0284C7]/8 cursor-pointer"
                >
                    <img
                        src="{{ $cat['photo_url'] }}"
                        alt="{{ $cat['type']->label() }}"
                        loading="lazy"
                        class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-4 text-white">
                        <span class="inline-block text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md bg-white/20 backdrop-blur-xs mb-1.5">
                            {{ $cat['count'] }} ruang tersedia
                        </span>
                        <h3 class="text-base font-extrabold leading-tight">{{ $cat['type']->label() }}</h3>
                        @if ($cat['min_price'])
                            <p class="text-xs text-white/85 mt-0.5">Mulai {{ $cat['min_price'] }} / jam</p>
                        @endif
                    </div>
                </button>
            @endforeach
        </div>
    </section>

    {{-- HOW IT WORKS (Clean 3-Step Friendly Banner) --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-4">
        <div class="rounded-3xl bg-[#F0F9FF] border border-[#BAE6FD] p-6 sm:p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-[#1E293B]">Cara Booking di WorkNest</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Tiga langkah simpel untuk mengamankan ruang kerja favoritmu.</p>
                </div>
                @guest
                    <a href="{{ route('register') }}" data-iris-link class="wn-btn-primary text-xs sm:text-sm shrink-0">
                        Daftar Gratis Sekarang
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                @endguest
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="rounded-2xl bg-white border border-[#E2E8F0] p-4 flex items-start gap-3.5">
                    <span class="w-9 h-9 rounded-xl bg-[#0284C7] text-white font-extrabold text-sm flex items-center justify-center shrink-0">1</span>
                    <div>
                        <h3 class="text-sm font-extrabold text-[#1E293B]">Pilih Ruang &amp; Tanggal</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Bandingkan foto, kapasitas, fasilitas, dan tarif per jam sesuai kebutuhanmu.</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-[#E2E8F0] p-4 flex items-start gap-3.5">
                    <span class="w-9 h-9 rounded-xl bg-[#0284C7] text-white font-extrabold text-sm flex items-center justify-center shrink-0">2</span>
                    <div>
                        <h3 class="text-sm font-extrabold text-[#1E293B]">Tentukan Jam Sesi</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Lihat slot terisi secara live, lalu pilih jam mulai &amp; selesai tanpa takut bentrok.</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-[#E2E8F0] p-4 flex items-start gap-3.5">
                    <span class="w-9 h-9 rounded-xl bg-[#FF7A45] text-white font-extrabold text-sm flex items-center justify-center shrink-0">3</span>
                    <div>
                        <h3 class="text-sm font-extrabold text-[#1E293B]">Terkonfirmasi &amp; Siap Pakai</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Pantau status persetujuan di menu Booking Saya dan datang tepat waktu.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
