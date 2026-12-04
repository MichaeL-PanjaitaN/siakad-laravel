<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Data Dosen</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm rounded-lg">
                <form method="POST" action="{{ route('dosen.update', $dosen) }}">
                    @csrf
                    @method('PUT')
                    @include('dosen.form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>