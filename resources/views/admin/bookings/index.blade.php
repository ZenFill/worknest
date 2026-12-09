@extends('layouts.app')

@section('title', 'Permintaan Booking — WorkNest Admin')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1E293B]">Permintaan Booking</h1>
                <p class="mt-1 text-sm text-slate-500">Setujui, tolak dengan alasan jelas, tandai selesai, atau kelola data reservasi.</p>
            </div>
        </div>

        {{-- 1-Click Status Filter Tabs --}}
        <div class="flex flex-wrap items-center gap-2 mb-5">
            <a
                href="{{ route('admin.bookings.index', array_filter(['search' => $search, 'date' => $selectedDate])) }}"
                class="px-4 py-1.5 rounded-full text-xs font-bold border transition-colors {{ $selectedStatus === '' ? 'bg-[#0284C7] text-white border-[#0284C7] shadow-sm' : 'bg-white text-slate-600 border-[#E2E8F0] hover:border-[#0284C7]' }}"
            >
                Semua ({{ $statusCounts['all'] }})
            </a>
            @foreach ($statuses as $status)
                @php $count = $statusCounts[$status->value] ?? 0; @endphp
                <a
                    href="{{ route('admin.bookings.index', array_filter(['status' => $status->value, 'search' => $search, 'date' => $selectedDate])) }}"
                    class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold border transition-colors {{ $selectedStatus === $status->value ? 'bg-[#0284C7] text-white border-[#0284C7] shadow-sm' : 'bg-white text-slate-600 border-[#E2E8F0] hover:border-[#0284C7]' }}"
                >
                    <span>{{ $status->label() }}</span>
                    @if ($count > 0)
                        <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $selectedStatus === $status->value ? 'bg-white/25 text-white' : ($status->value === 'pending' ? 'bg-[#FFF1EC] text-[#E05D38]' : 'bg-[#E0F2FE] text-[#0284C7]') }}">
                            {{ $count }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>

        {{-- Search & Date Filter Bar --}}
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="wn-card rounded-3xl p-4 mb-6 grid grid-cols-1 md:grid-cols-12 gap-3">
            @if ($selectedStatus !== '')
                <input type="hidden" name="status" value="{{ $selectedStatus }}">
            @endif
            <div class="md:col-span-6 relative">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode, nama member, ruangan, atau keperluan..." class="wn-input !pl-10">
            </div>
            <div class="md:col-span-4">
                <input type="date" name="date" value="{{ $selectedDate }}" class="wn-input">
            </div>
            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="wn-btn-primary w-full text-sm cursor-pointer">Filter</button>
                @if ($search !== '' || $selectedStatus !== '' || $selectedDate !== '')
                    <a href="{{ route('admin.bookings.index') }}" class="px-3 py-2.5 rounded-xl border border-[#E2E8F0] text-xs font-semibold text-slate-500 hover:bg-[#F8FAFC] shrink-0">Reset</a>
                @endif
            </div>
        </form>

        {{-- Bookings List --}}
        <div class="space-y-4">
            @forelse ($bookings as $booking)
                <div data-reveal-card class="wn-card wn-card-hover rounded-3xl p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                    <div class="flex items-start gap-4 min-w-0">
                        <img src="{{ $booking->room->photo_url }}" alt="{{ $booking->room->name }}" class="hidden sm:block w-24 h-16 rounded-2xl object-cover border border-[#E2E8F0] shrink-0">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-bold text-[#0284C7] bg-[#E0F2FE] px-2.5 py-0.5 rounded-lg">{{ $booking->booking_code }}</span>
                                <span class="text-xs font-bold px-3 py-0.5 rounded-full border {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span>
                                <span class="text-xs font-extrabold text-[#F2662F]">{{ $booking->formatted_total_price }}</span>
                            </div>

                            <h2 class="mt-1.5 text-base font-bold text-[#1E293B]">
                                {{ $booking->room->name }} <span class="text-slate-400 font-medium">oleh {{ $booking->user->name }}</span>
                            </h2>

                            <p class="mt-0.5 text-xs font-semibold text-slate-500">
                                {{ $booking->booking_date->translatedFormat('d M Y') }} &middot; {{ $booking->time_range }} WIB ({{ $booking->durationHours() }} jam) &middot; {{ $booking->purpose }}
                            </p>

                            @if ($booking->admin_note)
                                <p class="mt-1.5 text-xs text-slate-500"><strong class="text-[#0284C7]">Catatan:</strong> {{ $booking->admin_note }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col sm:items-end gap-2 shrink-0 pt-3 lg:pt-0 border-t lg:border-t-0 border-[#F1F5F9]">
                        @if ($booking->status->value === 'pending')
                            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="flex items-center gap-2 w-full sm:w-auto">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="approved">
                                <input type="text" name="admin_note" placeholder="Catatan opsional..." class="wn-input !py-1.5 !px-3 !text-xs sm:!w-44">
                                <button type="submit" class="shrink-0 px-3.5 py-2 rounded-xl bg-[#22C55E] hover:bg-emerald-600 text-white text-xs font-bold transition-colors cursor-pointer">
                                    Setujui
                                </button>
                            </form>
                        @endif

                        <div class="flex flex-wrap items-center gap-2">
                            @if ($booking->status->value === 'pending')
                                <button
                                    type="button"
                                    data-reject-trigger
                                    data-reject-action="{{ route('admin.bookings.status', $booking) }}"
                                    data-reject-label="{{ $booking->booking_code }} ({{ $booking->room->name }} — {{ $booking->user->name }})"
                                    class="px-3.5 py-1.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition-colors cursor-pointer"
                                >
                                    Tolak + Catatan
                                </button>
                            @elseif ($booking->status->value === 'approved')
                                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-[#0284C7] hover:bg-[#0369A1] text-white text-xs font-bold transition-colors cursor-pointer">
                                        Tandai Selesai
                                    </button>
                                </form>
                                <form
                                    method="POST"
                                    action="{{ route('admin.bookings.status', $booking) }}"
                                    data-confirm-title="Batalkan Booking Disetujui?"
                                    data-confirm-message="Membatalkan {{ $booking->booking_code }} ({{ $booking->room->name }}) akan membuka kembali slot jam ini untuk pemesan lain."
                                    data-confirm-label="Ya, Batalkan"
                                >
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl border border-amber-200 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-bold transition-colors cursor-pointer">
                                        Batalkan
                                    </button>
                                </form>
                            @endif

                            <form
                                method="POST"
                                action="{{ route('admin.bookings.destroy', $booking) }}"
                                data-confirm-title="Hapus Data Booking?"
                                data-confirm-message="Hapus permanen data pemesanan {{ $booking->booking_code }} dari database?"
                                data-confirm-label="Hapus"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 text-slate-400 text-xs font-bold transition-colors cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="wn-card rounded-3xl p-12 text-center text-sm text-slate-500">
                    Tidak ada data pemesanan yang cocok dengan filter saat ini.
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $bookings->links() }}
        </div>
    </div>
@endsection
