@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Edit Incident</h5>
            </div>

            <div class="card-body">
                <form action="{{ route('incidents.update', $incident->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Incident Number --}}
                    <div class="mb-3">
                        <label class="form-label">Incident Number</label>
                        <input
                            type="text"
                            name="incident_number"
                            class="form-control"
                            value="{{ $incident->incident_number }}"
                            required
                        >
                    </div>

                    {{-- Short Description --}}
                    <div class="mb-3">
                        <label class="form-label">Short Description</label>
                        <input
                            type="text"
                            name="short_description"
                            class="form-control"
                            value="{{ $incident->short_description }}"
                            required
                        >
                    </div>

                    {{-- Full Description --}}
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea
                            name="description"
                            class="form-control"
                            rows="4"
                            required
                        >{{ $incident->description }}</textarea>
                    </div>

                    <div class="row">
                        {{-- Category --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-control">
                                <option value="Software" {{ $incident->category == 'Software' ? 'selected' : '' }}>Software</option>
                                <option value="Hardware" {{ $incident->category == 'Hardware' ? 'selected' : '' }}>Hardware</option>
                                <option value="Network" {{ $incident->category == 'Network' ? 'selected' : '' }}>Network</option>
                                <option value="Security" {{ $incident->category == 'Security' ? 'selected' : '' }}>Security</option>
                                <option value="Other" {{ $incident->category == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        {{-- Priority --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Priority</label>
                            <select name="priority" class="form-control">
                                <option value="Low" {{ $incident->priority == 'Low' ? 'selected' : '' }}>Low</option>
                                <option value="Medium" {{ $incident->priority == 'Medium' ? 'selected' : '' }}>Medium</option>
                                <option value="High" {{ $incident->priority == 'High' ? 'selected' : '' }}>High</option>
                                <option value="Critical" {{ $incident->priority == 'Critical' ? 'selected' : '' }}>Critical</option>
                            </select>
                        </div>
                    </div>

                    {{-- State --}}
                    <div class="mb-3">
                        <label class="form-label">State</label>
                        <select name="state" class="form-control">
                            <option value="New" {{ $incident->state == 'New' ? 'selected' : '' }}>New</option>
                            <option value="In Progress" {{ $incident->state == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Resolved" {{ $incident->state == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="Closed" {{ $incident->state == 'Closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>

                    {{-- Assigned To --}}
                    <div class="mb-3">
                        <label class="form-label">Assigned To</label>
                        <input
                            type="text"
                            name="assigned_to"
                            class="form-control"
                            value="{{ $incident->assigned_to }}"
                        >
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('incidents.index') }}" class="btn btn-secondary">
                            Back
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Update Incident
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection