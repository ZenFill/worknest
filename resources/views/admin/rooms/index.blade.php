@extends('layouts.app')

@section('title', 'Kelola Ruangan — WorkNest Admin')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1E293B]">Kelola Ruangan</h1>
                <p class="mt-1 text-sm text-slate-500">Tambah, ubah foto, atur tarif, atau pulihkan ruangan yang diarsipkan.</p>
            </div>
            <a href="{{ route('admin.rooms.create') }}" class="wn-btn-primary text-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Tambah Ruangan
            </a>
        </div>

        {{-- Active vs Archived Switcher --}}
        <div class="flex items-center gap-2 mb-5">
            <a
                href="{{ route('admin.rooms.index') }}"
                class="px-4 py-2 rounded-full text-xs font-bold border transition-colors {{ ! $showArchived ? 'bg-[#0284C7] text-white border-[#0284C7] shadow-sm' : 'bg-white text-slate-600 border-[#E2E8F0] hover:border-[#0284C7]' }}"
            >
                Ruangan Aktif
            </a>
            <a
                href="{{ route('admin.rooms.index', ['archived' => 1]) }}"
                class="px-4 py-2 rounded-full text-xs font-bold border transition-colors inline-flex items-center gap-1.5 {{ $showArchived ? 'bg-[#0284C7] text-white border-[#0284C7] shadow-sm' : 'bg-white text-slate-600 border-[#E2E8F0] hover:border-[#0284C7]' }}"
            >
                Diarsipkan
                @if ($archivedCount > 0)
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $showArchived ? 'bg-white/20 text-white' : 'bg-[#FFF1EC] text-[#E05D38]' }}">{{ $archivedCount }}</span>
                @endif
            </a>
        </div>

        {{-- Search & Filter --}}
        <form method="GET" action="{{ route('admin.rooms.index') }}" class="wn-card rounded-3xl p-4 mb-6 grid grid-cols-1 md:grid-cols-12 gap-3">
            @if ($showArchived)
                <input type="hidden" name="archived" value="1">
            @endif
            <div class="md:col-span-6">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama ruangan atau lantai..." class="wn-input">
            </div>
            <div class="md:col-span-4">
                <select name="type" class="wn-input">
                    <option value="">Semua Kategori</option>
                    @foreach ($roomTypes as $type)
                        <option value="{{ $type->value }}" @selected($selectedType === $type->value)>{{ $type->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="wn-btn-primary w-full text-sm cursor-pointer">Filter</button>
                @if ($search !== '' || $selectedType !== '')
                    <a href="{{ route('admin.rooms.index', $showArchived ? ['archived' => 1] : []) }}" class="px-3 py-2.5 rounded-xl border border-[#E2E8F0] text-xs font-semibold text-slate-500 hover:bg-[#F8FAFC] shrink-0">Reset</a>
                @endif
            </div>
        </form>

        {{-- Spaces Table --}}
        <div class="wn-card rounded-3xl overflow-hidden">
            <div class="overflow-x-auto" data-lenis-prevent>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-3.5 px-5">Ruangan</th>
                            <th class="py-3.5 px-4">Kategori</th>
                            <th class="py-3.5 px-4">Kapasitas</th>
                            <th class="py-3.5 px-4">Tarif / Jam</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9] text-sm">
                        @forelse ($rooms as $room)
                            <tr class="hover:bg-[#F8FAFC]/70 transition-colors">
                                <td class="py-4 px-5">
                                    <div class="flex items-center gap-3.5">
                                        <img src="{{ $room->photo_url }}" alt="{{ $room->name }}" class="w-16 h-11 rounded-xl object-cover border border-[#E2E8F0] shrink-0">
                                        <div>
                                            <p class="font-bold text-[#1E293B]">{{ $room->name }}</p>
                                            <p class="text-xs text-slate-400">{{ $room->floor_location }} &middot; {{ $room->bookings_count }} booking</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold border {{ $room->type->badgeClasses() }}">
                                        {{ $room->type->label() }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 font-semibold text-slate-700">{{ $room->capacity }} orang</td>
                                <td class="py-4 px-4 font-bold text-[#1E293B]">{{ $room->formatted_price }}</td>
                                <td class="py-4 px-4">
                                    @if ($showArchived)
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold border bg-slate-100 text-slate-500 border-slate-200">
                                            Diarsipkan
                                        </span>
                                    @else
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold border {{ $room->status->badgeClasses() }}">
                                            {{ $room->status->label() }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-5">
                                    <div class="flex items-center justify-end gap-2">
                                        @if ($showArchived)
                                            <form method="POST" action="{{ route('admin.rooms.restore', $room->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-[#22C55E] hover:bg-emerald-600 text-white text-xs font-bold transition-colors cursor-pointer">
                                                    Pulihkan
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('spaces.show', $room) }}" class="px-3 py-1.5 rounded-xl border border-[#E2E8F0] text-xs font-bold text-slate-600 hover:bg-white">
                                                Lihat
                                            </a>
                                            <a href="{{ route('admin.rooms.edit', $room) }}" class="px-3 py-1.5 rounded-xl bg-[#E0F2FE] hover:bg-[#0284C7] text-[#0284C7] hover:text-white text-xs font-bold transition-colors">
                                                Ubah
                                            </a>
                                            <form
                                                method="POST"
                                                action="{{ route('admin.rooms.destroy', $room) }}"
                                                data-confirm-title="Hapus Ruangan?"
                                                data-confirm-message="Hapus {{ $room->name }} dari daftar aktif? Ruangan yang memiliki riwayat booking akan diarsipkan secara aman."
                                                data-confirm-label="Hapus Ruangan"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition-colors cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-500">
                                    {{ $showArchived ? 'Tidak ada ruangan yang diarsipkan.' : 'Belum ada ruangan. Klik Tambah Ruangan untuk memulai.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $rooms->links() }}
        </div>
    </div>
@endsection
