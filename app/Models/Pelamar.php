<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelamar extends Model
{
    use HasFactory;
    protected $table = 'pelamar';
    protected $fillable = ['user_id','no_hp','cv_path'];

    public function user() { return $this->belongsTo(User::class); }
    public function lamaran() { return $this->hasMany(Lamaran::class); }
    public function lowongan() { return $this->belongsToMany(Lowongan::class, 'lamaran'); }
}