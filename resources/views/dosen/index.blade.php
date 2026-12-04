<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Data Dosen</h2>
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
                    <h3 class="text-lg font-semibold">Daftar Dosen</h3>
                    <a href="{{ route('dosen.create') }}"
                       style="background:#2563eb;color:white;padding:10px 16px;border-radius:6px">
                        + Tambah Dosen
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3">NIDN</th>
                                <th class="p-3">Nama</th>
                                <th class="p-3">Email</th>
                                <th class="p-3">No HP</th>
                                <th class="p-3">Program Studi</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dosens as $dosen)
                                <tr class="border-b">
                                    <td class="p-3">{{ $dosen->nidn }}</td>
                                    <td class="p-3">{{ $dosen->nama }}</td>
                                    <td class="p-3">{{ $dosen->email ?? '-' }}</td>
                                    <td class="p-3">{{ $dosen->no_hp ?? '-' }}</td>
                                    <td class="p-3">{{ $dosen->program_studi }}</td>
                                    <td class="p-3">
                                        <div class="flex gap-2">
                                            <a href="{{ route('dosen.edit', $dosen) }}"
                                               style="background:#eab308;color:white;padding:7px 12px;border-radius:5px">
                                                Edit
                                            </a>

                                            <form method="POST"
                                                action="{{ route('dosen.destroy', $dosen) }}"
                                                onsubmit="return confirm('Hapus data dosen ini?')">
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
                                    <td colspan="6" class="p-4 text-center text-gray-500">
                                        Belum ada data dosen.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $dosens->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>