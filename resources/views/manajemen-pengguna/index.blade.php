
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Pengguna
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    {{-- Header Daftar Pengguna --}}
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">
                                Daftar Pengguna
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Kelola akun dan hak akses pengguna SIAKAD.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <div class="bg-blue-100 text-blue-700 px-4 py-2 rounded-lg text-sm font-semibold">
                                Total: {{ $users->total() }} Pengguna
                            </div>

                            <a href="{{ route('manajemen-pengguna.create') }}"
                               class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold">
                                + Tambah Pengguna
                            </a>
                        </div>
                    </div>

                    {{-- Tabel Pengguna --}}
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-100 text-gray-600 uppercase">
                                <tr>
                                    <th class="px-4 py-3">No</th>
                                    <th class="px-4 py-3">Nama</th>
                                    <th class="px-4 py-3">Email</th>
                                    <th class="px-4 py-3">Role</th>
                                    <th class="px-4 py-3">Terdaftar</th>
                                    <th class="px-4 py-3">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">
                                @forelse ($users as $user)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3">
                                            {{ $users->firstItem() + $loop->index }}
                                        </td>

                                        <td class="px-4 py-3 font-medium text-gray-800">
                                            {{ $user->name }}
                                            @if (auth()->id() === $user->id)
                                                <span class="text-xs text-blue-600">(Anda)</span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3 text-gray-600">
                                            {{ $user->email }}
                                        </td>

                                        <td class="px-4 py-3">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : '' }}
                                                {{ $user->role === 'dosen' ? 'bg-blue-100 text-blue-700' : '' }}
                                                {{ $user->role === 'mahasiswa' ? 'bg-green-100 text-green-700' : '' }}">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-3 text-gray-600">
                                            {{ $user->created_at->format('d/m/Y') }}
                                        </td>

                                        <td class="px-4 py-3">
                                            @if (auth()->id() !== $user->id)
                                                <div class="flex flex-wrap gap-2">
                                                    <form action="{{ route('manajemen-pengguna.update-role', $user) }}"
                                                          method="POST"
                                                          class="flex gap-2">
                                                        @csrf
                                                        @method('PATCH')

                                                        <select name="role"
                                                                class="border-gray-300 rounded-lg text-xs"
                                                                required>
                                                            <option value="admin" @selected($user->role === 'admin')>
                                                                Admin
                                                            </option>
                                                            <option value="dosen" @selected($user->role === 'dosen')>
                                                                Dosen
                                                            </option>
                                                            <option value="mahasiswa" @selected($user->role === 'mahasiswa')>
                                                                Mahasiswa
                                                            </option>
                                                        </select>

                                                        <button type="submit"
                                                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-xs">
                                                            Simpan
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('manajemen-pengguna.destroy', $user) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-xs">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-gray-400 text-xs">
                                                    Akun aktif
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-8 text-gray-500">
                                            Belum ada pengguna.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-6">
                        {{ $users->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
