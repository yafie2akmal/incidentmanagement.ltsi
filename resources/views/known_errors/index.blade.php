@extends('layouts.app')

@section('title', 'Known Error Database (KEDB)')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0">Known Error Database (KEDB)</h3>
    </div>
    
    {{-- FORM PENCARIAN SEJAJAR DI KANAN --}}
    <form method="GET" action="{{ route('known-errors.index') }}" class="d-flex align-items-center gap-2 mb-0">
        <div class="input-group input-group-sm" style="width: 280px;">
            <span class="input-group-text bg-white border-end-0 text-muted">
                <i class="bi bi-search"></i>
            </span>
            <input type="text" name="search" class="form-control border-start-0 ps-0 shadow-none" placeholder="Cari kode, judul..." value="{{ request('search') }}">
            @if(request('search'))
                <a href="{{ route('known-errors.index') }}" class="btn btn-outline-secondary border-start-0 d-flex align-items-center bg-white text-muted shadow-none" style="border-color: #ced4da;">
                    <i class="bi bi-x"></i>
                </a>
            @endif
            <button type="submit" class="btn btn-primary px-3 shadow-sm">Cari</button>
        </div>
    </form>
</div>

{{-- ======================================================= --}}
{{-- CSS KUSTOM UNTUK WARNA HIGH (ORANYE) & MEDIUM (KUNING) --}}
{{-- ======================================================= --}}
<style>
    .bg-impact-high { 
        background-color: #fd7e14; 
        color: white; 
    }
    .bg-impact-medium { 
        background-color: #ffc107; 
        color: #212529; /* Teks gelap agar terbaca jelas */
    }
</style>

<div class="table-responsive">
    <table class="table table-bordered table-hover bg-white shadow-sm mb-0">
        <thead class="table-light">
            <tr>
                <th width="50">#</th>
                <th>Kode</th>
                <th>Judul</th>
                <th>Impact / Priority</th>
                <th>Status</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($knownErrors as $ke)
            <tr>
                <td>{{ $knownErrors->firstItem() + $loop->index }}</td>
                <td class="fw-bold text-primary">{{ $ke->error_code }}</td>
                <td>{{ $ke->title }}</td>
                
                {{-- LOGIKA WARNA PRIORITAS YANG KONSISTEN DENGAN DASHBOARD --}}
                <td>
                    @php
                        $impactClass = match($ke->impact) {
                            'Critical' => 'bg-danger',        // Merah
                            'High'     => 'bg-impact-high',   // Oranye kustom
                            'Medium'   => 'bg-impact-medium', // Kuning kustom
                            'Low'      => 'bg-success',       // Hijau
                            default    => 'bg-secondary'
                        };
                    @endphp
                    <span class="badge {{ $impactClass }} shadow-sm">
                        {{ $ke->impact ?? 'N/A' }}
                    </span>
                </td>
                
                <td>
                    <span class="badge bg-{{ $ke->status == 'published' ? 'success' : 'secondary' }}">
                        {{ ucfirst($ke->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('known-errors.show', $ke->id) }}" class="btn btn-sm btn-info text-white">Detail</a>
                    <a href="{{ route('known-errors.edit', $ke->id) }}" class="btn btn-sm btn-warning">Edit</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-4 text-muted">
                    <i class="bi bi-search d-block mb-2" style="font-size: 2rem; opacity: 0.5;"></i>
                    Belum ada data atau pencarian tidak ditemukan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-end mt-3">
    {{ $knownErrors->appends(request()->query())->links('pagination::bootstrap-5') }}
</div>
@endsection