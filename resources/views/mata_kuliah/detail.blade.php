@extends('layouts.main')

@section('title', 'Detail Mata Kuliah')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Detail Mata Kuliah</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <th>Kode Mata Kuliah</th>
                    <td>{{ $matakuliah->kode_matkul }}</td>
                </tr>
                <tr>
                    <th>Nama Mata Kuliah</th>
                    <td>{{ $matakuliah->nama_matkul }}</td>
                </tr>
                <tr>
                    <th>Jumlah SKS</th>
                    <td>{{ $matakuliah->sks }}</td>
                </tr>
                <tr>
                    <th>Dosen Pengampu</th>
                    <td>{{ $matakuliah->dosen->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $matakuliah->deskripsi}}</td>
                </tr>
            </table>

            <a href="{{ route('mata_kuliah.index') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('mata_kuliah.edit', $matakuliah->id) }}" class="btn btn-warning">Edit</a>
        </div>
    </div>
</div>
@endsection
