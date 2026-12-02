@extends('layouts.backend')

@section('content')
    <div class="text-center mt-4">
        <h2>Tambah Data Mahasiswa</h2>
    </div>

    <div class="row justify-content-center mt-3">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <form action="/insertmahasiswa" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" 
                            id="nama" name="nama" required>
                        </div>

                        <div class="mb-3">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" class="form-control"
                             id="nim" name="nim" required>
                        </div>

                        <div class="mb-3">
                            <label for="prodi" class="form-label">Prodi</label>
                            <input type="text" class="form-control"
                             id="prodi" name="prodi" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control"
                             id="email" name="email" required>
                        </div>

                        <div class="mb-3">
                            <label for="nohp" class="form-label">No Hp</label>
                            <input type="number" class="form-control"
                             id="nohp" name="nohp" required>
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto</label>
                            <input type="text" class="form-control"
                             id="foto" name="foto" required>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Submit
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
