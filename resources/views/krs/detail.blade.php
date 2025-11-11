@extends('layouts.main')

@section('title', 'Detail KRS')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Detail KRS</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>Mahasiswa:</strong> {{ $krs->mahasiswa->nama }} ({{ $krs->mahasiswa->nim }})</p>
            <p><strong>Mata Kuliah:</strong> {{ $krs->matakuliah->nama_matkul }} ({{ $krs->matakuliah->kode_matkul }})</p>
            <p><strong>Semester Aktif:</strong> {{ $krs->semester }}</p>
            <p><strong>Tahun Ajaran:</strong> {{ $krs->tahun_akademik }}</p>
        </div>
    </div>

    <a href="{{ route('krs.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
