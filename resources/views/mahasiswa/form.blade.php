@csrf
@if(isset($mahasiswa))
    @method('PUT')
@endif

<div class="space-y-5">
    <div>
        <label class="mb-1 block font-medium">NIM</label>
        <input name="nim" value="{{ old('nim', $mahasiswa->nim ?? '') }}"
            class="w-full rounded-lg border-gray-300">
        @error('nim') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block font-medium">Nama Mahasiswa</label>
        <input name="nama" value="{{ old('nama', $mahasiswa->nama ?? '') }}"
            class="w-full rounded-lg border-gray-300">
        @error('nama') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block font-medium">Email</label>
        <input type="email" name="email"
            value="{{ old('email', $mahasiswa->email ?? '') }}"
            class="w-full rounded-lg border-gray-300">
        @error('email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block font-medium">Program Studi</label>
        <select name="program_studi" class="w-full rounded-lg border-gray-300">
            <option value="">Pilih Program Studi</option>
            @foreach(['Sistem Informasi', 'Teknik Informatika', 'Teknik Sipil', 'Teknik Mesin', 'Manajemen', 'Akuntansi'] as $prodi)
                <option value="{{ $prodi }}"
                    @selected(old('program_studi', $mahasiswa->program_studi ?? '') == $prodi)>
                    {{ $prodi }}
                </option>
            @endforeach
        </select>
        @error('program_studi') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block font-medium">Angkatan</label>
        <input type="number" name="angkatan"
            value="{{ old('angkatan', $mahasiswa->angkatan ?? date('Y')) }}"
            class="w-full rounded-lg border-gray-300">
        @error('angkatan') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-2">
        <button type="submit"
            style="background:#2563eb;color:white"
            class="rounded-lg px-6 py-3 font-bold">
            Simpan Mahasiswa
        </button>

        <a href="{{ route('mahasiswa.index') }}"
            style="background:#e5e7eb;color:#1f2937"
            class="rounded-lg px-6 py-3 font-semibold">
            Batal
        </a>
    </div>
</div>