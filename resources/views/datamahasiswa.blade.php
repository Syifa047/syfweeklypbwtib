@extends('layouts.backend')

@section('content')
    <div class="container mt-4 mb-4">
        <h3 class="text-center mb-4">Data Mahasiswa</h3>
    </div>
    <a href="/tambahmahasiswa" type="button" class="btn-solid theme-success mb-3">Tambah</a>
    @if (session('success'))
        <div class="alert theme-success" role="alert">
            <p>{{session('success')}}</p>
        </div>
    @endif
    <div class="border rounded overflow-hidden">
    <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th scope="col">NO</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Nim</th>
                    <th scope="col">Prodi</th>
                    <th scope="col">Email</th>
                    <th scope="col">No.Hp</th>
                    <th scope="col">Foto</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1 ?>
                @foreach ($datas as $data)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{$data->nama}}</td>
                    <td>{{$data->nim}}</td>
                    <td>{{$data->prodi}}</td>
                    <td>{{$data->email}}</td>
                    <td>{{$data->nohp}}</td>
                    <td>{{$data->foto}}</td>
                    <td>
                        <button type="button" class="btn-solid theme-primary">Edit</button>
                        <button type="button" class="btn-solid theme-danger">Hapus</button>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection