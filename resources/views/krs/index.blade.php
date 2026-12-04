<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kartu Rencana Studi (KRS)
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 bg-red-100 text-red-700 rounded-lg">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="bg-white p-6 shadow-sm rounded-lg">
                <h3 class="text-lg font-semibold mb-4">Pilih Mata Kuliah</h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3">Kode</th>
                                <th class="p-3">Nama Mata Kuliah</th>
                                <th class="p-3">SKS</th>
                                <th class="p-3">Semester</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mataKuliahs as $mk)
                                <tr class="border-b">
                                    <td class="p-3">{{ $mk->kode }}</td>
                                    <td class="p-3">{{ $mk->nama }}</td>
                                    <td class="p-3">{{ $mk->sks }}</td>
                                    <td class="p-3">{{ $mk->semester }}</td>
                                    <td class="p-3">
                                        <form method="POST" action="{{ route('krs.store') }}">
                                            @csrf
                                            <input type="hidden" name="mata_kuliah_id" value="{{ $mk->id }}">
                                            <button type="submit"
                                                class="px-3 py-2 rounded text-white"
                                                style="background:#2563eb">
                                                Ambil
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-4 text-center text-gray-500">
                                        Belum ada mata kuliah.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm rounded-lg">
                <h3 class="text-lg font-semibold mb-4">Mata Kuliah yang Dipilih</h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3">Kode</th>
                                <th class="p-3">Nama Mata Kuliah</th>
                                <th class="p-3">SKS</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($krs as $item)
                                <tr class="border-b">
                                    <td class="p-3">{{ $item->mataKuliah->kode }}</td>
                                    <td class="p-3">{{ $item->mataKuliah->nama }}</td>
                                    <td class="p-3">{{ $item->mataKuliah->sks }}</td>
                                    <td class="p-3">
                                        <form method="POST" action="{{ route('krs.destroy', $item) }}"
                                            onsubmit="return confirm('Hapus mata kuliah dari KRS?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-2 rounded text-white"
                                                style="background:#dc2626">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-4 text-center text-gray-500">
                                        Belum ada mata kuliah yang dipilih.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>