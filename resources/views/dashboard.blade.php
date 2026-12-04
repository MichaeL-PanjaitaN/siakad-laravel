<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-2xl text-gray-800">
                Dashboard Akademik
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Ringkasan informasi dan aktivitas akademik kampus.
            </p>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Sambutan --}}
            <div class="bg-gradient-to-r from-blue-700 to-indigo-600 rounded-2xl p-7 text-white shadow-lg">
                <p class="text-blue-100 text-sm">Selamat datang kembali,</p>
                <h3 class="text-2xl font-bold mt-1">
                    {{ Auth::user()->name }}!
                </h3>
                <p class="text-blue-100 mt-2">
                    Pantau seluruh informasi akademik melalui Sistem Informasi Akademik.
                </p>
                <div class="mt-5 text-sm text-blue-100">
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </div>

            {{-- Statistik Utama --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                    <div class="flex justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Total Mahasiswa</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-2">
                                {{ $totalMahasiswa }}
                            </h3>
                        </div>
                        <div class="bg-blue-100 text-blue-600 rounded-xl p-3 h-fit">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87m8-9a4 4 0 11-8 0 4 4 0 018 0zm5 4a3 3 0 11-6 0m-7 0a3 3 0 11-6 0"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-4">Data mahasiswa terdaftar</p>
                </div>

                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                    <div class="flex justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Total Dosen</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-2">
                                {{ $totalDosen }}
                            </h3>
                        </div>
                        <div class="bg-purple-100 text-purple-600 rounded-xl p-3 h-fit">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.42A12 12 0 0118 20H6a12 12 0 01-.16-9.42L12 14z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-4">Dosen pengajar terdaftar</p>
                </div>

                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                    <div class="flex justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Mata Kuliah</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-2">
                                {{ $totalMataKuliah }}
                            </h3>
                        </div>
                        <div class="bg-indigo-100 text-indigo-600 rounded-xl p-3 h-fit">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 6.25c-2.25-1.5-5.25-1.5-7.5 0V18c2.25-1.5 5.25-1.5 7.5 0m0-11.75c2.25-1.5 5.25-1.5 7.5 0V18c-2.25-1.5-5.25-1.5-7.5 0M12 6.25V18"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-4">Mata kuliah tersedia</p>
                </div>

                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                    <div class="flex justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Pengumuman</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-2">
                                {{ $totalPengumuman }}
                            </h3>
                        </div>
                        <div class="bg-orange-100 text-orange-600 rounded-xl p-3 h-fit">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-5-5.9V4a1 1 0 10-2 0v1.1A6 6 0 006 11v3.2a2 2 0 01-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-4">Informasi akademik</p>
                </div>

                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                    <div class="flex justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Data Nilai</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-2">
                                {{ $totalNilai }}
                            </h3>
                        </div>
                        <div class="bg-green-100 text-green-600 rounded-xl p-3 h-fit">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12l2 2 4-4m5-5H4v16h16V5z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-4">Nilai mahasiswa tersimpan</p>
                </div>

                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                    <div class="flex justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Total Absensi</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-2">
                                {{ $totalHadir + $totalIzin + $totalSakit + $totalAlpa }}
                            </h3>
                        </div>
                        <div class="bg-teal-100 text-teal-600 rounded-xl p-3 h-fit">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-4">Seluruh catatan kehadiran</p>
                </div>

            </div>

            {{-- Statistik Absensi --}}
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                <h3 class="font-bold text-lg text-gray-800 mb-5">
                    Ringkasan Kehadiran Mahasiswa
                </h3>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-green-50 rounded-xl p-4">
                        <p class="text-sm text-green-700">Hadir</p>
                        <p class="text-2xl font-bold text-green-700 mt-1">{{ $totalHadir }}</p>
                    </div>
                    <div class="bg-blue-50 rounded-xl p-4">
                        <p class="text-sm text-blue-700">Izin</p>
                        <p class="text-2xl font-bold text-blue-700 mt-1">{{ $totalIzin }}</p>
                    </div>
                    <div class="bg-yellow-50 rounded-xl p-4">
                        <p class="text-sm text-yellow-700">Sakit</p>
                        <p class="text-2xl font-bold text-yellow-700 mt-1">{{ $totalSakit }}</p>
                    </div>
                    <div class="bg-red-50 rounded-xl p-4">
                        <p class="text-sm text-red-700">Alpa</p>
                        <p class="text-2xl font-bold text-red-700 mt-1">{{ $totalAlpa }}</p>
                    </div>
                </div>
            </div>

            {{-- Mahasiswa per Angkatan --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <h3 class="font-bold text-lg text-gray-800 mb-5">
                        Mahasiswa Berdasarkan Angkatan
                    </h3>

                    @forelse($mahasiswaPerAngkatan as $angkatan)
                        @php
                            $persentase = $totalMahasiswa > 0
                                ? ($angkatan->total / $totalMahasiswa) * 100
                                : 0;
                        @endphp

                        <div class="mb-5">
                            <div class="flex justify-between text-sm mb-2">
                                <span class="font-medium text-gray-700">
                                    Angkatan {{ $angkatan->angkatan }}
                                </span>
                                <span class="text-gray-500">
                                    {{ $angkatan->total }} mahasiswa
                                </span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-3">
                                <div class="bg-blue-600 h-3 rounded-full"
                                     style="width: {{ $persentase }}%">
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-400 text-sm">
                            Belum ada data mahasiswa.
                        </p>
                    @endforelse
                </div>

                {{-- Pengumuman Terbaru --}}
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-5">
                        <h3 class="font-bold text-lg text-gray-800">
                            Pengumuman Terbaru
                        </h3>
                        <a href="{{ route('pengumuman.index') }}"
                           class="text-blue-600 text-sm hover:underline">
                            Lihat semua
                        </a>
                    </div>

                    @forelse($pengumumanTerbaru as $pengumuman)
                        <div class="border-b last:border-0 py-3">
                            <div class="flex justify-between gap-3">
                                <h4 class="font-semibold text-gray-800">
                                    {{ $pengumuman->judul }}
                                </h4>
                                <span class="text-xs text-blue-600 whitespace-nowrap">
                                    {{ $pengumuman->kategori }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ $pengumuman->tanggal->format('d M Y') }}
                            </p>
                            <p class="text-sm text-gray-600 mt-2">
                                {{ \Illuminate\Support\Str::limit($pengumuman->isi, 100) }}
                            </p>
                        </div>
                    @empty
                        <p class="text-gray-400 text-sm">
                            Belum ada pengumuman akademik.
                        </p>
                    @endforelse
                </div>

            </div>

        </div>
    </div>
</x-app-layout>