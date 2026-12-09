@extends('layouts.app')

@section('title', 'Ubah Jadwal '.$booking->booking_code.' — WorkNest')

@section('content')
    @php
        $startOptions = \App\Models\Booking::operatingTimeOptions(false);
        $endOptions = \App\Models\Booking::operatingTimeOptions(true);
        $selectedStart = old('start_time', substr((string) $booking->start_time, 0, 5));
        $selectedEnd = old('end_time', substr((string) $booking->end_time, 0, 5));
        $initialSlots = $bookedSlots->map(fn ($slot) => [
            'start_time' => substr((string) $slot->start_time, 0, 5),
            'end_time' => substr((string) $slot->end_time, 0, 5),
            'time_range' => $slot->time_range,
            'status' => $slot->status->label(),
            'status_value' => $slot->status->value,
        ])->values();
    @endphp

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        <div class="mb-6 flex items-center gap-2 text-xs font-semibold text-slate-400">
            <a href="{{ route('bookings.index') }}" class="hover:text-[#0284C7]">Booking Saya</a>
            <span>/</span>
            <span class="text-slate-600">Ubah {{ $booking->booking_code }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-7 wn-card rounded-3xl p-6 sm:p-7">
                <h1 class="text-xl font-extrabold text-[#1E293B]">Ubah Jadwal Pemesanan</h1>
                <p class="mt-1 text-xs text-slate-500">{{ $booking->room->name }} &middot; {{ $booking->room->formatted_price }} / jam</p>

                <form
                    method="POST"
                    action="{{ route('bookings.update', $booking) }}"
                    data-booking-form
                    data-price-per-hour="{{ $booking->room->price_per_hour }}"
                    data-availability-url="{{ route('spaces.availability', $booking->room) }}"
                    data-ignore-booking-id="{{ $booking->id }}"
                    data-initial-date="{{ $booking->booking_date->toDateString() }}"
                    data-initial-slots='@json($initialSlots)'
                    class="mt-6 space-y-4"
                >
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="booking_date" class="block text-xs font-bold text-slate-600 mb-1.5">Tanggal Pemesanan</label>
                        <input
                            id="booking_date"
                            type="date"
                            name="booking_date"
                            min="{{ now()->toDateString() }}"
                            value="{{ old('booking_date', $booking->booking_date->toDateString()) }}"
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
                                    <option value="{{ $slot }}" @selected($selectedStart === $slot)>{{ $slot }} WIB</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="end_time" class="block text-xs font-bold text-slate-600 mb-1.5">Jam Selesai</label>
                            <select id="end_time" name="end_time" required class="wn-input">
                                @foreach ($endOptions as $slot)
                                    <option value="{{ $slot }}" @selected($selectedEnd === $slot)>{{ $slot }} WIB</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div data-overlap-status class="rounded-xl px-3.5 py-2.5 text-xs font-bold border bg-[#ECFDF3] border-[#BBF7D0] text-[#15803D]">
                        Slot waktu tersedia untuk dipesan.
                    </div>

                    @if ($errors->has('start_time') || $errors->has('end_time'))
                        <div class="rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-xs font-semibold text-rose-600">
                            {{ $errors->first('start_time') ?: $errors->first('end_time') }}
                        </div>
                    @endif

                    <div>
                        <label for="purpose" class="block text-xs font-bold text-slate-600 mb-1.5">Keperluan Sesi</label>
                        <input
                            id="purpose"
                            type="text"
                            name="purpose"
                            value="{{ old('purpose', $booking->purpose) }}"
                            required
                            class="wn-input"
                        >
                        @error('purpose')
                            <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] p-4 flex items-center justify-between text-sm">
                        <div>
                            <span class="text-xs font-semibold text-slate-400 block">Estimasi Baru</span>
                            <span data-est-duration class="font-bold text-slate-700">{{ $booking->durationHours() }} jam</span>
                        </div>
                        <span data-est-total class="text-lg font-extrabold text-[#F2662F]">{{ $booking->formatted_total_price }}</span>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('bookings.index') }}" class="px-4 py-2.5 rounded-xl border border-[#E2E8F0] text-sm font-semibold text-slate-600 hover:bg-[#F8FAFC]">
                            Batal
                        </a>
                        <button type="submit" data-booking-submit class="wn-btn-primary text-sm cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-5 wn-card rounded-3xl p-6 space-y-4">
                <div>
                    <h2 class="text-sm font-bold text-slate-800">Pilih Cepat Slot Jam</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Tanggal: <span data-busy-date-label class="font-semibold text-[#0284C7]">{{ $booking->booking_date->toDateString() }}</span></p>
                </div>

                <div data-slot-grid class="grid grid-cols-3 gap-2">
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
                            class="rounded-xl border border-[#CBD5E1] bg-white hover:border-[#0284C7] px-2 py-1.5 text-xs font-bold text-slate-700 transition-all duration-200 cursor-pointer text-center"
                        >
                            {{ $slotStart }}
                        </button>
                    @endfor
                </div>

                <div class="pt-3 border-t border-[#F1F5F9]">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Slot Terisi Lainnya</p>
                    <div data-busy-slots class="space-y-2">
                        @forelse ($bookedSlots as $slot)
                            <div class="flex items-center justify-between rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-sm">
                                <span class="font-semibold text-slate-700">{{ $slot->time_range }} WIB</span>
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full border {{ $slot->status->badgeClasses() }}">{{ $slot->status->label() }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-emerald-700 bg-[#ECFDF3] border border-[#BBF7D0] rounded-xl px-3.5 py-2.5">
                                Tidak ada jadwal bentrok lain pada tanggal ini!
                            </p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
