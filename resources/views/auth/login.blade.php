@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-4 mt-5">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center p-4">
                <h4 class="mb-3 fw-bold">Admin Login</h4>
                <p class="text-muted mb-4">IT Service Management System</p>

                {{-- MENAMPILKAN NOTIFIKASI ERROR (PASSWORD SALAH) --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show text-start shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="/admin/login">
                    @csrf

                    <div class="mb-3 text-start">
                        <input
                            type="email"
                            name="email"
                            class="form-control form-control-lg bg-light"
                            placeholder="Email Address"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>

                    <div class="mb-4 text-start">
                        <input
                            type="password"
                            name="password"
                            class="form-control form-control-lg bg-light"
                            placeholder="Password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm">
                        Sign In
                    </button>
                </form>

                <a href="/" class="d-block mt-4 text-decoration-none text-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection