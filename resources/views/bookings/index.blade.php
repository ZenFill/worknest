@extends('layouts.app')

@section('title', 'Booking Saya — WorkNest')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1E293B]">Booking Saya</h1>
                <p class="mt-1 text-sm text-slate-500">Pantau jadwal terdekat, unduh E-Tiket, atau ubah jadwal yang masih menunggu.</p>
            </div>
            <a href="{{ route('spaces.index') }}" class="wn-btn-primary text-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Pesan Ruangan Lain
            </a>
        </div>

        {{-- Member KPI Summary + Nearest Upcoming Pass --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mb-7">
            <div class="lg:col-span-5 grid grid-cols-3 gap-3">
                <div class="wn-card wn-card-hover rounded-2xl p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Menunggu</p>
                    <p data-count-up="{{ $summary['pending'] }}" class="mt-1.5 text-2xl font-extrabold text-[#FF7A45]">{{ $summary['pending'] }}</p>
                </div>
                <div class="wn-card wn-card-hover rounded-2xl p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Disetujui</p>
                    <p data-count-up="{{ $summary['approved'] }}" class="mt-1.5 text-2xl font-extrabold text-[#22C55E]">{{ $summary['approved'] }}</p>
                </div>
                <div class="wn-card wn-card-hover rounded-2xl p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Selesai</p>
                    <p data-count-up="{{ $summary['completed'] }}" class="mt-1.5 text-2xl font-extrabold text-[#0284C7]">{{ $summary['completed'] }}</p>
                </div>
            </div>

            <div class="lg:col-span-7">
                @if ($upcomingBooking)
                    <div class="rounded-2xl bg-[#0284C7] text-white p-4 sm:p-5 shadow-lg shadow-[#0284C7]/20 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="min-w-0">
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest bg-white/20 px-2.5 py-0.5 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#4ADE80]"></span>
                                Jadwal Terdekat Kamu
                            </span>
                            <h2 class="mt-1.5 text-base sm:text-lg font-extrabold truncate">{{ $upcomingBooking->room->name }}</h2>
                            <p class="text-xs text-white/85 mt-0.5">
                                {{ $upcomingBooking->booking_date->translatedFormat('d M Y') }} &middot; {{ $upcomingBooking->time_range }} WIB &middot; {{ $upcomingBooking->room->floor_location }}
                            </p>
                        </div>
                        <button
                            type="button"
                            data-ticket-trigger
                            data-ticket-code="{{ $upcomingBooking->booking_code }}"
                            data-ticket-room="{{ $upcomingBooking->room->name }}"
                            data-ticket-floor="{{ $upcomingBooking->room->floor_location }}"
                            data-ticket-date="{{ $upcomingBooking->booking_date->translatedFormat('d M Y') }}"
                            data-ticket-time="{{ $upcomingBooking->time_range }} WIB"
                            data-ticket-guest="{{ auth()->user()->name }}"
                            data-ticket-price="{{ $upcomingBooking->formatted_total_price }}"
                            data-ticket-purpose="{{ $upcomingBooking->purpose }}"
                            data-ticket-note="{{ $upcomingBooking->admin_note ?? '' }}"
                            class="shrink-0 inline-flex items-center justify-center gap-2 rounded-xl bg-white hover:bg-[#F8FAFC] text-[#0284C7] px-4 py-2.5 text-xs font-extrabold shadow-sm transition-colors cursor-pointer"
                        >
                            <i data-lucide="ticket" class="w-4 h-4"></i>
                            Lihat E-Tiket
                        </button>
                    </div>
                @else
                    <div class="wn-card rounded-2xl p-4 sm:p-5 flex items-center justify-between gap-4 h-full">
                        <div>
                            <p class="text-xs font-extrabold text-[#1E293B]">Belum ada jadwal aktif terdekat</p>
                            <p class="text-xs text-slate-500 mt-0.5">Ruangan yang telah disetujui akan muncul sebagai E-Tiket cepat di sini.</p>
                        </div>
                        <a href="{{ route('spaces.index') }}" class="shrink-0 px-3.5 py-2 rounded-xl bg-[#E0F2FE] text-[#0284C7] hover:bg-[#0284C7] hover:text-white text-xs font-bold transition-colors">
                            Cari Ruang
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Status Filter Pills --}}
        <div class="flex flex-wrap items-center gap-2 mb-6">
            <a
                href="{{ route('bookings.index') }}"
                class="px-4 py-1.5 rounded-full text-xs font-bold border transition-colors {{ $selectedStatus === '' ? 'bg-[#0284C7] text-white border-[#0284C7] shadow-sm' : 'bg-white text-slate-600 border-[#E2E8F0] hover:border-[#0284C7]' }}"
            >
                Semua ({{ $summary['total'] }})
            </a>
            @foreach ($statuses as $status)
                <a
                    href="{{ route('bookings.index', ['status' => $status->value]) }}"
                    class="px-4 py-1.5 rounded-full text-xs font-bold border transition-colors {{ $selectedStatus === $status->value ? 'bg-[#0284C7] text-white border-[#0284C7] shadow-sm' : 'bg-white text-slate-600 border-[#E2E8F0] hover:border-[#0284C7]' }}"
                >
                    {{ $status->label() }}
                </a>
            @endforeach
        </div>

        @if ($bookings->isEmpty())
            <div class="wn-card rounded-3xl p-12 text-center">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-[#E0F2FE] text-[#0284C7] flex items-center justify-center mb-4">
                    <i data-lucide="calendar" class="w-7 h-7"></i>
                </div>
                <h2 class="text-lg font-bold text-slate-800">
                    {{ $selectedStatus !== '' ? 'Belum ada pemesanan dengan status ini' : 'Belum ada pemesanan' }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $selectedStatus !== '' ? 'Lihat semua riwayat atau pesan ruangan baru.' : 'Jelajahi ruangan pilihan kami dan buat pemesanan pertamamu.' }}
                </p>
                <a href="{{ $selectedStatus !== '' ? route('bookings.index') : route('spaces.index') }}" class="mt-5 wn-btn-primary text-sm">
                    {{ $selectedStatus !== '' ? 'Tampilkan Semua Booking' : 'Jelajahi Ruangan' }}
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($bookings as $booking)
                    <div data-reveal-card class="wn-card wn-card-hover rounded-3xl p-5 flex flex-col md:flex-row items-start md:items-center gap-5">
                        <img
                            src="{{ $booking->room->photo_url }}"
                            alt="{{ $booking->room->name }}"
                            class="w-full md:w-40 aspect-[16/10] object-cover rounded-2xl border border-[#E2E8F0] shrink-0"
                        >

                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-bold text-[#0284C7] bg-[#E0F2FE] px-2.5 py-0.5 rounded-lg">
                                    {{ $booking->booking_code }}
                                </span>
                                <span class="text-xs font-bold px-3 py-0.5 rounded-full border {{ $booking->status->badgeClasses() }}">
                                    {{ $booking->status->label() }}
                                </span>
                            </div>

                            <h2 class="mt-2 text-lg font-bold text-[#1E293B]">
                                {{ $booking->room->name }}
                            </h2>

                            <div class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs font-semibold text-slate-500">
                                <span>{{ $booking->booking_date->translatedFormat('d M Y') }}</span>
                                <span>&middot;</span>
                                <span>{{ $booking->time_range }} WIB ({{ $booking->durationHours() }} jam)</span>
                                <span>&middot;</span>
                                <span class="text-[#F2662F] font-extrabold">{{ $booking->formatted_total_price }}</span>
                            </div>

                            <p class="mt-2 text-sm text-slate-600">{{ $booking->purpose }}</p>

                            @if ($booking->admin_note)
                                <div class="mt-2.5 inline-flex items-center gap-2 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] px-3 py-1.5 text-xs text-slate-600">
                                    <span class="font-bold text-[#0284C7]">Catatan Admin:</span>
                                    <span>{{ $booking->admin_note }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0 w-full md:w-auto justify-end pt-3 md:pt-0 border-t md:border-t-0 border-[#F1F5F9]">
                            @if ($booking->status->value === 'approved')
                                <button
                                    type="button"
                                    data-ticket-trigger
                                    data-ticket-code="{{ $booking->booking_code }}"
                                    data-ticket-room="{{ $booking->room->name }}"
                                    data-ticket-floor="{{ $booking->room->floor_location }}"
                                    data-ticket-date="{{ $booking->booking_date->translatedFormat('d M Y') }}"
                                    data-ticket-time="{{ $booking->time_range }} WIB"
                                    data-ticket-guest="{{ auth()->user()->name }}"
                                    data-ticket-price="{{ $booking->formatted_total_price }}"
                                    data-ticket-purpose="{{ $booking->purpose }}"
                                    data-ticket-note="{{ $booking->admin_note ?? '' }}"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#E0F2FE] hover:bg-[#0284C7] text-[#0284C7] hover:text-white text-xs font-bold transition-colors cursor-pointer"
                                >
                                    <i data-lucide="ticket" class="w-3.5 h-3.5"></i>
                                    E-Tiket
                                </button>
                            @endif

                            @can('update', $booking)
                                <a
                                    href="{{ route('bookings.edit', $booking) }}"
                                    class="px-3.5 py-2 rounded-xl border border-[#CBD5E1] bg-white hover:bg-[#E0F2FE] text-xs font-bold text-[#0284C7] transition-colors"
                                >
                                    Ubah Jadwal
                                </a>
                            @endcan

                            @can('cancel', $booking)
                                <form
                                    method="POST"
                                    action="{{ route('bookings.cancel', $booking) }}"
                                    data-confirm-title="Batalkan Pemesanan?"
                                    data-confirm-message="Membatalkan {{ $booking->booking_code }} akan langsung membuka kembali slot jam ini untuk pengguna lain."
                                    data-confirm-label="Ya, Batalkan"
                                >
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3.5 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-xs font-bold text-rose-600 transition-colors cursor-pointer">
                                        Batalkan
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
@endsection
