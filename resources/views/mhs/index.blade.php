@extends('layouts.app')

@body
@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Laporan Data Mahasiswa</h5> 
        <a href="{{ route('mhs.create') }}" class="btn btn-light btn-sm">Tambah Mahasiswa</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>NIM</th> [cite: 29]
                    <th>Nama</th> [cite: 35]
                    <th>Alamat</th> [cite: 41]
                    <th>Prodi</th> [cite: 47]
                    <th>No HP</th> [cite: 53]
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswa as $row)
                <tr>
                    <td>{{ $row->nim }}</td>
                    <td>{{ $row->nama }}</td>
                    <td>{{ $row->alamat }}</td>
                    <td>{{ $row->prodi }}</td>
                    <td>{{ $row->no_hp }}</td>
                    <td>
                        <a href="{{ route('mhs.edit', $row->nim) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('mhs.destroy', $row->nim) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button> 
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data mahasiswa.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection