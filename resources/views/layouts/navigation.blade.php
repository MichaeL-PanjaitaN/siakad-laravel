
<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    @php
        $role = Auth::user()->role;
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Menu Desktop -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    @if ($role === 'admin')
                        <x-nav-link :href="route('mata-kuliah.index')" :active="request()->routeIs('mata-kuliah.*')">
                            Mata Kuliah
                        </x-nav-link>

                        <x-nav-link :href="route('mahasiswa.index')" :active="request()->routeIs('mahasiswa.*')">
                            Mahasiswa
                        </x-nav-link>

                        <x-nav-link :href="route('krs.index')" :active="request()->routeIs('krs.*')">
                            KRS
                        </x-nav-link>

                        <x-nav-link :href="route('jadwal-kuliah.index')" :active="request()->routeIs('jadwal-kuliah.*')">
                            Jadwal Kuliah
                        </x-nav-link>

                        <x-nav-link :href="route('dosen.index')" :active="request()->routeIs('dosen.*')">
                            Data Dosen
                        </x-nav-link>

                        <x-nav-link :href="route('nilai.index')" :active="request()->routeIs('nilai.*')">
                            Nilai Mahasiswa
                        </x-nav-link>

                        <x-nav-link :href="route('absensi.index')" :active="request()->routeIs('absensi.*')">
                            Absensi Mahasiswa
                        </x-nav-link>

                        <x-nav-link :href="route('pengumuman.index')" :active="request()->routeIs('pengumuman.*')">
                            Pengumuman
                        </x-nav-link>

                        <x-nav-link :href="route('transkrip.index')" :active="request()->routeIs('transkrip.*')">
                            Transkrip Nilai
                        </x-nav-link>

                        <x-nav-link :href="route('manajemen-pengguna.index')" :active="request()->routeIs('manajemen-pengguna.*')">
                            Manajemen Pengguna
                        </x-nav-link>

                    @elseif ($role === 'dosen')
                        <x-nav-link :href="route('jadwal-kuliah.index')" :active="request()->routeIs('jadwal-kuliah.*')">
                            Jadwal Kuliah
                        </x-nav-link>

                        <x-nav-link :href="route('nilai.index')" :active="request()->routeIs('nilai.*')">
                            Kelola Nilai
                        </x-nav-link>

                        <x-nav-link :href="route('absensi.index')" :active="request()->routeIs('absensi.*')">
                            Kelola Absensi
                        </x-nav-link>

                        <x-nav-link :href="route('pengumuman.index')" :active="request()->routeIs('pengumuman.*')">
                            Pengumuman
                        </x-nav-link>

                    @elseif ($role === 'mahasiswa')
                        <x-nav-link :href="route('krs.index')" :active="request()->routeIs('krs.*')">
                            KRS Saya
                        </x-nav-link>

                        <x-nav-link :href="route('jadwal-kuliah.index')" :active="request()->routeIs('jadwal-kuliah.*')">
                            Jadwal Kuliah
                        </x-nav-link>

                        <x-nav-link :href="route('pengumuman.index')" :active="request()->routeIs('pengumuman.*')">
                            Pengumuman
                        </x-nav-link>

                        <x-nav-link :href="route('transkrip.index')" :active="request()->routeIs('transkrip.*')">
                            Transkrip Nilai
                        </x-nav-link>
                    @endif

                </div>
            </div>

            <!-- Dropdown Akun Desktop -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 text-xs text-gray-500 uppercase">
                            Role: {{ ucfirst($role) }}
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open}" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': ! open, 'inline-flex': open}" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu Mobile -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">

            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            @if ($role === 'admin')
                <x-responsive-nav-link :href="route('mata-kuliah.index')">Mata Kuliah</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mahasiswa.index')">Mahasiswa</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('krs.index')">KRS</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('jadwal-kuliah.index')">Jadwal Kuliah</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('dosen.index')">Data Dosen</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('nilai.index')">Nilai Mahasiswa</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('absensi.index')">Absensi Mahasiswa</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pengumuman.index')">Pengumuman</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('transkrip.index')">Transkrip Nilai</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('manajemen-pengguna.index')">Manajemen Pengguna</x-responsive-nav-link>

            @elseif ($role === 'dosen')
                <x-responsive-nav-link :href="route('jadwal-kuliah.index')">Jadwal Kuliah</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('nilai.index')">Kelola Nilai</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('absensi.index')">Kelola Absensi</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pengumuman.index')">Pengumuman</x-responsive-nav-link>

            @elseif ($role === 'mahasiswa')
                <x-responsive-nav-link :href="route('krs.index')">KRS Saya</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('jadwal-kuliah.index')">Jadwal Kuliah</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pengumuman.index')">Pengumuman</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('transkrip.index')">Transkrip Nilai</x-responsive-nav-link>
            @endif

        </div>

        <!-- Pengaturan Akun Mobile -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                <div class="text-xs text-gray-500 mt-1">Role: {{ ucfirst($role) }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profile
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
