<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\KRS;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMahasiswa = Mahasiswa::count();
        $totalDosen = Dosen::count();
        $totalMatkul = MataKuliah::count();
        $totalKRS = KRS::count();

        return view('dashboard.index', compact('totalMahasiswa', 'totalDosen', 'totalMatkul', 'totalKRS'));

    }
}
