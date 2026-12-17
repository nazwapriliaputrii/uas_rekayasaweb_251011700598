<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lowongan extends Model
{
    use HasFactory;
    protected $table = 'lowongan';
    protected $fillable = ['perusahaan_id','bidang_id','judul','deskripsi','jenis','batas_waktu'];
    protected $casts = ['batas_waktu' => 'datetime'];

    public function perusahaan() { return $this->belongsTo(Perusahaan::class); }
    public function bidang() { return $this->belongsTo(Bidang::class); }
    public function lamaran() { return $this->hasMany(Lamaran::class); }
}