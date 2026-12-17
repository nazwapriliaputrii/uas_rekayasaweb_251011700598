<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    use HasFactory;
    protected $table = 'perusahaan';
    protected $fillable = ['user_id','nama','alamat'];

    public function user() { return $this->belongsTo(User::class); }
    public function lowongan() { return $this->hasMany(Lowongan::class); }
    public function lamaran() { return $this->hasManyThrough(Lamaran::class, Lowongan::class); }
}