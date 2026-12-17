<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lamaran extends Model
{
    use HasFactory;
    protected $table = 'lamaran';
    protected $fillable = ['lowongan_id','pelamar_id','status'];

    public function lowongan() { return $this->belongsTo(Lowongan::class); }
    public function pelamar() { return $this->belongsTo(Pelamar::class); }
}