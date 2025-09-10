
<title> Tambah pelanggan </title>
@extends('layouts-admin.sidebar')
@section('content')
<div class="container">
    
    <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
              <div class="card-title">
                <h5 class="-title">tambah pelanggan</h5>
            </div>
            <div class="-body">
             <form method="POST" action="{{ route('pelanggan.store') }}" enctype="multipart/form-data">
                @csrf
             <label for="inputText" class="col-sm-4 col-form-label">Username</label>
    <div class="row mb-3">
        <div class="col-sm-12">
            <input type="text" name="username" class="form-control @error('username') is-invalid @enderror">
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
                 <label for="inputText" class="col-sm-4 col-form-label">Password</label>
    <div class="row mb-3">
        <div class="col-sm-12">
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    
                 <label for="inputText" class="col-sm-4 col-form-label">Nama pelanggan</label>
    <div class="row mb-3">
        <div class="col-sm-12">
            <input type="text" name="nama_pelanggan" class="form-control @error('nama_pelanggan') is-invalid @enderror">
            @error('nama_pelanggan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
                 <label for="inputText" class="col-sm-4 col-form-label">Email</label>
    <div class="row mb-3">
        <div class="col-sm-12">
            <input type="text" name="email" class="form-control @error('email') is-invalid @enderror">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
                <label for="inputText" class="col-sm-4 col-form-label">alamat</label>
    <div class="row mb-3">
        <div class="col-sm-12">
            <input type="text" name="alamat" class="form-control @error('alamat') is-invalid @enderror">
            @error('alamat')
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
