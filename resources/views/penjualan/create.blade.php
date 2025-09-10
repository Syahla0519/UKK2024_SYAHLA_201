<title> Tambah penjualan</title>
@extends('layouts-admin.sidebar')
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
                <h5 class="-title">tambah penjualan</h5>
            </div>
            <div class="-body">
             <form method="POST" action="{{ route('penjualan.store') }}" enctype="multipart/form-data">
                @csrf
                
                

                <label for="inputText" class="col-sm-4 col-form-label">Nama user</label>
            <div class="row mb-3">
                <select name="id_user" id="id_user" class="form-control">
                    <option value="" disabled selected>Pilih user</option>
                    @foreach ($user as $userItem)
                        <option value="{{ $userItem->id }}">{{ $userItem->name }}</option>
                    @endforeach
                </select>
            </div>

                <label for="inputText" class="col-sm-4 col-form-label">Nama pelanggan</label>
            <div class="row mb-3">
                <select name="id_pelanggan" id="nama_pelanggan" class="form-control">
                    <option value="" disabled selected>Pilih pelanggan</option>
                    @foreach ($pelanggan as $pelangganItem)
                        <option value="{{ $pelangganItem->id }}">{{ $pelangganItem->nama_pelanggan }}</option>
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

