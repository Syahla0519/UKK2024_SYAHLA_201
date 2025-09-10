@extends('appPet')

@section('content')
<style>
    .body{
        background-color: wheat;
    }
</style>
    <div class="container p-0 mt-4 rounded-3 shadow bg-white">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ __('petugas!') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
