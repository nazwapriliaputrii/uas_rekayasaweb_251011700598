<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-gray-900">
                Selamat datang, {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-gray-900">
                <h3 class="font-semibold mb-3">Lowongan Terbaru (diambil dari API)</h3>
                <p id="loading" class="text-gray-500">Memuat data...</p>
                <p id="error" class="text-red-600 hidden"></p>
                <p id="total" class="text-sm text-gray-600 mb-2 hidden"></p>
                <div class="overflow-x-auto">
                    <table id="tabel" class="w-full text-sm hidden">
                        <thead class="bg-gray-50 text-left">
                            <tr><th class="p-2">Judul</th><th class="p-2">Perusahaan</th><th class="p-2">Bidang</th><th class="p-2">Jenis</th><th class="p-2">Batas Waktu</th><th class="p-2">Status</th></tr>
                        </thead>
                        <tbody id="isi"></tbody>
                    </table>
                </div>
                <button id="muat-ulang" class="mt-3 px-3 py-1 bg-gray-800 text-white rounded text-sm hidden">Muat ulang</button>
            </div>
        </div>
    </div>

    <script>
        const elLoading = document.getElementById('loading');
        const elError = document.getElementById('error');
        const elTotal = document.getElementById('total');
        const elTabel = document.getElementById('tabel');
        const elIsi = document.getElementById('isi');
        const elUlang = document.getElementById('muat-ulang');

        async function muatData() {
            elLoading.classList.remove('hidden');
            elError.classList.add('hidden');
            elTabel.classList.add('hidden');
            elTotal.classList.add('hidden');
            elUlang.classList.add('hidden');
            elIsi.innerHTML = '';

            try {
                const t = await fetch('/api-token', { headers: { 'Accept': 'application/json' } });
                if (!t.ok) throw new Error('Gagal mengambil token (' + t.status + ').');
                const { token } = await t.json();

                const r = await fetch('/api/v1/lowongan?per_page=5', {
                    headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token }
                });
                const j = await r.json();
                if (!r.ok || !j.success) throw new Error(j.message || 'Gagal memuat data.');

                elTotal.textContent = 'Total lowongan: ' + j.data.meta.total;
                elTotal.classList.remove('hidden');

                if (j.data.items.length === 0) {
                    elError.textContent = 'Belum ada lowongan.';
                    elError.classList.remove('hidden');
                }

                j.data.items.forEach(function (l) {
                    const tr = document.createElement('tr');
                    tr.className = 'border-t';
                    [l.judul, l.perusahaan, l.bidang, l.jenis, l.batas_waktu, l.status].forEach(function (v) {
                        const td = document.createElement('td');
                        td.className = 'p-2';
                        td.textContent = v;
                        tr.appendChild(td);
                    });
                    elIsi.appendChild(tr);
                });
                if (j.data.items.length > 0) elTabel.classList.remove('hidden');
            } catch (e) {
                elError.textContent = 'Terjadi kesalahan: ' + e.message;
                elError.classList.remove('hidden');
                elUlang.classList.remove('hidden');
            } finally {
                elLoading.classList.add('hidden');
            }
        }

        elUlang.addEventListener('click', muatData);
        muatData();
    </script>
</x-app-layout>