<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Data Mata Kuliah</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <form method="GET" class="flex gap-2">
                    <input type="text" name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode atau nama..."
                        class="rounded-lg border-gray-300 shadow-sm">

                    <button class="rounded-lg bg-gray-800 px-4 py-2 text-white">
                        Cari
                    </button>
                </form>

                <a href="{{ route('mata-kuliah.create') }}"
    style="background-color: #2563eb; color: white;"
    class="inline-block rounded-lg px-5 py-3 font-semibold hover:opacity-90">
    + Tambah Mata Kuliah
</a>
            </div>

            <div class="overflow-hidden rounded-xl bg-white shadow">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="p-4">No</th>
                            <th class="p-4">Kode</th>
                            <th class="p-4">Nama Mata Kuliah</th>
                            <th class="p-4">SKS</th>
                            <th class="p-4">Semester</th>
                            <th class="p-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($mataKuliahs as $index => $item)
                            <tr class="border-t">
                                <td class="p-4">{{ $mataKuliahs->firstItem() + $index }}</td>
                                <td class="p-4">{{ $item->kode }}</td>
                                <td class="p-4">{{ $item->nama }}</td>
                                <td class="p-4">{{ $item->sks }}</td>
                                <td class="p-4">{{ $item->semester }}</td>
                                <td class="p-4">
                                    <div class="flex gap-2">
                                        <a href="{{ route('mata-kuliah.edit', $item->id) }}"
                                            class="rounded bg-yellow-400 px-3 py-1 text-black">
                                            Edit
                                        </a>

                                        <form action="{{ route('mata-kuliah.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="rounded bg-red-600 px-3 py-1 text-white">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-500">
                                    Belum ada data mata kuliah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $mataKuliahs->links() }}
            </div>
        </div>
    </div>
</x-app-layout>