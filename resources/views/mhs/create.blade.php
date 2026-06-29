@extends('layouts.app')

@section('content')
<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Input Data Mahasiswa</h5> 
    </div>
    <div class="card-body">
        <form action="{{ route('mhs.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">NIM</label> [cite: 29]
                <input type="text" name="nim" class="form-value form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama</label> [cite: 35]
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label> [cite: 41]
                <input type="text" name="alamat" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Prodi</label> [cite: 47]
                <input type="text" name="prodi" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">No HP</label> [cite: 53]
                <input type="text" name="no_hp" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Simpan Data</button>
            <a href="{{ route('mhs.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection