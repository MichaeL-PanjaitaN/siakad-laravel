
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-900">
            Tambah Pengguna
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">

                <div class="bg-blue-700 px-6 py-5">
                    <h3 class="text-xl font-bold text-white">
                        Form Tambah Pengguna
                    </h3>
                    <p class="text-blue-100 text-sm mt-1">
                        Lengkapi informasi akun dan tentukan hak akses pengguna.
                    </p>
                </div>

                <div class="p-6 sm:p-8">

                    @if ($errors->any())
                        <div class="mb-6 rounded-lg bg-red-100 border border-red-300 p-4 text-red-800">
                            <p class="font-bold mb-2">Terjadi kesalahan:</p>
                            <ul class="list-disc pl-5 text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('manajemen-pengguna.store') }}" method="POST">
                        @csrf

                        <div class="space-y-5">

                            <div>
                                <label class="block text-sm font-bold text-gray-800 mb-2">
                                    Nama Lengkap
                                </label>
                                <input
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="Masukkan nama lengkap"
                                    required
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-800 mb-2">
                                    Email
                                </label>
                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="contoh@siakad.test"
                                    required
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-800 mb-2">
                                    Password
                                </label>
                                <input
                                    type="password"
                                    name="password"
                                    placeholder="Minimal 8 karakter"
                                    required
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-800 mb-2">
                                    Hak Akses / Role
                                </label>
                                <select
                                    name="role"
                                    required
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                                    <option value="">-- Pilih Hak Akses --</option>
                                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                                    <option value="dosen" @selected(old('role') === 'dosen')>Dosen</option>
                                    <option value="mahasiswa" @selected(old('role') === 'mahasiswa')>Mahasiswa</option>
                                </select>
                            </div>

                        </div>

                        <div class="flex justify-between items-center mt-8 pt-6 border-t border-gray-200">

                            <a href="{{ route('manajemen-pengguna.index') }}"
                               class="inline-flex items-center rounded-lg bg-gray-200 px-5 py-3 text-sm font-bold text-gray-800 hover:bg-gray-300">
                                Kembali
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center rounded-lg bg-blue-700 px-6 py-3 text-sm font-bold text-white hover:bg-blue-800 shadow-md">
                                Simpan Pengguna
                            </button>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
