@extends('layouts.app')

@section('title', 'Incidents')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Incidents</h4>
    <a href="{{ route('incidents.create') }}" class="btn btn-primary">
        + New Incident
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered table-hover bg-white shadow-sm">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Incident Number</th>
            <th>Category</th>
            <th>Subcategory</th>
            <th>Priority</th>
            <th>State</th>
            <th width="150">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($incidents as $incident)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $incident->incident_number }}</td>
            <td>{{ $incident->category }}</td>
            <td>{{ $incident->subcategory ?? '-' }}</td>
            <td>
                <span class="badge
                    @if($incident->priority === 'Critical') bg-danger
                    @elseif($incident->priority === 'High') bg-warning
                    @elseif($incident->priority === 'Medium') bg-info
                    @else bg-secondary
                    @endif">
                    {{ $incident->priority }}
                </span>
            </td>
            <td>{{ $incident->state }}</td>
            <td>
                <a href="{{ route('incidents.edit', $incident) }}"
                   class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('incidents.destroy', $incident) }}"
                      method="POST"
                      class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this incident?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">No incidents found</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
