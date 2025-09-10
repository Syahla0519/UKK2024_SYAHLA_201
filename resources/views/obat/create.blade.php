<title> Tambah siswa</title>
@extends('layouts-admin.sidebar')
@section('content')

    <div class="container p-0 mt-4 rounded-3 shadow bg-white">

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
    
         <label for="inputText" class="col-sm-4 col-form-label">kategori</label>
            <div class="row mb-3">
            <select name="id_kategori" id="kategori" class="form-control" >
                <option value="" disabled selected>Pilih kategori</option>
                @foreach ($kategori as $ktg)
                    <option value="{{ $ktg->id }}">{{ $ktg->nama_kategori }}</option>
                @endforeach
            </select>
            <br>
        <br>

            
             <label for="inputText" class="col-sm-4 col-form-label">keterangan </label>
    <div class="row mb-3">
        <div class="col-sm-12">
            <input type="text" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror">
            @error('keterangan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
             <label for="inputText" class="col-sm-4 col-form-label">harga</label>
    <div class="row mb-3">
        <div class="col-sm-12">
            <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror">
            @error('harga')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <label for="inputText" class="col-sm-4 col-form-label">stok</label>
        <div class="row mb-3">
        <div class="col-sm-12">
            <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" placeholder="stok">
            @error('stok')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
             <label for="inputText" class="col-sm-4 col-form-label">exp</label>
    <div class="row mb-3">
        <div class="col-sm-12">
            <input type="date" name="exp" class="form-control @error('exp') is-invalid @enderror">
            @error('exp')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

         <label for="inputText" class="col-sm-2 col-form-label">Gambar</label>
    <div class="row mb-3">
        <div class="col-sm-12">
            <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror">
            @error('gambar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan  </button>
                </div>
            </form>
          </div>
        </div>
      </div>
    
                {{-- <label for="email">Email</label>
                <input type="email" name="email" placeholder="Email"> --}}
             
    
        {{-- <select name="id_spp" id="">
                    <option value="" disabled selected>Pilih spp</option>
                    @foreach ($spps as $spp)
                        <option value="{{ $spp->id }}">{{ $spp->nominal }}</option>
                    @endforeach
                </select> --}}
    @endsection
</div>
