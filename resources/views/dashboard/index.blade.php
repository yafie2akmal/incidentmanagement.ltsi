@extends('layouts.app')

@section('title', 'ITSM Dashboard')

@section('content')
<h3>Dashboard</h3>
<p class="text-muted">Overview of IT Service Management incidents</p>

{{-- STAT CARDS (Interactive) --}}
<div class="row mb-4">
    <div class="col-md mb-3"><a href="{{ route('incidents.index') }}" class="text-decoration-none text-dark"><div class="card shadow-sm h-100 incident-card-hover"><div class="card-body"><h6>Total Incidents</h6><h3>{{ $totalIncidents }}</h3></div></div></a></div>
    <div class="col-md mb-3"><a href="{{ route('incidents.index', ['state' => 'New']) }}" class="text-decoration-none text-dark"><div class="card shadow-sm h-100 incident-card-hover"><div class="card-body"><h6>Open</h6> <h3 class="text-primary">{{ $newIncidents }}</h3></div></div></a></div>
    <div class="col-md mb-3"><a href="{{ route('incidents.index', ['state' => 'In Progress']) }}" class="text-decoration-none text-dark"><div class="card shadow-sm h-100 incident-card-hover"><div class="card-body"><h6>In Progress</h6><h3 class="text-warning">{{ $inProgressIncidents }}</h3></div></div></a></div>
    <div class="col-md mb-3"><a href="{{ route('incidents.index', ['state' => 'Resolved']) }}" class="text-decoration-none text-dark"><div class="card shadow-sm h-100 incident-card-hover"><div class="card-body"><h6>Resolved</h6><h3 class="text-success">{{ $resolvedIncidents }}</h3></div></div></a></div>
    <div class="col-md mb-3"><a href="{{ route('incidents.index', ['state' => 'Closed']) }}" class="text-decoration-none text-dark"><div class="card shadow-sm h-100 incident-card-hover"><div class="card-body"><h6>Closed</h6><h3 class="text-secondary">{{ $closedIncidents }}</h3></div></div></a></div>
</div>

