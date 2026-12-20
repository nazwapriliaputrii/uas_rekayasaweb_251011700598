<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\LowonganRequest;
use App\Http\Resources\LowonganResource;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LowonganController extends ApiController
{
    public function index(Request $request)
    {
        $perPage = max(1, min(50, (int) $request->query('per_page', 10)));

        $p = Lowongan::with(['perusahaan', 'bidang'])->withCount('lamaran')
            ->when($request->q, fn ($q, $s) => $q->where('judul', 'like', "%{$s}%"))
            ->when($request->bidang_id, fn ($q, $v) => $q->where('bidang_id', $v))
            ->when($request->jenis, fn ($q, $v) => $q->where('jenis', $v))
            ->when($request->status === 'buka', fn ($q) => $q->where('batas_waktu', '>', now()))
            ->when($request->status === 'tutup', fn ($q) => $q->where('batas_waktu', '<=', now()))
            ->latest()->paginate($perPage)->withQueryString();

        return $this->ok([
            'items' => LowonganResource::collection($p)->resolve(),
            'meta' => [
                'current_page' => $p->currentPage(),
                'last_page' => $p->lastPage(),
                'per_page' => $p->perPage(),
                'total' => $p->total(),
            ],
        ], 'Daftar lowongan.');
    }

    public function show(Lowongan $lowongan)
    {
        $lowongan->load(['perusahaan', 'bidang'])->loadCount('lamaran');
        return $this->ok(new LowonganResource($lowongan), 'Detail lowongan.');
    }

    public function store(LowonganRequest $request)
    {
        $lowongan = $request->user()->perusahaan->lowongan()->create($request->validated());
        $lowongan->load(['perusahaan', 'bidang']);
        return $this->ok(new LowonganResource($lowongan), 'Lowongan berhasil dibuat.', 201);
    }

    public function update(LowonganRequest $request, Lowongan $lowongan)
    {
        $this->izin($request, $lowongan);
        $lowongan->update($request->validated());
        $lowongan->load(['perusahaan', 'bidang']);
        return $this->ok(new LowonganResource($lowongan), 'Lowongan berhasil diubah.');
    }

    public function destroy(Request $request, Lowongan $lowongan)
    {
        $this->izin($request, $lowongan);
        $lowongan->delete();
        return $this->ok(null, 'Lowongan berhasil dihapus.');
    }

    public function lamar(Request $request, Lowongan $lowongan)
    {
        $pelamar = $request->user()->pelamar;

        if (! $pelamar->cv_path) {
            return $this->fail('Unggah CV terlebih dahulu sebelum melamar.', 422);
        }

        try {
            $lamaran = DB::transaction(function () use ($lowongan, $pelamar) {
                $l = Lowongan::lockForUpdate()->findOrFail($lowongan->id);

                if ($l->batas_waktu->isPast()) {
                    throw new \DomainException('Lowongan sudah ditutup.');
                }
                if ($l->lamaran()->where('pelamar_id', $pelamar->id)->exists()) {
                    throw new \DomainException('Kamu sudah melamar lowongan ini.');
                }
                return $l->lamaran()->create(['pelamar_id' => $pelamar->id]);
            });
        } catch (\DomainException $e) {
            return $this->fail($e->getMessage(), 422);
        }

        return $this->ok(['id' => $lamaran->id, 'status' => $lamaran->status], 'Lamaran berhasil dikirim.', 201);
    }

    private function izin(Request $request, Lowongan $lowongan): void
    {
        $user = $request->user();
        abort_unless($user->role === 'admin' || $lowongan->perusahaan_id === $user->perusahaan?->id, 403);
    }
}