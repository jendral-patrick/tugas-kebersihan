<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FrontController extends Controller
{
    public function index()
    {
        // Data Nilai untuk Tabel & Diagram
        $rankings = Penilaian::join('kelas', 'penilaians.kelas_id', '=', 'kelas.id')
            ->select('kelas.nama_kelas', DB::raw('ROUND(AVG((skor_lantai + skor_jendela + skor_meja) / 3), 1) as skor_akhir'))
            ->groupBy('kelas.id', 'kelas.nama_kelas')
            ->orderBy('skor_akhir', 'desc')
            ->get();

        // Ambil Data Khusus untuk Kartu Highlight
        $terbersih = $rankings->first(); // Mengambil urutan teratas
        $terkotor = ($rankings->count() > 1) ? $rankings->last() : null; // Mengambil urutan terbawah

        $chartLabels = $rankings->pluck('nama_kelas');
        $chartData = $rankings->pluck('skor_akhir');

        // Quotes Acak
        $quotes = [
            "Kebersihan adalah sebagian dari iman.",
            "Lingkungan bersih, belajar jadi nyaman.",
            "Sekolahku sehat, prestasiku hebat!",
            "Satu sampah yang kau buang, satu penyakit yang kau undang."
        ];
        $randomQuote = $quotes[array_rand($quotes)];

        return view('welcome', compact('rankings', 'chartLabels', 'chartData', 'randomQuote', 'terbersih', 'terkotor'));
    }

    public function dataKelas()
    {
        $data_kelas = Kelas::orderBy('nama_kelas', 'asc')->get();
        return view('data-kelas-publik', compact('data_kelas'));
    }
}