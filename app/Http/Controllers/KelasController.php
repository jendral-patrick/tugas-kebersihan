<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Menampilkan daftar semua kelas.
     */
    public function index()
    {
        $all_kelas = Kelas::all(); 
        return view('kelas.index', compact('all_kelas'));
    }

    /**
     * Menampilkan form untuk menambah kelas baru.
     */
    public function create()
    {
        return view('kelas.create');
    }

    /**
     * Menyimpan data kelas baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'nama_walikelas' => 'required',
        ]);

        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'nama_walikelas' => $request->nama_walikelas,
        ]);

        return redirect()->route('kelas.index')->with('success', 'Data Kelas Berhasil Disimpan!');
    }

    /**
     * Menampilkan form untuk mengedit data kelas.
     */
    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        return view('kelas.edit', compact('kelas'));
    }

    /**
     * Memperbarui data kelas di database.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'nama_walikelas' => 'required',
        ]);

        $kelas = Kelas::findOrFail($id);
        $kelas->update([
            'nama_kelas' => $request->nama_kelas,
            'nama_walikelas' => $request->nama_walikelas,
        ]);

        return redirect()->route('kelas.index')->with('success', 'Data Kelas Berhasil Diperbarui!');
    }

    /**
     * Menghapus data kelas dari database.
     */
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return redirect()->route('kelas.index')->with('success', 'Data Kelas Berhasil Dihapus!');
    }
}