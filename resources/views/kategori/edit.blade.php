
<title>  edit kategori</title>

@extends('layouts-admin.sidebar')
@section('content')


    <div class="container p-0 mt-4 rounded-3 shadow bg-white">

  
  <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
            <div class="card-title">
              <h5 class="-title">Edit kategori </h5>
          </div>
          <div class="-body">
           <form method="POST" action="{{ route('kategori.update', ['id' => $id]) }}" enctype="multipart/form-data">
              @method('PUT')
              @csrf
              <label for="inputText" class="col-sm-4 col-form-label">nama kategori</label>
              <div class="row mb-3">
                  <div class="col-sm-12">
                    <input type="text" name="nama_kategori" value="{{ $kategoriitem->nama_kategori }}" class="form-control">
                  </div>
                </div>
              <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Save</button>
              </div>
          </form>
        </div>
      </div>
    </div>
  @endsection
</div>
