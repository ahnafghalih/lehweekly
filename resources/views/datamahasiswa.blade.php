@extends('layouts.backend')

@section('content')

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">

            <h3 class="text-center">Data Mahasiswa</h3>

            <a href="/tambahmahasiswa" class="btn btn-success mt-4">
                Tambah +
            </a>
            @if ( session('success'))
            <div class="alert alert-success" role="alert">
                    {{ session (success) }}
                </div>
                
            @endif

            <table class="table table-bordered mt-3">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Prodi</th>
                        <th>Email</th>
                        <th>No.HP</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1; ?>

                    @foreach ($datas as $data)
                    <tr>
                        <th>{{ $no++ }}</th>
                        <td>{{ $data->nama }}</td>
                        <td>{{ $data->nim }}</td>
                        <td>{{ $data->prodi }}</td>
                        <td>{{ $data->email }}</td>

                        <td>
                            {{ str_starts_with($data->nohp, '+62') ? $data->nohp : '+62' . ltrim($data->nohp, '0') }}
                        </td>

                        <td>{{ $data->foto }}</td>

                        <td>
                            <button type="button" class="btn btn-primary">
                                Edit
                            </button>

                            <button type="button" class="btn btn-danger">
                                Hapus
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>

@endsection
