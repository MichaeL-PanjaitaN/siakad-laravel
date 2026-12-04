<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Data Mahasiswa</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <form method="GET" class="flex gap-2">
                    <input name="search" value="{{ request('search') }}"
                        placeholder="Cari NIM atau nama..."
                        class="rounded-lg border-gray-300 shadow-sm">
                    <button style="background:#1f2937;color:white"
                        class="rounded-lg px-4 py-2">Cari</button>
                </form>

                <a href="{{ route('mahasiswa.create') }}"
                    style="background:#2563eb;color:white"
                    class="rounded-lg px-5 py-3 font-semibold">
                    + Tambah Mahasiswa
                </a>
            </div>

            <div class="overflow-x-auto rounded-xl bg-white shadow">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-4">No</th>
                            <th class="p-4">NIM</th>
                            <th class="p-4">Nama</th>
                            <th class="p-4">Email</th>
                            <th class="p-4">Program Studi</th>
                            <th class="p-4">Angkatan</th>
                            <th class="p-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mahasiswas as $i => $item)
                            <tr class="border-t">
                                <td class="p-4">{{ $mahasiswas->firstItem() + $i }}</td>
                                <td class="p-4">{{ $item->nim }}</td>
                                <td class="p-4">{{ $item->nama }}</td>
                                <td class="p-4">{{ $item->email ?? '-' }}</td>
                                <td class="p-4">{{ $item->program_studi }}</td>
                                <td class="p-4">{{ $item->angkatan }}</td>
                                <td class="p-4">
                                    <div class="flex gap-2">
                                        <a href="{{ route('mahasiswa.edit', $item->id) }}"
                                            style="background:#facc15;color:#111827"
                                            class="rounded px-3 py-1">Edit</a>

                                        <form method="POST"
                                            action="{{ route('mahasiswa.destroy', $item->id) }}"
                                            onsubmit="return confirm('Hapus data mahasiswa ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button style="background:#dc2626;color:white"
                                                class="rounded px-3 py-1">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-gray-500">
                                    Belum ada data mahasiswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $mahasiswas->links() }}</div>
        </div>
    </div>
</x-app-layout>