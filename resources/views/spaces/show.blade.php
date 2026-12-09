@extends('layouts.app')

@section('title', $room->name.' — WorkNest')

@section('content')
    @php
        $startOptions = \App\Models\Booking::operatingTimeOptions(false);
        $endOptions = \App\Models\Booking::operatingTimeOptions(true);
        $fallbackStart = '09:00';
        $fallbackEnd = '11:00';
        if ($selectedDate === now()->toDateString()) {
            $nowHour = (int) now()->format('H');
            if ($nowHour >= 21) {
                $fallbackStart = '21:00';
                $fallbackEnd = '22:00';
            } else {
                $nextHour = max(9, $nowHour + 1);
                $fallbackStart = sprintf('%02d:00', $nextHour);
                $fallbackEnd = sprintf('%02d:00', min(22, $nextHour + 2));
            }
        }
        $defaultStart = old('start_time', $fallbackStart);
        $defaultEnd = old('end_time', $fallbackEnd);
        $initialSlots = $bookedSlots->map(fn ($slot) => [
            'start_time' => substr((string) $slot->start_time, 0, 5),
            'end_time' => substr((string) $slot->end_time, 0, 5),
            'time_range' => $slot->time_range,
            'status' => $slot->status->label(),
            'status_value' => $slot->status->value,
        ])->values();
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        {{-- Breadcrumb & Smooth Clip-Wipe Return --}}
        <div class="mb-6 flex items-center justify-between gap-4">
            <a
                href="{{ route('spaces.index', ['date' => $selectedDate]) }}"
                data-wipe-link="out"
                class="inline-flex items-center gap-2 rounded-xl bg-white border border-[#E2E8F0] hover:border-[#0284C7] px-3.5 py-2 text-xs font-bold text-slate-600 hover:text-[#0284C7] shadow-2xs transition-colors"
            >
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                Kembali ke Katalog Ruangan
            </a>
            <div class="hidden sm:flex items-center gap-2 text-xs font-semibold text-slate-400">
                <a href="{{ route('spaces.index') }}" data-wipe-link="out" class="hover:text-[#0284C7] transition-colors">Jelajahi Ruang</a>
                <span>/</span>
                <span class="text-slate-600">{{ $room->name }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Left Column: Photo, Story, Facilities, Interactive Hourly Slot Grid --}}
            <div class="lg:col-span-7 space-y-6">
                <div class="wn-card rounded-3xl overflow-hidden">
                    <div class="relative aspect-[16/10] bg-[#E0F2FE]">
                        <img
                            src="{{ $room->photo_url }}"
                            alt="{{ $room->name }}"
                            class="w-full h-full object-cover"
                        >
                        <div class="absolute top-4 left-4 flex items-center gap-2">
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border backdrop-blur-xs {{ $room->type->badgeClasses() }}">
                                {{ $room->type->label() }}
                            </span>
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border backdrop-blur-xs {{ $room->status->badgeClasses() }}">
                                {{ $room->status->label() }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1E293B]">{{ $room->name }}</h1>
                                <p class="mt-1 text-sm font-medium text-slate-400">{{ $room->floor_location }} &middot; Eksklusif per slot waktu</p>
                            </div>
                            <div class="text-left sm:text-right">
                                <span class="text-2xl font-extrabold text-[#F2662F]">{{ $room->formatted_price }}</span>
                                <span class="block text-xs font-semibold text-slate-400">per jam</span>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] p-3.5">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Kapasitas</p>
                                <p class="mt-1 text-base font-bold text-slate-800">{{ $room->capacity }} Orang</p>
                            </div>
                            <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] p-3.5">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Jam Buka</p>
                                <p class="mt-1 text-base font-bold text-slate-800">07:00 – 22:00</p>
                            </div>
                            <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] p-3.5 col-span-2 sm:col-span-1">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Mode Ruang</p>
                                <p class="mt-1 text-base font-bold text-slate-800">Slot Eksklusif</p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400">Tentang Ruangan Ini</h2>
                            <p class="mt-2 text-sm sm:text-base text-slate-600 leading-relaxed">{{ $room->description }}</p>
                        </div>

                        <div class="mt-6">
                            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400">Fasilitas Termasuk</h2>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @forelse ($room->facilities ?? [] as $facility)
                                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] px-3.5 py-2 text-xs font-semibold text-slate-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#22C55E]"></span>
                                        {{ $facility }}
                                    </span>
                                @empty
                                    <span class="text-sm text-slate-400">Fasilitas standar ruang kerja tersedia.</span>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Interactive Visual Hourly Timeline Grid --}}
                <div class="wn-card rounded-3xl p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <div>
                            <h2 class="text-base font-bold text-[#1E293B]">Ketersediaan Jam Harian</h2>
                            <p class="text-xs text-slate-400">
                                Tanggal <span data-busy-date-label class="font-bold text-[#0284C7]">{{ $selectedDate }}</span> &middot;
                                {{ auth()->check() ? 'Klik jam kosong untuk memilih otomatis' : 'Masuk untuk memilih slot dan memesan' }}
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-3 text-[11px] font-semibold text-slate-500">
                            @guest
                                <form method="GET" action="{{ route('spaces.show', $room) }}" class="inline-flex items-center">
                                    <label for="guest_date_picker" class="sr-only">Pilih tanggal cek jadwal</label>
                                    <input
                                        id="guest_date_picker"
                                        type="date"
                                        name="date"
                                        min="{{ now()->toDateString() }}"
                                        value="{{ $selectedDate }}"
                                        onchange="this.form.submit()"
                                        class="rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] px-2.5 py-1 text-xs font-bold text-slate-700 focus:outline-none focus:border-[#0284C7] cursor-pointer"
                                    >
                                </form>
                            @endguest
                            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-sm bg-white border border-[#CBD5E1]"></span> Kosong</span>
                            @auth
                                <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-sm bg-[#0284C7]"></span> Pilihanmu</span>
                            @endauth
                            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-sm bg-rose-100 border border-rose-200"></span> Terisi</span>
                            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-sm bg-slate-200 border border-slate-300"></span> Lewat</span>
                        </div>
                    </div>

                    <div data-slot-grid data-selected-date="{{ $selectedDate }}" data-initial-slots='@json($initialSlots)' class="grid grid-cols-3 sm:grid-cols-5 gap-2">
                        @for ($hour = 7; $hour <= 21; $hour++)
                            @php
                                $slotStart = sprintf('%02d:00', $hour);
                                $slotEnd = sprintf('%02d:00', $hour + 1);
                            @endphp
                            <button
                                type="button"
                                data-slot-cell
                                data-slot-start="{{ $slotStart }}"
                                data-slot-end="{{ $slotEnd }}"
                                class="rounded-xl border border-[#CBD5E1] bg-white hover:border-[#0284C7] px-2.5 py-2 text-xs font-bold text-slate-700 transition-all duration-200 cursor-pointer text-center"
                            >
                                {{ $slotStart }}
                            </button>
                        @endfor
                    </div>

                    <div class="mt-4 pt-4 border-t border-[#F1F5F9]">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Rincian Slot Terisi</p>
                        <div data-busy-slots class="space-y-2">
                            @forelse ($bookedSlots as $slot)
                                <div class="flex items-center justify-between rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-sm">
                                    <span class="font-semibold text-slate-700">{{ $slot->time_range }} WIB</span>
                                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full border {{ $slot->status->badgeClasses() }}">
                                        {{ $slot->status->label() }}
                                    </span>
                                </div>
                            @empty
                                <p class="text-sm text-emerald-700 bg-[#ECFDF3] border border-[#BBF7D0] rounded-xl px-3.5 py-2.5">
                                    Semua slot (07:00 - 22:00 WIB) masih tersedia pada tanggal ini!
                                </p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Sticky Booking Card --}}
            <div class="lg:col-span-5 lg:sticky lg:top-24">
                <div class="wn-card rounded-3xl p-6 sm:p-7">
                    <div class="flex items-center justify-between gap-2 pb-4 border-b border-[#E2E8F0]">
                        <div>
                            <h2 class="text-lg font-extrabold text-[#1E293B]">Pesan Ruangan Ini</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Minimal 1 jam &middot; Format 24-jam WIB</p>
                        </div>
                        <span class="w-10 h-10 rounded-2xl bg-[#FFF1EC] text-[#FF8A65] flex items-center justify-center">
                            <i data-lucide="calendar" class="w-5 h-5"></i>
                        </span>
                    </div>

                    @if ($room->status->value !== 'available')
                        <div class="mt-5 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA] p-4 text-sm text-[#C2410C]">
                            Ruangan ini sedang dalam perawatan dan sementara belum bisa dipesan.
                        </div>
                    @elseif (! auth()->check())
                        <div class="mt-5 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] p-5 text-center">
                            <p class="text-sm font-semibold text-slate-700">Masuk untuk memesan {{ $room->name }}</p>
                            <p class="mt-1 text-xs text-slate-500">Buat akun member gratis untuk mengelola jadwal dan memantau persetujuan.</p>
                            <div class="mt-4 flex items-center justify-center gap-2.5">
                                <a href="{{ route('login') }}" data-iris-link class="wn-btn-primary text-sm">Masuk</a>
                                <a href="{{ route('register') }}" data-iris-link class="px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-white text-sm font-semibold text-slate-700 hover:bg-[#F8FAFC]">Daftar</a>
                            </div>
                        </div>
                    @else
                        <form
                            method="POST"
                            action="{{ route('bookings.store') }}"
                            data-booking-form
                            data-price-per-hour="{{ $room->price_per_hour }}"
                            data-availability-url="{{ route('spaces.availability', $room) }}"
                            data-initial-date="{{ $selectedDate }}"
                            data-initial-slots='@json($initialSlots)'
                            class="mt-5 space-y-4"
                        >
                            @csrf
                            <input type="hidden" name="room_id" value="{{ $room->id }}">

                            <div>
                                <label for="booking_date" class="block text-xs font-bold text-slate-600 mb-1.5">Tanggal Pemesanan</label>
                                <input
                                    id="booking_date"
                                    type="date"
                                    name="booking_date"
                                    min="{{ now()->toDateString() }}"
                                    value="{{ old('booking_date', $selectedDate) }}"
                                    required
                                    class="wn-input"
                                >
                                @error('booking_date')
                                    <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="start_time" class="block text-xs font-bold text-slate-600 mb-1.5">Jam Mulai</label>
                                    <select id="start_time" name="start_time" required class="wn-input">
                                        @foreach ($startOptions as $slot)
                                            <option value="{{ $slot }}" @selected($defaultStart === $slot)>{{ $slot }} WIB</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="end_time" class="block text-xs font-bold text-slate-600 mb-1.5">Jam Selesai</label>
                                    <select id="end_time" name="end_time" required class="wn-input">
                                        @foreach ($endOptions as $slot)
                                            <option value="{{ $slot }}" @selected($defaultEnd === $slot)>{{ $slot }} WIB</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Real-Time Overlap Indicator --}}
                            <div data-overlap-status class="rounded-xl px-3.5 py-2.5 text-xs font-bold border bg-[#ECFDF3] border-[#BBF7D0] text-[#15803D]">
                                Slot waktu tersedia untuk dipesan.
                            </div>

                            @if ($errors->has('start_time') || $errors->has('end_time') || $errors->has('room_id'))
                                <div class="rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-xs font-semibold text-rose-600">
                                    {{ $errors->first('start_time') ?: $errors->first('end_time') ?: $errors->first('room_id') }}
                                </div>
                            @endif

                            <div>
                                <label for="purpose" class="block text-xs font-bold text-slate-600 mb-1.5">Keperluan Sesi</label>
                                <input
                                    id="purpose"
                                    type="text"
                                    name="purpose"
                                    value="{{ old('purpose') }}"
                                    placeholder="Contoh: Presentasi Klien, Rapat Tim, Diskusi Tugas"
                                    required
                                    class="wn-input"
                                >
                                @error('purpose')
                                    <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Live Cost Breakdown --}}
                            <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] p-4 space-y-2 text-sm">
                                <div class="flex items-center justify-between text-slate-500">
                                    <span>Tarif</span>
                                    <span class="font-semibold text-slate-700">{{ $room->formatted_price }} / jam</span>
                                </div>
                                <div class="flex items-center justify-between text-slate-500">
                                    <span>Estimasi Durasi</span>
                                    <span data-est-duration class="font-semibold text-slate-700">2 jam</span>
                                </div>
                                <div class="pt-2 border-t border-[#E2E8F0] flex items-center justify-between">
                                    <span class="font-bold text-slate-800">Estimasi Total</span>
                                    <span data-est-total class="text-lg font-extrabold text-[#F2662F]">Rp {{ number_format($room->price_per_hour * 2, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <button type="submit" data-booking-submit class="wn-btn-primary w-full py-3 text-sm cursor-pointer">
                                Ajukan Pemesanan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- Similar Spaces --}}
        @if ($relatedRooms->isNotEmpty())
            <section class="mt-14">
                <h2 class="text-xl font-extrabold text-[#1E293B] mb-5">Pilihan {{ $room->type->label() }} Lainnya</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($relatedRooms as $related)
                        <a href="{{ route('spaces.show', ['room' => $related, 'date' => $selectedDate]) }}" data-wipe-link="in" data-reveal-card class="wn-card wn-card-hover rounded-3xl overflow-hidden block group">
                            <div class="aspect-[16/10] bg-[#E0F2FE] overflow-hidden">
                                <img src="{{ $related->photo_url }}" alt="{{ $related->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            </div>
                            <div class="p-4 flex items-center justify-between gap-2">
                                <div>
                                    <h3 class="font-bold text-slate-800 group-hover:text-[#0284C7] transition-colors">{{ $related->name }}</h3>
                                    <p class="text-xs text-slate-400">{{ $related->capacity }} orang &middot; {{ $related->floor_location }}</p>
                                </div>
                                <span class="text-sm font-extrabold text-[#F2662F]">{{ $related->formatted_price }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
