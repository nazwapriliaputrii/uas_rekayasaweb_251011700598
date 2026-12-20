<?php
namespace App\Http\Controllers;

use App\Models\{Lamaran, Lowongan};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LamaranController extends Controller
{
    public function store(Lowongan $lowongan)
    {
        $pelamar = auth()->user()->pelamar;

        if (! $pelamar->cv_path) {
            return back()->with('error', 'Unggah CV terlebih dahulu sebelum melamar.');
        }

        try {
            DB::transaction(function () use ($lowongan, $pelamar) {
                $lowongan = Lowongan::lockForUpdate()->findOrFail($lowongan->id);

                if ($lowongan->batas_waktu->isPast()) {
                    throw new \DomainException('Lowongan sudah ditutup.');
                }
                if ($lowongan->lamaran()->where('pelamar_id', $pelamar->id)->exists()) {
                    throw new \DomainException('Kamu sudah melamar lowongan ini.');
                }
                $lowongan->lamaran()->create(['pelamar_id' => $pelamar->id]);
            });
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('lamaran.saya')->with('success', 'Lamaran berhasil dikirim.');
    }

    public function saya()
    {
        $lamaran = auth()->user()->pelamar->lamaran()
            ->with('lowongan.perusahaan')->latest()->paginate(10);
        return view('lamaran.saya', compact('lamaran'));
    }

    public function index(Lowongan $lowongan)
    {
        $this->izin($lowongan);
        $lamaran = $lowongan->lamaran()->with('pelamar.user')->latest()->paginate(10);
        return view('lamaran.index', compact('lowongan', 'lamaran'));
    }

    public function update(Request $request, Lamaran $lamaran)
    {
        $this->izin($lamaran->lowongan);
        $data = $request->validate(['status' => ['required', 'in:menunggu,diterima,ditolak']],
            ['status.required' => 'Status wajib dipilih.', 'status.in' => 'Status tidak valid.']);
        $lamaran->update($data);

        return back()->with('success', 'Status lamaran diperbarui.');
    }

    private function izin(Lowongan $lowongan): void
    {
        $user = auth()->user();
        abort_unless($user->role === 'admin' || $lowongan->perusahaan_id === $user->perusahaan?->id, 403);
    }
}