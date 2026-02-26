<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $fillable = ['nama_kelas', 'nama_walikelas'];

    // Satu kelas bisa punya banyak data penilaian
    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'kelas_id');
    }
    
}