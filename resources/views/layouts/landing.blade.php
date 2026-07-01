<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Fixoria Service Laptop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --ink-900: #111111;
            --ink-800: #1f2937;
            --ink-700: #374151;
            --ink-500: #6b7280;
            --ink-200: #e5e7eb;
            --ink-100: #f3f4f6;
            --white: #ffffff;
        }

        * {
            font-family: "Segoe UI", -apple-system, BlinkMacSystemFont, "Helvetica Neue", Arial, sans-serif;
        }

        body {
            color: var(--ink-900);
            background: var(--white);
            line-height: 1.65;
        }

        .navbar-landing {
            background: var(--white);
            border-bottom: 1px solid var(--ink-200);
            box-shadow: 0 2px 10px rgba(17, 17, 17, 0.04);
            padding: 0.9rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-brand {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--ink-900) !important;
            letter-spacing: -0.3px;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .brand-logo {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--ink-900);
            color: var(--white);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 14px rgba(17, 17, 17, 0.18);
        }

        .brand-logo svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .navbar-landing .nav-link {
            color: var(--ink-700) !important;
            font-weight: 500;
            margin-left: 1.3rem;
            font-size: 0.95rem;
            transition: color 0.2s ease;
        }

        .navbar-landing .nav-link:hover {
            color: var(--ink-900) !important;
        }

        .navbar-landing .btn-primary {
            background: var(--ink-900);
            border: 1px solid var(--ink-900);
            color: var(--white);
            font-weight: 600;
            padding: 0.55rem 1.3rem;
            border-radius: 8px;
        }

        .navbar-landing .btn-primary:hover {
            background: var(--ink-800);
            border-color: var(--ink-800);
        }

        .hero {
            background: linear-gradient(180deg, #111111 0%, #1f2937 100%);
            color: var(--white);
            padding: 96px 0 88px;
            text-align: center;
        }

        .hero-logo {
            width: 88px;
            height: 88px;
            margin: 0 auto 1.2rem;
            border-radius: 16px;
            background: linear-gradient(145deg, #ffffff 0%, #d1d5db 100%);
            color: #111111;
            display: grid;
            place-items: center;
            box-shadow: 0 12px 30px rgba(0,0,0,0.25);
        }

        .hero-logo svg {
            width: 48px;
            height: 48px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 900;
            letter-spacing: -0.8px;
            margin-bottom: 0.6rem;
        }

        .hero .tagline {
            font-size: 1.2rem;
            font-weight: 600;
            color: rgba(255,255,255,0.9);
            margin-bottom: 1rem;
        }

        .hero p {
            max-width: 680px;
            margin: 0 auto 2.1rem;
            color: rgba(255,255,255,0.8);
        }

        .hero .btn {
            font-weight: 700;
            border-radius: 8px;
            padding: 0.78rem 1.8rem;
            margin: 0 0.4rem;
        }

        .btn-hero-primary {
            background: var(--white);
            color: var(--ink-900);
            border: 1px solid var(--white);
        }

        .btn-hero-primary:hover {
            background: var(--ink-100);
            color: var(--ink-900);
        }

        .btn-hero-secondary {
            background: transparent;
            color: var(--white);
            border: 1px solid rgba(255,255,255,0.6);
        }

        .btn-hero-secondary:hover {
            background: rgba(255,255,255,0.08);
            color: var(--white);
        }

        .content-section {
            padding: 72px 0;
        }

        .content-section.bg-light {
            background: var(--ink-100);
        }

        .section-title {
            font-size: 2.1rem;
            font-weight: 800;
            color: var(--ink-900);
            margin-bottom: 0.8rem;
            text-align: center;
        }

        .section-subtitle {
            max-width: 700px;
            margin: 0 auto 3rem;
            color: var(--ink-500);
            text-align: center;
        }

        .feature-card {
            background: var(--white);
            border: 1px solid var(--ink-200);
            border-radius: 12px;
            padding: 1.8rem;
            height: 100%;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(17, 17, 17, 0.08);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            border-radius: 10px;
            background: var(--ink-900);
            color: var(--white);
            display: grid;
            place-items: center;
            margin-bottom: 1rem;
        }

        .feature-icon svg {
            width: 24px;
            height: 24px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .feature-card h5 {
            color: var(--ink-900);
            font-weight: 700;
            margin-bottom: 0.7rem;
        }

        .feature-card p {
            color: var(--ink-500);
            margin-bottom: 0;
            font-size: 0.95rem;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
        }

        .stat-item {
            background: var(--white);
            border: 1px solid var(--ink-200);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--ink-900);
            margin-bottom: 0.3rem;
        }

        .stat-item p {
            color: var(--ink-500);
            margin: 0;
            font-size: 0.9rem;
        }

        .cta-section {
            background: linear-gradient(180deg, #1f2937 0%, #111111 100%);
            color: var(--white);
            padding: 4rem 0;
            border-radius: 14px;
            text-align: center;
            margin: 3.2rem 0 0;
        }

        .cta-section h3 {
            font-weight: 800;
            margin-bottom: 0.7rem;
        }

        .cta-section p {
            color: rgba(255,255,255,0.82);
            margin-bottom: 1.7rem;
        }

        .footer {
            margin-top: 4.5rem;
            background: #111111;
            color: rgba(255,255,255,0.85);
            padding: 3rem 0 1.3rem;
        }

        .footer h5 {
            color: var(--white);
            font-size: 1.05rem;
            font-weight: 800;
            margin-bottom: 0.8rem;
        }

        .footer p,
        .footer a {
            color: rgba(255,255,255,0.72);
            font-size: 0.9rem;
            text-decoration: none;
            margin-bottom: 0.4rem;
        }

        .footer a:hover {
            color: var(--white);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.12);
            margin-top: 1.7rem;
            padding-top: 1.3rem;
            text-align: center;
            color: rgba(255,255,255,0.55);
            font-size: 0.84rem;
        }

        @media (max-width: 768px) {
            .hero {
                padding: 84px 0 72px;
            }

            .hero h1 {
                font-size: 2.2rem;
            }

            .hero .btn {
                width: 100%;
                margin: 0.35rem 0;
            }

            .section-title {
                font-size: 1.75rem;
            }
        }
    </style>
    @yield('extra-css')
</head>
<body>
    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
