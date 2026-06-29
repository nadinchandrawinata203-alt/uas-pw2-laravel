@extends('layouts.app')

@section('content')
<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">Edit Data Mahasiswa</h5> 
    </div>
    <div class="card-body">
        <form action="{{ route('mhs.update', $mhs->nim) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">NIM (Tidak dapat diubah)</label> [cite: 29]
                <input type="text" class="form-control" value="{{ $mhs->nim }}" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama</label> [cite: 35]
                <input type="text" name="nama" class="form-control" value="{{ $mhs->nama }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label> [cite: 41]
                <input type="text" name="alamat" class="form-control" value="{{ $mhs->alamat }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Prodi</label> [cite: 47]
                <input type="text" name="prodi" class="form-control" value="{{ $mhs->prodi }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">No HP</label> [cite: 53]
                <input type="text" name="no_hp" class="form-control" value="{{ $mhs->no_hp }}" required>
            </div>
            <button type="submit" class="btn btn-warning">Update Data</button>
            <a href="{{ route('mhs.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection