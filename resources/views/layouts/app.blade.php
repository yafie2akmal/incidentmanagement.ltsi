<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Incident Management LTSI STT NF')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
        }

        /* ======================
           SIDEBAR
        ====================== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 240px;
            height: 100vh;
            background: linear-gradient(180deg, #0d3b66, #0a2c4e);
            color: #fff;
            display: flex;
            flex-direction: column;
            padding: 1rem;
            z-index: 1000;
        }

        .sidebar h5 {
            font-weight: 600;
        }

        .sidebar a {
            color: #cfd8e3;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            border-radius: 6px;
            margin-bottom: 4px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
        }

        .sidebar-menu {
            flex-grow: 1;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        /* ======================
           MAIN CONTENT
        ====================== */
        .main-content {
            margin-left: 240px;
            padding: 2rem;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    {{-- SIDEBAR --}}
    <div class="col-md-2 sidebar p-3">
        <div class="mb-4 d-flex align-items-center px-3">
            <img src="{{ asset('cropped-Main-Logo-STTNF.png') }}" 
                alt="Logo STT NF" 
                style="height: 1.2rem; width: auto; margin-right: 8px;">
            
            <span class="fw-bold text-white" style="font-size: 1rem; line-height: 1.2;">
                Incident Management LTSI
            </span>
        </div>

        {{-- MENU ATAS --}}
        <div class="sidebar-menu">

            {{-- PUBLIC --}}
            <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

           {{-- AUTH ONLY --}}
            @auth
                {{-- Menu Incidents: Aktif jika berada di /incidents atau turunannya (seperti /incidents/1) --}}
                <a href="/incidents" class="{{ request()->is('incidents') ? 'active' : '' }}">
                    <i class="bi bi-exclamation-triangle"></i> Incidents
                </a>

                {{-- Menu New Incident: Aktif secara spesifik jika berada di halaman create --}}
                <a href="/incidents/create" class="{{ request()->is('incidents/create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle"></i> New Incident
                </a>
            @endauth
        </div>

        {{-- MENU BAWAH --}}
        <div class="sidebar-bottom">

            <hr class="text-light">

            {{-- GUEST --}}
            @guest
                <a href="/admin/login">
                    <i class="bi bi-person-lock"></i> Admin Login
                </a>
            @endguest

            {{-- AUTH --}}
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

    {{-- ======================
         MAIN CONTENT
    ====================== --}}
    <div class="main-content">
        @yield('content')
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
