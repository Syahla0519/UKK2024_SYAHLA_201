<title>Obat</title>
@extends('layouts-admin.sidebar')
@section('title','kelas')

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
                <h5 class="card-title">Daftar Kelas</h5>
                <!-- Table with stripped rows -->
                <a href="{{ route('obat.create') }}" class="btn btn-primary">Tambah</a>

                <table class="table table-striped">
                    <thead>
                        <tr class="text-center">
                            <th scope="col">NO</th>
                            <th scope="col">Nama obat</th>
                            <th scope="col"> kategori </th>
                            <th scope="col"> Keterangan </th>
                            <th scope="col"> stok </th>
                            <th scope="col"> harga </th>
                            <th scope="col"> exp </th>
                            <th scope="col"> gambar </th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $no = 1;
                        @endphp
                        @foreach($obat as  $obatItem)

                        <tr class="text-center">
                            <td>{{ $no++}}</td>
                {{-- <td>{{ $obatItem->kode_obat }}</td> --}}
                <td>{{ $obatItem->nama_obat }}</td>
                <td>{{ $obatItem->kategori->nama_kategori }}</td>
                <td>{{ $obatItem->keterangan }}</td>
                <td>{{ $obatItem->stok }}</td>
                <td>RP. {{ number_format($obatItem->harga, 0, ',', '.') }}</td> 
                <td>{{ $obatItem->exp }}</td>
              <td>
                <img src="{{ asset('storage/gambar/'.$obatItem->gambar) }}" alt="" srcset=""  width="100">
              </td>                
                <td>
                    <a href="{{ route('obat.edit', ['id' => $obatItem->id]) }}" class="btn btn-success btn-sm">Edit</a>
                    
                    <form id="deleteForm{{ $obatItem->id }}" action="{{ route('obat.destroy', ['id' => $obatItem->id]) }}" method="POST" style="display: inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="confirmDelete(event)">
                            Hapus</i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
        <script>
    function confirmDelete(event) {
                event.preventDefault(); // Prevent form submission
                Swal.fire({
                    title: 'Apakah anda yakin ingin menghapus data?',
                    text: "Anda tidak akan dapat mengembalikan ini!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, hapus!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // If user confirms, submit the form
                        event.target.closest('form').submit();
                    }
                });
            }
</script> 

</table>


</div>
@endsection
