@extends('layouts-admin.sidebar')

@section('content')
<style>
    body
    {
        background-color: rgb(156, 155, 245);
    }
</style>
<center>

    <div class="container p-0 mt-4 rounded-3 shadow bg-white">
        <div class="card-header">{{ __('Dashboard') }}</div>
        
        <div class="card-body">
            @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
            @endif
            
            <h1>SELAMAT DATANG <p>

                ADMIN APOTEK</h1>
            </p>
        </center>
                </div>
            </div>
        </div>
    </div>
    
</div>
@endsection
