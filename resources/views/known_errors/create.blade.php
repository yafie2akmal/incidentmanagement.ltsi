@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Tambah Known Error Baru</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('known-errors.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Judul (Title)</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="Contoh: Gagal login pada aplikasi X" required>
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Impact</label>
                        <select name="impact" class="form-select" required>
                            <option value="">-- Pilih Tingkat Dampak --</option>
                            <option value="High" {{ old('impact') == 'High' ? 'selected' : '' }}>High</option>
                            <option value="Medium" {{ old('impact') == 'Medium' ? 'selected' : '' }}>Medium</option>
                            <option value="Low" {{ old('impact') == 'Low' ? 'selected' : '' }}>Low</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft (Belum dipublikasi)</option>
                            <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published (Tersedia untuk agen)</option>
                            <option value="retired" {{ old('status') == 'retired' ? 'selected' : '' }}>Retired (Tidak relevan lagi)</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Deskripsikan masalah secara detail..." required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-danger">Root Cause (Akar Masalah)</label>
                    <textarea name="root_cause" class="form-control" rows="2" placeholder="Apa penyebab teknis dari masalah ini?">{{ old('root_cause') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-warning">Workaround (Solusi Sementara)</label>
                    <textarea name="workaround" class="form-control" rows="3" placeholder="Langkah-langkah agar user tetap bisa bekerja sementara masalah diperbaiki...">{{ old('workaround') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-success">Resolution (Solusi Permanen)</label>
                    <textarea name="resolution" class="form-control" rows="3" placeholder="Bagaimana masalah ini akhirnya diperbaiki secara tuntas? (Isi jika sudah ada)">{{ old('resolution') }}</textarea>
                </div>

                <hr>
                <button type="submit" class="btn btn-primary">Simpan Known Error</button>
                <a href="{{ route('known-errors.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection