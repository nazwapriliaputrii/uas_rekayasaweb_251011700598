@php $role = auth()->user()->role; @endphp
<div class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 py-2 flex flex-wrap gap-4 text-sm text-gray-700">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('lowongan.index') }}">Lowongan</a>
        @if ($role === 'admin') <a href="{{ route('bidang.index') }}">Bidang</a> @endif
        @if ($role === 'perusahaan') <a href="{{ route('lowongan.create') }}">Pasang Lowongan</a> @endif
        @if ($role === 'pelamar')
            <a href="{{ route('lamaran.saya') }}">Lamaran Saya</a>
            <a href="{{ route('cv.edit') }}">CV Saya</a>
        @endif
    </div>
</div>