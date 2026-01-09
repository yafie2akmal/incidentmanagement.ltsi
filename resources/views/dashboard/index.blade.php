@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h3>Dashboard</h3>
<p class="text-muted">Overview of IT Service Management incidents</p>

<div class="row mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Total Incidents</h6>
                <h3>{{ $totalIncidents }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>New</h6>
                <h3>{{ $newIncidents }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>In Progress</h6>
                <h3>{{ $inProgressIncidents }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Resolved</h6>
                <h3>{{ $resolvedIncidents }}</h3>
            </div>
        </div>
    </div>

</div>

<div class="card shadow-sm">
    <div class="card-body">
        <a href="{{ route('incidents.index') }}" class="btn btn-primary">
            Go to Incident Management
        </a>
    </div>
</div>
@endsection
