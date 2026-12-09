@php
    $isEdit = isset($room);
    $selectedFacilities = old('facilities', $isEdit ? ($room->facilities ?? []) : ['High-Speed Wi-Fi', 'Air Conditioning', 'Power Outlets']);
    $initialPrice = (int) old('price_per_hour', $room->price_per_hour ?? 150000);
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-7 space-y-5">
        <div>
            <label for="name" class="block text-xs font-bold text-slate-600 mb-1.5">Nama Ruangan</label>
            <input id="name" type="text" name="name" value="{{ old('name', $room->name ?? '') }}" required class="wn-input" placeholder="Contoh: Skyline Boardroom">
            @error('name')
                <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="type" class="block text-xs font-bold text-slate-600 mb-1.5">Kategori Ruangan</label>
                <select id="type" name="type" required class="wn-input">
                    @foreach ($roomTypes as $type)
                        <option value="{{ $type->value }}" @selected(old('type', $isEdit ? $room->type->value : '') === $type->value)>
                            {{ $type->label() }}
                        </option>
                    @endforeach
                </select>
                @error('type')
                    <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="block text-xs font-bold text-slate-600 mb-1.5">Status Ketersediaan</label>
                <select id="status" name="status" required class="wn-input">
                    @foreach ($roomStatuses as $status)
                        <option value="{{ $status->value }}" @selected(old('status', $isEdit ? $room->status->value : 'available') === $status->value)>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="capacity" class="block text-xs font-bold text-slate-600 mb-1.5">Kapasitas (Orang)</label>
                <input id="capacity" type="number" name="capacity" min="1" max="200" value="{{ old('capacity', $room->capacity ?? 6) }}" required class="wn-input">
                @error('capacity')
                    <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="price_per_hour" class="block text-xs font-bold text-slate-600 mb-1.5">Tarif / Jam (Rp)</label>
                <input
                    id="price_per_hour"
                    type="number"
                    name="price_per_hour"
                    min="10000"
                    step="5000"
                    value="{{ $initialPrice }}"
                    data-rupiah-input
                    required
                    class="wn-input"
                >
                <p data-rupiah-preview class="mt-1 text-[11px] font-bold text-[#0284C7]">
                    Pratinjau: Rp {{ number_format($initialPrice, 0, ',', '.') }} / jam
                </p>
                @error('price_per_hour')
                    <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="floor_location" class="block text-xs font-bold text-slate-600 mb-1.5">Lokasi / Lantai</label>
                <input id="floor_location" type="text" name="floor_location" value="{{ old('floor_location', $room->floor_location ?? '') }}" required class="wn-input" placeholder="Lantai 2, Sayap Timur">
                @error('floor_location')
                    <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="description" class="block text-xs font-bold text-slate-600 mb-1.5">Deskripsi Ruangan</label>
            <textarea id="description" name="description" rows="4" required class="wn-input" placeholder="Jelaskan suasana ruangan, pencahayaan, dan kegunaan idealnya...">{{ old('description', $room->description ?? '') }}</textarea>
            @error('description')
                <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <span class="block text-xs font-bold text-slate-600 mb-2">Fasilitas Tersedia</span>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                @foreach ($facilitiesList as $facility)
                    <label class="flex items-center gap-2 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-xs font-semibold text-slate-700 cursor-pointer hover:border-[#0284C7] transition-colors">
                        <input
                            type="checkbox"
                            name="facilities[]"
                            value="{{ $facility }}"
                            @checked(in_array($facility, $selectedFacilities, true))
                            class="rounded border-[#CBD5E1] text-[#0284C7] focus:ring-[#0284C7]"
                        >
                        <span class="truncate">{{ $facility }}</span>
                    </label>
                @endforeach
            </div>
            @error('facilities')
                <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Friendly Click & Drag-and-Drop Photo Dropzone --}}
    <div class="lg:col-span-5">
        <div class="rounded-3xl bg-[#F8FAFC] border border-[#E2E8F0] p-5">
            <label for="photo" class="block text-xs font-bold text-slate-600 mb-2.5">
                Foto Ruangan {{ $isEdit ? '(Opsional untuk mengganti)' : '(Wajib)' }}
            </label>

            <div class="aspect-[16/10] rounded-2xl overflow-hidden bg-white border border-[#E2E8F0] mb-4 flex items-center justify-center">
                <img
                    data-photo-preview
                    src="{{ $isEdit ? $room->photo_url : asset('images/room-placeholder.svg') }}"
                    alt="Pratinjau foto ruangan"
                    class="w-full h-full object-cover"
                >
            </div>

            <label
                for="photo"
                data-dropzone
                class="flex flex-col items-center justify-center gap-1.5 rounded-2xl border-2 border-dashed border-[#7DD3FC] bg-white hover:border-[#0284C7] hover:bg-[#E0F2FE]/40 px-4 py-5 text-center transition-all duration-200 cursor-pointer"
            >
                <span class="w-9 h-9 rounded-xl bg-[#E0F2FE] text-[#0284C7] flex items-center justify-center">
                    <i data-lucide="upload-cloud" class="w-4 h-4"></i>
                </span>
                <span class="text-xs font-bold text-[#1E293B]">Klik atau seret foto ke sini</span>
                <span data-photo-filename class="text-[11px] text-slate-400">JPG, PNG, atau WEBP maks. 2MB (landscape 16:10)</span>
            </label>

            <input
                id="photo"
                type="file"
                name="photo"
                accept="image/jpeg,image/png,image/webp"
                data-photo-input
                @required(! $isEdit)
                class="sr-only"
            >

            @error('photo')
                <p class="mt-2 text-xs font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-6 flex items-center justify-end gap-3">
            <a href="{{ route('admin.rooms.index') }}" class="px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-white text-sm font-semibold text-slate-600 hover:bg-[#F8FAFC]">
                Batal
            </a>
            <button type="submit" class="wn-btn-primary text-sm cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Ruangan' }}
            </button>
        </div>
    </div>
</div>
