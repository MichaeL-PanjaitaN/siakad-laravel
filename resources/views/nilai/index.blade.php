<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Nilai Mahasiswa</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm rounded-lg">

                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-lg font-semibold">Daftar Nilai</h3>
                    <a href="{{ route('nilai.create') }}"
                       style="background:#2563eb;color:white;padding:10px 16px;border-radius:6px">
                        + Input Nilai
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3">NIM</th>
                                <th class="p-3">Mahasiswa</th>
                                <th class="p-3">Mata Kuliah</th>
                                <th class="p-3">Tugas</th>
                                <th class="p-3">UTS</th>
                                <th class="p-3">UAS</th>
                                <th class="p-3">Nilai Akhir</th>
                                <th class="p-3">Grade</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($nilais as $nilai)
                                <tr class="border-b">
                                    <td class="p-3">{{ $nilai->mahasiswa->nim }}</td>
                                    <td class="p-3">{{ $nilai->mahasiswa->nama }}</td>
                                    <td class="p-3">{{ $nilai->mataKuliah->nama }}</td>
                                    <td class="p-3">{{ $nilai->nilai_tugas }}</td>
                                    <td class="p-3">{{ $nilai->nilai_uts }}</td>
                                    <td class="p-3">{{ $nilai->nilai_uas }}</td>
                                    <td class="p-3 font-semibold">{{ number_format($nilai->nilai_akhir, 2) }}</td>
                                    <td class="p-3 font-bold">{{ $nilai->grade }}</td>
                                    <td class="p-3">
                                        <div class="flex gap-2">
                                            <a href="{{ route('nilai.edit', $nilai) }}"
                                               style="background:#eab308;color:white;padding:7px 12px;border-radius:5px">
                                                Edit
                                            </a>

                                            <form method="POST"
                                                action="{{ route('nilai.destroy', $nilai) }}"
                                                onsubmit="return confirm('Hapus nilai ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button style="background:#dc2626;color:white;padding:7px 12px;border-radius:5px">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="p-4 text-center text-gray-500">
                                        Belum ada data nilai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $nilais->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>