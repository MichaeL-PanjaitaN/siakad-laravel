@csrf

<div class="space-y-4">
    <div>
        <label class="block mb-1">NIDN</label>
        <input type="text" name="nidn" required
            value="{{ old('nidn', $dosen->nidn ?? '') }}"
            class="w-full rounded-md border-gray-300">
        @error('nidn') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Nama Dosen</label>
        <input type="text" name="nama" required
            value="{{ old('nama', $dosen->nama ?? '') }}"
            class="w-full rounded-md border-gray-300">
        @error('nama') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Email</label>
        <input type="email" name="email"
            value="{{ old('email', $dosen->email ?? '') }}"
            class="w-full rounded-md border-gray-300">
        @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Nomor HP</label>
        <input type="text" name="no_hp"
            value="{{ old('no_hp', $dosen->no_hp ?? '') }}"
            class="w-full rounded-md border-gray-300">
        @error('no_hp') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Program Studi</label>
        <select name="program_studi" required class="w-full rounded-md border-gray-300">
            <option value="">-- Pilih Program Studi --</option>
            @foreach(['Sistem Informasi','Teknik Informatika','Teknik Sipil','Teknik Mesin','Manajemen','Akuntansi'] as $prodi)
                <option value="{{ $prodi }}"
                    @selected(old('program_studi', $dosen->program_studi ?? '') == $prodi)>
                    {{ $prodi }}
                </option>
            @endforeach
        </select>
        @error('program_studi') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-2">
        <button type="submit"
            style="background:#2563eb;color:white;padding:10px 16px;border-radius:6px">
            {{ isset($dosen) ? 'Simpan Perubahan' : 'Simpan Dosen' }}
        </button>

        <a href="{{ route('dosen.index') }}"
            style="background:#e5e7eb;color:#111827;padding:10px 16px;border-radius:6px">
            Batal
        </a>
    </div>
</div>