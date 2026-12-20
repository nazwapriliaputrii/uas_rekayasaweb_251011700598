<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">CV Saya</h2></x-slot>
    <div class="py-6 max-w-xl mx-auto px-4">
        <div class="bg-white p-6 shadow rounded space-y-4">
            @if ($pelamar->cv_path)
                <p>CV sudah diunggah. <a href="{{ route('cv.unduh', $pelamar) }}" class="text-blue-600">Unduh CV</a></p>
            @endif
            <form method="POST" action="{{ route('cv.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <x-input-label for="cv" value="File CV (PDF, maks. 2 MB)" />
                    <input type="file" id="cv" name="cv" accept="application/pdf" class="block mt-1 w-full">
                    <x-input-error :messages="$errors->get('cv')" class="mt-2" />
                </div>
                <x-primary-button>Unggah</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>