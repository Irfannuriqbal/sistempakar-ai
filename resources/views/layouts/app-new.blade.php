<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Fixoria Service Laptop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-primary: #003d7a;
            --brand-secondary: #0051a8;
            --text-dark: #2c3e50;
            --text-muted: #7f8c8d;
            --bg-light: #f8f9fa;
            --border-light: #ecf0f1;
        }

        * {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        body {
            color: var(--text-dark);
            background-color: var(--bg-light);
        }

        /* NAVBAR */
        .navbar {
            background: white;
            border-bottom: 1px solid var(--border-light);
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            padding: 1rem 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--brand-primary) !important;
            letter-spacing: -0.5px;
        }

        .navbar .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            margin-left: 1.5rem;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }

        .navbar .nav-link:hover {
            color: var(--brand-primary) !important;
        }

        .navbar .btn-primary {
            background-color: var(--brand-primary);
            border: none;
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            border-radius: 4px;
        }

        .navbar .btn-primary:hover {
            background-color: var(--brand-secondary);
        }

        body {
            padding-top: 70px;
        }

        /* MAIN CONTENT */
        .main-content {
            padding: 2rem 0;
            min-height: calc(100vh - 250px);
        }

        /* SECTIONS */
        .section-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 2rem;
        }

        .section-subtitle {
            color: var(--text-muted);
            font-size: 1rem;
        }

        /* CARDS */
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            transition: box-shadow 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }

        .card-header {
            background-color: var(--brand-primary);
            color: white;
            border: none;
            font-weight: 600;
        }

        .btn-primary {
            background-color: var(--brand-primary);
            border: none;
            font-weight: 600;
            border-radius: 4px;
        }

        .btn-primary:hover {
            background-color: var(--brand-secondary);
        }

        .btn-secondary {
            background-color: #95a5a6;
            border: none;
            font-weight: 600;
            border-radius: 4px;
        }

        .btn-secondary:hover {
            background-color: #7f8c8d;
        }

        /* TABLE */
        table {
            background: white;
        }

        thead th {
            background-color: var(--bg-light);
            color: var(--text-dark);
            font-weight: 600;
            border-color: var(--border-light);
        }

        tbody tr {
            border-color: var(--border-light);
        }

        tbody tr:hover {
            background-color: var(--bg-light);
        }

        /* ALERT */
        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }

        .alert-warning {
            background-color: #fff3cd;
            border-color: #ffeaa7;
            color: #856404;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }

        /* FOOTER */
        .footer {
            background-color: var(--text-dark);
            color: rgba(255,255,255,0.8);
            padding: 2rem 0 1rem;
            margin-top: 3rem;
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
            font-size: 0.9rem;
        }

        /* FORM */
        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-color: var(--border-light);
            border-radius: 4px;
            padding: 0.75rem;
        }

        .form-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 0.2rem rgba(0, 61, 122, 0.25);
        }

        /* STAT CARDS */
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            border-left: 4px solid var(--brand-primary);
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }

        .stat-card h3 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--brand-primary);
            margin-bottom: 0.5rem;
        }

        .stat-card p {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 0;
        }
    </style>
    @yield('extra-css')
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="/">Fixoria</a>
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
                            @if(auth()->user()->isAdmin())
                                <a href="/admin/dashboard" class="nav-link">Dashboard</a>
                            @else
                                <a href="/user/dashboard" class="nav-link">Dashboard</a>
                            @endif
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="nav-link">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="container">
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Ada Error!</strong>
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
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-2">
                    <h5 style="color: white; font-size: 1.2rem; font-weight: 700;">Fixoria Service Laptop</h5>
                    <p>Sistem Pakar Diagnosa Kerusakan Hardware Laptop</p>
                    <p><small>Diagnosa Cepat, Perbaikan Tepat</small></p>
                </div>
                <div class="col-md-6 text-md-end mb-2">
                    <p><strong>Kampus</strong>: Institut Teknologi Nasional Bandung</p>
                    <p><strong>Tahun</strong>: 2026</p>
                </div>
            </div>
            <div class="footer-bottom">
                © 2026 Fixoria Service Laptop. All Rights Reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
