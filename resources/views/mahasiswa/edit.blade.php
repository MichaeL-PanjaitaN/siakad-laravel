<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Edit Mahasiswa</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4">
            <div class="rounded-xl bg-white p-6 shadow">
                <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
                    @include('mahasiswa.form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>