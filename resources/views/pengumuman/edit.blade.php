<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Pengumuman
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form action="{{ route('pengumuman.update', $pengumuman) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('pengumuman.form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>