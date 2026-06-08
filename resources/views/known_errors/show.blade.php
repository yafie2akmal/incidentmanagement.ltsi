@extends('layouts.app')

@section('content')
<div class="container">
    <h3>{{ $knownError->error_code }} - {{ $knownError->title }}</h3>

    <div class="card mt-3">
        <div class="card-body">

            <h5>Description</h5>
            <p>{{ $knownError->description }}</p>

            <hr>

            <h5>Root Cause</h5>
            <div class="alert alert-danger">
                {{ $knownError->root_cause }}
            </div>

            <h5>Workaround (Solusi Sementara)</h5>
            <div class="alert alert-warning">
                {{ $knownError->workaround }}
            </div>

            <h5>Resolution (Solusi Permanen)</h5>
            <div class="alert alert-success">
                {{ $knownError->resolution }}
            </div>

        </div>
    </div>

    <a href="{{ route('known-errors.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection