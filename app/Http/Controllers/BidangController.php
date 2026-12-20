<?php
namespace App\Http\Controllers;

use App\Http\Requests\BidangRequest;
use App\Models\Bidang;
use Illuminate\Http\Request;

class BidangController extends Controller
{
    public function index(Request $request)
    {
        $bidang = Bidang::withCount('lowongan')
            ->when($request->q, fn ($q, $s) => $q->where('nama', 'like', "%{$s}%"))
            ->orderBy('nama')->paginate(10)->withQueryString();
        return view('bidang.index', compact('bidang'));
    }

    public function create() { return view('bidang.form', ['bidang' => new Bidang]); }

    public function store(BidangRequest $request)
    {
        Bidang::create($request->validated());
        return redirect()->route('bidang.index')->with('success', 'Bidang berhasil ditambahkan.');
    }

    public function edit(Bidang $bidang) { return view('bidang.form', compact('bidang')); }

    public function update(BidangRequest $request, Bidang $bidang)
    {
        $bidang->update($request->validated());
        return redirect()->route('bidang.index')->with('success', 'Bidang berhasil diperbarui.');
    }

    public function destroy(Bidang $bidang)
    {
        if ($bidang->lowongan()->exists()) {
            return back()->with('error', 'Bidang masih dipakai lowongan, tidak bisa dihapus.');
        }
        $bidang->delete();
        return redirect()->route('bidang.index')->with('success', 'Bidang berhasil dihapus.');
    }
}