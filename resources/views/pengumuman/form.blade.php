<div class="space-y-5">
    <div>
        <label class="block font-medium text-sm text-gray-700 mb-1">Judul Pengumuman</label>
        <input type="text" name="judul"
               value="{{ old('judul', $pengumuman->judul ?? '') }}"
               class="w-full border-gray-300 rounded-md shadow-sm" required>
        @error('judul')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium text-sm text-gray-700 mb-1">Kategori</label>
        <select name="kategori" class="w-full border-gray-300 rounded-md shadow-sm" required>
            @foreach(['Akademik', 'Ujian', 'Libur', 'Informasi'] as $kategori)
                <option value="{{ $kategori }}"
                    @selected(old('kategori', $pengumuman->kategori ?? 'Akademik') == $kategori)>
                    {{ $kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium text-sm text-gray-700 mb-1">Tanggal</label>
        <input type="date" name="tanggal"
               value="{{ old('tanggal', isset($pengumuman) ? $pengumuman->tanggal->format('Y-m-d') : date('Y-m-d')) }}"
               class="w-full border-gray-300 rounded-md shadow-sm" required>
        @error('tanggal')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium text-sm text-gray-700 mb-1">Isi Pengumuman</label>
        <textarea name="isi" rows="6"
                  class="w-full border-gray-300 rounded-md shadow-sm"
                  required>{{ old('isi', $pengumuman->isi ?? '') }}</textarea>
        @error('isi')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex gap-3">
        <button type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
            Simpan
        </button>
        <a href="{{ route('pengumuman.index') }}"
           class="bg-gray-200 text-gray-700 px-5 py-2 rounded">
            Batal
        </a>
    </div>
</div>