
@csrf

<div class="space-y-4">
    <div>
        <label class="block mb-1">Mahasiswa</label>
        <select name="mahasiswa_id" required class="w-full rounded-md border-gray-300">
            <option value="">-- Pilih Mahasiswa --</option>
            @foreach($mahasiswas as $m)
                <option value="{{ $m->id }}"
                    @selected(old('mahasiswa_id', $nilai->mahasiswa_id ?? '') == $m->id)>
                    {{ $m->nim }} - {{ $m->nama }}
                </option>
            @endforeach
        </select>
        @error('mahasiswa_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Mata Kuliah</label>
        <select name="mata_kuliah_id" required class="w-full rounded-md border-gray-300">
            <option value="">-- Pilih Mata Kuliah --</option>
            @foreach($mataKuliahs as $mk)
                <option value="{{ $mk->id }}"
                    @selected(old('mata_kuliah_id', $nilai->mata_kuliah_id ?? '') == $mk->id)>
                    {{ $mk->kode }} - {{ $mk->nama }}
                </option>
            @endforeach
        </select>
        @error('mata_kuliah_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    @foreach(['nilai_tugas' => 'Nilai Tugas','nilai_uts' => 'Nilai UTS','nilai_uas' => 'Nilai UAS'] as $field => $label)
        <div>
            <label class="block mb-1">{{ $label }}</label>
            <input type="number" name="{{ $field }}" min="0" max="100" step="0.01"
                required
                value="{{ old($field, $nilai->$field ?? '') }}"
                class="w-full rounded-md border-gray-300">
            @error($field) <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>
    @endforeach

    <div class="p-3 bg-blue-50 text-blue-800 rounded">
        <strong>Perhitungan Nilai Akhir:</strong>
        Tugas 30% + UTS 30% + UAS 40%.
        <br>
        Grade dihitung otomatis setelah nilai disimpan.
    </div>

    <div class="flex gap-2">
        <button type="submit"
            style="background:#2563eb;color:white;padding:10px 16px;border-radius:6px">
            Simpan Nilai
        </button>

        <a href="{{ route('nilai.index') }}"
            style="background:#e5e7eb;color:#111827;padding:10px 16px;border-radius:6px">
            Batal
        </a>
    </div>
</div>