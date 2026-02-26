<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $total_kelas = Kelas::count();
        $input_hari_ini = Penilaian::whereDate('tanggal_input', Carbon::today())->count();
        
        // Hitung rata-rata skor total seluruh sekolah
        $rata_rata = Penilaian::selectRaw('AVG((skor_lantai + skor_jendela + skor_meja) / 3) as total_avg')
            ->first()->total_avg ?? 0;

        // Ranking Kelas & Data untuk Diagram
        // Menggunakan join untuk mendapatkan nama kelas
        $rankings = Penilaian::join('kelas', 'penilaians.kelas_id', '=', 'kelas.id')
            ->select(
                'kelas.nama_kelas', 
                DB::raw('ROUND(AVG((skor_lantai + skor_jendela + skor_meja) / 3), 1) as skor_akhir')
            )
            ->groupBy('kelas.id', 'kelas.nama_kelas') // Tambahkan id agar lebih aman di mode strict
            ->orderBy('skor_akhir', 'desc')
            ->get();

        // Siapkan data khusus untuk Chart.js (Array)
        $chartLabels = $rankings->pluck('nama_kelas')->toArray();
        $chartData = $rankings->pluck('skor_akhir')->toArray();

        return view('dashboard', compact(
            'total_kelas', 
            'input_hari_ini', 
            'rata_rata', 
            'rankings', 
            'chartLabels', 
            'chartData'
        ));
    }
}