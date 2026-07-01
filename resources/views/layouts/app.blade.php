<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Sistem Pakar Diagnosa Laptop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #1a1a1a;
            --primary-gray: #333333;
            --secondary-gray: #666666;
            --light-gray: #f5f5f5;
            --border-gray: #e0e0e0;
            --accent-dark: #2c3e50;
            --text-dark: #1a1a1a;
            --text-light: #ffffff;
        }

        * {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        body {
            background-color: #f9f9f9;
            color: var(--text-dark);
        }

        .navbar {
            background-color: var(--text-light);
            border-bottom: 2px solid var(--border-gray);
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            padding: 0.75rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            color: var(--primary-dark) !important;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .brand-badge {
            display: inline-flex;
            width: 28px;
            height: 28px;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            background-color: var(--primary-dark);
            color: var(--text-light);
            box-shadow: 0 4px 10px rgba(0,0,0,0.12);
        }

        .brand-badge svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .navbar-brand:hover {
            color: var(--primary-gray) !important;
        }

        .navbar .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            margin-left: 1.5rem;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }

        .navbar .nav-link:hover {
            color: var(--primary-dark) !important;
        }

        .sidebar {
            background-color: var(--primary-dark);
            min-height: 100vh;
            position: fixed;
            width: 250px;
            left: 0;
            top: 0;
            padding-top: 60px;
            color: var(--text-light);
            box-shadow: 2px 0 8px rgba(0,0,0,0.15);
        }

        .sidebar > div h5 {
            color: var(--text-light);
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            opacity: 0.8;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .panel-badge {
            display: inline-flex;
            width: 24px;
            height: 24px;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            border: 1px solid rgba(255,255,255,0.45);
            color: rgba(255,255,255,0.95);
            background-color: rgba(255,255,255,0.04);
        }

        .panel-badge svg {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .menu-icon {
            display: inline-flex;
            width: 22px;
            height: 22px;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            border: 1px solid rgba(255,255,255,0.3);
            margin-right: 0.6rem;
            color: rgba(255,255,255,0.9);
            vertical-align: middle;
            background-color: rgba(255,255,255,0.03);
        }

        .menu-icon svg {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .sidebar a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar a:hover {
            background-color: rgba(255,255,255,0.1);
            border-left-color: #ffffff;
            color: var(--text-light);
        }

        .sidebar a.active {
            background-color: rgba(255,255,255,0.15);
            border-left-color: #ffffff;
            color: var(--text-light);
            font-weight: 600;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
            margin-top: 60px;
            min-height: calc(100vh - 60px);
        }

        .card {
            border: 1px solid var(--border-gray);
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            border-radius: 6px;
            transition: box-shadow 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .card-header {
            background-color: var(--primary-dark);
            color: var(--text-light);
            border: none;
            border-bottom: 1px solid var(--border-gray);
            font-weight: 600;
        }

        .btn-primary {
            background-color: var(--primary-dark);
            border: none;
            font-weight: 600;
            color: var(--text-light);
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--primary-gray);
            color: var(--text-light);
        }

        .btn-secondary {
            background-color: #666666;
            border: none;
            font-weight: 600;
            color: var(--text-light);
            border-radius: 4px;
        }

        .btn-secondary:hover {
            background-color: #555555;
            color: var(--text-light);
        }

        .btn-info {
            background-color: #4a4a4a;
            border: none;
            font-weight: 600;
            color: var(--text-light);
            border-radius: 4px;
        }

        .btn-info:hover {
            background-color: #3a3a3a;
        }

        .btn-warning {
            background-color: #e8a537;
            border: none;
            font-weight: 600;
            color: var(--text-light);
            border-radius: 4px;
        }

        .btn-warning:hover {
            background-color: #d69520;
        }

        .btn-danger {
            background-color: #d32f2f;
            border: none;
            font-weight: 600;
            color: var(--text-light);
            border-radius: 4px;
        }

        .btn-danger:hover {
            background-color: #b71c1c;
        }

        .stat-card {
            background: var(--text-light);
            padding: 20px;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            text-align: center;
            margin-bottom: 20px;
            border: 1px solid var(--border-gray);
        }

        .stat-card h3 {
            color: var(--primary-dark);
            font-weight: 800;
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
        }

        .stat-card p {
            color: var(--secondary-gray);
            font-weight: 600;
            margin-bottom: 0;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table {
            background: var(--text-light);
        }

        thead th {
            background-color: var(--light-gray);
            color: var(--text-dark);
            font-weight: 700;
            border-color: var(--border-gray);
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        tbody tr {
            border-color: var(--border-gray);
        }

        tbody tr:hover {
            background-color: var(--light-gray);
        }

        .badge {
            font-weight: 600;
            padding: 0.4rem 0.8rem;
            border-radius: 4px;
        }

        .badge.bg-success {
            background-color: #388e3c !important;
            color: var(--text-light) !important;
        }

        .badge.bg-danger {
            background-color: #d32f2f !important;
            color: var(--text-light) !important;
        }

        .badge.bg-warning {
            background-color: #e8a537 !important;
            color: var(--text-light) !important;
        }

        .badge.bg-info {
            background-color: #1976d2 !important;
            color: var(--text-light) !important;
        }

        .badge.bg-secondary {
            background-color: #666666 !important;
            color: var(--text-light) !important;
        }

        .alert {
            border-radius: 4px;
            border: 1px solid rgba(0,0,0,0.1);
        }

        .alert-success {
            background-color: #e8f5e9;
            border-color: #c8e6c9;
            color: #1b5e20;
        }

        .alert-danger {
            background-color: #ffebee;
            border-color: #ffcdd2;
            color: #b71c1c;
        }

        .alert-warning {
            background-color: #fff3e0;
            border-color: #ffe0b2;
            color: #e65100;
        }

        .alert-info {
            background-color: #e3f2fd;
            border-color: #bbdefb;
            color: #0d47a1;
        }

        .footer {
            background-color: var(--primary-dark);
            color: rgba(255,255,255,0.8);
            padding: 2rem 0 1rem;
            margin-top: 3rem;
            margin-left: 250px;
        }

        .footer p {
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 1rem;
            margin-top: 1rem;
            text-align: center;
            color: rgba(255,255,255,0.6);
            font-size: 0.85rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-color: var(--border-gray);
            border-radius: 4px;
            padding: 0.75rem;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: var(--primary-dark);
            box-shadow: 0 0 0 0.2rem rgba(26, 26, 26, 0.15);
        }

        /* Fix oversized SVG arrows from Laravel pagination components */
        .pagination svg,
        nav[role="navigation"] svg {
            width: 1rem !important;
            height: 1rem !important;
            max-width: 1rem !important;
            max-height: 1rem !important;
        }
    </style>
    @yield('extra-css')
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="/"><span class="brand-badge"><svg viewBox='0 0 24 24'><rect x='3.5' y='4.5' width='17' height='11' rx='2'></rect><path d='M2.5 18.5h19'></path><path d='M14.5 8l2.8 2.8'></path><path d='M17.3 8l-2.8 2.8'></path></svg></span> Sistem Pakar Diagnosa Laptop</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item">
                            <span class="nav-link">{{ auth()->user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link" style="color: white; text-decoration: none;">Logout</button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @if(auth()->check() && auth()->user()->isAdmin())
        <!-- SIDEBAR ADMIN -->
        <div class="sidebar">
            <div class="px-3 py-2">
                <h5 class="text-white"><span class="panel-badge"><svg viewBox='0 0 24 24'><path d='M12 3l7 3v6c0 4.2-2.8 7.7-7 9-4.2-1.3-7-4.8-7-9V6l7-3z'></path><path d='M9 12l2 2 4-4'></path></svg></span> Admin Panel</h5>
            </div>
            <a href="/admin/dashboard" class="@if(request()->is('admin') || request()->is('admin/dashboard')) active @endif"><span class="menu-icon"><svg viewBox='0 0 24 24'><rect x='3.5' y='3.5' width='7' height='7' rx='1.5'></rect><rect x='13.5' y='3.5' width='7' height='7' rx='1.5'></rect><rect x='3.5' y='13.5' width='7' height='7' rx='1.5'></rect><rect x='13.5' y='13.5' width='7' height='7' rx='1.5'></rect></svg></span>Dashboard</a>
            <a href="/admin/gejala" class="@if(request()->is('admin/gejala') || request()->is('admin/gejala/*')) active @endif"><span class="menu-icon"><svg viewBox='0 0 24 24'><circle cx='10.5' cy='10.5' r='5.5'></circle><path d='M14.8 14.8L19 19'></path></svg></span>Kelola Gejala</a>
            <a href="/admin/kerusakan" class="@if(request()->is('admin/kerusakan') || request()->is('admin/kerusakan/*')) active @endif"><span class="menu-icon"><svg viewBox='0 0 24 24'><path d='M14.5 6.5l3 3'></path><path d='M5 19l5.3-1.2 8-8-4.1-4.1-8 8L5 19z'></path></svg></span>Kelola Kerusakan</a>
            <a href="/admin/rule" class="@if(request()->is('admin/rule') || request()->is('admin/rule/*')) active @endif"><span class="menu-icon"><svg viewBox='0 0 24 24'><path d='M8 7h11'></path><path d='M8 12h11'></path><path d='M8 17h11'></path><path d='M4 7h.01'></path><path d='M4 12h.01'></path><path d='M4 17h.01'></path></svg></span>Kelola Rule</a>
            <a href="/admin/user" class="@if(request()->is('admin/user') || request()->is('admin/user/*')) active @endif"><span class="menu-icon"><svg viewBox='0 0 24 24'><circle cx='12' cy='8' r='3.2'></circle><path d='M5 19c1.3-3.1 4-4.7 7-4.7s5.7 1.6 7 4.7'></path></svg></span>Kelola User</a>
            <a href="/admin/diagnosa" class="@if(request()->is('admin/diagnosa') || request()->is('admin/diagnosa/*')) active @endif"><span class="menu-icon"><svg viewBox='0 0 24 24'><circle cx='12' cy='12' r='8'></circle><path d='M12 8v5l3 2'></path></svg></span>Riwayat Diagnosa</a>
        </div>
    @elseif(auth()->check() && auth()->user()->isUser())
        <!-- SIDEBAR USER -->
        <div class="sidebar">
            <div class="px-3 py-2">
                <h5 class="text-white"><span class="panel-badge"><svg viewBox='0 0 24 24'><circle cx='12' cy='8' r='3.2'></circle><path d='M5 19c1.3-3.1 4-4.7 7-4.7s5.7 1.6 7 4.7'></path></svg></span> User Panel</h5>
            </div>
            <a href="/user/dashboard" class="@if(request()->is('user/dashboard')) active @endif"><span class="menu-icon"><svg viewBox='0 0 24 24'><rect x='3.5' y='3.5' width='7' height='7' rx='1.5'></rect><rect x='13.5' y='3.5' width='7' height='7' rx='1.5'></rect><rect x='3.5' y='13.5' width='7' height='7' rx='1.5'></rect><rect x='13.5' y='13.5' width='7' height='7' rx='1.5'></rect></svg></span>Dashboard</a>
            <a href="/user/diagnosa" class="@if(request()->is('user/diagnosa')) active @endif"><span class="menu-icon"><svg viewBox='0 0 24 24'><circle cx='9.5' cy='9.5' r='4'></circle><path d='M12.5 12.5L19 19'></path><path d='M8.2 9.5h2.6'></path><path d='M9.5 8.2v2.6'></path></svg></span>Mulai Diagnosa</a>
            <a href="/user/riwayat" class="@if(request()->is('user/riwayat')) active @endif"><span class="menu-icon"><svg viewBox='0 0 24 24'><circle cx='12' cy='12' r='8'></circle><path d='M12 8v5l3 2'></path></svg></span>Riwayat Diagnosa</a>
        </div>
    @endif

    <!-- MAIN CONTENT -->
    <div class="@auth main-content @endauth">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Sukses!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    @if(!auth()->check())
        <style>
            .main-content {
                margin-left: 0 !important;
                margin-top: 60px !important;
            }
        </style>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('extra-js')
</body>
</html>

