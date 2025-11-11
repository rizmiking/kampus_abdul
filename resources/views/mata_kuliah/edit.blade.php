@extends('layouts.main')

@section('title', 'Edit Mata Kuliah')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">Edit Mata Kuliah</h2>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('mata_kuliah.update', $matakuliah->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="kode_mk" class="form-label">Kode Mata Kuliah</label>
                        <input type="text" name="kode_matkul" id="kode_matkul" class="form-control"
                            value="{{ old('kode_matkul', $matakuliah->kode_matkul) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="nama_mk" class="form-label">Nama Mata Kuliah</label>
                        <input type="text" name="nama_matkul" id="nama_matkul" class="form-control"
                            value="{{ old('nama_matkul', $matakuliah->nama_matkul) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="sks" class="form-label">Jumlah SKS</label>
                        <input type="number" name="sks" id="sks" class="form-control"
                            value="{{ old('sks', $matakuliah->sks) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="dosen_id" class="form-label">Dosen Pengampu</label>
                        <select name="dosen_id" id="dosen_id" class="form-select" required>
                            <option value="">-- Pilih Dosen --</option>
                            @foreach ($dosens as $d)
                                <option value="{{ $d->id }}" {{ $d->id == $matakuliah->dosen_id ? 'selected' : '' }}>
                                    {{ $d->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <input type="text" name="deskripsi" id="deskripsi" class="form-control"
                            value="{{ old('deskripsi', $matakuliah->deskripsi) }}" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('mata_kuliah.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection
