<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">{{ $bidang->exists ? 'Edit' : 'Tambah' }} Bidang</h2></x-slot>
    <div class="py-6 max-w-xl mx-auto px-4">
        <form method="POST" action="{{ $bidang->exists ? route('bidang.update', $bidang) : route('bidang.store') }}" class="bg-white p-6 shadow rounded space-y-4">
            @csrf
            @if ($bidang->exists) @method('PUT') @endif
            <div>
                <x-input-label for="nama" value="Nama Bidang" />
                <x-text-input id="nama" name="nama" class="block mt-1 w-full" :value="old('nama', $bidang->nama)" />
                <x-input-error :messages="$errors->get('nama')" class="mt-2" />
            </div>
            <x-primary-button>Simpan</x-primary-button>
        </form>
    </div>
</x-app-layout>