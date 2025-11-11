@extends('layouts.main')

@section('title', 'Tambah KRS')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Tambah Data KRS</h2>

    <form action="{{ route('krs.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="mahasiswa_id" class="form-label">Mahasiswa</label>
            <select name="mahasiswa_id" class="form-select" required>
                <option value="">-- Pilih Mahasiswa --</option>
                @foreach($mahasiswa as $mhs)
                    <option value="{{ $mhs->id }}">{{ $mhs->nama }} ({{ $mhs->nim }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="mata_kuliah_id" class="form-label">Mata Kuliah</label>
            <select name="mata_kuliah_id" class="form-select" required>
                <option value="">-- Pilih Mata Kuliah --</option>
                @foreach($matakuliah as $mk)
                    <option value="{{ $mk->id }}">{{ $mk->nama_matkul }} ({{ $mk->kode_matkul }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Semester Aktif</label>
            <input type="text" name="semester" class="form-control" placeholder="Contoh: Genap 2025" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun Akademik</label>
            <input type="text" name="tahun_akademik" class="form-control" placeholder="Contoh: 2024/2025" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('krs.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
