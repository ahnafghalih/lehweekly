@extends('layouts.backend')

@section('content')
<div class="container mt-4">
    <h3>Tambah Data Mahasiswa</h3>

    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Prodi</label>
            <input type="text" name="prodi" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>No. HP</label>
            <input type="tel" name="nohp" class="form-control"
                   placeholder="+6282345321678"
                   pattern="\+62[0-9]{8,13}" required>
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="text" name="foto" class="form-control"
                   placeholder="contoh: foto.png">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="/datamahasiswa" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
