@extends('layouts.main')

@section('title', 'Data Mata Kuliah')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Data Mata Kuliah</h2>

    <a href="{{ route('mata_kuliah.create') }}" class="btn btn-success mb-3">+ Tambah Mata Kuliah</a>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>{{ $nomor }}</th>
                        <th>Kode</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Dosen Pengampu</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mataKuliahs as $mk)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $mk->kode_matkul }}</td>
                            <td>{{ $mk->nama_matkul }}</td>
                            <td>{{ $mk->sks }}</td>
                            <td>{{ $mk->dosen->nama ?? '-' }}</td>
                            <td>{{ $mk->deskripsi }}</td>
                            <td>
                                <a href="{{ route('mata_kuliah.show', $mk->id) }}" class="btn btn-info btn-sm">Detail</a>
                                <a href="{{ route('mata_kuliah.edit', $mk->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('mata_kuliah.destroy', $mk->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada data mata kuliah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
