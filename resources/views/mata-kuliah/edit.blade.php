<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Edit Mata Kuliah</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl bg-white p-6 shadow">
                <form action="{{ route('mata-kuliah.update', $mataKuliah->id) }}" method="POST">
                    @include('mata-kuliah.form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>