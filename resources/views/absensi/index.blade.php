<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Absensi Mahasiswa
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-lg font-bold">Daftar Absensi</h3>

                    <a href="{{ route('absensi.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        + Tambah Absensi
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 border">No</th>
                                <th class="p-3 border">NIM</th>
                                <th class="p-3 border">Nama Mahasiswa</th>
                                <th class="p-3 border">Mata Kuliah</th>
                                <th class="p-3 border">Tanggal</th>
                                <th class="p-3 border">Status</th>
                                <th class="p-3 border">Keterangan</th>
                                <th class="p-3 border">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($absensis as $absensi)
                                <tr>
                                    <td class="p-3 border">
                                        {{ $absensis->firstItem() + $loop->index }}
                                    </td>
                                    <td class="p-3 border">{{ $absensi->mahasiswa->nim }}</td>
                                    <td class="p-3 border">{{ $absensi->mahasiswa->nama }}</td>
                                    <td class="p-3 border">{{ $absensi->mataKuliah->nama }}</td>
                                    <td class="p-3 border">{{ $absensi->tanggal->format('d-m-Y') }}</td>
                                    <td class="p-3 border">
                                        <span class="px-2 py-1 rounded text-xs font-semibold
                                            @if($absensi->status == 'Hadir') bg-green-100 text-green-700
                                            @elseif($absensi->status == 'Izin') bg-blue-100 text-blue-700
                                            @elseif($absensi->status == 'Sakit') bg-yellow-100 text-yellow-700
                                            @else bg-red-100 text-red-700 @endif">
                                            {{ $absensi->status }}
                                        </span>
                                    </td>
                                    <td class="p-3 border">{{ $absensi->keterangan ?? '-' }}</td>
                                    <td class="p-3 border">
                                        <div class="flex gap-2">
                                            <a href="{{ route('absensi.edit', $absensi) }}"
                                               class="text-blue-600 hover:underline">
                                                Edit
                                            </a>

                                            <form action="{{ route('absensi.destroy', $absensi) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus absensi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600 hover:underline">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="p-5 text-center text-gray-500">
                                        Belum ada data absensi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $absensis->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>