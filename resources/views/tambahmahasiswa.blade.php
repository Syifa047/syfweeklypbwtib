@extends('layouts.backend')

@section('content')

    <div class="container mt-4 mb-4">
        <h3>Tambah Data Mahasiswa</h3>
    </div>

    <div class="card" style="max-width: 520px">
        <div class="card-body">
            <div class="row">
                
                <form method="POST" action="/insertmahasiswa" enctype="multipart/from-data">
                    @csrf     
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama">
                        </div>
                        <div class="mb-3">
                            <label for="nim" class="form-label">nim</label>
                            <input type="text" class="form-control" id="nim" name="nim">
                        </div>
                        <div class="mb-3">
                            <label for="Prodi" class="form-label">prodi</label>
                            <input type="text" class="form-control" id="prodi" name="prodi">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">email</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                        <div class="mb-3">
                            <label for="nohp" class="form-label">No HP</label>
                            <input type="number" class="form-control" id="nohp" name="nohp">
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto</label>
                            <input type="text" class="form-control" id="foto" name="foto">
                        </div>

                        <button type="submit" class="btn-solid theme-primary">Submit</button>
                </form>
  
            </div>
        </div>
    </div>

@endsection