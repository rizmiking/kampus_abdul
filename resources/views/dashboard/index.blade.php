@extends('layouts.main')

@section('content')
<h1 class="text-2xl font-bold text-gray-900 mb-6">Ringkasan Akademik</h1>

<div class="grid grid-cols-1 gap-6 mb-8 sm:grid-cols-2 lg:grid-cols-4">
    <!-- Total Mahasiswa -->
    <div class="bg-white p-5 rounded-xl shadow-lg border-b-4 border-indigo-500">
        <p class="text-sm font-medium text-gray-500">Total Mahasiswa</p>
        <h2 class="text-3xl font-extrabold text-gray-900 mt-1">{{ $totalMahasiswa }}</h2>
    </div>

    <!-- Total Dosen -->
    <div class="bg-white p-5 rounded-xl shadow-lg border-b-4 border-yellow-500">
        <p class="text-sm font-medium text-gray-500">Total Dosen</p>
        <h2 class="text-3xl font-extrabold text-gray-900 mt-1">{{ $totalDosen }}</h2>
    </div>

    <!-- Total MataKuliah -->
    <div class="bg-white p-5 rounded-xl shadow-lg border-b-4 border-yellow-500">
        <p class="text-sm font-medium text-gray-500">Total MataKuliah</p>
        <h2 class="text-3xl font-extrabold text-gray-900 mt-1">{{ $totalMatkul }}</h2>
    </div>
</div>
@endsection
