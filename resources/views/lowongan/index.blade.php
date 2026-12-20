<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Daftar Lowongan</h2></x-slot>
    <div class="py-6 max-w-7xl mx-auto px-4">
        <form method="GET" class="mb-4 flex gap-2">
            <input name="q" value="{{ request('q') }}" placeholder="Cari judul..." class="border-gray-300 rounded-md w-64">
            <x-primary-button>Cari</x-primary-button>
        </form>
        @php $u = auth()->user(); @endphp
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left">
                    <tr><th class="p-3">Judul</th><th class="p-3">Perusahaan</th><th class="p-3">Bidang</th><th class="p-3">Jenis</th><th class="p-3">Batas Waktu</th><th class="p-3">Status</th><th class="p-3">Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($lowongan as $l)
                    <tr class="border-t">
                        <td class="p-3"><a href="{{ route('lowongan.show', $l) }}" class="text-blue-600">{{ $l->judul }}</a></td>
                        <td class="p-3">{{ $l->perusahaan->nama }}</td>
                        <td class="p-3">{{ $l->bidang->nama }}</td>
                        <td class="p-3">{{ ucfirst($l->jenis) }}</td>
                        <td class="p-3">{{ $l->batas_waktu->format('d M Y H:i') }}</td>
                        <td class="p-3">{{ $l->batas_waktu->isPast() ? 'Tutup' : 'Buka' }}</td>
                        <td class="p-3 flex gap-3">
                            @if ($u->role === 'admin' || $l->perusahaan_id === $u->perusahaan?->id)
                                <a href="{{ route('lamaran.index', $l) }}" class="text-green-700">Lamaran ({{ $l->lamaran_count }})</a>
                                <a href="{{ route('lowongan.edit', $l) }}" class="text-blue-600">Edit</a>
                                <form method="POST" action="{{ route('lowongan.destroy', $l) }}" onsubmit="return confirm('Hapus lowongan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-3 text-center text-gray-500">Belum ada lowongan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $lowongan->links() }}</div>
    </div>
</x-app-layout>