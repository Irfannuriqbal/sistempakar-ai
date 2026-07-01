@extends('layouts.landing')

@section('title', 'Fixoria Service Laptop - Sistem Pakar Diagnosa Kerusakan Hardware Laptop')

@section('content')
<nav class="navbar-landing navbar navbar-expand-lg navbar-light">
    <div class="container">
        <a class="navbar-brand" href="#">
            <span class="brand-logo" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <rect x="4" y="5" width="16" height="10" rx="2"></rect>
                    <path d="M2.5 18.5h19"></path>
                    <path d="M15.5 8.2l2.3 2.3"></path>
                    <path d="M17.8 8.2l-2.3 2.3"></path>
                </svg>
            </span>
            Fixoria Service Laptop
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#beranda">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                <li class="nav-item"><a href="{{ route('login') }}" class="btn btn-primary ms-2">Masuk</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero" id="beranda">
    <div class="container">
        <div class="hero-logo" aria-hidden="true">
            <svg viewBox="0 0 24 24">
                <rect x="3.5" y="4" width="17" height="11" rx="2"></rect>
                <path d="M2.5 18.5h19"></path>
                <path d="M13.6 7.4l2.8 2.8"></path>
                <path d="M16.4 7.4l-2.8 2.8"></path>
            </svg>
        </div>
        <h1>Fixoria Service Laptop</h1>
        <div class="tagline">Sistem Pakar Diagnosa Kerusakan Hardware Laptop</div>
        <p>Diagnosa Cepat, Perbaikan Tepat. Platform diagnosis hardware laptop yang dirancang profesional, ringkas, dan mudah digunakan untuk kebutuhan pengguna maupun teknisi.</p>
        <div>
            <a href="{{ route('login') }}" class="btn btn-hero-primary">Mulai Diagnosa</a>
            <a href="{{ route('register') }}" class="btn btn-hero-secondary">Daftar Akun</a>
        </div>
    </div>
</section>

<section class="content-section" id="tentang">
    <div class="container">
        <h2 class="section-title">Tentang Fixoria</h2>
        <p class="section-subtitle">Sistem pakar berbasis metode backward chaining untuk membantu identifikasi awal kerusakan hardware laptop secara tepat.</p>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6">
                <div class="feature-card h-100">
                    <div class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 3l7 3v6c0 4.2-2.8 7.7-7 9-4.2-1.3-7-4.8-7-9V6l7-3z"></path>
                            <path d="M9 12l2 2 4-4"></path>
                        </svg>
                    </div>
                    <h5>Pendekatan Profesional</h5>
                    <p>Fixoria menyajikan proses diagnosis yang terstruktur: identifikasi gejala, pemetaan rule, lalu rekomendasi tindakan. Tampilan disusun untuk fokus, rapi, dan mudah dibaca.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="feature-card h-100">
                    <div class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <circle cx="6" cy="8" r="2"></circle>
                            <circle cx="18" cy="8" r="2"></circle>
                            <circle cx="12" cy="16" r="2"></circle>
                            <path d="M8 8h8"></path>
                            <path d="M7.4 9.2l3.8 5.6"></path>
                            <path d="M16.6 9.2l-3.8 5.6"></path>
                        </svg>
                    </div>
                    <h5>Metode Backward Chaining</h5>
                    <p>Sistem memulai dari hipotesis kerusakan dan menelusuri kecocokan gejala pengguna sampai ditemukan hasil diagnosis yang paling relevan dan dapat dipertanggungjawabkan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="content-section bg-light" id="fitur">
    <div class="container">
        <h2 class="section-title">Fitur Utama</h2>
        <p class="section-subtitle">Fokus pada akurasi hasil, efisiensi proses, dan pengalaman penggunaan yang profesional.</p>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <circle cx="10.5" cy="10.5" r="5.5"></circle>
                            <path d="M14.8 14.8L19 19"></path>
                        </svg>
                    </div>
                    <h5>Diagnosa Interaktif</h5>
                    <p>Pertanyaan gejala disusun jelas agar pengguna dapat menjawab dengan cepat dan tepat.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <ellipse cx="12" cy="6" rx="6.5" ry="2.5"></ellipse>
                            <path d="M5.5 6v8c0 1.4 2.9 2.5 6.5 2.5s6.5-1.1 6.5-2.5V6"></path>
                            <path d="M5.5 10.2c0 1.4 2.9 2.5 6.5 2.5s6.5-1.1 6.5-2.5"></path>
                        </svg>
                    </div>
                    <h5>Basis Pengetahuan</h5>
                    <p>Rule dan pengetahuan teknis disusun dari pola kerusakan hardware laptop yang umum.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M14.5 4.5a5.5 5.5 0 0 0-8.2 5.9A4.8 4.8 0 0 0 8 14v2.2h8V14a5.5 5.5 0 0 0-1.5-9.5z"></path>
                            <path d="M9 19h6"></path>
                            <path d="M10 21h4"></path>
                        </svg>
                    </div>
                    <h5>Rekomendasi Solusi</h5>
                    <p>Setiap hasil diagnosis disertai saran perbaikan awal yang langsung dapat ditindaklanjuti.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="8"></circle>
                            <path d="M12 8v5l3 2"></path>
                        </svg>
                    </div>
                    <h5>Riwayat Diagnosa</h5>
                    <p>Hasil dapat ditinjau ulang sebagai referensi untuk analisis dan evaluasi berikutnya.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="content-section">
    <div class="container">
        <h2 class="section-title">Basis Pengetahuan Sistem</h2>
        <p class="section-subtitle">Data terstruktur untuk mendukung hasil diagnosis yang konsisten.</p>
        <div class="stats-container">
            <div class="stat-item">
                <h3>20</h3>
                <p>Gejala Kerusakan</p>
            </div>
            <div class="stat-item">
                <h3>6</h3>
                <p>Jenis Kerusakan Hardware</p>
            </div>
            <div class="stat-item">
                <h3>11</h3>
                <p>Rule Diagnosa</p>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h3>Mulai Diagnosa Sekarang</h3>
        <p>Dapatkan hasil diagnosis awal hardware laptop secara cepat dan terstruktur.</p>
        <a href="{{ route('login') }}" class="btn btn-hero-primary">Mulai Diagnosa</a>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-3">
                <h5>Fixoria Service Laptop</h5>
                <p>Sistem Pakar Diagnosa Kerusakan Hardware Laptop</p>
                <p>Diagnosa Cepat, Perbaikan Tepat</p>
            </div>
            <div class="col-md-6 text-md-end mb-3">
                <p><strong>Kampus:</strong> Institut Teknologi Nasional Bandung</p>
                <p><strong>Tahun:</strong> 2026</p>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2026 Fixoria Service Laptop. Semua hak dilindungi.
        </div>
    </div>
</footer>
@endsection
