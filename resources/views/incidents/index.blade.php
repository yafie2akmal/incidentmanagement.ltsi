@extends('layouts.app')

@section('title', 'Incidents')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h4 class="mb-0">Incidents</h4>
        
        {{-- Indikator Filter Aktif --}}
        @if(request()->anyFilled(['state', 'priority', 'category', 'age', 'search']))
            <div class="mt-2">
                <small class="text-muted">Filtered by: </small>
                @if(request('state')) 
                    <span class="badge bg-secondary">State: {{ request('state') === 'New' ? 'Open' : request('state') }}</span> 
                @endif
                @if(request('priority')) 
                    <span class="badge bg-secondary">Priority: {{ request('priority') }}</span> 
                @endif
                @if(request('category')) 
                    <span class="badge bg-secondary">Category: {{ request('category') }}</span> 
                @endif
                @if(request('age')) 
                    <span class="badge bg-secondary">Age: {{ request('age') }} days</span> 
                @endif
                @if(request('search')) 
                    <span class="badge bg-secondary">Search: "{{ request('search') }}"</span> 
                @endif
                
                <a href="{{ route('incidents.index') }}" class="text-danger text-decoration-none ms-2" style="font-size: 0.85rem;">
                    <i class="bi bi-x-circle"></i> Clear All Filters
                </a>
            </div>
        @endif
    </div>

    {{-- FORM PENCARIAN DAN TOMBOL AKSI (SEJAJAR KANAN) --}}
    <form action="{{ route('incidents.index') }}" method="GET" class="d-flex align-items-center gap-2">
        {{-- Mempertahankan filter state/status jika sedang aktif --}}
        @if(request('state'))
            <input type="hidden" name="state" value="{{ request('state') }}">
        @endif
        @if(request('priority'))
            <input type="hidden" name="priority" value="{{ request('priority') }}">
        @endif
        @if(request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        @if(request('age'))
            <input type="hidden" name="age" value="{{ request('age') }}">
        @endif

        {{-- Input Group Pencarian --}}
        <div class="input-group input-group-sm" style="width: 280px;">
            <span class="input-group-text bg-white border-end-0 text-muted">
                <i class="bi bi-search"></i>
            </span>
            <input type="text" 
                   name="search" 
                   class="form-control border-start-0 ps-0 shadow-none" 
                   placeholder="Cari nomor, pelapor, kategori..." 
                   value="{{ request('search') }}">
            @if(request('search'))
                <a href="{{ route('incidents.index', request()->except('search')) }}" class="btn btn-outline-secondary border-start-0 d-flex align-items-center bg-white text-muted shadow-none" style="border-color: #ced4da;">
                    <i class="bi bi-x"></i>
                </a>
            @endif
        </div>
        
        {{-- Tombol Aksi Submit Cari --}}
        <button type="submit" class="btn btn-sm btn-outline-primary px-3 shadow-sm">Cari</button>

        {{-- TOMBOL EXPORT PDF BARU --}}
        <a href="{{ route('incidents.exportPdf', request()->query()) }}" target="_blank" class="btn btn-sm btn-outline-danger px-3 shadow-sm d-flex align-items-center text-nowrap ms-2" title="Export Filtered Data to PDF">
            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
        </a>

        {{-- Tombol New Incident Bawaan --}}
        <a href="{{ route('incidents.create') }}" class="btn btn-sm btn-primary px-3 shadow-sm d-flex align-items-center text-nowrap ms-2">
            <i class="bi bi-plus-lg me-1"></i> New Incident
        </a>
    </form>
</div>

{{-- NOTIFIKASI SUCCESS --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- ======================================================= --}}
{{-- CSS KUSTOM UNTUK WARNA HIGH (ORANYE) & MEDIUM (KUNING) --}}
{{-- ======================================================= --}}
<style>
    .bg-priority-high { 
        background-color: #fd7e14; 
        color: white; 
    }
    .bg-priority-medium { 
        background-color: #ffc107; 
        color: #212529; 
    }
</style>

<div class="table-responsive">
    <table class="table table-bordered table-hover bg-white shadow-sm mb-0">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Incident Number</th>
                <th>Raised By</th>
                <th>Category</th>
                <th>Subcategory</th>
                <th>Priority</th>
                <th>State</th>
                <th>Date Time</th> 
                <th>Closed Date Time</th> 
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($incidents as $incident)
            <tr>
                <td>{{ $incidents->firstItem() + $loop->index }}</td>
                <td>{{ $incident->incident_number }}</td>
                <td>{{ $incident->raised_by ?? '-' }}</td>
                <td>{{ $incident->category }}</td>
                <td>{{ $incident->subcategory ?? '-' }}</td>
                
                {{-- LOGIKA WARNA PRIORITAS YANG SUDAH DIPERBAIKI --}}
                <td>
                    <span class="badge shadow-sm
                        @if($incident->priority === 'Critical') bg-danger
                        @elseif($incident->priority === 'High') bg-priority-high
                        @elseif($incident->priority === 'Medium') bg-priority-medium
                        @elseif($incident->priority === 'Low') bg-success
                        @else bg-secondary
                        @endif">
                        {{ $incident->priority }}
                    </span>
                </td>

                {{-- Logika untuk mengubah tampilan 'New' menjadi 'Open' di dalam tabel --}}
                <td>{{ $incident->state === 'New' ? 'Open' : $incident->state }}</td>
                
                <td>{{ $incident->created_at ? $incident->created_at->format('d M Y, H:i') : '-' }}</td>
                <td>{{ $incident->closed_at ? $incident->closed_at->format('d M Y, H:i') : '-' }}</td>
                
                <td>
                    <a href="{{ route('incidents.edit', $incident) }}"
                       class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('incidents.destroy', $incident) }}"
                          method="POST"
                          class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this incident?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="text-center py-4 text-muted">
                    <i class="bi bi-search d-block mb-2" style="font-size: 2rem; opacity: 0.5;"></i>
                    No incidents found matching your criteria.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-end mt-3">
    {{ $incidents->appends(request()->query())->links('pagination::bootstrap-5') }}
</div>

{{-- ========================================== --}}
{{-- FOOTER COPYRIGHT                           --}}
{{-- ========================================== --}}
<div class="d-flex flex-column justify-content-end w-100 mb-2" style="min-height: 25vh; margin-top: 50px;">
    <div class="border-top pt-3 text-center">
        <span style="color: #0056b3; font-size: 0.9rem;">
            Copyright &copy; Sekolah Tinggi Teknologi Terpadu Nurul Fikri
        </span>
    </div>
</div>

@endsection