<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\Dosen;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index()
    {
        $nomor = "no";
        $mataKuliahs = MataKuliah::with('dosen')->get();
        return view('mata_kuliah.index', compact('mataKuliahs', 'nomor'));
    }

    public function create()
    {
        $dosens = Dosen::all();
        return view('mata_kuliah.create', compact('dosens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_matkul' => 'required|unique:mata_kuliahs',
            'nama_matkul' => 'required',
            'sks' => 'required|numeric',
            'dosen_id' => 'required|exists:dosens,id',
            'deskripsi' => 'required'
        ]);

        MataKuliah::create($request->all());
        return redirect()->route('mata_kuliah.index')->with('success', 'Mata kuliah berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $matakuliah = MataKuliah::findOrFail($id);
        return view('mata_kuliah.detail', compact('matakuliah'));
    }

    public function edit($id)
    {
        $matakuliah = MataKuliah::findOrFail($id);
        $dosens = Dosen::all();
        return view('mata_kuliah.edit', compact('matakuliah', 'dosens'));
    }

    public function update(Request $request, $id)
    {
        $matakuliah = MataKuliah::findOrFail($id);

        
        $request->validate([
            'kode_matkul' => 'required|unique:mata_kuliahs,kode_matkul,' . $id . 'id',
            'nama_matkul' => 'required',
            'sks' => 'required|numeric',
            'dosen_id' => 'required|exists:dosens,id',
            'deskripsi' => 'required'
        ]);

        $matakuliah->update($request->all());
        return redirect()->route('mata_kuliah.index')->with('success', 'Data mata kuliah berhasil diperbarui!');
    }

    public function destroy($id)
    {
        MataKuliah::findOrFail($id)->delete();
        return redirect()->route('mata_kuliah.index')->with('success', 'Data mata kuliah berhasil dihapus!');
    }
}
