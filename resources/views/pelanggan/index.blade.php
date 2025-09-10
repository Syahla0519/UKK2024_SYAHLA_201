<title> pelanggan</title>
@extends('layouts-admin.sidebar')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="container p-0 mt-4 rounded-3 shadow bg-white">
        
    <div class="col-lg-12">
        
        <div class="card">
            <div class="card-body">
        <h2>Data pelanggan</h2>

        {{-- <a href="{{ route('pelanggan.create') }}" class="btn btn-primary mb-2">Tambah pelanggan</a> --}}

        <table class="table table-striped">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>nama</th>
                    <th>alamat</th>
             
                    {{-- <th>Role</th> --}}
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pelanggan as $index => $pelangganitem)
                    <tr> 
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $pelangganitem->username }}</td>
                        <td>{{ $pelangganitem->nama_pelanggan }}</td>
                        <td>{{ $pelangganitem->alamat }}</td>
                        {{-- <td>{{ $item->role }}</td> --}}


        
                        <td>
         <a href="{{ route('pelanggan.edit', ['id' => $pelangganitem->id]) }}" class="btn btn-success btn-sm">Edit</a>
                    

                    <form id="deleteForm{{ $pelangganitem->id }}" action="{{ route('pelanggan.destroy', ['id' => $pelangganitem->id]) }}" method="POST" style="display: inline">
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
