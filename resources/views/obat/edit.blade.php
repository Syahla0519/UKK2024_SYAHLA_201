<title> edit obat </title>
@extends('layouts-admin.sidebar')
@section('content')
    <div class="container p-0 mt-4 rounded-3 shadow bg-white">

    <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
              <div class="card-title">
                <h5 class="-title">edit obat</h5>
            </div>
            <div class="-body">
             <form method="POST" action="{{ route('obat.update', $obat->id) }}" enctype="multipart/form-data">
                @method('PUT')
                @csrf
    
         <label for="inputText" class="col-sm-4 col-form-label">nama obat</label>
              <div class="row mb-3">
                  <div class="col-sm-12">
                    <input type="text" name="nama_obat" value="{{ $obat->nama_obat }}" class="form-control">
                  </div>
                </div>
    
           <label for="inputText" class="col-sm-4 col-form-label">Nama kategori</label>
    <div class="row mb-3">
        <div class="col-sm-12">
        <select name="id_kategori" id="" class="form-control">
            @foreach ($kategori as $ktg)
                <option value="{{ $ktg->id }}" {{ $ktg->id == $obat->id_kategori ? "selected" : "" }}>{{ $ktg->nama_kategori }}</option>
            @endforeach
        </select>
        </div>
        <br>

         <label for="inputText" class="col-sm-4 col-form-label">keterangan</label>
              <div class="row mb-3">
                  <div class="col-sm-12">
                    <input type="text" name="keterangan" value="{{ $obat->keterangan }}" class="form-control">
                  </div>
                </div>


               <label for="inputText" class="col-sm-4 col-form-label">harga</label>
        <div class="row mb-3">
        <div class="col-sm-12">
            <input type="number" name="harga" value="{{ $obat->harga }}" class="form-control">
        </div>
    </div>
             <label for="inputText" class="col-sm-4 col-form-label">stok</label>
    <div class="row mb-3">
        <div class="col-sm-12">
            <input type="text" name="stok" value="{{ $obat->stok }}" class="form-control @error('stok') is-invalid @enderror">
            @error('stok')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
             <label for="inputText" class="col-sm-4 col-form-label">exp</label>
    <div class="row mb-3">
        <div class="col-sm-12">
            <input type="date" name="exp" value="{{ $obat->exp }}" class="form-control @error('exp') is-invalid @enderror">
            @error('exp')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

          </div>
                <img src="{{ asset('storage/gambar/'.$obat->gambar) }}" alt=""   class="w-100 rounded-3">
                <label for="inputText" class="col-sm-2 col-form-label" >gambar</label>
                <div class="row mb-3">
                    <div class="col-sm-12">
                      <input type="file" value="{{ $obat->gambar }}" name="gambar" class="form-control">
                    </div>
                  </div>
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
