<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">{{ $lowongan->judul }}</h2></x-slot>
    <div class="py-6 max-w-3xl mx-auto px-4">
        <div class="bg-white p-6 shadow rounded space-y-2">
            <p><b>Perusahaan:</b> {{ $lowongan->perusahaan->nama }}</p>
            <p><b>Bidang:</b> {{ $lowongan->bidang->nama }}</p>
            <p><b>Jenis:</b> {{ ucfirst($lowongan->jenis) }}</p>
            <p><b>Batas waktu:</b> {{ $lowongan->batas_waktu->format('d M Y H:i') }}</p>
            <p class="whitespace-pre-line">{{ $lowongan->deskripsi }}</p>

            @if (auth()->user()->role === 'pelamar')
                @if ($sudahMelamar)
                    <p class="text-green-700">Kamu sudah melamar lowongan ini.</p>
                @elseif ($lowongan->batas_waktu->isPast())
                    <p class="text-red-600">Lowongan sudah ditutup.</p>
                @else
                    <form method="POST" action="{{ route('lamaran.store', $lowongan) }}">
                        @csrf
                        <x-primary-button>Lamar Sekarang</x-primary-button>
                    </form>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>