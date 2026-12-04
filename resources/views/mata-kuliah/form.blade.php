@csrf

@if(isset($mataKuliah))
    @method('PUT')
@endif

<div class="space-y-5">
    <div>
        <label class="mb-1 block font-medium">Kode Mata Kuliah</label>
        <input type="text" name="kode"
            value="{{ old('kode', $mataKuliah->kode ?? '') }}"
            class="w-full rounded-lg border-gray-300">
        @error('kode') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block font-medium">Nama Mata Kuliah</label>
        <input type="text" name="nama"
            value="{{ old('nama', $mataKuliah->nama ?? '') }}"
            class="w-full rounded-lg border-gray-300">
        @error('nama') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block font-medium">Jumlah SKS</label>
        <select name="sks" class="w-full rounded-lg border-gray-300">
            @for($i = 1; $i <= 6; $i++)
                <option value="{{ $i }}"
                    @selected(old('sks', $mataKuliah->sks ?? '') == $i)>
                    {{ $i }} SKS
                </option>
            @endfor
        </select>
        @error('sks') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block font-medium">Semester</label>
        <select name="semester" class="w-full rounded-lg border-gray-300">
            @for($i = 1; $i <= 14; $i++)
                <option value="{{ $i }}"
                    @selected(old('semester', $mataKuliah->semester ?? '') == $i)>
                    Semester {{ $i }}
                </option>
            @endfor
        </select>
        @error('semester') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-2">
        <button type="submit"
    style="background-color: #2563eb; color: white;"
    class="rounded-lg px-6 py-3 font-bold shadow hover:opacity-90">
    Simpan Mata Kuliah
</button>

        <a href="{{ route('mata-kuliah.index') }}"
    style="background-color: #e5e7eb; color: #1f2937;"
    class="rounded-lg px-6 py-3 font-semibold hover:opacity-80">
    Batal
</a>
    </div>
</div>