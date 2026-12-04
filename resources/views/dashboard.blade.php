
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-800">
                    Dashboard Akademik
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Pusat informasi dan aktivitas akademik kampus
                </p>
            </div>
            <div class="text-sm text-slate-500 font-medium">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-7">

            {{-- HERO --}}
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-blue-950 to-blue-700 p-7 sm:p-10 text-white shadow-xl">
                <div class="absolute -right-16 -top-20 h-72 w-72 rounded-full bg-blue-400/20 blur-3xl"></div>
                <div class="absolute right-40 -bottom-32 h-72 w-72 rounded-full bg-indigo-400/20 blur-3xl"></div>

                <div class="relative z-10 max-w-2xl">
                    <span class="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold tracking-wide text-blue-100">
                        SISTEM INFORMASI AKADEMIK
                    </span>

                    <p class="mt-6 text-blue-200 text-sm font-medium">
                        Selamat datang kembali,
                    </p>

                    <h1 class="mt-1 text-3xl sm:text-4xl font-extrabold tracking-tight">
                        {{ Auth::user()->name }}
                    </h1>

                    <p class="mt-4 max-w-xl text-sm sm:text-base leading-relaxed text-blue-100">
                        Kelola dan pantau informasi akademik dengan mudah melalui satu platform terintegrasi.
                    </p>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('pengumuman.index') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-blue-900 shadow-lg transition hover:bg-blue-50 hover:-translate-y-0.5">
                            Lihat Pengumuman
                            <span>→</span>
                        </a>

                        <a href="{{ route('jadwal-kuliah.index') }}"
                           class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                            Jadwal Kuliah
                        </a>
                    </div>
                </div>

                <div class="relative z-10 mt-8 border-t border-white/15 pt-5 sm:absolute sm:bottom-9 sm:right-10 sm:mt-0 sm:border-0 sm:pt-0">
                    <p class="text-xs uppercase tracking-widest text-blue-200">Status Sistem</p>
                    <div class="mt-2 flex items-center gap-2 text-sm font-semibold">
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-400 shadow-[0_0_12px_rgba(52,211,153,0.8)]"></span>
                        Sistem Akademik Aktif
                    </div>
                </div>
            </section>


            {{-- STATISTIK --}}
            <section>
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Ringkasan Akademik</h3>
                        <p class="text-sm text-slate-500">Informasi data akademik saat ini</p>
                    </div>
                    <span class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                        Statistik
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                    {{-- Mahasiswa --}}
                    <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <div class="rounded-xl bg-blue-50 p-3 text-blue-700">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87m8-9a4 4 0 11-8 0 4 4 0 018 0zm5 4a3 3 0 11-6 0m-7 0a3 3 0 11-6 0"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-slate-400">MAHASISWA</span>
                        </div>
                        <p class="mt-5 text-sm font-medium text-slate-500">Total Mahasiswa</p>
                        <h4 class="mt-1 text-3xl font-extrabold text-slate-800">{{ $totalMahasiswa }}</h4>
                        <p class="mt-2 text-xs text-slate-400">Mahasiswa terdaftar</p>
                    </div>

                    {{-- Dosen --}}
                    <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <div class="rounded-xl bg-violet-50 p-3 text-violet-700">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.42A12 12 0 0118 20H6a12 12 0 01-.16-9.42L12 14z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-slate-400">DOSEN</span>
                        </div>
                        <p class="mt-5 text-sm font-medium text-slate-500">Total Dosen</p>
                        <h4 class="mt-1 text-3xl font-extrabold text-slate-800">{{ $totalDosen }}</h4>
                        <p class="mt-2 text-xs text-slate-400">Dosen pengajar terdaftar</p>
                    </div>

                    {{-- Mata Kuliah --}}
                    <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <div class="rounded-xl bg-indigo-50 p-3 text-indigo-700">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.25c-2.25-1.5-5.25-1.5-7.5 0V18c2.25-1.5 5.25-1.5 7.5 0m0-11.75c2.25-1.5 5.25-1.5 7.5 0V18c-2.25-1.5-5.25-1.5-7.5 0M12 6.25V18"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-slate-400">AKADEMIK</span>
                        </div>
                        <p class="mt-5 text-sm font-medium text-slate-500">Mata Kuliah</p>
                        <h4 class="mt-1 text-3xl font-extrabold text-slate-800">{{ $totalMataKuliah }}</h4>
                        <p class="mt-2 text-xs text-slate-400">Mata kuliah tersedia</p>
                    </div>

                    {{-- Pengumuman --}}
                    <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <div class="rounded-xl bg-orange-50 p-3 text-orange-700">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-5-5.9V4a1 1 0 10-2 0v1.1A6 6 0 006 11v3.2a2 2 0 01-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-slate-400">INFORMASI</span>
                        </div>
                        <p class="mt-5 text-sm font-medium text-slate-500">Pengumuman</p>
                        <h4 class="mt-1 text-3xl font-extrabold text-slate-800">{{ $totalPengumuman }}</h4>
                        <p class="mt-2 text-xs text-slate-400">Informasi akademik</p>
                    </div>

                    {{-- Nilai --}}
                    <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <div class="rounded-xl bg-emerald-50 p-3 text-emerald-700">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5-5H4v16h16V5z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-slate-400">PENILAIAN</span>
                        </div>
                        <p class="mt-5 text-sm font-medium text-slate-500">Data Nilai</p>
                        <h4 class="mt-1 text-3xl font-extrabold text-slate-800">{{ $totalNilai }}</h4>
                        <p class="mt-2 text-xs text-slate-400">Nilai mahasiswa tersimpan</p>
                    </div>

                    {{-- Absensi --}}
                    <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <div class="rounded-xl bg-cyan-50 p-3 text-cyan-700">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-slate-400">KEHADIRAN</span>
                        </div>
                        <p class="mt-5 text-sm font-medium text-slate-500">Total Absensi</p>
                        <h4 class="mt-1 text-3xl font-extrabold text-slate-800">
                            {{ $totalHadir + $totalIzin + $totalSakit + $totalAlpa }}
                        </h4>
                        <p class="mt-2 text-xs text-slate-400">Seluruh catatan kehadiran</p>
                    </div>

                </div>
            </section>


            {{-- KEHADIRAN --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5">
                    <h3 class="text-lg font-bold text-slate-800">Ringkasan Kehadiran</h3>
                    <p class="mt-1 text-sm text-slate-500">Rekap seluruh status kehadiran mahasiswa</p>
                </div>

                <div class="grid grid-cols-2 gap-4 p-6 lg:grid-cols-4">
                    <div class="rounded-xl bg-emerald-50 p-5">
                        <p class="text-sm font-semibold text-emerald-700">Hadir</p>
                        <p class="mt-2 text-3xl font-extrabold text-emerald-800">{{ $totalHadir }}</p>
                        <div class="mt-3 h-1.5 rounded-full bg-emerald-100">
                            <div class="h-1.5 rounded-full bg-emerald-500" style="width: {{ ($totalHadir + $totalIzin + $totalSakit + $totalAlpa) > 0 ? ($totalHadir / ($totalHadir + $totalIzin + $totalSakit + $totalAlpa)) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                    <div class="rounded-xl bg-blue-50 p-5">
                        <p class="text-sm font-semibold text-blue-700">Izin</p>
                        <p class="mt-2 text-3xl font-extrabold text-blue-800">{{ $totalIzin }}</p>
                        <div class="mt-3 h-1.5 rounded-full bg-blue-100">
                            <div class="h-1.5 rounded-full bg-blue-500" style="width: {{ ($totalHadir + $totalIzin + $totalSakit + $totalAlpa) > 0 ? ($totalIzin / ($totalHadir + $totalIzin + $totalSakit + $totalAlpa)) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                    <div class="rounded-xl bg-amber-50 p-5">
                        <p class="text-sm font-semibold text-amber-700">Sakit</p>
                        <p class="mt-2 text-3xl font-extrabold text-amber-800">{{ $totalSakit }}</p>
                        <div class="mt-3 h-1.5 rounded-full bg-amber-100">
                            <div class="h-1.5 rounded-full bg-amber-500" style="width: {{ ($totalHadir + $totalIzin + $totalSakit + $totalAlpa) > 0 ? ($totalSakit / ($totalHadir + $totalIzin + $totalSakit + $totalAlpa)) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                    <div class="rounded-xl bg-rose-50 p-5">
                        <p class="text-sm font-semibold text-rose-700">Alpa</p>
                        <p class="mt-2 text-3xl font-extrabold text-rose-700">{{ $totalAlpa }}</p>
                        <div class="mt-3 h-1.5 rounded-full bg-rose-100">
                            <div class="h-1.5 rounded-full bg-rose-500" style="width: {{ ($totalHadir + $totalIzin + $totalSakit + $totalAlpa) > 0 ? ($totalAlpa / ($totalHadir + $totalIzin + $totalSakit + $totalAlpa)) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </section>


            {{-- ANGKATAN DAN PENGUMUMAN --}}
            <section class="grid grid-cols-1 gap-6 lg:grid-cols-2">

                {{-- Angkatan --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-6 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">Mahasiswa per Angkatan</h3>
                            <p class="mt-1 text-sm text-slate-500">Distribusi mahasiswa terdaftar</p>
                        </div>
                        <div class="rounded-xl bg-blue-50 p-3 text-blue-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19V5m0 14h16M8 15V9m4 6V5m4 10v-4m4 4V7"/>
                            </svg>
                        </div>
                    </div>

                    @forelse($mahasiswaPerAngkatan as $angkatan)
                        @php
                            $persentase = $totalMahasiswa > 0
                                ? ($angkatan->total / $totalMahasiswa) * 100
                                : 0;
                        @endphp

                        <div class="mb-5 last:mb-0">
                            <div class="mb-2 flex items-center justify-between text-sm">
                                <span class="font-semibold text-slate-700">Angkatan {{ $angkatan->angkatan }}</span>
                                <span class="font-medium text-slate-500">{{ $angkatan->total }} mahasiswa</span>
                            </div>
                            <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-gradient-to-r from-blue-600 to-indigo-500 transition-all"
                                     style="width: {{ $persentase }}%"></div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-xl bg-slate-50 py-10 text-center">
                            <p class="text-sm text-slate-400">Belum ada data mahasiswa.</p>
                        </div>
                    @endforelse
                </div>


                {{-- Pengumuman --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-5 flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">Pengumuman Terbaru</h3>
                            <p class="mt-1 text-sm text-slate-500">Informasi terbaru dari kampus</p>
                        </div>
                        <a href="{{ route('pengumuman.index') }}"
                           class="shrink-0 rounded-lg bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-100">
                            Lihat Semua →
                        </a>
                    </div>

                    <div class="space-y-3">
                        @forelse($pengumumanTerbaru as $pengumuman)
                            <div class="rounded-xl border border-slate-100 bg-slate-50 p-4 transition hover:border-blue-200 hover:bg-blue-50/50">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <h4 class="font-bold text-slate-800">
                                        {{ $pengumuman->judul }}
                                    </h4>
                                    <span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                        {{ $pengumuman->kategori }}
                                    </span>
                                </div>

                                <p class="mt-2 text-xs font-medium text-slate-400">
                                    {{ $pengumuman->tanggal->format('d M Y') }}
                                </p>

                                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                    {{ \Illuminate\Support\Str::limit($pengumuman->isi, 110) }}
                                </p>
                            </div>
                        @empty
                            <div class="rounded-xl bg-slate-50 py-10 text-center">
                                <p class="text-sm text-slate-400">Belum ada pengumuman akademik.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </section>

            <footer class="pb-3 text-center text-xs text-slate-400">
                Sistem Informasi Akademik · {{ now()->year }}
            </footer>

        </div>
    </div>
</x-app-layout>
