@csrf

<div class="space-y-4">
    <div>
        <label class="block mb-1">Mata Kuliah</label>
        <select name="mata_kuliah_id" required class="w-full rounded-md border-gray-300">
            <option value="">-- Pilih Mata Kuliah --</option>
            @foreach($mataKuliahs as $mk)
                <option value="{{ $mk->id }}"
                    @selected(old('mata_kuliah_id', $jadwal->mata_kuliah_id ?? '') == $mk->id)>
                    {{ $mk->kode }} - {{ $mk->nama }}
                </option>
            @endforeach
        </select>
        @error('mata_kuliah_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Hari</label>
        <select name="hari" required class="w-full rounded-md border-gray-300">
            <option value="">-- Pilih Hari --</option>
            @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $hari)
                <option value="{{ $hari }}"
                    @selected(old('hari', $jadwal->hari ?? '') == $hari)>
                    {{ $hari }}
                </option>
            @endforeach
        </select>
        @error('hari') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Jam Mulai</label>
        <input type="time" name="jam_mulai"
            value="{{ old('jam_mulai', isset($jadwal) ? substr($jadwal->jam_mulai, 0, 5) : '') }}"
            required class="w-full rounded-md border-gray-300">
        @error('jam_mulai') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Jam Selesai</label>
        <input type="time" name="jam_selesai"
            value="{{ old('jam_selesai', isset($jadwal) ? substr($jadwal->jam_selesai, 0, 5) : '') }}"
            required class="w-full rounded-md border-gray-300">
        @error('jam_selesai') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Ruangan</label>
        <input type="text" name="ruangan"
            value="{{ old('ruangan', $jadwal->ruangan ?? '') }}"
            required placeholder="Contoh: Lab Komputer 1"
            class="w-full rounded-md border-gray-300">
        @error('ruangan') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-2">
        <button type="submit"
            style="background:#2563eb;color:white;padding:10px 16px;border-radius:6px">
            {{ isset($jadwal) ? 'Simpan Perubahan' : 'Simpan Jadwal' }}
        </button>

        <a href="{{ route('jadwal-kuliah.index') }}"
            style="background:#e5e7eb;color:#111827;padding:10px 16px;border-radius:6px">
            Batal
        </a>
    </div>
</div>