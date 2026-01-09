@extends('layouts.app')

@section('title', 'ITSM Dashboard')

@section('content')
<h3>Dashboard</h3>
<p class="text-muted">Overview of IT Service Management incidents</p>

{{-- Statistik --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <h6>Total Incidents</h6>
            <h3>{{ $totalIncidents }}</h3>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <h6>New</h6>
            <h3>{{ $newIncidents }}</h3>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <h6>In Progress</h6>
            <h3>{{ $inProgressIncidents }}</h3>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <h6>Resolved</h6>
            <h3>{{ $resolvedIncidents }}</h3>
        </div></div>
    </div>
</div>

{{-- Recent Incidents (READ ONLY) --}}
<div class="card">
    <div class="card-header">Recent Incidents</div>
    <ul class="list-group list-group-flush">
        @foreach($recentIncidents as $incident)
            <li class="list-group-item">
                <strong>{{ $incident->incident_number }}</strong>
                — {{ $incident->short_description }}
                <span class="text-muted">({{ $incident->category }})</span>
            </li>
        @endforeach
    </ul>
</div>
@endsection
