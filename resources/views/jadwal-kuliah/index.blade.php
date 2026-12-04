<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Jadwal Kuliah</h2>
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
                    <h3 class="font-semibold text-lg">Daftar Jadwal</h3>
                    <a href="{{ route('jadwal-kuliah.create') }}"
                       style="background:#2563eb;color:white;padding:10px 16px;border-radius:6px">
                        + Tambah Jadwal
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3">Mata Kuliah</th>
                                <th class="p-3">Hari</th>
                                <th class="p-3">Jam</th>
                                <th class="p-3">Ruangan</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jadwals as $jadwal)
                                <tr class="border-b">
                                    <td class="p-3">
                                        {{ $jadwal->mataKuliah->nama }}
                                    </td>
                                    <td class="p-3">{{ $jadwal->hari }}</td>
                                    <td class="p-3">
                                        {{ substr($jadwal->jam_mulai, 0, 5) }}
                                        -
                                        {{ substr($jadwal->jam_selesai, 0, 5) }}
                                    </td>
                                    <td class="p-3">{{ $jadwal->ruangan }}</td>
                                    <td class="p-3">
                                        <div class="flex gap-2">
                                            <a href="{{ route('jadwal-kuliah.edit', $jadwal) }}"
                                               style="background:#eab308;color:white;padding:7px 12px;border-radius:5px">
                                                Edit
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('jadwal-kuliah.destroy', $jadwal) }}"
                                                  onsubmit="return confirm('Hapus jadwal ini?')">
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
                                    <td colspan="5" class="p-4 text-center text-gray-500">
                                        Belum ada jadwal kuliah.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $jadwals->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>