@extends('layouts.main')

@section('title', 'Data Dosen')

@section('content')
<div class="container mt-4">
    {{-- Mengubah tampilan atas menjadi H2 yang terpisah --}}
    <h2 class="mb-4">Data Dosen</h2> 

    <a href="{{ route('dosen.create') }}" class="btn btn-success mb-3">+ Tambah Dosen</a>

    {{-- Notifikasi sukses (diambil dari template Mahasiswa) --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Kartu Data Dosen --}}
    <div class="card shadow-sm">
        <div class="card-body">
            {{-- Hapus H5 di sini karena sudah ada H2 di atas --}}
            
            {{-- Menggunakan table-dark pada thead dan menghapus align-middle dari table class --}}
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama & Gelar</th>
                        <th>NIP</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dosen as $i => $dosen)
                    <tr>
                        {{-- Menggunakan $loop->iteration untuk konsistensi --}}
                        <td>{{ $loop->iteration }}</td> 
                        <td>{{ $dosen->nama }}</td>
                        <td>{{ $dosen->nip }}</td>
                        <td>{{ $dosen->email }}</td>
                        <td>{{ $dosen->alamat }}</td>
                        <td>
                            <a href="{{ route('dosen.show', $dosen->id) }}" class="btn btn-info btn-sm">Detail</a>
                            <a href="{{ route('dosen.edit', $dosen->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            {{-- Menambahkan konfirmasi hapus langsung di form --}}
                            <form action="{{ route('dosen.destroy', $dosen->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    {{-- Tambahkan forelse jika ingin ada pesan data kosong, seperti di template Mahasiswa --}}
                    @empty($dosen)
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada data dosen.</td>
                        </tr>
                    @endempty
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection