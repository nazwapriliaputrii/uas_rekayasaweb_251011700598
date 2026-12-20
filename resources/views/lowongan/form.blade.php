<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">{{ $lowongan->exists ? 'Edit' : 'Pasang' }} Lowongan</h2></x-slot>
    <div class="py-6 max-w-2xl mx-auto px-4">
        <form method="POST" action="{{ $lowongan->exists ? route('lowongan.update', $lowongan) : route('lowongan.store') }}" class="bg-white p-6 shadow rounded space-y-4">
            @csrf
            @if ($lowongan->exists) @method('PUT') @endif

            <div>
                <x-input-label for="judul" value="Judul" />
                <x-text-input id="judul" name="judul" class="block mt-1 w-full" :value="old('judul', $lowongan->judul)" />
                <x-input-error :messages="$errors->get('judul')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="bidang_id" value="Bidang" />
                <select id="bidang_id" name="bidang_id" class="block mt-1 w-full border-gray-300 rounded-md">
                    <option value="">-- Pilih --</option>
                    @foreach ($bidang as $b)
                        <option value="{{ $b->id }}" @selected(old('bidang_id', $lowongan->bidang_id) == $b->id)>{{ $b->nama }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('bidang_id')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="jenis" value="Jenis" />
                <select id="jenis" name="jenis" class="block mt-1 w-full border-gray-300 rounded-md">
                    <option value="kerja" @selected(old('jenis', $lowongan->jenis) == 'kerja')>Kerja</option>
                    <option value="magang" @selected(old('jenis', $lowongan->jenis) == 'magang')>Magang</option>
                </select>
                <x-input-error :messages="$errors->get('jenis')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="batas_waktu" value="Batas Waktu" />
                <input type="datetime-local" id="batas_waktu" name="batas_waktu" class="block mt-1 w-full border-gray-300 rounded-md"
                       value="{{ old('batas_waktu', $lowongan->batas_waktu?->format('Y-m-d\TH:i')) }}">
                <x-input-error :messages="$errors->get('batas_waktu')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="deskripsi" value="Deskripsi" />
                <textarea id="deskripsi" name="deskripsi" rows="5" class="block mt-1 w-full border-gray-300 rounded-md">{{ old('deskripsi', $lowongan->deskripsi) }}</textarea>
                <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
            </div>
            <x-primary-button>Simpan</x-primary-button>
        </form>
    </div>
</x-app-layout>