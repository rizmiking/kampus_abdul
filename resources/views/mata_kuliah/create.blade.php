@extends('layouts.main')

@section('title', 'Tambah Mata Kuliah')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">Tambah Mata Kuliah</h2>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('mata_kuliah.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="kode_mk" class="form-label">Kode Mata Kuliah</label>
                        <input type="text" name="kode_matkul" id="kode_mk" class="form-control"
                            value="{{ old('kode_matkul') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="nama_mk" class="form-label">Nama Mata Kuliah</label>
                        <input type="text" name="nama_matkul" id="nama_matkul" class="form-control"
                            value="{{ old('nama_matkul') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="sks" class="form-label">Jumlah SKS</label>
                        <input type="number" name="sks" id="sks" class="form-control" value="{{ old('sks') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="dosen_id" class="form-label">Dosen Pengampu</label>
                        <select name="dosen_id" id="dosen_id" class="form-select" required>
                            <option value="">-- Pilih Dosen --</option>
                            @foreach ($dosens as $d)
                                <option value="{{ $d->id }}">{{ $d->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="sks" class="form-label">Deskripsi</label>
                        <input type="text" name="deskripsi" id="sks" class="form-control" value="{{ old('deskripsi') }}"
                            required>
                    </div>

                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="{{ route('mata_kuliah.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
@endsection
