<div class="space-y-5">

    <div>
        <label class="block font-medium text-sm text-gray-700 mb-1">
            Mahasiswa
        </label>
        <select name="mahasiswa_id" class="w-full border-gray-300 rounded-md shadow-sm" required>
            <option value="">-- Pilih Mahasiswa --</option>
            @foreach($mahasiswas as $mahasiswa)
                <option value="{{ $mahasiswa->id }}"
                    @selected(old('mahasiswa_id', $absensi->mahasiswa_id ?? '') == $mahasiswa->id)>
                    {{ $mahasiswa->nim }} - {{ $mahasiswa->nama }}
                </option>
            @endforeach
        </select>
        @error('mahasiswa_id')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium text-sm text-gray-700 mb-1">
            Mata Kuliah
        </label>
        <select name="mata_kuliah_id" class="w-full border-gray-300 rounded-md shadow-sm" required>
            <option value="">-- Pilih Mata Kuliah --</option>
            @foreach($mataKuliahs as $mataKuliah)
                <option value="{{ $mataKuliah->id }}"
                    @selected(old('mata_kuliah_id', $absensi->mata_kuliah_id ?? '') == $mataKuliah->id)>
                    {{ $mataKuliah->kode }} - {{ $mataKuliah->nama }}
                </option>
            @endforeach
        </select>
        @error('mata_kuliah_id')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium text-sm text-gray-700 mb-1">
            Tanggal
        </label>
        <input type="date" name="tanggal"
               value="{{ old('tanggal', isset($absensi) ? $absensi->tanggal->format('Y-m-d') : date('Y-m-d')) }}"
               class="w-full border-gray-300 rounded-md shadow-sm" required>
        @error('tanggal')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium text-sm text-gray-700 mb-1">
            Status Kehadiran
        </label>
        <select name="status" class="w-full border-gray-300 rounded-md shadow-sm" required>
            <option value="">-- Pilih Status --</option>
            @foreach(['Hadir', 'Izin', 'Sakit', 'Alpa'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $absensi->status ?? '') == $status)>
                    {{ $status }}
                </option>
            @endforeach
        </select>
        @error('status')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium text-sm text-gray-700 mb-1">
            Keterangan
        </label>
        <input type="text" name="keterangan"
               value="{{ old('keterangan', $absensi->keterangan ?? '') }}"
               placeholder="Keterangan (opsional)"
               class="w-full border-gray-300 rounded-md shadow-sm">
        @error('keterangan')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-3">
        <button type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
            Simpan
        </button>

        <a href="{{ route('absensi.index') }}"
           class="bg-gray-200 text-gray-700 px-5 py-2 rounded hover:bg-gray-300">
            Batal
        </a>
    </div>

</div>