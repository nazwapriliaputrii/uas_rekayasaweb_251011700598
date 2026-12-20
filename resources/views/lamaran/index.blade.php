<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Lamaran: {{ $lowongan->judul }}</h2></x-slot>
    <div class="py-6 max-w-5xl mx-auto px-4">
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left"><tr><th class="p-3">Pelamar</th><th class="p-3">Email</th><th class="p-3">Status</th><th class="p-3">Ubah Status</th><th class="p-3">CV</th></tr></thead>
                <tbody>
                @forelse ($lamaran as $l)
                    <tr class="border-t">
                        <td class="p-3">{{ $l->pelamar->user->name }}</td>
                        <td class="p-3">{{ $l->pelamar->user->email }}</td>
                        <td class="p-3">{{ ucfirst($l->status) }}</td>
                        <td class="p-3">
                            <form method="POST" action="{{ route('lamaran.update', $l) }}" class="flex gap-2">
                                @csrf @method('PATCH')
                                <select name="status" class="border-gray-300 rounded-md text-sm">
                                    @foreach (['menunggu','diterima','ditolak'] as $s)
                                        <option value="{{ $s }}" @selected($l->status == $s)>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                                <x-primary-button>Simpan</x-primary-button>
                            </form>
                        </td>
                        <td class="p-3">
                            @if (auth()->user()->role === 'admin' && $l->pelamar->cv_path)
                                <a href="{{ route('cv.unduh', $l->pelamar) }}" class="text-blue-600">Unduh</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-3 text-center text-gray-500">Belum ada pelamar.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $lamaran->links() }}</div>
    </div>
</x-app-layout>