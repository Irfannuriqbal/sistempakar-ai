@extends('layouts.app')

@section('title', 'Dashboard Admin - Sistem Pakar')

@section('content')
<div class="mb-4">
    <h2 style="font-size: 2.2rem; font-weight: 700; color: #1a1a1a; margin-bottom: 0.25rem;"><span style="display:inline-flex;width:34px;height:34px;align-items:center;justify-content:center;border-radius:8px;background:#1a1a1a;color:#fff;font-size:.72rem;font-weight:700;letter-spacing:.4px;margin-right:.5rem;"><svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"></rect><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"></rect><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"></rect><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"></rect></svg></span>Dashboard Admin</h2>
    <p style="color: #666666; margin-bottom: 0;">Kelola sistem pakar dan basis pengetahuan aplikasi</p>
</div>

<!-- STAT CARDS -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <h3 style="color: #1a1a1a;">{{ $totalGejala }}</h3>
            <p>Gejala</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <h3 style="color: #1a1a1a;">{{ $totalKerusakan }}</h3>
            <p>Kerusakan</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <h3 style="color: #1a1a1a;">{{ $totalRule }}</h3>
            <p>Rule</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <h3 style="color: #1a1a1a;">{{ $totalUsers }}</h3>
            <p>User</p>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <h3 style="color: #1a1a1a;">{{ $totalChatbotDiagnoses }}</h3>
            <p>Chatbot Diagnosa</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <h3 style="color: #1a1a1a;">{{ $knowledgeSummary['entry_count'] ?? 0 }}</h3>
            <p>Knowledge NLP Entries</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <h3 style="color: #1a1a1a;">{{ $knowledgeSummary['synonym_count'] ?? 0 }}</h3>
            <p>Synonym Rules</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <h3 style="color: #1a1a1a;">{{ $knowledgeSummary['category_count'] ?? 0 }}</h3>
            <p>NLP Categories</p>
        </div>
    </div>
</div>

<!-- QUICK ACTIONS -->
<div class="mb-4">
    <h4 style="font-weight: 700; color: #1a1a1a; margin-bottom: 1rem;"><span style="display:inline-flex;width:28px;height:28px;align-items:center;justify-content:center;border-radius:6px;background:#f5f5f5;color:#1a1a1a;border:1px solid #e0e0e0;font-size:.65rem;font-weight:700;margin-right:.45rem;"><svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;"><path d="M12 3l2.2 4.5L19 9l-3.5 3.2.8 4.8L12 14.7 7.7 17l.8-4.8L5 9l4.8-1.5L12 3z"></path></svg></span>Aksi Cepat</h4>
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 style="font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;"><span style="display:inline-flex;width:22px;height:22px;align-items:center;justify-content:center;border-radius:5px;background:#1a1a1a;color:#fff;font-size:.58rem;font-weight:700;margin-right:.4rem;"><svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;"><circle cx="10.5" cy="10.5" r="5.5"></circle><path d="M14.8 14.8L19 19"></path></svg></span>Kelola Gejala</h6>
                    <p class="text-muted small mb-2">Tambah, edit, atau hapus gejala kerusakan laptop</p>
                    <a href="/admin/gejala" class="btn btn-primary btn-sm w-100">Lihat Daftar</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 style="font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;"><span style="display:inline-flex;width:22px;height:22px;align-items:center;justify-content:center;border-radius:5px;background:#1a1a1a;color:#fff;font-size:.58rem;font-weight:700;margin-right:.4rem;"><svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;"><path d="M14.5 6.5l3 3"></path><path d="M5 19l5.3-1.2 8-8-4.1-4.1-8 8L5 19z"></path></svg></span>Kelola Kerusakan</h6>
                    <p class="text-muted small mb-2">Kelola jenis kerusakan hardware dan rekomendasi</p>
                    <a href="/admin/kerusakan" class="btn btn-primary btn-sm w-100">Lihat Daftar</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 style="font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;"><span style="display:inline-flex;width:22px;height:22px;align-items:center;justify-content:center;border-radius:5px;background:#1a1a1a;color:#fff;font-size:.58rem;font-weight:700;margin-right:.4rem;"><svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;"><path d="M8 7h11"></path><path d="M8 12h11"></path><path d="M8 17h11"></path><path d="M4 7h.01"></path><path d="M4 12h.01"></path><path d="M4 17h.01"></path></svg></span>Kelola Rule</h6>
                    <p class="text-muted small mb-2">Kelola rule diagnosa dan hubungannya dengan gejala</p>
                    <a href="/admin/rule" class="btn btn-primary btn-sm w-100">Lihat Daftar</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MORE ACTIONS -->
<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 style="font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;"><span style="display:inline-flex;width:22px;height:22px;align-items:center;justify-content:center;border-radius:5px;background:#1a1a1a;color:#fff;font-size:.58rem;font-weight:700;margin-right:.4rem;"><svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;"><circle cx="12" cy="8" r="3.2"></circle><path d="M5 19c1.3-3.1 4-4.7 7-4.7s5.7 1.6 7 4.7"></path></svg></span>Kelola User</h6>
                <p class="text-muted small mb-2">Kelola akun pengguna dan hak akses</p>
                <a href="/admin/user" class="btn btn-primary btn-sm w-100">Lihat Daftar</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 style="font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;"><span style="display:inline-flex;width:22px;height:22px;align-items:center;justify-content:center;border-radius:5px;background:#1a1a1a;color:#fff;font-size:.58rem;font-weight:700;margin-right:.4rem;"><svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v5l3 2"></path></svg></span>Riwayat Diagnosa</h6>
                <p class="text-muted small mb-2">Lihat semua riwayat diagnosa dari pengguna</p>
                <a href="/admin/diagnosa" class="btn btn-primary btn-sm w-100">Lihat Daftar</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 style="font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;"><span style="display:inline-flex;width:22px;height:22px;align-items:center;justify-content:center;border-radius:5px;background:#1a1a1a;color:#fff;font-size:.58rem;font-weight:700;margin-right:.4rem;"><svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;"><path d="M4 19h16"></path><path d="M7 16V10"></path><path d="M12 16V6"></path><path d="M17 16V12"></path></svg></span>Total Aktivitas</h6>
                <p class="text-muted small mb-2">{{ $totalDiagnosa }} diagnosa telah dilakukan</p>
                <a href="/admin/diagnosa" class="btn btn-secondary btn-sm w-100">Lihat Riwayat</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 style="font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;"><span style="display:inline-flex;width:22px;height:22px;align-items:center;justify-content:center;border-radius:5px;background:#1a1a1a;color:#fff;font-size:.58rem;font-weight:700;margin-right:.4rem;"><svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;"><path d="M5 4h14v4H5z"></path><path d="M5 10h14v10H5z"></path></svg></span>Riwayat Chatbot</h6>
                <p class="text-muted small mb-2">Pantau penggunaan chatbot dan hasil diagnosa AI.</p>
                <a href="/admin/chatbot-history" class="btn btn-primary btn-sm w-100">Lihat Riwayat</a>
            </div>
        </div>
    </div>
</div>
@endsection