{{-- ========================================== --}}
{{-- SOP NAVIGATION LINK                        --}}
{{-- ========================================== --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div class="d-flex align-items-center">
                    <div class="p-2 rounded me-3" style="background-color: #eff6ff; color: #0d6efd;">
                        <i class="bi bi-book" style="font-size: 1.5rem;"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold text-dark">Standard Operating Procedure (SOP)</h6>
                        <small class="text-muted">Panduan operasional baku manajemen insiden LTSI STT NF</small>
                    </div>
                </div>
                <a href="https://docs.google.com/document/d/1lcz9BD9JUQKKByDJXtY6vkRvLq9GL9LRpmtJD03B4j0/edit?usp=sharing" target="_blank" class="btn btn-primary btn-sm px-3 shadow-sm">
                    Buka Dokumen SOP <i class="bi bi-box-arrow-up-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- INTEGRATED KEDB & INCIDENTS (REKAPITULASI) --}}
{{-- ========================================== --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold py-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                <div class="d-flex align-items-center">
                    <i class="bi bi-journal-bookmark-fill me-2 text-info fs-5"></i> KEDB & Rekapitulasi Insiden Terkait
                </div>
                
                {{-- FORM PENCARIAN DATA KEDB SEJAJAR KANAN --}}
                <form action="{{ url()->current() }}" method="GET" class="mb-0">
                    <div class="input-group input-group-sm" style="width: 280px;">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" 
                               name="search_kedb" 
                               class="form-control border-start-0 ps-0 shadow-none" 
                               placeholder="Cari kode, judul, kategori..." 
                               value="{{ request('search_kedb') }}">
                        @if(request('search_kedb'))
                            <a href="{{ url()->current() }}" class="btn btn-outline-secondary border-start-0 d-flex align-items-center bg-white text-muted shadow-none" style="border-color: #ced4da;">
                                <i class="bi bi-x"></i>
                            </a>
                        @endif
                        <button type="submit" class="btn btn-primary px-3 shadow-sm">Cari</button>
                    </div>
                </form>
            </div>
            <div class="card-body p-3">
                @if(isset($integratedData) && $integratedData->count() > 0)
                    <div class="accordion" id="accordionKEDB">
                        @foreach($integratedData as $key => $data)
                        <div class="accordion-item mb-2 border shadow-sm rounded">
                            <h2 class="accordion-header" id="heading{{ $key }}">
                                <button class="accordion-button collapsed px-3 py-3 rounded" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $key }}" aria-expanded="false" aria-controls="collapse{{ $key }}">
                                    <div class="w-100 d-flex justify-content-between align-items-center me-3">
                                        <div>
                                            <span class="fw-bold text-dark">{{ $data->error_code }}</span> — {{ \Illuminate\Support\Str::limit($data->title, 60) }}
                                            <br>
                                            <small class="text-muted fw-normal">
                                                Kategori: {{ $data->category ?? 'Belum diset' }} 
                                                @if(isset($data->subcategory) && $data->subcategory) | Subkategori: {{ $data->subcategory }} @endif
                                            </small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-light border text-dark rounded-pill shadow-sm me-2">
                                                {{ $data->related_incidents->count() }} Insiden
                                            </span>
                                            @php
                                                $badgeColor = match(strtolower($data->status)) {
                                                    'published' => 'bg-success',
                                                    'draft' => 'bg-secondary',
                                                    'retired' => 'bg-dark',
                                                    default => 'bg-primary'
                                                };
                                            @endphp
                                            <span class="badge {{ $badgeColor }}">{{ ucfirst($data->status) }}</span>
                                        </div>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapse{{ $key }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $key }}" data-bs-parent="#accordionKEDB">
                                <div class="accordion-body bg-light p-0 border-top">
                                    
                                    <div class="px-4 pt-3 pb-2 bg-light border-bottom">
                                        <h6 class="fw-bold text-secondary mb-0 small text-uppercase">
                                            <i class="bi bi-hand-index-thumb me-1"></i> Klik Nomor Insiden Untuk Melihat Solusi
                                        </h6>
                                    </div>

                                    <ul class="list-group list-group-flush">
                                        @forelse($data->related_incidents as $index => $incident)
                                        <li class="list-group-item bg-transparent p-0 border-bottom">
                                            
                                            <div class="d-flex justify-content-between align-items-center px-4 py-3" style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#collapseInc{{ $key }}_{{ $index }}">
                                                <div>
                                                    <i class="bi bi-arrow-return-right text-muted me-2"></i>
                                                    <span class="text-decoration-none fw-bold text-primary">{{ $incident->incident_number }}</span> 
                                                    <span class="text-dark">— {{ \Illuminate\Support\Str::limit($incident->short_description, 60) }}</span>
                                                    <br>
                                                    <small class="text-muted ms-4">
                                                        <i class="bi bi-clock me-1"></i> Dilaporkan pada: {{ $incident->created_at->format('d M Y') }}
                                                    </small>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <span class="badge bg-secondary rounded-pill me-3">
                                                        {{ $incident->state === 'New' ? 'Open' : $incident->state }}
                                                    </span>
                                                    <i class="bi bi-chevron-down text-muted small"></i>
                                                </div>
                                            </div>

                                            <div class="collapse bg-white" id="collapseInc{{ $key }}_{{ $index }}">
                                                <div class="p-4 border-top">
                                                    <div class="row g-4">
                                                        <div class="col-md-6 border-end">
                                                            <h6 class="fw-bold text-danger mb-2"><i class="bi bi-search me-1"></i> Root Cause (Akar Masalah)</h6>
                                                            <p class="text-muted small mb-0" style="white-space: pre-line;">{{ $data->root_cause ?: 'Belum ada catatan detail mengenai akar masalah.' }}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h6 class="fw-bold text-success mb-2"><i class="bi bi-tools me-1"></i> Workaround / Resolution (Solusi)</h6>
                                                            <p class="text-muted small mb-0" style="white-space: pre-line;">{{ $data->workaround ?: 'Belum ada langkah penyelesaian yang dicatat.' }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </li>
                                        @empty
                                        <li class="list-group-item bg-transparent text-muted small text-center py-3">
                                            <i class="bi bi-inbox text-secondary fs-4 d-block mb-1"></i>
                                            Belum ada insiden yang terekap pada kategori KEDB ini.
                                        </li>
                                        @endforelse
                                    </ul>

                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    {{-- ========================================================= --}}
                    {{-- BLOK LOGIKA PESAN "DATA TIDAK DITEMUKAN" YANG INTERAKTIF  --}}
                    {{-- ========================================================= --}}
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-search fs-1 text-secondary opacity-50 d-block mb-2"></i>
                        @if(request()->filled('search_kedb'))
                            <h6 class="fw-bold">Data tidak ditemukan!</h6>
                            <p class="mb-0">Pencarian untuk "<strong>{{ request('search_kedb') }}</strong>" tidak cocok dengan rekam jejak manapun.</p>
                        @else
                            Belum ada data KEDB yang ditemukan atau diterbitkan.
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <a href="{{ route('incidents.index') }}" class="btn btn-primary">
            Go to Incident Management
        </a>
    </div>
</div>

{{-- MASTER LEGEND DIAGRAM (Wrapped & Slide)    --}}
<div class="card border-0 shadow-sm bg-white mb-5 mt-4">
    <div class="card-body p-3">
        <div class="text-center">
            <button class="btn btn-sm btn-light border w-100 text-muted" type="button" data-bs-toggle="collapse" data-bs-target="#masterLegendCollapse" aria-expanded="false">
                <i class="bi bi-chevron-expand me-1"></i> Buka / Tutup Legenda
            </button>
        </div>
        <div class="collapse mt-4" id="masterLegendCollapse">
            <div class="row g-4 px-3 pb-3">
                <div class="col-md-4">
                    <h6 class="fw-bold small text-muted text-uppercase mb-3 border-bottom pb-1">Status Insiden</h6>
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center gap-2"><span class="rounded bg-primary d-inline-block" style="width: 14px; height: 14px;"></span><span class="text-muted small">Open (Biru)</span></div>
                        <div class="d-flex align-items-center gap-2"><span class="rounded bg-warning d-inline-block" style="width: 14px; height: 14px;"></span><span class="text-muted small">In Progress (Kuning)</span></div>
                        <div class="d-flex align-items-center gap-2"><span class="rounded bg-success d-inline-block" style="width: 14px; height: 14px;"></span><span class="text-muted small">Resolved (Hijau)</span></div>
                        <div class="d-flex align-items-center gap-2"><span class="rounded bg-secondary d-inline-block" style="width: 14px; height: 14px;"></span><span class="text-muted small">Closed (Abu-abu)</span></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold small text-muted text-uppercase mb-3 border-bottom pb-1">Tingkat Prioritas</h6>
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center gap-2"><span class="rounded bg-danger d-inline-block" style="width: 14px; height: 14px;"></span><span class="text-muted small">Critical (Merah)</span></div>
                        <div class="d-flex align-items-center gap-2"><span class="rounded d-inline-block" style="width: 14px; height: 14px; background-color: #fd7e14;"></span><span class="text-muted small">High (Oranye)</span></div>
                        <div class="d-flex align-items-center gap-2"><span class="rounded bg-warning d-inline-block" style="width: 14px; height: 14px;"></span><span class="text-muted small">Medium (Kuning)</span></div>
                        <div class="d-flex align-items-center gap-2"><span class="rounded bg-success d-inline-block" style="width: 14px; height: 14px;"></span><span class="text-muted small">Low (Hijau)</span></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold small text-muted text-uppercase mb-3 border-bottom pb-1">Kategori Masalah</h6>
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center gap-2"><span class="rounded bg-primary d-inline-block" style="width: 14px; height: 14px;"></span><span class="text-muted small">Software (Biru)</span></div>
                        <div class="d-flex align-items-center gap-2"><span class="rounded d-inline-block" style="width: 14px; height: 14px; background-color: #fd7e14;"></span><span class="text-muted small">Hardware (Oranye)</span></div>
                        <div class="d-flex align-items-center gap-2"><span class="rounded d-inline-block" style="width: 14px; height: 14px; background-color: #d63384;"></span><span class="text-muted small">Network (Merah Muda/Ungu)</span></div>
                        <div class="d-flex align-items-center gap-2"><span class="rounded bg-success d-inline-block" style="width: 14px; height: 14px;"></span><span class="text-muted small">Account (Hijau)</span></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold small text-muted text-uppercase mb-3 border-bottom pb-1">Rentang Waktu (Not Updated)</h6>
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center gap-2"><span class="rounded bg-primary d-inline-block" style="width: 14px; height: 14px;"></span><span class="text-muted small">1–5 Hari (Biru)</span></div>
                        <div class="d-flex align-items-center gap-2"><span class="rounded bg-warning d-inline-block" style="width: 14px; height: 14px;"></span><span class="text-muted small">5–10 Hari (Kuning)</span></div>
                        <div class="d-flex align-items-center gap-2"><span class="rounded bg-success d-inline-block" style="width: 14px; height: 14px;"></span><span class="text-muted small">11–30 Hari (Hijau)</span></div>
                        <div class="d-flex align-items-center gap-2"><span class="rounded bg-secondary d-inline-block" style="width: 14px; height: 14px;"></span><span class="text-muted small">31–90 Hari (Abu-abu)</span></div>
                        <div class="d-flex align-items-center gap-2"><span class="rounded bg-danger d-inline-block" style="width: 14px; height: 14px;"></span><span class="text-muted small">90+ Hari (Merah)</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- CHART SECTION BARIS 1 (Proteksi Ukuran)    --}}
{{-- ========================================== --}}
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Open Incidents Not Updated</div>
            <div class="card-body">
                <div style="position: relative; width: 100%; height: 240px;">
                    <canvas id="ageChart" data-1_5="{{ $age_1_5 ?? 0 }}" data-5_10="{{ $age_5_10 ?? 0 }}" data-11_30="{{ $age_11_30 ?? 0 }}" data-31_90="{{ $age_31_90 ?? 0 }}" data-90_plus="{{ $age_90_plus ?? 0 }}"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Incidents by Status</div>
            <div class="card-body">
                <div style="position: relative; width: 100%; height: 240px;">
                    <canvas id="statusChart" data-new="{{ $newIncidents }}" data-inprogress="{{ $inProgressIncidents }}" data-resolved="{{ $resolvedIncidents }}" data-closed="{{ $closedIncidents ?? 0 }}"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Incidents by Category</div>
            <div class="card-body">
                <div style="position: relative; width: 100%; height: 240px;">
                    <canvas id="categoryChart" data-software="{{ $softwareCount ?? 0 }}" data-hardware="{{ $hardwareCount ?? 0 }}" data-network="{{ $networkCount ?? 0 }}" data-account="{{ $accountCount ?? 0 }}"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- CHART SECTION BARIS 2 (Proteksi Ukuran)    --}}
{{-- ========================================== --}}
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Incidents created (by priority)</div>
            <div class="card-body">
                <div style="position: relative; width: 100%; height: 280px;">
                    <canvas id="createdPriorityChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Mean time to resolve an incident (by priority)</div>
            <div class="card-body">
                <div style="position: relative; width: 100%; height: 280px;">
                    <canvas id="mttrChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- FOOTER COPYRIGHT                           --}}
{{-- ========================================== --}}
<div class="row mt-5 mb-2">
    <div class="col-12">
        <div class="border-top pt-3 text-center">
            <span style="color: #0056b3; font-size: 0.9rem;">
                Copyright &copy; Sekolah Tinggi Teknologi Terpadu Nurul Fikri
            </span>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    window.dynamicChartData = @json($dynamicChartData);
</script>
<script src="{{ asset('js/dashboard-charts.js') }}"></script>
@endpush