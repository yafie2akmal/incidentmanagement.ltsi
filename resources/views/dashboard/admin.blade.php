@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container">
    <h3 class="mb-3">Admin Dashboard</h3>

    <div class="list-group">
        <a href="{{ route('incidents.index') }}" class="list-group-item list-group-item-action">
            Incident Management
        </a>
        <a href="#" class="list-group-item list-group-item-action disabled">
            User Management (Coming Soon)
        </a>
        <a href="#" class="list-group-item list-group-item-action disabled">
            Reports (Coming Soon)
        </a>
    </div>
</div>
@endsection
