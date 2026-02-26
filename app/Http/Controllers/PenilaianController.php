<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PenilaianController extends Controller
{
    /**
     * Menampilkan form input nilai.
     * Variabel disesuaikan menjadi $list_kelas agar terbaca di Blade.
     */
    public function create() {
        $list_kelas = Kelas::all();
        return view('penilaian.create', compact('list_kelas'));
    }

    /**
     * Menyimpan data penilaian ke database.
     */
    public function store(Request $request) {
        $request->validate([
            'kelas_id' => 'required',
            'skor_lantai' => 'required|numeric|min:0|max:100',
            'skor_jendela' => 'required|numeric|min:0|max:100',
            'skor_meja' => 'required|numeric|min:0|max:100',
            'foto_bukti' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->all();
        $data['tanggal_input'] = now();

        // Logika Upload Foto ke folder public/uploads
        if ($request->hasFile('foto_bukti')) {
            $nama_file = time().'.'.$request->foto_bukti->extension();
            $request->foto_bukti->move(public_path('uploads'), $nama_file);
            $data['foto_bukti'] = $nama_file;
        }

        Penilaian::create($data);

        return redirect()->route('dashboard')->with('success', 'Nilai berhasil dikirim!');
    }

    /**
     * Menampilkan rekap nilai dan fitur Cetak PDF.
     */
    public function index(Request $request)
    {
        $query = Penilaian::with('kelas');

        // Filter Tanggal jika diisi
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_input', [$request->start_date, $request->end_date]);
        }

        $rekap = $query->latest()->get();

        // Logika Cetak PDF
        if ($request->get('action') == 'cetak') {
            $pdf = Pdf::loadView('penilaian.cetak', compact('rekap'));
            return $pdf->download('rekap-kebersihan-'.date('Y-m-d').'.pdf');
        }

        return view('penilaian.index', compact('rekap'));
    }
    public function destroy(Penilaian $penilaian)
{
    // Hapus foto bukti jika ada di folder public/uploads
    if ($penilaian->foto_bukti && file_exists(public_path('uploads/' . $penilaian->foto_bukti))) {
        unlink(public_path('uploads/' . $penilaian->foto_bukti));
    }

    $penilaian->delete();

    return redirect()->route('penilaian.index')->with('success', 'Data penilaian berhasil dihapus!');
}

public function edit(Penilaian $penilaian)
{
    $list_kelas = Kelas::all();
    return view('penilaian.edit', compact('penilaian', 'list_kelas'));
}

public function update(Request $request, Penilaian $penilaian)
{
    $request->validate([
        'kelas_id' => 'required',
        'skor_lantai' => 'required|numeric|min:0|max:100',
        'skor_jendela' => 'required|numeric|min:0|max:100',
        'skor_meja' => 'required|numeric|min:0|max:100',
        'foto_bukti' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
    ]);

    $data = $request->all();

    if ($request->hasFile('foto_bukti')) {
        // Hapus foto lama jika ada
        if ($penilaian->foto_bukti && file_exists(public_path('uploads/' . $penilaian->foto_bukti))) {
            unlink(public_path('uploads/' . $penilaian->foto_bukti));
        }
        
        $nama_file = time().'.'.$request->foto_bukti->extension();
        $request->foto_bukti->move(public_path('uploads'), $nama_file);
        $data['foto_bukti'] = $nama_file;
    }

    $penilaian->update($data);

    return redirect()->route('penilaian.index')->with('success', 'Data penilaian berhasil diperbarui!');
}
}