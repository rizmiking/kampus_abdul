@extends('layouts.main')

@section('title', 'Detail Mahasiswa')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Detail Mahasiswa</h2>

    <div class="card shadow-sm p-4">
        <table class="table table-bordered">
            <tr>
                <th>Nama Lengkap</th>
                <td>{{ $mahasiswa->nama }}</td>
            </tr>
            <tr>
                <th>NIM</th>
                <td>{{ $mahasiswa->nim }}</td>
            </tr>
            <tr>
                <th>Jurusan</th>
                <td>{{ $mahasiswa->jurusan }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $mahasiswa->email }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $mahasiswa->alamat }}</td>
            </tr>
            <tr>
                <th>Dibuat Pada</th>
                <td>{{ $mahasiswa->created_at->format('d M Y, H:i') }}</td>
            </tr>
        </table>

        <div class="d-flex justify-content-between mt-3">
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="btn btn-warning">Edit Data</a>
        </div>
    </div>
</div>
@endsection
