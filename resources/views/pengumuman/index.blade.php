<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengumuman Akademik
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
                    <h3 class="text-lg font-bold">Daftar Pengumuman</h3>
                    <a href="{{ route('pengumuman.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        + Tambah Pengumuman
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 border">No</th>
                                <th class="p-3 border">Judul</th>
                                <th class="p-3 border">Kategori</th>
                                <th class="p-3 border">Tanggal</th>
                                <th class="p-3 border">Isi Pengumuman</th>
                                <th class="p-3 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pengumumans as $pengumuman)
                                <tr>
                                    <td class="p-3 border">
                                        {{ $pengumumans->firstItem() + $loop->index }}
                                    </td>
                                    <td class="p-3 border font-semibold">
                                        {{ $pengumuman->judul }}
                                    </td>
                                    <td class="p-3 border">
                                        {{ $pengumuman->kategori }}
                                    </td>
                                    <td class="p-3 border">
                                        {{ $pengumuman->tanggal->format('d-m-Y') }}
                                    </td>
                                    <td class="p-3 border">
                                        {{ \Illuminate\Support\Str::limit($pengumuman->isi, 70) }}
                                    </td>
                                    <td class="p-3 border">
                                        <div class="flex gap-2">
                                            <a href="{{ route('pengumuman.edit', $pengumuman) }}"
                                               class="text-blue-600 hover:underline">
                                                Edit
                                            </a>

                                            <form action="{{ route('pengumuman.destroy', $pengumuman) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus pengumuman ini?')">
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
                                    <td colspan="6" class="p-5 text-center text-gray-500">
                                        Belum ada pengumuman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $pengumumans->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>