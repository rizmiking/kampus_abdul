@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<div class="container mx-auto mt-6">
   

    <h2 class="text-lg text-gray-700 mb-4">📊 Ringkasan Akademik</h2>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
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

        <!-- Total Mata Kuliah -->
        <div class="bg-white p-5 rounded-xl shadow-lg border-b-4 border-green-500">
            <p class="text-sm font-medium text-gray-500">Total Mata Kuliah</p>
            <h2 class="text-3xl font-extrabold text-gray-900 mt-1">{{ $totalMatkul }}</h2>
        </div>


        <!-- Total Mata KRS -->
        <div class="bg-white p-5 rounded-xl shadow-lg border-b-4 border-green-500">
            <p class="text-sm font-medium text-gray-500">Total KRS</p>
            <h2 class="text-3xl font-extrabold text-gray-900 mt-1">{{ $totalKRS }}</h2>
        </div>
    </div>
</div>
@endsection
