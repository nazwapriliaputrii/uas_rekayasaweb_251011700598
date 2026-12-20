<?php
namespace App\Http\Controllers;

use App\Http\Requests\LowonganRequest;
use App\Models\{Bidang, Lowongan};
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $lowongan = Lowongan::with(['perusahaan', 'bidang'])->withCount('lamaran')
            ->when($user->role === 'perusahaan', fn ($q) => $q->where('perusahaan_id', $user->perusahaan->id))
            ->when($request->q, fn ($q, $s) => $q->where('judul', 'like', "%{$s}%"))
            ->latest()->paginate(10)->withQueryString();

        return view('lowongan.index', compact('lowongan'));
    }

    public function create()
    {
        return view('lowongan.form', ['lowongan' => new Lowongan, 'bidang' => Bidang::orderBy('nama')->get()]);
    }

    public function store(LowonganRequest $request)
    {
        $request->user()->perusahaan->lowongan()->create($request->validated());
        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil ditambahkan.');
    }

    public function show(Lowongan $lowongan)
    {
        $lowongan->load(['perusahaan', 'bidang']);
        $user = auth()->user();
        $sudahMelamar = $user->role === 'pelamar'
            && $lowongan->lamaran()->where('pelamar_id', $user->pelamar->id)->exists();

        return view('lowongan.show', compact('lowongan', 'sudahMelamar'));
    }

    public function edit(Lowongan $lowongan)
    {
        $this->izin($lowongan);
        return view('lowongan.form', ['lowongan' => $lowongan, 'bidang' => Bidang::orderBy('nama')->get()]);
    }

    public function update(LowonganRequest $request, Lowongan $lowongan)
    {
        $this->izin($lowongan);
        $lowongan->update($request->validated());
        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroy(Lowongan $lowongan)
    {
        $this->izin($lowongan);
        $lowongan->delete();
        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil dihapus.');
    }

    private function izin(Lowongan $lowongan): void
    {
        $user = auth()->user();
        abort_unless($user->role === 'admin' || $lowongan->perusahaan_id === $user->perusahaan?->id, 403);
    }
}