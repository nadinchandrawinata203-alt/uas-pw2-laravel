<?php

namespace App\Http/Controllers;

use App\Models\Mhs;
use Illuminate\Http\Request;

class MhsController extends Controller
{
    // Menampilkan Laporan / Data Mahasiswa 
    public function index()
    {
        $mahasiswa = Mhs::all();
        return view('mhs.index', compact('mahasiswa'));
    }

    // Form Input Data
    public function create()
    {
        return view('mhs.create');
    }

    // Proses Simpan Input
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mhs,nim',
            'nama' => 'required',
            'alamat' => 'required',
            'prodi' => 'required',
            'no_hp' => 'required',
        ]);

        Mhs::create($request->all());
        return redirect()->route('mhs.index')->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    // Form Edit Data
    public function edit($nim)
    {
        $mhs = Mhs::findOrFail($nim);
        return view('mhs.edit', compact('mhs'));
    }

    // Proses Update Data
    public function update(Request $request, $nim)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'prodi' => 'required',
            'no_hp' => 'required',
        ]);

        $mhs = Mhs::findOrFail($nim);
        $mhs->update($request->all());
        return redirect()->route('mhs.index')->with('success', 'Data mahasiswa berhasil diubah!');
    }

    // Proses Delete Data 
    public function destroy($nim)
    {
        $mhs = Mhs::findOrFail($nim);
        $mhs->delete();
        return redirect()->route('mhs.index')->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}