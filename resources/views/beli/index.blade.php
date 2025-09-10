<title>beli obat</title>
@extends('app1.app')
@section('title','beli obat')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

    <div class="container p-0 mt-4 rounded-3 shadow bg-white">

    <div class="col-lg-12">
        
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Daftar beli obat</h5>

                <!-- Table with stripped rows -->                
                <table class="table table-striped">
                    <thead>
                        <tr class="text-center">
                            <th scope="col">NO</th>
                            <th scope="col">nama obat</th>
                            <th scope="col">pembayaran</th>
                            <th scope="col">Tanggal Bayar</th>
                            <th scope="col">Jumlah Bayar</th>
                            <th scope="col">total harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penjualan as $index => $penjualanItem)
                        <tr class="text-center">
                            <td>{{ $index + 1 }}</td>
                <td>{{ $penjualanItem->obat->nama_obat }}</td>
                <td>{{ $penjualanItem->pembayaran->role }}</td>
                <td>{{ \Carbon\Carbon::parse($penjualanItem->tanggal)->format('d F Y') }}</td>
                <td>{{ $penjualanItem->jumlah }}</td>
                <td>{{ $penjualanItem->total}}</td>
                {{-- <td><a href="{{ route('penjualan.cetaksiswa')}}" class="btn btn-warning btn-sm">cetak laporan</a> --}}

            <td>
            </tr>
            @endforeach
        </tbody>
    </table>


    </div>
@endsection
