<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LowonganResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'deskripsi' => $this->deskripsi,
            'jenis' => $this->jenis,
            'batas_waktu' => $this->batas_waktu->toDateTimeString(),
            'status' => $this->batas_waktu->isPast() ? 'tutup' : 'buka',
            'perusahaan' => $this->whenLoaded('perusahaan', fn () => $this->perusahaan->nama),
            'bidang' => $this->whenLoaded('bidang', fn () => $this->bidang->nama),
            'jumlah_lamaran' => $this->whenCounted('lamaran'),
        ];
    }
}