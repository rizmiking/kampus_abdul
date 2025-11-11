@extends('layouts.main')

@section('title', 'Edit KRS')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Data KRS</h2>

    <form action="{{ route('krs.update', $krs->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="mahasiswa_id" class="form-label">Mahasiswa</label>
            <select name="mahasiswa_id" class="form-select" required>
                @foreach($mahasiswa as $mhs)
                    <option value="{{ $mhs->id }}" {{ $mhs->id == $krs->mahasiswa_id ? 'selected' : '' }}>
                        {{ $mhs->nama }} ({{ $mhs->nim }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="mata_kuliah_id" class="form-label">Mata Kuliah</label>
            <select name="mata_kuliah_id" class="form-select" required>
                @foreach($matakuliah as $mk)
                    <option value="{{ $mk->id }}" {{ $mk->id == $krs->mata_kuliah_id ? 'selected' : '' }}>
                        {{ $mk->nama_matkul }} ({{ $mk->kode_matkul }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Semester Aktif</label>
            <input type="text" name="semester" value="{{ $krs->semester }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun Ajaran</label>
            <input type="text" name="tahun_akademik" value="{{ $krs->tahun_akademik }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('krs.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
