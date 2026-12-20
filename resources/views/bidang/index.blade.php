<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Data Bidang</h2></x-slot>
    <div class="py-6 max-w-4xl mx-auto px-4">
        <form method="GET" class="mb-4 flex gap-2">
            <input name="q" value="{{ request('q') }}" placeholder="Cari bidang..." class="border-gray-300 rounded-md">
            <x-primary-button>Cari</x-primary-button>
            <a href="{{ route('bidang.create') }}" class="px-4 py-2 bg-green-600 text-white rounded-md text-sm">Tambah</a>
        </form>
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left"><tr><th class="p-3">Nama</th><th class="p-3">Jumlah Lowongan</th><th class="p-3">Aksi</th></tr></thead>
                <tbody>
                @forelse ($bidang as $b)
                    <tr class="border-t">
                        <td class="p-3">{{ $b->nama }}</td>
                        <td class="p-3">{{ $b->lowongan_count }}</td>
                        <td class="p-3 flex gap-3">
                            <a href="{{ route('bidang.edit', $b) }}" class="text-blue-600">Edit</a>
                            <form method="POST" action="{{ route('bidang.destroy', $b) }}" onsubmit="return confirm('Hapus bidang ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="p-3 text-center text-gray-500">Belum ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $bidang->links() }}</div>
    </div>
</x-app-layout>