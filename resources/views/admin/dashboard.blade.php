@extends('layouts.app')

@section('title', 'Ringkasan Admin — WorkNest')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1E293B]">Admin Studio</h1>
                <p class="mt-1 text-sm text-slate-500">Ringkasan ruangan aktif, agenda pemakaian hari ini, dan antrean persetujuan.</p>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.rooms.create') }}" class="wn-btn-primary text-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Tambah Ruangan
                </a>
                <a href="{{ route('admin.bookings.index') }}" class="px-4 py-2.5 rounded-xl bg-white border border-[#E2E8F0] text-sm font-semibold text-slate-700 hover:bg-[#F8FAFC] hover:border-[#7DD3FC] transition-colors">
                    Semua Booking
                </a>
            </div>
        </div>

        {{-- Smooth KPI Cards with Count-Up --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <div class="wn-card wn-card-hover rounded-3xl p-5 flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Ruangan Aktif</p>
                    <p class="mt-2 text-3xl font-extrabold text-[#1E293B]">
                        <span data-count-up="{{ $metrics['available_rooms'] }}">{{ $metrics['available_rooms'] }}</span>
                        <span class="text-base font-semibold text-slate-400">/ {{ $metrics['total_rooms'] }}</span>
                    </p>
                    <p class="mt-1 text-xs font-semibold text-[#22C55E]">Siap dipesan</p>
                </div>
                <span class="w-10 h-10 rounded-2xl bg-[#ECFDF3] text-[#22C55E] flex items-center justify-center shrink-0">
                    <i data-lucide="building-2" class="w-5 h-5"></i>
                </span>
            </div>

            <div class="wn-card wn-card-hover rounded-3xl p-5 flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Menunggu Persetujuan</p>
                    <p data-count-up="{{ $metrics['pending_bookings'] }}" class="mt-2 text-3xl font-extrabold text-[#FF7A45]">{{ $metrics['pending_bookings'] }}</p>
                    <p class="mt-1 text-xs font-semibold text-slate-400">Perlu ditinjau</p>
                </div>
                <span class="w-10 h-10 rounded-2xl bg-[#FFF1EC] text-[#FF7A45] flex items-center justify-center shrink-0">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </span>
            </div>

            <div class="wn-card wn-card-hover rounded-3xl p-5 flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Booking Hari Ini</p>
                    <p data-count-up="{{ $metrics['today_bookings'] }}" class="mt-2 text-3xl font-extrabold text-[#0284C7]">{{ $metrics['today_bookings'] }}</p>
                    <p class="mt-1 text-xs font-semibold text-slate-400">{{ now()->translatedFormat('d M Y') }} (WIB)</p>
                </div>
                <span class="w-10 h-10 rounded-2xl bg-[#E0F2FE] text-[#0284C7] flex items-center justify-center shrink-0">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                </span>
            </div>

            <div class="wn-card wn-card-hover rounded-3xl p-5 flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pendapatan Terkonfirmasi</p>
                    <p data-count-up="{{ $metrics['confirmed_revenue'] }}" data-count-prefix="Rp " class="mt-2 text-xl xl:text-2xl font-extrabold text-[#1E293B] truncate">
                        Rp {{ number_format($metrics['confirmed_revenue'], 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs font-semibold text-slate-400">Disetujui &amp; selesai</p>
                </div>
                <span class="w-10 h-10 rounded-2xl bg-[#E0F2FE] text-[#0284C7] flex items-center justify-center shrink-0">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left: Pending Queue + Today's Chronological Schedule --}}
            <div class="lg:col-span-7 space-y-6">
                {{-- Pending Approval Queue --}}
                <div class="wn-card rounded-3xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-lg font-extrabold text-[#1E293B]">Antrean Persetujuan</h2>
                            <p class="text-xs text-slate-400">Tinjau pengajuan booking terbaru</p>
                        </div>
                        <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="text-xs font-bold text-[#0284C7] hover:underline">Lihat semua</a>
                    </div>

                    @forelse ($pendingQueue as $booking)
                        <div class="py-4 border-t border-[#F1F5F9] first:border-t-0 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-xs font-bold text-[#0284C7]">{{ $booking->booking_code }}</span>
                                    <span class="text-xs text-slate-400">&middot;</span>
                                    <span class="text-xs font-bold text-slate-700">{{ $booking->room->name }}</span>
                                </div>
                                <p class="mt-1 text-sm font-semibold text-slate-800">{{ $booking->user->name }} — {{ $booking->purpose }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ $booking->booking_date->translatedFormat('d M Y') }} &middot; {{ $booking->time_range }} WIB &middot; <span class="font-bold text-[#F2662F]">{{ $booking->formatted_total_price }}</span>
                                </p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-[#22C55E] hover:bg-emerald-600 text-white text-xs font-bold transition-colors cursor-pointer">
                                        Setujui
                                    </button>
                                </form>
                                <button
                                    type="button"
                                    data-reject-trigger
                                    data-reject-action="{{ route('admin.bookings.status', $booking) }}"
                                    data-reject-label="{{ $booking->booking_code }} ({{ $booking->room->name }} — {{ $booking->user->name }})"
                                    class="px-3.5 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition-colors cursor-pointer"
                                >
                                    Tolak
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] p-6 text-center text-sm text-slate-500">
                            Semua beres! Tidak ada permintaan booking yang menunggu persetujuan.
                        </div>
                    @endforelse
                </div>

                {{-- Today's Chronological Room Agenda --}}
                <div data-reveal-card class="wn-card rounded-3xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-lg font-extrabold text-[#1E293B]">Agenda Pemakaian Hari Ini</h2>
                            <p class="text-xs text-slate-400">Urut berdasarkan jam sesi ({{ now()->translatedFormat('d M Y') }})</p>
                        </div>
                        <a href="{{ route('admin.bookings.index', ['date' => now()->toDateString()]) }}" class="text-xs font-bold text-[#0284C7] hover:underline">Buka jadwal</a>
                    </div>

                    @forelse ($todaySchedule as $agenda)
                        <div class="py-3 border-t border-[#F1F5F9] first:border-t-0 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <span class="shrink-0 rounded-xl bg-[#E0F2FE] border border-[#BAE6FD] px-3 py-1.5 font-mono text-xs font-extrabold text-[#0284C7]">
                                    {{ $agenda->time_range }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-[#1E293B] truncate">{{ $agenda->room->name }}</p>
                                    <p class="text-xs text-slate-500 truncate">{{ $agenda->user->name }} &middot; {{ $agenda->purpose }}</p>
                                </div>
                            </div>
                            <span class="shrink-0 text-[11px] font-bold px-2.5 py-1 rounded-full border {{ $agenda->status->badgeClasses() }}">
                                {{ $agenda->status->label() }}
                            </span>
                        </div>
                    @empty
                        <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] p-5 text-center text-xs font-medium text-slate-500">
                            Belum ada jadwal pemakaian ruangan hari ini.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Right: Recent Activity --}}
            <div class="lg:col-span-5 wn-card rounded-3xl p-6">
                <h2 class="text-lg font-extrabold text-[#1E293B]">Aktivitas Terbaru</h2>
                <p class="text-xs text-slate-400 mb-4">Riwayat pemesanan terakhir di semua ruangan</p>

                <div class="space-y-3">
                    @foreach ($recentBookings as $item)
                        <div class="rounded-2xl bg-[#F8FAFC] hover:bg-white border border-[#E2E8F0] hover:border-[#7DD3FC] p-3.5 flex items-center justify-between gap-3 transition-colors duration-200">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-slate-800 truncate">{{ $item->room->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $item->user->name }} &middot; {{ $item->booking_date->translatedFormat('d M') }} ({{ $item->time_range }})</p>
                            </div>
                            <span class="shrink-0 text-[11px] font-bold px-2.5 py-1 rounded-full border {{ $item->status->badgeClasses() }}">
                                {{ $item->status->label() }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
