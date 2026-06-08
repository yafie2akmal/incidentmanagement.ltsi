<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Incident Management LTSI STT NF')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    {{-- CUSTOM CSS --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

</head>
<body>

    {{-- SIDEBAR --}}
    <div class="col-md-2 sidebar p-3">
        <div class="mb-4 d-flex align-items-center px-3">
            <img src="{{ asset('cropped-Main-Logo-STTNF.png') }}" 
                alt="Logo STT NF" 
                style="height: 1.2rem; margin-right: 8px;">
            
            <span class="fw-bold text-white">
                Incident Management LTSI
            </span>
        </div>

        <div class="sidebar-menu">
            <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            @auth
                <a href="/incidents" class="{{ request()->is('incidents') ? 'active' : '' }}">
                    <i class="bi bi-exclamation-triangle"></i> Incidents
                </a>

                <a href="/incidents/create" class="{{ request()->is('incidents/create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle"></i> New Incident
                </a>
            @endauth
        </div>

        <div class="sidebar-bottom">
            <hr class="text-light">

            @guest
                <a href="/admin/login">
                    <i class="bi bi-person-lock"></i> Admin Login
                </a>
            @endguest

            @auth
                <div class="small mb-2 text-light">
                    <i class="bi bi-person-circle"></i>
                    {{ auth()->user()->email }}
                </div>

                <form action="/logout" method="POST">
                    @csrf
                    <button class="btn btn-outline-light btn-sm w-100">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="main-content">
        @yield('content')
    </div>

    {{-- JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- GLOBAL DASHBOARD SCRIPT --}}
    <script src="{{ asset('js/dashboard-charts.js') }}"></script>

    {{-- OPTIONAL PAGE SCRIPT --}}
    @stack('scripts')

</body>
</html>