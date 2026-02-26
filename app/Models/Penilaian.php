<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;

    protected $fillable = [
        'kelas_id',
        'skor_lantai',
        'skor_jendela',
        'skor_meja',
        'catatan',
        'foto_bukti',
        'tanggal_input'
    ];

    // INI YANG KURANG: Hubungkan Penilaian ke Model Kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}