@extends('layouts.main')

@section('title', 'Detail Dosen')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Detail Dosen</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="card-title mb-3">{{ $dosen->nama }}</h4>
            <table class="table table-borderless mb-0">
                <tr>
                    <th width="150">NIP</th>
                    <td>{{ $dosen->nip }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $dosen->email }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{ $dosen->alamat }}</td>
                </tr>
                <tr>
                    <th>Tanggal Dibuat</th>
                    <td>{{ $dosen->created_at->format('d M Y, H:i') }}</td>
                </tr>
                <tr>
                    <th>Terakhir Diperbarui</th>
                    <td>{{ $dosen->updated_at->format('d M Y, H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('dosen.index') }}" class="btn btn-secondary">
            ← Kembali
        </a>
        <div>
            <a href="{{ route('dosen.edit', $dosen->id) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('dosen.destroy', $dosen->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection
