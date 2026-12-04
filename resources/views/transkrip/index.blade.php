<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Transkrip Nilai Mahasiswa
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-lg font-bold mb-4">Pilih Mahasiswa</h3>

                <form method="GET" action="{{ route('transkrip.index') }}"
                      class="flex flex-col sm:flex-row gap-3 mb-6">
                    <select name="mahasiswa_id"
                            class="flex-1 border-gray-300 rounded-md shadow-sm" required>
                        <option value="">-- Pilih Mahasiswa --</option>
                        @foreach($mahasiswas as $m)
                            <option value="{{ $m->id }}"
                                @selected(request('mahasiswa_id') == $m->id)>
                                {{ $m->nim }} - {{ $m->nama }}
                            </option>
                        @endforeach
                    </select>

                    <button class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                        Tampilkan Transkrip
                    </button>
                </form>

                @if($mahasiswa)
                    <div class="border rounded-lg p-4 mb-6">
                        <h3 class="font-bold text-lg mb-3">Identitas Mahasiswa</h3>
                        <p><strong>NIM:</strong> {{ $mahasiswa->nim }}</p>
                        <p><strong>Nama:</strong> {{ $mahasiswa->nama }}</p>
                        <p><strong>Program Studi:</strong> {{ $mahasiswa->program_studi }}</p>
                        <p><strong>Angkatan:</strong> {{ $mahasiswa->angkatan }}</p>
                    </div>

                    <h3 class="font-bold text-lg mb-3">Daftar Nilai</h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm border text-left">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="p-3 border">No</th>
                                    <th class="p-3 border">Kode</th>
                                    <th class="p-3 border">Mata Kuliah</th>
                                    <th class="p-3 border">SKS</th>
                                    <th class="p-3 border">Nilai Akhir</th>
                                    <th class="p-3 border">Grade</th>
                                    <th class="p-3 border">Bobot</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($nilais as $nilai)
                                    @php
                                        $bobot = match ($nilai->grade) {
                                            'A' => 4,
                                            'B' => 3,
                                            'C' => 2,
                                            'D' => 1,
                                            default => 0,
                                        };
                                    @endphp
                                    <tr>
                                        <td class="p-3 border">{{ $loop->iteration }}</td>
                                        <td class="p-3 border">{{ $nilai->mataKuliah->kode }}</td>
                                        <td class="p-3 border">{{ $nilai->mataKuliah->nama }}</td>
                                        <td class="p-3 border">{{ $nilai->mataKuliah->sks }}</td>
                                        <td class="p-3 border">{{ number_format($nilai->nilai_akhir, 2) }}</td>
                                        <td class="p-3 border font-bold">{{ $nilai->grade }}</td>
                                        <td class="p-3 border">{{ $bobot }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="p-4 text-center text-gray-500">
                                            Belum ada nilai untuk mahasiswa ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if($nilais->isNotEmpty())
                                <tfoot class="bg-gray-100 font-bold">
                                    <tr>
                                        <td colspan="3" class="p-3 border text-right">Total</td>
                                        <td class="p-3 border">{{ $totalSks }}</td>
                                        <td colspan="3" class="p-3 border"></td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-blue-50 p-5 rounded-lg">
                            <p class="text-sm text-gray-600">Total SKS</p>
                            <p class="text-3xl font-bold text-blue-700">{{ $totalSks }}</p>
                        </div>

                        <div class="bg-green-50 p-5 rounded-lg">
                            <p class="text-sm text-gray-600">Indeks Prestasi Kumulatif (IPK)</p>
                            <p class="text-3xl font-bold text-green-700">
                                {{ number_format($ipk, 2) }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button onclick="window.print()"
                                class="bg-gray-800 text-white px-5 py-2 rounded hover:bg-gray-700">
                            Cetak Transkrip
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>