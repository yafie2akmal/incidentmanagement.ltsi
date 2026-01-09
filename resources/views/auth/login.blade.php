@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h4 class="mb-3">Admin Login</h4>
                <p class="text-muted">IT Service Management System</p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="/admin/login">
                    @csrf

                    <input
                        type="email"
                        name="email"
                        class="form-control mb-3"
                        placeholder="Email"
                        value="{{ old('email') }}"
                        required
                    >

                    <input
                        type="password"
                        name="password"
                        class="form-control mb-3"
                        placeholder="Password"
                        required
                    >

                    <button class="btn btn-primary w-100">
                        Sign In
                    </button>
                </form>

                <a href="/" class="d-block mt-3">← Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>
@endsection
