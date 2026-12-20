@if (session('success'))
    <div class="max-w-7xl mx-auto mt-4 px-4"><div class="p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div></div>
@endif
@if (session('error'))
    <div class="max-w-7xl mx-auto mt-4 px-4"><div class="p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div></div>
@endif