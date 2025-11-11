<?php

namespace App\Http\Controllers;

use App\Models\KRS;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class KRSController extends Controller
{
    public function index()
    {
        $krs = KRS::with(['mahasiswa', 'matakuliah'])->get();
        return view('krs.index', compact('krs'));
    }

    public function create()
    {
        $mahasiswa = Mahasiswa::all();
        $matakuliah = MataKuliah::all();
        return view('krs.create', compact('mahasiswa', 'matakuliah'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'semester' => 'required',
            'tahun_akademik' => 'required'
        ]);

        KRS::create($request->all());
        return redirect()->route('krs.index')->with('success', 'Data KRS berhasil ditambahkan!');
    }

    public function show($id)
    {
        $krs = KRS::with(['mahasiswa', 'matakuliah'])->findOrFail($id);
        return view('krs.detail', compact('krs'));
    }

    public function edit($id)
    {
        $krs = KRS::findOrFail($id);
        $mahasiswa = Mahasiswa::all();
        $matakuliah = MataKuliah::all();
        return view('krs.edit', compact('krs', 'mahasiswa', 'matakuliah'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'semester' => 'required',
            'tahun_akademik' => 'required'
        ]);

        $krs = KRS::findOrFail($id);
        $krs->update($request->all());
        return redirect()->route('krs.index')->with('success', 'Data KRS berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $krs = KRS::findOrFail($id);
        $krs->delete();
        return redirect()->route('krs.index')->with('success', 'Data KRS berhasil dihapus!');
    }
}
