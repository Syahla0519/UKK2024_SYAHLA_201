<title> Tambah siswa</title>
@extends('layouts-admin.sidebar')
@section('content')

    <div class="container p-0 mt-4 rounded-3 shadow bg-white">

    <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
              <div class="card-title">
                <h5 class="-title">tambah kategori</h5>
            </div>
            <div class="-body">
             <form method="POST" action="{{ route('kategori.store') }}" enctype="multipart/form-data">
                @csrf
    
             <label for="inputText" class="col-sm-4 col-form-label">Nama kategori </label>
    <div class="row mb-3">
        <div class="col-sm-12">
            <input type="text" name="nama_kategori" class="form-control @error('nama_kategori') is-invalid @enderror">
            @error('nama_kategori')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

    <br><br>
    
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan  </button>
                </div>
            </form>
          </div>
        </div>
      </div>
    
    @endsection
</div>
