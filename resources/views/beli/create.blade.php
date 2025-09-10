<title> beli obat</title>
@extends('app1.app')
@section('content')

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <div class="container p-0 mt-4 rounded-3 shadow bg-white">

    <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
              <div class="card-title">
                <h5 class="-title">beli obat</h5>
            </div>
            <div class="-body">
             <form method="POST" action="{{ route('beli.store') }}" enctype="multipart/form-data">
                @csrf
                

                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">Nama Pengguna</label>
                                    <select class="form-select" id="exampleFormControlSelect1" name="id_user">
                                        @if (Auth::check())
                                        <option value="{{ Auth::id() }}" selected>{{ Auth::user()->name }}</option>
                                        @endif
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">Nama Pelanggan</label>
                                    <select class="form-select" id="exampleFormControlSelect1" name="id_pelanggan">
                                        @foreach ($pelanggan as $data)
                                        @if ($data->nama_pelanggan)
                                        <option value="{{ $data->id_pelanggan }}">{{ $data->nama_pelanggan }}
                                        </option>
                                        @endif
                                        @endforeach
                                    </select>
                                </div>

            
                        <label for="inputText" class="col-sm-2 col-form-label">Pembayaran</label>
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <select class="form-select form-select-sm mb-1" name="id_pembayaran" id="id_pembayaran" class="form-control @error('role') is-invalid @enderror"
                                                                aria-label="Large select example" id="role" width="200px" >
                                                                    @foreach ($pembayaran as $data)

                                                         <option value="{{ $data->id }}">{{ $data->role }}</option>
                                                                    @endforeach
                                                                  <option value="" disabled selected>Pilih pembayaran</option>
                                                                  
                                                                </select>
                                                                @error('role')
                                                                <div class="invalid-feedback">
                                                                    {{ $message }}
                                                                </div>
                                                                @enderror
                                                        </div>
                                                    </div>

            <label for="inputText" class="col-sm-4 col-form-label">Tanggal Bayar</label>
            <div class="row mb-3">
                <div class="col-sm-12">
                    <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror">
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
                    <label for="inputText" class="col-sm-4 col-form-label">obat</label>
        <div class="row mb-3">
            <select name="id_obat" id="id_obat" class="form-control">
                <option value="" disabled selected>Pilih obat</option>
                @foreach ($obat as $obatItem)
                    <option value="{{ $obatItem->id }}" data-harga="{{ $obatItem->harga }}">{{ $obatItem->nama_obat }} harganya {{ $obatItem->harga }} </option>
                @endforeach
            </select>
        </div>

</div>

        <label for="inputText" class="col-sm-4 col-form-label">Jumlah </label>
        <div class="row mb-3">
            <div class="col-sm-12">
                <input type="number" name="jumlah" id="jumlah" class="form-control @error('jumlah') is-invalid @enderror">
                @error('jumlah')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <label for="inputText" class="col-sm-4 col-form-label">Total Harga</label>
        <div class="row mb-3">
            <div class="col-sm-12">
                <input type="text" name="total" id="total" class="form-control" readonly>
            </div>
        </div>

<script>
    document.getElementById('id_obat').addEventListener('change', function() {
        var selectedObat = this.options[this.selectedIndex];
        var harga = parseFloat(selectedObat.dataset.harga);
        var jumlah = parseFloat(document.getElementById('jumlah').value);
        var totalHarga = harga * jumlah;
        document.getElementById('total').value = totalHarga;
    });

    document.getElementById('jumlah').addEventListener('input', function() {
        var selectedObat = document.getElementById('id_obat').options[document.getElementById('id_obat').selectedIndex];
        var harga = parseFloat(selectedObat.dataset.harga);
        var jumlah = parseFloat(this.value);
        var totalHarga = harga * jumlah;
        document.getElementById('total').value = totalHarga;
    });

</script>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan  </button>
                </div>
            </form>
          </div>
        </div>
        
      </div>
    @endsection
</div>

