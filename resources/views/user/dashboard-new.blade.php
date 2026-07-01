@extends('layouts.app')

@section('title', 'Dashboard Pengguna - Sistem Pakar')

@section('content')
<div class="mb-4">
    <h2 style="font-size: 2.2rem; font-weight: 700; color: #1a1a1a; margin-bottom: 0.25rem;">👤 Dashboard Pengguna</h2>
    <p style="color: #666666; margin-bottom: 0;">Selamat datang, <strong>{{ auth()->user()->name }}!</strong> Kelola diagnosa laptop Anda di sini.</p>
</div>

<!-- STAT CARDS -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="stat-card">
            <h3 style="color: #1a1a1a;">{{ $totalDiagnosa }}</h3>
            <p>Total Diagnosa</p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card">
            <h3 style="color: #1a1a1a;">{{ $hasilTerakhir ? $hasilTerakhir->kerusakan?->kode ?? 'N/A' : '-' }}</h3>
            <p>Diagnosa Terakhir</p>
        </div>
    </div>
</div>

<!-- CTA SECTION -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card" style="background-color: #1a1a1a; color: white; border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
            <div class="card-body p-4 text-center">
                <h4 style="font-weight: 700; margin-bottom: 1rem;">🔍 Mulai Diagnosa Laptop Anda</h4>
                <p style="margin-bottom: 1.5rem; font-size: 0.95rem;">Jawab beberapa pertanyaan untuk mendapatkan diagnosa kerusakan laptop Anda</p>
                <a href="/user/diagnosa" class="btn" style="background-color: white; color: #1a1a1a; font-weight: 600; padding: 0.75rem 2rem; border-radius: 4px;">
                    Mulai Diagnosa Sekarang →
                </a>
            </div>
        </div>
    </div>
</div>

<!-- RECENT DIAGNOSIS -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">📋 Riwayat Diagnosa Terakhir</h5>
            </div>
            <div class="card-body">
                @if($hasilTerakhir)
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 style="font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;">
                                {{ $hasilTerakhir->kerusakan?->nama ?? 'Tidak ada hasil' }}
                            </h6>
                            <p class="text-muted mb-0" style="font-size: 0.9rem;">
                                📅 {{ $hasilTerakhir->created_at->format('d M Y - H:i') }}
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <a href="/user/hasil/{{ $hasilTerakhir->id }}" class="btn btn-sm btn-primary">Lihat Detail</a>
                            <a href="/user/riwayat" class="btn btn-sm btn-secondary">Semua Riwayat</a>
                        </div>
                    </div>
                @else
                    <p class="text-muted text-center py-4">Anda belum melakukan diagnosa. <a href="/user/diagnosa" style="color: #1a1a1a; text-decoration: none; font-weight: 600;">Mulai sekarang</a></p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
