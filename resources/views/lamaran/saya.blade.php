<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Lamaran Saya</h2></x-slot>
    <div class="py-6 max-w-5xl mx-auto px-4">
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left"><tr><th class="p-3">Lowongan</th><th class="p-3">Perusahaan</th><th class="p-3">Tanggal</th><th class="p-3">Status</th></tr></thead>
                <tbody>
                @forelse ($lamaran as $l)
                    <tr class="border-t">
                        <td class="p-3">{{ $l->lowongan->judul }}</td>
                        <td class="p-3">{{ $l->lowongan->perusahaan->nama }}</td>
                        <td class="p-3">{{ $l->created_at->format('d M Y') }}</td>
                        <td class="p-3">{{ ucfirst($l->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-3 text-center text-gray-500">Belum ada lamaran.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $lamaran->links() }}</div>
    </div>
</x-app-layout>