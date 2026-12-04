<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Jadwal Kuliah</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm rounded-lg">
                <form method="POST" action="{{ route('jadwal-kuliah.update', $jadwal) }}">
                    @csrf
                    @method('PUT')
                    @include('jadwal-kuliah.form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>