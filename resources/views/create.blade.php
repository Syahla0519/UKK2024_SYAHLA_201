      
      <title> Tambah siswa</title>
@extends('layouts-admin.sidebar')
@section('content')

<div class="container">

    <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
              <div class="card-title">
                <h5 class="-title">tambah siswa</h5>
            </div>
            <div class="-body">
             <form method="POST" action="{{ route('obat.store') }}" enctype="multipart/form-data">
                @csrf
      
      <label for="inputText" class="col-sm-4 col-form-label">Nama_obat </label>
        <div class="row mb-3">
            <div class="col-sm-12">
                <input type="text" name="nama_obat" class="form-control @error('nama_obat') is-invalid @enderror">
                @error('nama_obat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan  </button>
                </div>
            </form>
          </div>
        </div>
      </div>
        @endsection
</div>
